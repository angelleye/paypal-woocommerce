<?php

defined('ABSPATH') || exit;

class AngellEYE_PayPal_PPCP_Request {

    public $is_sandbox;
    public $token_url;
    public $paypal_oauth_api;
    public $generate_token_url;
    public $basicAuth;
    public $client_token;
    public ?AngellEYE_PayPal_PPCP_Response $api_response;
    public $result;
    public $setting_obj;
    public $api_request;
    protected static $_instance = null;
    public $api_log;
    public $ppcp_host;
    public $payment_request;
    public static $capabilitiesToCheck = null;
    public $paymentaction;
    public $sandbox_client_id;
    public $sandbox_secret_id;
    public $live_client_id;
    public $live_secret_id;
    public $is_sandbox_third_party_used;
    public $is_sandbox_first_party_used;
    public $is_live_third_party_used;
    public $is_live_first_party_used;
    public $merchant_id;
    public $client_id;
    public $secret_id;
    public $is_first_party_used;
    public $skip_final_review;
    public $billing_address;
    public $disable_term;
    public $softdescriptor;
    public $testmode;
    public $fraud_management_filters;
    public $email_notify_order_cancellations;
    public $pending_authorization_order_status;
    public $enable_in_context_checkout_flow;
    public $id;
    public $API_Endpoint;
    public $PAYPAL_URL;
    public $api_username;
    public $api_password;
    public $api_signature;
    public $Force_tls_one_point_two;
    private bool $ignore_ssl_in_request = false;

    public static function instance() {
        if (is_null(self::$_instance)) {
            self::$_instance = new self();
        }
        return self::$_instance;
    }

    public function __construct() {
        $this->angelleye_ppcp_load_class();
        $this->angelleye_get_settings();
    }

    public function angelleye_get_settings() {
        $this->is_sandbox = 'yes' === $this->setting_obj->get('testmode', 'no');
        $this->paymentaction = $this->setting_obj->get('paymentaction', 'capture');
        $this->sandbox_client_id = $this->setting_obj->get('sandbox_client_id', '');
        $this->sandbox_secret_id = $this->setting_obj->get('sandbox_api_secret', '');
        $this->live_client_id = $this->setting_obj->get('api_client_id', '');
        $this->live_secret_id = $this->setting_obj->get('api_secret', '');
        if (!empty($this->sandbox_client_id) && !empty($this->sandbox_secret_id)) {
            $this->is_sandbox_first_party_used = 'yes';
            $this->is_sandbox_third_party_used = 'no';
        } else if (!empty($this->sandbox_merchant_id)) {
            $this->is_sandbox_third_party_used = 'yes';
            $this->is_sandbox_first_party_used = 'no';
        } else {
            $this->is_sandbox_third_party_used = 'no';
            $this->is_sandbox_first_party_used = 'no';
        }
        if (!empty($this->live_client_id) && !empty($this->live_secret_id)) {
            $this->is_live_first_party_used = 'yes';
            $this->is_live_third_party_used = 'no';
        } else if (!empty($this->live_merchant_id)) {
            $this->is_live_third_party_used = 'yes';
            $this->is_live_first_party_used = 'no';
        } else {
            $this->is_live_third_party_used = 'no';
            $this->is_live_first_party_used = 'no';
        }
        if ($this->is_sandbox) {
            $this->merchant_id = $this->setting_obj->get('sandbox_merchant_id', '');
            $this->client_id = $this->sandbox_client_id;
            $this->secret_id = $this->sandbox_secret_id;
            if ($this->is_sandbox_first_party_used === 'yes') {
                $this->is_first_party_used = 'yes';
            } else {
                $this->is_first_party_used = 'no';
            }
        } else {
            $this->merchant_id = $this->setting_obj->get('live_merchant_id', '');
            $this->client_id = $this->live_client_id;
            $this->secret_id = $this->live_secret_id;
            if ($this->is_live_first_party_used === 'yes') {
                $this->is_first_party_used = 'yes';
            } else {
                $this->is_first_party_used = 'no';
            }
        }
        $this->basicAuth = base64_encode($this->client_id . ":" . $this->secret_id);
        // TODO Include this file from a better place, not a good place to include it.
        if(!function_exists('is_angelleye_aws_down')) {
            include_once ( PAYPAL_FOR_WOOCOMMERCE_PLUGIN_DIR . '/ppcp-gateway/angelleye-paypal-ppcp-common-functions.php');
        }
        if (is_angelleye_aws_down() == false) {
            $this->ppcp_host = PAYPAL_FOR_WOOCOMMERCE_PPCP_AWS_WEB_SERVICE;
        } else {
            $this->ppcp_host = PAYPAL_FOR_WOOCOMMERCE_PPCP_ANGELLEYE_WEB_SERVICE;
        }
        if ($this->is_sandbox) {
            $this->token_url = 'https://api-m.sandbox.paypal.com/v1/oauth2/token';
            $this->paypal_oauth_api = 'https://api-m.sandbox.paypal.com/v1/oauth2/token/';
            $this->generate_token_url = 'https://api-m.sandbox.paypal.com/v1/identity/generate-token';
        } else {
            $this->token_url = 'https://api-m.paypal.com/v1/oauth2/token';
            $this->paypal_oauth_api = 'https://api-m.paypal.com/v1/oauth2/token/';
            $this->generate_token_url = 'https://api-m.paypal.com/v1/identity/generate-token';
        }
    }

