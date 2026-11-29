<?php

class AngellEYE_PayPal_PPCP_Apple_Pay_Configurations
{
    const DOMAIN_NONCE_ACTION = 'angelleye_apple_pay_domain';

    public static $_instance;
    private ?AngellEYE_PayPal_PPCP_Request $api_request;
    private ?AngellEYE_PayPal_PPCP_Payment $payment_request;
    private string $host;
    private AngellEye_PayPal_PPCP_Apple_Domain_Validation $apple_pay_domain_validation;
    private string $payPalDomainValidationFile = 'https://www.paypalobjects.com/.well-known/apple-developer-domain-association';

    public static function instance()
    {
        if (is_null(self::$_instance)) {
            self::$_instance = new self();
        }
        return self::$_instance;
    }

    public function __construct()
    {
        if (!class_exists('AngellEYE_PayPal_PPCP_Request')) {
            include_once PAYPAL_FOR_WOOCOMMERCE_PLUGIN_DIR . '/ppcp-gateway/class-angelleye-paypal-ppcp-request.php';
        }
        if (!class_exists('AngellEYE_PayPal_PPCP_Payment')) {
            include_once ( PAYPAL_FOR_WOOCOMMERCE_PLUGIN_DIR . '/ppcp-gateway/class-angelleye-paypal-ppcp-payment.php');
        }
        $this->payment_request = AngellEYE_PayPal_PPCP_Payment::instance();
        $this->api_request = AngellEYE_PayPal_PPCP_Request::instance();
        $this->apple_pay_domain_validation = AngellEye_PayPal_PPCP_Apple_Domain_Validation::instance();
        if ($this->payment_request->is_sandbox) {
            $this->host = 'api.sandbox.paypal.com';
        } else {
            $this->host = 'api.paypal.com';
        }

        add_action('wp_ajax_angelleye_list_apple_pay_domain', [$this, 'listApplePayDomain']);
        add_action('wp_ajax_angelleye_register_apple_pay_domain', [$this, 'registerApplePayDomain']);
        add_action('wp_ajax_angelleye_remove_apple_pay_domain', [$this, 'removeApplePayDomain']);
    }

    /**
     * The domain actions change the PayPal account, and wp_ajax_ runs for
     * any logged-in user, so check both the capability and the nonce.
     */
    private function isValidDomainRequest(): bool
    {
        return current_user_can('manage_woocommerce') && false !== check_ajax_referer(self::DOMAIN_NONCE_ACTION, '_wpnonce', false);
    }

    /**
     * Admin AJAX URL for a domain action, carrying the nonce.
     */
    public static function getDomainActionUrl(string $action, array $args = []): string
    {
        return wp_nonce_url(add_query_arg(array_merge($args, ['action' => $action]), admin_url('admin-ajax.php')), self::DOMAIN_NONCE_ACTION);
    }

    private function getApiCallHeaders(): array
    {
        return [
            'Content-Type' => 'application/json',
            'Authorization' => '',
            'prefer' => 'return=representation',
            'Paypal-Auth-Assertion' => $this->payment_request->angelleye_ppcp_paypalauthassertion(),
            'X-PAYPAL-SECURITY-CONTEXT' => ''
        ];
    }

