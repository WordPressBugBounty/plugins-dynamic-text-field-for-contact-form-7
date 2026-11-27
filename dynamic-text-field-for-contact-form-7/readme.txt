=== Dynamic text field for contact form 7 ===
Contributors: plugin999
Tags: contact form 7, dynamic field, shortcode field, hidden field, CF7
Requires Plugins: contact-form-7
Requires at least: 6.5
Tested up to: 7.1
Stable tag: 1.1
Requires PHP: 7.4
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html

Add dynamic text and hidden fields to Contact Form 7 using shortcodes — auto-populate post, user, product, and custom field data.

== Description ==

**Dynamic text field for contact form 7** extends Contact Form 7 with two powerful new field types — `shortcodefield` (visible text input) and `shortcodehidden` (hidden input) — that automatically populate their values from any WordPress shortcode.

Stop hardcoding form values. Instead, let your CF7 forms pull live data directly from the current post, the logged-in user, a WooCommerce product, custom meta fields, or any shortcode you define.

Whether you need to pass the current page URL, the post title, or a user's username silently in a hidden field, this plugin makes it seamless — no coding required after setup.

---

### 🔧 What You Can Do

* **Auto-populate from post data** — Inject the current post's title, slug, ID, or any post property into a form field automatically using `DYFCF7_get_post_title`.
* **Pull current user info** — Pre-fill fields with the logged-in user's username, email, display name, or any WP_User property using `DYFCF7_get_current_user`.
* **Fetch custom field (post meta) values** — Retrieve any custom field value by key from the current post or a specific post ID using `DYFCF7_get_custom_field key='your_key'`.
* **Insert the current page URL** — Pass the current page's URL into a form field automatically using `DYFCF7_page_url`.
* **Access site/blog info** — Pull in the site name, URL, admin email, or any `get_bloginfo()` value using `DYFCF7_get_bloginfo`.
* **Integrate WooCommerce product data** — On product, shop, cart, and checkout pages, populate fields with product name, ID, price, or any product property using `DYFCF7_get_product`.
* **Use any custom shortcode** — Not limited to built-in helpers. Pass the name of any registered shortcode (without square brackets) as the field value, and this plugin will resolve it at render time.
* **Visible or hidden output** — Use `shortcodefield` for a visible, editable text input, or `shortcodehidden` for a silent hidden field — perfect for tracking metadata without showing it to users.
* **Required field validation** — Mark `shortcodefield` as required using the asterisk variant (`shortcodefield*`), and CF7's standard validation will enforce it.
* **Tag Generator UI** — Both field types come with a full tag generator panel inside the CF7 form editor, complete with name, ID, class, and value inputs — no manual shortcode writing needed.

---

### 📋 Built-in Shortcodes

| Shortcode | Description |
|---|---|
| `DYFCF7_get_post_title key='post_title'` | Get any post/page property (post_title, post_author, ID, etc.) |
| `DYFCF7_get_current_user key='user_login'` | Get any property of the currently logged-in user |
| `DYFCF7_get_custom_field key='meta_key'` | Get a custom field (post meta) value by key |
| `DYFCF7_page_url` | Get the URL of the current page |
| `DYFCF7_get_bloginfo show='name'` | Get site info (name, URL, admin_email, etc.) |
| `DYFCF7_get_product key='name'` | Get WooCommerce product data on product pages |

---

### 💡 How It Works

In the CF7 form editor, click the **shortcodefield** or **shortcodehidden** tag button. In the popup, enter a shortcode name — without the square brackets — into the value field. For example, to pre-fill a field with the current post title, enter:

`DYFCF7_get_post_title key='post_title'`

The plugin resolves the shortcode on page load and injects the result as the field's value. You can also pass any custom shortcode you have registered in your theme's `functions.php`.

---

### 🔗 Resources

* 🌟 [Documentation](https://www.plugin999.com/docs/dynamic-text-field-for-contact-form-7/)
* 🌟 [Demo](https://plugin999.com/demo/dynamic-text-field-for-contact-form-7/)
* 🌟 [Support](https://www.plugin999.com/support/)

---

== Installation ==

1. Upload the plugin folder to `/wp-content/plugins/`, or install directly via the WordPress Plugins screen.
2. Activate the plugin through the **Plugins** menu in WordPress.
3. Make sure **Contact Form 7** is installed and activated.
4. Edit any CF7 form — you will see two new tag buttons: **shortcodefield** and **shortcodehidden**.
5. Click a tag button, fill in the name and shortcode value in the popup, and click **Insert Tag**.
6. Save the form and the field will dynamically resolve the shortcode value on the frontend.

== Frequently Asked Questions ==

= Does this plugin require Contact Form 7? =
Yes. Contact Form 7 must be installed and activated for this plugin to work.

= Can I use my own custom shortcodes? =
Absolutely. Any shortcode registered in WordPress — whether from a plugin, your theme, or `functions.php` — can be used as the field value. Enter the shortcode name and attributes without the square brackets.

= How do I pass the value in CF7 email notifications? =
After inserting the tag into your form, go to the **Mail** tab in CF7 and insert the corresponding mail tag (e.g., `[your-field-name]`) into the email body or subject.

= Can I use this to pass hidden tracking data? =
Yes. Use the `shortcodehidden` tag type to insert an invisible field that captures any shortcode value — such as the current page URL, post ID, or user info — and includes it in the form submission without displaying it to the visitor.

= Is the `shortcodefield` tag required-field compatible? =
Yes. Use `shortcodefield*` (with an asterisk) to mark the field as required. CF7's built-in validation will prevent form submission if the field is empty.

= Does it work with WooCommerce? =
Yes. The `DYFCF7_get_product` shortcode retrieves product data and works on product pages, shop pages, cart, and checkout pages.

= How do I use shortcode attributes? =
Enter the shortcode without square brackets, and use single quotes for attribute values. Example: `DYFCF7_get_post_title key='post_name'`. Do not use double quotes inside the tag generator value field.

== Screenshots ==

1. CF7 form editor showing the shortcodefield and shortcodehidden tag generator buttons.
2. The shortcodefield tag generator popup with name, ID, class, and shortcode value fields.
3. The shortcodehidden tag generator popup for configuring a hidden dynamic field.

== Changelog ==

= 1.1 =
* Security: fixed unauthenticated arbitrary shortcode execution. Submitted/hangover values are never passed to do_shortcode(); only the shortcode configured by the form author is executed.
* Security: hidden shortcode fields ignore submitted values on re-render.
* Security: built-in shortcodes (post title, current user, custom field, product) now use key allowlists; custom field shortcode checks post status, password and read permission.
* Hardening: validation checks isset() and uses wp_unslash() before sanitizing.

= 1.0 =
* Initial release.
* Added `shortcodefield` tag type — a visible, editable text input populated via shortcode.
* Added `shortcodehidden` tag type — a hidden input populated via shortcode.
* Built-in shortcodes: `DYFCF7_get_post_title`, `DYFCF7_get_current_user`, `DYFCF7_get_custom_field`, `DYFCF7_page_url`, `DYFCF7_get_bloginfo`, `DYFCF7_get_product`.
* Tag Generator UI for both field types in the CF7 form editor.
* Required field validation support for `shortcodefield*`.

== Upgrade Notice ==

= 1.1 =
Security fix for unauthenticated arbitrary shortcode execution. Update recommended.

= 1.0 =
Initial release. No upgrade steps required.