    function is_ssl_error($message) {
        if (is_object($message) && is_a($message, 'WP_Error')) {
            $message = $message->get_error_message();
        }
        if (!is_string($message)) {
            return false;
        }
        $ssl_errors = [
            'ssl', 'SSL', 'SSL routines', 'sslv3', 'tlsv1', 'tls', 'cURL error 60',
            'certificate', 'handshake failure', 'unable to get local issuer certificate',
            'Peer’s Certificate', 'secure connection', 'unable to verify',
            'SSL23_GET_SERVER_HELLO', 'EPROTO', 'curl: (35)'
        ];

        foreach ($ssl_errors as $pattern) {
            if (stripos($message, $pattern) !== false) {
                return true;
            }
        }
        return false;
    }

    public function angelleye_ppcp_remote_get($paypal_url, $args, $action_name, $retry = 1) {
        // Keep the caller's untouched args for the retry below. This method
        // rewrites $args in place (body wrapped in the middleware envelope and
        // json-encoded, headers replaced with just Content-Type), so feeding
        // the mutated copy back in nulls out paypal_body and drops the PayPal
        // headers, making the retried request unusable.
        $original_args = $args;
        $body['testmode'] = ($this->is_sandbox) ? 'yes' : 'no';
        $body['meta'] = [
            'plugin_version' => VERSION_PFW,
            'wp_home' => get_home_url(),
        ];
        $body['paypal_url'] = $paypal_url;
        $body['paypal_header'] = $args['headers'] ?? [];
        $body['paypal_method'] = isset($args['method']) ? $args['method'] : 'GET';
        if (isset($args['body']) && is_array($args['body'])) {
            $body['paypal_body'] = $args['body'];
        } else {
            $body['paypal_body'] = null;
        }
        $body['action_name'] = $action_name;
        $args['method'] = 'POST';
        $args['body'] = wp_json_encode($body);
        $args['timeout'] = 70;
        $args['user-agent'] = 'PFW_PPCP';
        $args['headers'] = array('Content-Type' => 'application/json');
        if ('seller_onboarding_status' !== $action_name) {
            if ($this->angelleye_ppcp_paypal_fee()) {
                $args['headers'][AE_FEE] = "true";
            }
        }
        $args['headers']['plugin_version_id'] = VERSION_PFW;
        if ($this->ignore_ssl_in_request === true) {
            $args['sslverify'] = false;
        }
        if ('generate_id_token' === $action_name) {
            $this->result = wp_remote_get($this->ppcp_host . 'generate-id-token', $args);
        } else {
            $this->result = wp_remote_get($this->ppcp_host . 'ppcp-request', $args);
        }
        // Handle SSL handshake errors:
        // write EPROTO 140377683838912:error:14094410:SSL routines:ssl3_read_bytes:sslv3 alert handshake failure:../deps/openssl/openssl/ssl/record/rec_layer_s3.c:1564:SSL alert number 40
        if (is_wp_error($this->result) && $retry < 2) {
            if ($this->is_ssl_error($this->result)) {
                $this->ignore_ssl_in_request = true;
            }
            return $this->angelleye_ppcp_remote_get($paypal_url, $original_args, $action_name, ++$retry);
        }
        return $this->result;
    }

