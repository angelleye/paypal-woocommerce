<?php

defined('ABSPATH') || exit;

class AngellEYE_PayPal_PPCP_Seller_Onboarding {

    const MULTI_ACCOUNT_ONBOARD_TOKEN_META = '_angelleye_ppcp_multi_account_onboard_token';
    // Invitations are emailed, so leave the vendor time to act on them.
    const MULTI_ACCOUNT_ONBOARD_TOKEN_TTL = 30 * DAY_IN_SECONDS;
    private $multi_account_onboard_tokens = array();

    // Last good PayPal merchant status per merchant ID. A failed call never replaces it.
    const MERCHANT_STATUS_OPTION = 'angelleye_ppcp_merchant_status';
    const LEGACY_MERCHANT_STATUS_TRANSIENT = 'ae_seller_onboarding_status';
    // After a failed call, wait this long before trying again outside a forced refresh.
    const MERCHANT_STATUS_RETRY_TRANSIENT = 'angelleye_ppcp_merchant_status_retry_';
    const MERCHANT_STATUS_RETRY_DELAY = 5 * MINUTE_IN_SECONDS;
    // The PPCP settings pages refresh the status when it is older than this.
    const MERCHANT_STATUS_SETTINGS_MAX_AGE = HOUR_IN_SECONDS;
    const MERCHANT_STATUS_REFRESH_HOOK = 'angelleye_ppcp_refresh_merchant_status';

    public $dcc_applies;
    public $ppcp_host;
    public $testmode;
    public $setting_obj;
    public $host;
    public $partner_merchant_id;
    public $sandbox_partner_merchant_id;
    public $api_request;
    public $result;
    protected static $_instance = null;
    public $api_log;
    public $is_sandbox;
    public $ppcp_migration;
    public $angelleye_ppcp_migration_wizard_notice_key = 'angelleye_ppcp_migration_wizard_notice_key';
    public $angelleye_ppcp_migration_wizard_notice_data = array();
    public $ppcp_paypal_country;
    public $subscription_support_enabled;
    public $is_vaulting_enable;

    public static function instance() {
        if (is_null(self::$_instance)) {
            self::$_instance = new self();
        }
        return self::$_instance;
    }

    public function __construct() {
        try {
            if (is_angelleye_aws_down() == false) {
                $this->ppcp_host = PAYPAL_FOR_WOOCOMMERCE_PPCP_AWS_WEB_SERVICE;
            } else {
                $this->ppcp_host = PAYPAL_FOR_WOOCOMMERCE_PPCP_ANGELLEYE_WEB_SERVICE;
            }
            $this->angelleye_ppcp_load_class();
            $this->sandbox_partner_merchant_id = PAYPAL_PPCP_SANDBOX_PARTNER_MERCHANT_ID;
            $this->partner_merchant_id = PAYPAL_PPCP_PARTNER_MERCHANT_ID;
            //add_action('wc_ajax_ppcp_login_seller', array($this, 'angelleye_ppcp_login_seller'));
            add_action('admin_init', array($this, 'angelleye_ppcp_listen_for_merchant_id'));
            add_action('get_header', array($this, 'angelleye_ppcp_display_seller_onboard_notice'), 20);
            if (!has_action('woocommerce_api_' . strtolower('AngellEYE_PayPal_PPCP_Seller_Onboarding'))) {
                add_action('woocommerce_api_' . strtolower('AngellEYE_PayPal_PPCP_Seller_Onboarding'), array($this, 'angelleye_ppcp_listen_for_merchant_id_multi_account'));
            }
            add_action('wp_ajax_angelleye_ppcp_onboard_email_sendy_subscription', array($this, 'angelleye_ppcp_onboard_email_sendy_subscription'));
            if (!has_action(self::MERCHANT_STATUS_REFRESH_HOOK)) {
                add_action(self::MERCHANT_STATUS_REFRESH_HOOK, array($this, 'angelleye_ppcp_scheduled_merchant_status_refresh'));
                add_action('admin_init', array($this, 'angelleye_ppcp_schedule_merchant_status_refresh'));
            }
            $this->ppcp_paypal_country = $this->dcc_applies->country();
        } catch (Exception $ex) {
            $this->api_log->log("The exception was created on line: " . $ex->getFile() . ' ' . $ex->getLine(), 'error');
            $this->api_log->log($ex->getMessage(), 'error');
        }
    }

    public function setTestMode($testMode = 'no') {
        $this->is_sandbox = $testMode === 'yes';
    }

    public function angelleye_ppcp_load_class() {
        try {
            if (!class_exists('AngellEYE_PayPal_PPCP_DCC_Validate')) {
                include_once ( PAYPAL_FOR_WOOCOMMERCE_PLUGIN_DIR . '/ppcp-gateway/class-angelleye-paypal-ppcp-dcc-validate.php');
            }
            if (!class_exists('WC_Gateway_PPCP_AngellEYE_Settings')) {
                include_once PAYPAL_FOR_WOOCOMMERCE_PLUGIN_DIR . '/ppcp-gateway/class-wc-gateway-ppcp-angelleye-settings.php';
            }
            if (!class_exists('AngellEYE_PayPal_PPCP_Request')) {
                include_once PAYPAL_FOR_WOOCOMMERCE_PLUGIN_DIR . '/ppcp-gateway/class-angelleye-paypal-ppcp-request.php';
            }
            if (!class_exists('AngellEYE_PayPal_PPCP_Log')) {
                include_once PAYPAL_FOR_WOOCOMMERCE_PLUGIN_DIR . '/ppcp-gateway/class-angelleye-paypal-ppcp-log.php';
            }
            if (!class_exists('AngellEYE_PayPal_PPCP_Apple_Pay_Configurations')) {
                include_once PAYPAL_FOR_WOOCOMMERCE_PLUGIN_DIR . '/ppcp-gateway/admin/class-angelleye-paypal-ppcp-apple-pay-configurations.php';
            }
            $this->api_log = AngellEYE_PayPal_PPCP_Log::instance();
            $this->setting_obj = WC_Gateway_PPCP_AngellEYE_Settings::instance();
            $this->dcc_applies = AngellEYE_PayPal_PPCP_DCC_Validate::instance();
            $this->api_request = AngellEYE_PayPal_PPCP_Request::instance();
            AngellEYE_PayPal_PPCP_Apple_Pay_Configurations::instance();
        } catch (Exception $ex) {
            $this->api_log->log("The exception was created on line: " . $ex->getFile() . ' ' . $ex->getLine(), 'error');
            $this->api_log->log($ex->getMessage(), 'error');
        }
    }

