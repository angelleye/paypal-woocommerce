<?php

defined('ABSPATH') || exit;

class AngellEYE_PayPal_PPCP_Response {

    public $api_log;
    public $setting_obj;
    public $generate_signup_link_default_request_param;
    protected static $_instance = null;
    public $is_sandbox;
    public $log_format;

    public static function instance() {
        if (is_null(self::$_instance)) {
            self::$_instance = new self();
        }
        return self::$_instance;
    }

    public function __construct() {
        $this->angelleye_ppcp_load_class();
        $this->generate_signup_link_default_request_param = array(
            'tracking_id' => '',
            'partner_config_override' => array(
                'partner_logo_url' => 'https://www.angelleye.com/wp-content/uploads/2015/06/angelleye-logo-159x43.png',
                'return_url' => '',
                'return_url_description' => '',
                'show_add_credit_card' => true,
            ),
            'products' => '',
            'legal_consents' => array(
                array(
                    'type' => 'SHARE_DATA_CONSENT',
                    'granted' => true,
                ),
            ),
            'operations' => array(
                array(
                    'operation' => 'API_INTEGRATION',
                    'api_integration_preference' => array(
                        'rest_api_integration' => array(
                            'integration_method' => 'PAYPAL',
                            'integration_type' => 'THIRD_PARTY',
                            'third_party_details' => array(
                                'features' => array(
                                    'PAYMENT',
                                    'FUTURE_PAYMENT',
                                    'REFUND',
                                    'ADVANCED_TRANSACTIONS_SEARCH',
                                    'ACCESS_MERCHANT_INFORMATION',
                                    'PARTNER_FEE'
                                ),
                            ),
                        ),
                    ),
                ),
            ),
        );
        $this->is_sandbox = 'yes' === $this->setting_obj->get('testmode', 'no');
        add_action('angelleye_ppcp_request_respose_data', array($this, 'angelleye_ppcp_tpv_tracking'), 10, 4);
    }

    public function parse_response($paypal_api_response, $url, $request, $action_name) {

        try {
            if (is_wp_error($paypal_api_response)) {
                delete_transient('is_angelleye_aws_down');
                $error_code = $paypal_api_response->get_error_code();
                $error_message = $paypal_api_response->get_error_message();
                // The request never reached PayPal (timeout, DNS, TLS, reset).
                // Log it with the same header block as any other call so the
                // action, URL and request body stay on record, then record the
                // transport error itself at error level so it survives the
                // errors_warnings_only log setting. Previously this branch
                // built a response, returned nothing and logged nothing, so the
                // failure was invisible: no log line, and an error email with no
                // Error: row because the caller had nothing to describe.
                $this->angelleye_ppcp_write_log($url, $request, array('body' => ''), $action_name);
                $this->api_log->log(sprintf('Connection Error on %s (%s): %s - %s', ucwords(str_replace('_', ' ', $action_name)), $url, $error_code, $error_message), 'error');
                // Deliberately no 'status' key: callers read
                // !empty($response['status']) as success, so returning one here
                // would route a failed request into the success branch and then
                // dereference an 'id' / 'purchase_units' that do not exist.
                return array(
                    'name' => 'CONNECTION_ERROR',
                    'message' => sprintf('%s (%s)', $error_message, $error_code),
                );
            } else {
                $body = wp_remote_retrieve_body($paypal_api_response);
                $status_code = (int) wp_remote_retrieve_response_code($paypal_api_response);
                if (201 < $status_code && $action_name !== 'update_order') {
                    delete_transient('is_angelleye_aws_down');
                }
                $decoded = !empty($body) ? json_decode($body, true) : '';
                $response = isset($decoded['body']) ? $decoded['body'] : $decoded;
                $this->angelleye_ppcp_write_log($url, $request, $paypal_api_response, $action_name);
                if (strpos($url, 'paypal.com') !== false) {
                    // First-party calls reach PayPal directly, so the debug id
                    // arrives as a real response header. Third-party calls go
                    // through the middleware, which echoes the same header back
                    // - but only on builds new enough to do so, and only if no
                    // proxy in front of the site strips unknown headers. Fall
                    // back to the copy the middleware nests in its JSON
                    // envelope so the id is recorded either way.
                    $debug_id = wp_remote_retrieve_header($paypal_api_response, 'Paypal-Debug-Id');
                    if (empty($debug_id) && is_array($decoded) && !empty($decoded['headers'])) {
                        $debug_id = $this->angelleye_ppcp_parse_headers($decoded['headers'], 'paypal-debug-id');
                    }
                    do_action('angelleye_ppcp_request_respose_data', $request, $response, $action_name, $debug_id);
                }
                return $response;
            }
        } catch (Exception $ex) {
            $this->api_log->log("The exception was created on line: " . $ex->getFile() . ' ' .$ex->getLine(), 'error');
            $this->api_log->log($ex->getMessage(), 'error');
        }
    }

