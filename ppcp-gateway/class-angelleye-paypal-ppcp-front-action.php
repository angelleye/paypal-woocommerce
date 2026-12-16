<?php

defined('ABSPATH') || exit;

class AngellEYE_PayPal_PPCP_Front_Action {

    public static bool $is_user_logged_in_before_checkout;
    public static string $checkout_started_from;
    private $angelleye_ppcp_plugin_name;
    public $api_log;
    public AngellEYE_PayPal_PPCP_Payment $payment_request;
    public $setting_obj;
    public AngellEYE_PayPal_PPCP_Smart_Button $smart_button;
    protected static $_instance = null;
    public $procceed = 1;
    public $reject = 2;
    public $retry = 3;
    public $is_sandbox;
    public $merchant_id;
    public $dcc_applies;
    public $paymentaction;
    public $title;
    public $advanced_card_payments;
    public $three_d_secure_contingency;
    public $product;
    public $skip_final_review;

    public static function instance() {
        if (is_null(self::$_instance)) {
            self::$_instance = new self();
        }
        return self::$_instance;
    }

    public function __construct() {
        self::$is_user_logged_in_before_checkout = function_exists('is_user_logged_in') && is_user_logged_in();
        $this->angelleye_ppcp_plugin_name = 'angelleye_ppcp';
        $this->angelleye_ppcp_load_class();
        $this->paymentaction = $this->setting_obj->get('paymentaction', 'capture');
        $this->title = $this->setting_obj->get('title', AE_PPCP_NAME . ' - Built by Angelleye');
        $this->advanced_card_payments = 'yes' === $this->setting_obj->get('enable_advanced_card_payments', 'no');
        $this->is_sandbox = 'yes' === $this->setting_obj->get('testmode', 'no');
        if ($this->dcc_applies->for_country_currency() === false) {
            $this->advanced_card_payments = false;
        }
        $this->three_d_secure_contingency = $this->setting_obj->get('3d_secure_contingency', 'SCA_WHEN_REQUIRED');
        // Check for our own callback only, so another callback on this hook does not stop it from registering.
        if (!has_action('woocommerce_api_' . strtolower('AngellEYE_PayPal_PPCP_Front_Action'), array($this, 'handle_wc_api'))) {
            add_action('woocommerce_api_' . strtolower('AngellEYE_PayPal_PPCP_Front_Action'), array($this, 'handle_wc_api'));
        }

        add_filter('woocommerce_currency', array($this, 'angelleye_get_scm_current_woocommerce_currency'), 99, 1);

        add_action("woocommerce_checkout_create_order", array($this, "angelleye_convert_order_prices_to_active_currency"), 9999, 2);

        add_action('set_logged_in_cookie', [$this, 'handle_logged_in_cookie_nonce_on_checkout'], 1000, 6);
    }

    public function angelleye_ppcp_load_class() {
        try {
            if (!class_exists('WC_Gateway_PPCP_AngellEYE_Settings')) {
                include_once PAYPAL_FOR_WOOCOMMERCE_PLUGIN_DIR . '/ppcp-gateway/class-wc-gateway-ppcp-angelleye-settings.php';
            }
            if (!class_exists('AngellEYE_PayPal_PPCP_Log')) {
                include_once PAYPAL_FOR_WOOCOMMERCE_PLUGIN_DIR . '/ppcp-gateway/class-angelleye-paypal-ppcp-log.php';
            }
            if (!class_exists('AngellEYE_PayPal_PPCP_Payment')) {
                include_once ( PAYPAL_FOR_WOOCOMMERCE_PLUGIN_DIR . '/ppcp-gateway/class-angelleye-paypal-ppcp-payment.php');
            }
            if (!class_exists('AngellEYE_PayPal_PPCP_DCC_Validate')) {
                include_once ( PAYPAL_FOR_WOOCOMMERCE_PLUGIN_DIR . '/ppcp-gateway/class-angelleye-paypal-ppcp-dcc-validate.php');
            }
            if (!class_exists('AngellEYE_PayPal_PPCP_Smart_Button')) {
                include_once ( PAYPAL_FOR_WOOCOMMERCE_PLUGIN_DIR . '/ppcp-gateway/class-angelleye-paypal-ppcp-smart-button.php');
            }
            $this->setting_obj = WC_Gateway_PPCP_AngellEYE_Settings::instance();
            $this->api_log = AngellEYE_PayPal_PPCP_Log::instance();
            $this->payment_request = AngellEYE_PayPal_PPCP_Payment::instance();
            $this->dcc_applies = AngellEYE_PayPal_PPCP_DCC_Validate::instance();
            $this->smart_button = AngellEYE_PayPal_PPCP_Smart_Button::instance();
        } catch (Exception $ex) {
            $this->api_log->log("The exception was created on line: " . $ex->getFile() . ' ' . $ex->getLine(), 'error');
            $this->api_log->log($ex->getMessage(), 'error');
        }
    }

    /**
     * This hook adds the logged in user data in cookie so that any function that creates the nonce will get latest
     * nonce data without needing to trigger another api call to get valid nonce.
     * @param $logged_in_cookie
     * @param $expire
     * @param $expiration
     * @param $user_id
     * @param $scheme
     * @param $token
     */
    function handle_logged_in_cookie_nonce_on_checkout($logged_in_cookie, $expire, $expiration, $user_id, $scheme, $token) {
        $_COOKIE[LOGGED_IN_COOKIE] = $logged_in_cookie;
    }

