@AGENTS.md

# Triz Tech theme

A custom WordPress theme built from a Figma design. It runs locally on WordPress Studio for now and will be deployed to a staging server later.

- **Theme folder:** `wp-content/themes/triztek`
- **Site type:** corporate website for an SAP Business One partner
- **Pages:** Home, About Us, Services, Solutions, Industries, Service Areas, Contact Us, Blogs
- **Figma file:** https://www.figma.com/design/c9BVm43320N5oKf5GYySYO/TrizTech-Figma
- **Home page frame:** https://www.figma.com/design/c9BVm43320N5oKf5GYySYO/TrizTech-Figma?node-id=1-52

## Tech decisions

These rules override STUDIO.md where the two disagree. In particular, STUDIO.md says to always build block themes; this project deliberately uses a classic PHP theme.

- Classic PHP theme: no page builder, no Gutenberg block theme
- Vanilla CSS with CSS variables (no framework) and minimal vanilla JS
- Secure Custom Fields (SCF) for all editable content
- SCF field groups saved as JSON in the theme's `acf-json/` folder
- Mobile-first, with breakpoints at 640, 1024 and 1440px
- Semantic HTML and accessible: alt text, focus states, proper headings
- Escape all output (`esc_html`, `esc_url`, `wp_kses_post`)
- Prefix functions with `triztek_`

## How we work

Work in small phases and stop for approval after each one:

1. Create CLAUDE.md in the site root with these rules.
2. Create the theme skeleton: `style.css`, `functions.php`, `header.php`, `footer.php`, `front-page.php`, `assets/css`, `assets/js`, `template-parts/`.
3. Use the Figma MCP to extract colors, typography and spacing into `assets/css/tokens.css`.
4. Build one section at a time as static HTML/CSS in `template-parts/`, starting with the header and hero. Compare with the Figma frame at 1440px and 390px before moving on.
5. After a section is approved, make it dynamic with SCF fields and `get_field()`, and save the field group JSON.
6. Later: test with sample content, then prepare the staging deployment.

## Limits

- Never touch anything outside this site folder.
- Do not deploy anywhere without asking first.

## File structure

- `style.css`: theme header only. Styles live in `assets/css/`.
- `functions.php`: setup, asset loading (add each new CSS file to the list in `triztek_enqueue_assets()`), Site Settings options page, helpers (`triztek_link()`, `triztek_highlight()`, `triztek_phone_url()`, `triztek_whatsapp_url()`).
- `front-page.php`, `home.php` (Blogs page), `single.php`, `index.php` (fallback).
- `page-templates/`: one file per page with its own layout (`about-us.php`, `contact-us.php`, `service-area.php`). Each template only calls `get_template_part()` in page order.
- `single-triztek_{service,solution,industry}.php` and `archive-triztek_{service,solution,industry}.php`: Services, Solutions and Industries (see below).
- `template-parts/`: one file per section, with a matching `assets/css/<section>.css`.
- `inc/`: the Services, Solutions and Industries post types (`post-types.php`), Enquiries, newsletter subscribers and Contact Form 7 storage.
- `acf-json/`: SCF field groups, one JSON file per group, named `group_triztek_<section>.json`.
- `assets/images/`: icons and SVGs; `assets/fonts/`: self-hosted Plus Jakarta Sans.
- `tests/`: Playground blueprint, sample content (`seed.php`), screenshot and verify scripts.

## Services, Solutions, Industries and Service Areas