    public function nonce() {
        return 'a1233wtergfsdt4365tzrshgfbaewa36AGa1233wtergfsdt4365tzrshgfbaewa36AG';
    }

    public function angelleye_generate_signup_link($testmode, $page) {
        $this->is_sandbox = ( $testmode === 'yes' ) ? true : false;
        $body = $this->default_data();
        if ($page === 'gateway_settings') {
            $body['return_url'] = add_query_arg(array('place' => 'gateway_settings', 'utm_nooverride' => '1'), untrailingslashit($body['return_url']));
        } else {
            $body['return_url'] = add_query_arg(array('place' => 'admin_settings_onboarding', 'utm_nooverride' => '1'), untrailingslashit($body['return_url']));
        }
        if ($this->is_sandbox) {
            $tracking_id = angelleye_key_generator();
            $body['tracking_id'] = $tracking_id;
            update_option('angelleye_ppcp_sandbox_tracking_id', $tracking_id);
        } else {
            $tracking_id = angelleye_key_generator();
            $body['tracking_id'] = $tracking_id;
            update_option('angelleye_ppcp_live_tracking_id', $tracking_id);
        }
        $host_url = $this->ppcp_host . 'generate-signup-link';
        $args = array(
            'method' => 'POST',
            'body' => wp_json_encode($body),
            'headers' => array('Content-Type' => 'application/json'),
        );
        return $this->api_request->request($host_url, $args, 'generate_signup_link');
    }

    public function angelleye_generate_signup_link_with_feature($testmode, $page, $body) {
        $this->is_sandbox = ( $testmode === 'yes' ) ? true : false;
        if ($page === 'gateway_settings') {
            $body['return_url'] = add_query_arg(array('place' => 'gateway_settings', 'utm_nooverride' => '1'), untrailingslashit($body['return_url']));
        } else {
            $body['return_url'] = add_query_arg(array('place' => 'admin_settings_onboarding', 'utm_nooverride' => '1'), untrailingslashit($body['return_url']));
        }
        if ($this->is_sandbox) {
            $tracking_id = angelleye_key_generator();
            $body['tracking_id'] = $tracking_id;
            update_option('angelleye_ppcp_sandbox_tracking_id', $tracking_id);
        } else {
            $tracking_id = angelleye_key_generator();
            $body['tracking_id'] = $tracking_id;
            update_option('angelleye_ppcp_live_tracking_id', $tracking_id);
        }
        $host_url = $this->ppcp_host . 'generate-signup-link';
        $args = array(
            'method' => 'POST',
            'body' => wp_json_encode($body),
            'headers' => array('Content-Type' => 'application/json'),
        );
        return $this->api_request->request($host_url, $args, 'generate_signup_link');
    }

    public function angelleye_ppcp_multi_account_generate_signup_link($post_id) {
        try {
            $microprocessing_array = get_post_meta($post_id);
            if (!empty($microprocessing_array['woocommerce_angelleye_ppcp_testmode']) && $microprocessing_array['woocommerce_angelleye_ppcp_testmode'][0] == 'on') {
                $testmode = 'yes';
            } else {
                $testmode = 'no';
            }
            // The return URL is public (wc-api) and the vendor usually comes
            // back from PayPal without a WordPress login, so the URL carries
            // a one-time token for this account. Only its hash is stored.
            // Reused within the request: a multipart email renders the link
            // in both its HTML and plain text parts.
            if (empty($this->multi_account_onboard_tokens[$post_id])) {
                $this->multi_account_onboard_tokens[$post_id] = wp_generate_password(32, false);
                update_post_meta($post_id, self::MULTI_ACCOUNT_ONBOARD_TOKEN_META, array(
                    'hash' => hash('sha256', $this->multi_account_onboard_tokens[$post_id]),
                    'expires' => time() + self::MULTI_ACCOUNT_ONBOARD_TOKEN_TTL,
                ));
            }
            $onboard_token = $this->multi_account_onboard_tokens[$post_id];
            $body = array(
                'testmode' => $testmode,
                'return_url' => add_query_arg(array('testmode' => $testmode, 'post_id' => $post_id, 'onboard_token' => $onboard_token), WC()->api_request_url('AngellEYE_PayPal_PPCP_Seller_Onboarding')),
                'return_url_description' => __(
                    'Return to your shop.', 'paypal-for-woocommerce'
                ),
                'products' => array(
                    $this->dcc_applies->for_country_currency() ? 'PPCP' : 'EXPRESS_CHECKOUT',
                ));
            $host_url = $this->ppcp_host . 'generate-signup-link';
            $args = array(
                'method' => 'POST',
                'body' => wp_json_encode($body),
                'headers' => array('Content-Type' => 'application/json'),
            );
            $seller_onboarding_result = $this->api_request->request($host_url, $args, 'generate_signup_link');
            if (isset($seller_onboarding_result['links'])) {
                foreach ($seller_onboarding_result['links'] as $link) {
                    if (isset($link['rel']) && 'action_url' === $link['rel']) {
                        $signup_link = isset($link['href']) ? $link['href'] : false;
                        if ($signup_link) {
                            $this->angelleye_display_paypal_signup_button($signup_link, 'paypal_onbard', 'multi_account');
                        } else {
                            echo __('We could not properly connect to PayPal', '');
                        }
                    }
                }
            } else {
                return false;
            }
        } catch (Exception $ex) {
            if (function_exists('angelleye_ppcp_log')) {
                angelleye_ppcp_log('Error generating multi-account signup link for post ' . $post_id . ': ' . $ex->getMessage(), 'error');
            }
        }
    }