    public function handle_wc_api() {
        global $wp;
        if (!empty($_GET['angelleye_ppcp_action'])) {
            switch ($_GET['angelleye_ppcp_action']) {
                case "cancel_order":
                    AngellEye_Session_Manager::clear();
                    wp_redirect(wc_get_cart_url());
                    exit();
                case "create_order":
                    // clear any notices in woocommerce session so that next request can fulfil the updated request
                    // basically this is an edge case when first request fails due to any issue with error in session
                    // and a user tries to click place order button again.
                    wc_clear_notices();

                    global $woocommerce;
                    // Remove the shipping address override flag from session so that we can use the
                    // PayPal returned shipping address for other payment methods except google_pay
                    AngellEye_Session_Manager::unset('shipping_address_updated_from_callback');

                    // check if billing and shipping details posted from frontend then update cart
                    if (isset($_REQUEST['billing_address_source'])) {
                        $billing_address = json_decode(stripslashes($_REQUEST['billing_address_source']), true);
                        if (!empty($billing_address)) {
                            !empty($billing_address['addressLines'][0]) ? $woocommerce->customer->set_billing_address_1($billing_address['addressLines'][0]) : null;
                            !empty($billing_address['addressLines'][1]) ? $woocommerce->customer->set_billing_address_2($billing_address['addressLines'][1]) : null;
                            $woocommerce->customer->set_billing_first_name($billing_address['givenName']);
                            $woocommerce->customer->set_billing_last_name($billing_address['familyName']);
                            $woocommerce->customer->set_billing_postcode($billing_address['postalCode']);
                            $woocommerce->customer->set_billing_country($billing_address['countryCode']);
                            $woocommerce->customer->set_billing_city($billing_address['locality']);
                            $woocommerce->customer->set_billing_state($billing_address['administrativeArea']);
                        }
                    }
                    if (isset($_REQUEST['shipping_address_source'])) {
                        $shipping_address = json_decode(stripslashes($_REQUEST['shipping_address_source']), true);
                        if (!empty($shipping_address)) {
                            !empty($shipping_address['addressLines'][0]) ? $woocommerce->customer->set_shipping_address_1($shipping_address['addressLines'][0]) : null;
                            !empty($shipping_address['addressLines'][1]) ? $woocommerce->customer->set_shipping_address_2($shipping_address['addressLines'][1]) : null;
                            $woocommerce->customer->set_billing_email($shipping_address['emailAddress']);
                            $woocommerce->customer->set_shipping_first_name($shipping_address['givenName']);
                            $woocommerce->customer->set_shipping_last_name($shipping_address['familyName']);
                            $woocommerce->customer->set_shipping_postcode($shipping_address['postalCode']);
                            $woocommerce->customer->set_shipping_country($shipping_address['countryCode']);
                            $woocommerce->customer->set_shipping_city($shipping_address['locality']);
                            $woocommerce->customer->set_shipping_state($shipping_address['administrativeArea']);
                            // Apple Pay only honours "phone" in
                            // requiredShippingContactFields, so the shipping
                            // contact is the sole source of a phone number in
                            // the wallet flow - the billing contact never
                            // carries one. Feed it to billing as well, the same
                            // way emailAddress is borrowed above, and mirror it
                            // into $_POST: process_checkout() validates the raw
                            // post data and rejects the order outright when a
                            // required phone field is empty.
                            if (!empty($shipping_address['phoneNumber'])) {
                                $wallet_phone = wc_clean($shipping_address['phoneNumber']);
                                if (method_exists($woocommerce->customer, 'set_shipping_phone')) {
                                    $woocommerce->customer->set_shipping_phone($wallet_phone);
                                }
                                if (empty($_POST['shipping_phone'])) {
                                    $_POST['shipping_phone'] = $wallet_phone;
                                }
                                if (empty($_POST['billing_phone'])) {
                                    $woocommerce->customer->set_billing_phone($wallet_phone);
                                    $_POST['billing_phone'] = $wallet_phone;
                                }
                            }
                        }
                    }

                    // Only when the wallet repriced the sheet; otherwise the
                    // posted fields are what the buyer approved.
                    if (!empty($_POST['angelleye_ppcp_wallet_address_authoritative'])) {
                        $this->angelleye_ppcp_apply_wallet_address_to_post(
                                $billing_address ?? null,
                                $shipping_address ?? null
                        );
                    }

                    $request_from_page = $_GET['from'] ?? '';

                    AngellEye_Session_Manager::set('from', $request_from_page);

                    self::$checkout_started_from = $request_from_page;

                    if ('pay_page' === $request_from_page) {
                        $woo_order_id = $_POST['woo_order_id'];
                        if (isset(WC()->session) && !WC()->session->has_session()) {
                            WC()->session->set_customer_session_cookie(true);
                        }
                        WC()->session->set('order_awaiting_payment', $woo_order_id);
                        $order = wc_get_order($woo_order_id);
                        do_action('woocommerce_before_pay_action', $order);
                        $error_messages = wc_get_notices('error');
                        wc_clear_notices();
                        if (empty($error_messages)) {
                            $this->payment_request->angelleye_ppcp_create_order_request($woo_order_id);
                        } else {
                            $errors = [];
                            foreach ($error_messages as $error) {
                                $errors[] = $error['notice'];
                            }
                            ob_start();
                            wp_send_json_error(array('messages' => $errors));
                        }
                        exit();
                    } elseif ('checkout' === $request_from_page) {
                        $checkout_source = isset($_REQUEST['angelleye_ppcp_checkout_source']) ? wc_clean(wp_unslash($_REQUEST['angelleye_ppcp_checkout_source'])) : '';
                        $is_checkout_top = 'checkout_top' === $checkout_source;
                        $is_checkout_regular = 'checkout_regular' === $checkout_source;
                        $is_block_checkout = 'block_checkout' === $checkout_source;

                        if (!$is_checkout_top && !$is_checkout_regular && !$is_block_checkout) {
                            $is_checkout_top = empty($_POST);
                            $is_checkout_regular = !$is_checkout_top;
                        }

                        if ($is_block_checkout) {
                            // WooCommerce Blocks checkout. This pre-flight call exists
                            // only to build a PayPal order against the current cart so
                            // the SDK has an order id to authorize against. All order
                            // validation, custom fields, extensions and process_payment
                            // routing happen later via the Store API /wc/store/v1/checkout
                            // POST that Blocks fires after our SDK onApprove callback
                            // returns the paypal_order_id via paymentMethodData.
                            self::$is_user_logged_in_before_checkout = is_user_logged_in();
                            if (isset($_POST['address']) && strlen($_POST['address']) > 2) {
                                $address_data = json_decode(stripslashes($_POST['address']), true);
                                if (is_array($address_data)) {
                                    if (!empty($address_data['billing']) && is_array($address_data['billing'])) {
                                        $b = $address_data['billing'];
                                        !empty($b['first_name']) && $woocommerce->customer->set_billing_first_name($b['first_name']);
                                        !empty($b['last_name']) && $woocommerce->customer->set_billing_last_name($b['last_name']);
                                        !empty($b['company']) && $woocommerce->customer->set_billing_company($b['company']);
                                        !empty($b['address_1']) && $woocommerce->customer->set_billing_address_1($b['address_1']);
                                        !empty($b['address_2']) && $woocommerce->customer->set_billing_address_2($b['address_2']);
                                        !empty($b['city']) && $woocommerce->customer->set_billing_city($b['city']);
                                        !empty($b['state']) && $woocommerce->customer->set_billing_state($b['state']);
                                        !empty($b['postcode']) && $woocommerce->customer->set_billing_postcode($b['postcode']);
                                        !empty($b['country']) && $woocommerce->customer->set_billing_country($b['country']);
                                        !empty($b['email']) && $woocommerce->customer->set_billing_email($b['email']);
                                        !empty($b['phone']) && $woocommerce->customer->set_billing_phone($b['phone']);
                                    }
                                    if (!empty($address_data['shipping']) && is_array($address_data['shipping'])) {
                                        $s = $address_data['shipping'];
                                        !empty($s['first_name']) && $woocommerce->customer->set_shipping_first_name($s['first_name']);
                                        !empty($s['last_name']) && $woocommerce->customer->set_shipping_last_name($s['last_name']);
                                        !empty($s['company']) && $woocommerce->customer->set_shipping_company($s['company']);
                                        !empty($s['address_1']) && $woocommerce->customer->set_shipping_address_1($s['address_1']);
                                        !empty($s['address_2']) && $woocommerce->customer->set_shipping_address_2($s['address_2']);
                                        !empty($s['city']) && $woocommerce->customer->set_shipping_city($s['city']);
                                        !empty($s['state']) && $woocommerce->customer->set_shipping_state($s['state']);
                                        !empty($s['postcode']) && $woocommerce->customer->set_shipping_postcode($s['postcode']);
                                        !empty($s['country']) && $woocommerce->customer->set_shipping_country($s['country']);
                                    }
                                    $woocommerce->customer->save();
                                }
                            }
                            if (!empty($_POST['angelleye_ppcp_payment_method_title'])) {
                                AngellEye_Session_Manager::set('payment_method_title', wc_clean(wp_unslash($_POST['angelleye_ppcp_payment_method_title'])));
                            }
                            if (!empty($_POST['payment_method'])) {
                                AngellEye_Session_Manager::set('payment_method_id', wc_clean(wp_unslash($_POST['payment_method'])));
                            }
                            $this->payment_request->angelleye_ppcp_create_order_request();
                            exit();
                        }

                        if ($is_checkout_regular) {
                            self::$is_user_logged_in_before_checkout = is_user_logged_in();
                            $address = array();
                            if (isset($_POST['address']) && strlen($_POST['address']) > 2) {
                                $address = array();
                                $address_data = json_decode(stripslashes($_POST['address']), true);
                                foreach ($address_data as $key => $address_value) {
                                    foreach ($address_value as $sub_key => $value) {
                                        $address[$key . '_' . $sub_key] = $value;
                                    }
                                }
                                if (isset($_POST['angelleye_ppcp_payment_method_title'])) {
                                    $address['angelleye_ppcp_payment_method_title'] = wc_clean($_POST['angelleye_ppcp_payment_method_title']);
                                }
                                if (isset($_POST['radio-control-wc-payment-method-options'])) {
                                    $address['radio-control-wc-payment-method-options'] = wc_clean($_POST['radio-control-wc-payment-method-options']);
                                    $address['payment_method'] = wc_clean($_POST['radio-control-wc-payment-method-options']);
                                }
                                AngellEye_Session_Manager::set('checkout_post', $address);
                                $_POST = $address;
                            } else {
                                self::$is_user_logged_in_before_checkout = is_user_logged_in();
                                AngellEye_Session_Manager::set('checkout_post', $_POST);
                                add_action('woocommerce_after_checkout_validation', array($this, 'maybe_start_checkout'), PHP_INT_MAX, 2);
                                WC()->checkout->process_checkout();
                                if (wc_notice_count('error') > 0) {
                                    WC()->session->set('reload_checkout', true);
                                    $error_messages_data = wc_get_notices('error');
                                    $error_messages = array();
                                    foreach ($error_messages_data as $key => $value) {
                                        $error_messages[] = $value['notice'];
                                    }
                                    wc_clear_notices();
                                    ob_start();
                                    wp_send_json_error(array('messages' => $error_messages));
                                }
                            }
                            add_action('woocommerce_after_checkout_validation', array($this, 'maybe_start_checkout'), PHP_INT_MAX, 2);
                            WC()->checkout->process_checkout();
                            if (wc_notice_count('error') > 0) {
                                WC()->session->set('reload_checkout', true);
                                $error_messages_data = wc_get_notices('error');
                                $error_messages = array();
                                foreach ($error_messages_data as $key => $value) {
                                    $error_messages[] = $value['notice'];
                                }
                                wc_clear_notices();
                                ob_start();
                                wp_send_json_error(array('messages' => $error_messages));
                            }
                        } else {
                            $_GET['from'] = 'checkout_top';
                            AngellEye_Session_Manager::set('from', 'checkout_top');
                            self::$checkout_started_from = 'checkout_top';
                            $this->payment_request->angelleye_ppcp_create_order_request();
                        }
                        exit();
                    } elseif ('product' === $request_from_page) {
                        try {
                            if (!class_exists('AngellEYE_PayPal_PPCP_Product')) {
                                include_once ( PAYPAL_FOR_WOOCOMMERCE_PLUGIN_DIR . '/ppcp-gateway/class-angelleye-paypal-ppcp-product.php');
                            }
                            $paymentMethod = $_REQUEST['angelleye_ppcp_payment_method_title'] ?? null;
                            $addToCart = $_REQUEST['angelleye_ppcp-add-to-cart'] ?? null;

                            if (!empty($addToCart) && angelleye_ppcp_get_order_total() > 0) {
                                $this->angelleye_ppcp_empty_cart_preserving_session();
                            }

                            if (angelleye_ppcp_get_order_total() === 0 && !empty($addToCart)) {
                                $this->product = AngellEYE_PayPal_PPCP_Product::instance();
                                $this->product::angelleye_ppcp_add_to_cart_action();
                            }
                            if (angelleye_ppcp_get_order_total() === 0) {
                                $wc_notice = __('Sorry, your session has expired.', 'paypal-for-woocommerce');
                                $all_notices = WC()->session->get('wc_notices', []);
                                if (wc_notice_count('error')) {
                                    wc_clear_notices();
                                    foreach ($all_notices['error'] as $notice) {
                                        $wc_notice = $notice['notice'] ?? $notice;
                                        break;
                                    }
                                }
                                wc_add_notice($wc_notice);
                                wp_send_json_error($wc_notice);
                            } else {
                                $this->payment_request->angelleye_ppcp_create_order_request();
                            }
                            exit();
                        } catch (Exception $ex) {
                            $this->api_log->log("The exception was created on line: " . $ex->getFile() . ' ' . $ex->getLine(), 'error');
                            $this->api_log->log($ex->getMessage(), 'error');
                        }
                    } else {
                        $this->payment_request->angelleye_ppcp_create_order_request();
                        exit();
                    }
                    break;
                case 'shipping_address_update':
                    global $woocommerce;
                    $paymentMethod = $_REQUEST['angelleye_ppcp_payment_method_title'] ?? null;
                    $woo_order_id = $_POST['woo_order_id'] ?? null;
                    $shipping_address = null;
                    if (isset($_REQUEST['shipping_address_source'])) {
                        $shipping_address = json_decode(stripslashes($_REQUEST['shipping_address_source']), true);
                        $shipping_address = $shipping_address['shippingDetails'] ?? null;
                        if (!empty($shipping_address)) {
                            AngellEye_Session_Manager::set('shipping_address_updated_from_callback', time());
                            !empty($shipping_address['addressLines'][0]) ? $woocommerce->customer->set_shipping_address_1($shipping_address['addressLines'][0]) : null;
                            !empty($shipping_address['address1']) ? $woocommerce->customer->set_shipping_address_1($shipping_address['address1']) : null;
                            !empty($shipping_address['addressLines'][1]) ? $woocommerce->customer->set_shipping_address_2($shipping_address['addressLines'][1]) : null;
                            !empty($shipping_address['address2']) ? $woocommerce->customer->set_shipping_address_2($shipping_address['address2']) : null;
                            isset($shipping_address['emailAddress']) && $woocommerce->customer->set_billing_email($shipping_address['emailAddress']);
                            isset($shipping_address['givenName']) && $woocommerce->customer->set_shipping_first_name($shipping_address['givenName']);
                            if (isset($shipping_address['name'])) {
                                $splitName = angelleye_split_name($shipping_address['name']);
                                $woocommerce->customer->set_shipping_first_name($splitName[0]);
                                $woocommerce->customer->set_shipping_last_name($splitName[1]);
                            }
                            isset($shipping_address['familyName']) && $woocommerce->customer->set_shipping_last_name($shipping_address['familyName']);
                            isset($shipping_address['postalCode']) && $woocommerce->customer->set_shipping_postcode($shipping_address['postalCode']);
                            isset($shipping_address['countryCode']) && $woocommerce->customer->set_shipping_country($shipping_address['countryCode']);
                            isset($shipping_address['locality']) && $woocommerce->customer->set_shipping_city($shipping_address['locality']);
                            isset($shipping_address['administrativeArea']) && $woocommerce->customer->set_shipping_state($shipping_address['administrativeArea']);
                            if (!empty($shipping_address['phoneNumber']) && method_exists($woocommerce->customer, 'set_shipping_phone')) {
                                $woocommerce->customer->set_shipping_phone(wc_clean($shipping_address['phoneNumber']));
                            }
                        }
                    }
                    // Google Pay sends the phone on the billing address and,
                    // when shipping is required, on the shipping contact too.
                    // Prefer the billing one and fall back to the shipping one.
                    $wallet_billing_phone = $shipping_address['phoneNumber'] ?? '';
                    if (isset($_REQUEST['billing_address_source'])) {
                        $billing_address = json_decode(stripslashes($_REQUEST['billing_address_source']), true);
                        $billing_address = $billing_address['billingDetails'] ?? null;
                        if (!empty($billing_address['phoneNumber'])) {
                            $wallet_billing_phone = $billing_address['phoneNumber'];
                        }
                        if (!empty($billing_address)) {
                            isset($billing_address['givenName']) && $woocommerce->customer->set_billing_first_name($billing_address['givenName']);

                            if (isset($billing_address['name'])) {
                                $splitName = angelleye_split_name($billing_address['name']);
                                $woocommerce->customer->set_billing_first_name($splitName[0]);
                                $woocommerce->customer->set_billing_last_name($splitName[1]);
                            }
                            isset($billing_address['familyName']) && $woocommerce->customer->set_billing_last_name($billing_address['familyName']);
                            !empty($billing_address['addressLines'][0]) ? $woocommerce->customer->set_billing_address_1($billing_address['addressLines'][0]) : null;
                            !empty($billing_address['address1']) ? $woocommerce->customer->set_billing_address_1($billing_address['address1']) : null;
                            !empty($billing_address['addressLines'][1]) ? $woocommerce->customer->set_billing_address_2($billing_address['addressLines'][1]) : null;
                            !empty($billing_address['address2']) ? $woocommerce->customer->set_billing_address_2($billing_address['address2']) : null;
                            isset($billing_address['emailAddress']) && $woocommerce->customer->set_billing_email($billing_address['emailAddress']);
                            isset($billing_address['postalCode']) && $woocommerce->customer->set_billing_postcode($billing_address['postalCode']);
                            isset($billing_address['countryCode']) && $woocommerce->customer->set_billing_country($billing_address['countryCode']);
                            isset($billing_address['locality']) && $woocommerce->customer->set_billing_city($billing_address['locality']);
                            isset($billing_address['administrativeArea']) && $woocommerce->customer->set_billing_state($billing_address['administrativeArea']);
                        }
                    }
                    if (!empty($wallet_billing_phone)) {
                        $woocommerce->customer->set_billing_phone(wc_clean($wallet_billing_phone));
                    }
                    $orderTotal = WC()->cart->get_total('');
                    $addToCart = $_REQUEST['angelleye_ppcp-add-to-cart'] ?? null;
                    // Empty the cart before re-adding so a product that is already in the cart
                    // is not counted twice, which doubled the Google Pay/Apple Pay total when
                    // the shipping-address-update callback fired for an item already in the cart.
                    // Mirrors the guard used in the create_order branch above. The session-clear
                    // listener is suspended: this callback also runs after the buyer authorizes
                    // the payment, and clearing the PPCP session here loses reference_id and
                    // aborts the capture in the subsequent direct_capture request.
                    if (!empty($addToCart) && angelleye_ppcp_get_order_total() > 0) {
                        $this->angelleye_ppcp_empty_cart_preserving_session();
                    }
                    if (!empty($addToCart) && angelleye_ppcp_get_order_total() === 0) {
                        try {
                            if (!class_exists('AngellEYE_PayPal_PPCP_Product')) {
                                include_once ( PAYPAL_FOR_WOOCOMMERCE_PLUGIN_DIR . '/ppcp-gateway/class-angelleye-paypal-ppcp-product.php');
                            }
                            $this->product = AngellEYE_PayPal_PPCP_Product::instance();
                            $this->product::angelleye_ppcp_add_to_cart_action();
                        } catch (Exception $ex) {
                            $this->api_log->log("The exception was created on line: " . $ex->getFile() . ' ' . $ex->getLine(), 'error');
                            $this->api_log->log($ex->getMessage(), 'error');
                        }
                    }
                    // After any add-to-cart rebuild above, which discards
                    // whatever was calculated before it.
                    $this->angelleye_ppcp_sync_wallet_tax_location($shipping_address ?? null);
                    if (!empty($woo_order_id)) {
                        $order = wc_get_order($woo_order_id);
                        if (is_a($order, 'WC_Order')) {
                            $response = $this->payment_request->ae_get_updated_checkout_payment_data($order);
                        } else {
                            $response = [
                                'status' => false,
                                'message' => __('Order ID is invalid', 'woocommerce')
                            ];
                        }
                    } else {
                        $response = $this->payment_request->ae_get_updated_checkout_payment_data();
                    }
                    wp_send_json($response);
                    break;
                case "cart_totals":
                    // Read only: the cart totals the mini cart wallet sheets
                    // open with, fetched again after the cart changes.
                    wp_send_json($this->payment_request->ae_get_updated_checkout_payment_data());
                    break;
                case "handle_js_errors":
                    if ('disabled' === $this->setting_obj->get('debug', 'everything')) {
                        break;
                    }
                    // Redacted here too, for browsers still running a cached script.
                    $_POST = $this->angelleye_ppcp_redact_log_data(json_decode(file_get_contents('php://input'), true));
                    if (isset($_POST['error']['msg']) && isset($_POST['error']['source']) && isset($_POST['error']['line'])) {
                        $errorLine = substr(html_entity_decode($_POST['error']['msg'], ENT_QUOTES), 0, 1000) . ', file: ' . $_POST['error']['source'] . ', line:' . $_POST['error']['line'];
                        if (!empty($_POST['error']['stack']) && is_string($_POST['error']['stack'])) {
                            $errorLine .= "\nStack: " . substr($_POST['error']['stack'], 0, 2000);
                        }
                    } else {
                        $errorLine = !empty($_POST['error']) ? print_r($_POST['error'], true) : '';
                    }
                    if (isset($_POST['logTrace'])) {
                        $errorLine .= "\nLog Trace: " . print_r($_POST['logTrace'], true);
                    }
                    wc_get_logger()->error($errorLine, array('source' => 'angelleye_ppcp_js_errors'));
                    break;
                case "cc_capture":
                    wc_clear_notices();
                    // Required for order pay form, as there will be no data in session
                    AngellEye_Session_Manager::set('paypal_order_id', wc_clean($_GET['paypal_order_id']));

                    $from = AngellEye_Session_Manager::get('from', '');

                    if (!class_exists('WC_Gateway_PPCP_AngellEYE_Settings')) {
                        include_once PAYPAL_FOR_WOOCOMMERCE_PLUGIN_DIR . '/ppcp-gateway/class-wc-gateway-ppcp-angelleye-settings.php';
                    }
                    $this->setting_obj = WC_Gateway_PPCP_AngellEYE_Settings::instance();
                    $this->skip_final_review = 'yes' === $this->setting_obj->get('skip_final_review', 'no');

                    if ('checkout_top' === $from && !$this->skip_final_review) {
                        if (ob_get_length()) {
                            ob_end_clean();
                        }
                        WC()->session->set('reload_checkout', true);
                        wp_send_json_success(array(
                            'result' => 'success',
                            'redirect' => add_query_arg(array('paypal_order_id' => wc_clean($_GET['paypal_order_id']), 'utm_nooverride' => '1', 'wfacp_is_checkout_override' => 'yes'), untrailingslashit(wc_get_checkout_url())),
                        ));
                        exit();
                    } else {
                        $this->angelleye_ppcp_cc_capture();
                    }
                    break;
                case "saved_card_3ds_return":
                    $this->angelleye_ppcp_saved_card_3ds_return();
                    break;
                case "direct_capture":
                    AngellEye_Session_Manager::set('paypal_order_id', wc_clean($_GET['paypal_order_id']));
                    AngellEye_Session_Manager::set('paypal_payer_id', wc_clean($_GET['paypal_payer_id']));
                    $this->angelleye_ppcp_direct_capture();
                    break;
                case "regular_capture":
                    $this->angelleye_ppcp_regular_capture();
                    break;
                case "regular_cancel":
                    AngellEye_Session_Manager::clear();
                    wp_redirect(wc_get_checkout_url());
                    exit();
                    break;
                case "paypal_create_payment_token":
                    $this->payment_request->angelleye_ppcp_paypal_create_payment_token();
                    exit();
                case "paypal_create_payment_token_free_signup_with_free_trial":
                    $this->payment_request->angelleye_ppcp_paypal_create_payment_token_free_signup_with_free_trial();
                    exit();
                case "advanced_credit_card_create_payment_token":
                    // Token is saved against the current user, so a guest call is never valid.
                    if (!is_user_logged_in()) {
                        wp_send_json(['result' => 'failure', 'redirect' => wc_get_page_permalink('myaccount')], 403);
                    }
                    if ('change_payment' === wc_clean(wp_unslash($_GET['from'] ?? '')) && !wp_verify_nonce(wc_clean(wp_unslash($_GET['security'] ?? '')), 'angelleye_ppcp_change_payment_token')) {
                        wp_send_json(['result' => 'failure'], 403);
                    }
                    $this->payment_request->angelleye_ppcp_advanced_credit_card_create_payment_token();
                    exit();
                case "advanced_credit_card_create_payment_token_free_signup_with_free_trial":
                    $this->payment_request->angelleye_ppcp_advanced_credit_card_create_payment_token_free_signup_with_free_trial();
                    exit();
                case "advanced_credit_card_create_payment_token_sub_change_payment":
                    $this->payment_request->angelleye_ppcp_advanced_credit_card_create_payment_token_sub_change_payment();
                    exit();
                case "paypal_create_payment_token_sub_change_payment":
                    $this->payment_request->angelleye_ppcp_paypal_create_payment_token_sub_change_payment();
                    exit();
                case "update_cart_oncancel":
                    if (!empty($_REQUEST['angelleye_ppcp-add-to-cart']) && is_numeric((int) $_REQUEST['angelleye_ppcp-add-to-cart'])) {
                        if (class_exists('WooCommerce')) {
                            $error_messages = wc_get_notices('error');
                            wc_clear_notices();
                            $product_id = sanitize_text_field($_REQUEST['angelleye_ppcp-add-to-cart']);
                            $quantity = !empty($_REQUEST['quantity']) ? sanitize_text_field($_REQUEST['quantity']) : 0;
                            $cart = WC()->cart;
                            foreach ($cart->get_cart() as $cart_item_key => $cart_item) {
                                if (!empty($cart_item['product_id']) && $cart_item['product_id'] == $product_id) {
                                    $updated_quantity = $cart_item['quantity'] - $quantity;
                                    if ($updated_quantity > 0) {
                                        $cart->set_quantity($cart_item_key, $updated_quantity);
                                    } else {
                                        $cart->remove_cart_item($cart_item_key);
                                    }
                                }
                            }
                            $cart->calculate_totals();
                            if (ob_get_length()) {
                                ob_end_clean();
                            }
                            wp_send_json(['status' => true]);
                        }
                    }
                    if (ob_get_length()) {
                        ob_end_clean();
                    }
                    wp_send_json(['status' => false]);
                    exit();
                case "angelleye_ppcp_cc_setup_tokens":
                    // Only used on My Account > Add payment method and subscription Change payment, so a guest call is never valid.
                    if (!is_user_logged_in() || !wp_verify_nonce(wc_clean(wp_unslash($_GET['security'] ?? '')), 'angelleye_ppcp_cc_setup_tokens')) {
                        wp_send_json(['result' => 'failure'], 403);
                    }
                    $this->payment_request->angelleye_ppcp_advanced_credit_card_setup_tokens();
                    exit();
                case "install_shipment_plugin":
                case "install_pfwma_plugin":
                    // wc-api is public, so these installers must check the caller themselves.
                    if (!current_user_can('install_plugins') || !current_user_can('activate_plugins') || !wp_verify_nonce(wc_clean(wp_unslash($_GET['_wpnonce'] ?? '')), 'angelleye_ppcp_install_companion_plugin')) {
                        wp_die(__('You are not allowed to install plugins on this site.', 'paypal-for-woocommerce'), '', array('response' => 403));
                    }
                    if ('install_shipment_plugin' === $_GET['angelleye_ppcp_action']) {
                        $this->install_shipment_tracking_plugin();
                    } else {
                        $this->install_pfwma_plugin();
                    }
                    exit();
            }
        }
    }