    public function request($url, $args, $action_name = 'default') {

	    /**
	     * PayPal Mocker (Negative Testing)
	     * https://angelleye.atlassian.net/browse/PFW-1935
	     */
	    // Step 1: Load the mock manager
	    if (!class_exists('AngellEYE_PayPal_PPCP_Mock')) {
		    require_once dirname(__FILE__) . '/class-angelleye-paypal-ppcp-mocker.php';
	    }

	    $mock = new AngellEYE_PayPal_PPCP_Mock();

	    // Step 2: Check if mocking is enabled and get a mock response if applicable
	    if ($mock->is_enabled()) {
		    $mock_response = $mock->get_mock_response($url, $action_name);
		    if (!empty($mock_response)) {
			    // Log it for visibility
			    if (class_exists('WC_Logger')) {
				    $logger = wc_get_logger();
				    $logger->info(
					    PHP_EOL . PHP_EOL .
					    '========== MOCKED PAYPAL RESPONSE ==========' . PHP_EOL .
					    'Endpoint: ' . $url . PHP_EOL .
					    'Action: ' . $action_name . PHP_EOL .
					    'Mock Scenario: ' . $mock->get_mock_scenario() . PHP_EOL .
					    'Returned Mocked Data: ' . print_r($mock_response, true) .
					    PHP_EOL . '==========================================' . PHP_EOL,
					    array('source' => 'angelleye_ppcp')
				    );
			    }

			    return $mock_response;
		    }
	    }

        try {
            $this->angelleye_get_settings();
            if (!str_contains($url, 'paypal.com')) {
                $args['timeout'] = '60';
                $args['user-agent'] = 'PFW_PPCP';
                $this->result = wp_remote_get($url, $args);
            } else if ($this->is_first_party_used === 'yes') {
                unset($args['headers']['Paypal-Auth-Assertion']);
                $args['headers']['Authorization'] = ($action_name && $action_name === 'get_client_token') ? "Bearer " . $this->basicAuth : "Basic " . $this->basicAuth;
                // Partner attribution (BN code) for direct-to-PayPal
                // first-party calls. The third-party middleware path is
                // handled by the middleware itself, so it's not injected
                // there. Respects an existing header if a caller has
                // already set one.
                if (function_exists('angelleye_ppcp_get_partner_attribution_id')) {
                    $bn_code = angelleye_ppcp_get_partner_attribution_id();
                    if ($bn_code !== '' && empty($args['headers']['PayPal-Partner-Attribution-Id'])) {
                        $args['headers']['PayPal-Partner-Attribution-Id'] = $bn_code;
                    }
                }
                if (isset($args['body']) && is_array($args['body'])) {
                    $args['body'] = wp_json_encode($args['body']);
                }
                $args['timeout'] = '60';
                $args['user-agent'] = 'PFW_PPCP';
                $this->result = wp_remote_get($url, $args);
            } else {
                $args['timeout'] = '60';
                $args['user-agent'] = 'PFW_PPCP';
                $this->result = $this->angelleye_ppcp_remote_get($url, $args, $action_name);
            }

            return $this->api_response->parse_response($this->result, $url, $args, $action_name);
        } catch (Exception $ex) {
            $this->api_log->log("The exception was created on line: " . $ex->getFile() . ' ' .$ex->getLine(), 'error');
            $this->api_log->log($ex->getMessage(), 'error');
        }
    }

    public function multi_account_request($url, $args, $action_name = 'default') {
        try {
            $this->result = wp_remote_get($url, $args);
            return $this->api_response->parse_response($this->result, $url, $args, $action_name);
        } catch (Exception $ex) {
            $this->api_log->log("The exception was created on line: " . $ex->getLine(), 'error');
            $this->api_log->log($ex->getMessage(), 'error');
        }
    }

