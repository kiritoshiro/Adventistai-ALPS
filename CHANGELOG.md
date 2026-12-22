# Changelog
A record of the changes made to `ALPS for Wordpress`.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/), and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [3.44.0]
### Added
- **Side column widgets are cards with an icon and a title.** A widget made of a heading and a list of links folds (`<details>`, no script; the first three start open). Titled image widgets in a row that link to other sites share one section, „Mūsų svetainės“. The icon follows the title's words. Applies to both side widget areas at every Sidebar position; the widgets themselves are not edited (`app/SideSections.php`; filters `adventistai_side_section_icon`, `adventistai_side_sites_title`).
### Changed
- **"Left side column" is wider and gives way in steps.** 20rem (up to 24rem from 1600px) instead of 17rem, with smaller gaps. Between 1600 and 1200px the Sabbath column narrows from a seventh of the window to 4.5rem; between 1100 and 900px the side column narrows to 15rem; from 900 to 701px it is a strip of icons that opens over the article (`assets/css/sidebar-rail-steps.css`, `assets/js/side-column.js`). It used to go under the article from 1000px down; now from 700px. The other positions keep their widths.
- **The front page stands on one grid.** Blocks share the same edges, gaps, section spacing and card frame; rows of videos stay in one line from 601px, article cards three, then two and one. Only on a front page with the latest-post slider block (`assets/css/front-page.css`).

## [3.43.2]
### Changed
- **The page header image has clean edges.** Its right edge faded into the blurred copy over 2rem; now both sides end in a straight line, also on pages with the sidebar on the right.

### Added
- **ALPS Theme Settings → GLOBAL → Fade the header image** brings the fade back. Off by default.

### Fixed
- On the Plugins screen, a plugin with a long name no longer squeezes the descriptions into a narrow column: names wrap.

## [3.43.1]
### Changed
- **The page header image starts at the text line.** On pages without a side column the whole image stood at the edge of the content column, however wide the window; it now starts where the page's text starts (the centred 90rem measure plus the gutter), with the blurred copy on both sides, and so does its caption. Pages with a side column already lined up and are unchanged, as are narrow headers with the title under the image.

## [3.43.0]
### Added
- **The page header image opens enlarged.** In a page or post header with an image (`partials/image-header.blade.php`), the image is now a link to the full-size file (address checked with `esc_url_raw`): a click opens it in a dialog (named „Padidintas paveikslėlis“ for screen readers) over a dark backdrop, which closes with Esc, a click anywhere or „Uždaryti“, and focus returns to the header image. A magnifier icon shows on hover (always on touch screens). Ctrl/Cmd/Shift-clicks and browsers without `<dialog>` open the image itself; without JavaScript the link still works. The 2.2 KB script (`assets/js/page-hero-zoom.js`, minified copy embedded once after the header) carries its own CSS, because the embedded `page-hero.min.css` is near its budget. Asset budget: `page-hero-zoom.min.js` 2,400 B (2,226 B).
### Fixed
- **Columns stack between 782 and 1100px as intended.** `site-overrides.css` gave every article column `flex-basis: 100%` up to 1100px to stack them, but WordPress keeps Columns on one line from 782px, so there every column was squeezed to an equal share (a 25 % / 75 % page became 50 / 50). The Columns block now also wraps there. With "Stack on mobile" switched off, columns keep their own widths (before they were also squeezed to equal shares). The gap left of a stacked column is cleared up to 1100px instead of 781px.

## [3.42.5]
### Security
- **Bundled PHP libraries updated.** Guzzle 7.19.1, PSR-7 2.13.8, Carbon 3.15.2, phpdotenv 5.8.1 and Symfony 7.4.27 replace versions with published security advisories. `composer audit` reports none.
### Fixed
- **Comments no longer break a page when they are rendered twice.** The comment list class was declared inside the comments template, so a second render in one request ended with "Cannot redeclare class ALPS_Walker_Comment". The class is now `App\CommentWalker` in its own file; the markup is unchanged. The Playground smoke test renders the template twice.

## [3.42.4]
### Fixed
- **"Wide" and "Full width" blocks stay beside the left side column.** With Sidebar position "Left side column" (or its scaled form), a block set to Full width (for example a Columns or Cover block) was as wide as the window less the Sabbath column and centred on the article, so it ran over the widgets on the left and the Sabbath column on the right. `assets/css/sidebar-rail.css` now makes the content row a size container and gives such blocks the article's whole width (the row less the side column); Wide blocks are that less 2rem, at most 105rem as before. Checked by adding test blocks to a live page with the scaled side column: at 1300, 1700 and 2200px the full-width block ran from the column's edge to the Sabbath column's edge (before: 127px over each side at 1700px).
- **No break-out beside a sidebar in the grid.** With the sidebar on the right (or left, not as a column), Wide and Full width blocks keep the article's width instead of running under the sidebar (`assets/css/site-overrides.css` section 18, body class `alps-has-sidebar`).
- **Links on a dark Cover image are readable.** A link in the text of a dark Cover block (for example an automatically linked Bible reference) takes the text's colour, underlined, instead of the link blue. Buttons are unchanged.
### Changed
- Asset budgets: side column CSS 2,500 → 2,800 B (`sidebar-rail.min.css` 2,637 B); readable `site-overrides.css` 34,000 → 34,500 B (34,242 B; the loaded minified copy stays under its 15,000 B budget).

## [3.42.3]
### Fixed
- **Admin post list: the "Bible books" column is readable again on wide screens.** 3.42.2 gave the title 28% of the table above 1280px, but with WordPress's fixed table layout the columns without a width (here the WP Bible Navigation taxonomy column) only get what is left, so "Bible books" shrank to 0px and its letters stacked vertically. Above 1280px the post table now uses the automatic layout, so no column is narrower than its longest word, whichever plugin adds it; the title still gets about 28%. The 783–1280px rules are unchanged.

## [3.42.2]
### Fixed
- **Admin post list: titles are readable on wide screens.** Above 1280px every column stays, but the percentage widths of the core and plugin columns (author, categories, tags, date, Bible books, views, search exclude, type) could add up to the whole table and squeeze the title to one or two letters per line. `assets/css/admin-post-list.css` now gives the title 28% of the table there, and the fixed table layout scales the other columns down to make room. The 783–1280px rules are unchanged.
- **Search fields: no "Ieškoti…" placeholder next to the "Ieškoti" button.** The search form (sidebar widget, `get_search_form()`, with and without the advanced search) and the search results page's form no longer repeat the button's word inside the empty field. Screen readers still get the field's name from its label (the results page's field gets `aria-label="Ieškoti svetainėje"`). The header's search drawer, which has no visible button, keeps its placeholder.
### Security
- Symfony `http-kernel`, `routing` and `http-foundation` 7.4.23 → 7.4.24 (patch release on the same 7.4 line, used through Acorn): fixes CVE-2026-133743, CVE-2026-133746 and CVE-2026-133754 (forwarded-header and URL-generator host issues), which failed the Composer audit.