    public function angelleye_generate_signup_link_for_migration($testmode, $products) {
        $this->is_sandbox = ( $testmode === 'yes' ) ? true : false;
        if (in_array($this->ppcp_paypal_country, angelleye_ppcp_apple_google_vault_supported_country()) && angelleye_ppcp_is_subscription_support_enabled() === true) {
            $body = $this->ppcp_vault_data();
        } else {
            $body = $this->default_data();
        }
        $return_url = add_query_arg(array('place' => 'admin_settings_onboarding', 'utm_nooverride' => '1', 'products' => $products, 'is_migration' => 'yes'), untrailingslashit($body['return_url']));
        if (isset($_GET['is_found_diffrent_account'])) {
            $return_url = add_query_arg(array('do_not_check_diffrent_account' => 'yes'), untrailingslashit($return_url));
        }
        $body['return_url'] = $return_url;
        if ($this->is_sandbox) {
            $tracking_id = angelleye_key_generator();
            $body['tracking_id'] = $tracking_id;
            update_option('angelleye_ppcp_sandbox_tracking_id', $tracking_id);
        } else {
            $tracking_id = angelleye_key_generator();
            $body['tracking_id'] = $tracking_id;
            update_option('angelleye_ppcp_live_tracking_id', $tracking_id);
        }
        $host_url = $this->ppcp_host . 'generate-signup-link';
        $args = array(
            'method' => 'POST',
            'body' => wp_json_encode($body),
            'headers' => array('Content-Type' => 'application/json'),
        );
        return $this->api_request->request($host_url, $args, 'generate_signup_link');
    }

    private function default_data() {
        $testmode = ($this->is_sandbox) ? 'yes' : 'no';
        $default_data = array(
            'testmode' => $testmode,
            'return_url' => admin_url(
                'admin.php?page=wc-settings&tab=checkout&section=angelleye_ppcp&testmode=' . $testmode
            ),
            'return_url_description' => __(
                'Return to your shop.', 'paypal-for-woocommerce'
            ),
            'products' => array(
                $this->dcc_applies->for_country_currency() ? 'PPCP' : 'EXPRESS_CHECKOUT'
            ));
        $country = $this->dcc_applies->country();
        if (!empty($country)) {
            if (in_array($this->dcc_applies->country(), $this->dcc_applies->apple_google_vault_supported_country)) {
                $default_data['capabilities'] = array(
                    'PAYPAL_WALLET_VAULTING_ADVANCED',
                    'GOOGLE_PAY',
                    'APPLE_PAY'
                );
                $default_data['third_party_features'] = array('VAULT', 'BILLING_AGREEMENT');
                $default_data['products'][] = 'ADVANCED_VAULTING';
                $default_data['products'][] = 'PAYMENT_METHODS';
            }
        }
        return $default_data;
    }

    public function ppcp_apple_pay_data() {
        $testmode = ($this->is_sandbox) ? 'yes' : 'no';
        return array(
            'testmode' => $testmode,
            'return_url' => admin_url(
                'admin.php?page=wc-settings&tab=checkout&section=angelleye_ppcp&feature_activated=applepay&testmode=' . $testmode
            ),
            'return_url_description' => __(
                'Return to your shop.', 'paypal-for-woocommerce'
            ),
            'capabilities' => array(
                'APPLE_PAY'
            ),
            'third_party_features' => array('VAULT', 'BILLING_AGREEMENT'),
            'products' => array(
                $this->dcc_applies->for_country_currency() ? 'PPCP' : 'EXPRESS_CHECKOUT',
                'PAYMENT_METHODS'
            ));
    }

    public function ppcp_google_pay_data() {
        $testmode = ($this->is_sandbox) ? 'yes' : 'no';
        return array(
            'testmode' => $testmode,
            'return_url' => admin_url(
                'admin.php?page=wc-settings&tab=checkout&section=angelleye_ppcp&feature_activated=googlepay&testmode=' . $testmode
            ),
            'return_url_description' => __(
                'Return to your shop.', 'paypal-for-woocommerce'
            ),
            'capabilities' => array(
                'GOOGLE_PAY'
            ),
            'third_party_features' => array('VAULT', 'BILLING_AGREEMENT'),
            'products' => array(
                $this->dcc_applies->for_country_currency() ? 'PPCP' : 'EXPRESS_CHECKOUT',
                'PAYMENT_METHODS'
            ));
    }

    public function ppcp_vault_data() {
        $testmode = ($this->is_sandbox) ? 'yes' : 'no';
        return array(
            'testmode' => $testmode,
            'return_url' => admin_url(
                'admin.php?page=wc-settings&tab=checkout&section=angelleye_ppcp&testmode=' . $testmode
            ),
            'return_url_description' => __(
                'Return to your shop.', 'paypal-for-woocommerce'
            ),
            'capabilities' => array(
                'PAYPAL_WALLET_VAULTING_ADVANCED'
            ),
            'third_party_features' => array('VAULT', 'BILLING_AGREEMENT'),
            'products' => array(
                $this->dcc_applies->for_country_currency() ? 'PPCP' : 'EXPRESS_CHECKOUT',
                'ADVANCED_VAULTING'
            ));
    }

    public function angelleye_ppcp_login_seller() {
        try {
            $posted_raw = angelleye_ppcp_get_raw_data();
            $this->api_log->log('angelleye_ppcp_login_seller', 'error');
            $this->api_log->log(print_r($posted_raw, true), 'error');
            if (empty($posted_raw)) {
                return false;
            }
            $data = json_decode($posted_raw, true);
            $this->angelleye_ppcp_get_credentials($data);
        } catch (Exception $ex) {
            $this->api_log->log("The exception was created on line: " . $ex->getFile() . ' ' . $ex->getLine(), 'error');
            $this->api_log->log($ex->getMessage(), 'error');
        }
    }

    public function angelleye_ppcp_get_credentials($data) {
        try {
            $this->is_sandbox = isset($data['env']) && 'sandbox' === $data['env'];
            $this->host = ($this->is_sandbox) ? 'https://api-m.sandbox.paypal.com' : 'https://api-m.paypal.com';
            $this->setting_obj->set('testmode', ($this->is_sandbox) ? 'yes' : 'no');
            $this->setting_obj->persist();
            if ($this->is_sandbox) {
                $this->setting_obj->set('enabled', 'yes');
            } else {
                $this->setting_obj->set('enabled', 'yes');
            }
            $this->setting_obj->persist();
            if ($this->is_sandbox) {
                set_transient('angelleye_ppcp_sandbox_seller_onboarding_process_done', 'yes', 29000);
            } else {
                set_transient('angelleye_ppcp_live_seller_onboarding_process_done', 'yes', 29000);
            }
        } catch (Exception $ex) {
            $this->api_log->log("The exception was created on line: " . $ex->getFile() . ' ' . $ex->getLine(), 'error');
            $this->api_log->log($ex->getMessage(), 'error');
        }
    }

