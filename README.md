# LimeLight

A bold, multi-page WordPress theme for music creators and performers. Green-dominant design with lime accents, oversized display typography, edge-to-edge sections, full responsiveness, and a store ready for digital downloads.

## Features

- **Bold green design system** — near-black backgrounds, green (`#00e676`) primary, lime (`#c6ff4a`) accents, Anton display type with oversized headlines.
- **Edge-to-edge sections**, fully responsive with a mobile navigation toggle.
- **Releases post type** — add music with cover art and a stream/buy link (Spotify, YouTube, Bandcamp…). Public archive at `/music`.
- **Events post type** — tour dates with date, venue and ticket URL. Upcoming/past separation. Public archive at `/events`.
- **Store powered by WooCommerce** — sell digital downloads (beats, sample packs, presets) and merch.
- **Booking / contact form** — working enquiry form emailed to the site admin address, with spam honeypot.
- **Customizer options** — hero background image, hero headline override, and social links (Instagram, YouTube, TikTok, Spotify, X/Twitter).
- Blog, search, comments, 404 and archive templates included.

## Installation

1. Copy this directory to `wp-content/themes/limelight` (or zip and upload via **Appearance → Themes → Add New → Upload**).
2. Activate **LimeLight** under **Appearance → Themes**.
3. Set up menus under **Appearance → Menus** (Primary Menu and Footer Menu).

## Page setup (recommended)

Create these pages and assign the matching page template in the page editor's **Template** panel:

| Page slug | Template |
| --- | --- |
| `music` | Music |
| `events` | Events / Tour Dates |
| `store` | Store |
| `contact` | Booking / Contact |
| `about` | Default (used by the homepage About section) |

The homepage automatically shows latest releases, upcoming shows, store products and an About section (from the `about` page) when they exist.

## Store with digital downloads

1. Install and activate **WooCommerce**.
2. Go to **Products → Add New**.
3. Add a price, then check **Downloadable** and attach the file (beats `.wav`/`.mp3`, sample packs `.zip`, presets…).
4. Publish — customers get the download by email immediately after checkout.

The Store page template lists products automatically. The homepage store section shows the latest four products.

## Booking form

The Booking / Contact template posts to the site admin email (Settings → General → Administration Email Address). Test it after setup.

## Customizer

**Appearance → Customize**:

- **LimeLight Hero** — background image and headline override.
- **Social Links** — URLs displayed in the footer and contact page.