    public function angelleye_ppcp_regular_capture() {
        if (isset($_GET['token']) && !empty($_GET['token'])) {
            AngellEye_Session_Manager::set('paypal_order_id', wc_clean($_GET['token']));
        } else {
            wp_redirect(wc_get_checkout_url());
            exit();
        }
        $order_id = angelleye_ppcp_get_awaiting_payment_order_id();
        if (angelleye_ppcp_is_valid_order($order_id) === false || empty($order_id)) {
            wp_redirect(wc_get_checkout_url());
            exit();
        }
        $this->paymentaction = apply_filters('angelleye_ppcp_paymentaction', $this->paymentaction, $order_id);
        $order = wc_get_order($order_id);
        if ($this->paymentaction === 'capture') {
            $is_success = $this->payment_request->angelleye_ppcp_order_capture_request($order_id, $need_to_update_order = false);
        } else {
            $is_success = $this->payment_request->angelleye_ppcp_order_auth_request($order_id);
        }
        $order->update_meta_data('_paymentaction', $this->paymentaction);
        $order->update_meta_data('_enviorment', ($this->is_sandbox) ? 'sandbox' : 'live');
        $order->save_meta_data();
        AngellEye_Session_Manager::clear();
        if ($is_success) {
            WC()->cart->empty_cart();
            wp_redirect($this->angelleye_ppcp_get_return_url($order));
        } else {
            // set this to null so that frontend third party plugin doesn't trigger reload on update_order_review ajax call
            WC()->session->set('reload_checkout', null);

            wp_redirect(wc_get_checkout_url());
        }
        exit();
    }

