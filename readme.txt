=== FormBeep — Instant Form Alerts to Your Phone ===
Contributors: rishikeshs
Tags: whatsapp, form notifications, contact form, whatsapp notifications, lead notifications
Requires at least: 5.0
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Instant WhatsApp alerts for every form submission. Works with Contact Form 7, WPForms, Gravity Forms, Elementor, and any HTML form.

== Description ==

**Know the moment someone submits a form on your site, and reply before they move on.**

FormBeep sends a WhatsApp notification to your phone as soon as a visitor hits submit. No checking inboxes, no leads going cold in a spam folder.

= How It Works =

1. Sign up at [FormBeep](https://formbeep.com) and verify your WhatsApp number (takes about 2 minutes)
2. Add your website's domain in the FormBeep dashboard
3. Paste your API key into **Settings → FormBeep** in WordPress
4. Done. Form submissions now arrive on WhatsApp

You don't need to rebuild or edit your existing forms.

= Works With Your Form Plugin =

FormBeep works with any HTML form on your WordPress site, including:

* **Contact Form 7**
* **WPForms**
* **Gravity Forms**
* **Elementor Forms**
* **Ninja Forms**
* **Formidable Forms**
* **Divi** and other page builder forms
* Any custom HTML form

= Why WhatsApp Instead of Email? =

Email notifications get buried, filtered to spam, or read hours later. WhatsApp is already open on your phone.

* Arrives in seconds, with no spam folder in the way
* Uses your regular WhatsApp number, no WhatsApp Business account needed
* Tap "View Details" to see the full submission

= Privacy First =

Form submission data is stored on FormBeep's servers only until you view it. When you tap "View Details" in WhatsApp, the data is permanently deleted. If you never view it, it is deleted automatically after 7 days. There are no archives or backups of your visitors' submissions.

= Features =

* Set up from the plugin settings page, no code editing needed
* Works with all major form plugins and custom HTML forms
* Instant WhatsApp notification for every submission
* Usage overview (alerts used and remaining) on the plugin settings page
* Exclude any form by adding the `data-formbeep-ignore` attribute
* Route different websites to different WhatsApp numbers (FormBeep dashboard)
* Submission logs in the FormBeep dashboard
* File upload fields supported on paid plans (files are shared as a private, expiring link)

= External Service =

This plugin relies on FormBeep, an external service operated by FormBeep (formbeep.com), to deliver WhatsApp notifications. A FormBeep account is required. Nothing is sent until you enter an API key.

What the plugin connects to, and when:

* **Embed script:** on front-end pages, the plugin loads the FormBeep script from `https://api.formbeep.com/v1/s/formbeep.js`, with your API key as an attribute. The script watches your site's forms.
* **Form submissions:** when a visitor submits a form, the field names and values, the page's domain, and your API key are sent to `https://api.formbeep.com` so FormBeep can notify your WhatsApp number. If the form has file upload fields and you are on a paid plan, the files are uploaded to FormBeep too.
* **Usage stats:** when you open the plugin settings page in wp-admin, your site requests `https://api.formbeep.com/v1/user/stats/{your API key}` to show how many alerts you have used and have left. Only usage numbers are returned.

* [FormBeep website](https://formbeep.com)
* [Privacy Policy](https://formbeep.com/privacy/)
* [Terms of Service](https://formbeep.com/terms/)

== Installation ==

= Automatic Installation =

1. Go to **Plugins → Add New** in your WordPress admin
2. Search for **FormBeep**
3. Click **Install Now**, then **Activate**
4. Go to **Settings → FormBeep** and enter your API key

= Manual Installation =

1. Download the plugin zip file
2. Go to **Plugins → Add New → Upload Plugin**
3. Upload the zip file and click **Install Now**
4. Activate the plugin
5. Go to **Settings → FormBeep** and enter your API key

= Getting Your API Key =

1. Sign up at [app.formbeep.com/sign-up](https://app.formbeep.com/sign-up)
2. Verify your WhatsApp number by scanning a QR code
3. Add your website domain (for example `example.com`) in the dashboard
4. Copy your API key from **Settings** in the FormBeep dashboard

== Frequently Asked Questions ==

= Do I need a WhatsApp Business account? =

No. FormBeep works with your regular WhatsApp number. You don't need a Meta Business account or any WhatsApp API setup; FormBeep handles that.

= Does this work with Contact Form 7? =

Yes. FormBeep works alongside Contact Form 7 with no configuration changes and doesn't interfere with Contact Form 7's own processing.

= Will it break my existing forms? =

No. FormBeep never changes your form's submit action. It works as a passive notification layer, and if FormBeep is unavailable your forms keep working exactly as before.

= Do I need to rebuild my forms? =

No. FormBeep works with your existing forms as they are.

= Is form data stored permanently? =

No. Submission data is kept only until you view it on WhatsApp, then permanently deleted. If it's never viewed, it is deleted after 7 days.

= How much does FormBeep cost? =

The Free plan includes 50 alerts in total (they don't reset), 1 website and 1 WhatsApp number, with no credit card required. Paid plans are billed monthly:

* **Starter** ($9/month): 100 alerts per month, 3 websites, 2 WhatsApp numbers
* **Pro** ($29/month): 400 alerts per month, 10 websites, 5 WhatsApp numbers
* **Agency** ($79/month): 1,000 alerts per month, unlimited websites, 25 WhatsApp numbers

One alert is one notification to one WhatsApp number. See [formbeep.com](https://formbeep.com/#pricing) for current pricing.

= Can multiple people receive notifications? =

Yes, on any paid plan. Starter supports 2 WhatsApp numbers, Pro 5, and Agency 25.

= What happens when I run out of alerts? =

Notifications stop until your monthly allowance resets (paid plans) or you upgrade. Your forms keep working normally either way; only the WhatsApp alerts pause.

= Does it work with page builders like Elementor or Divi? =

Yes. Forms built with Elementor, Divi, and other page builders are picked up automatically.

= How do I stop FormBeep from watching a specific form? =

Add the `data-formbeep-ignore` attribute to that form's `<form>` tag.

== Screenshots ==

1. FormBeep settings page: enter your API key and see your usage
2. WhatsApp notification: the initial alert with a "View Details" button
3. WhatsApp details message: the full form submission on your phone

== Changelog ==

= 1.0.0 =
* Initial release
* Settings page with API key configuration and usage overview
* Automatic script loading on front-end pages
* External service disclosure

== Upgrade Notice ==

= 1.0.0 =
Initial release.
