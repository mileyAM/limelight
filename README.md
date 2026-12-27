# LimeLight

A bold, multi-page WordPress theme for music creators and performers. Green-dominant design with lime accents, oversized display typography, edge-to-edge sections, full responsiveness, a built-in music player, demo content, and a store ready for digital downloads.

## Features

- **Bold green design system** — near-black backgrounds, green (`#00e676`) primary, lime (`#c6ff4a`) accents, Anton display type with oversized headlines.
- **Edge-to-edge sections**, fully responsive with a mobile navigation toggle.
- **Releases post type** — add music with cover art, a stream/buy link (Spotify, YouTube, Bandcamp…) and an **MP3 audio URL that renders a built-in music player** on the release page. Singles live at `/music/<release-name>`; the Music page lists them all.
- **Events post type** — tour dates with date, venue and ticket URL, split into upcoming and past shows. Singles live at `/events/<event-name>`; the Events page lists them all.
- **Demo content included** — pre-built Home, About, Contact, Music, Events and Store pages plus sample releases and tour dates, importable in a few clicks (see below).
- **Store powered by WooCommerce** — sell digital downloads (beats, sample packs, presets) and merch. WooCommerce is a **separate free plugin** you install (see below); themes cannot bundle plugins.
- **Booking / contact form** — working enquiry form emailed to the site admin address, with spam honeypot.
- **Customizer options** — hero background image, hero headline override, and social links (Instagram, YouTube, TikTok, Spotify, X/Twitter).
- Blog, search, comments, 404 and archive templates included.

## Quick start with demo content

1. Upload and activate **LimeLight** (see Installation below).
2. Go to **Tools → Import → WordPress** (install the importer if WordPress asks).
3. Upload `demo-content/limelight-demo-content.xml` from this theme folder and run the importer. When asked, assign the content to your user account.
4. Go to **Settings → Reading** and set **Your homepage displays → A static page → Home**.
5. Go to **Appearance → Menus**, create a menu and add the imported pages (Home, About, Music, Events, Store, Contact) to the **Primary Menu** location.
6. Edit everything: pages, releases and events are all normal WordPress content. The sample release audio uses [SoundHelix demo tracks](https://www.soundhelix.com/examples/mp3/) — replace the audio URLs with your own MP3s in **Releases → Edit → Release / Stream Link** box.

The demo file contains no images; add featured images (cover art, portrait, stage shots) to make it yours.

## Installation

1. Copy this directory to `wp-content/themes/limelight` (or zip and upload via **Appearance → Themes → Add New → Upload**).
2. Activate **LimeLight** under **Appearance → Themes**.
3. Import the demo content (above) or build pages manually.
4. Set up menus under **Appearance → Menus** (Primary Menu and Footer Menu).

## Page setup (manual, without demo content)

Create these pages and assign the matching page template in the page editor's **Template** panel:

| Page slug | Template |
| --- | --- |
| `home` | Default — then set as static homepage under Settings → Reading |
| `about` | Default (used by the homepage About section) |
| `music` | Music |
| `events` | Events / Tour Dates |
| `store` | Store |
| `contact` | Booking / Contact |

The homepage automatically shows latest releases, upcoming shows, store products and an About section (from the `about` page) when they exist.

## Music player

1. Host your MP3 somewhere (your site's Media Library, or an external file URL).
2. Edit a release and paste the MP3 URL into **Audio file URL (MP3)** in the Release / Stream Link box.
3. The release page now shows a styled **Now Playing** player above the listen button.

## Store with digital downloads (WooCommerce)

1. Install and activate the free **WooCommerce** plugin: **Plugins → Add New → WooCommerce → Install Now → Activate**. (It is not bundled with the theme — WordPress.org rules do not allow themes to include plugins.)
2. Go to **WooCommerce → Settings** and complete the setup wizard.
3. Go to **Products → Add New**, add a price, then check **Downloadable** and attach the file (beats `.wav`/`.mp3`, sample packs `.zip`, presets…).
4. Publish — customers get the download by email immediately after checkout.

The Store page template lists products automatically. The homepage store section shows the latest four products.

## Booking form

The Booking / Contact template posts to the site admin email (Settings → General → Administration Email Address). Test it after setup.

## Customizer

**Appearance → Customize**:

- **LimeLight Hero** — background image and headline override.
- **Social Links** — URLs displayed in the footer and contact page.