    public function angelleye_ppcp_listen_for_merchant_id() {
        try {
            $this->is_sandbox = false;
            if (!$this->is_valid_site_request()) {
                return;
            }
            if (!isset($_GET['merchantIdInPayPal'])) {
                return;
            }
            if (!isset($_GET['testmode'])) {
                return;
            }
            if (isset($_GET['post_id'])) {
                return;
            }
            if (isset($_GET['testmode']) && 'yes' === $_GET['testmode']) {
                $this->is_sandbox = true;
            }
            $this->setting_obj->set('enabled', 'yes');
            $this->setting_obj->set('testmode', ($this->is_sandbox) ? 'yes' : 'no');
            $this->host = ($this->is_sandbox) ? 'https://api-m.sandbox.paypal.com' : 'https://api-m.paypal.com';
            $merchant_id = sanitize_text_field(wp_unslash($_GET['merchantIdInPayPal']));
            if (isset($_GET['merchantId'])) {
                $merchant_email = sanitize_text_field(wp_unslash($_GET['merchantId']));
            } else {
                $merchant_email = '';
            }

            // Keep the last status, but fetch the latest one on the next settings page load
            self::angelleye_ppcp_mark_merchant_status_stale();
            delete_option('ae_ppcp_account_reconnect_notice');

            $move_to_location = 'tokenization_subscriptions';
            if (isset($_GET['feature_activated'])) {
                switch ($_GET['feature_activated']) {
                    case 'applepay':
                        set_transient('angelleye_ppcp_applepay_onboarding_done', 'yes', 29000);
                        angelleye_ppcp_clear_apple_pay_domain_cache();
                        $move_to_location = 'apple_pay_authorizations';
                        break;
                    case 'googlepay':
                        set_transient('angelleye_ppcp_googlepay_onboarding_done', 'yes', 29000);
                        $move_to_location = 'google_pay_authorizations';
                        break;
                }
            }

            if ($this->is_sandbox) {
                $this->setting_obj->set('sandbox_merchant_id', $merchant_id);
                set_transient('angelleye_ppcp_sandbox_seller_onboarding_process_done', 'yes', 29000);
                $this->api_log->log("sandbox_merchant_id: " . $merchant_id, 'error');
            } else {
                $this->setting_obj->set('live_merchant_id', $merchant_id);
                set_transient('angelleye_ppcp_live_seller_onboarding_process_done', 'yes', 29000);
            }
            $this->setting_obj->set('enabled', 'yes');
            $this->setting_obj->persist();
            $seller_onboarding_status = $this->angelleye_get_seller_onboarding_status();
            if (isset($_GET['place']) && $_GET['place'] === 'gateway_settings') {
                $redirect_url = admin_url('admin.php?page=wc-settings&tab=checkout&section=angelleye_ppcp&move=' . $move_to_location);
            } else {
                $redirect_url = admin_url('options-general.php?page=paypal-for-woocommerce');
            }
            if (isset($_GET['is_migration']) && 'yes' === $_GET['is_migration'] && isset($_GET['products'])) {
                if (angelleye_ppcp_is_subscription_support_enabled() === true) {
                    $this->subscription_support_enabled = true;
                } else {
                    $this->subscription_support_enabled = false;
                }
                $this->is_vaulting_enable = angelleye_is_vaulting_enable($seller_onboarding_status);
                if ($this->subscription_support_enabled === false || ($this->subscription_support_enabled === true && $this->is_vaulting_enable === true )) {
                    $products = json_decode(stripslashes($_GET['products']), true);
                    if (!empty($products) && is_array($products)) {
                        if (!class_exists('AngellEYE_PayPal_PPCP_Migration')) {
                            include_once ( PAYPAL_FOR_WOOCOMMERCE_PLUGIN_DIR . '/ppcp-gateway/class-angelleye-paypal-ppcp-migration.php');
                        }
                        $this->ppcp_migration = AngellEYE_PayPal_PPCP_Migration::instance();
                        foreach ($products as $key => $product) {
                            switch ($product) {
                                case 'paypal_express':
                                    $existing_paypal_account_details = angelleye_ppcp_get_classic_paypal_details($product);
                                    if (isset($_GET['do_not_check_diffrent_account']) || (!empty($existing_paypal_account_details) && $existing_paypal_account_details === $merchant_id) || empty($existing_paypal_account_details)) {
                                        $this->ppcp_migration->angelleye_ppcp_paypal_express_to_ppcp($seller_onboarding_status);
                                        if ($this->subscription_support_enabled === true && $this->is_vaulting_enable === true) {
                                            $this->ppcp_migration->angelleye_ppcp_subscription_order_migration('paypal_express', 'angelleye_ppcp');
                                        }
                                    } else {
                                        if ($this->is_sandbox) {
                                            $this->setting_obj->set('sandbox_merchant_id', '');
                                            delete_transient('angelleye_ppcp_sandbox_seller_onboarding_process_done');
                                        } else {
                                            $this->setting_obj->set('live_merchant_id', '');
                                            delete_transient('angelleye_ppcp_live_seller_onboarding_process_done');
                                        }
                                        $this->setting_obj->set('enabled', 'no');
                                        $this->setting_obj->persist();
                                        unset($_GET);
                                        wp_redirect(add_query_arg(array('is_found_diffrent_account' => 'yes'), untrailingslashit($redirect_url)));
                                        exit();
                                    }
                                    break;
                                case 'paypal_pro':
                                    $existing_paypal_account_details = angelleye_ppcp_get_classic_paypal_details($product);
                                    if (isset($_GET['do_not_check_diffrent_account']) || (!empty($existing_paypal_account_details) && $existing_paypal_account_details === $merchant_id) || empty($existing_paypal_account_details)) {
                                        if (angelleye_is_acdc_payments_enable($seller_onboarding_status)) {
                                            $this->ppcp_migration->angelleye_ppcp_paypal_pro_to_ppcp($seller_onboarding_status);
                                            if ($this->subscription_support_enabled === true && $this->is_vaulting_enable === true) {
                                                $this->ppcp_migration->angelleye_ppcp_subscription_order_migration('paypal_pro', 'angelleye_ppcp_cc');
                                            }
                                        }
                                    } else {
                                        if ($this->is_sandbox) {
                                            $this->setting_obj->set('sandbox_merchant_id', '');
                                            delete_transient('angelleye_ppcp_sandbox_seller_onboarding_process_done');
                                        } else {
                                            $this->setting_obj->set('live_merchant_id', '');
                                            delete_transient('angelleye_ppcp_live_seller_onboarding_process_done');
                                        }
                                        $this->setting_obj->set('enabled', 'no');
                                        $this->setting_obj->persist();
                                        unset($_GET);
                                        wp_redirect(add_query_arg(array('is_found_diffrent_account' => 'yes'), untrailingslashit($redirect_url)));
                                        exit();
                                    }
                                    break;
                                case 'paypal_pro_payflow':
                                    if (angelleye_is_acdc_payments_enable($seller_onboarding_status)) {
                                        $this->ppcp_migration->angelleye_ppcp_paypal_pro_payflow_to_ppcp($seller_onboarding_status);
                                        if ($this->subscription_support_enabled === true && $this->is_vaulting_enable === true) {
                                            $this->ppcp_migration->angelleye_ppcp_subscription_order_migration('paypal_pro_payflow', 'angelleye_ppcp');
                                        }
                                    }
                                    break;
                                case 'paypal_advanced':
                                    if (angelleye_is_acdc_payments_enable($seller_onboarding_status)) {
                                        $this->ppcp_migration->angelleye_ppcp_paypal_advanced_to_ppcp($seller_onboarding_status);
                                        if ($this->subscription_support_enabled === true && $this->is_vaulting_enable === true) {
                                            $this->ppcp_migration->angelleye_ppcp_subscription_order_migration('paypal_advanced', 'angelleye_ppcp');
                                        }
                                    }
                                    break;
                                case 'paypal_credit_card_rest':
                                    if (angelleye_is_acdc_payments_enable($seller_onboarding_status)) {
                                        $this->ppcp_migration->angelleye_ppcp_paypal_credit_card_rest_to_ppcp($seller_onboarding_status);
                                    }
                                    break;
                                case 'paypal':
                                    $this->ppcp_migration->angelleye_ppcp_paypal_to_ppcp();
                                    if ($this->subscription_support_enabled === true && $this->is_vaulting_enable === true) {
                                        $this->ppcp_migration->angelleye_ppcp_subscription_order_migration('paypal', 'angelleye_ppcp');
                                    }
                                    break;
                                case 'ppec_paypal':
                                    $this->ppcp_migration->angelleye_ppcp_ppec_paypal_to_ppcp();
                                    if ($this->subscription_support_enabled === true && $this->is_vaulting_enable === true) {
                                        $this->ppcp_migration->angelleye_ppcp_subscription_order_migration('ppec_paypal', 'angelleye_ppcp');
                                    }
                                    break;
                                default:
                                    break;
                            }
                        }
                    }
                }
                unset($_GET);
                wp_safe_redirect($redirect_url, 302);
                exit();
            }
            unset($_GET);
            wp_safe_redirect($redirect_url, 302);
            exit();
        } catch (Exception $ex) {
            $this->api_log->log("The exception was created on line: " . $ex->getFile() . ' ' . $ex->getLine(), 'error');
            $this->api_log->log($ex->getMessage(), 'error');
        }
    }