    public function angelleye_ppcp_load_class() {
        try {
            if (!class_exists('AngellEYE_PayPal_PPCP_Response')) {
                include_once PAYPAL_FOR_WOOCOMMERCE_PLUGIN_DIR . '/ppcp-gateway/class-angelleye-paypal-ppcp-response.php';
            }
            if (!class_exists('WC_Gateway_PPCP_AngellEYE_Settings')) {
                include_once PAYPAL_FOR_WOOCOMMERCE_PLUGIN_DIR . '/ppcp-gateway/class-wc-gateway-ppcp-angelleye-settings.php';
            }
            if (!class_exists('AngellEYE_PayPal_PPCP_Log')) {
                include_once PAYPAL_FOR_WOOCOMMERCE_PLUGIN_DIR . '/ppcp-gateway/class-angelleye-paypal-ppcp-log.php';
            }
            $this->api_log = AngellEYE_PayPal_PPCP_Log::instance();
            $this->setting_obj = WC_Gateway_PPCP_AngellEYE_Settings::instance();
            $this->api_response = AngellEYE_PayPal_PPCP_Response::instance();
        } catch (Exception $ex) {
            $this->api_log->log("The exception was created on line: " . $ex->getFile() . ' ' .$ex->getLine(), 'error');
            $this->api_log->log($ex->getMessage(), 'error');
        }
    }

    public function angelleye_ppcp_paypal_fee() {
        if (false === ( $value = get_transient(AE_FEE) )) {
            if (!class_exists('AngellEYE_PayPal_PPCP_Seller_Onboarding')) {
                include_once PAYPAL_FOR_WOOCOMMERCE_PLUGIN_DIR . '/ppcp-gateway/class-angelleye-paypal-ppcp-seller-onboarding.php';
            }
            $seller_onboarding = AngellEYE_PayPal_PPCP_Seller_Onboarding::instance();
            $result = $seller_onboarding->angelleye_track_seller_onboarding_status_from_cache($this->merchant_id);
            if (!$seller_onboarding->angelleye_ppcp_is_valid_merchant_status($result)) {
                return false;
            }
            if ($seller_onboarding->angelleye_ppcp_is_fee_enable($result)) {
                set_transient(AE_FEE, 'yes', 12 * HOUR_IN_SECONDS);
                return true;
            } else {
                set_transient(AE_FEE, 'no', 12 * HOUR_IN_SECONDS);
                return false;
            }
        } else {
            return 'yes' === $value;
        }
    }

    public static function angelleye_ppcp_get_available_endpoints($merchant_id) {
        if (self::$capabilitiesToCheck !== null) {
            return self::$capabilitiesToCheck;
        }
        $availableEndpoints = array();
        if (empty($merchant_id)) {
            return false;
        }
        if (!class_exists('AngellEYE_PayPal_PPCP_Seller_Onboarding')) {
            include_once PAYPAL_FOR_WOOCOMMERCE_PLUGIN_DIR . '/ppcp-gateway/class-angelleye-paypal-ppcp-seller-onboarding.php';
        }
        $seller_onboarding = AngellEYE_PayPal_PPCP_Seller_Onboarding::instance();
        $result = $seller_onboarding->angelleye_track_seller_onboarding_status_from_cache($merchant_id, false, AngellEYE_PayPal_PPCP_Seller_Onboarding::MERCHANT_STATUS_SETTINGS_MAX_AGE);
        if (!isset($result['products'])) {
            self::$capabilitiesToCheck = false;
            return false;
        }

        $capabilitiesToCheck = ['advanced_cc' => 'CUSTOM_CARD_PROCESSING',
            'apple_pay' => 'APPLE_PAY', 'google_pay' => 'GOOGLE_PAY'];

        if (isset($result['products']) && isset($result['capabilities']) && !empty($result['products']) && !empty($result['products'])) {
            foreach ($result['products'] as $key => $product) {
                foreach ($capabilitiesToCheck as $capabilityKey => $capabilityName) {
                    if (isset($product['vetting_status']) && ('SUBSCRIBED' === $product['vetting_status'] || 'APPROVED' === $product['vetting_status'] ) && isset($product['capabilities']) && is_array($product['capabilities']) && in_array($capabilityName, $product['capabilities'])) {
                        foreach ($result['capabilities'] as $key => $capabilities) {
                            if (isset($capabilities['name']) && $capabilityName === $capabilities['name'] && 'ACTIVE' === $capabilities['status']) {
                                $availableEndpoints[$capabilityKey] = $product['vetting_status'];
                            }
                        }
                    }
                }
            }
        }
        if( angelleye_is_vaulting_enable($result) ) {
            $availableEndpoints['vaulting_advanced'] = 'SUBSCRIBED';
        }
        self::$capabilitiesToCheck = $availableEndpoints;
        return $availableEndpoints;
    }
}
