# Atelier Vasseur Lind

A bilingual site (French and English) for a two-person architecture studio in Nantes, built only with [Loopress](https://loopress.dev) resources: no custom plugin, no code typed in wp-admin. It runs on a block theme (Twenty Twenty-Five, through a Loopress child theme), with Polylang for the two languages, Yoast SEO and a WPForms contact form.

Screenshots of every page, desktop and 360 px wide: `docs/screenshots/`.

## What's inside

| Resource | Where |
|----------|-------|
| Pages, four per language (`home`/`home-en`, `projets`/`projects`, `atelier`/`studio`, `contact`/`enquiries`) | `pages/` |
| Page template, header and footer parts | `theme/templates/`, `theme/parts/` |
| Global Styles: palette, the two families, the fluid type scale | `theme/twentytwentyfive-global-styles.json` |
| Theme CSS, the self-hosted fonts, the project photos | `theme/css/`, `theme/fonts/`, `theme/img/` |
| `loopress/site-nav`, a dynamic block: studio name, menu and language switch in the language of the page, used by both parts | `blocks/site-nav/` |
| `loopress/studio-address`, a block pattern: the address, referenced by the footer and both contact pages | `patterns/` |
| The contact form, once per language | `forms/` |
| Polylang, Yoast SEO and WPForms Lite, pinned; Twenty Twenty-Five, pinned | `loopress.json` |
| Site title, tagline, permalinks, Polylang settings, Yoast title templates (`wpseo_titles`) | `options/` |
| Page languages and translations for Polylang | `hooks/translations.php` |
| `[studio_form title="..."]`, the form found by its title | `hooks/forms.php` |
| Meta descriptions of the pages, for Yoast | `hooks/seo.php` |

The two languages themselves are Polylang terms, not configuration Loopress ships: `content/seed.py` creates them once per site through Polylang's REST API.

## Deploy it on a site

On a WordPress 7.0+ site with Twenty Twenty-Five and Loopress Full:

```bash
lps plugin push --force              # only if a pinned plugin is already installed outside Loopress
lps push                             # plugins, hooks, block, forms, pattern, child theme (activated), Global Styles, pages, options
lps form push --allow-notifications  # the forms' confirmation messages, which `lps push` leaves alone
python3 content/seed.py https://site.example admin "<application password>" [ca-file]
lps diff                             # Everything is in sync.
```

The first page request after the seed links each French page to its English translation (`hooks/translations.php`). The seed is idempotent: it skips a language that already exists.

On a fresh site, `lps form push` creates the forms under new ids and renames `forms/<id>-<slug>.json` to match: commit the rename or discard it, the pages find the forms by title.

## Polylang and Yoast through push and pull

| Data | Where it lives | Covered |
|------|----------------|---------|
| Polylang settings (URL format, default language, front page per language) | the `polylang` option | Yes, `options/polylang.json`. It also holds `first_activation` and `version`, copied as they are. |
| The languages | `language` terms | No. Seeded by `content/seed.py`. |
| Each page's language and its translations | `language` and `post_translations` terms on the pages | No. Set by `hooks/translations.php` from a slug map. |
| Strings translations (the tagline in English, for example) | a `polylang_mo` post per language | No. The tagline stays French on English pages. |
| Yoast title templates, separator, organization name | the `wpseo_titles` option | Yes, `options/wpseo_titles.json` |
| Other Yoast settings (indexing state, first activation, feature toggles) | the `wpseo` option | Not tracked: mostly per install state. |
| Yoast title and description of a page | post meta (`_yoast_wpseo_*`) | No, a page file has no field for them. Descriptions come from `hooks/seo.php` instead. |
| Yoast indexables | Yoast's own tables | No. Rebuilt by Yoast from the content. |

## Limits

- **Theme rollback**: the child theme with its photos and fonts is over the snapshot size limit, so `lps theme child push` warns that it cannot store a rollback snapshot.
- **Polylang slugs**: Polylang (free) refuses the same slug in two languages, so the English pages have their own (`projects`, `studio`, `enquiries`, `home-en`). `home-en` is served at `/en/`.
- **WPForms styles**: the form fields are restyled from `theme/css/components.css`, with `!important` to win over WPForms' own stylesheet.

## Type and photos

Instrument Serif and Instrument Sans, by [Instrument](https://github.com/Instrument), [SIL Open Font License](https://openfontlicense.org) (`theme/fonts/OFL-*.txt`), Latin subset from Google Fonts, served from the child theme.

All photos from Wikimedia Commons, CC0: no attribution required, credited here anyway. Each one is cropped for its place on the page.

| File | Source |
|------|--------|
| `theme/img/maison-sous-les-pins.jpg` (cropped to 4:5) | [Youlbury House - Modern Architectural Solitude.jpg](https://commons.wikimedia.org/wiki/File:Youlbury_House_-_Modern_Architectural_Solitude.jpg) |
| `theme/img/cabane-d-hiver.jpg` (cropped to 2:1) | [Timber lined house interior - Tasmanian House II.jpg](https://commons.wikimedia.org/wiki/File:Timber_lined_house_interior_-_Tasmanian_House_II.jpg) |
| `theme/img/maison-de-pecheur.jpg` (cropped to 4:5) | [Facade at Gamla Strandgatan 31, Gamlestan, Lysekil.jpg](https://commons.wikimedia.org/wiki/File:Facade_at_Gamla_Strandgatan_31,_Gamlestan,_Lysekil.jpg) |
| `theme/img/grange-bellevue.jpg` (cropped to 3:2) | [Stone wall old farm Dordogne.jpg](https://commons.wikimedia.org/wiki/File:Stone_wall_old_farm_Dordogne.jpg) |
| `theme/img/observatoire.jpg` (cropped to 1:1) | [Corner of observation deck at Nørre Vorupør.jpg](https://commons.wikimedia.org/wiki/File:Corner_of_observation_deck_at_N%C3%B8rre_Vorup%C3%B8r.jpg) |

The studio, its partners, address and projects are fictional.