    public function angelleye_ppcp_listen_for_merchant_id_multi_account() {
        try {
            $this->is_sandbox = false;

            if (!isset($_GET['merchantIdInPayPal'])) {
                return;
            }
            if (!isset($_GET['testmode'])) {
                return;
            }
            if (!isset($_GET['post_id'])) {
                return;
            }
            $post_id = absint($_GET['post_id']);
            if (!$this->angelleye_ppcp_is_valid_multi_account_onboard_request($post_id, wc_clean(wp_unslash($_GET['onboard_token'] ?? '')))) {
                wp_die(esc_html__('This PayPal onboarding link is invalid or has expired. Please ask the store owner to send a new invitation.', 'paypal-for-woocommerce'), '', array('response' => 403));
            }
            // Single use: a link that has completed onboarding cannot be replayed.
            delete_post_meta($post_id, self::MULTI_ACCOUNT_ONBOARD_TOKEN_META);
            if (isset($_GET['testmode']) && 'yes' === $_GET['testmode']) {
                $this->is_sandbox = true;
            }
            $this->host = ($this->is_sandbox) ? 'https://api-m.sandbox.paypal.com' : 'https://api-m.paypal.com';
            $merchant_id = sanitize_text_field(wp_unslash($_GET['merchantIdInPayPal']));
            if (isset($_GET['merchantId'])) {
                $merchant_email = sanitize_text_field(wp_unslash($_GET['merchantId']));
            } else {
                $merchant_email = '';
            }
            if ($this->is_sandbox) {
                update_post_meta($post_id, 'woocommerce_angelleye_ppcp_sandbox_merchant_id', $merchant_id);
                update_post_meta($post_id, 'woocommerce_angelleye_ppcp_testmode', 'on');
                update_post_meta($post_id, 'woocommerce_angelleye_ppcp_enable', 'on');
                update_post_meta($post_id, 'woocommerce_angelleye_ppcp_sandbox_email_address', $merchant_email);
                update_post_meta($post_id, 'woocommerce_angelleye_ppcp_multi_account_on_board_status_sandbox', 'yes');
            } else {
                update_post_meta($post_id, 'woocommerce_angelleye_ppcp_merchant_id', $merchant_id);
                update_post_meta($post_id, 'woocommerce_angelleye_ppcp_testmode', '');
                update_post_meta($post_id, 'woocommerce_angelleye_ppcp_enable', 'on');
                update_post_meta($post_id, 'woocommerce_angelleye_ppcp_email_address', $merchant_email);
                update_post_meta($post_id, 'woocommerce_angelleye_ppcp_multi_account_on_board_status_live', 'yes');
            }
            set_transient('angelleye_ppcp_multi_account_seller_onboarding_process_done', 'yes', 29000);
            //$this->angelleye_get_seller_onboarding_status();
            wp_safe_redirect(get_permalink(wc_get_page_id('myaccount')), 302);
            exit;
        } catch (Exception $ex) {
            $this->api_log->log("The exception was created on line: " . $ex->getLine(), 'error');
            $this->api_log->log($ex->getMessage(), 'error');
        }
    }