    /**
     * The cc_capture response for a payment that was not taken. By default the
     * error stays in the session for the page the buyer is sent to. A caller
     * that stays on the page (angelleye_ppcp_return_messages=yes, used by
     * Google Pay to answer its sheet) gets the error in the response instead.
     *
     * @param string $redirect
     * @return array
     */
    private function angelleye_ppcp_capture_failure_response($redirect) {
        $response = array(
            'result' => 'failure',
            'redirect' => $redirect,
        );
        if (isset($_GET['angelleye_ppcp_return_messages']) && 'yes' === $_GET['angelleye_ppcp_return_messages']) {
            $response['messages'] = wc_print_notices(true);
        }
        return $response;
    }

    public function angelleye_ppcp_get_return_url($order = null) {
        if ($order) {
            $return_url = $order->get_checkout_order_received_url();
        } else {
            $return_url = wc_get_endpoint_url('order-received', '', wc_get_checkout_url());
        }

        return apply_filters('woocommerce_get_return_url', $return_url, $order);
    }

    public function angelleye_ppcp_cc_capture() {
        try {
            $this->paymentaction = apply_filters('angelleye_ppcp_paymentaction', $this->paymentaction, null);
            $angelleye_ppcp_paypal_order_id = AngellEye_Session_Manager::get('paypal_order_id', false);
            if (!empty($angelleye_ppcp_paypal_order_id)) {
                $order_id = angelleye_ppcp_get_awaiting_payment_order_id();
                if (!$order_id) {
                    // The session can lose order_awaiting_payment between create_order and
                    // capture (e.g. a concurrent request saving an older copy of the session).
                    // Reuse the order this PayPal order was created for instead of creating
                    // a duplicate one.
                    $order_id = angelleye_ppcp_get_unpaid_order_id_by_paypal_order_id($angelleye_ppcp_paypal_order_id);
                    if ($order_id) {
                        WC()->session->set('order_awaiting_payment', $order_id);
                        $this->api_log->log(sprintf('cc_capture: order_awaiting_payment was missing from the session, reusing order #%s found by PayPal order id %s.', $order_id, $angelleye_ppcp_paypal_order_id));
                    }
                }
                $order = wc_get_order($order_id);
                if ($order === false) {
                    if (!class_exists('AngellEYE_PayPal_PPCP_Checkout')) {
                        include_once PAYPAL_FOR_WOOCOMMERCE_PLUGIN_DIR . '/ppcp-gateway/class-angelleye-paypal-ppcp-checkout.php';
                    }
                    $ppcp_checkout = AngellEYE_PayPal_PPCP_Checkout::instance();
                    try {
                        $order_id = $ppcp_checkout->angelleye_ppcp_create_order();
                        $order = wc_get_order($order_id);
                    } catch (Exception $exception) {
                        AngellEye_Session_Manager::unset('paypal_transaction_details');
                        AngellEye_Session_Manager::unset('paypal_order_id');
                        remove_filter('woocommerce_get_checkout_url', [$this->smart_button, 'angelleye_ppcp_woocommerce_get_checkout_url']);
                        wc_add_notice($exception->getMessage(), 'error');
                        // Clear any warnings from the error buffer before sending a final JSON response to the frontend.
                        if (ob_get_length()) {
                            ob_end_clean();
                        }
                        wp_send_json_success($this->angelleye_ppcp_capture_failure_response(ae_get_checkout_url()));
                        exit();
                    }
                }
                $liability_shift_result = 1;
                if ($this->angelleye_ppcp_is_google_pay_payment($order)) {
                    // Google Pay runs 3D Secure without Advanced Card Payments, and needs
                    // the order as it is after the challenge.
                    $liability_shift_result = $this->angelleye_ppcp_google_pay_liability_shift($order, $angelleye_ppcp_paypal_order_id);
                } elseif ($this->advanced_card_payments) {
                    $api_response = AngellEye_Session_Manager::get('paypal_transaction_details');
                    if (empty($api_response)) {
                        $api_response = $this->payment_request->angelleye_ppcp_get_checkout_details($angelleye_ppcp_paypal_order_id);
                    }
                    $liability_shift_result = $this->angelleye_ppcp_liability_shift($order, $api_response);
                }
                if ($liability_shift_result === 1) {
                    if ($this->paymentaction === 'capture') {
                        $is_success = $this->payment_request->angelleye_ppcp_order_capture_request($order_id, true);
                    } else {
                        $is_success = $this->payment_request->angelleye_ppcp_order_auth_request($order_id);
                    }
                    $order->update_meta_data('_paymentaction', $this->paymentaction);
                    $order->update_meta_data('_enviorment', ($this->is_sandbox) ? 'sandbox' : 'live');
                    $order->save_meta_data();
                } elseif ($liability_shift_result === 2) {
                    $is_success = false;
                    wc_add_notice(__('Your card issuer could not verify this payment. Please try again or use a different card.', 'paypal-for-woocommerce'), 'error');
                } elseif ($liability_shift_result === 3) {
                    $is_success = false;
                    wc_add_notice(__('We could not verify your card. Please try again.', 'paypal-for-woocommerce'), 'error');
                }
                if ($is_success) {
                    WC()->cart->empty_cart();
                    AngellEye_Session_Manager::clear();
                    if (ob_get_length())
                        ob_end_clean();
                    $result = array(
                        'result' => 'success',
                        'redirect' => apply_filters('woocommerce_get_return_url', $order->get_checkout_order_received_url(), $order),
                    );
                    // This direct-capture path bypasses WC_Checkout::process_order_payment(), so the
                    // woocommerce_payment_successful_result filter is never applied. Plugins like
                    // Germanized for WooCommerce hook that filter to send the order confirmation email
                    // immediately on order placement (legal requirement in DE). Apply it here so those
                    // integrations behave the same as the standard checkout flow.
                    $result = angelleye_ppcp_trigger_payment_successful_result($result, $order);
                    wp_send_json_success($result);
                } else {
                    AngellEye_Session_Manager::clear();
                    if (ob_get_length()) {
                        ob_end_clean();
                    }
                    // set this to null so that frontend third party plugin doesn't trigger reload on update_order_review ajax call
                    WC()->session->set('reload_checkout', null);
                    if (isset($_GET['is_pay_page']) && 'yes' === $_GET['is_pay_page']) {
                        wp_send_json_success($this->angelleye_ppcp_capture_failure_response($order->get_checkout_payment_url()));
                    } else {
                        remove_filter('woocommerce_get_checkout_url', [$this->smart_button, 'angelleye_ppcp_woocommerce_get_checkout_url']);
                        wp_send_json_success($this->angelleye_ppcp_capture_failure_response(ae_get_checkout_url()));
                    }
                }
                exit();
            }
        } catch (Exception $ex) {
            $this->api_log->log("The exception was created on line: " . $ex->getFile() . ' ' . $ex->getLine(), 'error');
            $this->api_log->log($ex->getMessage(), 'error');
        }
    }