    public function listApplePayDomain($returnRawResponse = false)
    {
        // WordPress calls the AJAX action with an empty string, so only the
        // internal lookup passes true.
        if (true !== $returnRawResponse && !$this->isValidDomainRequest()) {
            wp_die(esc_html__('You do not have permission to perform this action.', 'paypal-for-woocommerce'), '', ['response' => 403]);
        }
        $args = [
            'method' => 'GET',
            'timeout' => 60,
            'redirection' => 5,
            'httpversion' => '1.1',
            'blocking' => true,
            'body' => [],
            'headers' => $this->getApiCallHeaders(),
            'cookies' => []
        ];

        $jsonResponse = ['status' => false];
        $allDomains = [];
        $page = 1;
        // The API pages the list, so read every page. A failure on any page
        // fails the whole listing: a partial list would be cached as a
        // successful lookup and hide a domain that is registered.
        do {
            $domainQueryParams = [
                'provider_type' => 'APPLE_PAY', 'page_size' => 10, 'page' => $page
            ];
            $domainGetUrl = add_query_arg($domainQueryParams, 'https://' . $this->host . '/v1/customer/wallet-domains');
            $response = $this->api_request->request($domainGetUrl, $args, 'apple_pay_domain_list');
            if (!isset($response['total_items'])) {
                $this->payment_request->error_email_notification = false;
                $jsonResponse['message'] = $this->payment_request->angelleye_ppcp_get_readable_message($response);
                break;
            }
            $walletDomains = (array) ($response['wallet_domains'] ?? []);
            foreach ($walletDomains as $domains) {
                $allDomains[] = ['domain' => $domains['domain']['name'], 'provider_type' => $domains['provider_type']];
            }
            // Capped so a bad total_pages value cannot loop for ever.
            $totalPages = min((int) ($response['total_pages'] ?? 1), 100);
            $page++;
            if (empty($walletDomains) || $page > $totalPages) {
                $jsonResponse['status'] = true;
                $jsonResponse['domains'] = $allDomains;
                $jsonResponse['message'] = __('Domain listing retrieved successfully.', 'paypal-for-woocommerce');
                break;
            }
        } while (true);
        if ($returnRawResponse) {
            return $jsonResponse;
        }

        // Keep the cached list in step with what the popup shows. Otherwise the
        // settings page reads an older list on refresh and flips the domain
        // status back to not registered until the cache expires.
        if (!empty($jsonResponse['status'])) {
            set_transient(angelleye_ppcp_apple_pay_domain_cache_key(), $jsonResponse, 24 * HOUR_IN_SECONDS);
        }

        /**
         * Add the file in physical path so that If due to some reasons server handles the path request then that should
         * find the file in path
         */
        try {
            $this->addDomainValidationFiles();
        } catch (Exception $exception) {
            echo '<div class="error">' . $exception->getMessage() . '</div>';
        }
        try {
            $checkIsDomainAdded = self::isApplePayDomainAdded($jsonResponse);
            if ($checkIsDomainAdded) {
                $successMessage = __('Your domain has been registered successfully, Close the popup and refresh the page to update the status.', 'paypal-for-woocommerce');
                angelleye_ppcp_record_apple_pay_domain_added(true);
            }
        } catch (Exception $exception) {

        }
        require_once (PAYPAL_FOR_WOOCOMMERCE_PLUGIN_DIR . '/ppcp-gateway/admin/templates/apple-pay-domain-list.php');
        die;
    }

    public static function isApplePayDomainAdded($response = null): bool
    {
        if (empty($response)) {
            $cacheKey = angelleye_ppcp_apple_pay_domain_cache_key();
            $addedDomains = get_transient($cacheKey);
            if (!is_array($addedDomains)) {
                $instance = AngellEYE_PayPal_PPCP_Apple_Pay_Configurations::instance();
                $addedDomains = $instance->listApplePayDomain(true);
                // Cache the failure as well, briefly. It is not treated as an
                // answer - the check below still throws - but without it a
                // failing or rate-limited API is called again on every admin
                // page render, which is what the manual process exists to
                // avoid. A short window still lets an outage recover on its
                // own, rather than pinning the state for a day.
                set_transient(
                        $cacheKey,
                        $addedDomains,
                        !empty($addedDomains['status']) ? 24 * HOUR_IN_SECONDS : 15 * MINUTE_IN_SECONDS
                );
            }
        } else {
            $addedDomains = $response;
        }

        // An account with no domains is a successful lookup reporting none;
        // only a failed call is genuinely unknown.
        if (empty($addedDomains['status'])) {
            throw new Exception('Unable to retrieve apple pay domain list.');
        }
        $domainName = parse_url( get_site_url(), PHP_URL_HOST );
        foreach ((array) ($addedDomains['domains'] ?? []) as $addedDomain) {
            if ($addedDomain['domain'] == $domainName) {
                return true;
            }
        }
        return false;
    }