    public function angelleye_get_seller_onboarding_status() {
        try {
            if ($this->is_sandbox) {
                $tracking_id = get_option('angelleye_ppcp_sandbox_tracking_id', '');
                $body['tracking_id'] = $tracking_id;
                $body['testmode'] = ($this->is_sandbox) ? 'yes' : 'no';
            } else {
                $tracking_id = get_option('angelleye_ppcp_live_tracking_id', '');
                $body['tracking_id'] = $tracking_id;
                $body['testmode'] = ($this->is_sandbox) ? 'yes' : 'no';
            }
            if (isset($_GET['is_migration']) && $_GET['is_migration'] == 'yes') {
                $body['is_migration'] = 'yes';
            }
            $args = array(
                'method' => 'POST',
                'body' => wp_json_encode($body),
                'headers' => array('Content-Type' => 'application/json'),
            );
            $host_url = $this->ppcp_host . 'get-tracking-status';
            $seller_onboarding_status = $this->api_request->request($host_url, $args, 'get_tracking_status');
            if (!is_array($seller_onboarding_status)) {
                throw new Exception('Unable to retrieve the account status, please refresh to try again.');
            }
            if (!isset($seller_onboarding_status['merchant_id'])) {
                $seller_onboarding_status['merchant_id'] = sanitize_text_field(wp_unslash($_GET['merchantIdInPayPal']));
            }
            if (!empty($seller_onboarding_status['merchant_id'])) {
                if ($this->is_sandbox) {
                    $this->setting_obj->set('sandbox_client_id', '');
                    $this->setting_obj->set('sandbox_api_secret', '');
                    $this->setting_obj->set('sandbox_merchant_id', $seller_onboarding_status['merchant_id']);
                    $this->setting_obj->set('enabled', 'yes');
                } else {
                    $this->setting_obj->set('api_client_id', '');
                    $this->setting_obj->set('api_secret', '');
                    $this->setting_obj->set('live_merchant_id', $seller_onboarding_status['merchant_id']);
                    $this->setting_obj->set('enabled', 'yes');
                }
                $this->setting_obj->persist();
                $this->result = $this->angelleye_track_seller_onboarding_status($seller_onboarding_status['merchant_id']);
                if (is_array($this->result) && !empty($this->result['primary_email'])) {
                    own_angelleye_sendy_list($this->result['primary_email']);
                }
                if (angelleye_is_acdc_payments_enable($this->result)) {
                    $this->setting_obj->set('enable_advanced_card_payments', 'yes');
                } else {
                    $this->setting_obj->set('enable_advanced_card_payments', 'no');
                }
                if (angelleye_is_vaulting_enable($this->result)) {
                    $this->setting_obj->set('enable_tokenized_payments', 'yes');
                } else {
                    $this->setting_obj->set('enable_tokenized_payments', 'no');
                }

                // Enable these features only when someone returns from on-boarding, otherwise if someone will enable
                // any other feature then these will be activated based on on-boarding status, while user may don't want
                // to enable these
                if (isset($_GET['feature_activated'])) {
                    if ($this->angelleye_is_apple_pay_approved($this->result)) {
                        $_GET['feature_activated'] == 'applepay' && $this->setting_obj->set('enable_apple_pay', 'yes');
                    } else {
                        $this->setting_obj->set('enable_apple_pay', 'no');
                    }
                    if ($this->angelleye_is_google_pay_approved($this->result)) {
                        $_GET['feature_activated'] == 'googlepay' && $this->setting_obj->set('enable_google_pay', 'yes');
                    } else {
                        $this->setting_obj->set('enable_google_pay', 'no');
                    }
                }
                $this->setting_obj->persist();
                if ($this->angelleye_ppcp_is_fee_enable($this->result)) {
                    set_transient(AE_FEE, 'yes', 24 * DAY_IN_SECONDS);
                } else {
                    set_transient(AE_FEE, 'no', 24 * DAY_IN_SECONDS);
                }
            }
        } catch (Exception $ex) {
            $this->api_log->log("The exception was created on line: " . $ex->getFile() . ' ' . $ex->getLine(), 'error');
            $this->api_log->log($ex->getMessage(), 'error');
            return false;
        }
        return $this->result;
    }

    /**
     * Returns the PayPal merchant status (merchant-integrations) for $merchant_id.
     *
     * The last good status is kept per merchant ID and is never replaced or
     * removed by a failed call. PayPal is called only when:
     *   - $force_refresh is true (returning from onboarding, the daily scheduled run),
     *   - $max_age is given and the stored status is older than that (PPCP settings pages),
     *   - there is no stored status yet.
     * After a failed call, PayPal is not called again for a few minutes, except by a
     * forced refresh or a settings page that has no stored status to show.
     *
     * @param string   $merchant_id   PayPal merchant ID.
     * @param bool     $force_refresh Always call PayPal.
     * @param int|null $max_age       Refresh when the stored status is older than this many seconds.
     *                                Null means use the stored status whatever its age.
     * @return array The last good status, or an empty array when none is known.
     */
    public function angelleye_track_seller_onboarding_status_from_cache($merchant_id, $force_refresh = false, $max_age = null) {
        if (empty($merchant_id)) {
            return [];
        }
        $stored = $this->angelleye_ppcp_get_stored_merchant_status($merchant_id);
        if (!$force_refresh) {
            $is_fresh = $stored && (null === $max_age || (time() - (int) $stored['fetched_at']) < $max_age);
            if ($is_fresh || ($stored && $this->angelleye_ppcp_is_merchant_status_retry_blocked($merchant_id))) {
                $this->result = $stored['status'];
                return $this->result;
            }
            // With nothing stored, the settings pages ($max_age given) may retry at once ("Refresh to try again").
            if (!$stored && null === $max_age && $this->angelleye_ppcp_is_merchant_status_retry_blocked($merchant_id)) {
                $this->result = [];
                return $this->result;
            }
        }
        $status = $this->angelleye_ppcp_fetch_merchant_status($merchant_id);
        if ($this->angelleye_ppcp_is_valid_merchant_status($status)) {
            $this->angelleye_ppcp_store_merchant_status($merchant_id, $status);
            delete_transient(self::MERCHANT_STATUS_RETRY_TRANSIENT . $merchant_id);
            $this->result = $status;
            return $this->result;
        }
        $this->api_log->log('Unable to retrieve the PayPal merchant status, keeping the last known status.', 'error');
        set_transient(self::MERCHANT_STATUS_RETRY_TRANSIENT . $merchant_id, time(), self::MERCHANT_STATUS_RETRY_DELAY);
        $this->result = $stored ? $stored['status'] : [];
        return $this->result;
    }

