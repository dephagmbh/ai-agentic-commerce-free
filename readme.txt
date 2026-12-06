=== Business AI Desk - AI Agentic Commerce ===
Contributors: businessaidesk
Tags: woocommerce, b2b, wholesale, llms.txt, agents.md, ai, schema, robots.txt
Requires at least: 6.5
Tested up to: 7.1
Requires PHP: 8.0
Requires Plugins: woocommerce
Stable tag: 1.1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Make your WooCommerce shop discoverable to AI assistants with llms.txt, llms-full.txt, agents.md and an A2A agent card, plus core B2B controls.

== Description ==

AI Agentic Commerce makes a WooCommerce shop legible to AI assistants and
shopping agents with public, machine-readable discovery documents, while keeping
price control and B2B rules on your own site.

This free edition contains exactly four modules:

* **B2B essentials** — show a login prompt or hide product prices, display a B2B
  shop notice, and optionally enforce a minimum net order value in classic
  checkout and the WooCommerce Cart/Checkout Blocks.
* **AI discovery** — publish dynamic discovery documents with shop information
  and public product categories:
  * `/llms.txt` — a concise index following the llmstxt.org convention.
  * `/llms-full.txt` — a fuller catalog index plus terms and policies.
  * `/agents.md` — a short guide for automated agents.
  * `/.well-known/agent-card.json` — an A2A (Agent2Agent) discovery card so
    enterprise buying agents can find the shop.
  None of these documents contain prices or expose machine-actionable shopping
  APIs.
* **Market signals** — add configured `areaServed` and `knowsLanguage` signals to
  Organization structured data for Yoast SEO and Rank Math, with a basic fallback
  when neither is active.
* **AI crawler rules** — append allow-rules for selected AI crawlers to the
  WordPress-generated `robots.txt`. A physical `robots.txt` file served directly
  by the web server is not modified.

Pro feature cards shown on the settings page are informational and disabled.
This free package does not include or execute premium modules, license checks,
update clients, or remote service calls.

== Installation ==

1. Upload the `ai-agentic-commerce` ZIP through Plugins > Add New > Upload Plugin.
2. Activate the plugin. WooCommerce is required for the B2B storefront and order checks.
3. Configure the free features at Settings > AI Agentic Commerce.

This free edition and the commercial Pro edition share the same plugin slug, so a
single install is always either the free or the Pro edition. Uploading the Pro
package replaces the free edition in place; there is no side-by-side install.

== External services ==

This plugin does not send data to Business AI Desk or any other external service.
The discovery documents are generated locally from public WordPress settings and
product-category names. AI crawlers may independently request public pages
according to the site's robots.txt and privacy policy.

== Privacy ==

The plugin stores its configuration in the local WordPress option `aacf_settings`.
It does not collect visitor profiles, contact details, orders, or analytics and
does not set cookies. Removing the plugin through the Plugins screen deletes this
option.

== Frequently Asked Questions ==

= Does this plugin need a license key? =

No. Free features do not require an account, a license key, or a connection to a
license server.

= Are Pro features included but hidden? =

No. Pro areas appear only as disabled information cards. The premium
implementations are not included in this package.

= Why are AI crawler rules not visible in robots.txt? =

WordPress can filter its dynamically generated robots.txt. A physical robots.txt
served directly by your web server bypasses WordPress and must be edited
separately.

= Does the plugin publish product prices to AI assistants? =

No. Its discovery documents list shop and category information only. Product
prices remain governed by your WooCommerce settings and the B2B price visibility
option.

= Can I upgrade to Pro without losing settings? =

Yes. Both editions use the same plugin slug and the same `aacf_settings` option,
so uploading the Pro package over the free edition keeps your configuration.

== Changelog ==

= 1.1.0 =
* Add `/llms-full.txt` (a fuller, still price-free catalog index with terms and policies) and `/.well-known/agent-card.json` (an A2A Agent Card) to the AI discovery documents.
* Rename the plugin display name to "Business AI Desk - AI Agentic Commerce" and align the text domain with the plugin slug.
* Add an uninstall routine that removes the plugin's stored `aacf_settings` option.

= 1.0.1 =
* Add selectable EU markets for the Organization `areaServed` signal and fix validation so previously unselected countries can be added or all countries cleared.

= 1.0.0 =
* First standalone Free release with the four formal Free modules.
