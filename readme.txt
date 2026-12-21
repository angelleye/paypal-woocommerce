=== PayPal for WooCommerce ===
Contributors: angelleye, angelleyesupport, Umangvaghela
Donate link: https://www.paypal.com/cgi-bin/webscr?cmd=_s-xclick&hosted_button_id=SG9SQU2GBXJNA
Tags: woocommerce, paypal, express checkout, payments pro, angelleye, payflow, dodirectpayment, apple pay, google play, braintree, payments advanced, rest, credit cards, credit card payments, payments, payment
Requires at least: 5.8
Tested up to: 7.2
Stable tag: 4.6.22
License: GPLv3
License URI: http://www.gnu.org/licenses/gpl-3.0.html

One plugin for all things PayPal!  Express Checkout with Smart Payment Buttons, PayPal Pro, Braintree with Apple and Google Pay, PayPal Advanced, and more!

== Description ==

= Introduction =

Easily add PayPal payment options to your WordPress / WooCommerce website.
 * PayPal Complete Payments - Powered by PayPal
 * PayPal Express Checkout / PayPal Smart Payment Buttons
 * PayPal Website Payments Pro 3.0 (DoDirectPayment)
 * PayPal Payments Pro 2.0 (PayPal Manager / PayFlow Gateway)
 * PayPal Plus (Germany, Brazil, Mexico)
 * PayPal Payments Advanced
 * PayPal REST Credit Card Payments
 * PayPal Braintree Credit Card Payments
 * Fully Supports WooCommerce Payment Tokens!
 * Compatible with WooCommerce Subscriptions!