    public function angelleye_track_seller_onboarding_status($merchant_id) {
        return $this->angelleye_track_seller_onboarding_status_from_cache($merchant_id, true);
    }

    private function angelleye_ppcp_fetch_merchant_status($merchant_id) {
        $this->is_sandbox = 'yes' === $this->setting_obj->get('testmode', 'no');
        $this->host = ($this->is_sandbox) ? 'https://api-m.sandbox.paypal.com' : 'https://api-m.paypal.com';
        if ($this->is_sandbox) {
            $partner_merchant_id = $this->sandbox_partner_merchant_id;
        } else {
            $partner_merchant_id = $this->partner_merchant_id;
        }
        try {
            $this->api_request = new AngellEYE_PayPal_PPCP_Request();
            $url = trailingslashit($this->host) .
                'v1/customer/partners/' . $partner_merchant_id .
                '/merchant-integrations/' . $merchant_id;
            $args = array(
                'method' => 'GET',
                'headers' => array(
                    'Authorization' => '',
                    'Content-Type' => 'application/json',
                ),
            );
            return $this->api_request->request($url, $args, 'seller_onboarding_status');
        } catch (Exception $ex) {
            $this->api_log->log("The exception was created on line: " . $ex->getFile() . ' ' . $ex->getLine(), 'error');
            $this->api_log->log($ex->getMessage(), 'error');
            return [];
        }
    }

    /**
     * A usable status names the merchant and lists its products. Error
     * responses (5xx, auth errors, timeouts) do not.
     */
    public function angelleye_ppcp_is_valid_merchant_status($status) {
        return is_array($status) && !empty($status['merchant_id']) && isset($status['products']) && is_array($status['products']);
    }

    private function angelleye_ppcp_is_merchant_status_retry_blocked($merchant_id) {
        return false !== get_transient(self::MERCHANT_STATUS_RETRY_TRANSIENT . $merchant_id);
    }

    /**
     * @return array|null ['status' => array, 'fetched_at' => int] or null.
     */
    public function angelleye_ppcp_get_stored_merchant_status($merchant_id) {
        $all = get_option(self::MERCHANT_STATUS_OPTION, array());
        if (is_array($all) && isset($all[$merchant_id]['status']) && $this->angelleye_ppcp_is_valid_merchant_status($all[$merchant_id]['status'])) {
            return $all[$merchant_id];
        }
        // Carry over the status cached by earlier versions, so an upgrade does not start empty.
        $legacy = get_transient(self::LEGACY_MERCHANT_STATUS_TRANSIENT);
        if ($this->angelleye_ppcp_is_valid_merchant_status($legacy) && $legacy['merchant_id'] === $merchant_id) {
            delete_transient(self::LEGACY_MERCHANT_STATUS_TRANSIENT);
            // Unknown age: keep it for readers, but let the settings page refresh it.
            return $this->angelleye_ppcp_store_merchant_status($merchant_id, $legacy, 0);
        }
        return null;
    }

    private function angelleye_ppcp_store_merchant_status($merchant_id, $status, $fetched_at = null) {
        $all = get_option(self::MERCHANT_STATUS_OPTION, array());
        if (!is_array($all)) {
            $all = array();
        }
        // Keep only the configured sandbox and live merchants.
        $keep = array_filter(array($merchant_id, $this->setting_obj->get('sandbox_merchant_id', ''), $this->setting_obj->get('live_merchant_id', '')));
        $all = array_intersect_key($all, array_flip($keep));
        $all[$merchant_id] = array(
            'status' => $status,
            'fetched_at' => null === $fetched_at ? time() : (int) $fetched_at,
        );
        update_option(self::MERCHANT_STATUS_OPTION, $all, true);
        return $all[$merchant_id];
    }

    /**
     * Keeps the stored status but makes the next settings page load refresh it,
     * e.g. after the merchant returns from PayPal onboarding.
     */
    public static function angelleye_ppcp_mark_merchant_status_stale() {
        $all = get_option(self::MERCHANT_STATUS_OPTION, array());
        if (is_array($all) && !empty($all)) {
            foreach ($all as $merchant_id => $record) {
                $all[$merchant_id]['fetched_at'] = 0;
                delete_transient(self::MERCHANT_STATUS_RETRY_TRANSIENT . $merchant_id);
            }
            update_option(self::MERCHANT_STATUS_OPTION, $all, true);
        }
        delete_transient(self::LEGACY_MERCHANT_STATUS_TRANSIENT);
    }

    /**
     * Removes the stored status. Only for disconnect or a sandbox/live switch.
     */
    public static function angelleye_ppcp_clear_merchant_status() {
        $all = get_option(self::MERCHANT_STATUS_OPTION, array());
        if (is_array($all)) {
            foreach (array_keys($all) as $merchant_id) {
                delete_transient(self::MERCHANT_STATUS_RETRY_TRANSIENT . $merchant_id);
            }
        }
        delete_option(self::MERCHANT_STATUS_OPTION);
        delete_transient(self::LEGACY_MERCHANT_STATUS_TRANSIENT);
    }

    public function angelleye_ppcp_get_connected_merchant_id() {
        $is_sandbox = 'yes' === $this->setting_obj->get('testmode', 'no');
        return $this->setting_obj->get($is_sandbox ? 'sandbox_merchant_id' : 'live_merchant_id', '');
    }

    public function angelleye_ppcp_schedule_merchant_status_refresh() {
        if (wp_doing_ajax() || !function_exists('as_has_scheduled_action') || !function_exists('as_schedule_recurring_action')) {
            return;
        }
        if (empty($this->angelleye_ppcp_get_connected_merchant_id())) {
            return;
        }
        if (!as_has_scheduled_action(self::MERCHANT_STATUS_REFRESH_HOOK, array(), 'paypal-for-woocommerce')) {
            as_schedule_recurring_action(time() + DAY_IN_SECONDS, DAY_IN_SECONDS, self::MERCHANT_STATUS_REFRESH_HOOK, array(), 'paypal-for-woocommerce');
        }
    }

    public function angelleye_ppcp_scheduled_merchant_status_refresh() {
        $merchant_id = $this->angelleye_ppcp_get_connected_merchant_id();
        if (!empty($merchant_id)) {
            $this->angelleye_track_seller_onboarding_status_from_cache($merchant_id, true);
        }
    }

