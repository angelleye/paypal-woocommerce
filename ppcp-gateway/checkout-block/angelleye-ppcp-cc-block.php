<?php

use Automattic\WooCommerce\Blocks\Payments\Integrations\AbstractPaymentMethodType;

final class AngellEYE_PPCP_CC_Block extends AbstractPaymentMethodType {

    private $gateway;
    protected $name = 'angelleye_ppcp_cc';
    public $pay_later;
    public $version;

    public function initialize() {
        $this->version = VERSION_PFW;
        $this->settings = get_option('woocommerce_angelleye_ppcp_settings', []);
        add_action('woocommerce_blocks_cart_enqueue_data', array($this, 'enqueue_runtime_assets'));
        add_action('woocommerce_blocks_checkout_enqueue_data', array($this, 'enqueue_runtime_assets'));
    }

    /**
     * See AngellEYE_PPCP_Checkout_Block::enqueue_runtime_assets() for the
     * full rationale. Pulls in common-functions, script-loader, public.js,
     * apple-pay and google-pay so angelleyeOrder, angelleye_ppcp_manager, and
     * the GooglePayCheckoutButton / ApplePayCheckoutButton classes are all
     * defined before the React useEffect in ppcp-cc.js fires — only when a
     * Cart / Checkout block renders.
     */
    public function enqueue_runtime_assets() {
        if ($this->is_active()) {
            angelleye_ppcp_add_css_js();
        }
    }

    public function is_active() {
        // See angelleye-ppcp-checkout-block.php::is_active() for the same
        // rationale: parent gateway classes are loaded lazily via the
        // woocommerce_payment_gateways filter, and Blocks can call is_active()
        // from script-dependency hooks on pages where WC never boots its
        // gateways (e.g. wp-login.php under WP Defender Mask Login).
        if (!class_exists('WC_Gateway_CC_AngellEYE')) {
            return false;
        }
        $this->gateway = new WC_Gateway_CC_AngellEYE();
        return $this->gateway->is_available();
    }

    public function get_payment_method_script_handles() {
        if (!class_exists('AngellEYE_PayPal_PPCP_Pay_Later')) {
            include_once ( PAYPAL_FOR_WOOCOMMERCE_PLUGIN_DIR . '/ppcp-gateway/class-angelleye-paypal-ppcp-pay-later-messaging.php');
        }
        $this->pay_later = AngellEYE_PayPal_PPCP_Pay_Later::instance();
        wp_register_style('angelleye_ppcp', PAYPAL_FOR_WOOCOMMERCE_ASSET_URL . 'ppcp-gateway/css/wc-gateway-ppcp-angelleye-public.css', array(), $this->version, 'all');

        // The runtime chain is enqueued by enqueue_runtime_assets() when a
        // Cart / Checkout block renders; see there for why not here.

        // wc-blocks-checkout / wc-blocks-data-store are required because
        // ppcp-cc.js reads wc.blocksCheckout and wc.wcBlocksData; WC now
        // emits a "dependency-missing" warning when they're not declared.
        wp_register_script('angelleye_ppcp_cc-blocks-integration', PAYPAL_FOR_WOOCOMMERCE_ASSET_URL . 'ppcp-gateway/checkout-block/ppcp-cc.js', array('jquery', 'wc-blocks-registry', 'wc-blocks-checkout', 'wc-blocks-data-store', 'wc-settings', 'wp-element', 'wp-i18n', 'wp-hooks', 'wp-data'), VERSION_PFW, true);
        if (angelleye_ppcp_has_active_session()) {
            $order_button_text = apply_filters('angelleye_ppcp_cc_order_review_page_place_order_button_text', __('Confirm Your PayPal Order', 'paypal-for-woocommerce'));
        } else {
            // PPCP-CC renders hosted card fields inline — the customer enters
            // the card here and the capture happens in-flow, so this button
            // should read "Place order" (Blocks default), not "Proceed to
            // PayPal" (which belongs to the redirect-based smart button).
            $order_button_text = apply_filters('angelleye_ppcp_cc_place_order_button_text', __('Place order', 'paypal-for-woocommerce'));
        }
        $is_paylater_enable_incart_page = 'no';
        if ($this->pay_later->is_paypal_pay_later_messaging_enable_for_page($page = 'cart') && $this->pay_later->pay_later_messaging_cart_shortcode === false) {
            $is_paylater_enable_incart_page = 'yes';
        } else {
            $is_paylater_enable_incart_page = 'no';
        }
        $page = '';
        $is_pay_page = '';
        if (is_product()) {
            $page = 'product';
        } else if (is_cart() && WC()->cart && !WC()->cart->is_empty()) {
            $page = 'cart';
        } elseif (is_checkout_pay_page()) {
            $page = 'checkout';
            $is_pay_page = 'yes';
        } elseif (is_checkout()) {
            $page = 'checkout';
        }
        wp_localize_script('angelleye_ppcp_cc-blocks-integration', 'angelleye_ppcp_cc_manager_block', array(
            'placeOrderButtonLabel' => $order_button_text,
            'is_order_confirm_page' => (angelleye_ppcp_has_active_session() === false) ? 'no' : 'yes',
            'is_paylater_enable_incart_page' => $is_paylater_enable_incart_page,
            'settins' => $this->settings,
            'page' => $page
        ));

        if (function_exists('wp_set_script_translations')) {
            wp_set_script_translations('angelleye_ppcp_cc-blocks-integration', 'paypal-for-woocommerce');
        }
        // Note: a previous wp_enqueue_script('angelleye_ppcp_cc') here was a
        // no-op — no script is registered under that handle anywhere in the
        // plugin. The real handles (angelleye_ppcp, angelleye_ppcp-apple-pay,
        // angelleye_ppcp-google-pay, etc.) are enqueued by
        // enqueue_runtime_assets() when a Cart / Checkout block renders.
        if (angelleye_ppcp_has_active_session() === false && $page === 'cart') {
            do_action('angelleye_ppcp_cc_woo_cart_block_pay_later_message');
        }
        return ['angelleye_ppcp_cc-blocks-integration'];
    }

    /**
     * Report the gateway's own features. The parent class only returns
     * 'products', and Blocks hides a payment method that lacks a feature the
     * cart requires, such as 'subscriptions'.
     *
     * @return string[]
     */
    public function get_supported_features() {
        if (!$this->gateway) {
            return parent::get_supported_features();
        }
        return array_values(array_filter($this->gateway->supports, array($this->gateway, 'supports')));
    }

    public function get_payment_method_data() {
        // Same rules as the classic checkout (WC_Gateway_CC_AngellEYE::payment_fields()):
        // saved cards are listed whenever the gateway supports tokenization; the
        // "save" option is offered when tokenized payments are enabled and the cart is
        // not a subscription (subscriptions always save the card).
        $supports_tokenization = $this->gateway && $this->gateway->supports('tokenization');
        $can_vault = $supports_tokenization
                && !empty($this->gateway->enable_tokenized_payments)
                && (!function_exists('angelleye_ppcp_is_vault_capability_available') || angelleye_ppcp_is_vault_capability_available());
        $is_cart_subscription = function_exists('angelleye_ppcp_is_cart_subscription') && angelleye_ppcp_is_cart_subscription();
        return [
            'cc_title' => $this->get_setting('advanced_card_payments_title'),
            'description' => $this->get_setting('description'),
            'supports' => $this->get_supported_features(),
            'icons' => $this->gateway->get_block_icon(),
            'show_saved_cards' => $supports_tokenization,
            'show_save_option' => $can_vault && !$is_cart_subscription,
        ];
    }
}