[youtube https://www.youtube.com/watch?v=svq9ovWGp7I]

[youtube https://www.youtube.com/watch?v=VhQT8rX7uwE]

= WooCommerce Payment Tokens Compatibility =
Fully supports WooCommerce payment tokens, so buyers can choose to save their payment method to their account with your site for quicker checkout in the future.

= WooCommerce Subscriptions Compatibility =
If you are using WooCommerce Subscriptions to manage subscription profiles you will be able to accept any of our PayPal payment gateways for subscription sign-up and payments.

= FREE PayPal Payments Pro Account =
By using our plugin we can get you hooked up with PayPal Payments Pro with no monthly fee! (U.S. and Canada merchants only.)

This availability is limited based on your monthly volume, so you will need to be doing at least $1,000/mo in sales in order to get this done.  If you are not at this level yet, enabling Express Checkout with our plugin will increase conversion rates on your site and help you get to that level.

[Submit a request](https://www.angelleye.com/free-paypal-pro-account-request/?utm_source=paypal-for-woocommerce&utm_medium=readme&utm_campaign=free_paypal_pro) and we'll get you hooked up!

= PayPal Plus Information =
The BETA version of PayPal Plus that we had included with this plugin has been stripped out as of version 1.2.4.  We have moved PayPal Plus to its own separate plugin so that we may focus on all the different features and functionality it needs to work with the various countries it supports.  [Get the PayPal Plus Plugin!](https://www.angelleye.com/product/woocommerce-paypal-plus-plugin/)

= Quality Control =
Payment processing can't go wrong.  It's as simple as that.  Our certified PayPal engineers have developed and thoroughly tested this plugin on the PayPal sandbox (test) servers to ensure your customers don't have problems paying you.

= Seamless PayPal Integration =
Stop bouncing back and forth between WooCommerce and PayPal to manage and reconcile orders.  We've made sure to include all WooCommerce order data in PayPal transactions so that everything matches in both places.  If you're looking at a PayPal transaction details page it will have all of the same data as a WooCommerce order page, and vice-versa.

= Error Handling =
PayPal's system can be tricky when it comes to handling errors.  Most PayPal plugins do not correctly process the PayPal response which can result in big problems.  For example:

* Fraud Filters could throw a "warning" instead of a full "success" response even when the payment was completed successfully.
* Many plugins treat these as failures and customers end up with duplicate payments if they continue to retry.

Our plugins always handle these warnings/errors correctly so that you do not have to worry about dealing with those types of situations.

= Localization =
The PayPal Express Checkout buttons and checkout pages will translate based off your WordPress language setting by default.  The rest of the plugin was also developed with localization in mind and is ready for translation.

If you're interested in helping translate please [let us know](http://www.angelleye.com/contact-us/)!

= Get Involved =
Developers can contribute to the source code on the [PayPal for WooCommerce GitHub repository](https://github.com/angelleye/paypal-woocommerce).

== Installation ==

= Minimum Requirements =

* WooCommerce 3.0 or higher

= Automatic installation =

Automatic installation is the easiest option as WordPress handles the file transfers itself and you don't need to leave your web browser. To do an automatic install of PayPal for WooCommerce, log in to your WordPress dashboard, navigate to the Plugins menu and click Add New.

In the search field type PayPal for WooCommerce and click Search Plugins. Once you've found our plugin you can view details about it such as the the rating and description. Most importantly, of course, you can install it by simply clicking Install Now�?.

= Manual Installation =

1. Unzip the files and upload the folder into your plugins folder (/wp-content/plugins/) overwriting older versions if they exist
2. Activate the plugin in your WordPress admin area.

= Usage =

1. Open the settings page for WooCommerce and click the "Checkout" tab
2. Click on the sub-item for PayPal Express Checkout or Payments Pro.
3. Enter your API credentials and adjust any other settings to suit your needs.

= Updating =

Automatic updates should work great for you.  As always, though, we recommend backing up your site prior to making any updates just to be sure nothing goes wrong.

== Screenshots ==

1. Display Pay with Credit Card and Pay with PayPal / PayPal Credit options on the shopping cart page.
2. PayPal Express Checkout button on product detail page.
3. Your logo and cart items accurately displayed on PayPal Express Checkout review pages.
4. Direct credit card processing option available with PayPal Payments Pro.
5. WooCommerce Payment Tokens - Save to Account option displayed to buyer during checkout.
6. PayPal Credit banner ad displayed on site via Marketing Solutions option (contracted).
7. PayPal Credit banner ad displayed on site via Marketing Solutions option (expanded).

== Frequently Asked Questions ==

= How do I create sandbox accounts for testing? =

* Login at http://developer.paypal.com.
* Click the Applications tab in the top menu.
* Click Sandbox Accounts in the left sidebar menu.
* Click the Create Account button to create a new sandbox account.
* TIP: Create at least one "seller" account and one "buyer" account if you want to fully test Express Checkout or other PayPal wallet payments.
* TUTORIAL: See our [step-by-step instructions with video guide](https://www.angelleye.com/create-paypal-sandbox-account/).

= Where do I get my API credentials? =

* Live credentials can be obtained by signing in to your live PayPal account here:  https://www.paypal.com/us/cgi-bin/webscr?cmd=_login-api-run
* Sandbox credentials can be obtained by viewing the sandbox account profile within your PayPal developer account, or by signing in with a sandbox account here:  https://www.sandbox.paypal.com/us/cgi-bin/webscr?cmd=_login-api-run

= How do I know which version of Payments Pro I have? =
* If you have a PayPal Manager account at http://manager.paypal.com as well as your regular PayPal account at http://www.paypal.com, then you are on Payments Pro 2.0.
* If you are unsure, you may need to [contact PayPal](https://www.paypal.com/us/webapps/helpcenter/helphub/home/) and request the information.  Just let them know you need to enable a Payments Pro plugin on your website, but you're unsure whether you should use Website Payments Pro 3.0(DoDirectPayment) or Payments Pro 2.0 (PayFlow).  They can confirm which one you need to use.

== Changelog ==

= 4.6.22 - 12.21.2026 =
* Security - Hardened security. We recommend updating to this version.

= 4.6.21 - 12.19.2026 =
* Feature - PayPal and Advanced Credit Card are now offered on the Checkout block when the cart contains a subscription. ([2322](https://github.com/angelleye/paypal-woocommerce/issues/2322))
* Feature - The 3D Secure setting is now applied when a customer saves a new card, and closing the 3D Secure window shows an error. ([2325](https://github.com/angelleye/paypal-woocommerce/issues/2325))
* Tweak - After a customer approves the payment with the PayPal button on the cart or product page, the approved PayPal order is now captured, instead of a new payment being taken from the customer's saved PayPal account. ([2336](https://github.com/angelleye/paypal-woocommerce/issues/2336))
* Tweak - Renew now from the checkout now selects the subscription's saved card instead of the customer's default card. ([2330](https://github.com/angelleye/paypal-woocommerce/issues/2330))
* Fix - Partial refunds of PayPal for WooCommerce Multi-Account Management orders now refund only the requested amount, with the refund reason, instead of the whole payment. ([2334](https://github.com/angelleye/paypal-woocommerce/issues/2334))
* Fix - Braintree and other payment methods can now complete the payment on the Pay for order page when Advanced Credit Card is enabled, and every Braintree Hosted Fields error now shows a message. ([2319](https://github.com/angelleye/paypal-woocommerce/issues/2319))
* Fix - The Advanced Credit Card fields now load on the subscription Change payment page. The new card is saved first, so a declined or cancelled card leaves the subscription unchanged, and a card PayPal refuses shows a readable message. ([2321](https://github.com/angelleye/paypal-woocommerce/issues/2321))
* Fix - A Braintree card can now be saved on Add payment method when Drop-in is disabled and Advanced Credit Card is enabled. ([2327](https://github.com/angelleye/paypal-woocommerce/issues/2327))
* Fix - Subscription orders are now recognised on the Pay for order page: Apple Pay saves a recurring token for them and Google Pay is no longer offered. ([2329](https://github.com/angelleye/paypal-woocommerce/issues/2329))
* Fix - Removed the outdated copies of the WooCommerce order items templates, which caused PHP 8.5 deprecation notices, hid shipping item details and showed the old Add tax popup on the order edit screen. ([2338](https://github.com/angelleye/paypal-woocommerce/issues/2338))
* Tweak - Improved the PayPal API log output.
* Tweak - Hardened security.

= 4.6.20 - 12.12.2026 =
* Feature - Added the save card option, saved cards and 3D Secure to the Advanced Credit Card gateway on the Checkout block. ([2293](https://github.com/angelleye/paypal-woocommerce/issues/2293))
* Feature - Added 3D Secure support for saved payment methods on the Advanced Credit Card gateway. Saved card payments at checkout are now sent as customer-initiated, so card issuers that require 3D Secure no longer decline them. ([2289](https://github.com/angelleye/paypal-woocommerce/issues/2289))
* Tweak - Google Pay now checks the 3D Secure result before taking the payment. ([2297](https://github.com/angelleye/paypal-woocommerce/issues/2297))
* Tweak - The Google Pay sheet now waits for the payment result and shows an error if the payment fails, instead of closing as if it succeeded. ([2298](https://github.com/angelleye/paypal-woocommerce/issues/2298))
* Tweak - Prevented a PayPal order from being captured twice when the payment request is repeated. ([2299](https://github.com/angelleye/paypal-woocommerce/issues/2299))
* Fix - Resolved Advanced Credit Card payments failing with an empty PayPal order ID. The customer now sees a clear error instead. ([2287](https://github.com/angelleye/paypal-woocommerce/issues/2287))
* Fix - After a declined card payment, the order no longer stays linked to the declined PayPal order, so the customer can retry the payment on the same order. ([2290](https://github.com/angelleye/paypal-woocommerce/issues/2290))
* Fix - Fixed orders staying in Pending payment with no transaction ID when a repeated payment request found the PayPal order already captured. ([2309](https://github.com/angelleye/paypal-woocommerce/issues/2309))
* Fix - Retrying Google Pay from the open sheet on the Checkout block no longer creates a duplicate order. ([2302](https://github.com/angelleye/paypal-woocommerce/issues/2302))
* Fix - On sites not using HPOS, a returning PayPal payment is now matched to the right unpaid order. ([2296](https://github.com/angelleye/paypal-woocommerce/issues/2296))
* Fix - Subscription Change payment now pre-selects the subscription's own saved card, "Update all my subscriptions" copies the new card to the other subscriptions, and View Subscription shows the card brand and last 4, or the PayPal account email. ([2311](https://github.com/angelleye/paypal-woocommerce/issues/2311))
* Tweak - Hardened security.

= 4.6.19 - 11.30.2026 =
* Fix - Google Pay now supports 3D Secure. When the card issuer requires verification, the Google Pay sheet closes and the bank's 3D Secure check opens on the page, instead of the payment timing out or the page loading indefinitely. Failed or cancelled checks now show an error. ([2277](https://github.com/angelleye/paypal-woocommerce/pull/2277))
* Fix - The Google Pay buttons on the product, cart and mini cart pages now ask for the customer's phone number and save it to the order. ([2279](https://github.com/angelleye/paypal-woocommerce/pull/2279))
* Fix - The Pay Later message shortcode now displays when it is the first Pay Later message on the page. ([2274](https://github.com/angelleye/paypal-woocommerce/pull/2274))
* Fix - Fixed the Partially Paid order customer email failing to send when its email type is set to Plain text. ([2283](https://github.com/angelleye/paypal-woocommerce/pull/2283))
* Tweak - Improved how the PayPal account status is refreshed. The last known status is now kept when PayPal is temporarily unavailable and is refreshed in the background, so Apple Pay, Google Pay and saved payment methods no longer appear disabled or show upgrade notices after a failed status check. ([2285](https://github.com/angelleye/paypal-woocommerce/pull/2285))
* Tweak - Hardened security, refined internal actions and improved the onboarding flow. Thanks to Peter Wilfahrt (https://pw.is) for responsibly disclosing an issue.

= 4.6.18 - 11.13.2026 =
* Fix - Fixed Apple Pay / Google Pay capture failing with "_paypal_reference_id is missing" and creating duplicate orders when the session was lost. ([2270](https://github.com/angelleye/paypal-woocommerce/pull/2270))
* Fix - Fixed PayPal buttons not showing on the Checkout block on first page load. ([2272](https://github.com/angelleye/paypal-woocommerce/pull/2272))
* Fix - Verify the PayPal amount and currency before marking an order paid, and check permissions on admin actions. ([2268](https://github.com/angelleye/paypal-woocommerce/pull/2268))
* Fix - PPCP scripts now load only on pages with a Cart or Checkout block. ([2264](https://github.com/angelleye/paypal-woocommerce/pull/2264))
* Fix - Only PPCP script errors are logged, at most 5 per page. ([2266](https://github.com/angelleye/paypal-woocommerce/pull/2266))

= 4.6.17 - 10.29.2026 =
* Feature - Added Apple Pay to the WooCommerce Cart and Checkout blocks. ([2250](https://github.com/angelleye/paypal-woocommerce/pull/2250))
* Feature - Added Google Pay to the WooCommerce Cart and Checkout blocks. ([2256](https://github.com/angelleye/paypal-woocommerce/pull/2256))
* Feature - PayPal, Apple Pay and Google Pay buttons now display in the mini cart based on the Mini Cart Page Settings, shown above the WooCommerce buttons with an "OR" divider. ([2260](https://github.com/angelleye/paypal-woocommerce/pull/2260))
* Feature - Apple Pay is now available in Chrome, Edge and Firefox on desktop using Apple's third-party browser SDK, while Safari keeps using the native Apple Pay SDK. ([2237](https://github.com/angelleye/paypal-woocommerce/pull/2237))
* Fix - Fixed Apple Pay APPLE_PAY_AMOUNT_MISMATCH failures by calculating cart totals before pricing the payment sheet, repricing the shipping callback in checkout context, and building the order from the address the buyer approved. Also added support for WooCommerce AvaTax tax calculation during wallet callbacks. ([2226](https://github.com/angelleye/paypal-woocommerce/pull/2226))
* Fix - Handled the amount change error due to shipping address changes on Apple Pay sheet. ([2246](https://github.com/angelleye/paypal-woocommerce/pull/2246))
* Fix - The Apple Pay sheet now shows the correct subscription renewal interval, amount and start date. ([2244](https://github.com/angelleye/paypal-woocommerce/pull/2244))
* Fix - Apple Pay domain registration status is now tied to the connected PayPal account, so switching accounts no longer shows "Apple Pay is connected!" for a domain that isn't registered. ([2228](https://github.com/angelleye/paypal-woocommerce/pull/2228))
* Fix - Manage Apple Pay Domains now lists all registered domains instead of only the first 10, and the domain check reads every page of the list. ([2240](https://github.com/angelleye/paypal-woocommerce/pull/2240))
* Fix - Fixed the settings page going back to "Register your domain to activate Apple Pay" after the Manage Apple Pay Domains popup had confirmed the registration. ([2242](https://github.com/angelleye/paypal-woocommerce/pull/2242))
* Fix - Partial refunds on Multi-Account Management orders now refund only the requested amount, with the merchant's refund reason, instead of refunding the full capture at PayPal. ([2232](https://github.com/angelleye/paypal-woocommerce/pull/2232))
* Fix - Card setup token requests now require a logged-in customer and a valid nonce, and vaulting is only treated as enabled when the vault permission has been granted. This stops the repeated "Setup Tokens - Authorization failed" error emails. ([2235](https://github.com/angelleye/paypal-woocommerce/pull/2235))
* Fix - Updated the Braintree PHP SDK to 6.37.0 to fix the curl_close() deprecation warning on PHP 8.5. The Braintree PHP version notice now requires PHP 7.3. ([2233](https://github.com/angelleye/paypal-woocommerce/pull/2233))
* Fix - Passwords and card fields are now redacted from the JavaScript error log. ([2248](https://github.com/angelleye/paypal-woocommerce/pull/2248))
* Fix - The WooCommerce Place Order button is now only shown again when this plugin hid it, so it no longer clashes with other PayPal plugins that hide it. ([2258](https://github.com/angelleye/paypal-woocommerce/pull/2258))
* Fix - In vertical button layouts, Apple Pay and Google Pay are now capped at PayPal's 750px button width so all buttons line up. ([2262](https://github.com/angelleye/paypal-woocommerce/pull/2262))

= 4.6.16 - 08.31.2026 =
* Fix - Fixed Google Pay/Apple Pay express checkout from the product page failing after the buyer authorizes payment. ([2214](https://github.com/angelleye/paypal-woocommerce/pull/2214))
* Fix - Improved Apple Pay error logging and fixed missing shipping phone, token type mismatch, and zero-total sheet issues causing payment failures. ([2216](https://github.com/angelleye/paypal-woocommerce/pull/2216))
* Fix - Transport-level Create Order failures are now logged and reported instead of failing silently, plus related retry and error-message fixes. ([2218](https://github.com/angelleye/paypal-woocommerce/pull/2218))
* Fix - The angelleye_ppcp_cc_error event now fires on classic checkout as well as Blocks checkout. ([2220](https://github.com/angelleye/paypal-woocommerce/pull/2220))
* Fix - Apple Pay now keeps the payment sheet total in sync with the order total to prevent amount-mismatch failures. ([2222](https://github.com/angelleye/paypal-woocommerce/pull/2222))
* Fix - Fixed the express PayPal button not rendering on WooCommerce Blocks checkout until a payment gateway was clicked. ([2224](https://github.com/angelleye/paypal-woocommerce/pull/2224))

= 4.6.15 - 07.31.2026 =
* Fix - Fixed the google pay express checkout authorization redirecting to checkout page. ([2213](https://github.com/angelleye/paypal-woocommerce/issues/2213))

= 4.6.14 - 07.09.2026 =
* Feature - Added support for Germanized for WooCommerce order confirmation emails so they are dispatched correctly for PayPal orders, with a fix to prevent duplicate confirmation emails. ([2199](https://github.com/angelleye/paypal-woocommerce/pull/2199))
* Fix - Fixed the Venmo integration by correcting a malformed vault attribute key that was silently dropped by PayPal's API (restoring multi-token support for returning Venmo customers), and added a "Venmo Details" order note capturing the customer username, email, and payer ID at capture time. ([2200](https://github.com/angelleye/paypal-woocommerce/pull/2200))
* Fix - Resolved a render issue with the PayPal cart button in block-style (WooCommerce Blocks) layouts. ([2201](https://github.com/angelleye/paypal-woocommerce/pull/2201))
* Fix - Synced the payment-methods.php template override version header to WooCommerce 8.9.0 to clear the misleading "outdated template" warning in the WooCommerce Status report. ([2202](https://github.com/angelleye/paypal-woocommerce/pull/2202))
* Fix - Braintree refunds declined by the processor or bank no longer return null; the real gateway decline reason is now surfaced to WooCommerce, written to the Braintree log, and recorded as an order note. ([2204](https://github.com/angelleye/paypal-woocommerce/pull/2204))
* Fix - Fixed the Google Pay/Apple Pay sliding-cart total showing a doubled amount and a false empty-cart error. ([2206](https://github.com/angelleye/paypal-woocommerce/pull/2206))
* Fix - Guarded against a non-array recurring_carts value to prevent a PHP 8 fatal error in the FunnelKit shipping calculator on the order review page. ([2207](https://github.com/angelleye/paypal-woocommerce/pull/2207))

= 4.6.13 - 06.09.2026 =
* Fix - PayPal credit/debit card fields now render correctly on the WooCommerce Order Pay page, so customers can complete payment for pending orders without needing to reload the page. ([2197](https://github.com/angelleye/paypal-woocommerce/pull/2197))
* Fix - Resolved a couple of issues on the Order Pay page where the PayPal card fields failed to load and the WooCommerce "Place Order" button incorrectly stayed visible alongside the PayPal buttons when PPCP was selected. ([2198](https://github.com/angelleye/paypal-woocommerce/pull/2198))

= 4.6.12 - 05.25.2026 =
* Fix - Hide the "Save payment method to my account" checkbox on checkout for merchants whose PayPal accounts do not actually have vault capability provisioned, preventing silently rejected vault attributes from being injected into payment requests. ([2187](https://github.com/angelleye/paypal-woocommerce/pull/2187))
* Enhancement - Improved notifications to avoid API calls on every page request. ([2188](https://github.com/angelleye/paypal-woocommerce/pull/2188))
* Fix - Triggered the woocommerce_payment_successful_result filter on PPCP direct-capture so third-party plugins such as Germanized for WooCommerce can dispatch their order confirmation emails for PayPal/ACDC/Apple Pay/Google Pay orders. ([2189](https://github.com/angelleye/paypal-woocommerce/pull/2189))
* Feature - Added $0 trial subscription checkout with PPCP and Advanced Credit Card gateways. ([2190](https://github.com/angelleye/paypal-woocommerce/pull/2190))
* Enhancement - Updated email template override with WooCommerce 10.7 core, fixing an undefined $cogs_is_enabled warning, adding the new Cost of Goods Sold column and totals, improving coupon lookups, and allowing negative fees to display. ([2191](https://github.com/angelleye/paypal-woocommerce/pull/2191))
* Fix - Resolved a race condition where Google Pay and Apple Pay SDKs were initialized before their scripts finished loading, causing "google is not defined" errors; loader now waits on real promises with proper onLoaded/onError callbacks. ([2192](https://github.com/angelleye/paypal-woocommerce/pull/2192))
* Fix - Prevented duplicate PPCP advanced Card Fields from rendering after checkout updates by tracking the mounted DOM node identity rather than relying on async iframe presence detection. ([2193](https://github.com/angelleye/paypal-woocommerce/pull/2193))
* Fix - Guarded the vault payment-token exchange in both capture and authorization handlers so it no longer fires when the PayPal response is APPROVED but contains no setup_token, eliminating "Undefined array key" warnings and malformed POSTs to /v3/vault/payment-tokens. ([2194](https://github.com/angelleye/paypal-woocommerce/pull/2194))

= 4.6.11 - 04.21.2026 =
* Fix - Resolved race condition on WooCommerce Blocks checkout first load causing PayPal buttons and PPCP-CC card fields to go missing until page refresh. ([2179](https://github.com/angelleye/paypal-woocommerce/pull/2179))
* Fix - Guarded Blocks integration is_active() against missing gateway classes to prevent "Class 'WC_Gateway_PPCP_AngellEYE' not found" fatal on login and other pages where gateways are not loaded (e.g. WP Defender Mask Login). ([2180](https://github.com/angelleye/paypal-woocommerce/pull/2180))
* Fix - Preserved PayPal Express address values on the FunnelKit Aero review page so billing and shipping fields are no longer cleared by the compatibility layer. ([2181](https://github.com/angelleye/paypal-woocommerce/pull/2181))
* feat - Added a Payment Summary section (captures, refunds, total paid, balance due) to the Partially Paid Order customer email across HTML and plain-text templates. ([2182](https://github.com/angelleye/paypal-woocommerce/pull/2182))
* Fix - Preloaded Express Checkout parent gateway class inside the woocommerce_payment_gateways filter to prevent a fatal error when another plugin reads gateways before our init() runs. ([2185](https://github.com/angelleye/paypal-woocommerce/pull/2185))

= 4.6.10 - 04.14.2026 =
* Fix - PFWMA Seller onboarding invitation email issue. ([2157](https://github.com/angelleye/paypal-woocommerce/pull/2173))
* feat: Add PayPal Smart Button support in FunnelKit Cart sliding cart. ([2175](https://github.com/angelleye/paypal-woocommerce/pull/2175))
* feat: Add Local Pickup support to skip shipping address in PayPal orders. ([2176](https://github.com/angelleye/paypal-woocommerce/pull/2176))
* fix: Fixed the deprecated property issue. ([2177](https://github.com/angelleye/paypal-woocommerce/pull/2177))
* fix: PPCP / PPCP-CC on WooCommerce Blocks checkout. ([2178](https://github.com/angelleye/paypal-woocommerce/pull/2178))

= 4.6.9 - 04.03.2026 =
* Fix - Resolved a fatal error on the admin payment gateway listing page caused by incorrect type checking for payment methods. ([2157](https://github.com/angelleye/paypal-woocommerce/pull/2157))
* Fix - Replaced implicit checkout source detection with an explicit parameter to prevent misidentification when third-party plugins modify POST data. ([2158](https://github.com/angelleye/paypal-woocommerce/pull/2158))
* Fix - Fixed advanced credit card checkout upsell processing with FunnelKit. ([2159](https://github.com/angelleye/paypal-woocommerce/pull/2159))
* Fix - Resolved a 20-second admin dashboard delay by implementing transient caching for push notification API responses. ([2162](https://github.com/angelleye/paypal-woocommerce/pull/2162))
* Fix - Resolved class load order issues and preserved parent PayPal Order ID during FunnelKit upsell batching for both PPCP and PPCP-CC gateways. ([2165](https://github.com/angelleye/paypal-woocommerce/pull/2165))
* Fix - Resolved JavaScript errors on checkout caused by i18n variable scope conflicts when JS optimization plugins concatenate scripts. ([2167](https://github.com/angelleye/paypal-woocommerce/pull/2167))
* Fix - Added shipment tracking compatibility for FunnelKit upsell items by storing WooCommerce order item IDs in upsell payment metadata. ([2168](https://github.com/angelleye/paypal-woocommerce/pull/2168))
* Enhancement - Added a Log Format setting with JSON (compact) and Detailed (multi-line) options for debug logging. ([2169](https://github.com/angelleye/paypal-woocommerce/pull/2169))
* Fix - Added tokenization support when checkout is initiated from product or cart pages with tokenized payments enabled. ([2170](https://github.com/angelleye/paypal-woocommerce/pull/2170))
* Fix - Resolved MAX_CAPTURE_AMOUNT_EXCEEDED error when capturing authorized orders with FunnelKit upsells in batching mode. ([2172](https://github.com/angelleye/paypal-woocommerce/pull/2172))

= 4.6.8 - 03.15.2026
* Fix ACDC - Credit & Debit Card spinner not hiding on cart & checkout. ([2154](https://github.com/angelleye/paypal-woocommerce/pull/2154))

= 4.6.7 - 03.14.2026
* Adjust buyer country param for sandbox only. ([2152](https://github.com/angelleye/paypal-woocommerce/pull/2152))

= 4.6.6 - 03.14.2026
* Added automated JavaScript and CSS minification to improve frontend performance. ([2145](https://github.com/angelleye/paypal-woocommerce/pull/2145))
* Added a processing spinner for Advanced Credit Card Payments on the checkout page to provide better visual feedback during payment processing. ([2148](https://github.com/angelleye/paypal-woocommerce/pull/2148))
* Refactored Braintree payment handling to improve error messaging and event management for more reliable checkout behavior. ([2144](https://github.com/angelleye/paypal-woocommerce/pull/2144))
* Adjusted the gateway listing order on the admin payment settings page for improved organization.  
* Renamed gateway names to match the updated naming convention and Fixed gateway links on the admin payment listing page to ensure correct navigation. ([2149](https://github.com/angelleye/paypal-woocommerce/pull/2149))
* Fixed text domain loading notice and dynamic property declaration warnings for better compatibility with newer PHP versions. ([2136](https://github.com/angelleye/paypal-woocommerce/pull/2136))
* Fixed a country warning issue on the FunnelKit review order page during checkout. ([2138](https://github.com/angelleye/paypal-woocommerce/pull/2138))
* Fixed an issue where the Place Order button would not respond if a customer attempted payment again with a valid card after an initial failure. ([2140](https://github.com/angelleye/paypal-woocommerce/pull/2140))
* Fixed an issue where PPCP Hosted Fields did not release the BlockUI overlay when WooCommerce validation errors occurred. ([2142](https://github.com/angelleye/paypal-woocommerce/pull/2142))
* Venmo button issue fix for US users. ([2151]https://github.com/angelleye/paypal-woocommerce/pull/2151)

= 4.6.5 - 03.08.2026
* Tested and verified compatibility with the latest versions of WordPress and WooCommerce.
* Ensured smooth performance and stability with the most recent platform updates.

= 4.6.4 - 03.08.2026
* Fix - Prevents a fatal error during PPCP onboarding when the API response result is not returned as an array. ([PFW-1959](https://github.com/angelleye/paypal-woocommerce/pull/2128))
* Fix - Handles a console error occurring in certain scenarios to prevent unnecessary browser warnings. ([PFW-1952](https://github.com/angelleye/paypal-woocommerce/pull/2123))
* Enhancement - Adds BN code support and resolves the authorization flow for the PayPal Pro payment gateway. ([PFW-1960](https://github.com/angelleye/paypal-woocommerce/pull/2132))

= 4.6.3 - 09.11.2025
* Fix - Resolves "invalid IP address" on some client token requests. ([PFW-1949](https://github.com/angelleye/paypal-woocommerce/pull/2121))
* Fix - Resolves a PHP conflict in Braintree. ([PFW-1946](https://github.com/angelleye/paypal-woocommerce/pull/2119))
* Fix - Resolves a loading order issue with payment gateways causing random errors in extension functionality. ([PFW-1950](https://github.com/angelleye/paypal-woocommerce/pull/2122))

= 4.6.2 - 09.08.2025
* Fix - Resolves a PHP version conflict with the PayPal mocker feature added in 4.6.1.

= 4.6.1 - 07.09.2025
* Fix - Resolved Onboarding issue with SSL connections ([PFW-1943](https://github.com/angelleye/paypal-woocommerce/pull/2109))

= 4.6.0 - 06.30.2025
* Feature - Braintree SDK Upgrade (PFW-1922)
* Feature - Overcharge Handling (PFW-1923)
* Feature - PayPal Sandbox Error Mocking (PFW-1935, PFW-1937)
* Fix - Resolves a broken link in on-boarding notice. (PFW-1921)
* Fix - Resolves on-boarding fatal error. ([PFW-1939](https://github.com/angelleye/paypal-woocommerce/pull/2107))
* Tweak - Resolves translation loading order to remove the warning. ([PFW-1940](https://github.com/angelleye/paypal-woocommerce/pull/2108))

= 4.5.21 - 11.25.2024
* Fix - Payment method specifies Credit Card or PayPal. ([PFW-1912](https://github.com/angelleye/paypal-woocommerce/pull/2094))
* Fix - Array offset access on null warning. ([PFW-1909](https://github.com/angelleye/paypal-woocommerce/pull/2095))

= 4.5.20 - 10.16.2024
* Feature - Upgrade CardFields from HostedFields. ([PFW-1873](https://github.com/angelleye/paypal-woocommerce/pull/2087))
* Fix - Added the migrated user flag to onboarding check API. ([PFW-1866](https://github.com/angelleye/paypal-woocommerce/pull/2091))
* Fix - Modify the condition to check for the upsell functionality separately. ([PFW-1901](https://github.com/angelleye/paypal-woocommerce/pull/2090))
* Fix - Classic Payments Pro Credentials Encrypted. ([PFW-1903](https://github.com/angelleye/paypal-woocommerce/pull/2089))
* Fix - Revert Admin notice. ([PFW-1904](https://github.com/angelleye/paypal-woocommerce/pull/2088))

= 4.5.19 - 09.23.2024
* Fix - Encrypted values being passed into BT gateway settings request causing failure. ([PFW-1906](https://github.com/angelleye/paypal-woocommerce/pull/2085))

* 4.5.18 - 09.20.2024
* Fix - is_front_page was called incorrectly. ([PFW-1889](https://github.com/angelleye/paypal-woocommerce/pull/2086))

= 4.5.17 - 09.14.2024
* Fix - Update migration code.

= 4.5.16 - 09.11.2024
* Fix - Updated PayPal billing agreement ID for renewal orders. ([PFW-1854](https://github.com/angelleye/paypal-woocommerce/pull/2082))

= 4.5.15 - 09.10.2024
* Fix - Resolved float value issue. ([PFW-1853](https://github.com/angelleye/paypal-woocommerce/pull/2081))
* Fix - Bug fix found during WPML testing. ([PFW-1869](https://github.com/angelleye/paypal-woocommerce/pull/2079))

= 4.5.14 - 09.05.2024
* Fix - PayPal buttons occasionally fail to load. ([PFW-1866](https://github.com/angelleye/paypal-woocommerce/pull/2078))
* Fix - Resolved the PayPal fee issue. ([PFW-1846](https://github.com/angelleye/paypal-woocommerce/pull/2073))
* Fix - Load JS and CSS only when needed. ([PFW-1845](https://github.com/angelleye/paypal-woocommerce/pull/2074))
* Fix - Disabled the instant order confirmation. ([PFW-1842](https://github.com/angelleye/paypal-woocommerce/pull/2075))
* Fix - Prevent duplicate loading of JavaScript variables. ([PFW-1852](https://github.com/angelleye/paypal-woocommerce/pull/2076))
* Fix - Conducted an admin notice audit. ([PFW-1800](https://github.com/angelleye/paypal-woocommerce/pull/2077))

= 4.5.13 - 08.29.2024
* Fix - Resolved global save conflict issue. ([PFW-1863](https://github.com/angelleye/paypal-woocommerce/pull/2071))

= 4.5.12 - 08.23.2024
* Fix - Fixed the email template override issue. ([PFWMA-3141](https://github.com/angelleye/paypal-woocommerce/pull/2070))

= 4.5.11 - 08.09.2024
* Fix - Resolved "headers already sent" messages. ([PFW-1841](https://github.com/angelleye/paypal-woocommerce/pull/2069))

= 4.5.10 - 08.09.2024
* Fix - Implemented logic for creating or updating an existing order during checkout. ([PFW-1840](https://github.com/angelleye/paypal-woocommerce/pull/2068))

= 4.5.9 - 08.09.2024
* Tweak - Eliminate redundant code and enhance code efficiency. ([PFW-1812](https://github.com/angelleye/paypal-woocommerce/pull/2054))
* Fix - Resolved Order Status Not Updating Properly. ([PFW-1822](https://github.com/angelleye/paypal-woocommerce/pull/2066))
* Fix - Resolved PHP notice. ([PFW-1832](https://github.com/angelleye/paypal-woocommerce/pull/2067))

= 4.5.8 - 07.19.2024
* Fix - Adds PFWMA compatibility without smart button. ([PFW-1825](https://github.com/angelleye/paypal-woocommerce/pull/2063))
* Fix - Resolved PHP notice. ([PFW-1826](https://github.com/angelleye/paypal-woocommerce/pull/2064))
* Fix - Resolved duplicate order note. ([PFW-1827](https://github.com/angelleye/paypal-woocommerce/pull/2065))

= 4.5.7 - 07.15.2024
* Fix - Prevent subscription renewals from triggering twice. ([PFW-1824](https://github.com/angelleye/paypal-woocommerce/pull/2061))

= 4.5.6 - 07.15.2024
* Fix - Update "configure" link. ([PFW-1801](https://github.com/angelleye/paypal-woocommerce/pull/2055))
* Fix - CheckoutWC Bug with Stripe Enabled. ([PFW-1802](https://github.com/angelleye/paypal-woocommerce/pull/2056))
* Fix - PayPal Order ID Missing - "Unable to parse PayPal response body". ([PFW-1810](https://github.com/angelleye/paypal-woocommerce/pull/2057))
* Fix - Email getting replaced by what PayPal gives us. ([PFW-1813](https://github.com/angelleye/paypal-woocommerce/pull/2058))
* Fix - PayPal Onboard Seller Invitation: Link not visible on a white background. ([PFW-1816](https://github.com/angelleye/paypal-woocommerce/pull/2059))

= 4.5.5 - 06.28.2024
* Fix - Ensure the woocommerce_settings_api_sanitized_fields hook is not triggered twice. ([PFW-1811](https://github.com/angelleye/paypal-woocommerce/pull/2053))

= 4.5.4 - 06.28.2024
* Fix - Resolved issue with billing address issue in the classic cart and checkout template. ([PFW-1808](https://github.com/angelleye/paypal-woocommerce/pull/2051))

= 4.5.3 - 06.19.2024
* Fix - Remove Voiding auth cancels order. ([PFW-1807](https://github.com/angelleye/paypal-woocommerce/pull/2050))

= 4.5.2 - 06.13.2024
* Fix - Remove PFWMA condition for migration. ([PFW-1804](https://github.com/angelleye/paypal-woocommerce/pull/2049))

= 4.5.1 - 06.12.2024
* Fix - Resolved issue with migration wizard. ([PFW-1803](https://github.com/angelleye/paypal-woocommerce/pull/2048))

= 4.5.0 - 06.11.2024
* Feature - Adds PFWMA compatibility with PPCP. ([PFW-977](https://github.com/angelleye/paypal-woocommerce/pull/2047))

= 4.4.33 - 05.13.2024 =
  * Tweak - Adjust Update Cart and Checkout address issue. ([PFW-1799](https://github.com/angelleye/paypal-woocommerce/pull/2042))

= 4.4.32 - 05.13.2024 =
 * Tweak - Adjust Auth and capture procedure. ([PFW-1798](https://github.com/angelleye/paypal-woocommerce/pull/2041))

= 4.4.31 - 05.13.2024 =
 * Feature - Adds hide/show pre order settings. ([PFW-1797](https://github.com/angelleye/paypal-woocommerce/pull/2040))
 * Feature - Adds Requires Plugins as woocommerce. ([PFW-1794](https://github.com/angelleye/paypal-woocommerce/pull/2039))
 * Feature - Adds WooCommerce Block compatibility on Cart and Checkout pages. ([PFW-635](https://github.com/angelleye/paypal-woocommerce/pull/2017))

= 4.4.30 - 04.29.2024 =
* Feature - Adds WooCommerce Pre-Orders compatibility. ([PFW-1477](https://github.com/angelleye/paypal-woocommerce/pull/2038))

= 4.4.29 - 04.29.2024 =
* Tweak - Remove old and obsolete notice from WP admin. ([PFW-1795](https://github.com/angelleye/paypal-woocommerce/pull/2037))
* Tweak - Adds jquery-blockui if someone remove it. ([PFW-1561](https://github.com/angelleye/paypal-woocommerce/pull/2036))
* Tweak - PHP Notice. ([PFW-1535](https://github.com/angelleye/paypal-woocommerce/pull/2035))

= 4.4.28 - 04.10.2024 =
* Fix - CheckoutWC Compatibility Issues. ([PFW-1792](https://github.com/angelleye/paypal-woocommerce/pull/2034))

= 4.4.27 - 04.02.2024 =
* Feature - Adds PHP 8.3 compatibility. ([PFW-1791](https://github.com/angelleye/paypal-woocommerce/pull/2032))
* Tweak - Adjust description for automatic capture of Auth option in settings. ([PFW-1790](https://github.com/angelleye/paypal-woocommerce/pull/2033))

= 4.4.26 - 04.02.2024 =
* Tweak - Show the 'Place Order' button for subscription products with a free trial. ([PFW-1782](https://github.com/angelleye/paypal-woocommerce/pull/2031))
* Fix - Display save card deprecated label in my account page. ([PFW-1789](https://github.com/angelleye/paypal-woocommerce/pull/2027))

= 4.4.25 - 03.26.2024 =
* Feature - Default activation of Vault, Google, and Apple Pay for merchant onboarding.  ([PFW-1787](https://github.com/angelleye/paypal-woocommerce/pull/2028))
* Tweak - Concealed Google Pay option for subscription products. ([PFW-1788](https://github.com/angelleye/paypal-woocommerce/pull/2029))
* Fix - Addressed PHP notice issue. ([PFW-1780](https://github.com/angelleye/paypal-woocommerce/pull/2030))

= 4.4.24 - 03.19.2024 =
* Tweak - Adjust migration order notes. ([PFW-1784](https://github.com/angelleye/paypal-woocommerce/pull/2025))

= 4.4.23 - 03.11.2024 =
* Tweak - Update function name. ([PFW-1779](https://github.com/angelleye/paypal-woocommerce/pull/2024))
* Tweak - CVC field absence on checkout page fixed for subscriptions with trial periods. ([PFW-1762](https://github.com/angelleye/paypal-woocommerce/pull/2023))

= 4.4.22 - 03.07.2024 =
* Feature - Updated migration wizard for Woo classic gateway. ([PFW-1777](https://github.com/angelleye/paypal-woocommerce/pull/2022))
* Feature - Extended support for Advanced Credit Card, Vault, Apple, and Google. ([PFW-1775](https://github.com/angelleye/paypal-woocommerce/pull/2018))
* Fix - Addressed issue with ACC not displaying when PayPal Standard CC is hidden in gateway settings. ([PFW-1771](https://github.com/angelleye/paypal-woocommerce/pull/2020))
* Fix - Rectified Saved Payment Method issue. ([PFW-1772](https://github.com/angelleye/paypal-woocommerce/pull/2019))
* Fix - Resolved pricing discrepancy for variable products in Pay Later. ([PFW-1758](https://github.com/angelleye/paypal-woocommerce/pull/2016))

= 4.4.21 - 03.06.2024 =
* Fix - Resolved Migration Wizard Update. ([PFW-1776](https://github.com/angelleye/paypal-woocommerce/pull/2021))

= 4.4.20 - 02.27.2024 =
* Tweak - Enhanced compatibility with WPML translation for Gateway settings page. ([PFW-1667](https://github.com/angelleye/paypal-woocommerce/pull/1979))
* Tweak - Enhancements required for Migration Wizard batches. ([PFW-1766](https://github.com/angelleye/paypal-woocommerce/pull/2011))
* Tweak - Rename it back to 'Complete Payments'. ([PFW-1763](https://github.com/angelleye/paypal-woocommerce/pull/2013))
* Tweak - Modify the logic to verify if the vault is enabled. ([PFW-1759](https://github.com/angelleye/paypal-woocommerce/pull/2014))
* Fix - Compatibility of the Express Checkout section with CheckoutWC. ([PFW-1755](https://github.com/angelleye/paypal-woocommerce/pull/2015))

= 4.4.19 - 02.23.2024 =
* Tweak - Resolved wc_get_log_file_path() deprecation warnings. ([PFW-1767](https://github.com/angelleye/paypal-woocommerce/pull/2012))

= 4.4.18 - 02.21.2024 =
* Tweak - Migration Wizard Update. ([PFW-1747](https://github.com/angelleye/paypal-woocommerce/pull/2009))
* Tweak - Expand Google / Apple Pay Regions. ([PFW-1760](https://github.com/angelleye/paypal-woocommerce/pull/2008))
* Fix - Resolve FunnelKit Conflicts. ([PFW-1751](https://github.com/angelleye/paypal-woocommerce/pull/2007))

= 4.4.17 - 02.11.2024 =
* Fix - Added JS Logger support for PPCP payment gateways to log the errors. ([PFW-1726](https://github.com/angelleye/paypal-woocommerce/pull/2006))

= 4.4.16 - 01.25.2024 =
* Fix - Resolved the express button display issue with Apple and Google Pay. ([PFW-1729](https://github.com/angelleye/paypal-woocommerce/pull/2004))
* Fix - Fixed the capture issue on order status change by third party plugins. ([PFW-1731](https://github.com/angelleye/paypal-woocommerce/pull/2002))
* Tweak - Resolve the Pay Later Messaging render error for Merchants with no PayLater Support in account. ([PFW-1730](https://github.com/angelleye/paypal-woocommerce/pull/2001))

= 4.4.15 - 01.13.2024 =
* Fix - Resolved amount mismatch error when custom discounts are applied. ([PFW-1712](https://github.com/angelleye/paypal-woocommerce/pull/1999))
* Tweak - Added the code to display error on-screen for dirty JSON. ([PFW-1724](https://github.com/angelleye/paypal-woocommerce/pull/2000))
* Fix - Disable capture funds button in admin if order total is captured. ([PFW-1723](https://github.com/angelleye/paypal-woocommerce/pull/1998))

= 4.4.14 - 01.12.2024 =
* Feature - Added the shipment tracking support on line item basis for direct captured orders. ([PFW-1709](https://github.com/angelleye/paypal-woocommerce/pull/1989))
* Feature - Added styling configuration settings for Advanced CC form. ([PFW-1673](https://github.com/angelleye/paypal-woocommerce/pull/1992))
* Feature - Adjust order status based on Order amount during order Capture for Authorized orders. ([PFW-1693](https://github.com/angelleye/paypal-woocommerce/pull/1993))
* Feature - Set order status based on order status configuration during checkout. ([PFW-1662](https://github.com/angelleye/paypal-woocommerce/pull/1994))
* Fix - Fixed the google pay, apple pay payment gateway display issue on variations product page. ([PFW-1635](https://github.com/angelleye/paypal-woocommerce/pull/1995))
* Fix - Fixed the capture issue with authorized orders on order status change. ([PFW-1714](https://github.com/angelleye/paypal-woocommerce/pull/1996))
* Fix - Resolved the smart button display issue at the top of checkout page. ([PFW-1710](https://github.com/angelleye/paypal-woocommerce/pull/1991))

= 4.4.13 - 12.22.2023 =
* Feature - Add HPOS compatibility with PFW Migrations. ([PFW-1708](https://github.com/angelleye/paypal-woocommerce/pull/1990))
* Fix - Use correct payment method name in Migrations tool. ([PFW-1707](https://github.com/angelleye/paypal-woocommerce/pull/1988))

= 4.4.12 - 12.18.2023 =
* Fix - Resolved Authorization & Auto Capture flow. ([PFW-1620](https://github.com/angelleye/paypal-woocommerce/pull/1986))
* Fix - Update Eligible Countries for PPCP-Advanced. ([PFW-1675](https://github.com/angelleye/paypal-woocommerce/pull/1985))
* Fix - Resolved Funnelkit Checkout top smart button shipping validation error. ([PFW-1704](https://github.com/angelleye/paypal-woocommerce/pull/1987))

= 4.4.11 - 12.05.2023 =
* Tweak - Resolved the checkout error message display issue and translation function issue. ([PFW-1699](https://github.com/angelleye/paypal-woocommerce/pull/1984))

= 4.4.10 - 12.01.2023 =
* Fix - Fixed the Capture issue with existing Authorized orders from Order Pay page. ([PFW-1688](https://github.com/angelleye/paypal-woocommerce/pull/1983))
* Fix - Resolves issue with Order ID update issue on PayPal for existing orders. ([PFW-1695](https://github.com/angelleye/paypal-woocommerce/pull/1982))
* Fix - Update payment method during checkout for existing orders. ([PFW-1696](https://github.com/angelleye/paypal-woocommerce/pull/1981))
* Fix - Resolved Cart total mismatch issue with PayLater. ([PFW-1692](https://github.com/angelleye/paypal-woocommerce/pull/1980))

= 4.4.9 - 11.28.2023 =
* Tweak - Do not enqueue PayPal JS for deleted orders on Order Pay page. ([PFW-1690](https://github.com/angelleye/paypal-woocommerce/pull/1977))
* Fix - Fixed the warning issue due to missing variable. ([PFW-1689](https://github.com/angelleye/paypal-woocommerce/pull/1976))

= 4.4.8 - 11.25.2023 =
* Feature - Adds reCAPTCHA for WooCommerce compatibility. ([PFW-1648](https://github.com/angelleye/paypal-woocommerce/pull/1973))
* Fix - Fixed negative line items. ([PFW-1687](https://github.com/angelleye/paypal-woocommerce/pull/1974))

= 4.4.7 - 11.23.2023 =
* Tweak - Removed the order edit disable feature. ([PFW-1684](https://github.com/angelleye/paypal-woocommerce/pull/1972))
* Tweak - Resolved the Auth, Capture & Refund issues during order status change. ([PFW-1686](https://github.com/angelleye/paypal-woocommerce/pull/1971))
* Tweak - Added WooCommerce Fee support with Payment gateways. ([PFW-1683](https://github.com/angelleye/paypal-woocommerce/pull/1970))
* Feature - Add smart button support for product_page shortcode. ([PFW-1668](https://github.com/angelleye/paypal-woocommerce/pull/1969))

= 4.4.6 - 11.23.2023 =
* Fix - Fixed the translation function error in frontend. ([PFW-1685](https://github.com/angelleye/paypal-woocommerce/pull/1968))

= 4.4.5 - 11.22.2023 =
* Fix - Fixed the refund option display issue with Authorized Captured orders. ([PFW-1681](https://github.com/angelleye/paypal-woocommerce/pull/1967))
* Fix - Resolved the Cartflow Upsells issue with PPCP. ([PFW-1679](https://github.com/angelleye/paypal-woocommerce/pull/1966))
* Fix - Fixed the credit card token setup function parameter issue. ([PFW-1682](https://github.com/angelleye/paypal-woocommerce/pull/1965))
* Tweak - Translation added for the create order error message. ([PFW-1598](https://github.com/angelleye/paypal-woocommerce/pull/1964))
* Fix - Auto-populate the address in PayPal Guest checkout. ([PFW-1677](https://github.com/angelleye/paypal-woocommerce/pull/1963))

= 4.4.4 - 11.17.2023 =
* Tweak - Handle unsupported currency error in frontend and display user-friendly message. ([PFW-1672](https://github.com/angelleye/paypal-woocommerce/pull/1962))
* Tweak - Removes defer or async tags for jQuery and WP Translation JS libraries. ([PFW-1676](https://github.com/angelleye/paypal-woocommerce/pull/1961))
* Fix - Resolved the translation script dependency issue with express checkout. ([PFW-1674](https://github.com/angelleye/paypal-woocommerce/pull/1960))
* Fix - Resolved the has_authorization_expired method warning issue. ([PFW-1666](https://github.com/angelleye/paypal-woocommerce/pull/1959))

= 4.4.3 - 11.14.2023 =
* Fix - Resolves the warning with express checkout gateway on product pages. ([PFW-1660](https://github.com/angelleye/paypal-woocommerce/pull/1955))
* Tweak - Disables the Flexible Partner Refund feature at PayPal to allow refunds directly from PayPal. ([PFW-1664](https://github.com/angelleye/paypal-woocommerce/pull/1958))

= 4.4.2 - 11.10.2023 =
* Tweak - Implemented a few adjustments for HPOS compatibility. ([PFW-1661](https://github.com/angelleye/paypal-woocommerce/pull/1956))

= 4.4.1 - 11.09.2023 =
* Fix - Use the payment method name as the title for the order. ([PFW-1658](https://github.com/angelleye/paypal-woocommerce/pull/1953))

= 4.4.0 - 11.09.2023 =
* Feature - Added functionality for Auth/Capture & Refund, along with Shipment tracking on a Line Item level basis. ([PFW-1616](https://github.com/angelleye/paypal-woocommerce/pull/1951))
* Feature - High Performance Order Storage Compatibility. ([PFW-1483](https://github.com/angelleye/paypal-woocommerce/pull/1904))
* Feature - Added JS Internationalization support in frontend & French translations. ([PFW-1651](https://github.com/angelleye/paypal-woocommerce/pull/1952))
* Tweak - Fixes CheckoutWC compatibility and general billing address validations issues. ([PFW-1650](https://github.com/angelleye/paypal-woocommerce/pull/1947))
* Tweak - Fixes Place Order button display issue with PPCP payment method when disable smart button setting is ON. ([PFW-1646](https://github.com/angelleye/paypal-woocommerce/pull/1944))
* Tweak - CSS spacing issue between buttons and CC icons on checkout page. ([PFW-1500](https://github.com/angelleye/paypal-woocommerce/pull/1945))
* Tweak - Remove PayLater Messaging from Add Payment Method page. ([PFW-1653](https://github.com/angelleye/paypal-woocommerce/pull/1950))

= 4.3.4 - 11.09.2023 =
* Fix - Resolves Tokens Expired issue on PayPal Classic Subscription Profiles. ([PFW-1647](https://github.com/angelleye/paypal-woocommerce/pull/1946))

= 4.3.3 - 10.26.2023 =
* Tweak - Fixes smart button & advanced CC display issue on dynamic payment method changes on checkout page. ([PFW-1645](https://github.com/angelleye/paypal-woocommerce/pull/1942))
* Fix - Resolves the shipping address override issue on checkout page. ([PFW-1644](https://github.com/angelleye/paypal-woocommerce/pull/1940))
* Tweak - Optimized the ID and Client token API calls. ([PFW-1643](https://github.com/angelleye/paypal-woocommerce/pull/1939))

= 4.3.2 - 10.24.2023 =
* Tweak - Compatibility fix added for YITH WooCommerce Deposits / Down Payments plugin. ([PFW-1523](https://github.com/angelleye/paypal-woocommerce/pull/1938))
* Tweak - Adds compatibility fixes for CheckoutWC pages with Advanced CC gateway. ([PFW-1642](https://github.com/angelleye/paypal-woocommerce/pull/1937))

= 4.3.1 - 10.17.2023 =
* Fix - Resolves the button and hosted fields display issue on currency change. ([PFW-1631](https://github.com/angelleye/paypal-woocommerce/pull/1935))
* Fix - Resolves update order api method failure handling to fix session expired issue. ([PFW-1638](https://github.com/angelleye/paypal-woocommerce/pull/1936))

= 4.3.0 - 10.16.2023 =
* Feature - Added the Google Pay payment gateway. ([PFW-1576](https://github.com/angelleye/paypal-woocommerce/pull/1906))
* Feature - Add new payment method using PayPal & Advanced CC (vault) without payment. ([PFW-1577](https://github.com/angelleye/paypal-woocommerce/pull/1933))
* Tweak - Added the Apple Pay button customization settings. ([PFW-1529](https://github.com/angelleye/paypal-woocommerce/pull/1910))
* Tweak - Do not load Apple Pay JS SDK when domain is not registered. ([PFW-1612](https://github.com/angelleye/paypal-woocommerce/pull/1932))
* Tweak - Added the Google Pay compatibility with Safari browsers. ([PFW-1576](https://github.com/angelleye/paypal-woocommerce/pull/1931))
* Fix - Resolves the error message display issue on product, cart and checkout pages. ([PFW-1602](https://github.com/angelleye/paypal-woocommerce/pull/1909))
* Fix - Fixes the PayPal environment change handling on PPCP gateway settings page. ([PFW-1633](https://github.com/angelleye/paypal-woocommerce/pull/1934))

= 4.2.12 - 10.13.2023 =
* Fix - Resolves the woocommerce validation issue with other plugins. ([PFW-1630](https://github.com/angelleye/paypal-woocommerce/pull/1930))

= 4.2.11 - 10.13.2023 =
* Tweak - Format country code in upper case for PayPal APIs. ([PFW-1632](https://github.com/angelleye/paypal-woocommerce/pull/1929))
* Tweak - Multi-Currency country code support added for plugins. ([PFW-1631](https://github.com/angelleye/paypal-woocommerce/pull/1928))
* Fix - Resolved the Smart Button issue on Order pay page with PayPal Express payment gateway. ([PFW-1621](https://github.com/angelleye/paypal-woocommerce/pull/1927))

= 4.2.10 - 10.10.2023 =
* Fix - Resolves the script dependency problem with Classic Payment Gateways. ([PFW-1609](https://github.com/angelleye/paypal-woocommerce/pull/1926))
* Fix - Resolves the session handling issues. ([PFW-1619](https://github.com/angelleye/paypal-woocommerce/pull/1925))
* Fix - Resolves advanced credit card issue on the checkout page due to API permissions issues. ([PFW-1627](https://github.com/angelleye/paypal-woocommerce/pull/1924))
* Tweak - Resolves the fluid checkout page compatibility issue with leave popup coming due to before unload event. ([PFW-1611](https://github.com/angelleye/paypal-woocommerce/pull/1918))

= 4.2.9 - 10.10.2023 =
* Fix - PPCP Migration Wizard - Bug with ACC Approval/Denial. ([PFW-1624](https://github.com/angelleye/paypal-woocommerce/pull/1923))

= 4.2.8 - 10.05.2023 =
* Tweak - Updated the PayLater messaging dynamic amount update flow. ([PFW-1622](https://github.com/angelleye/paypal-woocommerce/pull/1922))
* Fix - Resolves the amount update issue on order pay page with Apple Pay gateway. ([PFW-1618](https://github.com/angelleye/paypal-woocommerce/pull/1921))

= 4.2.7 - 10.05.2023 =
* Fix - Resolves the shipping address validation error on checkout page. ([PFW-1617](https://github.com/angelleye/paypal-woocommerce/pull/1920))

= 4.2.6 - 10.02.2023 =
* Fix - Resolves the shipping validation issue. ([PFW-1590](https://github.com/angelleye/paypal-woocommerce/pull/1913))
* Tweak - woocommerce_add_error hook not working properly with PPCP. ([PFW-1601](https://github.com/angelleye/paypal-woocommerce/pull/1914))
* Tweak - Move to spinner when submitting form. ([PFW-1600](https://github.com/angelleye/paypal-woocommerce/pull/1915))
* Tweak - Cookies and Content Security Policy Compatibility. ([PFW-1588](https://github.com/angelleye/paypal-woocommerce/pull/1916))
* Tweak - Smart Button Doesn't Load Properly After Clicking 'Order Again' and Redirecting to Cart Page. ([PFW-1605](https://github.com/angelleye/paypal-woocommerce/pull/1917))

= 4.2.5 - 09.28.2023 =
* Tweak - Pay Later Not Updating Properly. ([PFW-1587](https://github.com/angelleye/paypal-woocommerce/pull/1912))

= 4.2.4 - 09.28.2023 =
* Feature - Update cart product qty on cancel or close the PayPal login window. ([PFW-1591](https://github.com/angelleye/paypal-woocommerce/pull/1908))
* Tweak - Line Breaks in Order Notes no longer respected. ([PFW-1586](https://github.com/angelleye/paypal-woocommerce/pull/1905))

= 4.2.3 - 09.27.2023 =
* Fix - Fixes the undefined method error & Place order button css override issue. ([PFW-1604](https://github.com/angelleye/paypal-woocommerce/pull/1911))
* Tweak - Load javascript file asynchronously to enhance the site load time.  ([PFW-1321](https://github.com/angelleye/paypal-woocommerce/pull/1907))

= 4.2.2 - 09.13.2023 =
* Fix - Resolves pending orders issue due to CC authorize/capture failure. ([PFW-1585](https://github.com/angelleye/paypal-woocommerce/pull/1903))

= 4.2.1 - 09.11.2023 =
* Fix - Fixes Order notes are not getting added to the WooCommerce order. ([PFW-1581](https://github.com/angelleye/paypal-woocommerce/pull/1901))

= 4.2.0 - 09.08.2023 =
* Tweak - Resolves the pending order issue. ([PFW-1568](https://github.com/angelleye/paypal-woocommerce/pull/1898))
* Fix - Fixes the PayPal transaction activity table structure. ([PFW-1566](https://github.com/angelleye/paypal-woocommerce/pull/1900))

= 4.1.24 - 08.25.2023 =
* Fix - Resolves the PayLaterMessaging duplicate display issue when terms and conditions is on during checkout. ([PFW-1527](https://github.com/angelleye/paypal-woocommerce/pull/1897))

= 4.1.23 - 08.22.2023 =
* Fix - Resolves the pending order issue with CC payment gateway on checkout page. ([PFW-1437](https://github.com/angelleye/paypal-woocommerce/pull/1896))
* Fix - Resolves FunnelKit compatibility issue. ([PFW-1560](https://github.com/angelleye/paypal-woocommerce/pull/1895))
* Tweak - Added the ApplePay domain validation file auto-update mechanism. ([PFW-1554](https://github.com/angelleye/paypal-woocommerce/pull/1894))

= 4.1.22 - 08.15.2023 =
* Fix - Resolves the disable funding methods display issue on checkout page. ([PFW-1549](https://github.com/angelleye/paypal-woocommerce/pull/1893))
* Fix - Resolves the amount formatting issue on PHP 8.2 ([PFW-1547](https://github.com/angelleye/paypal-woocommerce/pull/1892))
* Tweak - Tweaked the apple pay gateway display issue on non-safari browsers. ([PFW-1537](https://github.com/angelleye/paypal-woocommerce/pull/1890))
* Tweak - Adds the ApplePay domain verification file to .well-known folder. ([PFW-1532](https://github.com/angelleye/paypal-woocommerce/pull/1885))

= 4.1.21 - 08.15.2023 =
* Fix - Resolves Payment method sorting/display issue. ([PFW-1545](https://github.com/angelleye/paypal-woocommerce/pull/1889))

= 4.1.20 - 08.14.2023 =
* Fix - Remove Top of the smart button when FunnelKit enable. ([PFW-1542](https://github.com/angelleye/paypal-woocommerce/pull/1887))

= 4.1.19 - 08.12.2023 =
* Fix - Add add the file name to the exception log. ([PFW-1437](https://github.com/angelleye/paypal-woocommerce/pull/1886))

= 4.1.18 - 08.10.2023 =
* Fix - Fixed Disable CC option display issue on PPCP settings page ([PFW-1522](https://github.com/angelleye/paypal-woocommerce/pull/1882))
* Fix - Resolves postdata parsing issue ([PFW-1449](https://github.com/angelleye/paypal-woocommerce/pull/1884))
* Fix - Resolves default radio select issue with CC payment method on checkout page ([PFW-1530](https://github.com/angelleye/paypal-woocommerce/pull/1883))

= 4.1.17 - 08.09.2023 =
* Fix - Resolves the PayLaterMessaging Shortcode error and warnings due to undefined variables ([PFW-1524](https://github.com/angelleye/paypal-woocommerce/pull/1879))

= 4.1.16 - 08.09.2023 =
* Fix - Resolves the nonce issue on checkout when an account is created during checkout process ([PFW-1514](https://github.com/angelleye/paypal-woocommerce/pull/1878))
* Fix - Resolves the PayLaterMessaging render issue due to missing PayPal lib ([PFW-1524](https://github.com/angelleye/paypal-woocommerce/pull/1874))

= 4.1.15 - 08.09.2023 =
* Tweak - Updated the Credit card icons and layout on checkout page ([PFW-1500](https://github.com/angelleye/paypal-woocommerce/pull/1867))
* Fix - Resolves issue on Order pay page with orders having expired PayPal order id ([PFW-1534](https://github.com/angelleye/paypal-woocommerce/pull/1875))

= 4.1.14 - 08.03.2023 =
* Fix - Resolves the multiple PayPal Fees display issue on order detail page in admin panel. ([PFW-1515](https://github.com/angelleye/paypal-woocommerce/pull/1869))

= 4.1.13 - 08.03.2023 =
* Fix - Resolves the fatal error on order detail page due to PayPal Fees meta box in admin panel. ([PFW-1503](https://github.com/angelleye/paypal-woocommerce/pull/1868))

= 4.1.12 - 08.03.2023 =
* Fix - Fixed the order pay page issue when customer tries to pay on second attempt. ([PFW-1513](https://github.com/angelleye/paypal-woocommerce/pull/1866))
* Tweak - Adds PHP 8.2 compatibility. ([PFW-1474](https://github.com/angelleye/paypal-woocommerce/pull/1865))
* Tweak - Added the Cartflows compatibility with PPCP. ([PFW-1298](https://github.com/angelleye/paypal-woocommerce/pull/1864))
* Fix - Fixed the PayPal Transaction Activity table fatal error due to order detection issues. ([PFW-1512](https://github.com/angelleye/paypal-woocommerce/pull/1863))
* Tweak - Added the SiteGround plugin compatibility with Express Checkout. ([PFW-1507](https://github.com/angelleye/paypal-woocommerce/pull/1862))
* Fix - Resolved the issue with Authorize and Capture issue with PPCP. ([PFW-1508](https://github.com/angelleye/paypal-woocommerce/pull/1860))
* Tweak - Updated the migration wizard UI. ([PFW-1509](https://github.com/angelleye/paypal-woocommerce/pull/1859))
* Fix - Resolves the multiple PayPal Fees display issue on order detail page in admin panel. ([PFW-1503](https://github.com/angelleye/paypal-woocommerce/pull/1856))

= 4.1.11 - 08.03.2023 =
* Fix - Resolves JS angelleyeOrder is not defined issue. ([PFW-1510](https://github.com/angelleye/paypal-woocommerce/pull/1861))

= 4.1.10 - 08.01.2023 =
* Tweak - Added the SiteGround plugin compatibility with PPCP. ([PFW-1507](https://github.com/angelleye/paypal-woocommerce/pull/1858))
* Tweak - Handled missing order id in session. ([PFW-1505](https://github.com/angelleye/paypal-woocommerce/pull/1857))

= 4.1.9 - 07.31.2023 =
* Feature - Adds FunnelKit Compatibility. ([PFW-1311](https://github.com/angelleye/paypal-woocommerce/pull/1829))
* Tweak - PPCP Error Handling and Messaging. ([PFW-1410](https://github.com/angelleye/paypal-woocommerce/pull/1845))
* Tweak - Live Upgrade is using Sandbox for Connect. ([PFW-1506](https://github.com/angelleye/paypal-woocommerce/pull/1855))

= 4.1.8 - 07.25.2023 =
* Tweak - Optimised the seller on-boarding status check to resolve load issues ([PFW-1499](https://github.com/angelleye/paypal-woocommerce/pull/1854))

= 4.1.7 - 07.25.2023 =
* Fix - Resolves Currency Conflict with PayPal JS SDK. ([PFW-1497](https://github.com/angelleye/paypal-woocommerce/pull/1853))

= 4.1.6 - 07.25.2023 =
* Fix - PHP error. ([PFW-1498](https://github.com/angelleye/paypal-woocommerce/pull/1852))

= 4.1.5 - 07.25.2023 =
* Fix - PHP error. ([PFW-1496](https://github.com/angelleye/paypal-woocommerce/pull/1851))

= 4.1.4 - 07.25.2023 =
* Fix - Resolves issues with price rounding. ([PFW-1496](https://github.com/angelleye/paypal-woocommerce/pull/1850))

= 4.1.3 - 07.23.2023 =
* Fix - Remove invoice prefix. ([PFW-1494](https://github.com/angelleye/paypal-woocommerce/pull/1849))
* Fix - Remove opt-in messaging. ([PFW-1493](https://github.com/angelleye/paypal-woocommerce/pull/1848))

= 4.1.2 - 07.21.2023 =
* Fix - Do not enable Apple Pay payment gateway by-default on checkout page. ([PFW-1488](https://github.com/angelleye/paypal-woocommerce/pull/1847))

= 4.1.1 - 07.21.2023 =
* Fix - Resolves issues with tokenization feature onboarding. ([PFW-1487](https://github.com/angelleye/paypal-woocommerce/pull/1846))

= 4.1.0 - 07.21.2023 =
* Feature - Adds Apple Pay Integration. ([PFW-1389](https://github.com/angelleye/paypal-woocommerce/pull/1820))
* Feature - Adds Classic to PPCP Migration Wizard. ([PFW-1239](https://github.com/angelleye/paypal-woocommerce/tree/PFW-1239))

= 4.0.23 - 07.13.2023 =
* Fix - Resolves with WooCommerce Services. ([PFW-1484](https://github.com/angelleye/paypal-woocommerce/pull/1844))
* Fix - Resolves JS error. ([PFW-1480](https://github.com/angelleye/paypal-woocommerce/pull/1843))

= 4.0.22 - 07.10.2023 =
* Feature - Adds Woo Precious Metals Discounts and Payment Fees Compatibility. ([PFW-1479](https://github.com/angelleye/paypal-woocommerce/pull/1842))

 = 4.0.21 - 07.10.2023 =
* Fix - Load the Library in the end so that DOM is loaded completely. AHD-20178

= 4.0.20 - 06.27.2023 =
* Tweak -  Remove Template override code for Proceed to checkout button. ([PFW-1471](https://github.com/angelleye/paypal-woocommerce/pull/1838))
* Tweak -  Resolves Pay Later Messaging - Shortcode not rendering. ([PFW-1472](https://github.com/angelleye/paypal-woocommerce/pull/1837))
* Fix - Resolves PHP Error. ([PFW-1469](https://github.com/angelleye/paypal-woocommerce/pull/1836))

= 4.0.19 - 06.22.2023 =
* Tweak -  Allows skip final review page for payment tokens. ([PFW-1466](https://github.com/angelleye/paypal-woocommerce/pull/1835))

= 4.0.18 - 06.14.2023 =
* Feature - Adds MX and JP to ACDC. ([PFW-1467](https://github.com/angelleye/paypal-woocommerce/pull/1833))
* Tweak -  Adds allow manual migration classic to PPCP. ([PFW-1468](https://github.com/angelleye/paypal-woocommerce/pull/1834))
* Fix -  Reference Transaction Order Adjustment. ([PFW-1465](https://github.com/angelleye/paypal-woocommerce/pull/1832))
* Fix - Resolves PHP notice. ([PFW-1461](https://github.com/angelleye/paypal-woocommerce/pull/1831))

= 4.0.17 - 06.06.2023 =
* Feature - Adds PPCP - Order renewal compatibility for PayPal standard and Woo PayPal plugin. ([PFW-1464](https://github.com/angelleye/paypal-woocommerce/pull/1830))

= 4.0.16 - 06.05.2023 =
* Fix - Remove OR condition and proceed-to-checkout button. ([PFW-1456](https://github.com/angelleye/paypal-woocommerce/pull/1828))
* Fix - Adjustment PPCP - Line Item Details - Name and Description. ([PFW-1457](https://github.com/angelleye/paypal-woocommerce/pull/1827))
* Fix - Resolves Save payment method checkbox issue for non logged in users. ([PFW-1455](https://github.com/angelleye/paypal-woocommerce/pull/1826))

= 4.0.15 - 05.26.2023 =
* Feature - Adds PPCP - Reference Transaction Orders. ([PFW-1415](https://github.com/angelleye/paypal-woocommerce/pull/1799))
* Feature - Adds PPCP - Add transaction url. ([PFW-1431](https://github.com/angelleye/paypal-woocommerce/pull/1818))
* Tweak - Improvement with paypal js sdk loading time. ([PFW-1291](https://github.com/angelleye/paypal-woocommerce/pull/1821))
* Fix - PHP notice. ([PFW-1453](https://github.com/angelleye/paypal-woocommerce/pull/1824))

= 4.0.14 - 05.23.2023 =
* Fix - Resolves PPCP Advanced CC Hidden in checkout page. ([PFW-1447](https://github.com/angelleye/paypal-woocommerce/pull/1819))

= 4.0.13 - 05.19.2023 =
* Fix - Resolves PPCP Label Output issue. ([PFW-1432](https://github.com/angelleye/paypal-woocommerce/pull/1816))
* Fix - Resolves  Phone Number not showing on customer orders issue. ([PFW-1443](https://github.com/angelleye/paypal-woocommerce/pull/1817))

= 4.0.12 - 05.18.2023 =
* Fix - PFW-1291 - Load PayPal SDK dynamically. ([PFW-1438](https://github.com/angelleye/paypal-woocommerce/pull/1808))
* Fix - PHP notice. ([PFW-1441](https://github.com/angelleye/paypal-woocommerce/pull/1812))
* Fix - Auth and Capture - Partial Capture Fail. ([PFW-1440](https://github.com/angelleye/paypal-woocommerce/pull/1813))
* Fix - Hide place order button when smart button selected. ([PFW-1422](https://github.com/angelleye/paypal-woocommerce/pull/1814))
* Fix - Resolves PayPal API "Can not be zero or negative" Error. ([PFW-1442](https://github.com/angelleye/paypal-woocommerce/pull/1815))

= 4.0.11 - 05.12.2023 =
* Fix - JS conflict with hide toggle button in gateway list. ([PFW-1438](https://github.com/angelleye/paypal-woocommerce/pull/1811))

= 4.0.10 - 05.08.2023 =
* Fix - Enable/disable Enable Tokenized Payments not working. ([PFW-1436](https://github.com/angelleye/paypal-woocommerce/pull/1809))
* Fix - PHP notice. ([PFW-1428](https://github.com/angelleye/paypal-woocommerce/pull/1807))

= 4.0.9 - 05.01.2023 =
* Fix - Proceed to Checkout overridden and is not internationalized properly. ([PFW-1427](https://github.com/angelleye/paypal-woocommerce/pull/1806))

= 4.0.8 - 04.26.2023 =
* Fix - Warning issue in the frontend and backend. ([PFW-1425](https://github.com/angelleye/paypal-woocommerce/pull/1805))

= 4.0.7 - 04.26.2023 =
* Fix - PPCP - Update endpoint.

= 4.0.6 - 04.26.2023 =
* Fix - PPCP - Onboarding adjustment to separate Vault functionality. ([PFW-1423](https://github.com/angelleye/paypal-woocommerce/pull/1804))

= 4.0.5 - 04.19.2023 =
* Fix - PPCP - Advanced CC Fields CSS Adjustment. ([PFW-1417](https://github.com/angelleye/paypal-woocommerce/pull/1801))
* Fix - PayPal Express Checkout button not working on product page. ([PFW-1420](https://github.com/angelleye/paypal-woocommerce/pull/1802))
* Fix - PPCP - Authorization / Capture - Order Status Handling. ([PFW-1401](https://github.com/angelleye/paypal-woocommerce/pull/1803))

= 4.0.4 - 04.18.2023 =
- Fix - Resolves PPCP - Unable to pay using PayPal on "Order Pay" page. ([PFW-1418](https://github.com/angelleye/paypal-woocommerce/pull/1800))

= 4.0.3 - 04.17.2023 =
- Tweak - PPCP Onboarding Screen Adjustment. ([PFW-1408](https://github.com/angelleye/paypal-woocommerce/pull/1797))
- Tweak - PPCP JS SDK Performance Optimization. ([PFW-1321](https://github.com/angelleye/paypal-woocommerce/pull/1795))
- Fix - Resolves PPCP - Unable to pay using PayPal on "Order Pay" page. ([PFW-1404](https://github.com/angelleye/paypal-woocommerce/pull/1796))

= 4.0.2 - 04.13.2023 =
* Tweak - PPCP - Display the purple checkmark for Subscriptions. ([PFW-1413](https://github.com/angelleye/paypal-woocommerce/pull/1794))

= 4.0.1 - 04.12.2023 =
* Fix - Resolves PPCP - Checkout from top of Checkout page not working. ([PFW-1411](https://github.com/angelleye/paypal-woocommerce/pull/1793))

= 4.0.0 - 04.11.2023 =
* Feature - Adds PayPal Vault. ([PFW-779](https://github.com/angelleye/paypal-woocommerce/pull/1792))
* Fix - PPCP - Advanced CC Only on Checkout Page. ([PFW-1379](https://github.com/angelleye/paypal-woocommerce/pull/1792))
* Fix - PPCP - Advanced CC Only on Checkout Page. ([PFW-1379](https://github.com/angelleye/paypal-woocommerce/pull/1792))
* Tweak - PPCP - Advanced CC Fields CSS Adjustment. ([PFW-1325](https://github.com/angelleye/paypal-woocommerce/pull/1792))

= 3.1.10 - 04.07.2023 =
* Fix - PPCP - CheckoutWC Compatibility. ([PFW-1253](https://github.com/angelleye/paypal-woocommerce/pull/1789))
* Fix - Hiding individual CC icons - Missing Amex in CA. ([PFW-1393](https://github.com/angelleye/paypal-woocommerce/pull/1790))
* Fix - Currency not processing correctly - customer pays wrong prices. ([PFW-1328](https://github.com/angelleye/paypal-woocommerce/pull/1791))

= 3.1.9 - 03.06.2022 =
* Fix - Fixes the automatic iDeal payment order complete issue. ([PFW-1066](https://github.com/angelleye/paypal-woocommerce/pull/1788))

= 3.1.8 - 02.16.2022 =
* Fix - Resolves PPCP WC order session mixed up issue. ([PFW-1378](https://github.com/angelleye/paypal-woocommerce/pull/1787))
* Tweak - PPCP - Gateway Name. ([PFW-1324](https://github.com/angelleye/paypal-woocommerce/pull/1785))
* Tweak - PPCP - Order Receipt Payment Method. ([PFW-1289](https://github.com/angelleye/paypal-woocommerce/pull/1783))

= 3.1.7 - 02.16.2022 =
* Tweak - Add new hooks for multi-account plugins. ([#1781](https://github.com/angelleye/paypal-woocommerce/pull/1781))

= 3.1.6 - 01.10.2022 =
* Fix - Resolves PPCP PayPal checkout failed when smart button disable. ([PFW-1269](https://github.com/angelleye/paypal-woocommerce/pull/1781))
* Fix - Resolves PPCP - PHP notice. ([PFW-1290](https://github.com/angelleye/paypal-woocommerce/pull/1782))

= 3.1.5 - 01.04.2022 =
* Tweak - PPCP Onboarding Localization. ([PFW-1251](https://github.com/angelleye/paypal-woocommerce/pull/1779))
* Fix - PPCP - Clean Invoice. ([PFW-1261](https://github.com/angelleye/paypal-woocommerce/pull/1780))

= 3.1.4 - 12.26.2022 =
* Fix - Resolves a conflict with CartFlows Pro ([PFW-1259](https://github.com/angelleye/paypal-woocommerce/pull/1777))
* Fix - Resolves an issue with method_title variable name being displayed on front-end. ([PFW-1260](https://github.com/angelleye/paypal-woocommerce/pull/1778))

= 3.1.3 - 12.26.2022 =
* Tweak - Remove v3.0 Admin Notice. ([PFW-1244](https://github.com/angelleye/paypal-woocommerce/pull/1771))
* Tweak - Adjustment PPCP - Refund Button Clarification. ([PFW-1254](https://github.com/angelleye/paypal-woocommerce/pull/1773))
* Tweak - Adjustment PPCP smart button CSS. ([PFW-1252](https://github.com/angelleye/paypal-woocommerce/pull/1774))
* Tweak - Adjustment Onboarding display based on selected mode. ([PFW-1258](https://github.com/angelleye/paypal-woocommerce/pull/1776))
* Fix - Resolved PPCP - Soft Descriptor issue. ([PFW-1242](https://github.com/angelleye/paypal-woocommerce/pull/1770))
* Fix - Resolved PPCP Province issue during checkout. ([PFW-1246](https://github.com/angelleye/paypal-woocommerce/pull/1772))

= 3.1.2 - 12.24.2022 =
* Fix - Resolves an issue with Authorization / Capture ([PFW-1255](https://github.com/angelleye/paypal-woocommerce/pull/1775))

= 3.1.1 - 12.21.2022 =
* Fix - Resolved issue with 3D secure. ([PFW-1235](https://github.com/angelleye/paypal-woocommerce/pull/1769))
* Fix - PPCP Conflict with Currency Plugin. ([PFW-1233](https://github.com/angelleye/paypal-woocommerce/pull/1766))
* Fix - Resolved PPCP ACC - Declined card is still going to Thank You page. ([PFW-1236](https://github.com/angelleye/paypal-woocommerce/pull/1769))
* Fix - Resolved PPCP ACC - Declined card is still going to Thank You page. ([PFW-1236](https://github.com/angelleye/paypal-woocommerce/pull/1769))
* Tweak - Adjustment PPCP Onboarding Screens based on merchant store country. ([PFW-1245](https://github.com/angelleye/paypal-woocommerce/pull/1768))
* Tweak - Adjustment on Disable the gateway when PPCP Disconnect. ([PFW-1237](https://github.com/angelleye/paypal-woocommerce/pull/1767))

= 3.1.0 - 12.15.2022 =
* Feature - Upgrade PayPal seller onboarding flow. ([PFW-1074](https://github.com/angelleye/paypal-woocommerce/pull/1735))
* Feature - Automatic Redirect to Onboarding. ([PFW-1203](https://github.com/angelleye/paypal-woocommerce/pull/1751))
* Feature - PPCP - Credit Card Statement Name Default Value. ([PFW-1219](https://github.com/angelleye/paypal-woocommerce/pull/1760))
* Feature - Adds checkout validation. ([PFW-1211](https://github.com/angelleye/paypal-woocommerce/pull/1761))
* Tweak - Adjustment on Final Review Option. ([PFW-1179](https://github.com/angelleye/paypal-woocommerce/pull/1730))
* Tweak - Rename Plugin in Menus. ([PFW-1177](https://github.com/angelleye/paypal-woocommerce/pull/1731))
* Tweak - Rename Gateway Name / Title in Settings. ([PFW-1178](https://github.com/angelleye/paypal-woocommerce/pull/1732))
* Tweak - Consolidate Tabs/Settings. ([PFW-1181](https://github.com/angelleye/paypal-woocommerce/pull/1733))
* Tweak - Rename Payment Gateway in WooCommerce Settings -> Payments. ([PFW-1175](https://github.com/angelleye/paypal-woocommerce/pull/1734))
* Fix - Province issue during checkout. ([PFW-1205](https://github.com/angelleye/paypal-woocommerce/pull/1762))
* Fix - PPCP - Woo Conflict When Guest Checkout is Disabled and Email Already Exists. ([PFW-1221](https://github.com/angelleye/paypal-woocommerce/pull/1763))
* Fix - PPCP - Validation Conflicts. ([PFW-1218](https://github.com/angelleye/paypal-woocommerce/pull/1764))

= 3.0.41 - 12.08.2022 =
* Feature - Adds CSS and JS minified version. ([PFW-1210](https://github.com/angelleye/paypal-woocommerce/pull/1753))
* Tweak - Update set billing address option. ([PFW-1216](https://github.com/angelleye/paypal-woocommerce/pull/1758))
* Tweak - Update CSS and JS when required. ([PFW-1215](https://github.com/angelleye/paypal-woocommerce/pull/1757))
* Tweak - Add min width to smart button container. ([PFW-1212](https://github.com/angelleye/paypal-woocommerce/pull/1756))
* Tweak - PPCP - Modified top of checkout page UI. ([PFW-1209](https://github.com/angelleye/paypal-woocommerce/pull/1754))
* Tweak - Pass all the billing info when subscription_change_payment API call. ([PFW-1208](https://github.com/angelleye/paypal-woocommerce/pull/1750))

= 3.0.40 - 11.03.2022 =
* Feature - Adds 3DS2 for Braintree. ([PFW-1192](https://github.com/angelleye/paypal-woocommerce/pull/1748))
* Feature - Adds German Translation. ([PFW-1199](https://github.com/angelleye/paypal-woocommerce/pull/1747))
* Feature - Adds  push notification specific PFW gateway users. ([PFW-1204](https://github.com/angelleye/paypal-woocommerce/pull/1749))
* Fix -  Resolved issue when smart button disable on checkout page. ([PFW-1200](https://github.com/angelleye/paypal-woocommerce/pull/1746))

= 3.0.39 - 10.10.2022 =
* Fix - Use Product name as Item description value. ([PFW-1170](https://github.com/angelleye/paypal-woocommerce/pull/1737))
* Fix - Use WC inbuilt function. ([PFW-1190](https://github.com/angelleye/paypal-woocommerce/pull/1742))
* Fix - Resolved issue with disable specific cards. ([PFW-1196](https://github.com/angelleye/paypal-woocommerce/pull/1743))

= 3.0.38 - 09.22.2022 =
* Fix - Resolves issue with Payment action. ([PFW-1187](https://github.com/angelleye/paypal-woocommerce/pull/1741))

= 3.0.37 - 09.19.2022 =
* Fix - Resolves issue with Authorization and Capture History. ([PFW-1184](https://github.com/angelleye/paypal-woocommerce/pull/1739))

= 3.0.36 - 09.19.2022 =
* Feature - Adds  PPCP - Authorize and Partial Capture Functionality. ([PFW-1058](https://github.com/angelleye/paypal-woocommerce/pull/1728))
* Feature - Adds  PPCP - Product Level Option for Payment Action. ([PFW-1078](https://github.com/angelleye/paypal-woocommerce/pull/1729))
* Feature - Adds  PPCP - PayPal buttons displayed via shortcode. ([PFW-1160](https://github.com/angelleye/paypal-woocommerce/pull/1727))
* Tweak - Remove PPCP - 1st Party Credentials Compatibility. ([PFW-1062](https://github.com/angelleye/paypal-woocommerce/pull/1736))

= 3.0.35 - 08.15.2022 =
* Fix - Resolves PPCP - Refund Failure. ([PFW-1158](https://github.com/angelleye/paypal-woocommerce/pull/1726))

= 3.0.34 - 08.10.2022 =
* Fix - Resolves PPCP - Buttons showing up on product page for $0 items. ([PFW-1147](https://github.com/angelleye/paypal-woocommerce/pull/1721))
* Fix - Resolves PPCP - Province Validation on Final Review Page. ([PFW-1128](https://github.com/angelleye/paypal-woocommerce/pull/1722))
* Fix - Resolves PPCP - Error Handling. ([PFW-743](https://github.com/angelleye/paypal-woocommerce/pull/1723))
* Fix - Resolves PPCP - Checkout from My Account Page. ([PFW-1151](https://github.com/angelleye/paypal-woocommerce/pull/1724))
* Fix - Resolves PPCP - Conflict Variation Swatches for WooCommerce. ([PFW-1150](https://github.com/angelleye/paypal-woocommerce/pull/1725))

= 3.0.33 - 07.26.2022 =
* Feature - Adds  PPCP - Disable Line Items. ([PFW-1067](https://github.com/angelleye/paypal-woocommerce/pull/1720))

= 3.0.32 - 07.20.2022 =
* Fix - Resolves PPCP - Payment Method Title Disappeared from Front End Checkout. ([PFW-1117](https://github.com/angelleye/paypal-woocommerce/pull/1716))
* Fix - Resolves Conflict with Checkout WC. ([PFW-1118](https://github.com/angelleye/paypal-woocommerce/pull/1718))
* Fix - Resolves WC order issue. ([PFW-1116](https://github.com/angelleye/paypal-woocommerce/pull/1719))

= 3.0.31 - 07.11.2022 =
* Fix - Resolves PPCP - Phone Number Format. ([PFW-1081](https://github.com/angelleye/paypal-woocommerce/pull/1708))
* Fix - Resolves Conflict with WooCommerce Address Book. ([PFW-1079](https://github.com/angelleye/paypal-woocommerce/pull/1713))
* Fix - Resolves Conflict with Checkout WC. ([PFW-1113](https://github.com/angelleye/paypal-woocommerce/pull/1714))
* Feature - Adds PPCP - Checkout Page Options Enhancement. ([PFW-1072](https://github.com/angelleye/paypal-woocommerce/pull/1709))
* Feature - PPCP - Proper display of payment gateway in order details. ([PFW-1083](https://github.com/angelleye/paypal-woocommerce/pull/1710))
* Feature - Adds hook for CUSTOM parameter. ([PFW-1080](https://github.com/angelleye/paypal-woocommerce/pull/1711))
* Feature - Adds PPCP - PayPal button placement options for Cart and Checkout. ([PFW-1055](https://github.com/angelleye/paypal-woocommerce/pull/1715))

= 3.0.30 - 07.11.2022 =
* Feature - Adds new filter. ([PFW-1026](https://github.com/angelleye/paypal-woocommerce/pull/1704))
* Feature - PPCP Advanced Credit Cards for Germany. ([PFW-1042](https://github.com/angelleye/paypal-woocommerce/pull/1706))
* Fix - PPCP - Checkout Page - Translation Conflict. ([PFW-1069](https://github.com/angelleye/paypal-woocommerce/pull/1705))
* Fix - PPCP - Pay Later Messaging - Banner is floating on top of other page elements. ([PFW-1065](https://github.com/angelleye/paypal-woocommerce/pull/1703))
* Fix - PPCP - Final Review Page - Phone Number Handling. ([PFW-1068](https://github.com/angelleye/paypal-woocommerce/pull/1707))

= 3.0.29 - 06.29.2022 =
* Tweak - WooCommerce compatibility 6.6.0. ([PFW-1053](https://github.com/angelleye/paypal-woocommerce/pull/1700))
* Fix - PPCP - Woo order invoice not showing payment options properly. ([PFW-1048](https://github.com/angelleye/paypal-woocommerce/pull/1698))
* Fix - PPCP - Pay Later Messaging - Too many placements on checkout page. ([PFW-1046](https://github.com/angelleye/paypal-woocommerce/pull/1701))
* Fix - PPCP - Display header array in log file. ([PFW-1061](https://github.com/angelleye/paypal-woocommerce/pull/1699))
* Fix Resolves Cancel button not working on order review page. ([PFW-810](https://github.com/angelleye/paypal-woocommerce/pull/1702))

= 3.0.28 - 06.17.2022 =
* Fix - Resolves PPCP - Order Item Total Mismatch. ([PFW-1054](https://github.com/angelleye/paypal-woocommerce/pull/1697))

= 3.0.27 - 06.09.2022 =
* Feature -  WooCommerce TM Extra Product Options with PayPal Express. ([PFW-1025](https://github.com/angelleye/paypal-woocommerce/pull/1694))

= 3.0.26 - 06.03.2022 =
* Feature - Adds Payment Method on PPCP Review/Thank You page. ([PFW-1039](https://github.com/angelleye/paypal-woocommerce/pull/1691))
* Tweak - Use inbuilt function for payment description. ([PFW-1043](https://github.com/angelleye/paypal-woocommerce/pull/1692))

= 3.0.25 - 05.17.2022 =
* Tweak - Updates hook/filter to pass product name with product variation attribute. ([PFW-1026](https://github.com/angelleye/paypal-woocommerce/pull/1687))
* Tweak - Updates Forcefully show save button. ([PFW-1029](https://github.com/angelleye/paypal-woocommerce/pull/1688))
* Fix - Resolves PPCP - Buttons displaying on product page when they should not be. ([PFW-1032](https://github.com/angelleye/paypal-woocommerce/pull/1689))
* Fix - Resolves PHP error. ([PFW-1020](https://github.com/angelleye/paypal-woocommerce/pull/1690))
* Fix - Resolves PPCP - Pay Later Messaging - Use including tax price. ([PFW-1027](https://github.com/angelleye/paypal-woocommerce/pull/1686))

= 3.0.24 - 04.29.2022 =
* Tweak - Update .pot file. ([PFW-1019](https://github.com/angelleye/paypal-woocommerce/pull/1682))
* Tweak - Updates Partially Paid Email template Override. ([PFW-1021](https://github.com/angelleye/paypal-woocommerce/pull/1685))
* Fix - Resolves PPCP - Hide PayPal Button for Free product. ([PFW-1018](https://github.com/angelleye/paypal-woocommerce/pull/1683))
* Fix - Resolves PPCP - Hide/Show Setting fields. ([PFW-1017](https://github.com/angelleye/paypal-woocommerce/pull/1684))

= 3.0.23 - 04.18.2022 =
* Feature - PPCP By Default enable Pay Later button. ([PFW-1005](https://github.com/angelleye/paypal-woocommerce/pull/1680))
* Fix - Resolves PPCP - Billing Address / Phone Number Return. ([PFW-1016](https://github.com/angelleye/paypal-woocommerce/pull/1681))
* Fix - Resolves PPCP - PayPal Smart button not displaying when cart is not empty. ([PFW-1010](https://github.com/angelleye/paypal-woocommerce/pull/1677))
* Fix - WooCommerce Germanized Compatibility. ([PFW-1013](https://github.com/angelleye/paypal-woocommerce/pull/1678))
* Fix - Resolves Auto enabled Create an Account on order Review page. ([PFW-1012](https://github.com/angelleye/paypal-woocommerce/pull/1679))

= 3.0.22 - 04.05.2022 =
* Tweak - Remove merchant-id from PayPal JS SDK URL. ([PFW-1005](https://github.com/angelleye/paypal-woocommerce/pull/1676))

= 3.0.21 - 03.24.2022 =
* Feature - Adds PPCP - First Party Integration. ([PFW-986](https://github.com/angelleye/paypal-woocommerce/pull/1671))
* Fix - Resolves PPCP - Order Errors. ([PFW-992](https://github.com/angelleye/paypal-woocommerce/pull/1672))
* Fix - Resolves a issue with extra comma. ([PFW-1007](https://github.com/angelleye/paypal-woocommerce/pull/1673))
* Fix - Resolves PPCP - Method not supported or body is not present issue. ([PFW-1009](https://github.com/angelleye/paypal-woocommerce/pull/1675))

= 3.0.20 - 03.14.2022 =
* Fix - Resolves a issue with Refund order status when Multi-currency plugin active. ([PFW-996](https://github.com/angelleye/paypal-woocommerce/pull/1670))
* Feature - Add descriptor in ACH - Braintree. ([PFW-998](https://github.com/angelleye/paypal-woocommerce/pull/1669))

= 3.0.19 - 03.08.2022 =
* Fix - Resolves a issue with Product description limit. ([PFW-999](https://github.com/angelleye/paypal-woocommerce/pull/1668))

= 3.0.18 - 03.07.2022 =
* Feature - PPCP - Add filter for product name. ([PFW-975](https://github.com/angelleye/paypal-woocommerce/pull/1667))
* Fix - Resolves a issue with CartFlows Pro with PPCP. ([PFW-993](https://github.com/angelleye/paypal-woocommerce/pull/1666))

= 3.0.17 - 02.28.2022 =
* Feature -  CartFlows Pro Compatibility with PPCP. ([PFW-981](https://github.com/angelleye/paypal-woocommerce/pull/1663))
* Feature -  PPCP - ACC - Enable/Disable specific credit card types. ([PFW-980](https://github.com/angelleye/paypal-woocommerce/pull/1661))
* Tweak - Hide PayPal Billing Agreement field when PFWMA enable. ([PFW-984](https://github.com/angelleye/paypal-woocommerce/pull/1664))
* Tweak - PPCP - ACC - Improve CSS Styling. ([PFW-982](https://github.com/angelleye/paypal-woocommerce/pull/1662))
* Fix - Resolves a issue with PayPal request product name value. ([PFW-988](https://github.com/angelleye/paypal-woocommerce/pull/1660))

= 3.0.16 - 02.07.2022 =
* Fix - Replaces deprecated function. ([PFW-972](https://github.com/angelleye/paypal-woocommerce/pull/1655))
* Fix - Resolves a issue with PayPal payment status. ([PFW-970](https://github.com/angelleye/paypal-woocommerce/pull/1656))

= 3.0.15 - 01.26.2022 =
* Feature - Add filter for intent. ([PFW-829](https://github.com/angelleye/paypal-woocommerce/pull/1649))
* Tweak - Hide Billing Address option when Force shipping to the customer billing address is enable. ([PFW-963](https://github.com/angelleye/paypal-woocommerce/pull/1648))
* Tweak - Updates PPCP - ACC - Field Labels. ([PFW-966](https://github.com/angelleye/paypal-woocommerce/pull/1651))
* Fix - Resolves a issue with PayPal payment status. ([PFW-970](https://github.com/angelleye/paypal-woocommerce/pull/1652))
* Fix - Resolves a issue with PPCP - Different names in PayPal and Woo Billing/Shipping. ([PFW-968](https://github.com/angelleye/paypal-woocommerce/pull/1653))
* Fix - Resolves address not appearing issue at checkout. ([PFW-914](https://github.com/angelleye/paypal-woocommerce/pull/1654))
* Fix - Resolves a issue when getmypid() has been disabled for security reasons. ([PFW-965](https://github.com/angelleye/paypal-woocommerce/pull/1650))

= 3.0.14 - 01.11.2022 =
* Feature - Adds CartFlows Pro Pro 1.8.0 compatibility.

= 3.0.13 - 01.10.2022 =
* Feature - Adds new funding methods list. ([PFW-950](https://github.com/angelleye/paypal-woocommerce/pull/1641))
* Feature - Adds PPCP - Smart Button Size and Height. ([PFW-912](https://github.com/angelleye/paypal-woocommerce/pull/1643))
* Fix - Resolves order status not updating after Capturing funds. ([PFW-955](https://github.com/angelleye/paypal-woocommerce/pull/1644))
* Fix - Resolves PayFlow conflict with WooCommerce Zapier plugin. ([PFW-867](https://github.com/angelleye/paypal-woocommerce/pull/1585))
* Fix - Resolves Compatibility issue with WPML plugin. ([PFW-958](https://github.com/angelleye/paypal-woocommerce/pull/1645))

= 3.0.12 - 12.27.2021 =
* Feature - Adds Gateway title and shorting functionality for Advanced Credit Cards. ([PFW-949](https://github.com/angelleye/paypal-woocommerce/pull/1640))
* Tweak - Resolves Advanced Credit Cards fields loading issue. ([PFW-935](https://github.com/angelleye/paypal-woocommerce/pull/1639))
* Fix - Resolves a issue with WooCommerce Bookings plugin. ([PFW-948](https://github.com/angelleye/paypal-woocommerce/pull/1638))

= 3.0.11 - 12.22.2021 =
* Feature - Adds Myworks.software compatibility. ([PFW-945](https://github.com/angelleye/paypal-woocommerce/pull/1637))
* Tweak - Resolves a issue with PayPal Fee showing up on non-PayPal orders. ([PFW-946](https://github.com/angelleye/paypal-woocommerce/pull/1636))

= 3.0.10 - 12.20.2021 =
* Fix - Resolves a hide/show issue with the Place order button. ([PFW-944](https://github.com/angelleye/paypal-woocommerce/pull/1635))

= 3.0.9 - 12.16.2021 =
* Fix - Resolves a problem processing refunds through WooCommerce with PayPal Express Checkout. ([PFW-940](https://github.com/angelleye/paypal-woocommerce/pull/1633))
* Fix - Resolves a issue with Force shipping to the customer billing address" option enable. ([PFW-942](https://github.com/angelleye/paypal-woocommerce/pull/1632))
* Fix - Resolves a issue with shipping address whrn local pickup shipping method used in PPCP payment method. ([PFW-941](https://github.com/angelleye/paypal-woocommerce/pull/1634))

= 3.0.8 - 12.13.2021 =
* Fix - Resolves decimal precision issue. ([PFW-938](https://github.com/angelleye/paypal-woocommerce/pull/1630))
* Fix - Resolves fatal error with WP REST API V3. ([PFW-939](https://github.com/angelleye/paypal-woocommerce/pull/1631))

= 3.0.7 - 12.03.2021 =
* Feature - Adds option to display separate Credit Card payment option in checkout page. ([PFW-930](https://github.com/angelleye/paypal-woocommerce/pull/1629))

= 3.0.6 - 11.29.2021 =
* Tweak - Adjustments to Prevent duplicate PayPal order payment. ([PFW-900](https://github.com/angelleye/paypal-woocommerce/pull/1627))
* Tweak - Adjustments to code to display PayPal Fee in order details page in admin side. ([PFW-907](https://github.com/angelleye/paypal-woocommerce/pull/1628))

= 3.0.5 - 11.27.2021 =
* Fix - Resolves an issue with Variable Products Not Opening PayPal Window. ([PFW-928](https://github.com/angelleye/paypal-woocommerce/pull/1626))
* Fix - Resolves Settings Page Empty issue when Woo Subscriptions plugin active. ([PFW-923](https://github.com/angelleye/paypal-woocommerce/pull/1625))

= 3.0.4 - 11.23.2021 =
* Feature - Adds Payment Method on PPCP Review/Thank You page. ([PFW-922](https://github.com/angelleye/paypal-woocommerce/pull/1624))
* Tweak - Adjustments to PPCP - On Hold / Failed Orders. ([PFW-927](https://github.com/angelleye/paypal-woocommerce/pull/1623))
* Fix - Resolves Create account option becomes unchecked in Final Review page issue. ([PFW-898](https://github.com/angelleye/paypal-woocommerce/pull/1621))
* Fix - Resolves an issue with PPCP - Credit Cards 3DS. ([PFW-921](https://github.com/angelleye/paypal-woocommerce/pull/1622))

= 3.0.3 - 11.17.2021 =
* Feature - Adds an option to enable/disable an admin email notification when PayPal errors occur. ([PFW-911](https://github.com/angelleye/paypal-woocommerce/issues/1618))
* Tweak - Adjustments to PayPal sdk function to avoid time error. ([PFW-917](https://github.com/angelleye/paypal-woocommerce/pull/1616))
* Tweak - Updates logic for localhost detection function. ([PFW-920](https://github.com/angelleye/paypal-woocommerce/pull/1619))
* Fix - Resolves an issue with PPCP custom_id value. ([PFW-913](https://github.com/angelleye/paypal-woocommerce/pull/1617))

= 3.0.2 - 11.15.2021 =
* Feature - Adds Soft Descriptor setting to credit card gateways so you can set what shows on customer credit card statements. ([PFW-910](https://github.com/angelleye/paypal-woocommerce/issues/1612))
* Feature - Adds Venmo Checkout Integration. ([PFW-885](https://github.com/angelleye/paypal-woocommerce/pull/1609))
* Tweak - Adjustments to avoid errors when item calculations from Woo are not accurate. ([PFW-904](https://github.com/angelleye/paypal-woocommerce/pull/1612))
* Tweak - Updates logic for Enable/Disable Advanced Credit Cards based on API response. ([PFW-894](https://github.com/angelleye/paypal-woocommerce/pull/1610))
* Tweak - Updates logic for Display Payment gateways when smart buttons are disabled. ([PFW-897](https://github.com/angelleye/paypal-woocommerce/pull/1613))
* Fix - Resolves an issue with Seller created Woo orders are not working properly. ([PFW-895](https://github.com/angelleye/paypal-woocommerce/pull/1611))
* Fix - Resolves an issue with PPCP to Unable hide debit/credit cards on the cart page. ([PFW-905](https://github.com/angelleye/paypal-woocommerce/pull/1614))
* Fix - Resolved shorting issue with payment gateways. ([PFW-896](https://github.com/angelleye/paypal-woocommerce/pull/1608))

= 3.0.1 - 11.02.2021 =
* Tweak - Adds Configure URL and Update plugin details. ([PFW-892](https://github.com/angelleye/paypal-woocommerce/pull/1605))
* Fix - Resolves Gateway setting page issue. ([PFW-893](https://github.com/angelleye/paypal-woocommerce/pull/1604))

= 3.0.0 - 11.02.2021 =
* Feature - Adds PayPal PayPal Complete Payments. ([PFW-27](https://github.com/angelleye/paypal-woocommerce/pull/1603))

= 2.5.19 - 18.10.2021 =
* Feature - Re-Added required hooks for our PayPal for WooCommerce Multi-Account extension. ([PFW-813](https://github.com/angelleye/paypal-woocommerce/pull/1557))
* Tweak - Adjustments for PHP 8.0 compatibility. ([PFW-863](https://github.com/angelleye/paypal-woocommerce/pull/1583))
* Fix - Resolves Conflict with All Import Pro plugin. ([PFW-866](https://github.com/angelleye/paypal-woocommerce/pull/1586))
* Fix - Resolves an issue with Express Checkout when Sending invoice from admin. ([PFW-853](https://github.com/angelleye/paypal-woocommerce/issues/1580))


= 2.5.18- 10.07.2021 =
* Tweak - Updates Partially Paid Email template Override. ([PFW-858](https://github.com/angelleye/paypal-woocommerce/pull/1579))
* Fix - Resolves CSS Conflict. ([PFW-864](https://github.com/angelleye/paypal-woocommerce/pull/1581))

= 2.5.17 - 09.30.2021 =
* Tweak - Updates Braintree PayPal checkout type. ([PFW-494](https://github.com/angelleye/paypal-woocommerce/pull/1575))
* Feature - Adds custom class at order page. ([PFW-152](https://github.com/angelleye/paypal-woocommerce/pull/1578))

= 2.5.16 - 09.16.2021 =
* Fix - Resolves PHP notice related to checkout page. ([PFW-856](https://github.com/angelleye/paypal-woocommerce/pull/1577))

= 2.5.15 - 09.13.2021 =
* Tweak - Upgrades Braintree Drop-in JS ([PFW-847](https://github.com/angelleye/paypal-woocommerce/pull/1573))
* Fix - Resolves a PHP error, when PHP 8.0 version. ([PFW-839](https://github.com/angelleye/paypal-woocommerce/issues/1572))

= 2.5.14 - 08.20.2021 =
* Tweak - Adjusts CSS for Cancel Order button on Express Checkout review page. ([PFW-841](https://github.com/angelleye/paypal-woocommerce/pull/1567))
* Fix - Resolves Payment Gateway Sorting issue. ([PFW-840](https://github.com/angelleye/paypal-woocommerce/pull/1566))

= 2.5.13 - 08.20.2021 =
* Fix - Resolves Braintree Compatibility with WooCommerce 2.6.2 issue. ([PFW-842](https://github.com/angelleye/paypal-woocommerce/pull/1568))

= 2.5.12 - 07.19.2021 =
* Fix - Resolves an issue with CartFlow with subscription. ([PFW-820](https://github.com/angelleye/paypal-woocommerce/pull/1562))

= 2.5.11 - 07.12.2021 =
* Tweak - Updates Update Braintree SDK. ([PFW-824](https://github.com/angelleye/paypal-woocommerce/pull/1560))

= 2.5.10 - 07.01.2021 =
* Fix - Resolves SG Optimizer issue. ([PFW-815](https://github.com/angelleye/paypal-woocommerce/pull/1558))

= 2.5.9 - 05.25.2021 =
* Fix - Resolves Braintree ACH issue. ([PFW-806](https://github.com/angelleye/paypal-woocommerce/pull/1552))

= 2.5.8 - 05.18.2021 =
* Feature - Adds Webtoffee Subscriptions compatibility. ([PFW-792](https://github.com/angelleye/paypal-woocommerce/pull/1549))

= 2.5.7 - 04.13.2021 =
* Feature - Add WCVendor Compatibility with Enable Express Checkout Option. ([PFW-791](https://github.com/angelleye/paypal-woocommerce/pull/1545))

= 2.5.6 - 04.05.2021 =
* Fix - Adjust Line Item for Discounted Orders. ([PFW-713](https://github.com/angelleye/paypal-woocommerce/pull/1543))
* Fix - Adjust subscription order status based on gateway setting. ([PR-1542](https://github.com/angelleye/paypal-woocommerce/pull/1542))

= 2.5.5 - 03.30.2021 =
* Feature - Adds option for Enable Express Checkout by default on all new products. ([PFW-748](https://github.com/angelleye/paypal-woocommerce/pull/1541))
* Fix - Adjust Hide/Show PayPal Credit gateway icon. ([PFW-787](https://github.com/angelleye/paypal-woocommerce/pull/1540))
* Fix - Resolves Woo Checkout and PayPal Address Override issue. ([PFW-785](https://github.com/angelleye/paypal-woocommerce/pull/1539))

= 2.5.4 - 03.22.2021 =
* Fix - Resolves Products with no shipping cost issue. ([PFW-770](https://github.com/angelleye/paypal-woocommerce/pull/1534))
* Fix - Resolves a PHP error, call to a member function get(). ([PFW-771](https://github.com/angelleye/paypal-woocommerce/pull/1538))

= 2.5.3 - 03.19.2021 =
* Fix - Resolves PayPal Smart Buttons - Guest Checkout spinner issue. ([PFW-783](https://github.com/angelleye/paypal-woocommerce/pull/1537))

= 2.5.2 - 03.10.2021 =
* Fix - Adjust Buy Now Pay Later Messaging. ([PFW-767](https://github.com/angelleye/paypal-woocommerce/pull/1533))

= 2.5.1 - 02.22.2021 =
* Feature - Adds SiteGround SG Optimize compatibility. ([PFW-709](https://github.com/angelleye/paypal-woocommerce/pull/1529))
* Fix - Adjust Buy Now Pay Later Messaging. ([PFW-760](https://github.com/angelleye/paypal-woocommerce/pull/1530))

= 2.5.0 - 02.14.2021 =
* Feature - Adds Braintree ACH Payment. ([PFW-725](https://github.com/angelleye/paypal-woocommerce/pull/1528))
* Feature - Adds FraudNet Integration. ([PFW-712](https://github.com/angelleye/paypal-woocommerce/pull/1522))
* Fix - Resolves Woo Smart Coupons Compatibility issue. ([PFW-140](https://github.com/angelleye/paypal-woocommerce/issues/1526))

= 2.4.9 - 01.18.2020 =
* Fix - Resolves Express Checkout - Smart Buttons issue. ([PFW-753](https://github.com/angelleye/paypal-woocommerce/pull/1524))

= 2.4.8 - 01.14.2020 =
* Fix - Adjust string for use with WPML translation. ([PFW-724](https://github.com/angelleye/paypal-woocommerce/pull/1519))
* Fix - Improve smart button loading time. ([PFW-718](https://github.com/angelleye/paypal-woocommerce/pull/1520))
* Fix - Resolves Cartflow with subscription issue. ([PFW-723](https://github.com/angelleye/paypal-woocommerce/pull/1521))
* Fix - Resolves Express Checkout - Smart Buttons sometimes load on checkout and sometimes do not issue. ([PFW-720](https://github.com/angelleye/paypal-woocommerce/pull/1523))

= 2.4.7 - 12.14.2020 =
* Feature - Adds CartFlows Pro compatibility. ([PFW-717](https://github.com/angelleye/paypal-woocommerce/pull/1513))
* Tweak - Resolves Transaction ID is not getting saved correctly. ([PFW-722](https://github.com/angelleye/paypal-woocommerce/issues/1515))
* Fix - Resolves Smart Buttons JS issue. ([PFW-721](https://github.com/angelleye/paypal-woocommerce/issues/1514))

= 2.4.6 - 11.13.2020 =
* Tweak - Update .pot file. ([PFW-696](https://github.com/angelleye/paypal-woocommerce/issues/1509))
* Tweak - Resolves Smart Buttons Sometimes Not Showing Up issue. ([PFW-711](https://github.com/angelleye/paypal-woocommerce/issues/1510))
* Tweak - Display BNPL only for US country. ([PFW-704](https://github.com/angelleye/paypal-woocommerce/issues/1511))
* Fix - Resolves Smart Buttons Alignment issue. ([PFW-708](https://github.com/angelleye/paypal-woocommerce/issues/1506))
* Fix - Resolves API Credentials issue. ([PFW-638](https://github.com/angelleye/paypal-woocommerce/issues/1508))

= 2.4.5 - 10.29.2020 =
* Fix - Resolves Woo Smart Coupons Compatibility issue. ([PFW-140](https://github.com/angelleye/paypal-woocommerce/issues/1505))

= 2.4.4 - 10.20.2020 =
* Fix - Resolves Conflict with WooCommerce Stripe Payment Gateway. ([PFW-698](https://github.com/angelleye/paypal-woocommerce/pull/1504))

= 2.4.3 - 10.15.2020 =
* Verification - WooCommerce 4.6.0 compatibility.

= 2.4.2 - 10.12.2020 =
* Feature - Adds Trigger event for PayPal Smart button action. ([PFW-678](https://github.com/angelleye/paypal-woocommerce/pull/1503))
* Tweak - Enable PayPal Credit Messaging (BNPL) for all countries. ([PFW-699](https://github.com/angelleye/paypal-woocommerce/pull/1501))
* Tweak - Remove WooCoomerce Email filter. ([PFW-695](https://github.com/angelleye/paypal-woocommerce/pull/1497))
* Fix - Resolves Google reCAPTCHA v3 related issue. ([PFW-702](https://github.com/angelleye/paypal-woocommerce/pull/1502))

= 2.4.1 - 10.04.2020 =
* Fix - Resolves PayPal Credit Messaging related issue. ([PFW-697](https://github.com/angelleye/paypal-woocommerce/pull/1500))

= 2.4.0 - 09.28.2020 =
* Feature - Upgrades PayPal Smart Button JS. ([PFW-682](https://github.com/angelleye/paypal-woocommerce/pull/1490)) ([PFW-692](https://github.com/angelleye/paypal-woocommerce/pull/1495))
* Feature - Adds PayPal Credit Messaging - Buy Now Pay Later. ([PFW-679](https://github.com/angelleye/paypal-woocommerce/pull/1493)) ([PFW-692](https://github.com/angelleye/paypal-woocommerce/pull/1495))
* Tweak - Adds Deprecation notice for the PayPal Credit Card Rest API. ([PFW-685](https://github.com/angelleye/paypal-woocommerce/pull/1489))
* Tweak - Removes meta tag for PayPal Smart button. ([PFW-676](https://github.com/angelleye/paypal-woocommerce/pull/1492))
* Tweak - Removes the Version string from HTML header. ([PFW-694](https://github.com/angelleye/paypal-woocommerce/pull/1494)) ([PFW-694-A](https://github.com/angelleye/paypal-woocommerce/pull/1496))

= 2.3.8 - 09.09.2020 =
* Verification - WooCommerce 4.5.0 compatibility.

= 2.3.7 - 09.04.2020 =
* Verification - WooCommerce 4.4.1 and WordPress 5.5.1 compatibility.

= 2.3.6 - 08.26.2020 =
* Fix - "WooCommerce Multilingual Multi-Currency compability" plugin compatibility. ([PFW-672](https://github.com/angelleye/paypal-woocommerce/pull/1487))

= 2.3.5 - 08.20.2020 =
* Fix - Resolves a PHP error, Reference Transaction from admin side. ([PFW-674](https://github.com/angelleye/paypal-woocommerce/pull/1485))
* Tweak - Adds WooCommerce 4.4.0 Compatibility. ([PFW-675](https://github.com/angelleye/paypal-woocommerce/pull/1486))

= 2.3.4 - 08.17.2020 =
* Fix - Adds WooCommerce 3.6.3 Compatibility. ([PFW-673](https://github.com/angelleye/paypal-woocommerce/pull/1484))

= 2.3.3 - 08.08.2020 =
* Feature - Google reCAPTCHA v3 on Checkout page with PayFlow and DDP Gateway ([PFW-668](https://github.com/angelleye/paypal-woocommerce/pull/1483))
* Tweak - Removed "Token Payment Not Available with PFWMA" admin notice ([PFW-669](https://github.com/angelleye/paypal-woocommerce/pull/1482))

= 2.3.2 - 07.30.2020 =
* Fix - Smart Button CSS Conflict ([PFW-662](https://github.com/angelleye/paypal-woocommerce/pull/1481))
* Fix - Credit Card Expiration Date Fields CSS Conflict ([PFW-661](https://github.com/angelleye/paypal-woocommerce/pull/1480))
* Fix - DDP and Pay Flow Credit Card Holder Name Field Issue ([PFW-667](https://github.com/angelleye/paypal-woocommerce/pull/1479))
* Fix - Invalid Email Results in A 404 Page Instead of The Order Review Page ([PFW-666](https://github.com/angelleye/paypal-woocommerce/pull/1478))

= 2.3.1 - 07.22.2020 =
* Fix - Fatal error resolved with the Session Function ([PFW-664](https://github.com/angelleye/paypal-woocommerce/pull/1477))

= 2.3.0 - 07.22.2020 =
* Fix - General improvement with WooCommerce Session Object Initialization and Validation ([PFW-664](https://github.com/angelleye/paypal-woocommerce/pull/1477))
* Fix - Express checkout compatibility with Woo Subscription for the New Users ([PFW-663](https://github.com/angelleye/paypal-woocommerce/pull/1476))
* Fix - PayPal Pro Cardholder first name and last name issue ([PFW-656](https://github.com/angelleye/paypal-woocommerce/pull/1475))
* Fix - General improvement with order object validation to avoid fatal errors ([PFW-658](https://github.com/angelleye/paypal-woocommerce/pull/1474))

= 2.2.10 - 07.13.2020 =
* Fix - Smart button responsive issue resolved ([PFW-625](https://github.com/angelleye/paypal-woocommerce/pull/1473))
* Tweak - Translation file update ([PFW-647](https://github.com/angelleye/paypal-woocommerce/pull/1472))
* Fix - Billing address override issue resolved with Express Checkout ([PFW-652](https://github.com/angelleye/paypal-woocommerce/pull/1470))
* Fix - Allow users to Re-enable Smart Payment Buttons once it's disabled ([PFW-654](https://github.com/angelleye/paypal-woocommerce/pull/1471))

= 2.2.9 - 07.02.2020 =
* Fix - Resolves Special character issue with API password ([PFW-650](https://github.com/angelleye/paypal-woocommerce/pull/1469))

= 2.2.8 - 07.01.2020 =
* Feature - Compatibility added for Split Payment across Credit Cards ([PFW-642](https://github.com/angelleye/paypal-woocommerce/pull/1466))

= 2.2.7 - 07.01.2020 =
* Fix - Special character support added for API Username ([PFW-645](https://github.com/angelleye/paypal-woocommerce/pull/1468))
* Tweak - UI fixes on Settings page ([PFW-646](https://github.com/angelleye/paypal-woocommerce/pull/1467))

= 2.2.6 - 06.24.2020 =
* Fix - Update PayPal Payflow Iframe ([PFW-644](https://github.com/angelleye/paypal-woocommerce/pull/1465))
* Tweak - Improved Partial Success Email Template ([PFW-643](https://github.com/angelleye/paypal-woocommerce/pull/1464))

= 2.2.5 - 06.10.2020 =
* Feature - Product Level Authorization and Capture with Express Checkout and Braintree Payment Gateway ([PFW-560](https://github.com/angelleye/paypal-woocommerce/pull/1441))
* Tweak - Improved data accessors to use WooCommerce functions ([PFW-619](https://github.com/angelleye/paypal-woocommerce/pull/1462))
* Fix - Call get_cart function after wp_loaded action ([PFW-641](https://github.com/angelleye/paypal-woocommerce/pull/1460))
* Fix - Cartflow discount issue resolved ([PFW-640](https://github.com/angelleye/paypal-woocommerce/pull/1459))
* Tweak - Partial Success Order Handling ([PFW-636](https://github.com/angelleye/paypal-woocommerce/pull/1458))

= 2.2.4 - 04.06.2020 =
* Compatibility with WooCommerce 4.2 & WordPress 5.4.1

= 2.2.3 - 05.07.2020 =
* Tweak - Added the PPREF Meta Key for the Payflow Payment Processor Gateway ([PFW-611](https://github.com/angelleye/paypal-woocommerce/pull/1452))
* Tweak - Woo Checkout Add-Ons Compatibility ([PFW-614](https://github.com/angelleye/paypal-woocommerce/pull/1455))
* Fix - Fixes Braintree requirement validation notice ([PFW-603](https://github.com/angelleye/paypal-woocommerce/pull/1456))

= 2.2.2 - 04.30.2020 =
* Fix - Resolves fatal error on WooCommerce Payment methods page & Cartflows checkout ([PFW-602](https://github.com/angelleye/paypal-woocommerce/pull/1450))

= 2.2.1 - 04.30.2020 =
* Tweak - PayFlow - Memo Field Adjustment ([PFW-596](https://github.com/angelleye/paypal-woocommerce/pull/1449))

= 2.2.0 - 04.29.2020 =
* Feature - Upgrades Braintree SDK from 3.34.0. to 5.0.0 ([PFW-595](https://github.com/angelleye/paypal-woocommerce/pull/1448))
* Tweak - Added filter to override allowed product type with express checkout payment method. ([PFW-587](https://github.com/angelleye/paypal-woocommerce/pull/1447))

= 2.1.16 - 04.07.2020 =
* Verification - WooCommerce 4.0.1 and WordPress 5.4 compatibility.

= 2.1.15 - 03.27.2020 =
* Tweak - Adds required hooks for our PayPal Shipment tracking. ([PFW-563](https://github.com/angelleye/paypal-woocommerce/pull/1423))
* Tweak – Adjustments “Thank you�? page message. ([PFW-566](https://github.com/angelleye/paypal-woocommerce/pull/1425))
* Fix - Resolves jQuery conflict. ([PFW-565](https://github.com/angelleye/paypal-woocommerce/pull/1424))
* Fix - Correct year format as per cardinal commerce docs. ([#1430](https://github.com/angelleye/paypal-woocommerce/pull/1430))
* Fix - "WooCommerce Booster Currency Switcher" plugin compatibility. ([PFW-571](https://github.com/angelleye/paypal-woocommerce/pull/1429))
* Fix - Resolves a conflict with multi-currency sites with Braintree. ([PFW-574](https://github.com/angelleye/paypal-woocommerce/pull/1434))
* Fix - Resolves a conflict with the Express Checkout PHP code. ([PFW-578](https://github.com/angelleye/paypal-woocommerce/pull/1436))

= 2.1.14 - 02.03.2020 =
* Fix - Resolves an issue with W3 Total Cache. ([PFW-561](https://github.com/angelleye/paypal-woocommerce/pull/1422))

= 2.1.13 - 01.29.2020 =
* Feature - Adds WooCommerce 3.8.0 Compatibility. ([PFW-554](https://github.com/angelleye/paypal-woocommerce/pull/1416)) ([PFW-553](https://github.com/angelleye/paypal-woocommerce/pull/1418))
* Tweak – Adjustments “Thank you�? page message to comply with PayPal Guidelines. ([PFW-552](https://github.com/angelleye/paypal-woocommerce/pull/1414))
* Tweak - Adjustments to admin notice display. ([PFW-531](https://github.com/angelleye/paypal-woocommerce/pull/1417))
* Fix - Resolves some PHP notices. ([PFW-66](https://github.com/angelleye/paypal-woocommerce/pull/1409)) ([PFW-163](https://github.com/angelleye/paypal-woocommerce/pull/1410))
* Fix - Resolves an issue with Woo Subscriptions - Refund. ([PFW-550](https://github.com/angelleye/paypal-woocommerce/pull/1411))
* Fix - Resolves an issue with Braintree - Soft Descriptor. ([PFW-69](https://github.com/angelleye/paypal-woocommerce/pull/1412))
* Fix - Resolves an issue with PayPal Express Checkout - Authorization. ([PFW-514](https://github.com/angelleye/paypal-woocommerce/pull/1413))
* Fix - Resolves an issue were Smart button not displaying with Shortcode. ([PFW-94](https://github.com/angelleye/paypal-woocommerce/pull/1415))

= 2.1.12 - 12.30.2019 =
* Tweak - Adjustment to Express Checkout PayPal error 10486 and returns the user to PayPal so they can choose another payment method per PayPal's documentation. ([PFW-466](https://github.com/angelleye/paypal-woocommerce/pull/1406))
* Tweak - Adjustments to PayPal SuccessWithWarning Handling. ([PFW-529](https://github.com/angelleye/paypal-woocommerce/pull/1407))

= 2.1.11 - 12.23.2019 =
* Tweak - Adjustments to PayPal SuccessWithWarning Handling. ([PFW-529](https://github.com/angelleye/paypal-woocommerce/pull/1402))
* Tweak - Adjustments to Sandbox details Notice don't show when description is empty. ([PFW-541](https://github.com/angelleye/paypal-woocommerce/pull/1403))
* Tweak - Adjustment to Updater plugin notice dismissible. ([PFW-536](https://github.com/angelleye/paypal-woocommerce/pull/1404))

= 2.1.10 - 12.10.2019 =
* Tweak - CSS tweaks to resolve viewed on a small/mobile device payment gateway setting issues. ([PFW-518](https://github.com/angelleye/paypal-woocommerce/pull/1392))
* Tweak - Adjustment to Express Checkout - Product Page Cancel. ([PFW-519](https://github.com/angelleye/paypal-woocommerce/pull/1393))
* Tweak - Adjustment to Express Checkout - Checkout Page Display. ([PFW-532](https://github.com/angelleye/paypal-woocommerce/pull/1395))
* Tweak - Adjustment to Updater plugin notice dismissible. ([PFW-536](https://github.com/angelleye/paypal-woocommerce/pull/1396))
* Tweak - Improves CSS styles on Credit Card forms. ([PFW-530](https://github.com/angelleye/paypal-woocommerce/pull/1398))
* Tweak - Adjustment to Express Checkout - Smart Button Options. ([PFW-523](https://github.com/angelleye/paypal-woocommerce/pull/1401))
* Fix - Resolves an issue with CartFlow Reference Transactions. ([PFW-537](https://github.com/angelleye/paypal-woocommerce/pull/1399))

= 2.1.9 - 11.20.2019 =
* Fix - Resolves some PHP notices. ([PFW-512](https://github.com/angelleye/paypal-woocommerce/pull/1390))
* Fix - Resolves an issue where Express Checkout - Smart Buttons Product Page option conflict with Minicart. ([PFW-520](https://github.com/angelleye/paypal-woocommerce/pull/1391))

= 2.1.8 - 11.05.2019 =
* Feature - Adds WooCommerce 3.8.0 Compatibility. ([PFW-522](https://github.com/angelleye/paypal-woocommerce/pull/1389))

= 2.1.7 - 11.05.2019 =
* Tweak - Adjustment to Express Checkout - Smart Button Options. ([PFW-477](https://github.com/angelleye/paypal-woocommerce/pull/1388))
* Tweak - Adjustment to Express Checkout Minicart by default disable. ([PFW-516](https://github.com/angelleye/paypal-woocommerce/pull/1386))
* Tweak - Adjustment to Express Checkout Hide all smart button option when Enable Smart Buttons is disable. ([PFW-517](https://github.com/angelleye/paypal-woocommerce/pull/1387))

= 2.1.6 - 10.25.2019 =
* Tweak - Disable Token Payments when Multi-Account plugin enable. ([PFW-509](https://github.com/angelleye/paypal-woocommerce/pull/1385))
* Fix - Resolves an issue where the wrong payment method displaying on order detail page. ([PFW-505](https://github.com/angelleye/paypal-woocommerce/pull/1380))
* Fix - Resolves an issue with Braintree where place order not working. ([PFW-506](https://github.com/angelleye/paypal-woocommerce/pull/1382))
* Fix - Resolves an issue with Braintree where saved cards not displaying on Payment Methods Page. ([PFW-507](https://github.com/angelleye/paypal-woocommerce/pull/1383))
* Fix - Resolves an issue with customer IP address in API requests. ([PFW-484](https://github.com/angelleye/paypal-woocommerce/pull/1381))
* Fix - Resolves conflict with CartFlows Settings plugin. ([PFW-510](https://github.com/angelleye/paypal-woocommerce/pull/1384))

= 2.1.5 - 10.15.2019 =
* Feature - Adds 3DSecure to PayPal Payments Pro 2.0 (PayFlow). ([PFW-408](https://github.com/angelleye/paypal-woocommerce/pull/1373))
* Tweak - Adjustment default sandbox credentials for PayFlow so you don't have to setup your own test account for sandbox testing. ([PFW-495](https://github.com/angelleye/paypal-woocommerce/pull/1370))
* Fix - Resolves an issue where the shipping address was not displaying on thank you page. ([PFW-498](https://github.com/angelleye/paypal-woocommerce/pull/1368))
* Fix - Resolves an issue where No spinner when clicking Continue / Pay Now from the PayPal pop. ([PFW-497](https://github.com/angelleye/paypal-woocommerce/pull/1369))
* Fix - Resolves an issue where the Use a new payment method displaying on checkout page. ([PFW-503](https://github.com/angelleye/paypal-woocommerce/pull/1372))
* Fix - Resolves an issue where the checkout error was not displaying on cartflow page. ([PFW-502](https://github.com/angelleye/paypal-woocommerce/pull/1371))

= 2.1.4 - 10.08.2019 =
* Fix - Resolves an issue with checkout page validation focus. ([PFW-487](https://github.com/angelleye/paypal-woocommerce/pull/1366))
* Fix - Re-Added required hooks for our PayPal for WooCommerce Multi-Account extension. ([PFW-496](https://github.com/angelleye/paypal-woocommerce/pull/1367))

= 2.1.3 - 10.03.2019 =
* Tweak - Adds required hooks for our PayPal for WooCommerce Multi-Account extension. ([PFW-464](https://github.com/angelleye/paypal-woocommerce/pull/1364))
* Feature - Adds CartFlows compatibility. ([PFW-493](https://github.com/angelleye/paypal-woocommerce/pull/1365))

= 2.1.2 - 09.17.2019 =
* Tweak - Adjustment to ensure the PayPal Express Checkout button on checkout pages validation display on checkout page. ([PFW-479](https://github.com/angelleye/paypal-woocommerce/pull/1358))
* Tweak - Adjustments to CartFlows compatibility with bump order. ([PFW-482](https://github.com/angelleye/paypal-woocommerce/pull/1359))
* Tweak - Adjustments to Braintree gateway always send merchant_account_id when it available. ([#1361](https://github.com/angelleye/paypal-woocommerce/pull/1361))
* Tweak - Adjustments to CartFlows compatibility with pre checkout offer. ([PFW-488](https://github.com/angelleye/paypal-woocommerce/pull/1363))
* Fix - Resolves an issue with Cartflow plugin were Discount Values getting Ignored. ([PFW-481](https://github.com/angelleye/paypal-woocommerce/pull/1357))

= 2.1.1 - 09.02.2019 =
* Feature - Adds CartFlows compatibility. ([PFW-461](https://github.com/angelleye/paypal-woocommerce/pull/1355))
* Feature - Adds hook for Differentiate between Woo checkout and PayPal review page. ([PFW-452](https://github.com/angelleye/paypal-woocommerce/pull/1350))
* Feature - Adds WooCommerce 3.7 Compatibility. ([PFW-463](https://github.com/angelleye/paypal-woocommerce/pull/1356))
* Tweak - Adjustments to Marketing Sidebar - Newsletter Signup Adjustment use sendy. ([PFW-460](https://github.com/angelleye/paypal-woocommerce/pull/1344))
* Tweak - Adjustments to PayPal SuccessWithWarning Handling. ([PFW-454](https://github.com/angelleye/paypal-woocommerce/pull/1349))
* Tweak - Adjustments to Line Item Details - Subtotal Mismatch Behavior Option. ([PFW-458](https://github.com/angelleye/paypal-woocommerce/pull/1354))
* Fix - Resolves an issue with Express Checkout PayPal buttons hide when used upsell product. ([PFW-427](https://github.com/angelleye/paypal-woocommerce/pull/1345))
* Fix - Resolves an issue with Express Checkout email and phone number not pass in request. ([PFW-459](https://github.com/angelleye/paypal-woocommerce/pull/1347))
* Fix - Resolves an issue with WP Widget Title. ([PFW-462](https://github.com/angelleye/paypal-woocommerce/pull/1348))
* Fix - Resolves PHP notice related to Braintree option. ([PFW-467](https://github.com/angelleye/paypal-woocommerce/pull/1351))
* Fix - Resolves a Tokenization problem with Braintree. ([PFW-469](https://github.com/angelleye/paypal-woocommerce/pull/1352))
* Fix - Resolves an issue with Aelia Multi-Currency plugin were Tax Decimal Values getting Ignored. ([PFW-412](https://github.com/angelleye/paypal-woocommerce/pull/1353))

= 2.1.0 - 07.14.2019 =
* Feature - Multi-Currency Suite compatibility. ([PFW-148](https://github.com/angelleye/paypal-woocommerce/pull/1322))
* Fix - Resolves an issue with Express Checkout as a Missing Parameter on subscription purchases. ([PFW-418](https://github.com/angelleye/paypal-woocommerce/pull/1316))
* Fix - Resolves an issue with Express Checkout as a Missing PayerID. ([PFW-437](https://github.com/angelleye/paypal-woocommerce/pull/1332))
* Fix - Resolves an issue with Express Checkout Billing Agreement Bug. ([PFW-429](https://github.com/angelleye/paypal-woocommerce/pull/1321)) ([PFW-457](https://github.com/angelleye/paypal-woocommerce/pull/1343))
* Fix - Resolves an issue where disabling PayPal buttons in mini-cart would sometimes disable them from Woo checkout page as well. ([PFW-430](https://github.com/angelleye/paypal-woocommerce/pull/1324))
* Fix - Resolves typos in Express Checkout Page Display setting. ([PFW-421](https://github.com/angelleye/paypal-woocommerce/pull/1325))
* Fix - Resolves an issue with PayPal Payflow where AVS & Card Security Code display Multiple time on Mail. ([PFW-431](https://github.com/angelleye/paypal-woocommerce/pull/1326))
* Fix - Resolves a Compatibility issue with Woo Subscriptions. ([PFW-433](https://github.com/angelleye/paypal-woocommerce/pull/1327))
* Fix - Updates push notification system sync time interval. ([PFW-435](https://github.com/angelleye/paypal-woocommerce/pull/1327))
* Fix - Resolves an issue with PayPal sandbox / test mode at the product level. ([PFW-409](https://github.com/angelleye/paypal-woocommerce/pull/1331))
* Fix - Resolves a problem with PayPal Pro when the subtotal is zero and all you are paying for is shipping. ([PFW-425](https://github.com/angelleye/paypal-woocommerce/pull/1333)) ([PFW-447](https://github.com/angelleye/paypal-woocommerce/pull/1335))
* Fix - Resolves a problem with Tokenization and Multi-Account plugin ([PFW-449](https://github.com/angelleye/paypal-woocommerce/pull/1336))
* Fix - Resolves a problem with duplicate opt-in activation logging notice. ([PFW-451](https://github.com/angelleye/paypal-woocommerce/pull/1338))
* Fix - Resolves conflict with Braintree for GravityForms plugin. ([PFW-453](https://github.com/angelleye/paypal-woocommerce/pull/1340))
* Tweak - Stops stripping special characters from Invoice ID value passed to PayPal. ([PFW-434](https://github.com/angelleye/paypal-woocommerce/pull/1341))
* Tweak - Performance improvements. ([PFW-406](https://github.com/angelleye/paypal-woocommerce/pull/1320))
* Tweak - Adjustments to prevent duplicate order with Express Checkout. ([#1329](https://github.com/angelleye/paypal-woocommerce/pull/1329))
* Tweak - Adjustments to Express Checkout Tokenization checkbox html. ([PFW-442](https://github.com/angelleye/paypal-woocommerce/pull/1334))
* Tweak - Adjustments to Express Checkout PayPal Credit to Enable for all the Country. ([PFW-456](https://github.com/angelleye/paypal-woocommerce/pull/1342))

= 2.0.1 - 05.31.2019 =
* Feature - Adds autocomplete=new-password to all API credential fields in settings so that password managers will not interfere.  ([PFW-403](https://github.com/angelleye/paypal-woocommerce/pull/1314))
* Tweak - Adjustments to admin notice display. ([PFW-410](https://github.com/angelleye/paypal-woocommerce/pull/1312))
* Tweak - Adjustments to handle orders with decimal value quantities. ([PFW-414](https://github.com/angelleye/paypal-woocommerce/pull/1315))
* Tweak - Check for token match on return to site, and resolve fatal error. ([PFW-424](https://github.com/angelleye/paypal-woocommerce/pull/1317))
* Fix - Resolves an issue with saving Express Checkout as a token payment method. ([PFW-426](https://github.com/angelleye/paypal-woocommerce/pull/1318))
* Fix - Resolves an unexpected token error that happens on rare occasions. ([PFW-428](https://github.com/angelleye/paypal-woocommerce/pull/1319))

= 2.0.0 - 04.30.2019 =
* Feature - Adds compatibility for our Updater plugin to get future notices and automated updates. ([PFWA-31](https://github.com/angelleye/paypal-woocommerce/pull/1292)) ([PFW-396](https://github.com/angelleye/paypal-woocommerce/pull/1305))
* Feature - Adds push notification system and settings sidebar. ([PFW-343](https://github.com/angelleye/paypal-woocommerce/pull/1279)) ([PFWA-3](https://github.com/angelleye/paypal-woocommerce/pull/1285)) ([PFW-399](https://github.com/angelleye/paypal-woocommerce/pull/1307))
* Feature - Adds ability to disable PayPal Smart Buttons in the Woo Checkout page gateway list. ([PFW-359](https://github.com/angelleye/paypal-woocommerce/pull/1277))
* Feature - Woo Side Cart compatibility. ([PFWA-160](https://github.com/angelleye/paypal-woocommerce/pull/1293))
* Feature - Adds 3DSecure to Website Payments Pro 3.0 (DoDirectPayment). ([PFW-16](https://github.com/angelleye/paypal-woocommerce/pull/1308))
* Tweak - Adjusts the way order properties are accessed. ([PFWA-164](https://github.com/angelleye/paypal-woocommerce/pull/1300))
* Tweak - Adds feedback request when deactivating the plugin. ([PFWA-2](https://github.com/angelleye/paypal-woocommerce/pull/1291))
* Tweak - Updates plugin action links. ([PFWA-161](https://github.com/angelleye/paypal-woocommerce/pull/1295)) ([PFWA-18](https://github.com/angelleye/paypal-woocommerce/pull/1296))
* Tweak - Updates links in settings sidebar and plugin action links. ([PFWA-34](https://github.com/angelleye/paypal-woocommerce/pull/1302))
* Tweak - Adds more specific error messaging to Braintree Payments. ([PFW-395](https://github.com/angelleye/paypal-woocommerce/pull/1309))
* Fix - Resolves an issue with Braintree token payments. ([PFW-357](https://github.com/angelleye/paypal-woocommerce/pull/1280)) ([PFW-372](https://github.com/angelleye/paypal-woocommerce/pull/1284)) ([PFWA-24](https://github.com/angelleye/paypal-woocommerce/pull/1298))
* Fix - Adjusts credit card number validation logic to resolve rare occurrences of false-negatives. ([PFW-369](https://github.com/angelleye/paypal-woocommerce/pull/1283))
* Fix - Resolves a compatibility issue with Woo Subscriptions where payments were triggered when payment method was updated by user. ([PFWA-15](https://github.com/angelleye/paypal-woocommerce/pull/1287))
* Fix - Resolves an issue where the PayPal Smart Buttons would show up on the Woo checkout page during $0.00 free orders. ([PFWA-165](https://github.com/angelleye/paypal-woocommerce/pull/1301))
* Fix - Resolves a conflict with multi-currency sites and Woo Subscriptions payments. ([PFW-397](https://github.com/angelleye/paypal-woocommerce/pull/1310))

= 1.5.7 - 01.20.2019 =
* Fix - Adjustments to coincide with recent Woo changes and resolve PayPal button performance issues. ([PFW-356](https://github.com/angelleye/paypal-woocommerce/pull/1274))

= 1.5.6 - 01.19.2019 =
* Fix - Resolves a problem with Express Checkout button display on some themes. ([PFW-354](https://github.com/angelleye/paypal-woocommerce/pull/1273))

= 1.5.5 - 01.17.2019 =
* Feature - "Checkout WC" Compatibility with PayPal Express Checkout. ([PFW-305](https://github.com/angelleye/paypal-woocommerce/pull/1254))
* Feature - Adds Express Checkout Smart Button functionality to Woo checkout page. ([PFW-303](https://github.com/angelleye/paypal-woocommerce/pull/1258))
* Feature - Adds an opt-in for basic logging to help us improve the plugin. ([PFW-341](https://angelleye.atlassian.net/browse/PFW-341))
* Feature - Adds the ability to set Express Checkout Smart Button options specific to product pages, cart page, and checkout page. ([PFW-334](https://github.com/angelleye/paypal-woocommerce/pull/1261))
* Tweak - Adjusts the way Maestro cards are handled with regard to regular vs. token payments. ([PFW-329](https://github.com/angelleye/paypal-woocommerce/pull/1255))
* Tweak - Improved method for handling WooCommerce subtotal calculations mis-matches to avoid PayPal checkout errors. ([PFW-318](https://github.com/angelleye/paypal-woocommerce/pull/1257))
* Fix - Resolves an issue with Braintree Google Pay. ([PFW-330](https://github.com/angelleye/paypal-woocommerce/pull/1256))
* Fix - Resolves a bug with the PayFlow option to display expiration month using name instead of numbers. ([PFW-333](https://github.com/angelleye/paypal-woocommerce/pull/1260))
* Fix - Resolves an issue where a PayFlow display notice was appearing two times. ([PFW-332](https://github.com/angelleye/paypal-woocommerce/pull/1259))
* Fix - Resolves a missing PPREF value in PayFlow when PayPal is used as the processor. ([PFW-310](https://github.com/angelleye/paypal-woocommerce/pull/1265))
* Fix - Resolves an issue in Braintree where the card holder name was not always sent correctly in the request. ([PFW-342](https://github.com/angelleye/paypal-woocommerce/pull/1266))
* Fix - Resolves an issue in validation of credit card types in some gateways. ([PFW-341](https://github.com/angelleye/paypal-woocommerce/pull/1267))

= 1.5.4 - 12.08.2018 =
* Feature - Adds PayPal Fee to WooCommerce order meta data for Express Checkout orders. ([PFW-299](https://github.com/angelleye/paypal-woocommerce/pull/1243))
* Tweak - Adjusts logs with better details for Card Verification and Capture/Sale transactions. ([PFW-317](https://github.com/angelleye/paypal-woocommerce/pull/1245))
* Fix - Resolves an issue where some item attributes were not getting included in Express Checkout line items. ([PFW-215](https://github.com/angelleye/paypal-woocommerce/pull/1244))
* Fix - Resolves a PHP Notice related to data availability. ([PFW-304](https://github.com/angelleye/paypal-woocommerce/pull/1242))
* Fix - Resolves PHP notice related to Express Checkout option for ignoring terms. ([PFW-312](https://github.com/angelleye/paypal-woocommerce/pull/1247))
* Fix - Resolves a problem that sometimes keeps token payments from saving properly. ([PFW-316](https://github.com/angelleye/paypal-woocommerce/pull/1246))
* Fix - Resolves jQuery bug with processing spinner in Braintree. ([PFW-320](https://github.com/angelleye/paypal-woocommerce/pull/1248))
* Fix - Resolves an empty info box popping up sometimes with DoDirectPayment token payments. ([PFW-321](https://github.com/angelleye/paypal-woocommerce/pull/1250))
* Fix - Resolves an issue in PayPal Advanced where redirect would not work when using token payments in some cases. ([PFW-322](https://github.com/angelleye/paypal-woocommerce/pull/1249))
* Fix - Resolves an issue in DoDirectPayment where the "Send Line Item Details to PayPal" option was not being properly followed, and would send itemized details even if it was disabled. ([PFW-322](https://github.com/angelleye/paypal-woocommerce/pull/1251))
* Fix - Resolves an issue with REST DCC token payments with Maestro cards. ([PFW-324](https://github.com/angelleye/paypal-woocommerce/pull/1252))
* Fix - Resolves a problem in Braintree gateway where some error messages were not displayed properly during checkout. ([PFW-325](https://github.com/angelleye/paypal-woocommerce/pull/1253))

= 1.5.3 - 11.07.2018 =
* Fix - Resolves a problem with expiration date validation in credit card gateways. ([PFW-301](https://github.com/angelleye/paypal-woocommerce/pull/1241))

= 1.5.2 - 11.06.2018 =
* Feature - Special Request - Adds `ae_add_custom_order_note` hook to PayPal Pro, Braintree, and REST DCC gateways. ([PFW-300](https://github.com/angelleye/paypal-woocommerce/pull/1240))

= 1.5.1 - 11.05.2018 =
* Fix - PayFlow - Resolves an issue with the way Fraud Filter warnings were being handled. ([PFW-298](https://github.com/angelleye/paypal-woocommerce/pull/1238))

= 1.5.0 - 11.02.2018 =
* Feature - PayFlow - Adds an option to run Card Verification for Authorization instead of a full order authorization. ([PFW-272](https://github.com/angelleye/paypal-woocommerce/pull/1222))([PFW-292](https://github.com/angelleye/paypal-woocommerce/pull/1236))
* Feature - PayFlow - Adds product-level option for Authorization or Sale. ([PFW-273](https://github.com/angelleye/paypal-woocommerce/pull/1223))
* Feature - Braintree - Adds Apple and Google Pay to the Drop In UI experience. ([PFW-106](https://github.com/angelleye/paypal-woocommerce/pull/1233))
* Feature - PayFlow - Adds an option to run Card Verification for Authorization instead of a full order authorization. ([PFW-272](https://github.com/angelleye/paypal-woocommerce/pull/1222))
* Feature - PayFlow - Adds product-level option for Authorization or Sale. ([PFW-273](https://github.com/angelleye/paypal-woocommerce/pull/1223))([PFW-290](https://github.com/angelleye/paypal-woocommerce/pull/1231))
* Feature - PayFlow - Adds additional data for Address Verification to Woo order notes. ([PFW-276](https://github.com/angelleye/paypal-woocommerce/pull/1221))
* Tweak - REST CC - Adjustments to error display on failed payments. ([PFW-284](https://github.com/angelleye/paypal-woocommerce/pull/1225))
* Tweak - PayFlow - Formatting adjustment for auth/capture AVS notes. ([PFW-293](https://github.com/angelleye/paypal-woocommerce/pull/1230))
* Tweak - CSS tweaks to resolve mobile checkout form field issues. ([PWF-268](https://github.com/angelleye/paypal-woocommerce/pull/1227))
* Tweak - Adjusts tool-tip related to Authorization and Capture functionality. ([PFW-291](https://github.com/angelleye/paypal-woocommerce/pull/1232))
* Fix - Express Checkout - Resolves a conflict with some themes where PayPal Smart Buttons would get cut off. ([PFW-266](https://github.com/angelleye/paypal-woocommerce/pull/1228))
* Fix - Advanced - Resolves a failure sometimes happening related to wc_add_notice(). ([PFW-278](https://github.com/angelleye/paypal-woocommerce/pull/1235))
* Fix - Braintree - Resolves a problem where failed data validation would break the Drop In UI in some cases.  ([PFW-280](https://github.com/angelleye/paypal-woocommerce/pull/1219)[PFW-283](https://github.com/angelleye/paypal-woocommerce/pull/1224))
* Fix - PayFlow - Resolves an issue with handling of duplicate order ID errors.  ([PFW-281](https://github.com/angelleye/paypal-woocommerce/pull/1220))
* Fix - DoDirectPayment - Resolves an issue related to token payments. ([PFW-287](https://github.com/angelleye/paypal-woocommerce/pull/1229))

= 1.4.19 - 10.27.2018 =
* Tweak - Adds verification of compatibility with WooCommerce 3.5.0.

= 1.4.18 - 10.08.2018 =
* [PFW-249](https://github.com/angelleye/paypal-woocommerce/pull/1214) - Feature - Adds ability to set values for submit buttons on Checkout and Order Review pages.
* [PFW-262](https://github.com/angelleye/paypal-woocommerce/pull/1215) - Tweak - Adds PayPal Credit option to buyers/sellers in the UK (Previously only available in US).
* [PFW-267](https://github.com/angelleye/paypal-woocommerce/pull/1216) - Tweak - Updates languages files.

= 1.4.17 - 10.04.2018 =
* [PFW-256](https://github.com/angelleye/paypal-woocommerce/pull/1212) - Fix - Resolves a PHP error related to order emails.
* [PFW-264](https://github.com/angelleye/paypal-woocommerce/pull/1211) - Fix - Better error handling for scenarios where Woo Subscriptions is being used with Express Checkout, but the PayPal account does not have Billing Agreements enabled.

= 1.4.16 - 09.26.2018 =
* [PFW-252](https://github.com/angelleye/paypal-woocommerce/pull/1204) - Feature - Adds SOFTDESCRIPTOR to direct credit card processing requests.
* [PFW-31](https://github.com/angelleye/paypal-woocommerce/pull/1199)  - Tweak - Updates credit card icons for direct CC processing gateways to a more modern style.
* [PFW-234](https://github.com/angelleye/paypal-woocommerce/pull/1198) - Tweak - Adds required hooks for our PayPal for WooCommerce Multi-Account extension.
* [PFW-186](https://github.com/angelleye/paypal-woocommerce/pull/1206) - Fix - Resolves a problem where the detailed vs. generic error display option was not functioning as expected.

= 1.4.15 - 09.05.2018 =
* [PFW-104](https://github.com/angelleye/paypal-woocommerce/pull/1182) - Feature - Adds Authorization and Capture functionality to Braintree.
* [PFW-213](https://github.com/angelleye/paypal-woocommerce/pull/1188)[PFW-229](https://github.com/angelleye/paypal-woocommerce/pull/1201) - Feature - Upgrades Braintree Direct Credit Card form to use secure hosted payments fields.
* [PFW-155](https://github.com/angelleye/paypal-woocommerce/pull/1179) - Tweak - Adjustment so the email address used on WC checkout page gets carried through when Express Checkout is used.
* [PFW-170](https://github.com/angelleye/paypal-woocommerce/pull/1186) - Tweak - Adjustment to PayPal Advanced response handling.
* [PFW-191](https://github.com/angelleye/paypal-woocommerce/pull/1187) - Tweak - Adjusts CSS related to admin notice.
* [PFW-197](https://github.com/angelleye/paypal-woocommerce/pull/1178) - Tweak - Adjustment to Braintree token payments experience.
* [PFW-203](https://github.com/angelleye/paypal-woocommerce/pull/1184) - Tweak - Adjustment to refunds so it pulls current open amount instead of original order amount by default.
* [PFW-218](https://github.com/angelleye/paypal-woocommerce/pull/1189) - Tweak - Adjusts Amex logic in PayPal Pro so it will accept CAD currency when used in CA country.
* [PFW-188](https://github.com/angelleye/paypal-woocommerce/pull/1194) - Fix - Resolves a problem with Sale transactions failing when using token payments.
* [PFW-206](https://github.com/angelleye/paypal-woocommerce/pull/1183) - Fix - Resolves a problem with the Proceed to Checkout button localization/translation.
* [PFW-216](https://github.com/angelleye/paypal-woocommerce/pull/1181) - Fix - Adds localization to confirmation message that was missing it.
* [PFW-221](https://github.com/angelleye/paypal-woocommerce/pull/1191) - Fix - Resolves some PHP notices that get displayed when the plugin is activated with debug mode enabled.
* [PFW-222](https://github.com/angelleye/paypal-woocommerce/pull/1185) - Fix - Adds Invoice ID to DoCapture requests per new PayPal requirements.
* [PFW-223](https://github.com/angelleye/paypal-woocommerce/pull/1190)[PFW-231](https://github.com/angelleye/paypal-woocommerce/pull/1192) - Fix - Resolves a duplicate error message sometimes displayed on Braintree payment failures.
* [PFW-232](https://github.com/angelleye/paypal-woocommerce/pull/1193) - Fix - Resolves a problem where Braintree would not always work from the Woo checkout order page.
* [PFW-240](https://github.com/angelleye/paypal-woocommerce/pull/1197) - Fix - Resolves a conflict with our PayPal WP Button Manager plugin.
* [PFW-242](https://github.com/angelleye/paypal-woocommerce/pull/1203) - Fix - Resolves PHP failures when adding payment methods to Braintree token payment experience.

= 1.4.14 - 07.17.2018 =
* [PFW-167](https://github.com/angelleye/paypal-woocommerce/pull/1171) - Tweak - Adjustments to Braintree data validation.

= 1.4.13 - 07.17.2018 =
* [PFW-189](https://github.com/angelleye/paypal-woocommerce/pull/1169) - Feature - WooCommerce One Click Upsell Compatibility.
* [PFW-180](https://github.com/angelleye/paypal-woocommerce/pull/1172) - Tweak - Adjusts optional/required fields on Express Checkout review page.
* [PFW-190](https://github.com/angelleye/paypal-woocommerce/pull/1173) - Tweak - Resolves a CSS conflict in Braintree settings panel.
* [PFW-200](https://github.com/angelleye/paypal-woocommerce/pull/1174) - Tweak - Adjustments to JS related to Braintree data validation.

= 1.4.12 - 07.16.2018 =
* Feature - Adds ability to hide individual credit card types from Express Checkout Smart Payment Buttons. ([PFW-179](https://github.com/angelleye/paypal-woocommerce/pull/1159))
* Feature - Adds option to override the Proceed to Checkout button text on the Woo cart page. ([PFW-183](https://github.com/angelleye/paypal-woocommerce/pull/1168)) ([PFW-193](https://github.com/angelleye/paypal-woocommerce/pull/1167))
* Tweak - Adjustments to JS around Express Checkout Smart Buttons to improve performance. ([PFW-135](https://github.com/angelleye/paypal-woocommerce/pull/1157)) ([PFW-178](https://github.com/angelleye/paypal-woocommerce/pull/1162))
* Tweak - Removes unnecessary admin notices to avoid clutter. ([PFW-164](https://github.com/angelleye/paypal-woocommerce/pull/1156)) ([PFW-174](https://github.com/angelleye/paypal-woocommerce/pull/1160)) ([PFW-175](https://github.com/angelleye/paypal-woocommerce/pull/1161))
* Fix - Resolves some PHP notices. ([PFW-136](https://github.com/angelleye/paypal-woocommerce/pull/1152))
* Fix - Resolves an issue where Smart Buttons would not display on Checkout page when Page Setup options were changed from default. ([PFW-147](https://github.com/angelleye/paypal-woocommerce/pull/1151))
* Fix - Resolves some PHP notices. ([PFW-135](https://github.com/angelleye/paypal-woocommerce/pull/1152))
* Fix - Adjusts the check for SSL to coincide with changes made in recent updates to WooCommerce. ([PFW-168](https://github.com/angelleye/paypal-woocommerce/pull/1155))
* Fix - Resolves an issue with error handling related to Woo Subscription payment failures. ([PFW-171](https://github.com/angelleye/paypal-woocommerce/pull/1158))
* Fix - Resolves a problem with order amount not displaying properly in Express Checkout screens. ([PFW-176](https://github.com/angelleye/paypal-woocommerce/pull/1165))
* Fix - Resolves incorrect handling of "skip final review" when Smart Buttons are used in Express Checkout. ([PFW-178](https://github.com/angelleye/paypal-woocommerce/pull/1162))

= 1.4.11 - 06.21.2018 =
* Tweak - Further data sanitization and validation for privacy and security. ([PFW-156](https://github.com/angelleye/paypal-woocommerce/pull/1149))

= 1.4.10 - 06.20.2018 =
* Feature - Adds PayPal Payment Type and Transaction Fee to order meta data for Express Checkout orders. ([PFW-74](https://github.com/angelleye/paypal-woocommerce/pull/1146))
* Feature - Adds ability to specify one or more email addresses to use for PayPal API error notifications. ([PFW-19](https://github.com/angelleye/paypal-woocommerce/pull/1138))
* Tweak - Hides admin notices from non-admin user roles. ([PFW-7](https://github.com/angelleye/paypal-woocommerce/pull/1136))
* Tweak - Adds billing phone number to PayFlow requests. ([PFW-2](https://github.com/angelleye/paypal-woocommerce/pull/1145/))
* Tweak - Adds an admin notice to inform users when the PHP version on the server does not support plugin functionality. ([PFW-40](https://github.com/angelleye/paypal-woocommerce/pull/1135))
* Tweak - Adds environment label (sandbox or production) to API logs. ([PFW-48](https://github.com/angelleye/paypal-woocommerce/pull/1140))
* Tweak - Adds email address to Express Checkout requests when available. ([PFW-55](https://github.com/angelleye/paypal-woocommerce/pull/1133))
* Tweak - Organizes Express Checkout settings panel. ([PFW-33](https://github.com/angelleye/paypal-woocommerce/pull/1144))
* Tweak - Adds data sanitize functions where necessary. ([PFW-151](https://github.com/angelleye/paypal-woocommerce/pull/1148))
* Tweak - Adjustments to avoid errors when item calculations from Woo are not accurate. ([PFW-46](https://github.com/angelleye/paypal-woocommerce/pull/1147))
* Fix - Resolves issues with some account creation options during checkout with Express Checkout. ([PFW-21](https://github.com/angelleye/paypal-woocommerce/pull/1137))
* Fix - Resolves an issue where the shipping address was sometimes not updated in the WooCommerce order. ([PFW-57](https://github.com/angelleye/paypal-woocommerce/pull/1139))
* Fix - Resolves a problem in some mobile browsers where the last name field was getting hidden during checkout. ([PFW-126](https://github.com/angelleye/paypal-woocommerce/pull/1141))

= 1.4.9 - 05.23.2018 =
* Compatibility - Check for compatibility with WooCommerce 3.4. ([#1126](https://github.com/angelleye/paypal-woocommerce/issues/1126))
* Feature - Upgrades Braintree SDK from v2 to v3. ([#1101](https://github.com/angelleye/paypal-woocommerce/issues/1101)) ([#1122](https://github.com/angelleye/paypal-woocommerce/issues/1122))
* Feature - Adds setting to include a custom message below the page header on the Express Checkout review page. ([#1119](https://github.com/angelleye/paypal-woocommerce/issues/1119))
* Feature - Adds default sandbox credentials for PayFlow so you don't have to setup your own test account for sandbox testing. ([#962](https://github.com/angelleye/paypal-woocommerce/issues/962))
* Tweak - Makes use of the option to send locale code from WordPress to PayPal with Smart Buttons to update button language accordingly. ([#1105](https://github.com/angelleye/paypal-woocommerce/issues/1105))
* Tweak - Adds WooCommerce and PayPal for WooCommerce version tags to PayFlow log files. ([#979](https://github.com/angelleye/paypal-woocommerce/issues/979))
* Tweak - Adds PayPal for WooCommerce version to HTML comments so we can view source to see the current plugin version installed. ([#980](https://github.com/angelleye/paypal-woocommerce/issues/980))
* Tweak - Adjusts REST CC log files. ([#1125](https://github.com/angelleye/paypal-woocommerce/issues/1125))
* Cleanup - Adjusts the formatting of admin error email notification. ([#862](https://github.com/angelleye/paypal-woocommerce/issues/862))
* Cleanup - Adjusts IPN options in Express Checkout settings so they are grouped together. ([#978](https://github.com/angelleye/paypal-woocommerce/issues/978))
* Cleanup - Adjusts incorrect text-domain in some code. ([#1107](https://github.com/angelleye/paypal-woocommerce/issues/1107))
* Cleanup - Adjusts element IDs in some code to ensure they are accurate and unique. ([#1113](https://github.com/angelleye/paypal-woocommerce/issues/1113))
* Cleanup - Adjusts the handling of the state code returned by PayPal within WooCommerce. ([#1066](https://github.com/angelleye/paypal-woocommerce/pull/1066))

= 1.4.8.9 - 04.26.2018 =
* Fix - Resolves an issue with Smart Button jQuery conflict. ([#1106](https://github.com/angelleye/paypal-woocommerce/issues/1106)) ([#1110](https://github.com/angelleye/paypal-woocommerce/issues/1110)) ([#1112](https://github.com/angelleye/paypal-woocommerce/issues/1112))

= 1.4.8.8 - 04.23.2018 =
* Feature - Ensures WooCommerce 3.4 compatibility. ([#1098](https://github.com/angelleye/paypal-woocommerce/issues/1098))
* Tweak - Adds priority to Express Checkout hooks to ensure it always redirects as expected. ([#1086](https://github.com/angelleye/paypal-woocommerce/issues/1086))
* Tweak - Disables autocomplete on API credential fields to keep browser auto-fillers from populating fields with incorrect data. ([#1088](https://github.com/angelleye/paypal-woocommerce/issues/1088))
* Tweak - Adds validation to ensure the AMT is always a numeric value. ([#1090](https://github.com/angelleye/paypal-woocommerce/issues/1090))
* Tweak - Adjustments to CSS for PayPal buttons on the cart page to avoid conflicts with some themes. ([#1096](https://github.com/angelleye/paypal-woocommerce/issues/1096))
* Tweak - Sets PayPal Credit for US only. ([#1099](https://github.com/angelleye/paypal-woocommerce/issues/1099))
* Fix - Resolves jQuery conflict in admin panel. [#1092](https://github.com/angelleye/paypal-woocommerce/issues/1092))
* Fix - Resolves a bug in the Braintree Kount Custom fraud tools. [(#1020](https://github.com/angelleye/paypal-woocommerce/issues/1020))
* Fix - Resolves a bug in Express Checkout when specific countries are set in WooCommerce. [(#1100](https://github.com/angelleye/paypal-woocommerce/issues/1100))

= 1.4.8.7 - 04.03.2018 =
* Tweak - Performance adjustments for PayPal Smart Buttons. ([#1080](https://github.com/angelleye/paypal-woocommerce/issues/1080))
* Tweak - Adjusts the CSS for PayPal Smart Buttons in the WooCommerce mini-cart. ([#1072](https://github.com/angelleye/paypal-woocommerce/issues/1072))
* Fix - Resolves a PHP error happening when some types of variable products are in the cart. ([#1069](https://github.com/angelleye/paypal-woocommerce/issues/1069))([#1071](https://github.com/angelleye/paypal-woocommerce/issues/1071))([#1078](https://github.com/angelleye/paypal-woocommerce/issues/1078))
* Fix - Resolves a conflict with UPS and USPS plugins on the Express Checkout review page. ([#1079](https://github.com/angelleye/paypal-woocommerce/issues/1079))

= 1.4.8.6 - 03.29.2018 =
* Tweak - Adjustments to Smart Buttons in mini-cart. ([#1042](https://github.com/angelleye/paypal-woocommerce/issues/1042))
* Fix - Resolves a PHP syntax error on old versions of PHP. ([#1064](https://github.com/angelleye/paypal-woocommerce/issues/1064))

= 1.4.8.5 - 03.28.2018 =
* Feature - Adds PayPal Seller Protection Status to WooCommerce order notes. ([#1053](https://github.com/angelleye/paypal-woocommerce/issues/1053))
* Feature - Adds -OR- between the Proceed to Checkout button and PayPal buttons on cart page, with filter to adjust. ([#1061](https://github.com/angelleye/paypal-woocommerce/issues/1061))
* Tweak - Adjusts error handling with Express Checkout token is not available. ([#1047](https://github.com/angelleye/paypal-woocommerce/issues/1047))
* Tweak - Hides PayPal Smart Payment Buttons on external products. ([#1054](https://github.com/angelleye/paypal-woocommerce/issues/1054))
* Tweak - Update PayPal Smart Payment Button JS to use minified version. ([#1056](https://github.com/angelleye/paypal-woocommerce/issues/1056))
* Tweak - Adjusts PayPal Smart Payment Button preview in the settings panel. ([#1063](https://github.com/angelleye/paypal-woocommerce/issues/1063))
* Fix - Resolves a duplicate note added to WooCommerce order when an order is refunded. ([#1057](https://github.com/angelleye/paypal-woocommerce/issues/1057))
* Fix - Resolves an issue where PayPal buttons fail from the product page if the item is already in the cart. ([#1036](https://github.com/angelleye/paypal-woocommerce/issues/1036))
* Fix - Resolves an issue where Marketing Solutions was automatically becoming enabled. ([#1041](https://github.com/angelleye/paypal-woocommerce/issues/1041))
* Fix - Resolves duplicate form IDs. ([#1037](https://github.com/angelleye/paypal-woocommerce/issues/1037))

= 1.4.8.4 - 03.27.2018 =
* Tweak - Adjusts some Smart Button options under settings to avoid confusion. ([#1032](https://github.com/angelleye/paypal-woocommerce/issues/1032))
* Tweak - Adjusts progress spinner provided by WooCommerce when used with Smart Buttons / In Context checkout flow. ([#1048](https://github.com/angelleye/paypal-woocommerce/issues/1048))
* Tweak - Version tracking on CSS / jQuery to help avoid caching conflicts. ([#1051](https://github.com/angelleye/paypal-woocommerce/issues/1051))
* Fix - More adjustments to jQuery with Smart Buttons. ([#1044](https://github.com/angelleye/paypal-woocommerce/issues/1044)) ([#1049](https://github.com/angelleye/paypal-woocommerce/issues/1049))
* Fix - Resolves an issue with Smart Buttons on the Woo mini-cart. ([#1042](https://github.com/angelleye/paypal-woocommerce/issues/1042))

= 1.4.8.3 - 03.25.2018 =
* Fix - Resolves a jQuery conflict with Smart Buttons when shipping methods are switched on the cart page. ([#1040](https://github.com/angelleye/paypal-woocommerce/issues/1040))

= 1.4.8.2 - 03.24.2018 =
* Fix - Resolves a redirect loop on the cart page caused by a jQuery conflict with Smart Buttons and some 3rd party plugins. ([#1038](https://github.com/angelleye/paypal-woocommerce/issues/1038))

= 1.4.8.1 - 03.23.2018 =
* Feature - Adds Google Analytics click tracking option and performance adjustments to PayPal Smart Payment Buttons. ([#1033](https://github.com/angelleye/paypal-woocommerce/issues/1033))
* Tweak - Updates paypal_transaction post type arguments for better performance. ([#1031](https://github.com/angelleye/paypal-woocommerce/pull/1031))
* Tweak - Adjustments to Woo Subscriptions token payments with Express Checkout to avoid sign-ups when reference transactions are not enabled. ([#1034](https://github.com/angelleye/paypal-woocommerce/issues/1034))

= 1.4.8 - 03.22.2018 =
* Feature - Adds the new Smart Payment Buttons to Express Checkout. ([#997](https://github.com/angelleye/paypal-woocommerce/issues/997)) ([#1026](https://github.com/angelleye/paypal-woocommerce/issues/1026)) ([#1010](https://github.com/angelleye/paypal-woocommerce/issues/1010))
* Tweak - Adjusts CSS on checkout page to avoid conflicts. ([#1013](https://github.com/angelleye/paypal-woocommerce/issues/1013))
* Tweak - Adjusts the way the addresses are sent to PayPal when the WooCommerce checkout page is used. ([#1014](https://github.com/angelleye/paypal-woocommerce/issues/1014))
* Tweak - Performance adjustments in Express Checkout settings panel.  ([#1027](https://github.com/angelleye/paypal-woocommerce/issues/1027))
* Fix - Resolves an issue with token payments in Paypal REST DCC. ([#1011](https://github.com/angelleye/paypal-woocommerce/issues/1011))
* Fix - Resolves an issue with order notes being saved when API calls fails. ([#1022](https://github.com/angelleye/paypal-woocommerce/pull/1022))

= 1.4.7.4 - 02.10.2018 =
* Fix - Resolves a problem with PayFlow credit card button not displaying based on checkout settings. ([#996](https://github.com/angelleye/paypal-woocommerce/issues/996))

= 1.4.7.3 - 02.09.2018 =
* Tweak - Adjustments to Braintree Kount Custom functionality. ([#989](https://github.com/angelleye/paypal-woocommerce/issues/989)) ([#990](https://github.com/angelleye/paypal-woocommerce/issues/990))
* Tweak - Adjustments to API calls with PayPal and WooCommerce to improve overall performance and load times. ([#991](https://github.com/angelleye/paypal-woocommerce/issues/991))
* Tweak - Adjusts order notes for PayFlow transactions to specify "PayFlow" instead of just "PayPal Pro". ([#994](https://github.com/angelleye/paypal-woocommerce/issues/994))
* Fix - Resolves a problem with commas being used as decimal in some payment requests. ([#985](https://github.com/angelleye/paypal-woocommerce/issues/985))
* Fix - Resolves rounding issues that can occur in PayFlow gateway. ([#987](https://github.com/angelleye/paypal-woocommerce/issues/987))
* Fix - Resolves an issue with "missing token" in some PayPal Pro requests. ([#993](https://github.com/angelleye/paypal-woocommerce/issues/993))

= 1.4.7.2 - 01.16.2018 =
* Tweak - Removes unused / commented code that was causing a false flag with the Sucuri service. ([#981](https://github.com/angelleye/paypal-woocommerce/issues/981))

= 1.4.7.1 - 01.02.2018 =
* Tweak - Adjusts hook name. ([#975](https://github.com/angelleye/paypal-woocommerce/issues/975))
* Fix - Resolves an issue where WP user accounts were not created properly in some scenarios. ([#974](https://github.com/angelleye/paypal-woocommerce/issues/974))
* Fix - Resolves an issue with PayPal Advanced where timeouts could occur with greater than 10 items in the shopping cart. ([#976](https://github.com/angelleye/paypal-woocommerce/issues/976))

= 1.4.7 - 12.21.2017 =
* Feature - WooCommerce 3.3 compatibility based on beta release. ([#961](https://github.com/angelleye/paypal-woocommerce/issues/961))
* Feature - Adds an option for what order status should be set when an order is Authorized but has not yet been captured. ([#883](https://github.com/angelleye/paypal-woocommerce/issues/883))
* Feature - Adds Authorization functionality to PayPal REST credit cards. ([#813](https://github.com/angelleye/paypal-woocommerce/issues/813))
* Feature - Adds an option for PayPal Pro 2.0 (PayFlow) to set the default WooCommerce order status for orders where payment is completed. ([#965](https://github.com/angelleye/paypal-woocommerce/issues/965))
* Feature - Adds filter hooks for credit card field labels. ([#898](https://github.com/angelleye/paypal-woocommerce/issues/898))
* Tweak - Adds a video about Marketing Solutions under the More Info button in that section of Express Checkout settings. ([#964](https://github.com/angelleye/paypal-woocommerce/issues/964))
* Tweak - Ensures that Express Checkout orders with no shipping required include the billing name/email in order details. ([#831](https://github.com/angelleye/paypal-woocommerce/issues/831))
* Tweak - Passes the shipping address to PayPal when u sing REST direct credit cards. ([#775](https://github.com/angelleye/paypal-woocommerce/issues/775))
* Tweak - Adjusts PayPal Credit button alignment. ([#766](https://github.com/angelleye/paypal-woocommerce/issues/766))
* Tweak - Adjustments to allow / disallow gateways based on the PHP version used on the site. ([#640](https://github.com/angelleye/paypal-woocommerce/issues/640))
* Tweak - Adjustments to the way reference transaction options are displayed on the WC order page based on screen options that are enabled. ([#867](https://github.com/angelleye/paypal-woocommerce/issues/867))
* Tweak - Adjustments to default .pot language file. ([#877](https://github.com/angelleye/paypal-woocommerce/issues/877))
* Tweak - Improvements for Google Analytics / Facebook Pixel tracking with Express Checkout. ([#929](https://github.com/angelleye/paypal-woocommerce/issues/929))
* Tweak - Rearranges PayFlow credentials fields in settings to match the order displayed at manager.paypal.com. ([#940](https://github.com/angelleye/paypal-woocommerce/issues/940))
* Tweak - Adjustments for PHP 7.2 compatibility. ([#942](https://github.com/angelleye/paypal-woocommerce/issues/942))
* Tweak - Adds a notice in PayFlow about enabling reference transaction if you are using Woo token payments and/or Woo Subscriptions. ([#950](https://github.com/angelleye/paypal-woocommerce/issues/950))
* Tweak - Adjusts alignment of the option to save payment method to account (token payment). ([#969](https://github.com/angelleye/paypal-woocommerce/issues/969))
* Fix - Resolves an issue with PayPal Advanced where orders could fail when additional fees are added via other plugins. ([#767](https://github.com/angelleye/paypal-woocommerce/issues/767))
* Fix - Resolves an issue with the Terms and Conditions acceptance from the Express Checkout order review page. ([#916](https://github.com/angelleye/paypal-woocommerce/issues/916))
* Fix - Resolves an issue where the Express Checkout button would sometimes get hidden if a coupon code was entered which makes the order free. ([#924](https://github.com/angelleye/paypal-woocommerce/issues/924))
* Fix - Resolves a layout conflict with Express Checkout Marketing Solutions and Woo Pay for Payments. ([#935](https://github.com/angelleye/paypal-woocommerce/issues/935))
* Fix - Resolves an issue with Express Checkout In context based on button type and custom text settings. ([#938](https://github.com/angelleye/paypal-woocommerce/issues/938))
* Fix - Resolves PHP errors that sometimes occur with PayPal REST credit card settings. ([#943](https://github.com/angelleye/paypal-woocommerce/issues/943))
* Fix - Resolves PHP errors that occur if the order does not contain WC product data (ie. custom data store). ([#945](https://github.com/angelleye/paypal-woocommerce/issues/945))
* Fix - Better error handling if PayPal Marketing Solutions API call results in an empty response. ([#946](https://github.com/angelleye/paypal-woocommerce/issues/946))
* Fix - Resolves incorrect labels on AVS/CVV2 details provided in email notifications. ([#952](https://github.com/angelleye/paypal-woocommerce/issues/952))
* Fix - Resolves an issue where sometimes the Express Checkout In Context functionality was not working from the WC mini cart. ([#953](https://github.com/angelleye/paypal-woocommerce/issues/953))
* Fix - Resolves an issue where a duplicate refund call would be triggered if an order page that was already refunded was refreshed. ([#955](https://github.com/angelleye/paypal-woocommerce/issues/955))
* Fix - Resolves an issue with refunds related to our Multi-Account premium extension plugin. ([#956](https://github.com/angelleye/paypal-woocommerce/issues/956))
* Fix - Adjustments to ensure IPv4 is always used instead of IPv6 in API requests. ([#957](https://github.com/angelleye/paypal-woocommerce/issues/957))
* Fix - Resolves compatibility issue with WPML translation. ([#959](https://github.com/angelleye/paypal-woocommerce/issues/959))
* Fix - Resolves an issue where the PayPal Credit button was getting displayed on product pages even if no price was set for the product. ([#966](https://github.com/angelleye/paypal-woocommerce/issues/966))
* Fix - Resolves design compatibility issue with AccessPress theme. ([#900](https://github.com/angelleye/paypal-woocommerce/issues/900))

= 1.4.6.8 - 11.29.2017 =
* Tweak - Adjustments to PayPal Marketing Solutions activation request. ([#948](https://github.com/angelleye/paypal-woocommerce/issues/948))

= 1.4.6.7 - 11.15.2017 =
* Fix - Resolves PHP warnings (only displayed when error reporting is enabled).  ([#933](https://github.com/angelleye/paypal-woocommerce/issues/933))

= 1.4.6.6 - 11.15.2017 =
* Feature - Adds PayPal Marketing Solutions (Insights & Promotions) to Express Checkout.  Activate to increase avg. order amount and conversion rates! ([#904](https://github.com/angelleye/paypal-woocommerce/issues/904))
* Feature - Adds an option for whether or not to display the Express Checkout button in the Woo Minicart. ([#920](https://github.com/angelleye/paypal-woocommerce/issues/920))
* Tweak - Adjustments to PayPal Pro / PayFlow checkout styles for better display on mobile devices. ([#912](https://github.com/angelleye/paypal-woocommerce/issues/912))
* Tweak - Adjustments to cart total calculations class. ([#908](https://github.com/angelleye/paypal-woocommerce/issues/908))
* Tweak - WooCommerce 3.2.2 compatibility check. ([#919](https://github.com/angelleye/paypal-woocommerce/issues/919))
* Tweak - Adjustments to the way WC orders are created when Express Checkout is used from the WC checkout page. ([#903](https://github.com/angelleye/paypal-woocommerce/issues/903))
* Tweak - Adjustments to Settings -> PayPal for WooCommerce screen. ([#901](https://github.com/angelleye/paypal-woocommerce/issues/901))
* Fix - Resolves browser console errors displayed when Express Checkout is disabled on product pages. ([#905](https://github.com/angelleye/paypal-woocommerce/issues/905))
* Fix - Resolves an issue causing Express Checkout to fail from saved/pending orders that are sent directly to the buyer for payment. ([#914](https://github.com/angelleye/paypal-woocommerce/issues/914))
* Fix - Resolves an issue where IPv6 addresses are sometimes used in the PayPal request, which PayPal does not support.  Now we make sure IPv4 is used. ([#909](https://github.com/angelleye/paypal-woocommerce/issues/909))
* Fix - Resolves an issue where orders with both items that need shipped and items with "no shipping required" are being treated as no shipping required. ([#928](https://github.com/angelleye/paypal-woocommerce/issues/928))
* Fix - Resolves a broken admin notice link. ([#930](https://github.com/angelleye/paypal-woocommerce/issues/930))

= 1.4.6.5 - 10.12.2017 =
* Tweak - Clean up settings panel. ([#884](https://github.com/angelleye/paypal-woocommerce/issues/884))
* Tweak - Adjustments related to JavaScript errors/logs. ([#886](https://github.com/angelleye/paypal-woocommerce/issues/886))
* Fix - Resolves an issue related to discounts with Woo Subscription products. ([#888](https://github.com/angelleye/paypal-woocommerce/issues/888))
* Fix - Resolves a conflict with WooCommerce 3.2 release. ([#899](https://github.com/angelleye/paypal-woocommerce/issues/899))

= 1.4.6.4 - 09.27.2017 =
* Feature - Adds hooks necessary for multi-account setup extension plugin we are building. ([#876](https://github.com/angelleye/paypal-woocommerce/issues/876))
* Tweak - Adjustments to ensure PayPal Express Checkout image on WC checkout page uses https:// when site is running on SSL. ([#878](https://github.com/angelleye/paypal-woocommerce/issues/878))
* Tweak - Resolves conflicts with some themes using Express Checkout In Context. ([#882](https://github.com/angelleye/paypal-woocommerce/issues/882))
* Fix - Resolves a PHP failure when loading a failed Braintree order in WooCommerce. ([#879](https://github.com/angelleye/paypal-woocommerce/issues/879))
* Fix - Resolves a conflict with WPML compatibility in the WC thank you / order complete page. ([#875](https://github.com/angelleye/paypal-woocommerce/issues/875))
* Fix - Resolves an issue where the WC auto-generated password for new accounts was not being sent in the email notification. ([#881](https://github.com/angelleye/paypal-woocommerce/issues/881))

= 1.4.6.3 - 09.15.2017 =
* Feature - Adds WooCommerce Pay for Payment plugin compatibility. ([#849](https://github.com/angelleye/paypal-woocommerce/issues/849))
* Feature - Adds Kount Custom functionality to Braintree payments. ([#844](https://github.com/angelleye/paypal-woocommerce/issues/844))
* Feature - WooCommerce 3.2 compatibility. ([#853](https://github.com/angelleye/paypal-woocommerce/issues/853))
* Feature - Woo Smart Coupons Compatibility. ([#863](https://github.com/angelleye/paypal-woocommerce/issues/863))
* Tweak - Adjusts the way variation data is passed in the PayPal request. ([#734](https://github.com/angelleye/paypal-woocommerce/issues/734))
* Tweak - Adjustments to PayPal Credit button output. ([#846](https://github.com/angelleye/paypal-woocommerce/issues/846))
* Tweak - Adds INR currency code to compatible currencies in Express Checkout. ([#847](https://github.com/angelleye/paypal-woocommerce/issues/847))
* Tweak - Referrer adjustment so Google Analytics will not show PayPal as the referrer on sales. ([#605](https://github.com/angelleye/paypal-woocommerce/issues/605))
* Tweak - Adds local images for PayPal Express buttons instead of using PayPal hosted buttons because they often load slowly. ([#818](https://github.com/angelleye/paypal-woocommerce/issues/818))
* Tweak - Adds product level sandbox/testing option to the bulk updater tool. ([#845](https://github.com/angelleye/paypal-woocommerce/issues/845))
* Tweak - Adjusts Express Checkout review page based on WooCommerce settings for automatically generating user account and password. ([#848](https://github.com/angelleye/paypal-woocommerce/issues/848))
* Tweak - Adds ability to enter multiple merchant IDs for Braintree based on currency codes. ([#803](https://github.com/angelleye/paypal-woocommerce/issues/803))
* Tweak - Improvements to shipping method handling in Express Checkout. ([#677](https://github.com/angelleye/paypal-woocommerce/issues/677))
* Tweak - Adjusts reference transaction meta box to avoid potential conflicts with other meta boxes. ([#870](https://github.com/angelleye/paypal-woocommerce/issues/870))
* Tweak - Adds refund transaction ID as a custom field in the WooCommerce order when refunds are processed. ([#405](https://github.com/angelleye/paypal-woocommerce/issues/405))
* Tweak - Regenerate default language files for translation. ([#873](https://github.com/angelleye/paypal-woocommerce/issues/873))
* Tweak - Tighter integration between Express Checkout and WooCommerce review page. ([#793](https://github.com/angelleye/paypal-woocommerce/issues/793)) ([#763](https://github.com/angelleye/paypal-woocommerce/issues/763)) ([#871](https://github.com/angelleye/paypal-woocommerce/issues/871))
* Fix - Resolves a payment status problem with Braintree drop-in UI payments. ([#804](https://github.com/angelleye/paypal-woocommerce/issues/804))
* Fix - Resolves an issue with tax calculations pertaining to orders that include gift cards. ([#811](https://github.com/angelleye/paypal-woocommerce/issues/811))
* Fix - Resolves an issue where Braintree refunds were not updating the WooCommerce order status properly.  ([#780](https://github.com/angelleye/paypal-woocommerce/issues/780))
* Fix - Resolves an issue with Express Checkout In Context where PayPal buttons would sometimes disappear if the IC window was closed. ([#850](https://github.com/angelleye/paypal-woocommerce/issues/850))
* Fix - Resolves typos in WC order notes. ([#866](https://github.com/angelleye/paypal-woocommerce/issues/866))
* Fix - Resolves an issue in PayFlow where Fraud Filter flags sometimes cause duplicate order failures on re-attempts. ([#861](https://github.com/angelleye/paypal-woocommerce/issues/861))
* Fix - Resolves an issue with PayFlow where "shipping only" orders caused a failure. ([#872](https://github.com/angelleye/paypal-woocommerce/issues/872))

= 1.4.6.2 - 08.21.2017 =
* Feature - Adds filter hook to Payments Pro PayFlow which allows you to override the API endpoint when using services like NoFraud. ([#843](https://github.com/angelleye/paypal-woocommerce/issues/843))
* Tweak - More adjustments to shipping validation errors in Express Checkout review. ([#816](https://github.com/angelleye/paypal-woocommerce/issues/816))
* Fix - Resolves an issue with the order edit screen appearing blank in older versions of WooCommerce. ([#833](https://github.com/angelleye/paypal-woocommerce/issues/833))
* Fix - Resolves a problem with inventory updates when working with Authorization/Capture orders. ([#834](https://github.com/angelleye/paypal-woocommerce/issues/834))
* Fix - Resolves compatibility issue with various versions of Woo Subscriptions. ([#823](https://github.com/angelleye/paypal-woocommerce/issues/823))
* Fix - Resolves some issues with Woo Germanized compatibility. ([#757](https://github.com/angelleye/paypal-woocommerce/issues/757))

= 1.4.6.1 - 08.11.2017 =
* Fix - Further adjustments to Skip Final Review bug. ([#830](https://github.com/angelleye/paypal-woocommerce/issues/830))

= 1.4.6 - 08.11.2017 =
* Feature - Adds Kount Fraud Management to Braintree integration. ([#751](https://github.com/angelleye/paypal-woocommerce/issues/751))
* Feature - Adds option to enable the In-Context experience for Express Checkout Shortcut. ([#199](https://github.com/angelleye/paypal-woocommerce/issues/199))
* Feature - Adds ability to create reference transaction orders from the WooCommerce order edit screen. ([#761](https://github.com/angelleye/paypal-woocommerce/issues/761))
* Feature - Improves the way order authorizations and captures are handled within WooCommerce. ([#761](https://github.com/angelleye/paypal-woocommerce/issues/761)) ([#820](https://github.com/angelleye/paypal-woocommerce/issues/820)) ([#824](https://github.com/angelleye/paypal-woocommerce/issues/824))
* Tweak - Order status update adjustment. ([#805](https://github.com/angelleye/paypal-woocommerce/issues/805))
* Fix - Resolves a bug in the "Skip Final Review" option within Express Checkout when payment takes place through WooCommerce checkout page. ([#822](https://github.com/angelleye/paypal-woocommerce/issues/822))

= 1.4.5.1 - 07.07.2017 =
* Tweak - Adds shipping company name from WooCommerce checkout page to PayPal shipping address (name). ([#792](https://github.com/angelleye/paypal-woocommerce/issues/792))
* Tweak - Adds custom class for calculating totals in all gateways to avoid conflicts with WC and PayPal calculations. ([#767](https://github.com/angelleye/paypal-woocommerce/issues/767))
* Tweak - Ensures a Billing Agreement is always included with Express Checkout for Woo Subscription products. ([#789](https://github.com/angelleye/paypal-woocommerce/issues/789))
* Tweak - Adds an admin notice any time your settings would require a PayPal Express Checkout Billing agreement. ([#788](https://github.com/angelleye/paypal-woocommerce/issues/788))
* Tweak - Ignores option to "Set billing to the same as shipping" when the WooCommerce checkout page is used with Express Checkout. ([#796](https://github.com/angelleye/paypal-woocommerce/issues/796))
* Fix - Resolves a PHP fatal error. ([#762](https://github.com/angelleye/paypal-woocommerce/issues/762))
* Fix - More adjustments to Express Checkout shipping address. ([#765](https://github.com/angelleye/paypal-woocommerce/issues/765))
* Fix - Resolves some PHP warnings / failures. ([#781](https://github.com/angelleye/paypal-woocommerce/issues/781))
* Fix - Resolves a conflict between our "PayPal for WooCommerce" and "PayPal Plus for WooCommerce" review screens. ([#779](https://github.com/angelleye/paypal-woocommerce/issues/779))
* Fix - Resolves conflict with Woo Germanized plugin. ([#764](https://github.com/angelleye/paypal-woocommerce/issues/764))

= 1.4.5 - 06.06.2017 =
* Tweak - Adds a note to the settings panel about the new product-level option for enabling Express Checkout. ([#729](https://github.com/angelleye/paypal-woocommerce/issues/729))
* Tweak - Adds PayPal Credit button to product details pages when Express Checkout and Credit are enabled (previously only showed up on cart and checkout pages.) ([#741](https://github.com/angelleye/paypal-woocommerce/issues/741))
* Tweak - Adjusts CSS for Cancel Order button on Express Checkout review page. ([#748](https://github.com/angelleye/paypal-woocommerce/issues/748))
* Tweak - Removes our button to delete log files because WooCommerce now has its own button for that. ([#750](https://github.com/angelleye/paypal-woocommerce/issues/750))
* Tweak - Adjusts Authorization / Capture in Express Checkout. ([#730](https://github.com/angelleye/paypal-woocommerce/issues/730))
* Tweak - Cleans some dirty data values in some PayPal responses. ([#756](https://github.com/angelleye/paypal-woocommerce/issues/756))
* Tweak - Adjusts the Express Checkout review page to avoid confusion with addresses. ([#742](https://github.com/angelleye/paypal-woocommerce/issues/742))
* Tweak - WC 3.0 compatibility adjustments. ([#760](https://github.com/angelleye/paypal-woocommerce/issues/760))
* Fix - Resolves an issue where the shipping address from PayPal would sometimes not get saved in the WC order depending on specific settings. ([#https://github.com/angelleye/paypal-woocommerce/issues/722))
* Fix - Resolves an issue caused by an extra / in a stylesheet. ([#717](https://github.com/angelleye/paypal-woocommerce/issues/717))
* Fix - Resolves an issue with Braintree Credit Card Statement Name option. ([#724](https://github.com/angelleye/paypal-woocommerce/issues/724))
* Fix - Resolves an issue that was causing Express Checkout to fail when used through a pending / saved order in WooCommerce. ([#728](https://github.com/angelleye/paypal-woocommerce/issues/728))
* Fix - Resolves an issue keeping form validation on the WC checkout page from triggering when Express Checkout is used. ([#735](https://github.com/angelleye/paypal-woocommerce/issues/735))
* Fix - Resolves an issue where the login option for the site was not available when paying with Express Checkout. ([#737](https://github.com/angelleye/paypal-woocommerce/issues/737))
* Fix - Resolves an issue with shipping address validation from the cart page when using Express Checkout. ([#739](https://github.com/angelleye/paypal-woocommerce/issues/739))
* Fix - Resolves an issue with addresses being passed around incorrectly when using Express Checkout . ([#742](https://github.com/angelleye/paypal-woocommerce/issues/742))
* Fix - Resolves an issue where the mini-cart was still displaying a Proceed to Checkout button even with Express Checkout is the only gateway enabled. ([#747](https://github.com/angelleye/paypal-woocommerce/issues/747))
* Fix - Resolves an issue where custom fields were not populating like before. ([#733](https://github.com/angelleye/paypal-woocommerce/issues/733))
* Fix - Resolves an issue with get_cart(). ([#736](https://github.com/angelleye/paypal-woocommerce/issues/736))
* Fix - Resolves PHP notices shown in logs depending on how error reporting settings are configured. ([#738](https://github.com/angelleye/paypal-woocommerce/issues/738))
* Fix - Resolves issues with Woo Subscriptions compatibility on some versions. ([#740](https://github.com/angelleye/paypal-woocommerce/issues/740))
* Fix - Resolves an issue with Autoship compatibility. ([#749](https://github.com/angelleye/paypal-woocommerce/issues/749)) ([#752](https://github.com/angelleye/paypal-woocommerce/issues/752))
* Fix - Resolves issue with sales tax calculations in Express Checkout. ([#753](https://github.com/angelleye/paypal-woocommerce/issues/753))
* Fix - Resolves PHP notices showing up in error logs. ([#754](https://github.com/angelleye/paypal-woocommerce/issues/754)) ([#723](https://github.com/angelleye/paypal-woocommerce/issues/723))
* Fix - Resolves a problem with PayFlow when the subtotal is zero and all you are paying for is shipping. ([#758](https://github.com/angelleye/paypal-woocommerce/issues/758))

= 1.4.4 - 05.12.2017 =
* Tweak - Braintree MID functionality improvements. ([#565](https://github.com/angelleye/paypal-woocommerce/issues/565))
* Tweak - Removes default value for invoice prefix in Express Checkout. ([#708](https://github.com/angelleye/paypal-woocommerce/issues/708))
* Tweak - Adjustments to cancel button on Express Checkout review page. ([#714](https://github.com/angelleye/paypal-woocommerce/issues/714))
* Fix - Resolves an issue where "Invalid Payment Method" was coming up for some Express Checkout orders. ([#710](https://github.com/angelleye/paypal-woocommerce/issues/710))
* Fix - Resolves issue where PayPal Credit was still not available for UK merchants. ([#709](https://github.com/angelleye/paypal-woocommerce/issues/709))
* Fix - Resolves a compatibility issue with Autoship and WooCommerce 3.0+.  ([#718](https://github.com/angelleye/paypal-woocommerce/issues/718))
* Fix - Resolves a CSS conflict with Flatsome theme. ([#716](https://github.com/angelleye/paypal-woocommerce/issues/716))

= 1.4.3 - 05.09.2017 =
* Tweak - Adjusts placement of "save payment method" option in Express Checkout. ([#704](https://github.com/angelleye/paypal-woocommerce/issues/704))
* Tweak - Adds Cancel button to Express Checkout review page. ([#705](https://github.com/angelleye/paypal-woocommerce/issues/705))
* Fix - Various adjustments to the new Express Checkout integration. ([#686](https://github.com/angelleye/paypal-woocommerce/issues/686))
* Fix - Resolves an issue with Express Checkout showing up in the mini-cart. ([#687](https://github.com/angelleye/paypal-woocommerce/issues/687))
* Fix - Resolves a problem where Express Checkout shows up on the checkout page even when disabled there. ([#688](https://github.com/angelleye/paypal-woocommerce/issues/688))
* Fix - Resolves some CSS styling issues with Express Checkout buttons. ([#689](https://github.com/angelleye/paypal-woocommerce/issues/689)) ([#692](https://github.com/angelleye/paypal-woocommerce/issues/692))
* Fix - Resolves a problem with PayPal Credit showing up for UK merchants. ([#690](https://github.com/angelleye/paypal-woocommerce/issues/690))
* Fix - Resolves an issue in Express Checkout where tokens would come up invalid. ([#691](https://github.com/angelleye/paypal-woocommerce/issues/691))
* Fix - Resolves an issue where error details were not getting included in admin error email notifications as expected. ([#695](https://github.com/angelleye/paypal-woocommerce/issues/695))
* Fix - Resolves a PHP error, call to a member function get(). ([#697](https://github.com/angelleye/paypal-woocommerce/issues/697))
* Fix - Resolves issue where QTY is not always passing correctly. ([#698](https://github.com/angelleye/paypal-woocommerce/issues/698))
* Fix - Resolves a tax calculation issue in Express Checkout. ([#699](https://github.com/angelleye/paypal-woocommerce/issues/699))
* Fix - Resolves an issue where the product-level Express Checkout option was overriding the global settings. ([#702](https://github.com/angelleye/paypal-woocommerce/issues/702))

= 1.4.2 - 05.05.2017 =
* Tweak - Adjustments for backwards compatibility with WooCommerce 2.6. ([#680](https://github.com/angelleye/paypal-woocommerce/issues/680)) ([#681](https://github.com/angelleye/paypal-woocommerce/issues/681))
* Tweak - Sets product level Express Checkout option to disabled by default. ([#670](https://github.com/angelleye/paypal-woocommerce/issues/670))
* Fix - Resolves an issue where Express Checkout buttons were not displaying where they should be. ([#662](https://github.com/angelleye/paypal-woocommerce/issues/662))
* Fix - Further adjustments to resolve API credential issues. ([#668](https://github.com/angelleye/paypal-woocommerce/issues/668))
* Fix - Removes duplicate cardholder name fields on checkout form. ([#669](https://github.com/angelleye/paypal-woocommerce/issues/669))
* Fix - Resolves an issue where the Express Checkout buttons were not always displaying when they should. ([#672](https://github.com/angelleye/paypal-woocommerce/issues/672))
* Fix - Resolves issue with billing/shipping addresses in Express Checkout. ([#667](https://github.com/angelleye/paypal-woocommerce/issues/667)) ([#671](https://github.com/angelleye/paypal-woocommerce/issues/671))
* Fix - Resolves a PHP parsing error in Express Checkout with some orders. ([#674](https://github.com/angelleye/paypal-woocommerce/issues/674))
* Fix - Resolves an issue with line items being passed in Express Checkout. ([#676](https://github.com/angelleye/paypal-woocommerce/issues/676))
* Fix - Resolves issue with checkout button styling on some themes. ([#665](https://github.com/angelleye/paypal-woocommerce/issues/665))
* Fix - Resolves PHP error on call_user_func_array(). ([#679](https://github.com/angelleye/paypal-woocommerce/issues/679))

= 1.4.1 - 05.02.2017 =
* Fix - Resolves a problem with voiding authorizations. ([#660](https://github.com/angelleye/paypal-woocommerce/issues/660))
* Fix - Resolves a problem with credentials getting saved incorrectly. ([#661](https://github.com/angelleye/paypal-woocommerce/issues/661)) ([#663](https://github.com/angelleye/paypal-woocommerce/issues/663))
* Fix - Resolves a problem processing refunds through WooCommerce with some gateways. ([#664](https://github.com/angelleye/paypal-woocommerce/issues/664))

= 1.4.0 - 05.01.2017 =
* Feature - WooCommerce 3.0 compatibility. ([#653](https://github.com/angelleye/paypal-woocommerce/issues/653))
* Feature - WooCommerce Subscriptions compatibility. ([#10](https://github.com/angelleye/paypal-woocommerce/issues/10))
* Feature - Major overhaul to Express Checkout integration inside WooCommerce. ([#630](https://github.com/angelleye/paypal-woocommerce/issues/630)) ([#560](https://github.com/angelleye/paypal-woocommerce/issues/560)) ([#447](https://github.com/angelleye/paypal-woocommerce/issues/447)) ([#616](https://github.com/angelleye/paypal-woocommerce/issues/616)) ([#639](https://github.com/angelleye/paypal-woocommerce/issues/639)) ([#584](https://github.com/angelleye/paypal-woocommerce/issues/584)) ([#464](https://github.com/angelleye/paypal-woocommerce/issues/464)) ([#360](https://github.com/angelleye/paypal-woocommerce/issues/360)) ([#596](https://github.com/angelleye/paypal-woocommerce/issues/596)) ([#594](https://github.com/angelleye/paypal-woocommerce/issues/594)) ([#549](https://github.com/angelleye/paypal-woocommerce/issues/549))
* Feature - WooCommerce Subscriptions compatibility. ([#105](https://github.com/angelleye/paypal-woocommerce/issues/105))
* Feature - WooCommerce Sequential Orders compatibility. ([#145](https://github.com/angelleye/paypal-woocommerce/issues/145))
* Feature - Filter hooks for PayPal buttons. ([#588](https://github.com/angelleye/paypal-woocommerce/issues/588))
* Feature - Adds error message to the WooCommerce order notes for failed Braintree transactions. ([#647](https://github.com/angelleye/paypal-woocommerce/issues/647))
* Feature - Adds an option to include AVS / CVV2 results in admin order email notifications for credit card gateways. ([#611](https://github.com/angelleye/paypal-woocommerce/issues/611))
* Feature - Adds custom CSS class for PayPal buttons / links. ([#644](https://github.com/angelleye/paypal-woocommerce/issues/644))
* Feature - Gift Cards Pro Compatibility. ([#550](https://github.com/angelleye/paypal-woocommerce/issues/550))
* Feature - Adds filter hook for PayPal API requests so you can adjust request parameters to suit your needs. ([#510](https://github.com/angelleye/paypal-woocommerce/issues/510))
* Feature - WooCommerce MailChimp compatibility. ([#592](https://github.com/angelleye/paypal-woocommerce/issues/592))
* Feature - Adds the ability to enable / disable the PayPal Express Checkout button at the product level. ([#425](https://github.com/angelleye/paypal-woocommerce/issues/425))
* Feature - Specify whether or not Express Checkout shortcut buttons add an additional unit to the cart before redirecting to PayPal or not. ([#355](https://github.com/angelleye/paypal-woocommerce/issues/355))
* Feature - Adds Soft Descriptor setting to credit card gateways so you can set what shows on customer credit card statements. ([#634](https://github.com/angelleye/paypal-woocommerce/issues/634))
* Feature - Adds options for how to display CC month / year on the checkout form for direct credit card gateways. ([#617](https://github.com/angelleye/paypal-woocommerce/issues/617))
* Feature - Adds the ability to set PayPal sandbox / test mode at the product level. ([#204](https://github.com/angelleye/paypal-woocommerce/issues/204))
* Feature - Adds options for how to handle orders where PayPal Fraud Management Filters are flagged. ([#618](https://github.com/angelleye/paypal-woocommerce/issues/618))
* Feature - Compatibility with a variety of plugins that did not work well previously. ([#218](https://github.com/angelleye/paypal-woocommerce/issues/218)) ([#240](https://github.com/angelleye/paypal-woocommerce/issues/240)) ([#356](https://github.com/angelleye/paypal-woocommerce/issues/356)) ([#568](https://github.com/angelleye/paypal-woocommerce/issues/568)) ([#577](https://github.com/angelleye/paypal-woocommerce/issues/577)) ([#646](https://github.com/angelleye/paypal-woocommerce/issues/646))
* Tweak - Adjusts the way session data is passed around in WordPress / WooCommerce to avoid conflicts with caching / CDN services. ([#337](https://github.com/angelleye/paypal-woocommerce/issues/337))
* Tweak - Adjustments to improve compatibility with WPML. ([#387](https://github.com/angelleye/paypal-woocommerce/issues/387)) ([#641](https://github.com/angelleye/paypal-woocommerce/issues/641))
* Tweak - Adds PayPal Credit option for UK orders. ([#638](https://github.com/angelleye/paypal-woocommerce/issues/638))
* Tweak - Improves the experience for adding a custom image to payment gateways. ([#575](https://github.com/angelleye/paypal-woocommerce/issues/575))
* Tweak - Disables PayPal Express Checkout button on variable product pages until variations / options are selected. ([#555](https://github.com/angelleye/paypal-woocommerce/issues/555))
* Tweak - Removes duplicate custom field for Billing Agreement ID. ([#648](https://github.com/angelleye/paypal-woocommerce/issues/648))
* Tweak - Adjusts the logic around the product level option for "No Shipping Required". ([#571](https://github.com/angelleye/paypal-woocommerce/issues/571))
* Tweak - Adjusts the way the billing address section of checkout pages is displayed based on the address settings in the plugin. [(#633](https://github.com/angelleye/paypal-woocommerce/issues/633))
* Fix - Resolves an issue where multiple orders would show up in WooCommerce when PayPal error 10486 would occur. ([#589](https://github.com/angelleye/paypal-woocommerce/issues/589))

= 1.3.3 - 02.03.2017 =
* Fix - Resolves PHP failures happening when out-dated versions of PHP and/or WooCommerce are installed. ([#635](https://github.com/angelleye/paypal-woocommerce/issues/635))

= 1.3.2 - 01.27.2017 =
* Tweak - Adds confirmation when capturing orders to ensure the expected amount is being captured.  ([#631](https://github.com/angelleye/paypal-woocommerce/pull/631))
* Fix - Resolves an issue with dynamic Express Checkout buttons not loading properly for some countries. ([#623](https://github.com/angelleye/paypal-woocommerce/issues/623))
* Fix - Resolves an issue with Braintree calls failing on some sites. ([#625](https://github.com/angelleye/paypal-woocommerce/issues/625))
* Fix - Resolves an issue with Order captures being sent to the sandbox instead of the live server. ([#621](https://github.com/angelleye/paypal-woocommerce/issues/621))
* Fix - Resolves PHP notices. ([#608](https://github.com/angelleye/paypal-woocommerce/issues/608))

= 1.3.1 - 12.28.2016 =
* Fix - Resolves an issue causing the incorrect expiration date to display on credit card token payments. ([#620](https://github.com/angelleye/paypal-woocommerce/issues/620))

= 1.3.0 - 12.26.2016 =
* Feature - Adds WooCommerce payment tokens compatibility in all payment gateways. ([#585](https://github.com/angelleye/paypal-woocommerce/issues/585))
* Feature - Adds compatibility with WC AutoShip plugin. ([#597](https://github.com/angelleye/paypal-woocommerce/issues/597))
* Feature - Adds the option to disable Terms and Conditions when using the Skip Final Review option with Express Checkout. ([#471](https://github.com/angelleye/paypal-woocommerce/issues/471))
* Feature - Adds filters for currency codes to all gateways and improves Aelia Currency Switcher compatibility. ([#587](https://github.com/angelleye/paypal-woocommerce/issues/587))
* Feature - Adds filters for credit card icon graphics on checkout page. ([#563](https://github.com/angelleye/paypal-woocommerce/issues/563))
* Feature - Adds a button to quickly clear all logs saved by the plugin. ([#562](https://github.com/angelleye/paypal-woocommerce/issues/562))
* Feature - Adds a hook to send your own value in the CUSTOM parameter for PayFlow. ([#610](https://github.com/angelleye/paypal-woocommerce/issues/610))
* Tweak - Adjustments to terms and conditions check box on review page. ([#614](https://github.com/angelleye/paypal-woocommerce/pull/614))
* Tweak - Improved logs for REST credit card processing. ([#559](https://github.com/angelleye/paypal-woocommerce/issues/559))
* Tweak - Adjustments to the way the address is displayed on the Express Checkout review page. ([#595](https://github.com/angelleye/paypal-woocommerce/issues/595))
* Tweak - Updates Express Checkout image used on product page, cart page, and checkout page. ([#573](https://github.com/angelleye/paypal-woocommerce/issues/573))
* Tweak - Adjusts the log files saved for REST transactions. ([#566](https://github.com/angelleye/paypal-woocommerce/issues/566))
* Tweak - Masks PayFlow logs for security purposes. ([#582](https://github.com/angelleye/paypal-woocommerce/issues/582))
* Tweak - Adjusts the way order status is handled with Authorized / Captured orders. ([#557](https://github.com/angelleye/paypal-woocommerce/issues/557))
* Fix - Resolves references to Braintree within the REST credit card processing. ([#591](https://github.com/angelleye/paypal-woocommerce/issues/591))
* Fix - Resolves an issue in PayPal Advanced on orders where the subtotal is $0 but shipping still needs to be paid. ([#543](https://github.com/angelleye/paypal-woocommerce/issues/543))
* Fix - Replaces deprecated function. ([#552](https://github.com/angelleye/paypal-woocommerce/issues/552))
* Fix - Resolves an issue with deprecated address functions in WooCommerce 2.6 or higher. ([#602](https://github.com/angelleye/paypal-woocommerce/issues/602))
* Fix - Resolves a problem processing MasterCard transactions with REST. ([#558](https://github.com/angelleye/paypal-woocommerce/issues/558))
* Fix - Resolves problems capturing authorized orders. ([#553](https://github.com/angelleye/paypal-woocommerce/issues/553))

= 1.2.4 - 09.13.2016 =
* Feature - PayPal Advanced logo setup. ([#491](https://github.com/angelleye/paypal-woocommerce/issues/491))
* Feature - Adds the ability to set a Page Style Option in the Express Checkout settings. [(#535](https://github.com/angelleye/paypal-woocommerce/issues/535))
* Feature - Adds the option to include separate fields for "billing name" and "credit card name" during checkout. ([#133](https://github.com/angelleye/paypal-woocommerce/issues/133))
* Feature - Adds filter hooks to set PayFlow COMMENT fields to your own values. ([#498](https://github.com/angelleye/paypal-woocommerce/issues/498))
* Feature - Turns the PayPal transaction ID in the WooCommerce order screen into a link to view the transaction details at PayPal.com. ([#542](https://github.com/angelleye/paypal-woocommerce/issues/542))
* Tweak - Adjusts the credit card / PayPal logo used for Express Checkout. ([#235](https://github.com/angelleye/paypal-woocommerce/issues/235))
* Tweak - Cross-check existing accounts when Express Checkout is used to ensure local customer data matches PayPal's customer data. ([#236](https://github.com/angelleye/paypal-woocommerce/issues/236))
* Tweak - Adjustments to pre-population of PayPal's credit card form on the Express Checkout screen. ([#237](https://github.com/angelleye/paypal-woocommerce/issues/237))
* Tweak - Hides PayPal buttons when currency is unsupported. ([#285](https://github.com/angelleye/paypal-woocommerce/issues/285))
* Tweak - Adds utm_nooverride to Express Checkout return URL to avoid Google Analytics setting PayPal as the referral on orders. ([#492](https://github.com/angelleye/paypal-woocommerce/issues/492))
* Tweak - Adjusts the way inventory management is handled when dealing with Authorization orders. ([#496](https://github.com/angelleye/paypal-woocommerce/issues/496))
* Tweak - Adds missing parameters to WooCommerce hook. ([#530](https://github.com/angelleye/paypal-woocommerce/issues/530))
* Tweak - Shipping calculation adjustments related to PayPal payment request setup.  ([#522](https://github.com/angelleye/paypal-woocommerce/issues/522))
* Tweak - Adds number_format to item pricing in payment request to PayPal. ([#504](https://github.com/angelleye/paypal-woocommerce/issues/504))
* Tweak - Adjust IPN URL setting to ensure nothing gets sent in the API request if the setting is blank. ([#514](https://github.com/angelleye/paypal-woocommerce/issues/514))
* Tweak - Adjustment to jQuery involved with variable products. ([#515](https://github.com/angelleye/paypal-woocommerce/pull/515))
* Tweak - Adds Billing Agreement ID to Express Checkout orders when billing agreements are enabled. ([#493](https://github.com/angelleye/paypal-woocommerce/issues/493))
* Tweak - Adjustments to how the Skip Final Review option is handled.  ([#525](https://github.com/angelleye/paypal-woocommerce/issues/525))
* Tweak - Adds Braintree MID functionality. ([#521](https://github.com/angelleye/paypal-woocommerce/issues/521))
* Fix - Resolves PHP warnings when orders are processed. ([#502](https://github.com/angelleye/paypal-woocommerce/issues/502))
* Fix - Resolves a conflict with 3rd party plugin(s) related to currency codes. ([#508](https://github.com/angelleye/paypal-woocommerce/issues/508))
* Fix - Resolves tax calculation issue. ([#516](https://github.com/angelleye/paypal-woocommerce/issues/516))
* Fix - Resolves a conflict in our Checkout Button Type option with regards to all the different places the custom image would be displayed. ([#524](https://github.com/angelleye/paypal-woocommerce/issues/524))
* Fix - Resolves a PHP failure happening when a cURL failure occurs. ([#528](https://github.com/angelleye/paypal-woocommerce/issues/528))
* Fix - Resolves a PHP fatal error that sometimes occurs with Braintree. ([#533](https://github.com/angelleye/paypal-woocommerce/issues/533)) ([#537](https://github.com/angelleye/paypal-woocommerce/issues/537))
* Fix - Resolves an issue with Braintree UI where the payment form is output multiple times. ([#532](https://github.com/angelleye/paypal-woocommerce/issues/532))
* Fix - Improves error handling for Braintree.  ([#536](https://github.com/angelleye/paypal-woocommerce/issues/536)) ([#538](https://github.com/angelleye/paypal-woocommerce/issues/538)) ([#540](https://github.com/angelleye/paypal-woocommerce/issues/540))
* Removal - Removes BETA version of PayPal Plus originally included with this plugin.  ([#481](https://github.com/angelleye/paypal-woocommerce/issues/481))  [Get the New PayPal Plus Plugin!](https://www.angelleye.com/product/woocommerce-paypal-plus-plugin/)

= 1.2.3 - 06.22.2016 =
* Fix - Fixes an incorrect parameter name in Express Checkout response logic. ([#488](https://github.com/angelleye/paypal-woocommerce/pull/488))
* Fix - Adds the PPREF value to PayFlow orders when PayPal is used as the processor. ([#482](https://github.com/angelleye/paypal-woocommerce/issues/482))

= 1.2.2 - 06.21.2016 =
* Fix - Resolves incompatibility with Express Checkout and new shipping features in WooCommerce 2.6. ([#483](https://github.com/angelleye/paypal-woocommerce/issues/483))
* Fix - Resolves an issue with American Express orders getting denied with USD currency code. ([#485](https://github.com/angelleye/paypal-woocommerce/issues/485))
* Fix - Resolves a problem with the auto cancel / refund feature based on seller protection. ([#486](https://github.com/angelleye/paypal-woocommerce/issues/486))

= 1.2.1 - 06.19.2016 =
* Fix - Backwards compatibility with WooCommerce 2.5 / 2.6. ([#480](https://github.com/angelleye/paypal-woocommerce/issues/480))
* Fix - Adjustments for compatibility with the new 2.6 shipping features. ([#479](https://github.com/angelleye/paypal-woocommerce/issues/479))
* Fix - Resolves PHP failures in the WooCommerce settings panel happening with some PHP versions. ([#478](https://github.com/angelleye/paypal-woocommerce/issues/478))

= 1.2.0 - 06.17.2016 =
* Feature - Adds PayPal Payments Advanced. ([#11](https://github.com/angelleye/paypal-woocommerce/issues/11))
* Feature - Adds the ability to capture Orders / Authorizations from within the WooCommerce order screen. ([#36](https://github.com/angelleye/paypal-woocommerce/issues/36))
* Feature - Adds an option to specify an Instant Payment Notification (IPN) URL for transactions ([#47](https://github.com/angelleye/paypal-woocommerce/issues/47))
* Feature - Adds Express Checkout wallet coupons and rewards. ([#87](https://github.com/angelleye/paypal-woocommerce/issues/87))
* Feature - Adds an option to provide separate fields for "billing name" and "credit card name" for Payments Pro credit card transactions. ([#180](https://github.com/angelleye/paypal-woocommerce/issues/180))
* Feature - Adds Braintree credit card payments. ([#370](https://github.com/angelleye/paypal-woocommerce/issues/370))
* Feature - Adds PayPal REST credit card payments. ([#414](https://github.com/angelleye/paypal-woocommerce/issues/414))
* Feature - Adds refund functionality for PayPal Plus.  ([#398](https://github.com/angelleye/paypal-woocommerce/issues/398))
* Feature - Adds order number to PayPal Plus. ([#400](https://github.com/angelleye/paypal-woocommerce/issues/400))
* Feature - Adds an option to automatically cancel / refund orders that are not covered by PayPal Seller Protection. ([#429](https://github.com/angelleye/paypal-woocommerce/pull/429))
* Feature - Adds a hook to include custom data in the CUSTOM parameter of PayPal payments. ([#431](https://github.com/angelleye/paypal-woocommerce/issues/431))
* Feature - Adds the ability to force TLS 1.2 for HTTP requests if your server is not doing this by default. ([#463](https://github.com/angelleye/paypal-woocommerce/issues/463))
* Feature - Adds functionality for PayPal Orders, Authorization, and Capture. ([#462](https://github.com/angelleye/paypal-woocommerce/issues/462))
* Tweak - Adjusts the way pending payments are handled in relation to digital goods orders. ([#440](https://github.com/angelleye/paypal-woocommerce/issues/440))
* Tweak - Enables Fraud Management Filters information to be included in API response logs. ([#432](https://github.com/angelleye/paypal-woocommerce/issues/432))
* Tweak - Woo Checkout Add-Ons compatibility. ([#430](https://github.com/angelleye/paypal-woocommerce/issues/430))
* Tweak - Woo EU Vat Number compatibility. ([#434](https://github.com/angelleye/paypal-woocommerce/issues/434))
* Tweak - Woo Local Pickup Plus compatibility. ([#438](https://github.com/angelleye/paypal-woocommerce/issues/438))
* Tweak - Adds jQuery triggers / event listeners. ([#427](https://github.com/angelleye/paypal-woocommerce/pull/427))
* Tweak - Adjustments to custom checkout image options. ([#435](https://github.com/angelleye/paypal-woocommerce/issues/435))
* Tweak - Adds filter for add_body_classes for easier CSS styling. ([#428](https://github.com/angelleye/paypal-woocommerce/pull/428))
* Tweak - Adds experience ID to PayPal Plus transactions. ([#402](https://github.com/angelleye/paypal-woocommerce/issues/402))
* Tweak - Adjusts the CSS / jQuery used to place the Express Checkout button on product details pages. ([#209](https://github.com/angelleye/paypal-woocommerce/issues/209) [#312](https://github.com/angelleye/paypal-woocommerce/issues/312))
* Tweak - Removes American Express from the credit card type options when incompatible currencies are set in WooCommerce. ([#420](https://github.com/angelleye/paypal-woocommerce/issues/420))
* Tweak - Upgrades the PayPal PHP SDK. ([#422](https://github.com/angelleye/paypal-woocommerce/pull/422))
* Tweak - Adds invoice prefix to the Order ID parameter in PayFlow requests. ([#443](https://github.com/angelleye/paypal-woocommerce/issues/443))
* Tweak - WordPress 4.5 compatibility. ([#444](https://github.com/angelleye/paypal-woocommerce/issues/444))
* Tweak - Adjusts the path displayed for log files. ([#458](https://github.com/angelleye/paypal-woocommerce/issues/458))
* Tweak - Adjusts text domain and domain path. ([#459](https://github.com/angelleye/paypal-woocommerce/issues/459))
* Tweak - Adjustments to avoid errors when using PSR 4 loading standards. ([#468](https://github.com/angelleye/paypal-woocommerce/issues/468))
* Fix - WooCommerce 2.6 Compatibility ([#476](https://github.com/angelleye/paypal-woocommerce/issues/476))
* Fix - Resolves issues with 3DSecure in Website Payments Pro 3.0 ([#149](https://github.com/angelleye/paypal-woocommerce/issues/149))
* Fix - Resolves a conflict with the Express Checkout button and the "Quick Buy" plugin. ([#415](https://github.com/angelleye/paypal-woocommerce/issues/415))
* Fix - Resolves a problem with ajax loader. ([#417](https://github.com/angelleye/paypal-woocommerce/issues/417))
* Fix - Resolves an issue with $0 orders in PayPal Plus. ([#442](https://github.com/angelleye/paypal-woocommerce/issues/442))
* Fix - Resolves an issue with PayFlow Pro resulting in duplicate API requests. ([#454](https://github.com/angelleye/paypal-woocommerce/issues/454))
* Fix - Resolves an issue with a PHP undefined method. ([#472](https://github.com/angelleye/paypal-woocommerce/issues/472))
* Fix - Resolves a problem with some invoice numbers being passed to PayPal incorrectly. ([#467](https://github.com/angelleye/paypal-woocommerce/issues/467))
* Fix - Resolves a problem with PHP class declaration. ([#461](https://github.com/angelleye/paypal-woocommerce/issues/461))

= 1.1.9.2 - 02.07.2016 =
* Fix - Resolves a problem with backorder handling when users are checking out near the same time. ([#403](https://github.com/angelleye/paypal-woocommerce/issues/403))
* Fix - Resolves 3rd party plugin conflict. ([#406](https://github.com/angelleye/paypal-woocommerce/issues/406))
* Fix - Resolves an issue with apostrophes not getting handled correctly in PayPal buyer data. ([#409](https://github.com/angelleye/paypal-woocommerce/issues/409))
* Fix - Resolves an issue with PayPal Plus where the payment chosen was not always used. ([#411](https://github.com/angelleye/paypal-woocommerce/issues/411))
* Fix - Resolves issue with PayPal Plus where submit button was not working in some themes.

= 1.1.9.1 - 01.22.2016 =
* Fix - Removes the sandbox / test mode message that was displaying even when in live mode.

= 1.1.9 - 01.22.2016 =
* Feature - Hear About Us plugin compatibility. ([#392](https://github.com/angelleye/paypal-woocommerce/issues/392))
* Feature - Moves bulk update for enable/disable shipping requirements to a separate tool specific to the plugin. ([#381](https://github.com/angelleye/paypal-woocommerce/issues/381))
* Tweak - Description ([#146](https://github.com/angelleye/paypal-woocommerce/issues/146))
* Tweak - Moves the Billing Agreement option to the product level. ([#382](https://github.com/angelleye/paypal-woocommerce/issues/382))
* Tweak - Better error handling for session token problems. ([#386](https://github.com/angelleye/paypal-woocommerce/issues/386))
* Tweak - Adds more logic to the bulk product options editor. ([#391](https://github.com/angelleye/paypal-woocommerce/issues/391))
* Tweak - Updates credit card form for PayPal Payments Pro to use built in WooCommerce forms. ([#395](https://github.com/angelleye/paypal-woocommerce/issues/395))
* Fix - Resolves a bug when processing payments for non-decimal currencies. ([#384](https://github.com/angelleye/paypal-woocommerce/issues/384))
* Fix - Resolves CSS conflict with Storefront theme. ([#388](https://github.com/angelleye/paypal-woocommerce/issues/388))

= 1.1.8 - 01.11.2016 =
* Feature - Adds an option to include a billing agreement with Express Checkout, which enables the use of future reference transactions. ([#168](https://github.com/angelleye/paypal-woocommerce/issues/168))
* Feature - Adds a product-level option for digital/virtual products to enable/disable shipping requirements in Express Checkout ([#174](https://github.com/angelleye/paypal-woocommerce/issues/174))
* Feature - Adds a bulk edit tool to enable/disable shipping at the product level for multiple products at once. ([#175](https://github.com/angelleye/paypal-woocommerce/issues/175))
* Feature - Adds hooks to insert custom fields for data collection to the Express Checkout order review page. ([#338](https://github.com/angelleye/paypal-woocommerce/issues/338))
* Tweak - Applies the "shipping override" feature in Express Checkout when the WooCommerce checkout page is used to ensure that address is held all the way through checkout. ([#211](https://github.com/angelleye/paypal-woocommerce/issues/211), [#215](https://github.com/angelleye/paypal-woocommerce/issues/215))
* Tweak - Adds a settings panel specific to the plugin. ([#214](https://github.com/angelleye/paypal-woocommerce/issues/214))
* Tweak - Adds additional validation to PayFlow credit card transactions. ([#220](https://github.com/angelleye/paypal-woocommerce/issues/220))
* Tweak - Improved cURL error handling. ([#146](https://github.com/angelleye/paypal-woocommerce/issues/146))
* Tweak - Adds validation to the "create account" option on the Express Checkout review page. ([#346](https://github.com/angelleye/paypal-woocommerce/issues/346))
* Tweak - Adds hooks to ensure data is saved correctly when custom fields are in use on the WooCommerce checkout page. ([#17](https://github.com/angelleye/paypal-woocommerce/issues/347))
* Tweak - Ensure that the email address entered on the WooCommerce checkout page is carried all the way through Express Checkout and not replaced by a PayPal login email. ([#350](https://github.com/angelleye/paypal-woocommerce/issues/350))
* Tweak - Handle scenarios where a discount code zeroes out the subtotal of an order, but shipping still needs to be paid. ([#352](https://github.com/angelleye/paypal-woocommerce/issues/352))
* Tweak - Updates deprecated function. ([#354](https://github.com/angelleye/paypal-woocommerce/issues/354))
* Tweak - Adjustment to ensure the PayPal Express Checkout button on product pages redirects to PayPal instead of the cart on all themes. ([#357](https://github.com/angelleye/paypal-woocommerce/issues/357))
* Tweak - Adds address line 2 to the Express Checkout review page when applicable. ([#371](https://github.com/angelleye/paypal-woocommerce/issues/371))
* Tweak - Adjusts Express Checkout button on product page to handle items "sold individually" correctly. ([#208](https://github.com/angelleye/paypal-woocommerce/issues/208))
* Tweak - Better error handling for scenarios where the PayPal response is blank for some reason. ([#274](https://github.com/angelleye/paypal-woocommerce/issues/274))
* Tweak - Updates PayPal API version to 124.0. ([#375](https://github.com/angelleye/paypal-woocommerce/issues/375))
* Tweak - PayPal Plus bug fixes and code improvements. ([#377](https://github.com/angelleye/paypal-woocommerce/issues/377))
* Tweak - Adds user IP address to PayPal API error admin email notifications. ([#378](https://github.com/angelleye/paypal-woocommerce/issues/378))
* Tweak - Clears items from cart after PayPal Plus order is completed. ([#374](https://github.com/angelleye/paypal-woocommerce/issues/374))
* Fix - Resolves potential function name conflict with themes. ([#349](https://github.com/angelleye/paypal-woocommerce/issues/349))
* Fix - Adjusts PayFlow request to ensure line items are passed correctly when enabled. ([#351](https://github.com/angelleye/paypal-woocommerce/issues/351))
* Fix - Updates successful order hook to include order ID param. ([#358](https://github.com/angelleye/paypal-woocommerce/issues/358))
* Fix - Adjustment to ensure order notes entered on WooCommerce checkout page are saved with Express Checkout orders. ([#363](https://github.com/angelleye/paypal-woocommerce/issues/363))
* Fix - Resolves potential configuration bugs with PayPal Plus integration. ([#368](https://github.com/angelleye/paypal-woocommerce/issues/368))
* Fix - Adjusts incorrect parameter name for the Express Checkout logo. ([#373](https://github.com/angelleye/paypal-woocommerce/issues/373))
* Fix - Resolves issues with gift wrap options. ([#341](https://github.com/angelleye/paypal-woocommerce/issues/341))

= 1.1.7.5 - 10.26.2015 =
* Fix - Resolves a broken setting for the cancel URL.
* Fix - Resolves some PHP warnings that were displayed with PayPal Plus.
* Fix - Resolves a problem where billing and shipping names are sometimes mixed up on orders.
* Tweak - Adjusts order notes in the PayPal payment request to avoid "too many character" warnings and correctly handles special characters.
* Tweak - Adjusts PayPal Plus to use country / language based on WooCommerce store settings.
* Tweak - Masks sensitive data in API logs.
* Tweak - Adjusts the PayPal Express and PayPal Credit buttons so they are independent from each other.

= 1.1.7.4 - 10.11.2015 =
* Fix - Resolves an issue with custom fees included on a cart/order.

= 1.1.7.3 - 10.08.2015 =
* Tweak - Disables PayPal Plus if your server is not running PHP 5.3+ (which is required for the PayPal REST SDK).

= 1.1.7.2 - 10.08.2015 =
* Fix - Resolves PayPal Plus payment failures when no shipping address is included on the order.

= 1.1.7.1 - 10.07.2015 =
* Fix - Hides PayPal Plus API credentials when Plus is not active.

= 1.1.7 - 10.07.2015 =
* Feature - Adds PayPal Plus (Germany)
* Feature - WP-Affiliate Compatibility
* Fix - Resolves a number of general bugs.
* Fix - Resolves issues that stem from the "Default Customer Address" setting when set to "Geolocate (with page caching support)".
* Fix - Resolves conflict with currency switcher plugins.
* Fix - Resolves a bug where shipping info was sometimes not saved with order meta data.
* Tweak - Moves order notes from general notes section to the meta data field for customer notes.
* Tweak - Enforces Terms and Conditions on the Express Checkout review page.
* Tweak - Adds the option to create an account from the Express Checkout review page (even if guest checkout is enabled).
* Tweak - Pre-populate email address on Express Checkout login screen if entered in the WooCommerce checkout page.
* Tweak - Adds logic to avoid invalid token erros with Express Checkout.
* Tweak - Disables PayPal Credit when the base country in WooCommerce is not the U.S.

= 1.1.6.3.7 - 08.27.2015 =
* Rollback - Removes adjustments that were made in an attempt to resolve rare cart total errors with PayPal.
* Rollback - Removes adjustments to code in an attempt to resolve issues with Currency Switcher plugins.
* Rollback - Removes adjustments made related to shipping data returned from PayPal and order meta data.
* Rollback - Removes WooCommerce terms and conditions acceptance from Express Checkout review page.
* Rollback - Removes "create account" option from Express Checkout review page (unless the require account option is enabled.)

= 1.1.6.3.6 - 08.22.2015 =
* Fix - Removes PHP short tag causing PHP failures on servers that do not have short tags enabled.
* Fix - Resolves conflict with the password validation when creating a new account during Express Checkout review.
* Tweak - Populates all available data to new customer record when account is created during Express Checkout review.
* Tweak - CSS adjustments to the terms and conditions acceptance during Express Checkout review.

= 1.1.6.3.5 - 08.20.2015 =
* Fix - WooCommerce 2.4 Compatibility.
* Fix - Resolves more cart total / calculation errors based on unique order totals.
* Fix - Resolves a problem where an & character in product names could cause checkout to fail.
* Fix - "WooCommerce Currency Switcher" plugin compatibility.
* Fix - Resolves a bug when setting Website Payments Pro 3.0 to Authorization.
* Fix - Resolves SSL warnings caused by graphics loading from http:// sources.
* Fix - Resolves a bug in the way discounts were passed in Payments Pro 2.0 orders.
* Tweak - Moves customer notes into WooCommerce order meta fields.
* Tweak - Adds a filter for PayPal API credentials for the ability to override the plugin setting values.
* Tweak - Adjusts logic around "Proceed to Checkout" button for better compatibility across themes.
* Tweak - Adjusts the way shipping details are saved with PayPal Express Checkout orders.
* Tweak - Masks API credentials in raw logs.
* Tweak - If Terms and Conditions page is set, Express Checkout will now require it (even if skipping the WooCommerce checkout page.)
* Tweak - If guest checkout is enabled in WooCommerce, Express Checkout will still provide the option to create an account (even if skipping the WooCommerce checkout page.)
* Tweak - Cleans deprecated functions.

= 1.1.6.3.4 - 06.29.2015 =
* Fix - Resolves an issue causing some 3rd party plugins to conflict and keep plugin options from loading correctly.
* Fix - Replaces the use of WPLANG throughout the plugin with get_local() and eliminates PHP notices.

= 1.1.6.3.3 - 06.26.2015 =
* Fix - Resolves a problem where Express Checkout orders were not getting saved to a logged in  users account.

= 1.1.6.3.2 - 06.26.2015 =
* Fix - Resolves a bug in the PayFlow gateway where ITEMAMT was not correct if "Send Item Details" is disabled.

= 1.1.6.3.1 - 06.24.2015 =
* Tweak - Sets default values in database for new features that were added in 1.1.6.3.

= 1.1.6.3 - 06.24.2015 =
* Fix - Resolves PayPal error 10431, item amount invalid, which would happen on rare occasions.
* Fix - Resolves a conflict with the Bulk Item Discount plugin that resulted in a PayPal order total error.
* Fix - Resolves other various PayPal order total errors by adjusting shipping/tax price when WooCommerce orders do not calculate correctly.
* Fix - Adds better error handling if the PayPal API response is empty.
* Fix - Resolves "Proceed to Checkout" button display problems since the WooCommerce 2.3 update.
* Fix - Resolves a conflict with the WooCommerce Wishlist plugin.
* Fix - Resolves an SSL conflict with the credit card images provided for Payments Pro (PayFlow).
* Fix - Resolves an issue where customer accounts were not getting created successfully with some Express Checkout transactions.
* Fix - Resolves an issue causing the Express Checkout default button to be displayed on the product page even if a custom button graphic has been set.
* Tweak - Adjusts the way the Locale Code is sent to PayPal based on WordPress language settings.
* Tweak - Adjusts functions that have been deprecated in WooCommerce 2.3.
* Tweak - Adjusts the width value for the PayPal Express Checkout graphics.
* Tweak - Adds order details (if any) to the PayPal error email notification that is sent to the site admin (if enabled).
* Tweak - jQuery adjustments to Express Checkout review page.
* Feature - Adds option to enable / disable sending line item details to PayPal.
* Feature - Adds developer hooks for customizing PayPal error notifications.
* Feature - Adds an option to display the PayPal Express Checkout button(s) below the cart, above the cart, or both.
* Feature - Adds an option to set the billing address to the same address as shipping when Express Checkout is used.
* Feature - Adds the ability to choose which page the user gets sent to if they cancel checkout from the PayPal Express Checkout pages.
* Feature - Adds an option to set orders to be processed as Sale or Authorization.

= 1.1.6.2 - 01/22/2015 =
* Fix - Resolves a PHP syntax issue that caused failures on PHP 5.2 or earlier.

= 1.1.6.1 - 01/22/2015 =
* Fix - Adjusts page element CSS problems with PayPal Express Checkout button on product details page.

= 1.1.6 - 01/21/2015 =
* Fix - Adds WooCommerce country limitation compatibility to PayPal Express Checkout.
* Fix - Resolves minor PHP notices/warnings displayed in certain scenarios.
* Fix - Removes a PHP short-tag that was used and causing failures on servers where short tags are not enabled.
* Fix - Adds adjustments for multi-site compatibility.
* Fix - Resolves issue with custom image used for PayPal Express Checkout button on product detail pages.
* Tweak - Resolves an issue where the PayPal Express Checkout button was showing up on product pages even for free items.
* Tweak - Adjusts logic in Payments Pro (PayFlow) to handle duplicate transactions correctly.
* Tweak - Adds the NZD currency code to Payments Pro (PayFlow)
* Tweak - Minor code adjustments to keep up with changes to the WooCommerce code.
* Tweak - Adds a progress "spinner" when the PayPal Express Checkout button is pushed so users can see that it was indeed triggered and can't click it again.
* Tweak - Adjusts the PayPal Express Checkout review page to include a username field when creating an account due to the WooCommerce "Guest Checkout" option being disabled.
* Tweak - Adds adjustments to the logic surrounding the display of checkout and/or PayPal buttons on the shopping cart page to reduce theme conflicts.
* Tweak - Adds WooThemes Points and Rewards extension compatibility.
* Tweak - Adds PayPal Express Checkout to the WooCommerce cart widget.
* Tweak - Adjusts order data so that the name of the customer is displayed instead of "Guest" for guest checkouts.
* Tweak - Adjusts the logic that calculates the MAXAMT in Express Checkout to avoid conflicts with features like gift wrapping where additional cost may be applied.
* Feature - Adds the option to display PayPal Express Checkout in the general gateway list on the checkout page.
* Feature - Adds the option to adjust the message displayed next the Express Checkout button at the top of the checkout page.
* Feature - Adds WooCommerce refund compatibility for PayPal Express Checkout and Payments Pro.
* Feature - Adds the option to enable/disable the LOCALECODE in PayPal Express Checkout, which can effect the checkout experience.
* Feature - Adds the option to skip the final review page for PayPal Express Checkout.  This can be used on sites where shipping and tax do not need calculated.
* Feature - Adds WPML compatibility.
* Feature - Adds JCB credit cards to the PayPal Payments Pro (PayFlow) gateway.
* Refactor - Adjusts PayPal class names to ensure no conflicts will occur with 3rd party plugins/themes.

= 1.1.5.3 - 11/12/2014 =
* Tweak - More adjustments to cURL options in the plugin in response to POODLE.  This update will eliminate the need to update cURL to any specific version.

= 1.1.5.2 - 11/05/2014 =
* Tweak - Updates cURL so it uses TLS instead of SSLv3 and resolves vulnerability per PayPal's requirement.  It is very important that you ensure your server is running cURL version 7.36.0 or higher before installing this update!

= 1.1.5 - 08/26/2014 =
* Fix - Re-creates checkout review when unavailable to eliminate Invalid ReturnURL error from PayPal.
* Fix - Resolves an issue with long field names on some servers causing the Express Checkout settings page to fail when saving.
* Fix - Resolves an issue where two checkout buttons were sometimes displayed on the cart depending on which payment gateways were currently enabled.
* Fix - Resolves an issue where Express Checkout buttons were displayed in certain places on the site even when Express Checkout was disabled.
* Fix - Removes included javascript on pages where it wasn't being used to eliminate 404 warnings.
* Fix - Adjusts CSS on Express Checkout buttons to eliminate potential conflicts with some themes.
* Fix - Adds namespace to class names on checkout forms to eliminate potential conflicts with some themes.
* Tweak - Disables "Place Order" button on review order page to eliminate duplicate orders and/or errors during checkout.
* Tweak - Splits the ship to name returned from PayPal Express Checkout so that it's correctly entered into WooCommerce first and last name fields.
* Tweak - Updates PayPal Bill Me Later to PayPal Credit
* Tweak - Masks API credentials in API log files.
* Tweak - Adds length validation to Customer Service Phone number option in Express Checkout to eliminate warning codes (11835) from being returned.
* Tweak - Adds handling of PayPal error 10486 and returns the user to PayPal so they can choose another payment method per PayPal's documentation.
* Tweak - Adds the ship to phone number returned from Express Checkout to WooCommerce order details.
* Feature - Adds the ability to show/hide the Express Checkout button on the cart page.
* Feature - Adds hooks so that developers can override the template used for the Express Checkout review order page.
* Feature - Adds AVS and CVV2 response codes to WooCommerce order notes.
* Feature - Adds Payer Status and Address Status to WooCommerce order notes.
* Feature - Adds an option to enable/disable an admin email notification when PayPal errors occur.
* Feature - Adds the ability to include custom banner/logo for PayPal hosted checkout pages.
* Refactor - Updates function used to obtain currency code so that "currency switcher" plugins will work correctly with PayPal.

= 1.1.4 - 05/02/2014 =
* Fix - Corrects an issue happening with some browsers on the Express Checkout review page.

= 1.1.3 - 04/23/2014 =
* Feature - Adds a notice if you try to activate on an incompatible version of WooCommerce.

= 1.1.2 - 04/23/2014 =
* Fix - Removes PHP warnings/notices from PayPal Express Checkout review page.
* Fix - Custom fees applied to the Woo cart are now handled correctly in each gateway.
* Fix - Old logic for which buttons to display (based on active gateways) has been removed and replaced with new logic utilizing the Checkout Button Type option in Express Checkout.
* Feature - Express Checkout now has the option to set a Brand Name and a Customer Service Number that will be used on the PayPal review pages.
* Feature - Express Checkout now has the option to enable a Gift Wrap option for your buyers on the PayPal review pages.
* Feature - Customer notes left on the PayPal review pages during an Express Checkout order are now saved in the Woo order notes.

= 1.1.1 - 04/05/2014 =
* Fix - PayPal Express Checkout button no longer shows up on the product page for an external product.

= 1.1 - 04/03/2014 =
* Fix - If WooCommerce Guest Checkout is disabled, Express Checkout now requires login or account creation.
* Localization - Ready for translation.
* Feature - Adds the option to include a Bill Me Later button on cart and checkout pages.
* Feature - Adds option to display detailed or generic errors to users when payments fail.
* Feature - Adds ability to set a custom image in place of the default PayPal Express Checkout button.
* Feature - Adds option to include Express Checkout button on product pages.
* Tweak - Adds admin notice when both PayPal Standard and Express Checkout are enabled.
* Tweak - Adds the option to enable/disable logging in Payments Pro (PayFlow)
* Tweak - Adds links to obtain API credentials from settings page for easy access.
* Tweak - Improves CSS styles on Express Checkout and Bill Me Later buttons.
* Tweak - Improves CSS styles on Payments Pro checkout forms.
* Tweak - Updates PayPal API version in Angell EYE PayPal PHP Library
* Tweak - Updates guest checkout options in Express Checkout to work with new API parameters.
* Refactor - Strips unnecessary code from original WooThemes extension.
* Refactor - Strips unnecessary additional calls to GetExpressCheckoutDetails to reduce server loads.

= 1.0.5 - 03/17/2014 =
* Refactor - Minor code adjustments and cleanup.

= 1.0.4 - 03/12/2014 =
* Fix - Resolves issue with invalid order number getting sent to PayPal for merchants in some countries.

= 1.0.3 - 03/11/2014 =
* Tweak - Update the checkout button verbiage based on enabled payment gateways.
* Fix - Eliminate PHP warnings that would surface if error reporting was enabled on the server.
* Fix - Eliminate conflict with WooCommerce if plugin is enabled while updating WooCommerce.

= 1.0.2 - 03/05/2014 =
* Refactor - Stripped out all the original Woo PayPal integration code and replaced it with the Angelleye PHP Class Library for PayPal.

= 1.0.1 =
* Tweak - Adds better error handling when PayPal API credentials are incorrect.

= 1.0 =
* Feature - PayPal Express Checkout
* Feature - PayPal Website Payments Pro 3.0 (DoDirectPayment)
* Feature - PayPal Payments Pro 2.0 (PayPal Manager / PayFlow)

== Upgrade Notice ==

= 3.0.0 =
After updating, make sure to clear any caching / CDN plugins you may be using.  Also, go into the plugin's gateway settings, review everything, and click Save even if you do not make any changes.