    /**
     * The multi-account onboarding return URL is public, so it is only
     * accepted for a multi-account post with the token issued for it.
     */
    private function angelleye_ppcp_is_valid_multi_account_onboard_request($post_id, $onboard_token) {
        if (empty($post_id) || empty($onboard_token) || 'microprocessing' !== get_post_type($post_id)) {
            return false;
        }
        $stored = get_post_meta($post_id, self::MULTI_ACCOUNT_ONBOARD_TOKEN_META, true);
        if (!is_array($stored) || empty($stored['hash']) || empty($stored['expires']) || time() > (int) $stored['expires']) {
            return false;
        }
        return hash_equals($stored['hash'], hash('sha256', $onboard_token));
    }

    public function is_valid_site_request() {
        if (!isset($_REQUEST['section']) || !in_array(sanitize_text_field(wp_unslash($_REQUEST['section'])), array('angelleye_ppcp'), true)) {
            return false;
        }
        if (!current_user_can('manage_options')) {
            return false;
        }
        return true;
    }

    public function angelleye_is_apple_pay_approved($result) {
        if (isset($result['products']) && isset($result['capabilities']) && !empty($result['products'])) {
            foreach ($result['products'] as $product) {
                if (isset($product['vetting_status']) && ('SUBSCRIBED' === $product['vetting_status'] || 'APPROVED' === $product['vetting_status']) && isset($product['capabilities']) && is_array($product['capabilities']) && in_array('APPLE_PAY', $product['capabilities'])) {
                    foreach ($result['capabilities'] as $key => $capabilities) {
                        if (isset($capabilities['name']) && 'APPLE_PAY' === $capabilities['name'] && 'ACTIVE' === $capabilities['status']) {
                            return true;
                        }
                    }
                }
            }
        }
        return false;
    }

    public function angelleye_is_google_pay_approved($result) {
        if (isset($result['products']) && isset($result['capabilities']) && !empty($result['products'])) {
            foreach ($result['products'] as $key => $product) {
                if (isset($product['vetting_status']) && ('SUBSCRIBED' === $product['vetting_status'] || 'APPROVED' === $product['vetting_status']) && isset($product['capabilities']) && is_array($product['capabilities']) && in_array('GOOGLE_PAY', $product['capabilities'])) {
                    foreach ($result['capabilities'] as $capabilities) {
                        if (isset($capabilities['name']) && 'GOOGLE_PAY' === $capabilities['name'] && 'ACTIVE' === $capabilities['status']) {
                            return true;
                        }
                    }
                }
            }
        }
        return false;
    }

    public function angelleye_ppcp_is_fee_enable($response) {
        try {
            if (!empty($response)) {
                if (isset($response['oauth_integrations']['0']['integration_type']) && 'OAUTH_THIRD_PARTY' === $response['oauth_integrations']['0']['integration_type']) {
                    if (isset($response['oauth_integrations']['0']['oauth_third_party']['0']['scopes']) && is_array($response['oauth_integrations']['0']['oauth_third_party']['0']['scopes'])) {
                        foreach ($response['oauth_integrations']['0']['oauth_third_party']['0']['scopes'] as $key => $scope) {
                            if (strpos($scope, 'payments/partnerfee') !== false) {
                                return true;
                            }
                        }
                    }
                }
            }
            return false;
        } catch (Exception $ex) {

        }
    }

    public function angelleye_ppcp_onboard_email_sendy_subscription() {
        if (!current_user_can('manage_woocommerce') || false === check_ajax_referer('angelleye-admin-ajax', 'security', false)) {
            wp_send_json_error(null, 403);
        }
        global $wp;
        if (!empty($_SERVER['HTTP_REFERER'])) {
            $current_url = $_SERVER['HTTP_REFERER'];
        } else {
            $current_url = home_url(add_query_arg(array(), $wp->request));
        }
        $url = 'https://sendy.angelleye.com/subscribe';
        $response = wp_remote_post($url, array(
                'method' => 'POST',
                'timeout' => 45,
                'redirection' => 5,
                'httpversion' => '1.0',
                'blocking' => true,
                'headers' => array(),
                'body' => array('list' => 'oV0I12rDwJdMDL2jYzvwPQ',
                    'boolean' => 'true',
                    'email' => $_POST['email'],
                    'gdpr' => 'true',
                    'silent' => 'true',
                    'api_key' => 'qFcoVlU2uG3AMYabNTrC',
                    'referrer' => $current_url
                ),
                'cookies' => array()
            )
        );
        if (is_wp_error($response)) {
            wp_send_json(wp_remote_retrieve_body($response));
        } else {
            $body = wp_remote_retrieve_body($response);
            $apiResponse = strval($body);
            switch ($apiResponse) {
                case 'true':
                case '1':
                    prepareResponse("true", 'Thank you for subscribing!');
                case 'Already subscribed.':
                    prepareResponse("true", 'Already subscribed!');
                default:
                    prepareResponse("false", $apiResponse);
            }
        }
    }

    public function angelleye_display_paypal_signup_button($url, $id, $label) {
        if($label === 'multi_account') {
            ?><a target="_blank" class="button-primary" id="<?php echo esc_attr($id); ?>" data-paypal-onboard-complete="onboardingCallback" href="<?php echo esc_url($url); ?>" data-paypal-button="true"><?php echo esc_html(__('CONNECT MY PAYPAL ACCOUNT', 'paypal-for-woocommerce')); ?></a> <?php
        } else {
            ?><a target="_blank" class="button-primary" id="<?php echo esc_attr($id); ?>" data-paypal-onboard-complete="onboardingCallback" href="<?php echo esc_url($url); ?>" data-paypal-button="true"><?php echo esc_html($label); ?></a> <?php
        }
    }

    public function angelleye_ppcp_display_seller_onboard_notice() {
        if (function_exists('woocommerce_output_all_notices')) {
            if (false !== get_transient('angelleye_ppcp_multi_account_seller_onboarding_process_done')) {
                if (function_exists('wc_add_notice')) {
                    wc_add_notice(sprintf(esc_html__('Your PayPal account has been connected successfully and you are ready to rock! You may now list your products/services for sale on %s and payments will be sent directly to you.', 'paypal-for-woocommerce'), wp_specialchars_decode(get_option('blogname'), ENT_QUOTES)), 'success');
                    delete_transient('angelleye_ppcp_multi_account_seller_onboarding_process_done');
                }
            }

        }
    }
}
