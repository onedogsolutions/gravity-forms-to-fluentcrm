=== Gravity Forms to FluentCRM Connector ===
Contributors: onedogsolutions
Tags: gravity forms, fluentcrm, crm, integration, forms
Requires at least: 6.0
Tested up to: 7.0
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv3 or later
License URI: https://www.gnu.org/licenses/gpl-3.0.html

Send Gravity Forms submissions to FluentCRM. Map standard and custom contact fields, apply tags and lists, and create or update contacts.

== Description ==

Gravity Forms to FluentCRM Connector adds a FluentCRM feed to the Gravity Forms Add-On Framework. For each form you can:

* Map the standard FluentCRM contact fields (email, name, phone, address, date of birth, and more) to your form fields.
* Map FluentCRM custom contact fields to your form fields.
* Apply existing FluentCRM tags to the contact.
* Add the contact to existing FluentCRM lists.
* Choose the contact status — Subscribed, or Pending with a double opt-in confirmation email.
* Use Gravity Forms conditional logic to control when a submission is sent to FluentCRM.

If a contact with the submitted email address already exists in FluentCRM, the contact is updated and the selected tags and lists are added. If no contact exists, a new one is created.

= Requirements =

* Gravity Forms 2.5 or later
* FluentCRM (free or Pro)
* PHP 7.4 or later
* WordPress 6.0 or later

= Developer Hooks =

* `gf_fluentcrm_contact_data` — filter the contact data array before it is sent to FluentCRM.
* `gf_fluentcrm_after_contact_sync` — action fired after a contact is created or updated.

== Installation ==

1. Upload the plugin folder to `/wp-content/plugins/`, or install the zip via Plugins → Add New → Upload Plugin.
2. Activate the plugin through the Plugins screen.
3. Make sure Gravity Forms and FluentCRM are both active.
4. Edit a form and go to Settings → FluentCRM to create a feed.
5. Map your fields, select tags and lists, and save.

== Frequently Asked Questions ==

= What happens when a contact already exists? =

The connector uses FluentCRM's contact API, which looks the contact up by email address. Existing contacts are updated with the mapped values, and the selected tags and lists are added without removing any the contact already has.

= Where do FluentCRM custom fields come from? =

Create them in FluentCRM under Settings → Contact Custom Fields. They will then appear in the Custom Fields map on the feed settings screen.

= Can I send a double opt-in email? =

Yes. Set the Contact Status option on the feed to "Pending (send double opt-in email)". New pending contacts receive FluentCRM's double opt-in confirmation email. Contacts who are already subscribed are not downgraded.

== Changelog ==

= 1.0.0 =
* Initial release.