    /**
     * Blank sensitive fields (account password, card fields) in a JS error
     * trace before it is written to the log: array keys that name one, and
     * url-encoded request bodies that contain one. Same pattern as
     * angelleyeJsErrorLogger.redact().
     *
     * @param mixed $data
     * @return mixed
     */
    private function angelleye_ppcp_redact_log_data($data) {
        $sensitive = '(?:password|passwd|card-number|card-cvc|card-expiry|cvv)';
        if (is_array($data)) {
            foreach ($data as $key => $value) {
                $data[$key] = is_string($key) && preg_match('/' . $sensitive . '/i', $key) ? '[redacted]' : $this->angelleye_ppcp_redact_log_data($value);
            }
        } elseif (is_string($data)) {
            $data = preg_replace('/(^|&)([^=&]*' . $sensitive . '[^=&]*)=[^&]*/i', '$1$2=[redacted]', $data);
        }
        return $data;
    }

    public function maybe_start_checkout($data, $errors = null) {
        try {
            foreach ($errors->errors as $code => $messages) {
                $data = $errors->get_error_data($code);
                foreach ($messages as $message) {
                    wc_add_notice($message, 'error', $data);
                }
            }
            if (0 === wc_notice_count('error')) {
                $this->angelleye_ppcp_set_customer_data($_POST);
            } else {
                $error_messages = array();
                $messages = wc_get_notices('error');
                if (!empty($messages)) {
                    foreach ($messages as $key => $message) {
                        $error_messages[] = $message['notice'];
                    }
                }
                if (empty($error_messages)) {
                    $error_messages = $errors->get_error_messages();
                }
                wc_clear_notices();
                if (ob_get_length()) {
                    ob_end_clean();
                }
                wp_send_json_error(array('messages' => $error_messages));
                exit;
            }
            if (is_used_save_payment_token() === false) {
                // check if an existing failed order is being processed.
                if (!class_exists('AngellEYE_PayPal_PPCP_Checkout')) {
                    include_once PAYPAL_FOR_WOOCOMMERCE_PLUGIN_DIR . '/ppcp-gateway/class-angelleye-paypal-ppcp-checkout.php';
                }
                /**
                 * @var AngellEYE_PayPal_PPCP_Checkout $ppcp_checkout
                 */
                $ppcp_checkout = AngellEYE_PayPal_PPCP_Checkout::instance();
                $order_id = $ppcp_checkout->angelleye_ppcp_create_order();
                $this->payment_request->angelleye_ppcp_create_order_request($order_id > 0 ? $order_id : null);
                exit();
            }
        } catch (Exception $ex) {
            $this->api_log->log("The exception was created on line: " . $ex->getFile() . ' ' . $ex->getLine(), 'error');
            $this->api_log->log($ex->getMessage(), 'error');
        }
    }

    public function angelleye_ppcp_set_customer_data($data) {
        try {
            $customer = WC()->customer;
            $billing_first_name = empty($data['billing_first_name']) ? '' : wc_clean($data['billing_first_name']);
            $billing_last_name = empty($data['billing_last_name']) ? '' : wc_clean($data['billing_last_name']);
            $billing_country = empty($data['billing_country']) ? '' : wc_clean($data['billing_country']);
            $billing_address_1 = empty($data['billing_address_1']) ? '' : wc_clean($data['billing_address_1']);
            $billing_address_2 = empty($data['billing_address_2']) ? '' : wc_clean($data['billing_address_2']);
            $billing_city = empty($data['billing_city']) ? '' : wc_clean($data['billing_city']);
            $billing_state = empty($data['billing_state']) ? '' : wc_clean($data['billing_state']);
            $billing_postcode = empty($data['billing_postcode']) ? '' : wc_clean($data['billing_postcode']);
            $billing_phone = empty($data['billing_phone']) ? '' : wc_clean($data['billing_phone']);
            $billing_email = empty($data['billing_email']) ? '' : wc_clean($data['billing_email']);
            if (isset($data['ship_to_different_address'])) {
                $shipping_first_name = empty($data['shipping_first_name']) ? '' : wc_clean($data['shipping_first_name']);
                $shipping_last_name = empty($data['shipping_last_name']) ? '' : wc_clean($data['shipping_last_name']);
                $shipping_country = empty($data['shipping_country']) ? '' : wc_clean($data['shipping_country']);
                $shipping_address_1 = empty($data['shipping_address_1']) ? '' : wc_clean($data['shipping_address_1']);
                $shipping_address_2 = empty($data['shipping_address_2']) ? '' : wc_clean($data['shipping_address_2']);
                $shipping_city = empty($data['shipping_city']) ? '' : wc_clean($data['shipping_city']);
                $shipping_state = empty($data['shipping_state']) ? '' : wc_clean($data['shipping_state']);
                $shipping_postcode = empty($data['shipping_postcode']) ? '' : wc_clean($data['shipping_postcode']);
            } else {
                $shipping_first_name = $billing_first_name;
                $shipping_last_name = $billing_last_name;
                $shipping_country = $billing_country;
                $shipping_address_1 = $billing_address_1;
                $shipping_address_2 = $billing_address_2;
                $shipping_city = $billing_city;
                $shipping_state = $billing_state;
                $shipping_postcode = $billing_postcode;
            }
            $customer->set_shipping_country($shipping_country);
            $customer->set_shipping_address($shipping_address_1);
            $customer->set_shipping_address_2($shipping_address_2);
            $customer->set_shipping_city($shipping_city);
            $customer->set_shipping_state($shipping_state);
            $customer->set_shipping_postcode($shipping_postcode);
            $customer->set_shipping_first_name($shipping_first_name);
            $customer->set_shipping_last_name($shipping_last_name);
            $customer->set_billing_first_name($billing_first_name);
            $customer->set_billing_last_name($billing_last_name);
            $customer->set_billing_country($billing_country);
            $customer->set_billing_address_1($billing_address_1);
            $customer->set_billing_address_2($billing_address_2);
            $customer->set_billing_city($billing_city);
            $customer->set_billing_state($billing_state);
            $customer->set_billing_postcode($billing_postcode);
            $customer->set_billing_phone($billing_phone);
            $billing_email = $customer->get_billing_email();
            if(empty($billing_email)) {
                $customer->set_billing_email($billing_email);
            }
        } catch (Exception $ex) {
            $this->api_log->log("The exception was created on line: " . $ex->getFile() . ' ' . $ex->getLine(), 'error');
            $this->api_log->log($ex->getMessage(), 'error');
        }
    }