    public static function autoRegisterDomain($is_domain_added = false): bool
    {
        try {
            if (!self::isApplePayDomainAdded()) {
                /**
                 * Try to register the domain max 1 time per connected account,
                 * so a failure against one account does not latch registration
                 * off for the next one.
                 */
                $scope = angelleye_ppcp_apple_pay_account_scope();
                if (get_option('ae_apple_pay_domain_reg_retries', '') === $scope) {
                    return false;
                }
                update_option('ae_apple_pay_domain_reg_retries', $scope);
                $instance = AngellEYE_PayPal_PPCP_Apple_Pay_Configurations::instance();

                /**
                 * Add the file in physical path so that If due to some reasons server handles the path request then that should
                 * find the file in path
                 */
                try {
                    $instance->addDomainValidationFiles();
                } catch (Exception $exception) {}

                $domainNameToRegister = parse_url( get_site_url(), PHP_URL_HOST );
                $result = $instance->registerDomain($domainNameToRegister);
                return $result['status'];
            } else {
                return true;
            }
        } catch (Exception $ex) {

        }
        return $is_domain_added;
    }

    /**
     * @throws Exception
     */
    public static function autoUnRegisterDomain(): bool
    {
        if (self::isApplePayDomainAdded()) {
            $instance = AngellEYE_PayPal_PPCP_Apple_Pay_Configurations::instance();
            $domainNameToRemove = parse_url(get_site_url(), PHP_URL_HOST);
            $result = $instance->removeDomain($domainNameToRemove);
            return $result['status'];
        }
        return false;
    }

    /**
     * @throws Exception
     */
    public function registerDomain($domainNameToRegister)
    {
        if (!filter_var($domainNameToRegister, FILTER_VALIDATE_DOMAIN)) {
            throw new Exception(__('Please enter valid domain name to register.', 'paypal-for-woocommerce'));
        }
        $domainParams = [
            "provider_type" => "APPLE_PAY",
            "domain" => [
                "name" => $domainNameToRegister
            ]
        ];
        $args = [
            'method' => 'POST',
            'timeout' => 60,
            'redirection' => 5,
            'httpversion' => '1.1',
            'blocking' => true,
            'body' => $domainParams,
            'headers' => $this->getApiCallHeaders(),
            'cookies' => array()
        ];
        $domainGetUrl = 'https://' . $this->host . '/v1/customer/wallet-domains';
        $response = $this->api_request->request($domainGetUrl, $args, 'apple_pay_domain_add');
        if (isset($response['domain'])) {
            angelleye_ppcp_clear_apple_pay_domain_cache();
            return [
                'status' => true,
                'domain' => $domainNameToRegister,
                'message' => __('Domain has been added successfully.', 'paypal-for-woocommerce'),
                'remove_url' => self::getDomainActionUrl('angelleye_remove_apple_pay_domain', ['domain' => $domainNameToRegister])
            ];
        } else {
            $this->payment_request->error_email_notification = false;
            $message = $this->payment_request->angelleye_ppcp_get_readable_message($response);
            if (str_contains($message, 'DOMAIN_ALREADY_REGISTERED')) {
                $message = __('Domain is already registered.', 'paypal-for-woocommerce');
            } elseif (str_contains($message, 'DOMAIN_REGISTERED_WITH_ANOTHER_MERCHANT')) {
                $message = __('Domain is registered with another merchant.', 'paypal-for-woocommerce');
            }
            return ['status' => false, 'message' => __('An error occurred.', 'paypal-for-woocommerce') . "\n\n" . $message];
        }
    }

