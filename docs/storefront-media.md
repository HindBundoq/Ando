# Storefront photos and videos

The public storefront uses local assets and existing product/store uploads. No external image service or generated images are required.

| Section | File |
| --- | --- |
| Home background video | public/videos/christmas.mp4 |
| Discover hero photo | public/images/discover/hero.webp (or .jpg/.png) |
| Occasions hero photo | public/images/occasions/hero.webp |
| Stores hero photo or video | public/images/stores/hero.webp (or .jpg/.png/.mp4) |
| Product details hero photo or video | public/images/products/hero.webp (or .jpg/.png/.mp4) |
| Occasion cards | public/images/occasions/{occasion-slug}.webp |

Occasion slugs: christmas, ramadan, new-year, independence-day, valentines-day, mothers-day, eid-al-fitr, teachers-day, eid-al-adha, palm-sunday, jordanian-flag-day.

Create directories as needed. Use licensed photographs and videos (or your own). Prefer landscape images around 1600 × 900 for heroes and 800 × 600 for occasion cards. Keep videos short, compressed, and suitable for silent looping.

Existing SVG occasion artwork and solid hero backgrounds are temporary fallbacks. Product photos and store logos continue to use the existing database image paths and public storage uploads. Run `php artisan storage:link` if the storage link is missing.

No photo or video binary is included by this change. Supply actual media files before marking the real-media task complete.
