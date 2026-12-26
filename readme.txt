=== Compass ===
Tags: seo, schema, sitemap, redirects, open graph
Requires at least: 6.0
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Search visibility made clear: titles and descriptions with a live Google preview, SEO checks, social cards, business schema, sitemap, redirects and a 404 monitor.

== Description ==

Compass is the SEO plugin by Prasat Digital. It does what search engines actually reward, explains every setting in plain words, and stays out of your way.

**On every page**
* SEO title and meta description from templates you set once, overridable per post, page, category or tag.
* Canonical URLs, robots rules (noindex for search results, date archives and anything you choose) and large image previews in Google.
* Open Graph and X cards, so links look right on Facebook, Telegram, Messenger, LinkedIn and X.
* Structured data as one connected graph: website with search box, your organization, local business (café, restaurant, shop, hotel… with address, phone, opening hours and map location) or person, each page, articles and breadcrumbs.

**In the editor**
* A Compass panel under every post with a live Google preview, length meters and a social card preview.
* SEO checks for your focus keyphrase: title, description, URL, first paragraph, subheadings, density, image alt text and links. Khmer text is measured correctly (it has no spaces between words).
* An SEO column in the posts list.

**Site-wide**
* XML sitemap built on WordPress's own: hidden pages are left out, last-modified dates added, /sitemap.xml works.
* Redirects (301, 302, 307, 410 Gone) with wildcards and hit counts, and a 404 monitor that shows the page linking to each broken address, with one-click fixes.
* IndexNow for instant re-crawling by Bing, Yandex and others (off by default).
* Verification codes for Google, Bing, Yandex, Baidu and Pinterest; extra robots.txt rules; breadcrumbs shortcode.
* A dashboard that flags the mistakes that hide sites from Google, including "Discourage search engines" left on after launch, with a one-click fix.

**Moving from another plugin**
Import titles, descriptions, keyphrases, canonical, noindex and social settings from Yoast SEO or Rank Math under Tools. While another SEO plugin is active, Compass doesn't print tags on your pages, so nothing is duplicated.

Pairs with Slipstream (speed): changing an SEO setting or adding a redirect clears Slipstream's page cache automatically.

== External services ==

When IndexNow is switched on (Sitemap & robots), the addresses of published or updated pages are sent to https://api.indexnow.org, which shares them with participating search engines. It is off by default. IndexNow terms: https://www.indexnow.org/terms

== Frequently Asked Questions ==

= Will Compass conflict with Yoast or Rank Math? =
No. While one of them is active Compass stays quiet on the front end. Import their data, then deactivate them.

= Where is the sitemap? =
At /wp-sitemap.xml (also reachable as /sitemap.xml). Submit it in Google Search Console.

== Credits ==

* Interface fonts: Inter (The Inter Project Authors) and Noto Sans Khmer (Google), SIL Open Font License 1.1, bundled in assets/fonts.

== Changelog ==

= 1.1.0 =
* New: a simpler Prasat Digital overview. It says in one sentence how your site is doing, then shows one job at a time, the urgent ones first. Come back from a job and it checks by itself whether it is done.
* Improved: every plugin tells you in one plain sentence how it is doing. All checks, charts and recent activity are one click away.
* Improved: notices of other plugins sit below the answer, and the page is easier to use on phones and with a keyboard.

= 1.0.12 =
* Security: text of password-protected posts no longer appears in descriptions and social tags.
* Fixed: saving no longer damages %category% in title templates or Khmer addresses. Templates that were damaged are repaired once.
* Fixed: Khmer descriptions are cut between letters, never inside one, and "&" and "<" are printed correctly.
* Fixed: redirects that lead back to themselves are refused, and campaign tags in the address are kept.
* Fixed: the blog and shop pages use their own title and social image; listings no longer carry the visitor's ?utm parameters.
* Fixed: the sitemap leaves out hidden pages and copies that point to another page. IndexNow stays quiet for hidden sites and pages.
* Improved: the editor's checks show a tick, "!" or cross, not only a color.
Shared dashboard
* New: before "Optimize with AI" changes anything it shows the list of what will be fixed: back up and fix, only write the plan, or cancel.
* Fixed: fixes made before a dropped connection are kept in the list with their Undo button; two clicks at once can't run it twice; Undo works without a Premium key and leaves settings alone that you changed yourself since.
* Fixed: failed checks now say what is wrong ("Pages are not cached") instead of repeating the goal, and a late task schedule (WP-Cron) is reported.
* Fixed: updates are still offered when GitHub is briefly busy, and for family plugins that are switched off.
* Improved: notices from other plugins are folded into one line. Clearer keyboard focus, screen-reader names, Khmer text and phone layout (no sideways scrolling).
* Improved: deleting the last Prasat Digital plugin also removes the Premium key and the dashboard's data.

= 1.0.11 =
* Improved: links to a plugin now open its own section of prasatdigital.com/plugins (overview cards, dashboard tiles, the health check and "Visit plugin site").

= 1.0.10 =
* New: "Optimize with AI" now fixes what is safe to fix, not just lists it. It backs up first with Lifeboat, makes the safe fixes, shows each change under "Fixed for you" with an Undo button, then the AI writes a plan for what is left.

= 1.0.9 =
* Fixed: Compass no longer adds a second error on top of the WordPress error page when another plugin or theme has a fatal error.
* Improved: the "Optimize with AI" button has a new Prasat temple design that builds up while your plan is being written and shows a tick when it is ready.
* Improved: the plan now says which AI wrote it.

= 1.0.8 =
* New: Smart AI Optimize (Prasat Premium). Add your Premium key on the Prasat Digital dashboard, then "Optimize with AI" runs a fresh check and Claude writes a step-by-step plan for your site, with a button to each fix. Only scores and check titles are sent: no user names, emails, IP addresses or site address.
* Improved: "Check again" on Dashboard > Updates now looks for new Prasat releases straight away.

= 1.0.7 =
* New: the Prasat Digital overview is now a full dashboard: website health with a severity breakdown, "What to fix first", live tiles for every plugin, recent activity, 7-day charts and the Smart AI Optimize (Premium) card.
* New: Prasat temple loading animations for checks, scans, backups and every progress bar.
* New: page descriptions, sitemap and Google verification appear on the Prasat Digital dashboard.

= 1.0.6 =
* New: updates now come from the plugin's GitHub releases (github.com/thhyarith-prog), with the normal one-click "Update now" and automatic updates.

= 1.0.5 =
* Fix: declares "Update URI", so WordPress never offers an unrelated WordPress.org plugin with the same folder name as an update for this one.

= 1.0.4 =
* New: reports to the one-click "Check my website" on the Prasat Digital page.

= 1.0.3 =
* New: a new app icon for Compass and for the Prasat Digital menu, plus a short motto and credit (Made by Prasat Digital, founded by Thyyarith) at the bottom of every Prasat Digital screen.

= 1.0.2 =
* Fix: on a static front page the social card (og:title) shows the site title, not the page's internal name ("Homepage").

= 1.0.1 =
* Fix: a title no longer repeats the same words, such as a front page named after the site ("Acme – Acme").
* Fix: page-builder template types (Flatsome UX Blocks, Elementor templates, Divi layouts and similar) are hidden from search and the sitemap by default.

= 1.0.0 =
* First release.
