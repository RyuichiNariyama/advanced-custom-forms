=== Advanced Custom Forms ===
Contributors: Ryuichi Nariyama
Tags: forms, custom forms, contact form, form builder, submissions
Requires at least: 5.0
Tested up to: 6.9
Stable tag: 1.2.0
Requires PHP: 7.4
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html

A powerful and flexible custom form builder plugin with advanced features including validation, email notifications, and submission management.

== Description ==

Advanced Custom Forms is a comprehensive form builder plugin that allows you to create and manage multiple custom forms without writing any code. Perfect for contact forms, registration forms, surveys, and more.

= Key Features =

* **Multiple Form Management** - Create and manage unlimited forms
* **Visual Form Builder** - Easy drag-and-drop interface (no coding required)
* **Rich Field Types** - Text, Email, Number, Date, Textarea, Select, Radio, Checkbox, and more
* **Advanced Validation** - Japanese-specific validation (Hiragana, Katakana), phone numbers, postal codes
* **Email Notifications** - Automatic email notifications with BCC support
* **Submission Management** - Full CRUD functionality for form submissions
* **CSV Export** - Export submission data to CSV
* **Confirmation Screen** - Preview form data before submission
* **Customizable Messages** - Customize email and success messages per form
* **Calculation Features** - Automatically calculate totals for numeric fields with color-coded warnings
* **Multi-language Support** - Japanese and English interface
* **Form Duplication** - Easily duplicate existing forms
* **Responsive Design** - Mobile-friendly forms

= Field Types =

* Text Input
* Email Address
* Number (Numbers only)
* Hiragana (Japanese characters only)
* Katakana (Japanese characters only)
* Telephone Number
* Postal Code (Japanese format)
* Date Picker
* Textarea
* Select Box (Dropdown)
* Radio Buttons (with grouping)
* Checkboxes

= Perfect For =

* Contact Forms
* Registration Forms
* Survey Forms
* Order Forms
* Feedback Forms
* Application Forms
* Booking Forms

== Installation ==

= Automatic Installation =

1. Log in to your WordPress admin panel
2. Navigate to Plugins > Add New
3. Search for "Advanced Custom Forms"
4. Click "Install Now" and then "Activate"

= Manual Installation =

1. Download the plugin zip file
2. Log in to your WordPress admin panel
3. Navigate to Plugins > Add New > Upload Plugin
4. Choose the downloaded zip file and click "Install Now"
5. Activate the plugin

= After Activation =

1. Go to "Advanced Custom Forms" in your admin menu
2. Click "Create New Form"
3. Add fields to your form
4. Configure form settings (email notifications, messages, etc.)
5. Save the form
6. Copy the shortcode (e.g., `[advanced_custom_form id="1"]`)
7. Paste the shortcode into any post or page

== Frequently Asked Questions ==

= How do I add a form to my page? =

After creating a form, copy the shortcode displayed in the form list (e.g., `[advanced_custom_form id="1"]`) and paste it into any post, page, or widget area.

= Can I pre-fill form fields? =

Yes! You can pass values through the shortcode. For example:
`[advanced_custom_form id="1" name="John Doe" email="john@example.com"]`

= How do I receive email notifications? =

In the form settings, you can add BCC email addresses. The plugin will send a copy to these addresses whenever a form is submitted.

= Can I export submission data? =

Yes! Go to "Submission Data" in the plugin menu, select the columns you want to export, and click "Export CSV".

= Does it work with page builders? =

Yes! The shortcode works with all major page builders including Gutenberg, Elementor, and others.

= How do I calculate totals for numeric fields? =

1. Edit your form
2. In Form Settings, select a numeric field from "Field for Total Calculation"
3. Set a target value (optional)
4. Check "Show Total"
5. The total will be displayed with color coding (black → orange → red)

= Can I duplicate an existing form? =

Yes! In the form list, click the "Duplicate" button next to any form to create a copy.

= Is it GDPR compliant? =

The plugin stores form submissions in your WordPress database. You are responsible for implementing appropriate privacy policies and data handling procedures according to your local regulations.

== Screenshots ==

1. Form List - Manage all your forms in one place
2. Form Builder - Easy-to-use visual interface
3. Field Settings - Configure field types and validation
4. Form Settings - Email notifications and messages
5. Submission Management - View and manage all submissions
6. Frontend Form - Responsive and user-friendly
7. Confirmation Screen - Preview before submission
8. Settings - Multi-language support

== Changelog ==

= 1.2.0 =
* [Add] Multi-language support (Japanese/English)
* [Add] Form duplication feature
* [Add] Total calculation for numeric fields
* [Add] Color-coded warnings for target values
* [Add] Total display in both form list and submission management
* [Change] Unified shortcode to `[advanced_custom_form id="X"]`
* [Improve] Better field validation
* [Fix] Required checkbox state persistence
* [Security] Improved data sanitization and escaping
* [Compliance] Added PHPCS compliance for WordPress coding standards

= 1.1.0 =
* [Add] Date picker field type
* [Add] Select box, radio button, and checkbox field types
* [Add] Column selection in submission list
* [Add] CSV export functionality
* [Add] BCC email support
* [Add] Customizable email and success messages
* [Fix] Email sending issues in local environments
* [Fix] Required field validation

= 1.0.0 =
* Initial release
* Multiple form management
* Basic field types (text, email, number, textarea)
* Japanese-specific validation (hiragana, katakana, postal code, phone)
* Email notifications
* Submission CRUD functionality
* Confirmation screen

== Upgrade Notice ==

= 1.2.0 =
Major update with multi-language support, advanced calculation features, and improved security. Database schema update required (settings column will be added automatically).

= 1.1.0 =
Adds new field types and export functionality. Recommended for all users.

= 1.0.0 =
Initial release.

== Support ==

For support, please visit our support forum or contact us at support@example.com

== Credits ==

* Flatpickr - Date picker library (MIT License)
* Bootstrap concepts for responsive design

== Privacy Policy ==

This plugin stores form submission data in your WordPress database. The data includes:
* Email addresses provided by users
* All form field data submitted by users
* Submission timestamps

No data is sent to external servers. You are responsible for:
* Implementing appropriate privacy policies
* Obtaining user consent where required
* Handling data according to applicable regulations (GDPR, etc.)
* Securing your WordPress installation

== Developer ==

Built with ❤️ for the WordPress community.

For bug reports and feature requests, please visit our GitHub repository.