    /**
     * Copy of request / response data that is safe to write to the log: the
     * structure and the fields support needs stay, credentials and card data do not.
     *
     * @param mixed      $data
     * @param string|int $key The key $data was found under.
     * @return mixed
     */
    public function angelleye_ppcp_redact_log_data($data, $key = '') {
        $name = is_string($key) ? str_replace(array('-', '_'), '', strtolower($key)) : '';
        if (in_array($name, array('setcookie', 'cookie', 'cookies', 'authorization', 'proxyauthorization', 'paypalauthassertion', 'idtoken', 'clienttoken', 'accesstoken', 'refreshtoken', 'authorizationfingerprint', 'clientsecret', 'securitycode', 'cvv', 'cvv2', 'cvc', 'cryptogram', 'nonce', 'sellernonce', 'password'), true)) {
            return empty($data) ? $data : '[redacted]';
        }
        if (is_object($data)) {
            $data = json_decode(wp_json_encode($data), true);
        }
        if (is_array($data)) {
            foreach ($data as $child_key => $value) {
                $data[$child_key] = $this->angelleye_ppcp_redact_log_data($value, $child_key);
            }
            return $data;
        }
        if ('number' === $name && is_scalar($data)) {
            // Full card number: keep the last 4 digits.
            $digits = preg_replace('/\D/', '', (string) $data);
            return strlen($digits) >= 12 ? '[redacted] ' . substr($digits, -4) : $data;
        }
        if (is_string($data)) {
            // Headers and form fields that arrive as plain text lines.
            $data = preg_replace('/^(\s*(?:set-cookie|cookie|authorization|proxy-authorization|paypal-auth-assertion)\s*:).*$/im', '$1 [redacted]', $data);
            $data = preg_replace('/\b((?:id|client|access|refresh)_token|client_secret)=[^&\s]+/i', '$1=[redacted]', $data);
        }
        return $data;
    }

    public function angelleye_ppcp_format_data($data) {
        $data = $this->angelleye_ppcp_redact_log_data($data);
        if ($this->log_format === 'json') {
            return wp_json_encode($data);
        }
        return wc_print_r($data, true);
    }

    public function angelleye_ppcp_write_log($url, $request, $response, $action_name = 'Exception') {
        global $wp_version;
        if(in_array($action_name, array('list_all_payment_tokens', 'get_order', 'get_capture'))) {
            return;
        }
        $environment = ($this->is_sandbox === true) ? 'SANDBOX' : 'LIVE';
        $this->api_log->log('PayPal Environment: ' . $environment);
        $this->api_log->log('WordPress Version: ' . $wp_version);
        $this->api_log->log('WooCommerce Version: ' . WC()->version);
        $this->api_log->log('PFW Version: ' . VERSION_PFW);
        $this->api_log->log('PPCP Action: ' . ucwords(str_replace('_', ' ', $action_name)));
        $this->api_log->log('Request URL: ' . $url);
        $response_body = isset($response['body']) ? json_decode($response['body'], true) : $response;
        if ($action_name === 'generate_signup_link') {
            $this->angelleye_ppcp_signup_link_write_log($request);
        } elseif (!empty($request['body']) && is_array($request['body'])) {
            $this->api_log->log('Request Body: ' . $this->angelleye_ppcp_format_data($request['body']));
        } elseif (isset($request['body']) && !empty($request['body']) && is_string($request['body'])) {
            $request_body = json_decode($request['body'], true);
            if (is_array($request_body)) {
                $this->api_log->log('Request Body: ' . $this->angelleye_ppcp_format_data($request_body));
            } else {
                $this->api_log->log('Request Body: ' . $this->angelleye_ppcp_redact_log_data($request['body']));
            }
        }
        if (!empty($response_body['requestId'])) {
            $this->api_log->log('Request ID: ' . wc_print_r($response_body['requestId'], true));
        }
        if (!empty($response_body['headers'])) {
            $this->api_log->log('Response Headers: ' . $this->angelleye_ppcp_format_data($response_body['headers']));
        }
        if (!empty($response_body['body']) && is_array($response_body['body'])) {
            $this->api_log->log('Response Body: ' . $this->angelleye_ppcp_format_data($response_body['body']));
        } elseif (is_array($response_body)) {
            $this->api_log->log('Response Body: ' . $this->angelleye_ppcp_format_data($response_body));
        } else {
            if ($this->log_format === 'detailed') {
                $this->api_log->log('Response Body: ' . wc_print_r(json_decode(wp_remote_retrieve_body($response_body), true), true));
            } else {
                $this->api_log->log('Response Body: ' . wp_remote_retrieve_body($response_body));
            }
        }
    }