- Services, Solutions and Industries are custom post types (`triztek_service`, `triztek_solution`, `triztek_industry`), registered in `inc/post-types.php`. Each has a listing page at `/services/`, `/solutions/` or `/industries/` and one page per entry, such as `/services/crystal-reports/`. Don't make WordPress pages with these slugs: they would clash with the listing pages.
- Service Areas are WordPress pages with the Service Area template (`page-templates/service-area.php`), under a Service Areas page.
- All four share one field group, `group_triztek_landing` (Page Content): a banner (`landing_hero_*`) and a flexible content field, `landing_sections`, whose layouts the editor adds in any order. Each layout has its own part, `template-parts/landing-<layout>.php`, loaded by `landing-sections.php`:
  - `overview`: sky-blue panel, one centered column or two columns with points
  - `text`: centered tag, heading and text
  - `challenges`: points with arrows and an image
  - `panel`: dark gradient box of items with icons
  - `tabs`: benefits that open one at a time (reuses What We Do's `.services` markup, CSS and JS)
  - `cards`: blue-outlined icon cards, 3 or 4 to a row
  - `why`: Why Choose Us with red icon tiles (reuses `why-us.css`)
- `template-parts/landing-page.php` builds a whole page: banner, sections, then the home page's contact section and enquiry form.
- The listing pages' banner text is in Site Settings > Listing Pages (`group_triztek_listings`); their cards use the home page's industry card styles.
- Figma frames: Service (Crystal Reports) `1:1214`, Solution (SAP Business One Cloud) `1:1983`, Industry (Process Manufacturing) `1:2820`. There's no Service Area frame.
- To add a new kind of section, add a layout to `landing_sections`, add its name to the list in `landing-sections.php`, create `template-parts/landing-<layout>.php` and its CSS file, and seed it.

## SCF workflow

1. SCF loads and saves field groups as JSON in this theme's `acf-json/` folder by default, because the folder exists. Don't add a custom save path.
2. Name groups `group_triztek_<section>` and keys `field_triztek_<name>`. Prefix field names with the section, such as `services_hero_heading`, so names never clash between groups.
3. Set the location rule to the page template (`page-templates/about-us.php`), the post type (`triztek_service`) or to the `triztek-settings` options page for site-wide content.
4. In templates, read values with `get_field()` and escape them (`esc_html`, `esc_url`, `wp_kses_post`). Hide a section when its heading field is empty, as the existing parts do.
5. Image fields return an ID (use `wp_get_attachment_image()`); link fields return an array (use `triztek_link()`).
6. When a template is edited only through fields, add it to the `$templates` list in `triztek_disable_home_block_editor()`.
7. When you add or change fields, add sample values for them in `tests/seed.php`, so Playground renders the section.
8. On the Studio site, the JSON files appear under Custom Fields > Field Groups > Sync available. Sync them there to load changes into the database.

## Verify steps

Every page or section change is checked in a real browser before it's done:

1. `npm ci` (first time), then `npx playwright install --with-deps chromium`.
2. `npm run verify`: starts WordPress Playground with `tests/blueprint.json` (installs Secure Custom Fields and Contact Form 7, activates this theme, runs `tests/seed.php`), waits for `/services/`, then saves full-page screenshots of the Crystal Reports, SAP Business One Cloud and Process Manufacturing pages and the Services listing at 375, 768 and 1440px to `tests/screenshots/` and stops Playground. Pass paths to check other pages: `npm run verify -- /services/ /about-us/`.
3. Or run the two halves yourself: `npm run playground` in one terminal, `npm run shots` in another. Behind a proxy, start Playground with `NODE_USE_ENV_PROXY=1 npm run playground`, because Node's fetch ignores `HTTPS_PROXY` otherwise.
4. The run fails if a page returns an HTTP error, prints a PHP error or logs a JavaScript error. `tests/screenshots/report.json` lists what was saved and any problems.
5. Compare the screenshots with the Figma frame at the same widths and fix differences before calling the work done.
6. `tests/screenshots/` is ignored by git. To show screenshots in a pull request, commit them to the branch under `docs/screenshots/` or attach them to the PR.

## Cloud runs

- Work on a `claude/` branch and open a pull request. Never push to `master`, never force-push, and never merge.
- Never commit `wp-config.php`, `uploads/`, a database dump, `.env` files or `node_modules/`.
- Playground is the only WordPress a cloud run has. It starts empty each time and is filled by `tests/seed.php`, so seed every field a page needs.
- The Contact Form 7 forms in `tests/seed.php` are close copies, not the real forms on the Studio site.