    /**
     * The buyer is back from PayPal's 3D Secure page for a saved-card checkout
     * payment (see angelleye_ppcp_capture_order_using_payment_method_token()).
     *
     * Checks the 3D Secure result the same way cc_capture does for new cards, then
     * captures or authorizes the PayPal order. On any failure the order stays unpaid
     * and the buyer goes back to pay again (the card fields run 3D Secure too).
     */
    public function angelleye_ppcp_saved_card_3ds_return() {
        $order_id = isset($_GET['order_id']) ? absint(wp_unslash($_GET['order_id'])) : 0;
        $order_key = isset($_GET['key']) ? wc_clean(wp_unslash($_GET['key'])) : '';
        $order = $order_id ? wc_get_order($order_id) : false;
        if (!$order || '' === $order_key || !hash_equals($order->get_order_key(), $order_key)) {
            wc_add_notice(__('We could not find your order. Please try again.', 'paypal-for-woocommerce'), 'error');
            wp_safe_redirect(wc_get_checkout_url());
            exit();
        }
        if ($order->is_paid()) {
            wp_safe_redirect($this->angelleye_ppcp_get_return_url($order));
            exit();
        }
        // Back to the checkout when the cart is still there, otherwise (order created
        // from the admin / pay-for-order page) to this order's payment page.
        $retry_url = (WC()->cart && !WC()->cart->is_empty()) ? wc_get_checkout_url() : $order->get_checkout_payment_url();
        $paypal_order_id = (string) $order->get_meta('_angelleye_ppcp_3ds_pending_paypal_order_id');
        if ('' === $paypal_order_id) {
            wc_add_notice(__('Your payment could not be completed. Please try again.', 'paypal-for-woocommerce'), 'error');
            wp_safe_redirect($retry_url);
            exit();
        }
        // One use only, so reloading this URL cannot capture twice.
        $order->delete_meta_data('_angelleye_ppcp_3ds_pending_paypal_order_id');
        $order->save_meta_data();

        $is_success = false;
        try {
            $details = $this->payment_request->angelleye_ppcp_get_checkout_details($paypal_order_id);
            $details_array = json_decode(wp_json_encode($details), true);
            $status = isset($details_array['status']) ? strtoupper((string) $details_array['status']) : '';
            // After the payer-action page PayPal leaves a vaulted card order at CREATED
            // (with a capture link) and records the 3D Secure outcome in
            // payment_source.card.authentication_result; it is not moved to APPROVED.
            // So 3D Secure counts as done when the order is APPROVED, or CREATED with an
            // authentication_result. The liability shift check below then decides.
            $has_authentication_result = !empty($details_array['payment_source']['card']['authentication_result']);
            $verification_done = 'APPROVED' === $status || ('CREATED' === $status && $has_authentication_result);
            if (!$verification_done) {
                // Verification abandoned or not completed: nothing to capture.
                $this->api_log->log(sprintf('Saved card 3D Secure return for order #%1$s: PayPal order %2$s is %3$s%4$s; payment not taken.', $order_id, $paypal_order_id, $status ? $status : 'unknown', $has_authentication_result ? '' : ' with no 3D Secure result'), 'warning');
                $order->add_order_note(sprintf(__('3D Secure for the saved card was not completed (PayPal order %1$s status: %2$s). The payment was not taken.', 'paypal-for-woocommerce'), $paypal_order_id, $status ? $status : __('unknown', 'paypal-for-woocommerce')));
                wc_add_notice(__('Your card could not be verified. Please try again or use another payment method.', 'paypal-for-woocommerce'), 'error');
            } else {
                $liability_shift_result = $this->angelleye_ppcp_liability_shift($order, $details);
                if ($liability_shift_result === $this->procceed) {
                    AngellEye_Session_Manager::set('paypal_order_id', $paypal_order_id);
                    $this->paymentaction = apply_filters('angelleye_ppcp_paymentaction', $this->paymentaction, $order_id);
                    if ($this->paymentaction === 'capture') {
                        $is_success = $this->payment_request->angelleye_ppcp_order_capture_request($order_id, false);
                    } else {
                        $is_success = $this->payment_request->angelleye_ppcp_order_auth_request($order_id);
                    }
                    $order->update_meta_data('_paymentaction', $this->paymentaction);
                    $order->update_meta_data('_enviorment', ($this->is_sandbox) ? 'sandbox' : 'live');
                    $order->save_meta_data();
                } elseif ($liability_shift_result === $this->reject) {
                    wc_add_notice(__('Your card issuer could not verify this payment. Please try again or use a different card.', 'paypal-for-woocommerce'), 'error');
                } else {
                    wc_add_notice(__('We could not verify your card. Please try again.', 'paypal-for-woocommerce'), 'error');
                }
            }
        } catch (Exception $ex) {
            $this->api_log->log("The exception was created on line: " . $ex->getFile() . ' ' . $ex->getLine(), 'error');
            $this->api_log->log($ex->getMessage(), 'error');
            wc_add_notice(__('Something went wrong. Please try again.', 'paypal-for-woocommerce'), 'error');
        }

        if ($is_success === true) {
            if (WC()->cart) {
                WC()->cart->empty_cart();
            }
            AngellEye_Session_Manager::clear();
            $result = array(
                'result' => 'success',
                'redirect' => $this->angelleye_ppcp_get_return_url($order),
            );
            // Same as cc_capture: this path bypasses WC_Checkout::process_order_payment(),
            // so apply woocommerce_payment_successful_result for integrations such as Germanized.
            $result = angelleye_ppcp_trigger_payment_successful_result($result, $order);
            wp_safe_redirect($result['redirect']);
            exit();
        }
        AngellEye_Session_Manager::unset('paypal_order_id');
        AngellEye_Session_Manager::unset('paypal_transaction_details');
        wp_safe_redirect($retry_url);
        exit();
    }

    public function angelleye_ppcp_liability_shift($order, $response_object) {
        if (!empty($response_object)) {
            $response = json_decode(json_encode($response_object), true);
            $authentication_result = $this->angelleye_ppcp_get_authentication_result($response);
            if (!empty($authentication_result['liability_shift'])) {
                $LiabilityShift = strtoupper($authentication_result['liability_shift']);
                $EnrollmentStatus = isset($authentication_result['three_d_secure']['enrollment_status']) ? strtoupper($authentication_result['three_d_secure']['enrollment_status']) : '';
                $AuthenticationResult = isset($authentication_result['three_d_secure']['authentication_status']) ? strtoupper($authentication_result['three_d_secure']['authentication_status']) : '';
                $liability_shift_order_note = __('3D Secure response', 'paypal-for-woocommerce');
                $liability_shift_order_note .= "\n";
                $liability_shift_order_note .= 'Liability Shift : ' . angelleye_ppcp_readable($LiabilityShift);
                $liability_shift_order_note .= "\n";
                $liability_shift_order_note .= 'Enrollment Status : ' . $EnrollmentStatus;
                $liability_shift_order_note .= "\n";
                $liability_shift_order_note .= 'Authentication Status : ' . $AuthenticationResult;
                if ($order) {
                    $order->add_order_note($liability_shift_order_note);
                }
                if ($LiabilityShift === 'POSSIBLE') {
                    return $this->procceed;
                }
                if ($LiabilityShift === 'UNKNOWN') {
                    return $this->retry;
                }
                if ($LiabilityShift === 'NO') {
                    if ($EnrollmentStatus === 'B' && empty($AuthenticationResult)) {
                        return $this->procceed;
                    }
                    if ($EnrollmentStatus === 'U' && empty($AuthenticationResult)) {
                        return $this->procceed;
                    }
                    if ($EnrollmentStatus === 'N' && empty($AuthenticationResult)) {
                        return $this->procceed;
                    }
                    if ($AuthenticationResult === 'R') {
                        return $this->reject;
                    }
                    if ($AuthenticationResult === 'N') {
                        return $this->reject;
                    }
                    if ($AuthenticationResult === 'U') {
                        return $this->retry;
                    }
                    if (!$AuthenticationResult) {
                        return $this->retry;
                    }
                    return $this->procceed;
                }
                return $this->procceed;
            } else {
                return $this->procceed;
            }
        }
        return $this->retry;
    }

    /**
     * The 3D Secure result of a card-based PayPal order: payment_source.card for
     * card fields, payment_source.google_pay.card for Google Pay and
     * payment_source.apple_pay.card for Apple Pay.
     *
     * @param array $response PayPal order, decoded as an array.
     * @return array authentication_result, or an empty array.
     */
    public function angelleye_ppcp_get_authentication_result($response) {
        $payment_source = isset($response['payment_source']) && is_array($response['payment_source']) ? $response['payment_source'] : array();
        $candidates = array(
            $payment_source['card']['authentication_result'] ?? null,
            $payment_source['google_pay']['card']['authentication_result'] ?? null,
            $payment_source['apple_pay']['card']['authentication_result'] ?? null,
        );
        foreach ($candidates as $authentication_result) {
            if (is_array($authentication_result) && !empty($authentication_result)) {
                return $authentication_result;
            }
        }
        return array();
    }

