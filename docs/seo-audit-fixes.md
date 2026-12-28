# SEO audit fixes — 28 December 2026

Changes implement the supplied Granny Annexe live SEO audit in this Laravel project. Production has not been deployed or changed.

## Coverage

| Audit IDs | Implemented change |
| --- | --- |
| SEO-01–04, 08, 20 | One application redirect combines the production HTTPS/www origin, index.php removal, trailing slash normalization and known retired service/contact/testimonial paths. Query parameters are retained. Unknown services return 404. Internal service links use the current URL; CMS contact links are repaired. |
| SEO-05–06 | Blank blog metadata falls back to the current article and a plain-text summary. BlogPosting, WebPage, ImageObject and breadcrumbs use the actual article, image, URL and record timestamps. The CMS repair command fills blank fields. |
| SEO-07 | Garden Retreat metadata, service identity, captions and copied model references now describe the 6.5m x 6.5m one-bedroom Retreat. |
| SEO-09–10 | All nine preferred testimonial URLs are in the sitemap. The contact token endpoint is excluded from both sitemap and llms.txt, and returns noindex. |
| SEO-11 | Confirmation references are validated against the submitting session. Invalid references return 404. Valid pages have a title, noindex,follow and private/no-store caching. |
| SEO-12–16 | Blog listing uses Blog schema. Service schema uses the current record and canonical route. Lodge providers identify the company. Company references consistently use #organization. Placeholder organization email is omitted, and the logo comes from the existing site setting. |
| SEO-17–19 | Services description added. GTM noscript moved into body. Malformed direct GA loader removed; existing GTM remains the single analytics integration. |
| SEO-21–22 | Team page has a descriptive H1; duplicate service microformat H1 changed to H2. FAQ schema uses the same published records as the visible answers. |
| SEO-23 | One local Swiper 11.1.14 CSS/JS pair and one local Font Awesome 6.6 stylesheet remain. Swiper is available before existing inline initializers. |
| SEO-24–25 | Below-fold images in audited templates use lazy loading; main hero images remain eager. Intrinsic dimensions and responsive variants reserve image space. |
| SEO-26 | Studio/Retreat and testimonial titles shortened while retaining model/location information. Existing descriptive article titles remain editorial content; a character threshold alone does not justify truncating them. |
| SEO-27 | Relevant page images or a site-wide annexe image provide social previews. Existing article-specific images are retained. Shared title/description fallbacks cover testimonial pages. |
| SEO-28 | Broken service artwork references replaced with existing assets; schema logo uses the configured logo, and article images use the current record instead of the nonexistent WordPress image. |
| SEO-29 | Responsive WebP derivatives generated for all 16 audit-listed large images, plus relevant model/testimonial images. Original uploads are preserved. 77 source images total: their largest delivery variants total 13,174,094 bytes versus 210,104,716 source bytes (93.7% smaller). This is an asset-size comparison, not a measured page-speed improvement. |

## Deployment

1. Deploy code, `config/seo-images.php`, and **all of `public/seo-images/` together**. Original media folders are ignored by Git; generated derivatives are deliberately tracked separately.
2. Set production `APP_URL=https://www.grannyannexecompany.co.uk`.
3. If the origin is behind a reverse proxy, configure `TRUSTED_PROXIES` with the actual trusted proxy IPs/CIDRs, comma-separated, so forwarded HTTPS is recognized. Do not use arbitrary untrusted client headers. Check the CDN/origin redirects and avoid conflicting rules or HTTPS loops. TLS should remain enabled to the origin.
4. Clear stale configuration, preview CMS repairs, then save them:

   ```sh
   php artisan config:clear
   php artisan seo:repair-content
   php artisan seo:repair-content --write
   php artisan config:cache
   php artisan view:cache
   ```

   The repair was already applied to this local database: four articles received missing metadata and one received the corrected contact link. It does not republish the articles or change their timestamps. Re-running is idempotent.
5. Purge cached HTML at the CDN, including old aliases and the sitemap. Confirmation and token endpoints must not be cached.
6. Retest HTTP/www/non-www, index.php, trailing slashes and aliases on production. Expect a permanent redirect to the preferred URL, then 200. Unknown services and made-up confirmation URLs should return 404.

## Validation and remaining live checks

- `php artisan test`: 12 tests pass, including six new SEO regression tests and existing CSRF tests.
- `php artisan view:cache`: passes. `git diff --check`: passes.
- Local sitemap crawl: 67 pages; no missing/duplicate descriptions, blank titles, incorrect H1 counts or JSON-LD syntax failures. Local content inventory differs from the audit's 68 live pages.
- Two source images missing locally were downloaded from their exact public audit URLs for derivative generation. Some other pre-existing blog media referenced by local CMS content is absent from this checkout; the crawl distinguishes local missing files from production failures.
- Browser automation was unavailable, so interactive slider/icon behavior and mobile layout need a rendered-browser retest. No Lighthouse/Core Web Vitals result is claimed.
- Verify GA4 events once per action in GTM Preview/Tag Assistant and DebugView. The GTM container's private configuration was not accessible here.
- After deployment, verify selected canonicals and sitemap processing in Search Console, social preview images, schema content and mobile field performance.

To rebuild derivatives when original assets change, install Pillow and run `python scripts/optimize-seo-images.py` from the repository root. Review image quality and commit the generated manifest/assets together.
