=== Uygusan AI Form Builder for Google Forms ===
Contributors: uygusan
Tags: google forms, ai form builder, survey, quiz, embed
Requires at least: 6.3
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Describe a form in plain words, let AI build it as a real Google Form in your own Google account, and embed it with a block or shortcode.

== Description ==

Uygusan AI Form Builder for Google Forms turns a sentence like "event RSVP with number of guests and meal choice" into a finished Google Form, then puts it on your page. It is made by the team behind [FormMaker.us](https://formmaker.us).

**How it works**

1. Add the **Google Form (AI)** block (or open Tools → AI Form Builder) and describe the form.
2. A FormMaker.us window opens with your description filled in. Sign in with Google, generate the form, adjust the questions, and press **Add to WordPress**.
3. The window closes and the form appears in your post. Responses go to Google Forms and Google Sheets in your own account.

**Features**

* **AI form builder:** questions, answer options, required fields, sections and quizzes with an answer key, in the language you write in.
* **Use forms you already have:** pick one of your Google Forms from the same window, or paste any `docs.google.com/forms/…` or `forms.gle/…` link.
* **Responsive embed:** the form fills the content width on phones and desktops; set the height in the block sidebar.
* **Shortcode** for the classic editor, widgets and page builders: `[fmus_form url="https://forms.gle/your-form" height="800"]`.
* **Your data stays yours:** forms and responses live in your Google account. The plugin stores no responses and adds no tracking to your site.

**What is free**

The plugin is free and fully functional: embedding any Google Form, picking your existing forms and building forms by hand on FormMaker.us need no payment. Generating forms with AI uses the FormMaker.us service and needs a FormMaker.us paid plan (Bronze and up). See [pricing](https://formmaker.us/pricing.html).

== Installation ==

1. Install the plugin from Plugins → Add New and activate it.
2. Edit a post or page and add the **Google Form (AI)** block.
3. Describe your form and press **Build with AI**, or press **Use one of my forms**, or paste a Google Forms link.

For the classic editor, open Tools → AI Form Builder, build or pick a form there, and copy the shortcode it gives you.

== Frequently Asked Questions ==

= Do I need a FormMaker.us account? =

Only to build or pick forms with the builder window: you sign in there with your Google account. Pasting a Google Forms link into the block needs no account at all.

= Does WordPress get access to my Google account? =

No. You sign in on formmaker.us, in its own window. When you press "Add to WordPress", only the form's public link and title are sent back to the page you are editing.

= Where are responses stored? =

In the Google account that owns the form (Google Forms and, if you connect it, Google Sheets). This plugin stores nothing but the form link in your post.

= The builder window does not open. =

Your browser blocked the pop-up. Allow pop-ups for your WordPress site and press the button again.

= Which links are accepted? =

`https://docs.google.com/forms/…` and `https://forms.gle/…` links. Other addresses are ignored, and editors see a short hint instead of the form.

= Is this plugin made by Google? =

No. It is made by Uygusan Teknoloji A.Ş. (FormMaker.us) and is not affiliated with or endorsed by Google. Google Forms is a trademark of Google LLC.

== External services ==

This plugin relies on two third-party services.

**FormMaker.us** (Uygusan Teknoloji A.Ş.) builds the forms. When an editor presses "Build with AI" or "Use one of my forms", a browser window opens `https://formmaker.us/app/` and passes it this site's address (so the form link can be sent back), a random one-time code, and the form description the editor typed, if any. Nothing is sent before an editor presses one of those buttons, and site visitors never contact FormMaker.us.

* FormMaker.us Terms of Service: https://formmaker.us/terms.html
* FormMaker.us Privacy Policy: https://formmaker.us/privacy.html

**Google Forms** (Google LLC) hosts the forms. When a page with the block or shortcode is viewed, the visitor's browser loads the form from `docs.google.com` (and `forms.gle` for short links) in an iframe. Whatever the visitor types into the form is sent to Google by the form.

* Google Terms of Service: https://policies.google.com/terms
* Google Privacy Policy: https://policies.google.com/privacy

== Screenshots ==

1. Describe the form in the Google Form (AI) block.
2. The AI-built form opens in the FormMaker.us window; press "Add to WordPress".
3. Tools → AI Form Builder gives a shortcode for the classic editor.

== Changelog ==

= 1.0.0 =
* First release: AI form builder window, form picker, block and shortcode.
