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