    public function removeDomain($domainNameToRemove): array
    {
        $domainParams = [
            "provider_type" => "APPLE_PAY",
            "domain" => [
                "name" => $domainNameToRemove
            ],
            "reason" => "Requested by site administrator"
        ];
        $args = [
            'method' => 'POST',
            'timeout' => 60,
            'redirection' => 5,
            'httpversion' => '1.1',
            'blocking' => true,
            'body' => $domainParams,
            'headers' => $this->getApiCallHeaders(),
            'cookies' => array()
        ];
        $domainGetUrl = 'https://' . $this->host . '/v1/customer/unregister-wallet-domain';
        $response = $this->api_request->request($domainGetUrl, $args, 'apple_pay_domain_remove');
        if (isset($response['domain'])) {
            angelleye_ppcp_clear_apple_pay_domain_cache();
            return [
                'status' => true,
                'message' => __('Domain has been removed successfully.', 'paypal-for-woocommerce')
            ];
        } else {
            $this->payment_request->error_email_notification = false;
            $message = $this->payment_request->angelleye_ppcp_get_readable_message($response);
            return ['status' => false, 'message' => 'An error occurred.' . "\n\n" .$message];
        }
    }

    public function registerApplePayDomain()
    {
        if (!$this->isValidDomainRequest()) {
            wp_send_json(['status' => false, 'message' => __('You do not have permission to perform this action.', 'paypal-for-woocommerce')], 403);
        }
        $domainNameToRegister = $_POST['apple_pay_domain'] ?? parse_url( get_site_url(), PHP_URL_HOST );

        try {
            $result = $this->registerDomain($domainNameToRegister);
            wp_send_json($result);
        } catch (Exception $ex) {
            wp_send_json(['status' => false, 'message' => $ex->getMessage()]);
        }
        die;
    }

    public function removeApplePayDomain()
    {
        if (!$this->isValidDomainRequest()) {
            wp_send_json(['status' => false, 'message' => __('You do not have permission to perform this action.', 'paypal-for-woocommerce')], 403);
        }
        $domainNameToRemove = $_REQUEST['domain'] ?? parse_url( get_site_url(), PHP_URL_HOST );
        $result = $this->removeDomain($domainNameToRemove);
        wp_send_json($result);
        die;
    }

    private function addDomainValidationFiles()
    {
        $fileDir = ABSPATH.'.well-known';
        if (!is_dir($fileDir)) {
            mkdir($fileDir);
        }
        $localFileLoc = $this->apple_pay_domain_validation->getDomainAssociationLibFilePath();
        $domainValidationFile = $this->apple_pay_domain_validation->getDomainAssociationFilePath();

        $targetLocation = get_home_path() . $domainValidationFile;

        // PFW-1554 - Handles the INCORRECT_DOMAIN_VERIFICATION_FILE error
        try {
            if (!$this->apple_pay_domain_validation->isSandbox()) {
                $this->updateDomainVerificationFileContent($localFileLoc);
            }
        } catch (Exception $exception) {
            throw new Exception("Unable to update the verification file content. Error: " . $exception->getMessage());
        }
        if (file_exists($targetLocation)) {
            @unlink($targetLocation);
            @unlink($targetLocation . '.txt');
        }
        if (!copy($localFileLoc, $targetLocation)) {
            throw new Exception(sprintf('Unable to copy the files from %s to location %s', $localFileLoc, $targetLocation));
        }
        // Add the .txt version to make sure it works.
        copy($localFileLoc, $targetLocation . '.txt');
        return true;
    }

    private function updateDomainVerificationFileContent($localFileLocation)
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $this->payPalDomainValidationFile);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HEADER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        $response = curl_exec($ch);
        $resultStatus = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if (in_array($resultStatus, [200, 304])) {
            $fp = fopen($localFileLocation, "w");
            fwrite($fp, $response);
            fclose($fp);
        }
    }
}