    public function angelleye_ppcp_load_class() {
        try {
            if (!class_exists('AngellEYE_PayPal_PPCP_Log')) {
                include_once PAYPAL_FOR_WOOCOMMERCE_PLUGIN_DIR . '/ppcp-gateway/class-angelleye-paypal-ppcp-log.php';
            }
            if (!class_exists('WC_Gateway_PPCP_AngellEYE_Settings')) {
                include_once PAYPAL_FOR_WOOCOMMERCE_PLUGIN_DIR . '/ppcp-gateway/class-wc-gateway-ppcp-angelleye-settings.php';
            }
            $this->setting_obj = WC_Gateway_PPCP_AngellEYE_Settings::instance();
            $this->api_log = AngellEYE_PayPal_PPCP_Log::instance();
            $this->log_format = $this->setting_obj->get('log_format', 'detailed');
        } catch (Exception $ex) {
            $this->api_log->log("The exception was created on line: " . $ex->getFile() . ' ' .$ex->getLine(), 'error');
            $this->api_log->log($ex->getMessage(), 'error');
        }
    }

    public function angelleye_ppcp_tpv_tracking($request, $response, $action_name, $debug_id = '') {
        try {
            $allow_payment_event = array('capture_order', 'refund_order', 'authorize_order', 'void_authorized', 'capture_authorized');
            if (in_array($action_name, $allow_payment_event)) {
                if (class_exists('AngellEYE_PFW_Payment_Logger')) {
                    $amount = '';
                    $transaction_id = '';
                    if (isset($response['purchase_units']['0']['amount']['value'])) {
                        $amount = $response['purchase_units']['0']['amount']['value'];
                    } elseif (isset($response['amount']['value'])) {
                        $amount = $response['amount']['value'];
                    }
                    if (isset($response['purchase_units']['0']['payments']['captures'][0]['id'])) {
                        $transaction_id = $response['purchase_units']['0']['payments']['captures'][0]['id'];
                    } elseif (isset($response['purchase_units']['0']['payments']['authorizations']['0']['id'])) {
                        $transaction_id = $response['purchase_units']['0']['payments']['authorizations']['0']['id'];
                    } elseif (isset($response['id'])) {
                        $transaction_id = $response['id'];
                    }
                    // capture_order: breakdown inside purchase_units[0].payments.captures[0]
                    // capture_authorized: flat capture object with breakdown at top level
                    // refund_order: flat refund object with seller_payable_breakdown at top level
                    $capture = $response['purchase_units']['0']['payments']['captures'][0] ?? [];
                    $breakdown = $capture['seller_receivable_breakdown']
                        ?? $response['seller_receivable_breakdown']
                        ?? $response['seller_payable_breakdown']
                        ?? [];
                    $currency = $response['purchase_units']['0']['amount']['currency_code']
                        ?? $response['amount']['currency_code']
                        ?? '';
                    $custom_id = $capture['custom_id']
                        ?? $response['purchase_units']['0']['custom_id']
                        ?? $response['custom_id']
                        ?? '';
                    $invoice_id = $capture['invoice_id']
                        ?? $response['purchase_units']['0']['invoice_id']
                        ?? $response['invoice_id']
                        ?? '';
                    $payment_logger = AngellEYE_PFW_Payment_Logger::instance();
                    $request_param['type'] = 'ppcp_' . $action_name;
                    $request_param['amount'] = $amount;
                    $request_param['status'] = 'Success';
                    $request_param['site_url'] = get_bloginfo('url');
                    $request_param['mode'] = ($this->is_sandbox === true) ? 'sandbox' : 'live';
                    $request_param['merchant_id'] = isset($response['purchase_units']['0']['payee']['merchant_id']) ? $response['purchase_units']['0']['payee']['merchant_id'] : '';
                    $request_param['correlation_id'] = '';
                    $request_param['transaction_id'] = $transaction_id;
                    $request_param['product_id'] = '1';
                    $request_param['net_amount'] = $breakdown['net_amount']['value'] ?? '';
                    $request_param['paypal_fee'] = $breakdown['paypal_fee']['value'] ?? '';
                    $request_param['platform_fee'] = $breakdown['platform_fees'][0]['amount']['value'] ?? '';
                    $request_param['currency'] = $currency;
                    $request_param['custom_id'] = $custom_id;
                    $request_param['invoice_id'] = $invoice_id;
                    $request_param['debug_id'] = $debug_id;
                    $payment_logger->angelleye_tpv_request($request_param);
                }
            }
        } catch (Exception $ex) {
            $this->api_log->log("The exception was created on line: " . $ex->getFile() . ' ' .$ex->getLine(), 'error');
            $this->api_log->log($ex->getMessage(), 'error');
        }
    }