## [3.42.1]
### Fixed
- **The front page's footer, page header band and search drawer are dark navy again** (#04132B, the ALPS Denim scheme's own colour), as before 3.41.0. 3.41.0 made them a brighter Denim (#2F557F) and 3.41.1 kept that on the front page; the rule is removed from `assets/css/brand-identity.css`, and `tests/styles/run.php` checks that the identity CSS no longer recolours them. The smaller logo, the section headings, the "Daugiau →" link and the "Visa darau nauja" band are unchanged.

## [3.42.0]
### Added
- **"Visa darau nauja" band on the front page** (the campaign's top band from the v4 mock-up), **off by default**: switch it on in **Appearance → ALPS Theme Settings → VISA DARAU NAUJA → „Rodyti „Visa darau nauja“ juostą“**. Until then every page renders exactly as in 3.41.0 (`tests/campaign/run.php` renders the page, page builder and latest-posts templates through their header views and compares them with the released ones), so other sites on this theme see nothing. Switched on, the band takes the place of the front page's usual header whatever the front page is: a static page with its page header, a hero (any type, carousel included) or a featured header, a page builder page, or the latest posts. One decision (`App\CampaignBand::shown()`) picks the markup and loads the styles and fonts. Fields on that tab (Lithuanian labels):
  - show the band (off);
  - left ("old") and right ("new") image from the Media Library, optional; empty uses the theme's own photos. Only an image is stored (an ID of another file or of a post is saved empty). A chosen image gets a stronger even shade, so the text stays at WCAG AA even on a plain white image (wordmark 3.7:1, tagline, verse and outlined button 5.3:1);
  - the two wordmark lines ("Visa darau", "nauja"), the tagline ("Viltis prasideda čia."), the verse („Štai aš visa darau nauja!“) and its reference (Apr 21, 5), all editable; an emptied wordmark line or button label falls back to its default, an emptied tagline or verse is not shown;
  - two buttons, each a label ("Sužinokite daugiau", "Rasti bendruomenę") and a URL. **A button without a URL is not shown**, and the URLs are empty by default (the pages don't exist yet). Only `http(s)://…` and links within the site (`/…`, `#…`, `?…`) are kept: anything else (`javascript:`, `data:`, `mailto:`, `//host`, backslashes, invisible characters) is stored empty and dropped again before printing. Character references are decoded first, also double-encoded ones, so `/&#92;&#92;host/` or `/&sol;&sol;host/` cannot reach another site; the address is printed with ordinary HTML escaping. Texts are saved as plain text.
- The band at 1440px: 360px tall across the content left of the Sabbath column, the dead leaves on the left 38 % (470px) and the fern on the rest. The wordmark "Visa darau nauja" is the page's one `h1` (the front page had none before: the header showed the Sabbath timer instead of a title), white Figtree ExtraBold, 84px with −0.035em tracking, sized with the band's width: "Visa darau" ends just before the split, "nauja" starts 30px after it, on one baseline. Under "nauja": the tagline (Figtree Medium), the verse with its reference, and the buttons (white with campaign navy `#27306E` text; white outline), in the site's Noto Sans, with a visible focus ring on either photo. A soft dark shade on both photos keeps the white text at WCAG AA (measured on the theme's photos: at least 4:1 for the wordmark, 5.6:1 for the tagline and verse, on every pixel behind them).
  - **Sabbath timer:** the countdown or verse sits at the right end of the fern half on its dark translucent backing, beside the text (which gives way to it). Outside its time window the band is unchanged, and it never collapses. 700–1099px: the timer goes under the band, full width, on campaign navy. Timer logic and settings are unchanged.
  - **Phones (below 700px):** the halves stack, the leaves with "Visa darau" on top (about 130px), the fern with "nauja", tagline, verse and full-width buttons under it, the timer below. 700–1099px keeps the split and scales the wordmark.
- **Images** (`assets/images/visa-darau-nauja/`, WebP, cropped from the campaign toolkit's image pair 02): desktop 470×360 / 940×720 (36 / 104 KB) and 764×360 / 1528×720 (36 / 106 KB); phones 390×130 / 780×260 (12 / 41 KB) and 390×330 / 780×660 (19 / 59 KB). Phones get their own crops through `<picture>`, so they never load the desktop files; the images are not lazy-loaded, have `fetchpriority="high"` and `alt=""` (decorative), and the band's height is set before they arrive. Photos: Kier in Sight Archives (dead leaves) and Mykyta Martynenko (fern) on Unsplash (`CREDITS.txt` next to the files).
- **Font:** Figtree ExtraBold and Medium, subset to Latin and Lithuanian (`assets/fonts/figtree/`, WOFF2, 9.2 KB each, SIL OFL 1.1 in `OFL.txt`), `font-display: swap`, loaded and preloaded only on the front page while the band is on. No other font is added.
- `assets/css/campaign-band.css` (5.4 KB minified), embedded only on the front page while the band is on; asset budgets for it, the fonts and the largest images. New CI check `tests/campaign/run.php`.

## [3.41.1]
### Fixed
- **The v4 identity changes apply to the front page only.** In 3.41.0 the Denim backgrounds (page header band, footer, search drawer), the smaller logo with more clear space, the 28px card-scroller headings and the "Daugiau →" link in the heading row applied on every page, so for example a page without a featured image got a Denim header band instead of the dark navy. Every rule in `assets/css/brand-identity.css` is now scoped to the front page (`body.home`); all other pages look as they did in 3.40.0, and a card scroller there keeps only the row's Daugiau card. The Sabbath timer styles were already front-page only, and the slider card look still needs "Kortelių išdėstymas".

## [3.41.0]
### Added
- **Latest Post Slider → "Kortelių išdėstymas"** (block settings, "Slider layout"; off by default): the v4 card look, **only for blocks with this option on**. Sliders without it keep exactly their previous markup and styles (`tests/blocks/latest-post-slider.php` renders the template with the option missing, off and on, and checks that every card rule in the stylesheet, and in the built `app.css`, is scoped to `.alps-latest-sliders--cards`). With the option:
  - a white card with a 1px `#e3e6ec` border, 6px corners and no shadow;
  - a 16:9 image that fills its frame when its shape is close to 16:9 (the theme's usual 1.25 tolerance, and `sizes` for the full frame) and is otherwise shown whole on a light backdrop; the image stays on top at any width, so a one-column card asks for an image up to the whole 840px content width (`sizes`; without cards a one-column slider still asks for 560px, its image beside the text);
  - a post without a featured image gets a Denim panel with its category in white serif;
  - the post's category in Denim capitals above the title (also in a category module), a title of at most two lines (about 21px at 1440px) ending in "…", 15px grey text (three lines unless "Teksto eilutės" says otherwise) and "Skaityti daugiau" in dark ink;
  - a heading only when "List name" is filled in.

  Sliding, arrows, autoplay and the indicator dots stay as set; with "Number of posts" at 1 the card stands still (no dots). Three such modules in a row (or three such blocks) give the v4 mock-up's article grid; arranging the front page is site content. The editor stylesheet budget rises to 11 KB for these rules (2.1 KB).

### Changed
- **Logo clear space** (identity guideline): the header logo is 28px from the header's top and left edges at 1440px (was 20px) and drawn at 192px wide instead of 250px; its box keeps the old logo's height, so the header is as tall as before. Tablets and phones get proportionally more space around a slightly smaller logo (164px on phones), again without a taller header. The "Wide Logo" setting keeps its own sizes.
- **Denim `#2F557F` instead of the dark navy `#04132B`** for the footer, page header bands (also the front page's Sabbath countdown band) and the search drawer, with the Denim colour scheme. Dark text keeps `#04132B`. White on Denim is 7.7:1.
- **Section headings** on the front page (Heading blocks between the blocks, e.g. "Naujausi straipsniai kituose puslapiuose") and the card scroller's heading ("Knygos", "Naudingos nuorodos"): left-aligned, 28px at 1440px, medium weight (drawn regular with the site's Noto Sans files), dark ink, about 24px above the content. A card scroller with a "Daugiau" link also shows it at the end of the heading row in Denim with "→"; the row still ends with the "Daugiau" card. The rules are in `assets/css/brand-identity.css` (2.2 KB minified, embedded on every page after the responsive fixes).
- **Sabbath timer:** the countdown (a small label, the digits, then the city and start time) or, during the Sabbath, the verse in smaller serif with the city and end time, is one compact unit at the right end of the front page's top band, white on Denim (on a band with an image, on a dark translucent backing). Anything else in the band keeps the left part; on phones the timer goes under it, full width. The band is about 160px tall at 1440px (was about 205px with the timer): the band's own padding is the only room around the unit. The verse no longer takes ALPS's blockquote indent and italics, and uses the theme's serif (Source Serif 4, as "Noto Serif") instead of falling back to Georgia. Outside its time window the band no longer stays an empty navy strip: a band that holds only the timer takes no room. The timer's script still runs straight after its markup, so nothing below the band moves when it appears. Timer logic, settings and city picker are unchanged.

## [3.40.0]
### Added
- **Sidebar position → "Left side column, scaled like the Sabbath column"** (Appearance → ALPS Theme Settings → POSTS OPTIONS): the left side column is a seventh of the window wide, exactly as wide as the Sabbath column on the right, from 701px up. Its widgets are laid out as in a 17rem column and the whole column is zoomed to fit, so at any window width or browser zoom they look the same, only larger or smaller, like the Sabbath logo; the article between the two columns follows the zoom as usual. The column starts below the header band, as with "Left side column". Narrower screens and phones are unchanged. `assets/css/sidebar-rail-scaled.css` (0.3 KB), embedded after `sidebar-rail.css` only with this option; widget images get matching `sizes`. Uses CSS `zoom` and container units; a browser without them shows the column a seventh wide with its widgets at their usual size.

### Changed
- **Left side column (both forms): the page header title starts where the article text starts**, instead of over the side column. Headers without an image move the title in; in headers with an image the title is at the article text too and the whole image sits just before it, shown smaller when there is less room left of the title (narrow image headers, which put the title under the image, are unchanged). The media query of `sidebar-rail.css` is now added by `App\SidebarPosition` (1001px, or 701px for the scaled form).

## [3.39.0]
### Added
- **Latest Post Slider → "Teksto eilutės"** (per slider, in the block's settings): "Automatiškai" (default, as before) or 1–8 lines. With a number, each slide shows at most that many lines of text, ending in "…", and the slider no longer reserves room for longer text (14rem body, 16rem for slides without an image), so it is as tall as its tallest slide needs. When one slider per row puts the image beside the text, the image still sets the minimum height.

### Changed
- Latest Post Slider: slides of a category slider no longer repeat the category in small grey capitals above the post title (the slider's heading already names it). Latest-posts and hand-picked sliders keep it.
- Latest Post Slider: 0.75rem of space between the slider's heading and the slide image.

## [3.38.1]
### Security
- **Hero and slide links** ("Hero" link URL, column links, carousel slide URLs) no longer accept `javascript:`, `data:` or other unsafe addresses: saving one from the editor stores an empty link (also for administrators), and links already stored are passed through `esc_url()` where the hero, column, carousel and media blocks print them, so an unsafe stored address prints no link target. Before, a contributor could store a `javascript:` link on their own draft that ran script in the site's origin when a viewer clicked it. Ordinary addresses (`https://…`, `/path/`, `#anchor`, `mailto:`) are kept.
- **Password-protected posts and pages** no longer show their text outside the password form: the Latest Post Slider leaves them out (latest, category and hand-picked slides), Related Pages still lists a protected page but without its opening words, and the theme's own SEO description (used when no SEO plugin is active) is empty for them. This holds even for a visitor who has entered the password, so a cached page never carries the text.
- **Search rate limit**: the `CF-Connecting-IP` header is trusted only when the request comes from a Cloudflare address (Cloudflare's published ranges, filter `adv_search_trusted_proxies`); otherwise the connecting address is used. Before, anyone reaching the server directly could change the header on each request to get past the per-visitor limit.
- `symfony/mime` 7.4.19 → 7.4.22 (CVE-2026-45070, email header injection; a Laravel dependency shipped in the theme package).

## [3.38.0]
### Added
- **Sidebar position → "Left side column"** (Appearance → ALPS Theme Settings → POSTS OPTIONS): on screens wider than 1000px, on posts, pages and archives with a sidebar, the widgets become a column at the left edge of the window, from the bottom of the header band down to the footer, like the Sabbath column on the right. The article is centred in the rest, at most 90rem wide. The logo bar and the header band keep their full width and usual layout. The column is 17% of the window wide, 17–22rem (272px at 1440px, 326px at 1920px, 352px at 2560px), always as tall as the article or the widgets, whichever is taller, and reaches the footer on short pages too. Narrower screens and phones are unchanged; the article stays first in the HTML. `assets/css/sidebar-rail.css` (1.1 KB), embedded only when this option is chosen.

### Fixed
- Headers no longer print an empty subtitle block (a bordered, empty strip with a stray vertical line under the band, e.g. on category archives) when there is no subtitle.

## [3.37.0]
### Added
- **Sidebar position** (Appearance → ALPS Theme Settings → POSTS OPTIONS → Sidebar): Right (default, as before) or Left. With Left, on screens wider than 1000px (where the article and the sidebar sit side by side), the widget sidebar of posts, pages and archives sits on the left, so the article is between the sidebar and the Sabbath column instead of everything heavy being on the right: at 1440px the article's centre moves from 337px left of the screen centre to 132px right, at 1920px from 410px left to 137px right.
  - Only the visual order changes: the article stays first in the HTML, so phones, screen readers and search engines still get it before the widgets, and phones look the same.

### Changed
- **The page header lines up with the article** (either sidebar position, screens wider than 1000px, pages that show a sidebar): the title starts exactly where the article text starts (also on pages without an image), and the whole featured image sits over the sidebar column, its faded edge on the line between the article and the widgets. With the sidebar on the right the image follows the title; on the left it comes before it. The blurred copy fills the rest of the band; an image wider than the sidebar column is shown smaller (still whole), so such headers are lower (a 16:9 image at 1440px: 264px instead of 416px). Pages without a sidebar and narrower screens keep the previous header. `assets/css/sidebar-layout.css`, 2.1 KB embedded on every page. Whether a page shows a sidebar is set on `<body>` by the templates (class `alps-has-sidebar`), so the header's layout is fixed from the first byte and never shifts while the page loads.

### Fixed
- Posts no longer carry a stray `@isset($GLOBALS["classes"])` in the article's class list (template code left in `content-single.blade.php` since the theme was imported).

### Changed
- **Requires PHP 8.4** (was 8.3): `style.css` "Requires PHP", `composer.json` (`php` and `config.platform.php`) and the README. The sites run on the production server's PHP 8.4, so WordPress now refuses to install the theme on older PHP instead of the theme claiming support for a version nothing tests.
- CI tests PHP 8.4 only: the PHP validation and Playground runs no longer repeat on 8.3, and the PHP compatibility sniff checks 8.4.

## [3.36.0]
### Added
- **Author profiles** (off until turned on in Appearance → ALPS Theme Settings → AUTHORS). Posts and pages are credited to authors, a list of names, instead of user accounts, so old accounts can be deleted without changing who a post is credited to. See `docs/authors.md`.
  - **Posts → Authors** (editors and administrators): add, edit (name, URL slug, bio, photo, website, Facebook, optional linked account), delete (the posts go to an author you choose) and merge duplicates.
  - **Author panel in the editor**: choose one or more authors in order, or add a new one on the spot (editors and administrators; an existing author with the same name is offered instead of a duplicate). Contributors choose from the list. A new post starts with its account's author; the pre-publish panel warns when none is chosen. A post published with no author (also through REST, e.g. WPBridge) gets its account's author, else the default author "Adventistai". The post list gets an author filter and an Authors column.
  - **Author pages** at `/autorius/<slug>/` (photo, bio, links, posts; paged normally; the photo and bio also show before the first post). `/author/<login>/`, its feed and `?author=N` redirect there (301) or give 404, never revealing a login.
  - A post with no author shows the default author, or no name, never the account. Authors can't be deleted through REST (that would skip reassigning their posts); the default author setting follows merges and is cleared if its author is deleted.
  - Visitors see the authors everywhere the account showed: the author name and link, RSS `dc:creator`, oEmbed, the Author Box widget and Yoast SEO's author meta, Slack data, schema `Person` (from the author; the account's Person and Gravatar are removed) and sitemaps (no user sitemap; an author sitemap). An optional byline under post titles (off).
  - **Hide user accounts** (on by default): `/wp-json/wp/v2/users` answers 401 to visitors who are not logged in, the core users sitemap is off, comment classes don't name accounts.
  - **WP-CLI**: `wp alps authors migrate [--dry-run]` makes an author from each account that wrote posts and credits its posts (idempotent; the default author "Adventistai" is reused, not duplicated; near-duplicate names are reported), `verify`, `list`, and `holder-account`, which creates the locked "Redakcija" account (no role, no login with a password or an application password, no password reset) to hold deleted accounts' posts. Deleting an account first gives its posts the account's author.
- Tests: `tests/authors/run.py` (Playground, in CI), `tests/authors/e2e.py` (Playground with Yoast SEO and Playwright), and the Playground smoke test turns author profiles on and loads an author page and old `/author/` addresses.

### Changed
- The editor bundle's size budget is 36 KB (was 30 KB) for the Author panel; it loads only in the block editor.

## [3.35.3]
### Fixed
- Archive and category pages with no posts (an empty tag, for example) no longer log `Attempt to read property "ID" on null` from `TemplateHelpers::getRootPostData()` when no posts page is set. The header fields are read exactly as before; pages look the same.
- The Playground smoke test now uses a static front page with no posts page, like adventistai.lt, and also loads an empty tag archive and a category archive with posts.

## [3.35.2]
### Fixed
- A YouTube video that already sits in a responsive box (the WP Gallery Page video panel, a block-editor embed) is no longer loaded twice. The theme's FitVids moved every video into its own wrapper after the page loaded, and moving an iframe makes the browser load it again; on dievozodis.lt the homepage playlist was loaded twice, about 450 KB of extra YouTube files and a second player start-up. FitVids now skips iframes that are already absolutely positioned; other videos are wrapped as before.

## [3.35.1]
### Fixed
- Pages without a post (a 404, including requests for upload files that no longer exist) no longer log four PHP warnings each (`Undefined variable $post` and `Attempt to read property "ID" on null`): the main layout reads its `_remove_spacing` and `_wp_page_template` values only when there is a post. Pages look the same as before.
- The Playground smoke test also loads a missing page, expects a 404, and fails on warnings from the compiled Blade views.

## [3.35.0]
### Added
- **Appearance → ALPS Theme Settings → Images** has settings for the uploaded originals WordPress keeps next to the smaller copies of a large image:
  - **Keep the uploaded originals** (on by default, as before). Off: a new upload's original is deleted by a clean-up a few minutes after the upload, and the originals kept so far by the next scheduled clean-up.
  - **Keep them for (days)**: 1–365, 7 by default (as before). A change also applies to the originals already kept, counted from when each was kept.
- **A list of the kept originals**, linked from the Images tab: thumbnail, title, original file name, size on disk, kept since and deletion date, 50 per page, with the total count and size. **Delete original now** and **Delete all now** delete before the due date through the same safety checks as the scheduled clean-up; originals a check refuses are kept and named in the notice. Both ask first; **Delete all now** works in batches of 50 and shows the totals at the end.
- The scheduled clean-up only ever moves due dates later and waits while the settings are being saved, so it cannot delete originals early by reading the settings halfway through a save. Saving the settings, or opening the list, applies a shorter period. When more than 50 originals are due, the clean-up goes on a few minutes later until they are done.
- The two settings are stored in the same row format as the other theme settings; `tests/fields/run.py compare` checks them against Carbon Fields too.

## [3.34.1]
### Changed
- Smaller image downloads (Lighthouse on 3.34.0: 41 images, 1.78 MB before the Largest Contentful Paint on desktop):
  - **Latest Post Slider**: slide images keep only the theme's own `sizes`, without the `auto` WordPress adds to lazy images. `auto` stands for the image's layout width, which for a portrait slide is the whole frame, and the high-priority preload copied it as well, so Chrome fetched the 1200px file for a 308px slide; the preload and the slide now choose the same file.
  - **Side column and footer widgets**: images in image widgets and in block widgets get a `sizes` for the width the area is drawn at (`App\SidebarImages`; about 365px in the side column on a 1350px screen) instead of WordPress's full-width default, never wider than the image itself. The side column's inner padding is taken off, and widgets under a post share the article's width when a side column is shown beside it (`SidebarImages::single()`, called by the single post template). Sizes set on purpose and the widget areas above the content are left alone. The AVIF `<source>` now always takes the `<img>`'s sizes (an image widget with a custom size used to get full-width sizes there).
  - **Card scroller** (`alps/card-scroller`): covers past the first screen-width of the track (from the 7th cover, the 8th logo) wait until the track is scrolled (also with its arrows or by dragging) or the block is hovered, touched or focused, then the covers within one more track-width load. Before, all covers were fetched as soon as the block came near. A wide block shows nine covers at once. Without JavaScript a `<noscript>` copy of each waiting cover shows instead. The slider's helper and restore script are shared for this: `LatestPostSlider::deferImage()`, `deferScript()`, `printDeferScript()` and `BLANK` moved to `App\DeferredImages` (`defer()`, `script()`, `printScript()`, `BLANK`; `assets/js/slider-images.js`); the slider behaves as before.
  - Slide images, and covers waiting for their file, no longer get `auto` back in their `sizes` when the block is placed in post content (WordPress adds it again after the block has rendered).

## [3.34.0]
### Added
- **Appearance → ALPS Theme Settings → Sabbath Timer**, a new tab for the Sabbath timer at the top of the front page:
  - **Hide the Sabbath timer** turns it off. The front page then shows its normal page header (title), and the timer's markup, script and styles are left out.
  - **Sabbath verses**: a list of verses (text and reference) shown during the Sabbath. The browser picks one at random on each visit, so a cached front page still rotates them. Without entries the timer shows Exodus 20:8 as before.
- The new settings are stored in the same row format as the other theme settings; `tests/fields/run.py compare` checks them against Carbon Fields too.

## [3.33.0]
### Changed
- Carbon Fields is no longer part of the theme. Its three jobs are done with WordPress's own APIs, and **every value is stored exactly as Carbon Fields stored it**, so nothing is migrated and an older theme version reads the same settings (`App\Fields\Store`; `tests/fields/run.py compare` checks about 1,880 reads and writes against Carbon Fields 3.6.11 itself).
  - **Appearance → ALPS Theme Settings** is a native settings page (`App\Fields\SettingsPage`) with the same address, tabs, fields and labels. It also works without JavaScript.
  - **Post and page fields** (header, hero, banner, related pages, sidebar and featured-image switches) are panels in the block editor's sidebar (`App\Fields\PostPanels`, `resources/scripts/field-panels.js`) instead of boxes below the editor. They cover every post type that uses the block editor, including calendar events. Six boxes tied to page templates that no longer exist are gone (their stored values stay in place).
  - **The four ALPS widgets** are WordPress widgets (`app/Widgets/`) that keep their IDs, CSS classes and settings.
- The block editor's colour palette follows the theme colour through WordPress's `wp_theme_json_data_theme` filter (`App\ThemePalette`); `theme.json` is no longer rewritten on every request.
- Smaller download: the release ZIP is about 1.3 MB smaller. CI fails if Carbon Fields code comes back into the theme (`scripts/check-no-carbon-fields.mjs`).

### Fixed
- Every ALPS widget shows. Carbon Fields loaded each widget's template only once per page, so a second widget of the same kind stayed empty.
- Related Stories lists other posts of the category, not the post being viewed, and a story with a picture no longer repeats the excerpt of the text-only story before it.
- The footer shows the description saved by an older theme version ("Adventistai.lt yra oficialus …") instead of the default sentence. The Settings page offers it as the first Footer Description entry; saving the settings once stores it there.
- Post titles in the editor's related-pages list show `&` and quotes as characters, not as `&amp;` or `&#8217;`.

## [3.32.9]
### Changed
- Smaller pages: the stylesheets printed inside each page are minified. The theme's responsive zoom fixes (7.1 → 3.3 KB), Sabbath timer styles (6.2 → 5.1 KB, front page) and search styles (5.2 → 4.4 KB) are embedded from minified copies (`scripts/minify-assets.mjs`; the readable files under `SCRIPT_DEBUG`). Plugin stylesheets the theme embeds (cookie banner, calendar lightbox and tooltips, book showcase, YouTube player, …) are embedded from minified copies kept in `wp-content/cache/adventistai/css/`. Only comments and extra whitespace are removed; the theme's Clear cache also removes these copies. On the homepage this is about 5 KB less compressed HTML.

## [3.32.8]
### Fixed
- Pages cached before a theme update no longer lose their scripts. Each build gives the theme's scripts and styles new file names and used to delete the old files, but Cloudflare keeps cached pages (the homepage for hours) that still point to them. After 3.32.7 the cached homepage requested `app.f500e6.js`, got a 404 page instead of JavaScript, and its sliders stopped working. `scripts/build.mjs` now keeps the files of the last five different committed builds in `public/`, listed in `public/previous-assets.json`. This release restores the files from 3.32.0–3.32.6. Purging the Cloudflare cache after an update is still the way to show the new version at once.

## [3.32.7]
### Changed
- The theme's scripts and styles in `public/` are built by `scripts/build.mjs` (esbuild and Lightning CSS) instead of bud, Tailwind and PostCSS. The CSS gives every selector the same values as before; only browser prefixes and equivalent spellings differ. The front-end and editor scripts no longer need webpack's runtime, which Acorn printed inline before the theme script (1.2 KB). Front-end script 2.6 KB (was 3.1 KB plus the runtime). Editor block code uses WordPress's `wp.element` instead of bundling React's JSX runtime.
- Tailwind's last output (its reset and the utility classes the theme had) is kept as plain CSS in `resources/styles/tailwind-frozen.css`, so pages look the same. Tailwind is no longer installed: a new utility class needs hand-written CSS.
- Build tooling: `npm ci` installs about 25 packages instead of about 945, and `npm audit` reports no vulnerabilities (all 33 previous findings came from braces, which has no fixed release, through bud and Tailwind). The npm overrides and the braces audit exception are gone. `npm run dev` (bud's dev server) is removed.

## [3.32.6]
### Changed
- Latest Post Slider: hidden slides no longer download their image with the page. Slides fade in place, so `loading="lazy"` still fetched every slide of a slider near the first screen (about 0.6 MB on the front page before anything was shown, which Lighthouse's slow-4G simulation counted towards the mobile LCP). Their `src`/`srcset` move to `data-alps-src`/`data-alps-srcset` (`LatestPostSlider::deferImage()`), with a 1×1 transparent placeholder; feeds, REST responses (and so the editor preview) and wp-admin keep the real files. `assets/js/slider-images.js` (embedded minified, 1.4 KB, only when a slide was deferred) restores the active slide and its two neighbours once the slider is within 600px of the screen, again on every slide change (arrows, dots, swipes, autoplay), and the whole slider on the first hover, touch or focus, so a dot jump to any slide has its image; it disconnects once every slide is restored. CI runs `node --check` on it, and `tests/scripts/run.php` checks it keeps to the slider script's selectors.
- Latest Post Slider: no slide image is `loading="eager"` any more. The first row's largest first image was eager on every screen, although on phones the slider sits below the first screen; wide screens still fetch it early through the existing `(min-width: 1001px)` preload in `<head>`.
- Side-column and footer widget images (`dynamic_sidebar()`: image widgets and images in block widgets) are always `loading="lazy"` (`App\SidebarImages`), decided through `pre_wp_get_loading_optimization_attributes` so they neither take the page's one `fetchpriority="high"` nor count towards the images WordPress keeps eager. WordPress counted them as above the fold because the side column is printed before the article ends, but on phones it comes after the whole article. The widget areas above the content (`section-page-top`, `category-top`) are left to WordPress.

## [3.32.5]
### Changed
- The Source Serif ("Noto Serif", 56 KB) preload carries `media="(min-width: 501px)"`: the primary navigation that uses it shows from 501px, and on phones it competed with the main stylesheet and Noto Sans for bandwidth before the first paint.
- The cookie banner's and settings window's paragraphs use Noto Sans, like their titles, instead of ALPS's serif paragraph face. On a first visit the banner text was a serif LCP candidate that re-rendered when the font arrived.

## [3.32.4]
### Changed
- Section titles typed as Heading blocks on the front page ("Vaizdo įrašai", "Naujausi straipsniai kituose puslapiuose") use Noto Sans, like the block titles around them (card scroller, sliders, external posts). Headings inside articles and other pages keep Noto Serif.
- Block titles share one style, whichever plugin prints them: post sliders, YouTube channel, external posts, WP YouTube playlists, sidebar widget headings and image-widget titles. Noto Sans 600, 1.1rem on phones rising to 1.2rem, line height 1.25, `#04132b`, no capitals or letter spacing. Linked titles (and the card scroller's and front-page section titles' links) have no underline. Before, they ranged from 15.2 px regular underlined to 28 px grey and 20 px bold capitals.

## [3.32.3]
### Changed
- The theme links a trimmed copy of the ALPS stylesheet, `main-denim.used.css` (118 KB, 15.5 KB gzipped, was 200 KB / 26.5 KB). It leaves out only the rules that need an ALPS class the site never produces. `scripts/collect-alps-classes.mjs` lists the used classes in `scripts/alps-used-classes.txt` from the theme's PHP, Blade and JS, the ALPS Gutenberg Blocks source, and saved live pages and plugin scripts. `scripts/trim-alps-css.mjs` writes the copy, and CI checks that it is up to date. The full file is still loaded under `SCRIPT_DEBUG`, when the copy is missing, or when the `adventistai_trimmed_alps_css` filter returns false. If an editor starts using a new ALPS class, add it to the list and run the trim script.

## [3.32.2]
### Changed
- The Latest Post Slider's high-priority image preload (wide screens) is printed in `<head>`, right after the main stylesheet and font preloads. It was printed next to the slide, about 290 KB into the front page's HTML, so on desktop the Largest Contentful Paint image (a slide) still started about 1.6 s into a local Lighthouse run. Blade renders the page content before the layout's `wp_head()`, so the slider keeps the link for `wp_head` (priority 2), and prints it next to the slide only when `<head>` has already been sent.

## [3.32.1]
### Changed

- Use the same fitted image, blurred backdrop and automatic title contrast for the older featured-image header layout choices. Preserve their excerpt, date and image caption.
- Show the post's primary category in smaller text directly below the title; fall back to the first category. Pages do not acquire a category label.

## [3.32.0]
### Changed
- Page and post headers with a featured (or header) image are smaller and fit the column. They were sized to the image's shape and capped at 85% of the window height, which made them about as tall as the window on wide screens, left a white gap beside them (the cap shrank the width too) and did not change with browser zoom.
  - **Layout:** the whole image at its own shape on the left, at most 26rem high (34rem for the "page header" hero layout) and at most 60% of the window, so it now follows browser zoom. The rest of the band is a blurred copy of the same image (the same file, no extra download) with the title on it; the image's edge fades into it. When the header is narrower than 42rem the title goes under the image, and a tall image is kept to 20rem (50% of the window).
  - **Readable title, chosen per image:** `App\HeaderTone` reduces the image to 24 px, then picks white or dark text and the lightest dimming layer under it that gives at least 4.5:1 contrast for all but the brightest (or darkest) tenth of those pixels (large titles need 3:1). White text is kept unless dark text needs clearly less dimming. The result is stored on the attachment (`_alps_header_tone`) and recomputed when its file changes; it reads the JPEG fallback, the small AVIF or the attachment, and falls back to white text on 55% dimming if the file cannot be read.
  - The header's CSS (`assets/css/page-hero.css`, 1.6 KB minified) is embedded only on pages that show such a header. The front page's header (Sabbath timer) and pages without an image are unchanged; the Header block keeps its previous behaviour.

## [3.31.2]
### Fixed
- Sabbath timer: the city list was cut off and covered on phones. It opened inside the page header, which clips its overflow and sits in a stacking context below the content after it (the search button and its underline painted over the list). It now opens in the browser's top layer (`popover="manual"`) and is placed under its button with fixed coordinates, inside the viewport: under the button's left edge on phones, right-aligned on wider screens as before, upwards when there is little room below. The list's height follows the space available, and it follows the button when the page scrolls. Keyboard use, Escape and clicking outside work as before. Browsers without the Popover API keep the previous placement.

## [3.31.1]
### Changed
- Faster first paint on phones (PageSpeed mobile: render-blocking requests, LCP request discovery, document size).
  - **Fewer stylesheet requests:** `App\InlineStyles` now embeds local stylesheets up to 26 KB (was 12 KB), up to 150 KB per page (was 90 KB). The theme's `app.css` (17 KB) and site overrides (13 KB) and the calendar's front-page `magenda.min.css` (24 KB) were separate render-blocking requests. Only the ALPS main stylesheet (200 KB) stays linked and cacheable.
  - **The ALPS stylesheet is announced first:** its `<link>` comes after about 90 KB of embedded styles, so a `<link rel="preload" as="style">` for the same URL is now printed at the top of `<head>`.
  - **Latest Post Slider:** the first row's largest image gets high priority on screens over 1000 px only, through a preload limited to `(min-width: 1001px)` that repeats the image's AVIF `srcset` and `sizes`; the image itself says `fetchpriority="auto"`. On phones the slider sits below other content, and its 139 KB image took bandwidth from the real LCP image there.
  - **Sabbath timer:** the page no longer embeds seven weeks of sunset times for 20 cities (16 KB of JSON). `sabbath-timer.js` calculates each city's Friday and Saturday sunsets from its coordinates with the same formula the PHP used; the payload is the city list (1.4 KB). `tests/sabbath/sunsets.cjs` checks the calculation against the PHP results for six cities over a year, to the second, including both daylight-saving changes. Times are worked out from the visitor's clock, so a cached page never runs out of dates.
  - **Minified copies:** `scripts/minify-assets.mjs` (was `minify-site-overrides.mjs`) also writes `card-scroller.min.css` (7.7 KB from 9.9 KB) and `sabbath-timer.min.js` (6.5 KB from 14 KB), which the theme loads or embeds; the readable files are used under `SCRIPT_DEBUG` or when a copy is missing. CI fails when a copy is out of date.

## [3.31.0]
### Added
- Appearance → ALPS Theme Settings → **Images**: AVIF quality (20–95, default 82, the WordPress default), the full image's longest side (320–1920 px) and the small image's (64–768 px) for new uploads. An empty field keeps the default. The tab shows the values in use. While the WP Cleanup plugin is active with an ALPS-compatible policy, its settings are used instead, as before, and the tab says so; WP Cleanup 0.12.0 has the same AVIF quality setting.
- The AVIF quality is applied through `wp_editor_set_quality`. WordPress resets the quality when it converts a JPEG or PNG to AVIF, so a quality set on the editor beforehand would be lost. It covers the full AVIF, the `alps-small` size and AVIF edits. The quality is recorded in the upload's `_wpcu_image_outputs` policy, so WP Cleanup can tell which images were made with another value.

## [3.30.11]
### Changed
- Fewer render-blocking scripts (PageSpeed "Render-blocking requests").
  - **jQuery and jQuery Migrate:** on the front page, for visitors who are not logged in, they move from `<head>` to the footer with the `defer` strategy (`App\ScriptLoading`). Together they were about 37 KiB and 480 ms of blocking. WordPress still decides when the page is printed. A head script that needs jQuery brings it back into `<head>`, and a blocking footer script that needs it keeps it blocking. The ALPS script now uses `defer` instead of `async` on those pages, so it runs after jQuery. The front page prints no inline script that uses jQuery. Other pages are unchanged. The `adventistai_defer_jquery` filter turns this on or off.
  - **Book showcase:** its popup script (`knygos-front`, from a plugin outside this theme) only adds click and Escape listeners on `document`, so it is now deferred.
- Latest Post Slider: in the page's first slider block, the first image of every slider in the first row now loads at once. Before, only the first slider's did, so in a two-column block the second slider's 16:9 image, which was the desktop LCP, loaded lazily. The image drawn largest gets `fetchpriority="high"`; the others get `auto`. WordPress used to give "high" to the first eager image, which was a portrait drawn at 42 % of its frame.

### Fixed
- Forced reflow in `head-script.min.js` (PageSpeed, 80 ms). Modernizr's `touchevents` test injected an `@media (touch-enabled)` probe and read `offsetTop` (and `offsetHeight`) on browsers without `ontouchstart`. No current browser supports that media feature, so the result was always "no touch". The test now returns that result directly, and the script reads no layout. The feature classes on `<html>` are unchanged.

## [3.30.10]
### Fixed
- Small plugin stylesheets are inlined again. WordPress runs `wp_enqueue_scripts` on `wp_head` priority 1, after the theme's marking pass (priority 0) and just before it inlines (also priority 1), so stylesheets plugins enqueue there stayed separate render-blocking requests (on adventistai.lt: Bible, calendar, cookie banner, book showcase and external posts, 1.7–4 KB each). They are now marked once every `wp_enqueue_scripts` callback has run.
- Desktop layout shift (PageSpeed CLS 0.13): the Sabbath rail is the last element of the page, so on a slow connection the browser painted the content at full width first and then narrowed it when the rail arrived, moving the sidebar (left 828 → 709 px, width 507 → 435 px at 1350 px) and the menu. A placeholder now holds the rail's seventh until the rail exists (`:has()`, inside `@supports`), and follows the "hide the Sabbath column" settings.

### Changed
- Latest Post Slider images get a `sizes` value that matches how wide they are drawn: the frame (at most 100vw minus padding on phones, about 560 px for one column, 840 px shared by the columns on wide screens), scaled down for portrait images that are fitted inside a 16:9 frame. Browsers downloaded the full file (743–1,000 px) for 160–400 px frames; a portrait cover in a two-column slider now asks for about 177 px.

## [3.30.9]
### Fixed
- Stacked Gutenberg Columns stay aligned: at 781 px and below, where WordPress stacks columns, the theme's 1.25em left gutter on every column after the first is cleared, so all columns start at the same left edge. Columns set not to stack on mobile keep it.
- Article and sidebar stay aligned when the sidebar moves below the article: ALPS added a one-seventh viewport left offset at 701–900 px (about 140 px at 850 px); the stacked layout (up to 1000 px) now clears it, so content keeps the normal ~16–19 px inset. Desktop layout is unchanged.

### Changed
- Workflows: the version comments on the pinned `shivammathur/setup-php` commit now say 2.37.2 (the tag that commit is), clearing the workflow security audit's version-mismatch finding. Pins and behaviour are unchanged.

## [3.30.8]
### Changed
- Header logo: the SVG `<img>` gets its width and height (from the attachment metadata, or the SVG's own size/viewBox, cached) plus `fetchpriority="high"`. It is the largest element on phones (PageSpeed's LCP element); its rendered size is unchanged (checked at 280 and 1280 px). The footer logo gets its size and lazy loading.
- Small stylesheets that plugins enqueue during `wp_footer` (the calendar's, the Bible popups') are now inlined too: one more inlining pass runs right before WordPress prints late styles.

### Added
- Security headers on public pages: `X-Frame-Options: SAMEORIGIN` and `Content-Security-Policy: frame-ancestors 'self'` (no framing by other sites) and `Cross-Origin-Opener-Policy: same-origin-allow-popups`. The CSP holds only the frame rule. Filter `adventistai_security_headers` to change them (e.g. to let a partner site frame pages).

## [3.30.7]
### Changed
- `site-overrides.css` is loaded as the minified `site-overrides.min.css` (13 KB instead of 32 KB, 2.9 KB instead of 9 KB compressed), built with lightningcss by `scripts/minify-site-overrides.mjs`; CI fails when it is out of date. Under `SCRIPT_DEBUG`, or when the copy is missing, the readable file is used.

### Fixed
- Footer links ("Privatumo politika", "Slapukų nustatymai", …) are at least 24 px high, so they are no longer too small and too close together for touch (WCAG 2.5.8, flagged by PageSpeed).

## [3.30.6]
### Added
- Theme cache: Acorn's compiled templates (`wp-content/cache/acorn/framework/views`) are cleared automatically the first time a new theme version runs, so an update no longer needs a manual cache clear. For a manual clear there is **Clear theme cache** in the admin bar and in Appearance → ALPS Theme Settings → Cache (administrators). Acorn's package/service manifests are left alone: deleting `services.php` stopped the theme from booting in a test.

### Changed
- Small stylesheets (12 KB or less, local, for all media) are printed inside the page instead of linked, up to 90 KB per page, using WordPress' own inlining. In this theme every plugin and block stylesheet ends up in `<head>`, so each was a separate request blocking the first paint (about a dozen on the front page). The theme's main stylesheets and the calendar's stay linked and cacheable.
- The front-end app bundle loads with `defer` (PR #79).

## [3.30.5]
### Fixed
- Facebook and other link previews show the post image again when Yoast SEO is active. Yoast skips AVIF images, so posts with an AVIF featured image had no `og:image`; the theme now gives Yoast the JPEG fallback (of the Yoast social image, or else the featured image) when Yoast found no usable image. An image Yoast can use is left alone.

## [3.30.4]
### Changed
- Latest-post sliders have fewer lines: no rule under the heading, no underline border on the heading link or above the dots, no focus box after a mouse click; the frame is lighter.
- A slider shown one per row puts its image beside the text (40% of the width) once it is at least 560px wide, instead of a full-width image above the text.
- Card scroller: the "Daugiau" card is neutral grey, fading in from the row; the end-of-row arrow matches the other arrows; the cards keep their light frame (site-overrides.css had replaced it with a blue underline).

## [3.30.3]
### Added
- Card scroller: at the end of the row, the next arrow becomes a blue "go to" arrow (→) that opens the Daugiau link, or the heading's link when that is empty. A Daugiau link works without a label too (no extra card).

## [3.30.2]
### Fixed
- Card scroller arrows: the ALPS colour stylesheets' button style showed as a coloured, rounded block behind each arrow. The arrows now show only a light white fade and the round arrow button.

## [3.30.1]
### Fixed
- Hand-written images in page content (for example the front page's book and logo snippets) get their attachment's width, height, srcset and sizes, so WordPress lazy-loads them instead of downloading every one at full size when the page opens.
- Only the page's first latest-post slider loads its first image eagerly; the others load lazily.
- Card scroller (Kortelių slankiklis): in the editor the cards wrap, so the "Pridėti kortelę" button stays reachable with many cards. Cards without a link are shown as plain cards instead of being dropped, so the block no longer renders empty. The block has an inserter preview.

## [3.30.0]
### Changed
- Upgrade Roots Acorn from 3.3 (Laravel 9, end of life since February 2024) to 6.3 (Laravel 13), and boot it with `Application::configure()->boot()` instead of the deprecated `bootloader()`.
- Require PHP 8.3 or later (Acorn 6 needs it). Production runs PHP 8.4.
- Require our ALPS Gutenberg Blocks fork (3.0.0) through TGMPA instead of upstream's package.
- Make the GitHub token for theme updates and the release selector optional.
### Upgrade notes
- Clear Acorn's compiled view cache after updating (`wp acorn optimize:clear`, or delete `wp-content/cache/acorn`).

## [3.28.1]
### Added
- Generate lightweight SEO defaults for titles, descriptions, canonical URLs, social metadata, and structured breadcrumbs without requiring per-post SEO fields.
- Add safe reusable content helpers for multilingual excerpts, category resolution, and responsive content images.
### Fixed
- Prevent empty category links and unsafe text output in post feeds, related stories, and latest-post sliders.
- Improve breadcrumb fallbacks and remove stray visible text from media blocks.

## [3.25.5]
### Added
- Slider category headings link to category archives, with an optional custom URL.
- Reorder slider modules by dragging or using up/down buttons.
### Fixed
- Display quotation marks correctly and use Lithuanian public slider labels.
- Remove empty featured-image placeholders and keep autoplay paused during hover or focus.
- Prevent duplicate slider timers and keyboard focus on inactive slides.

## [3.25.0]
### Added
- Convert the latest post slider into an insertable Gutenberg block for posts and pages, with independent slider sources, layout controls, custom headings, autoplay, and indicator navigation.

## [3.24.0]
### Added
- Add configurable latest post slider modules for pages, with category or selected post/page sources, autoplay, indicator navigation, image cards, and responsive one-to-four-column layouts.

## [3.15.3.8]
### Fix
- Show larger banner as 50/50 hero with large image and text. [#819](https://github.com/adventistchurch/alps-wordpress/issues/819)

## [3.15.3.7]
### Fix
- Fix PHP Errors in client servers. [#811](https://github.com/adventistchurch/alps-wordpress/issues/811)
- Widget Lock can't be unlocked. [#813](https://github.com/adventistchurch/alps-wordpress/issues/813)

### Update
- Disable Hero Overlay Fade. [#814](https://github.com/adventistchurch/alps-wordpress/issues/814)

## [3.15.3.6]
### Fix
- Fix PHP Errors in client servers. [#811](https://github.com/adventistchurch/alps-wordpress/issues/811)

## [3.15.3.5]
### Fix
- Fix security issues. [#809](https://github.com/adventistchurch/alps-wordpress/pull/809)
- Fix low security issues. [#810](https://github.com/adventistchurch/alps-wordpress/pull/810)

## [3.15.3.4]
### Fix
- Fix security issues. [#808](https://github.com/adventistchurch/alps-wordpress/pull/808)

## [3.15.3.3]
### Fix
- Rollback changes from 3.15.3.1 and 3.15.3.2 versions and update styles for embed YouTube Player. [#807](https://github.com/adventistchurch/alps-wordpress/pull/807)

## [3.15.3.2]
### Fix
- Fix broke Page Template Builder from 3.15.3.1 version. [#806](https://github.com/adventistchurch/alps-wordpress/pull/806)  

## [3.15.3.1]
### Fix
- Fix Page Template. [#805](https://github.com/adventistchurch/alps-wordpress/pull/805)

## [3.15.3.0]
### Update
- Increase WP version support for the theme [#801](https://github.com/adventistchurch/alps-wordpress/pull/801);
- Add Basic support for Sermon Manager plugin [#746](https://github.com/adventistchurch/alps-wordpress/issues/746);
- Menu toggle missing on some breakpoints [#800](https://github.com/adventistchurch/alps-wordpress/issues/800);
- Add ALPS video guide and update documentation [#803](https://github.com/adventistchurch/alps-wordpress/pull/803);
- Cropping Instructions [#777](https://github.com/adventistchurch/alps-wordpress/issues/777).

## [3.15.2.9]
### Fix
- Security alert from Wordfence. [#785](https://github.com/adventistchurch/alps-wordpress/issues/785)

### Update
- hero_carousel - increase more slides from 6 to 9. [#792](https://github.com/adventistchurch/alps-wordpress/issues/792)
- WordPress Image Compression Quality. [#779](https://github.com/adventistchurch/alps-wordpress/issues/779)

## [3.15.2.8]
### Update
- German language support for Gutenberg Blocks. [#549](https://github.com/adventistchurch/alps-wordpress/issues/549)
- Update dependencies for Security WordFence issue. [#785](https://github.com/adventistchurch/alps-wordpress/issues/785)

## [3.15.2.7]
### Fix
- Fix _wp.pagebuilders.scss

## [3.15.2.6]
### Update
- Access to remote assets;
- PHP errors.[#766](https://github.com/adventistchurch/alps-wordpress/issues/766);
- Conflict with Google Maps API.[#598](https://github.com/adventistchurch/alps/issues/598);
- Updates to 50/50 header and block editor css. [#760](https://github.com/adventistchurch/alps-wordpress/issues/760).

## [3.15.2.5]
### Update
- Update dependencies.

## [3.15.2.4]
### Update
- Make assets available remotely.

## [3.15.2.3]
### Update
- Update PROD workflow: add latest parameter.

## [3.15.2.2]
### Update
- Update DRAFT workflow.

## [3.15.2.1]
### Update
- Update workflow.

## [3.15.2.0]
### Update
- Update: split draft and PROD workflows.[#756](https://github.com/adventistchurch/alps-wordpress/pull/756)

## [3.15.1.9]
### Update
- Update publish workflow.[#751](https://github.com/adventistchurch/alps-wordpress/pull/751)

## [3.15.1.8]
### Update
- Added Primary Navigation Menu supporting 3rd level.[#745](https://github.com/adventistchurch/alps-wordpress/pull/745);

## [3.15.1.7]
### Update
- Added lodash.js dependency to carbon fields initialization (WP 6.4+)[#737](https://github.com/adventistchurch/alps-wordpress/pull/737);
- Add page subtitle [#723](https://github.com/adventistchurch/alps-wordpress/issues/723);

## [3.15.1.5]
### Update
- Make general link for getting latest version of theme [#723](https://github.com/adventistchurch/alps-wordpress/issues/723);
- Add labels to the theme description;

### Fix
- Missing style for input with autofill.


## [3.15.1.4]
### Fix
- Add "Enable Auto-updates" [#693](https://github.com/adventistchurch/alps-wordpress/issues/693)

### Update
- Update content-page-full-width.blade.php [#630](https://github.com/adventistchurch/alps-wordpress/pull/630)
- Support new version WP and increase PHP version [#718](https://github.com/adventistchurch/alps-wordpress/issues/718)

## [3.15.1.2]
### Update
- Update ALPS Theme settings design for supporting footer localizatinon [#627](https://github.com/adventistchurch/alps-wordpress/issues/627);
- Supporting Wide logo functionality [#670](https://github.com/adventistchurch/alps-wordpress/issues/670).

## [3.15.0.1]
### Update
- Update theme BUD version from 5 to 6 [#697](https://github.com/adventistchurch/alps-wordpress/issues/697)
- Move ALPS styles for storing inside theme (GDPR issue) [#682](https://github.com/adventistchurch/alps-wordpress/issues/682)
- New required plugins were added in ALPS: Spectra, Stackable, RankMath. [#699](https://github.com/adventistchurch/alps-wordpress/issues/699)
- Update global css styles file for button o-button-toggle class.
- Changes to allow WP theme to control logo color [#702](https://github.com/adventistchurch/alps-wordpress/pull/702)
- Changes to provide additional logo options in theme settings [#701](https://github.com/adventistchurch/alps-wordpress/pull/701)
- Add docs folder for getting developers information about branching strategy.

## [3.14.4.3]
### Fix
- Prevent space between city and comma in footer addresses [#676](https://github.com/adventistchurch/alps-wordpress/pull/676);
- Webpack updates, bug report, assign examples [#696](https://github.com/adventistchurch/alps-wordpress/pull/696).
- Fixes for undefined variable warnings and mods to post-options.php to provide default header settings for pages and posts. Was included a step to update old header format settings to the new values. [#695](https://github.com/adventistchurch/alps-wordpress/pull/695)

## [3.14.4.2]
### Fix
- Fix WPML Logo [#688](https://github.com/adventistchurch/alps-wordpress/issues/688)

## [3.14.4.1]
### Fix
- Added option to remove content spacing (page builder support)
- Added option to remove template and page header (page builder support)
- Added full color theme palette support via manipulation of theme.json based on theme options (page builder support)
- Editor css dynamically applied to add or remove margins based on selected template (theme builder support)
- Added additional template header and page header options
- Merged header settings/options for pages and posts so all options are available to both

## [3.14.3.6]
### Fix
Request [#658](https://github.com/adventistchurch/alps-wordpress/issues/658)
- Add prebuilding menus;
- installing required plugins (Guthenberg, SVG);
- WPML support;
- settings for Carbon Fields plugin, if it not installed yet;
- ALPS Gutenberg Blocks filter.
- Add NAD logo functionality.

Request [#664](https://github.com/adventistchurch/alps-wordpress/issues/664)
- Move all default menus creation to default.php file;
- Move Required plugins installation to default.php file.

Request [#661](https://github.com/adventistchurch/alps-wordpress/issues/661)
- Add left margin for content in Gutenberg Editor.

Request [#662](https://github.com/adventistchurch/alps-wordpress/issues/662)
- Remove pklist functionality for new Version of ALPS.

## [3.14.3.1]
### Fix
- Fix html structure for SEO. - [#671](https://github.com/adventistchurch/alps-wordpress/issues/671).

## [3.14.3.0]
### Fix
- Animation support for "Related Pages" preview (.GIF) - [#633](https://github.com/adventistchurch/alps-wordpress/issues/633).

## [3.14.2.4]
### Fix
- Clean Release.

## [3.14.2.2]
### Fix
- Fix support WP 6.2.
- Update theme .json file, add 'requires' field. 
- Update auto updater for theme.

## [3.14.2.1]
### Fix
- Pipeline fix.

## [3.14.2.0]
### Update
- Add supporting child theme (AORG).
- Support WP 6.2 version.

## [3.14.1]
### Update
- Update assets folder.
- Fix WordPress favicon instead of church's logo

## [3.14.0]
### Update
- Support php 8.0 and higher.
- Support WordPress 6.1 and higher.
- Migrate theme to Sage version 10.
- Migrate Carbon fields to the new version.
- Remove Kernel Scripts.
- Migrate from webpack to bud.
- Update Composer libraries.

## [3.13.3]
### Fixed
- Update css styles for current build.
-
## [3.13.2]
### Remove
- Remove styles menu styles for supporting another languages in the menu. Main changes in the alps project [#574. CSS 3.11.7. Fix menu styles.](https://github.com/adventistchurch/alps/pull/574).

## [3.12.0]
### Added
- Added the ablity to create a default version of the theme through `defaults.php` and `defaults-themes.php` files. Settings made in the `defaults.php` file will only show up on the first install.

## [3.11.0]
### Fixed
- Support php 8. Update global variables and support blade files for php 8.0 version.

## [3.10.6]
### Fixed
- Update css styles build.

## [3.10.5]
### Fixed
- Fix styles for Woocommerce plugin.

## [3.10.4]
### Fixed
- Fix Localized Google internal fonts. Update link tag correct type in head.

## [3.10.3]
### Sync
- Synchronize releases.

## [3.10.1]
### Fixed
- Localize Google Fonts within Template. Fix issue for GDPR of google fonts API. [#584](https://github.com/adventistchurch/alps-wordpress/issues/584).

## [3.10.0]
### Added
- Added support for Korean internationalization `.po` files, KO, thanks to Sangyong Lee.



## [3.9.2]
### Fixed
- Added a link to the image on the related stories block. [#575](https://github.com/adventistchurch/alps-wordpress/issues/575)


## [3.9.1]
### Added
- Updated the Search drawer markup to allow for filter results. [#578](https://github.com/adventistchurch/alps-wordpress/pull/578)


## [3.9.0]
### Added
- Add: Switched "Related Posts" to widgets. [#565](https://github.com/adventistchurch/alps-wordpress/issues/565)


## [3.8.0]
### Added
- Add: Added the ablity to diable the WPML language menu. [#548](https://github.com/adventistchurch/alps-wordpress/issues/548)

### Fixed
- Fix: Bug with CarbonFields and ALPS Settings page.


## [3.7.9]
### Fixed
- HOTFIX: Update ALPS versions if value is empty (fix for Redis).


## [3.7.8]
### Fixed
- HOTFIX: Adding annother fix for CSS `auto` properties for height and width of images.


## [3.7.7]
### Fixed
- HOTFIX: Adding css `auto` properties for height and width of images.


## [3.7.6]
### Fixed
- Fix: ALPS Related Pages block was only at 3 columns when the sidebar was hidden. [#546](https://github.com/adventistchurch/alps-wordpress/issues/546)
- Fix: A bug with related stories now showing for certain categories that had different slugs. [#536](https://github.com/adventistchurch/alps-wordpress/issues/536)


## [3.7.5]
### Fixed
- Fix: Switch related posts sidebar and menu drawer from using h3's to using divs. [#558](https://github.com/adventistchurch/alps-wordpress/issues/558)


## [3.7.4]
### Fixed
- Fix: Pulling in the images along with the JS and CSS to the local cache. [#551](https://github.com/adventistchurch/alps-wordpress/issues/551)


## [3.7.3]
### Fixed
- Fix: Fixing a bug that didn't allow the local cached version of the ALPS CSS/JS to be used on subthemes. [#551](https://github.com/adventistchurch/alps-wordpress/issues/551)


## [3.7.2]
### Fixed
- HOTFIX: Bug with homepage 3-up grid displays shifting to the right to overlap the Sabbath column.


## [3.7.1]
### Fixed
- Fixed a bug that didn't pull the latest version of the code. [#555](https://github.com/adventistchurch/alps-wordpress/pull/555)


## [3.7.0]
### Added
- Added local caching of ALPS CDN CSS and Javascript files. It will pull the most recent version into the theme for added performance. [#551](https://github.com/adventistchurch/alps-wordpress/issues/551)
### Fixed
- Fixed a bug where the related post grid at 3up widths (with hidden sidebar) is shifted wrong on the page.


## [3.6.6]
### Fixed
- Removed the second version of jQuery (2.2.4) since Wordpress now includes jQuery 3.5.1 [#550](https://github.com/adventistchurch/alps-wordpress/issues/550)


## [3.6.5]
### Fixed
- Fixed the styling for footnotes, and Footnotes Made Easy. [#507](https://github.com/adventistchurch/alps-wordpress/issues/507)
- Removed support for Guidepost and replaced it with SimpleTOC. [#533](https://github.com/adventistchurch/alps-wordpress/issues/533)


## [3.6.4]
### Fixed
- Fixed and updated the German translation. [#542](https://github.com/adventistchurch/alps-wordpress/issues/542)


## [3.6.3]
### Fixed
- Fixed an issue with the html language attributes displaying extra quote marks around them.


## [3.6.2]
### Added
- Added support for the `ALPS Media Block` component.
### Fixed
- Fixed an issue with ALPS using the `l-grid-item--xl` classes as `l-grid-item--xxl`.


## [3.6.1]
### Fixed
- Fixed an issue with ALPS using the `l-grid-item--xl` classes as `l-grid-item--xxl`.


## [3.6.0]
### Added
- Added A caption to the page header - feature image. [#514](https://github.com/adventistchurch/alps-wordpress/issues/514)
- Added support for wide logos in the header. This is done with a checkbox in the theme settings page. [#535](https://github.com/adventistchurch/alps-wordpress/issues/535)


## [3.5.15]
### Added
- Added Russian localization.
- Added full width templates `page` and `post` types.

### Fixed
- Fixed support for `dynamic sidebar` so that plugins can replace widget areas. [#528](https://github.com/adventistchurch/alps-wordpress/issues/528)
- Fixed the `alps.pot` generation and the `es_ES.*` files to remove the ` msgctxt "alps" ` lines. [#516](https://github.com/adventistchurch/alps-wordpress/issues/516)


## [3.5.14]
### Added
- Added support for the `Embed Plus for YouTube – Gallery, Channel, Playlist, Live Stream` plugin and block.

## [3.5.13]
### Fixed
- Missing pagination on search results. [#526](https://github.com/adventistchurch/alps-wordpress/issues/526)

## [3.5.12]
### Fixed
- Added additional strings to the `.pot` file, bringing in some more files in the `/app` file.

## [3.5.11]
### Added
- Added a full-width page template. [#518](https://github.com/adventistchurch/alps-wordpress/issues/518)
### Fixed
- Clarified the language on the settings page for the ALPS core version.

## [3.5.10]
### Fixed
- Overwrite of Wordpress's `.has-drop-cap:not(:focus)::first-letter` style.

## [3.5.9]
### Fixed
- Removed `has-dropcap` classes from the single page.

## [3.5.8]
### Fixed
- Added Russian `.po` files. Thanks to @marianmaximciuc.

## [3.5.7]
### Fixed
- Theme i18n refactoring. [#506](https://github.com/adventistchurch/alps-wordpress/pull/506)

## [3.5.6]
### Fixed
- Add alternative jQuery version using `$.noConflict(true)` [#474](https://github.com/adventistchurch/alps-wordpress/pull/474)
- Fix for Navigation Drawer Accordion with ALPS 3.7.0. [#513](https://github.com/adventistchurch/alps-wordpress/pull/513)
- Removes the Drop cap checkbox in the ALPS Wordpress theme. We now revert back to using the Wordpress Gutenberg interface for the dropcap. [#509](https://github.com/adventistchurch/alps-wordpress/pull/509)

## [3.5.5]
### Fixed
- Fixed the double-spacing betwen paragraphs on articles. [#480](https://github.com/adventistchurch/alps/issues/480)
- Fixed issue with buttons that weren't outlined.

## [3.5.4]
### Fixed
- Fixed to properly format the localized post date. [#327](https://github.com/adventistchurch/alps-wordpress/issues/327)

## [3.5.3]
### Fixed
- Adding support for `gt3pg-pro/grid` block.

## [3.5.2]
### Fixed
- Adding support for more kadance, gt3-photo-video-gallery, uagb, and kioken blocks.

## [3.5.1]
### Fixed
- Removing Qubely block support and adding support for two Kadence blocks.

## [3.5.0]
### Added
- ALPS version selector to allow an admin to set the version of ALPS used, including a "latest" option.  [#484](https://github.com/adventistchurch/alps-wordpress/issues/484)

## [3.4.13]
### Fixed
- Fixed: BUG in breakout box right margin [#490](https://github.com/adventistchurch/alps-wordpress/issues/490)

## [3.4.12]
### Fixed
- Fixed: External comment systems not working. [#493](https://github.com/adventistchurch/alps-wordpress/issues/493)

## [3.4.11]
### Fixed
- Fixed: Custom Logo set with WPML not Showing in 3.4.0 and forward [#469](https://github.com/adventistchurch/alps-wordpress/issues/469)

## [3.4.10]
### Added
- Added: Switched the jquery CDN to Cloudflare's version after running extensive WebpageTest.com checks on the top 5 jQuery CDN's. The Cloudflare URL came it much a litte faster then GoogleAPis.com and a bit faster then the jquery.com version.

## [3.4.9]
### Added
- Added: Added support for select `gutentor` and `qubely` blocks.

## [3.4.8]
### Fixed
- Fixed: adding cache busting for WP css/js [#487](https://github.com/adventistchurch/alps-wordpress/issues/478)

## [3.4.7]
### Fixed
- Fixed: & in categories displays as `&amp;` [#481](https://github.com/adventistchurch/alps-wordpress/issues/481)
- Fixed: Category Posts Feed Label setting not working. [#466](https://github.com/adventistchurch/alps-wordpress/issues/466)
- Fixed: Sabbath column hide settings working incorrectly. [#479](https://github.com/adventistchurch/alps-wordpress/issues/479)

### Added
- Added: a checkbox to disable images on the `Related Images` sidebar.


## [3.4.6]
### Added
- Added: Support for a custom field called `schemamarkup` to output JSON schema markup on a page.

### Fixed
- Fixed: Fixed an issue with `aligncenter` not centering images.
- Fixed: CTA buttons on Related pages to include the outlines.

## [3.4.5]
### Added
- Added: Core Table and Core Columns blocks for Gutenberg.

## [3.4.4]
### Fixed
- Fixed: Fixed an error with the footer schema not using the correct `itemprop` name for the `postalCode`.
- Fixed: Custom fields being hidden to prevent Piklist error. [#140](https://github.com/adventistchurch/alps-wordpress/issues/140)

## [3.4.3]
### Fixed
- Fixed: Comments not showing. [#462](https://github.com/adventistchurch/alps-wordpress/issues/462)

## [3.4.2]
### Fixed
- Fixed: CTA button missing from Full screen hero. [#476](https://github.com/adventistchurch/alps-wordpress/issues/476)

## [3.4.1]
### Fixed
- Fixed: The theme was missing the `hide-sabbath` class on all instances of the Sabbath column being hidden. [#29](https://github.com/adventistchurch/alps-gutenberg-blocks/issues/29)

## [3.4.0]
### Added
- Added: Site admins can now customize the homepage title (when using recent posts), customize the posts title, and use the various header settings on custom posts listing pages. [#337](https://github.com/adventistchurch/alps-wordpress/issues/337)

## [3.3.0]
### Added
- Added: A new Media Testimonies block. [#448](https://github.com/adventistchurch/alps-wordpress/pull/448)
- Added: Link underlines on sidebar menus. [#440](https://github.com/adventistchurch/alps/issues/440)

## [3.2.2]
### Fixed
- Fix: Fixed links when the related pages were set to child pages and resolving to the page id and not the freindly url. [#460](https://github.com/adventistchurch/alps-wordpress/issues/460)

## [3.2.1]
### Fixed
- Fix: Fixed an error that broke the gallery. [#455](https://github.com/adventistchurch/alps-wordpress/issues/455)

## [3.2.0]
### Fixed
- Fix: Buttons not available in Wordpress 5.4. [#451](https://github.com/adventistchurch/alps-wordpress/issues/451)
- Fix: add support for multilanguage logos [#443](https://github.com/adventistchurch/alps-wordpress/issues/443)

### Added
- Added: New "Full screen image with text and header overlay" [#445](https://github.com/adventistchurch/alps-wordpress/issues/443)


## [3.1.3]
### Fixed
- Fix: Theme update notifications [#422](https://github.com/adventistchurch/alps-wordpress/issues/422)

### Added
- Added: Enable Separator block [#403](https://github.com/adventistchurch/alps-wordpress/issues/403)


## [3.1.2]
### Fixed
- Fix: 4-digit Numbers appears on page when adding a 'Footer Logo Icon' [#437](https://github.com/adventistchurch/alps-wordpress/issues/437)

## [3.1.1]
### Fixed
- Fix for comment form not rendering correctly [#433](https://github.com/adventistchurch/alps-wordpress/issues/433)

## [3.1.0]
### Added
- Added a Hero Carousel slideshow with a maximum number of 6 images. [#318](https://github.com/adventistchurch/alps-wordpress/issues/318)


## [3.0.34]
### Fixed
- Fixed Guidepost css with the change of the Guidepost plugin.

## [3.0.33]
### Fixed
- Fixed the footer message. [#424](https://github.com/adventistchurch/alps-wordpress/issues/424)
- Update the location and name for the Guidepost plugin. [#427](https://github.com/adventistchurch/alps-wordpress/issues/427)
- Fixed header to use h1's for media blocks in the header. [#414](https://github.com/adventistchurch/alps-wordpress/issues/424)

## [3.0.32]
### Fixed
- Fixed the footer zipcode location. [#416](https://github.com/adventistchurch/alps-wordpress/issues/416)

## [3.0.31]
### Fixed
- Fixed the navigation bar covering ALPS elements for logged in users. [#391](https://github.com/adventistchurch/alps-wordpress/issues/391)

## [3.0.30]
### Fixed
- Removed custom jQuery version. Now it depends on the Wordpress version. [#362](https://github.com/adventistchurch/alps-wordpress/issues/362)


## [3.0.29]
### Fixed
- Fix to the header menu. [#409](https://github.com/adventistchurch/alps-wordpress/issues/409)

## [3.0.28]
### Fixed
- Removed requirement for the Gutenberg plugin. [#387](https://github.com/adventistchurch/alps-wordpress/pull/387)
- Removes shortcodes from expanding in teasers. [#390](https://github.com/adventistchurch/alps-wordpress/pull/390)

### Add
- Added support for the ARVE/NextGenThemes embed block.
- Adding License.txt file.

## [3.0.27-beta]
### Fixed
- Fixing the version_compare function operator. [#385](https://github.com/adventistchurch/alps-wordpress/issues/385)
- Updating theme incorrectly stops at WP version check. [#384](https://github.com/adventistchurch/alps-wordpress/issues/384)
- Remove Classic Editor Requirement. [#379](https://github.com/adventistchurch/alps-wordpress/issues/379)
- Fixes the display of the Guidepost blocks.


## [3.0.26-beta]
### Fixed
- Fixed Theme cache files not working in some hosting. [#358](https://github.com/adventistchurch/alps-wordpress/issues/358)

## [3.0.25-beta]
### Fixed
- Fixed a bug with the sidebar hiding and 3-up grids. [#376](https://github.com/adventistchurch/alps-wordpress/issues/376)

## [3.0.24-beta]
### Fixed
- Restoring deleted Piklist files.

## [3.0.23-beta]
### Fixed
- Fixed WPML Language Switcher. [#292](https://github.com/adventistchurch/alps-wordpress/issues/292)
- Fixed Display of Special Characters in Title Causes Error. [#367](https://github.com/adventistchurch/alps-wordpress/issues/367)
- Fixed Hero image text hover animation missing [#312](https://github.com/adventistchurch/alps-wordpress/issues/312)
- Fixed Console errors. [#365](https://github.com/adventistchurch/alps-wordpress/issues/365)
- Fixed Sidebar not hiding. [#371](https://github.com/adventistchurch/alps-wordpress/issues/371)

## [3.0.22-beta]
### Added
- Adding support for Tertiary menus. [#341](https://github.com/adventistchurch/alps-wordpress/pull/341)

## [3.0.21-beta]
### Added
- Added support for class, title, target, description and XFN attributes on menu links. [#349](https://github.com/adventistchurch/alps-wordpress/pull/349)
- Removed Piklist and replaced it with Carbon Fields. This new version now works properly on Wordpress 5, not requiring the switching back and forth betwen the Classic and Block editors. [#310](https://github.com/adventistchurch/alps-wordpress/pull/310)

## [3.0.19-beta]
### Fixed
- Version increment to fix deployment.

## [3.0.18-beta]
### Added
- Added the shortcode block to the editor.
- Added a feature to the `Latest Posts` block that allows you filter posts by `tags`. [#336](https://github.com/adventistchurch/alps-wordpress/issues/336)

## [3.0.17-beta]
### Fixed
- Fixes the footer logo missing when the Sabbath column is hidden. [#319](https://github.com/adventistchurch/alps-wordpress/issues/319)

## [3.0.16-beta]
### Fixed
- Fixes the breakout block on the wrong grid alignment. [#307](https://github.com/adventistchurch/alps-wordpress/issues/307)

## [3.0.15-beta]
## Added
- Adds a Latest Posts block [#285](https://github.com/adventistchurch/alps-wordpress/issues/285)

## [3.0.14-beta]
## Added
- Added full support of dropdown menus in secondary menus. This fix came from ALPS core [#361](https://github.com/adventistchurch/alps/issues/361)

### Fixed
- Fixed WPML language menu not attaching correctly to the secondary menu. [#266](https://github.com/adventistchurch/alps-wordpress/issues/266)
- Fixed the version numbering adding the beta number at the end instead of in the 0.0.x position.


## [3.0.13-beta]
### Fixed
- Fixed an issue with the paragraphs block not displaying functioning correctly. This removes the custom block and goes back to the default core paragraphs block. [#282](https://github.com/adventistchurch/alps-wordpress/issues/282)


## [3.0.12-beta]
### Fixed
- Fixed an issue with i18n phrases not using the correct function. [#279](https://github.com/adventistchurch/alps-wordpress/issues/279)

## [3.0.10-beta]
### Fixed
- Fixed the version number in the styles.css.

## [3.0.9-beta]
### Added
- i18n (internationalization) `.pot` file for translation.
- `es.po` and `es.mo` translation files. from [@bertobox](https://github.com/bertobox)
- More Gutenberg block types: List, Video, HTML, embed, button.
- Ability to translate the `Learn More` menu title.
- Switched

### Changed
- Updated the site branding statement to be more generic and force people to change it.
- Clarified `Posts Sidebar` region to `Posts Template Sidebar`.
- Removed unused `Default Tempalte`.
- Switched the download url for `alps-gutenberg-blocks` to a kernl.us url to pull it from the packaged source.

### Fixed
- Added pagination.
- Error with WPML causing white screen [#266](https://github.com/adventistchurch/alps-wordpress/issues/266)
- The requirements for the Gutenberg plugins.
- Issue with related pages not pulling the correct teaser or honoring the format settings. [#257](https://github.com/adventistchurch/alps-wordpress/issues/257)


## [3.0.8-alpha]
### Added
- Many changes. This is the first release.