    /**
     * Whether the payment being captured is a Google Pay payment.
     *
     * @param WC_Order|false|null $order
     * @return bool
     */
    public function angelleye_ppcp_is_google_pay_payment($order = null) {
        if ($order instanceof WC_Order && 'angelleye_ppcp_google_pay' === $order->get_payment_method()) {
            return true;
        }
        return 'google_pay' === AngellEye_Session_Manager::get('used_payment_method');
    }

    /**
     * The 3D Secure check for a Google Pay payment, before it is captured or
     * authorized. The order is read from PayPal again: the copy in the session
     * was saved before the buyer completed the 3D Secure challenge
     * (initiatePayerAction), so it does not have the result.
     *
     * @param WC_Order $order
     * @param string   $paypal_order_id
     * @return int $this->procceed, $this->reject or $this->retry.
     */
    public function angelleye_ppcp_google_pay_liability_shift($order, $paypal_order_id) {
        $details = $this->payment_request->angelleye_ppcp_get_checkout_details($paypal_order_id);
        $result = $this->angelleye_ppcp_liability_shift($order, $details);
        if ($result !== $this->procceed && $order instanceof WC_Order) {
            $order->add_order_note(sprintf(
                $result === $this->reject
                    ? __('Google Pay payment not taken: the card issuer did not verify the payment with 3D Secure (PayPal order %s).', 'paypal-for-woocommerce')
                    : __('Google Pay payment not taken: the 3D Secure result could not be confirmed, the buyer was asked to try again (PayPal order %s).', 'paypal-for-woocommerce'),
                $paypal_order_id
            ));
        }
        return $result;
    }

    /**
     * Adds the checkout error for a 3D Secure result that stops the payment.
     *
     * @param int $result $this->reject or $this->retry.
     */
    public function angelleye_ppcp_add_liability_shift_notice($result) {
        if ($result === $this->reject) {
            wc_add_notice(__('Your card issuer could not verify this payment. Please try again or use a different card.', 'paypal-for-woocommerce'), 'error');
        } elseif ($result === $this->retry) {
            wc_add_notice(__('We could not verify your card. Please try again.', 'paypal-for-woocommerce'), 'error');
        }
    }

    public function angelleye_ppcp_create_woo_order() {
        if (!class_exists('AngellEYE_PayPal_PPCP_Checkout')) {
            include_once PAYPAL_FOR_WOOCOMMERCE_PLUGIN_DIR . '/ppcp-gateway/class-angelleye-paypal-ppcp-checkout.php';
        }
        $ppcp_checkout = AngellEYE_PayPal_PPCP_Checkout::instance();
        $ppcp_checkout->process_checkout();
    }

    public function angelleye_ppcp_direct_capture() {
        if (isset($_GET['angelleye_ppcp_response']) && 'json' === $_GET['angelleye_ppcp_response']) {
            // Requested by a wallet that waits for the payment result before it
            // closes its sheet: WC_Checkout then answers with the checkout's JSON
            // (result, redirect, messages) instead of redirecting.
            add_filter('wp_doing_ajax', '__return_true');
        }
        $this->angelleye_ppcp_create_woo_order();
    }

    /**
     * Apply a wallet address to WooCommerce's tax location and reprice.
     *
     * Mirrors WC_AJAX::update_order_review(). WOOCOMMERCE_CHECKOUT matters:
     * is_checkout() keys off it, and tax providers such as AvaTax skip
     * calculation entirely when it is false, repricing the cart to zero tax.
     *
     * @param array|null $shipping_address Wallet shipping contact.
     */
    private function angelleye_ppcp_sync_wallet_tax_location($shipping_address) {
        if (!function_exists('WC') || !WC()->customer || !WC()->cart) {
            return;
        }
        // Mirrors WC_AJAX::update_order_review(), which is the same operation:
        // apply an address, then reprice the cart. Its first act is to define
        // WOOCOMMERCE_CHECKOUT, and wc-conditional-functions.php keys
        // is_checkout() off that constant. Without it is_checkout() is false
        // for everything running inside this wc-api request, so anything that
        // supplies tax rates only in checkout context contributes nothing and
        // the cart reprices to zero tax for an address that is taxed correctly
        // on the checkout page.
        wc_maybe_define_constant('WOOCOMMERCE_CHECKOUT', true);

        if (isset($shipping_address['shippingDetails']) && is_array($shipping_address['shippingDetails'])) {
            $shipping_address = $shipping_address['shippingDetails'];
        }
        if (!empty($shipping_address) && is_array($shipping_address)) {
            $location = array(
                'country' => strtoupper((string) ($shipping_address['countryCode'] ?? '')),
                'state' => strtoupper((string) ($shipping_address['administrativeArea'] ?? '')),
                'postcode' => (string) ($shipping_address['postalCode'] ?? ''),
                'city' => (string) ($shipping_address['locality'] ?? ''),
            );
            // Skip empties: the wallet omits what the buyer has not supplied,
            // and blanking a stored value widens the tax location.
            $location = array_filter($location, function ($value) {
                return '' !== $value;
            });
            $props = array();
            foreach ($location as $key => $value) {
                $props['shipping_' . $key] = wc_clean($value);
            }
            // update_order_review() sets both slots from the posted form; the
            // wallet only gives us a delivery address, so mirror it into
            // billing just when that is what tax is based on.
            if ('billing' === get_option('woocommerce_tax_based_on')) {
                foreach ($location as $key => $value) {
                    $props['billing_' . $key] = wc_clean($value);
                }
            }
            if (!empty($props)) {
                WC()->customer->set_props($props);
                WC()->customer->set_calculated_shipping(true);
                WC()->customer->save();
            }
        }
        // Shipping before totals, so methods that affect tax are chosen first.
        WC()->cart->calculate_shipping();
        WC()->cart->calculate_totals();
    }

    /**
     * Copy a wallet-supplied contact into the posted checkout fields.
     *
     * process_checkout() reads $_POST, not the customer object, so this is the
     * only way an Apple Pay address reaches the order.
     *
     * @param array|null $billing_address  Wallet billing contact.
     * @param array|null $shipping_address Wallet shipping contact.
     */
    private function angelleye_ppcp_apply_wallet_address_to_post($billing_address, $shipping_address) {
        $map = array(
            'address_1' => 'addressLines.0',
            'address_2' => 'addressLines.1',
            'city' => 'locality',
            'state' => 'administrativeArea',
            'postcode' => 'postalCode',
            'country' => 'countryCode',
            'first_name' => 'givenName',
            'last_name' => 'familyName',
        );
        $read = function ($source, $path) {
            if (strpos($path, 'addressLines.') === 0) {
                return $source['addressLines'][(int) substr($path, 13)] ?? '';
            }
            return $source[$path] ?? '';
        };
        $shipping_address = $shipping_address['shippingDetails'] ?? $shipping_address;
        $billing_address = $billing_address['billingDetails'] ?? $billing_address;
        $copied_shipping = 0;
        foreach (array('billing' => $billing_address, 'shipping' => $shipping_address) as $prefix => $source) {
            if (empty($source) || !is_array($source)) {
                continue;
            }
            foreach ($map as $field => $path) {
                $value = $read($source, $path);
                if ('' === $value || null === $value) {
                    continue;
                }
                if ('country' === $field || 'state' === $field) {
                    $value = strtoupper($value);
                }
                $_POST[$prefix . '_' . $field] = wc_clean($value);
                if ('shipping' === $prefix) {
                    $copied_shipping ++;
                }
            }
        }
        if (!empty($shipping_address['emailAddress'])) {
            $_POST['billing_email'] = wc_clean($shipping_address['emailAddress']);
        }
        // Without this WooCommerce copies billing over the shipping fields.
        if ($copied_shipping > 0) {
            $_POST['ship_to_different_address'] = 1;
        }
    }

    /**
     * Empties the cart for the plugin's own empty-and-re-add rebuild without
     * destroying the in-flight PPCP checkout session.
     *
     * WC()->cart->empty_cart() fires woocommerce_cart_emptied, which is hooked to
     * AngellEYE_PayPal_PPCP_Smart_Button::maybe_clear_session_data() so that a
     * customer emptying their cart clears any stale PayPal session. During the
     * internal idempotent re-add (create_order / shipping_address_update handlers)
     * that listener must be suspended: the post-authorization shipping update
     * otherwise wipes reference_id/paypal_order_id mid-payment and the capture
     * fails with "_paypal_reference_id is missing in the update_order call.".
     */
    private function angelleye_ppcp_empty_cart_preserving_session() {
        $smart_button = AngellEYE_PayPal_PPCP_Smart_Button::instance();
        remove_action('woocommerce_cart_emptied', array($smart_button, 'maybe_clear_session_data'));
        WC()->cart->empty_cart();
        add_action('woocommerce_cart_emptied', array($smart_button, 'maybe_clear_session_data'));
    }

    public function angelleye_ppcp_download_zip_file($github_zip_url, $plugin_zip_path) {
        $request_headers = array();
        $request_headers[] = 'Accept: */*';
        $request_headers[] = 'Accept-Encoding: gzip, deflate, br';
        $request_headers[] = 'Connection: keep-alive';
        $fp = fopen($plugin_zip_path, 'w+');
        $ch = curl_init($github_zip_url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $request_headers);
        curl_setopt($ch, CURLOPT_BINARYTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, -1);
        curl_setopt($ch, CURLOPT_VERBOSE, false);
        // The download is installed as a plugin, so the server certificate must be verified.
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($ch, CURLOPT_CAINFO, ABSPATH . WPINC . '/certificates/ca-bundle.crt');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        $data = curl_exec($ch);
        fwrite($fp, $data);
        curl_close($ch);
        fclose($fp);
    }