    public function angelleye_ppcp_parse_headers($headers, $key_debug) {
        if (isset($headers[$key_debug])) {
            return $headers[$key_debug];
        }
        if (is_string($headers)) {
            $headers = str_replace("\r\n", "\n", $headers);
            $headers = preg_replace('/\n[ \t]/', ' ', $headers);
            $headers = explode("\n", $headers);
        }
        if (isset($headers) && is_array($headers)) {
            for ($i = count($headers) - 1; $i >= 0; $i--) {
                if (!empty($headers[$i]) && false === strpos($headers[$i], ':')) {
                    $headers = array_splice($headers, $i);
                    break;
                }
            }
            $newheaders = array();
            foreach ((array) $headers as $tempheader) {
                if (empty($tempheader)) {
                    continue;
                }
                if (strpos($tempheader, ':') !== false) {
                    list($key, $value) = explode(':', $tempheader, 2);
                    $key = strtolower($key);
                    $value = trim($value);
                    if (isset($newheaders[$key])) {
                        if (!is_array($newheaders[$key])) {
                            $newheaders[$key] = array($newheaders[$key]);
                        }
                        $newheaders[$key][] = $value;
                    } else {
                        $newheaders[$key] = $value;
                    }
                }
            }
            return isset($newheaders[$key_debug]) ? $newheaders[$key_debug] : '';
        }
        return '';
    }

    public function angelleye_ppcp_signup_link_write_log($request) {
        if (isset($request['body'])) {
            $data = json_decode($request['body'], true);
            if (isset($data['tracking_id'])) {
                $this->generate_signup_link_default_request_param['tracking_id'] = $data['tracking_id'];
            }
            if (isset($data['return_url'])) {
                $this->generate_signup_link_default_request_param['partner_config_override']['return_url'] = $data['return_url'];
            }
            if (isset($data['return_url'])) {
                $this->generate_signup_link_default_request_param['partner_config_override']['return_url_description'] = $data['return_url_description'];
            }
            if (isset($data['products'])) {
                $this->generate_signup_link_default_request_param['products'] = $data['products'];
            }
            if (isset($data['capabilities'])) {
                $this->generate_signup_link_default_request_param['capabilities'] = $data['capabilities'];
            }
            if (isset($data['third_party_features']) && !empty($data['third_party_features'])) {
                $this->generate_signup_link_default_request_param['operations'][0]['api_integration_preference']['rest_api_integration']['third_party_details']['features'] = array_merge($this->generate_signup_link_default_request_param['operations'][0]['api_integration_preference']['rest_api_integration']['third_party_details']['features'], $data['third_party_features']);
            }
            $this->api_log->log('Request Body: ' . $this->angelleye_ppcp_format_data($this->generate_signup_link_default_request_param));
        }
    }

}
