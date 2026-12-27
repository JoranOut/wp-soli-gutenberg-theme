# wp-soli-gutenberg-theme

Block theme (Full Site Editing) for soli.nl. Built from the static mockup in `/git/soli/soli_mockup` (see that repo's `build.mjs` for the original content/data).

## Purpose & responsibilities

- Design system for soli.nl via `theme.json` v3 (palette, self-hosted fonts, fluid type, layout).
- Templates and template parts (header/footer) rendering the site chrome.
- Patterns (category **Soli**) as reusable building blocks for future pages and posts. The initial page content is not a pattern; see *Site initialization*.
- Two theme-bundled blocks (`src/blocks/` → `build/`).

Out of scope (placeholders only): events/agenda (`wp-soli-event-plugin`), mededelingen on Mijn Soli. The mega-menu blocks come from `wp-soli-menu-blocks-plugin`; the theme only installs the menu (see *Main menu*).

## Architecture

```
theme.json          design tokens + templateParts + customTemplates
templates/          index, front-page, home (news index), single, archive,
                    search, 404, page, page-canvas (no title), page-group (hero)
parts/              header.html / footer.html → thin wrappers around
                    patterns/hidden-header.php / hidden-footer.php (PHP = i18n + dynamic URLs)
patterns/           reusable section patterns + page-group / post-content-* starters
content/pages/      one-off page bodies for the initializer (not registered as patterns)
src/blocks/         group-card, group-slider (build: npm run build:blocks)
assets/             fonts (woff2), css/soli.css (signature CSS), images (logos + demo)
includes/           content manifest + site initializer + wp-admin setup screen + WP-CLI
bin/setup.sh        wp-env afterStart: activates theme, then calls wp soli init-pages/seed-demo
```

### Site initialization

The whole site structure is declared once in `includes/class-content-manifest.php`
(36 pages, 13 of them taken over from soli.nl as-is, + 17 group pages + home = 54, plus real news posts
taken over from soli.nl in `posts()` and the demo news archive in `news_posts()`). `Site_Initializer`
applies it, and three entry points share that one path so they cannot drift:

- **wp-admin**: *Weergave → Soli setup*. Two actions: **Paginastructuur** (pages,
  hierarchy, templates, front/posts/privacy page, the real news posts, safe on real sites) and **Demo-inhoud**
  (mockup news + demo photos, deletes *Hallo wereld!*, local only).
  A third card, **Pagina's terugzetten naar het thema**, lists the manifest pages and posts that differ from what the theme would create now and replaces the ticked ones (see *Overwriting* below).
- **WP-CLI**: `wp soli init-pages`, `wp soli seed-demo`. Works over SSH on Antagonist. `init-pages --dry-run` lists what differs from the theme, `--overwrite[=<keys>]` replaces all of it or the given keys after a confirmation (`--yes` skips it).
- **bin/setup.sh**: wp-env afterStart, now just a thin wrapper around those commands.

The page bodies live in `content/pages/*.php`, outside `patterns/`, so WordPress
never registers them and they stay out of the inserter and the new-page pattern
modal. `Block_Content` renders a file once when its page is created and expands
every `wp:pattern` reference (recursively, `hero-concert` on home for example)
into plain blocks before saving. A page therefore owns its content: changing or
deleting a pattern later does not touch it. The overview page
(`after_groups` in the manifest) renders only after the group pages exist,
because it looks them up by slug.

Pages made by an older version of the initializer stored a bare
`<!-- wp:pattern {"slug":"soli-gutenberg-theme/page-…"} /-->` and would render
empty now that those patterns are gone. `init-pages` heals them: it expands any
manifest page that still holds a reference, falling back to the file in
`content/pages/`, and reports it as *patroonverwijzing uitgeklapt*.

Everything is idempotent, matched by slug: re-running fills gaps and never
overwrites edited content. Ordering is load-bearing: a parent page must be
created before its children, and every group page before `home`, because the
home slider bakes literal `pageId` values into `soli/group-card`.

Group pages also get their excerpt from the manifest (`excerpt` per group): `init-pages` sets it when the page has none, so the overview cards and the home slider show a sentence about the group instead of an automatic excerpt of its first paragraph. It never replaces an excerpt someone wrote in the editor.

**Overwriting.** Because a normal run never overwrites, a content file changed
after its page exists (or the front page on a site set up earlier) needs an
explicit overwrite. `Site_Initializer::changed_items()` runs the same pass as
`init_pages()` without writing and returns every item whose content, title,
parent or template differs, keyed by manifest key (`key` or slug: the two
*overig* pages are `overig` and `vereniging-overig`). `init_pages( $keys )`
then rewrites those posts **in place** with `wp_update_post()`: the ID stays,
so URLs, child pages, menu links and `soli/group-card` IDs keep working, and
WordPress stores the replaced version as a revision. Never delete a manifest
page to get a fresh copy: deleting `vereniging` moves its thirteen children to
the top level, and the menu loses the link. Indentation, entity encoding and
the JSON encoding of block attributes are ignored (the editor and the REST API
change all three on save), but attributes the editor adds on save (`queryId`,
binding metadata) count, so a page that only went through the editor can still
show up as changed.

#### Main menu

`Main_Menu` (`includes/class-main-menu.php`) writes the soli.nl main menu into a `wp_navigation` post with slug `soli-hoofdmenu`: Nieuws, two mega panels (*Orkesten en groepen*, *Vereniging*: the production items, regrouped into three headed columns plus a card column, with no "Overig" heading; the *Vereniging* column opens with the Vereniging page itself, written `/vereniging` because column paths are relative to the panel page), Agenda, Mijn Soli, plus the mobile-only *Word lid* link. Run it from *Weergave → Soli setup → Hoofdmenu* or `wp soli init-menu`, after the pages exist.

- Unlike the pages, it **overwrites**: every run rebuilds the menu from `structure()`. The previous version stays as a revision.
- `hidden-header.php` sets `ref` to that post when it exists and falls back to the page list otherwise. A header customized in the Site Editor ignores the theme file, so the install also sets `ref` on every `core/navigation` block in that DB copy and keeps the rest of the customization.
- Page links store `postId` without a label, so they follow the page title. The panel labels link to their overview page, which is all the mobile overlay shows: the plugin hides the panels below 601px.
- It refuses to run without the plugin (`soli/menu-link` not registered), because the menu would render empty links. `bin/setup.sh` does not call it: the tests env has no plugins.
- The top bar (`patterns/hidden-topbar.php`: Opleidingen, Mijn Soli, Contact, Zoeken, as on soli.nl) opens the header part. Its height is fixed (`--soli-topbar-height`) so the header can stick at minus that height: the bar scrolls away and the menu bar stays. The install prepends it to a customized header that lacks it.
- `soli/menu-link` has a `save.js` that `index.js` never registers, so the block serializes self-closing. Generating it with inner HTML makes every link invalid in the editor.

#### Word lid page

`content/pages/page-word-lid.php` (`/word-lid/`, Paginacanvas) is the recruitment page every "Word lid" / "Lid worden" link points at: header button and mobile link, main menu, footer, `hero-concert`, `home-welcome`, `post-about-cta` and the `single` sidebar. Three tiles at the top jump to `#orkest` (players looking for an orchestra), `#kinderen` and `#volwassenen`; after those come `#waarom`, `#muziekles`, `#kosten`, `#aanmelden` and `#vragen`, each a full-width band with one idea in it. `#muziekles` says plainly that Soli gives no lessons itself: the teacher sets the price (usually 30 minutes a week at about € 50 an hour, paid to the teacher), and Soli connects the pupil with a teacher ("we verbinden je met een docent", never "we zoeken een docent"), hosts the lessons, offers a group per level, guides the pupil, pays theory lessons and exams and lends the instrument. `#orkest` aims at players with a B-diploma, people who just moved and people looking for something else, and says they can play along for an evening or just come and listen. It points to the agenda for rehearsal dates (switch off *Alleen concerten*, pick the orchestra): the event plugin's `soli/next-concert` can show a group's next date, but it takes a numeric `categoryId` that differs per site and masks PRIVATE titles for guests, so it is not baked into this page. The page carries no season year on purpose, and does not link the 2021 Informatieboek (its fees, member count and board are out of date); a few facts from it were checked with the owner and added (Marsorkest, VOG and meldprotocol, harmonie concours, address). Styles are the `soli-join-*` block in `soli.css`. It keeps to one type scale: 12px labels, 14px pills and notes, 16px body, the lede size for the intro sentence and any paragraph after it in the same column, 22px for every h3, set in CSS: WordPress turns an inline heading size into a fluid clamp that drops below body text on phones, so headings in the content file carry no size. Each tile is clickable as a whole: the title link's `::after` covers the tile. All mail buttons go to opleidingen@soli.nl. The facts (fees, rehearsal times, ages) are copied from the lidmaatschap, muzieklessen and group pages, so update them here too when those change. In `#kinderen` every route step carries its own dino standing on the step's gold rule (`soli-join-route__dino`), and the "Goed om te weten" panel sits left of "Liever trommelen of dansen?". Vereniging has no lid-worden section of its own: its *Waarom lid worden* button links here.

#### Veelgestelde vragen

`content/faqs/faqs.json` holds the veelgestelde vragen for `wp-soli-faq-plugin`: 16 `soli_faq_topic` topics and 105 FAQs with their block markup, topics and the `soli_faq_public` flag. It is generated from `content/faqs/faqs-bron.json` (question, answer paragraphs and lists as HTML, buttons, topics, `public`, `bron`, and a fixed `slug`) by `npm run faq:build`, which fails on a missing or malformed slug, a duplicate slug, an unknown topic or an internal link that is not a manifest page. The slug is stored rather than derived from the question, so a reworded question still matches the FAQ already on a site.

The owner corrects the texts in a check sheet: `npm run faq:sheet` bakes the bron file into `faq-controle.html` (gitignored; template `bin/faq-sheet.html`). Every text is editable in place, with topics, public flag, buttons and mail templates, a *Gecontroleerd* tick, notes, *Schrappen* and a *Bekijk op de site* link to `/faq/<slug>/` on soli.nl, dev.soli.nl or localhost:8902 (picked in the header); progress is kept in localStorage. A rebuilt sheet carries a hash of its data; on a new hash it clears notes and *Schrappen* (they were sent in) and drops saved edits to questions that no longer exist. *Download faqs-bron.json* writes a replacement for `content/faqs/faqs-bron.json`; then run `npm run faq:build`. Like the taken, the FAQs themselves sit outside `patterns/`, so they never show in the inserter.

The FAQs are read on `/veelgestelde-vragen/` (manifest page, `content/pages/page-veelgestelde-vragen.php`), linked from the footer under *Vereniging*. Two patterns in the inserter carry the sections: `faq-search` (the plugin's `soli-faq/search` block, eight per page with the whole answer and without date or read-more link, plus a *Staat je vraag er niet tussen?* mail panel) and `faq-teaser` (sand band with a button to that page). The page embeds `faq-search` and Mijn Soli ends with `faq-teaser`; both get expanded into plain blocks when the page is created, like every pattern reference in `content/pages/`. Logged-out visitors see only the public FAQs there, with the plugin's login note. A single FAQ uses `templates/single-soli_faq.html`: breadcrumb to that page, title, content and a back link, without the post byline or the featured-image mount of `single`, which left an empty band.

`Faq_Installer` (`includes/class-faq-installer.php`) creates them, published, from *Weergave → Soli setup → Veelgestelde vragen* or `wp soli init-faqs`, in the data order (`menu_order`). A FAQ whose slug or title already exists is skipped and an existing topic with the same slug is reused with its own name, so re-running doubles nothing and never overwrites. The lookup reads `wp_posts` directly, because the FAQ plugin hides members-only FAQs from logged-out queries and WP-CLI runs logged out (count them with `--user=admin`). Without the plugin it creates nothing and says so.

- Content comes from the statuten (2020), the huishoudelijk reglement (1.4, April 2024), the Vijfjarenplan 2024-2029 and the Informatieboek; current fees, rehearsal times and addresses are copied from the content pages, so update the FAQs when those change. No names of people: role addresses only (`opleidingen@`, `instrumenten@`), and the vertrouwenspersonen are reached through the In veilige handen page because their addresses are members-only there.
- Every answer ends in one or two buttons, usually a `mailto:` with a prefilled subject and body, so a reader acts instead of just reading. Mail bodies open with a polite sentence or two that say what the sender read and what they would like, then the fields to fill in. A `bron` line (*Vastgelegd in:*) names only the Vijfjarenplan, the statuten or the huishoudelijk reglement; answers resting on anything else carry none. There is no excerpt: the search block shows the whole answer.
- Fees are not spelled out: the contributie FAQs say there are several monthly rates and a gezinscontributie and link to `/vereniging/lidmaatschap/` for the amounts.

#### Vrijwilligerstaken

`content/taken/taken.json` holds 24 volunteer taken (cleaning team, bar duty, the board roles and so on) for `wp-soli-taken-plugin`: slug, title, categories (names in the plugin's `soli_taak_categorie` taxonomy; missing ones are created), paragraphs, when, time (an hours estimate) and contact. It sits outside `patterns/` on purpose, so nothing shows in the inserter. `Taken_Installer` (`includes/class-taken-installer.php`) builds the block markup from it and publishes the taken from *Weergave → Soli setup → Vrijwilligerstaken* or `wp soli init-taken`. A taak whose slug or title already exists is skipped, so re-running doubles nothing and never overwrites its text; the one exception is that an existing taak without any category gets the categories from the file: a corrected text reaches a site only for taken that do not exist there yet. The lookup reads `wp_posts` directly, because the taken plugin hides every taak from logged-out queries and WP-CLI runs logged out. Without the plugin it creates nothing and says so.

The markup ends in the plugin's details group (`soli-taak-details__when` / `__time` / `__contact`), which its A–Z index reads back; keep those class names. Copy is Dutch and names no volunteers; it describes the team or role in the third person ("het team stofzuigt", "de voorzitter zit voor"), never "je". Contact is the secretariaat (the bestuur for Secretaris). The owner reviews the copy in a standalone HTML check sheet that downloads a replacement `taken.json` in the same format.

The taken are read on `/vrijwilligerstaken/` (manifest page, members only, `content/pages/page-vrijwilligerstaken.php`), linked from the footer under *Vereniging*. Two patterns in the inserter carry the sections: `taken-index` (sand band with the plugin's `soli-taken/taken-index` block, `fullText` on, so each taak shows in full rather than as a 30-word summary) and `taken-teaser` (sand band with a button to that page, anchor `mijn-taken` for the Mijn Soli quick link). The page embeds `taken-index` and Mijn Soli embeds `taken-teaser` in place of the index it used to carry; both are expanded into plain blocks when the page is created. A site set up earlier needs Mijn Soli overwritten (*Pagina's terugzetten naar het thema*) to lose the old index. A single taak renders through `templates/single-soli_taak.html` (title, content, a link back to the overview; no featured image, byline or sidebar), modelled on `single-soli_faq.html`: the default `single` reserves room for a featured image a taak never has and points its breadcrumb at Nieuws.

#### Placeholder image

`assets/images/placeholder.jpg` (1600×900, Soli logo on cream with "Tijdelijke afbeelding") stands in for every photo the site still lacks. `Placeholder_Image` (`includes/class-placeholder-image.php`) imports it once into the media library as `soli-tijdelijke-afbeelding.jpg`, marks it with meta `_soli_placeholder_image` and stores its ID in option `soli_placeholder_image_id`. A lost option is healed by the meta lookup, so re-runs never import a second copy.

- `init-pages` imports it first, then sets it as thumbnail on the 17 group pages and the posts in `posts()` that have no thumbnail. Those are the only items a template or card shows a thumbnail for (Groepspagina hero, `soli/group-card`, single, news card). It never replaces an existing thumbnail.
- Group and post content files open with `<!-- wp:soli/featured-image {"lock":{"move":true,"remove":true}} /-->`, the block `wp-soli-featured-image-plugin` adds to new posts and pages. The block stores nothing: in the editor it writes `featured_media` through `core/editor`, and on the front end it renders `''`. That is why `init-pages` sets `_thumbnail_id` itself. Without the plugin the block renders nothing and the editor shows it as an unsupported block.
- In-content images (`core/image`, `core/cover`) in `content/pages/`, `hero-concert` and `cta-booking` use `Placeholder_Image::id_attr()`, `src()` and `class_attr()` / `image_class()`. Before the import these fall back to the theme file without an ID, so the inserter preview still works. The starters `post-about-cta` and `post-photo-gallery` keep their demo photos; those ship in the zip.
- `seed-demo` treats the placeholder as no thumbnail and puts the demo photo on top.

To replace it: pick a photo per page in the editor (featured image block or image block), or replace the file of *Tijdelijke afbeelding* in the media library to swap it everywhere at once. Core WordPress has no "replace file"; that needs a plugin such as Enable Media Replace.

#### Dino illustrations (children's pages)

`assets/images/dinos/dino-*.webp` holds nine cartoon dinos the owner supplied, each with an instrument (600×600, transparent, "www.soli.nl" kept as part of the art). Unlike the placeholder they stay out of the media library: `Dino_Image` (`includes/class-dino-image.php`) writes a `core/image` block that points at the theme file, so the URL is baked into the page at render time. `Dino_Image::block()` makes one image, `Dino_Image::band()` a flex row with or without instrument captions.

Classes in `soli.css`: `soli-dino` (wiggle on hover, off under reduced motion), `soli-dino-peek` (stands on the top edge of an `is-style-soli-kids` card and forces the card's top margin), `soli-dino-perch` (stands on the sidebar panel or card right below it, used on Muziek op Schoot and JAT), `soli-dino-band` (gold stage line; captioned bands go four to a row below 600px). The `soli-kids` group style is the rounder paper card used on those pages.

Used on blokfluitklas, slagwerkklas, opstapklas, samenspelklas, twirlteam, opleidingsgroepen-2, muziek-op-schoot, muzieklessen and project-meer-muziek-in-de-klas. The teen and adult pages (opleidingsorkest, JAT, Young Soli, volwassenen opstapklas) have none on purpose.

### Custom blocks

- **`soli/group-card`**: dynamic (`render.php`). Attributes `pageId`, `rehearsal`, `showArrow`. Renders the selected page's featured image, title, excerpt and a rehearsal pill. Two faces: overview card, or slider tile when inside the slider (context `soli/displayMode = tile`).
- **`soli/group-slider`**: dynamic parent (InnerBlocks restricted to `soli/group-card`, provides `soli/displayMode = tile`). Interactivity API `view.js` (autoplay, swipe, chips, shutter transition). Fewer than 2 valid cards → renders a static row.
- **`soli/post-search`**: dynamic (`render.php`), a plain GET form that filters a **core Query Loop** on the same page. It holds no query logic: it writes `?q=term` (plus `?q_type=post_type` when scoped) and `soli_gutenberg_theme_query_loop_search()` in `functions.php` injects that into the loop via `query_loop_block_query_vars`. Requires the loop to be set to *not* inherit; inherited loops render from the main query and never reach the filter. See the gotcha below.
- **`soli/attachment`** (*Bijlage*): dynamic (`render.php`). A file card: type icon (or a thumbnail for images and for PDFs when Imagick made a first-page preview), label, title, facts and a download button. Attributes `id` (media library), `url` (fallback for files outside the library, such as the old soli.nl uploads in `content/pages/`; resolved to an attachment when the URL is local), `title`, `label`, `buttonText`. The facts come from `includes/class-attachment-info.php` at render time: extension, PDF page count, image/video dimensions, audio/video duration, size, month of last change. The page count is read once and cached in `_soli_page_count` (0 = unreadable, so the file is not rescanned).
- **`soli/audio`** (*Audiospeler*): dynamic (`render.php`) plus a plain `viewScriptModule`. One recording as a setlist row: round play/pause button, title, optional caption, a range seek bar and the time. Attributes `id` (media library), `url` (fallback for files elsewhere), `title` (falls back to the attachment title, then the file name without its leading track number), `caption`. Without JavaScript the native `<audio controls>` stays visible; `view.js` hides it, shows the custom controls and pauses every other player on the page when one starts. A file that fails to load disables the row and shows a message. Consecutive players get the setlist's dashed divider. The Bigband setlist uses five of them, pointing at the 1 November 2026 recordings on sad.soli.nl until the files are uploaded to the media library.
- **Format `soli/file-chip`** (`src/formats/file-chip`, built through `webpack.config.js` as an extra entry and enqueued on `enqueue_block_editor_assets`): a toolbar button that turns selected text, or the file title, into a pill link with `data-id`, `data-type` and `data-size`. The badge and size are `::before`/`::after` in `assets/css/soli.css`; `Attachment_Info::refresh_chips()` updates `href`, type and size on render. The chip CSS repeats its class four times to outrank the keyword-linker plugin's link style.
- **`soli/members-only`** (*Alleen voor leden*): wrapper with InnerBlocks, `save` returns `<InnerBlocks.Content />` and `render.php` decides. Attribute `mode`: `members` (default) renders only for logged-in users, `guests` only for logged-out visitors. The other group gets `''`, so the content never reaches their HTML; REST `content.rendered` goes through the same render, `content.raw` needs edit context, and auto-excerpts drop the block. `{login_url}` in the inner HTML (also `http://{login_url}` or `%7Blogin_url%7D` from the link dialog) becomes `wp_login_url()` back to the current page, which the OIDC plugin turns into the admin.soli.nl login. Used on the In veilige handen pages and Contact to show the vertrouwenspersonen e-mail only to members. This is for parts of public pages; whole pages use the `members_only` manifest flag (`includes/class-members-only.php`). Not covered: WordPress search still matches the hidden text, so a guest can find which page holds it, and a full-page cache must bypass logged-in users.

Blocks are registered in `functions.php` via `wp_register_block_types_from_metadata_collection( build/blocks, build/blocks-manifest.php )`. Build with `npm run build:blocks` (uses `--blocks-manifest --experimental-modules`; the modules flag is required for `viewScriptModule`).

### Content model

- News = core posts (`home.html` renders the posts page, permalinks `/blog/%year%/%monthnum%/%day%/%postname%/`).
- Orchestras/groups = page hierarchy under */orkesten-en-groepen/*; group pages use the **Groepspagina** template; the overview is a page repeating `soli/group-card` blocks.
- Pages whose content file includes its own hero use the **Paginacanvas** template (no rendered title).
- Post templates: `single` (default, *Programmaboekje*: featured image uncropped on a paper mount, sidebar), **Bericht met maroon kop** (`single-maroon`, for posters: maroon band, framed image overlapping it) and **Bericht als brief** (`single-brief`, text first, image after it). Most posts arrive from Facebook with one image, often a portrait poster, so none of them crops the featured image. When the content holds a `soli/image-carousel`, all three hide the featured image, since it is usually the carousel's first photo. `single-aankondiging` and `single-fotoverslag` remain for the posts the manifest assigns them to. On `single-aankondiging` the paper mount shrinks to the image (at most `min(1100px, 125vh)` high) and the post text below takes the same width, so a portrait poster with five lines of text lines up on both sides; without a featured image, or with a carousel, the text keeps the full column.
- A lede (`core/post-excerpt`) for the queried post on a singular view renders `''` when its text repeats the start of the post's content, as an automatic excerpt of a short Facebook post does (`Repeated_Excerpt`, `includes/class-repeated-excerpt.php`). It compares lower-cased plain text with quotes and dashes folded, without the trailing `…`/`[…]`, against the content the way WordPress builds an excerpt from it (text blocks only, so a leading `soli/featured-image` does not count). Today that hits `single-aankondiging` and the `page-group` hero, which on top of that hides any automatic excerpt (`soli_gutenberg_theme_hero_manual_excerpt()`). Excerpts in query loops and cards are left alone.

## Development

```bash
npm install && npm run build:blocks
npm run env:start     # http://localhost:8888 (admin/password); seeds demo content
npm run start         # block watch mode
npm run test:e2e      # Playwright against the tests env (:8889)
```

- `.wp-env.json` sets `WP_DEVELOPMENT_MODE=theme`. Without it WordPress caches the theme's pattern-file list in a transient and new pattern files don't show up.
- `playwright.config.js` uses the wp-scripts global setup + storage state so `@wordpress/e2e-test-utils-playwright` admin/editor fixtures work.
- **The debug constants in `.wp-env.json` are deliberately declared twice**: once in the top-level `config` and again under `env.tests.config`. wp-env does not carry the top-level block into the *tests* environment; it forces `WP_DEBUG` and `SCRIPT_DEBUG` to false there. Since Playwright runs against the tests env, dropping `env.tests.config` lowers `error_reporting` below `E_WARNING` and every "no PHP errors" assertion in `php-errors.spec.js` silently passes over real warnings. Verify with `wp-env run tests-cli wp config get WP_DEBUG` (must print `1`); the last test in `php-errors.spec.js` guards it from inside the suite.

### The news card

`patterns/news-card.php` (*Nieuwskaart (loop)*, block type `core/post-template`) is the one
copy of the news card design: featured image, date, title, excerpt in an
`is-style-soli-card` group. Drop it inside any `core/post-template` with
`<!-- wp:pattern {"slug":"soli-gutenberg-theme/news-card"} /-->`; it carries no layout of
its own, so the surrounding post-template or `soli/masonry` decides the columns. Used by
`templates/home.html`, `templates/archive.html` and `patterns/home-news.php`.
`templates/search.html` keeps its own variant (no featured image).

The card has no "Lees meer" link: the title link's `::after` covers the whole card, so the card itself is the link and there is one tab stop per post.

## Type scale

Eight font-size presets in `theme.json` (12, 14, 16, 18, 22px, then three fluid sizes for h2, page titles and the front-page hero; see `DESIGN.md`). Use the preset variables in CSS (`var(--wp--preset--font-size--small)`) and in content (`"fontSize":"var:preset|font-size|x-large"`). A literal pixel size in a content file becomes a fluid clamp that WordPress computes itself, which is how the site ended up with 35 sizes before.

## Gotchas

- Demo images 404ing site-wide usually means `wp-content/uploads` was wiped while the
  database volume survived, leaving every attachment row dangling. `wp soli seed-demo`
  heals this: `set_featured()` treats a thumbnail whose file is gone as absent and
  re-imports it, but it can only fix posts the manifest owns; media uploaded by hand
  stays broken.

- The blocks manifest keys are relative to `build/blocks`, so registration passes `build/blocks` (not `build`) as the collection path.
- Pattern PHP escapes everything; block markup in patterns must keep serialized HTML in sync with the block comment attributes.
- `soli/group-card` inside a pattern with `pageId: 0` renders nothing on the front end (editor shows a page picker placeholder); starter patterns rely on the editor choosing pages.
- Group pages are children of *orkesten-en-groepen*, so `get_page_by_path( 'bigband' )` returns null: it matches the full hierarchical path. Look pages up by slug (`get_posts` with `name`) instead; `Site_Initializer::find_by_slug()` exists for this.
- Query Loop search scoping has to travel in the URL: `core/query` declares `namespace` as an attribute but does **not** list it in `providesContext` (checked against WP 7.0), so PHP filters cannot tell two loops apart by anything except `queryId` or `postType`. Hence the `q_type` param on `soli/post-search`.
- `build_query_vars_from_query_block()` always writes an explicit `orderby` (default `date`), so a search term alone does not give relevance ranking; the filter sets `orderby => relevance` too. WP's relevance is a crude title/content `LIKE` score; real ranking needs `posts_search`/`posts_orderby` or a plugin.

## Versioning

Version synced in 4 places: `style.css` header, `SOLI_GUTENBERG_THEME__VERSION` in `functions.php`, `README.md` (`~Current Version:x.x.x~`), `package.json`. Release/nightly/test/auto-merge workflows in `.github/workflows/` follow the org-wide flow in `/git/soli/CLAUDE.md`. `npm run publish` builds blocks and zips. The zip holds only what `REQUIRED` and `OPTIONAL` in `publish.js` list; add a new top-level runtime file or folder there or it will not ship. `build/` is gitignored but must be in the zip, so CI builds before publishing.

## Translations

Locales `nl_NL` + `en_US` in `/languages` (source strings are Dutch; en_US carries the translations). `npm run i18n:build` = make-pot + make-mo + make-json (requires running wp-env).