    public function angelleye_ppcp_add_zipdata($source, $inside_folder, $destination) {
        $plugin_folder_name = $inside_folder;
        $rootPath = $source;
        $zip = new ZipArchive();
        $zip->open($destination, ZipArchive::CREATE | ZipArchive::OVERWRITE);
        $files = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($rootPath), RecursiveIteratorIterator::LEAVES_ONLY
        );
        foreach ($files as $name => $file) {
            if (!$file->isDir()) {
                $filePath = $file->getRealPath();
                $relativePath = substr($filePath, strlen($rootPath) + 1);
                $zip->addFile($filePath, $plugin_folder_name . '/' . $relativePath);
            }
        }
        $zip->close();
    }

    public function angelleye_ppcp_delete_files($dir) {
        $files = array_diff(scandir($dir), array('.', '..'));
        foreach ($files as $file) {
            (is_dir("$dir/$file")) ? $this->angelleye_ppcp_delete_files("$dir/$file") : unlink("$dir/$file");
        }
        return rmdir($dir);
    }

    public function install_shipment_tracking_plugin() {
        try {
            $github_repo_url = 'https://updates.angelleye.com/ae-updater/angelleye-paypal-shipment-tracking-woocommerce/angelleye-paypal-shipment-tracking-woocommerce.zip';
            $plugin_folder_name = 'angelleye-paypal-shipment-tracking-woocommerce';
            $rename_path = WP_CONTENT_DIR . '/plugins/' . $plugin_folder_name;
            $github_rename_path = WP_CONTENT_DIR . '/plugins/paypal-shipment-tracking-for-woocommerce';
            $zipFile = WP_CONTENT_DIR . '/uploads/' . $plugin_folder_name . '.zip';
            $un_zipFile = trailingslashit(WP_CONTENT_DIR . '/uploads/' . $plugin_folder_name);
            $extracted_folder_name = '';
            if (!file_exists($rename_path) && !file_exists($github_rename_path)) {
                require_once(ABSPATH . 'wp-admin/includes/file.php');
                $this->angelleye_ppcp_download_zip_file($github_repo_url, $zipFile);
                $zip = new ZipArchive;
                $res = $zip->open($zipFile);
                if ($res === TRUE) {
                    $zip->extractTo($un_zipFile);
                    $dir = trim($zip->getNameIndex(0), '/');
                    $extracted_folder_name = $dir;
                    $zip->close();
                }
                unlink($zipFile);
                if (is_dir($rename_path)) {
                    $this->angelleye_ppcp_delete_files($rename_path);
                }
                rename($un_zipFile . $plugin_folder_name, $rename_path);
                if (is_dir($un_zipFile)) {
                    $this->angelleye_ppcp_delete_files($un_zipFile);
                }
                if (is_dir($rename_path)) {
                    wp_cache_delete('plugins', 'plugins');
                    $result = activate_plugin($plugin_folder_name . DIRECTORY_SEPARATOR . 'angelleye-paypal-woocommerce-shipment-tracking.php');
                    if (is_wp_error($result)) {
                        wp_redirect(admin_url('admin.php?page=wc-settings&tab=checkout&section=angelleye_ppcp&move=paypal_shipment_tracking&error=activation_error'));
                    }
                }
            } elseif (file_exists($rename_path)) {
                activate_plugin($plugin_folder_name . DIRECTORY_SEPARATOR . 'angelleye-paypal-woocommerce-shipment-tracking.php');
            } elseif (file_exists($github_rename_path)) {
                activate_plugin('paypal-shipment-tracking-for-woocommerce' . DIRECTORY_SEPARATOR . 'angelleye-paypal-woocommerce-shipment-tracking.php');
            }
            delete_transient('license_key_status_check');
            delete_site_transient('update_plugins');
            delete_site_option('angelleye_helper_dismiss_activation_notice');
            wp_redirect(admin_url('admin.php?page=wc-settings&tab=checkout&section=angelleye_ppcp&move=paypal_shipment_tracking'));
            exit();
        } catch (Exception $ex) {
            wp_redirect(admin_url('admin.php?page=wc-settings&tab=checkout&section=angelleye_ppcp&move=paypal_shipment_tracking&error=' . $ex->getMessage()));
            exit();
        }
    }

    public function install_pfwma_plugin() {
        try {
            $github_repo_url = 'https://updates.angelleye.com/ae-updater/paypal-for-woocommerce-multi-account-management/paypal-for-woocommerce-multi-account-management.zip';
            $plugin_folder_name = 'paypal-for-woocommerce-multi-account-management';
            $rename_path = WP_CONTENT_DIR . '/plugins/' . $plugin_folder_name;
            $github_rename_path = WP_CONTENT_DIR . '/plugins/paypal-for-woocommerce-multi-account-management';
            $zipFile = WP_CONTENT_DIR . '/uploads/' . $plugin_folder_name . '.zip';
            $un_zipFile = trailingslashit(WP_CONTENT_DIR . '/uploads/' . $plugin_folder_name);
            $extracted_folder_name = '';
            if (!file_exists($rename_path) && !file_exists($github_rename_path)) {
                require_once(ABSPATH . 'wp-admin/includes/file.php');
                $this->angelleye_ppcp_download_zip_file($github_repo_url, $zipFile);
                $zip = new ZipArchive;
                $res = $zip->open($zipFile);
                if ($res === TRUE) {
                    $zip->extractTo($un_zipFile);
                    $dir = trim($zip->getNameIndex(0), '/');
                    $extracted_folder_name = $dir;
                    $zip->close();
                }
                unlink($zipFile);
                if (is_dir($rename_path)) {
                    $this->angelleye_ppcp_delete_files($rename_path);
                }
                rename($un_zipFile . $plugin_folder_name, $rename_path);
                if (is_dir($un_zipFile)) {
                    $this->angelleye_ppcp_delete_files($un_zipFile);
                }
                if (is_dir($rename_path)) {
                    wp_cache_delete('plugins', 'plugins');
                    $result = activate_plugin($plugin_folder_name . DIRECTORY_SEPARATOR . 'paypal-for-woocommerce-multi-account-management.php');
                    if (is_wp_error($result)) {
                        wp_redirect(admin_url('admin.php?page=wc-settings&tab=checkout&section=angelleye_ppcp&move=paypal-for-woocommerce-multi-account-management&error=activation_error'));
                    }
                }
            } elseif (file_exists($rename_path)) {
                activate_plugin($plugin_folder_name . DIRECTORY_SEPARATOR . 'paypal-for-woocommerce-multi-account-management.php');
            } elseif (file_exists($github_rename_path)) {
                activate_plugin('paypal-for-woocommerce-multi-account-management' . DIRECTORY_SEPARATOR . 'paypal-for-woocommerce-multi-account-management.php');
            }
            delete_transient('license_key_status_check');
            delete_site_transient('update_plugins');
            delete_site_option('angelleye_helper_dismiss_activation_notice');
            wp_redirect(admin_url('admin.php?page=wc-settings&tab=checkout&section=angelleye_ppcp&move=paypal_for_woocommerce_multi_account_management'));
            exit();
        } catch (Exception $ex) {
            wp_redirect(admin_url('admin.php?page=wc-settings&tab=checkout&section=angelleye_ppcp&move=paypal_for_woocommerce_multi_account_management&error=' . $ex->getMessage()));
            exit();
        }
    }

    /**
     * Get current active woocommerce currency by scm multicurrency plugin
     */
    public function angelleye_get_scm_current_woocommerce_currency($currency) {
        if (function_exists("scd_get_bool_option")) {
            $multicurrency_payment = scd_get_bool_option('scd_general_options', 'multiCurrencyPayment');
        } else {
            $scd_option = get_option('scd_general_options');
            $multicurrency_payment = ( isset($scd_option['multiCurrencyPayment']) && $scd_option['multiCurrencyPayment'] == true ) ? true : false;
        }
        if (function_exists("scd_get_target_currency") && $multicurrency_payment) {
            $currency = scd_get_target_currency();
        }
        return $currency;
    }

    /**
     * Convert the order prices to active currency
     */
    public function angelleye_convert_order_prices_to_active_currency($order, $data) {
        if (function_exists("scd_get_bool_option")) {
            $multicurrency_payment = scd_get_bool_option('scd_general_options', 'multiCurrencyPayment');
        } else {
            $scd_option = get_option('scd_general_options');
            $multicurrency_payment = ( isset($scd_option['multiCurrencyPayment']) && $scd_option['multiCurrencyPayment'] == true ) ? true : false;
        }
        if (function_exists("scd_get_target_currency") && $multicurrency_payment) {
            // Get the woocommerce base currency
            $base_currency = get_option('woocommerce_currency');

            // Get the target currency
            $target_currency = scd_get_target_currency();

            $rate = scd_get_conversion_rate_origine($target_currency, $base_currency);

            $rate_c = scd_get_conversion_rate($base_currency, $target_currency);
            foreach ($order->get_items(array('line_item', 'tax', 'shipping', 'fee', 'coupon')) as $item_id => $item) {

                // Line items types are products. Convert their price.
                if ($item['type'] === 'line_item') {
                    $product = $item->get_product();
                    $product_id = $product->get_id();

                    $new_price = $item->get_subtotal() * $rate_c;

                    $item->set_subtotal($new_price);

                    $new_price = $item->get_total() * $rate_c;

                    $item->set_total($new_price);
                } else if ($item['type'] === 'shipping') {

                    $new_price = $item->get_total() * $rate_c;
                    // Set the shipping total
                    $item->set_total($new_price);
                } elseif ($item['type'] === 'fee') {

                    $new_price = $item->get_amount() * $rate_c;
                    // Set the fee total
                    $item->set_total($new_price);
                } elseif ($item['type'] === 'coupon') {

                    $new_price = $item->get_discount() * $rate_c;
                    // Set the discount price
                    $item->set_discount($new_price);

                    $coupons_used = true;
                }
            }
            $order->calculate_totals();
        }
    }
}
