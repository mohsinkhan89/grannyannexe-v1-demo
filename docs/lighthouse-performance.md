# Lighthouse performance changes

The shared report tests `https://www.grannyannexecompany.co.uk/` in mobile mode.
Local reports and screenshots are saved in `output/lighthouse/` (excluded from Git).
Local results do not certify the deployed site; rerun the live URL after deployment.

## What changed

- The same five hero photographs now use responsive WebP variants. The first image
  has high priority; other slides and thumbnails load lazily. Their wrappers,
  image order, crop rules and full-width slider layout are retained.
- Large comfort-section images also use the generated variants.
- Styles are minified and combined in their original cascade order, with separate
  home/site bundles to preserve the homepage slider override. No selectors are purged.
- Existing Google Fonts are hosted locally with their open-source licenses.
- Common Font Awesome icons use small font subsets; complete fonts remain
  fallbacks for any additional glyphs introduced through future CMS content.
- Only one Swiper JavaScript version loads. The hero initializes at DOM readiness;
  below-fold sliders and desktop text effects initialize near the viewport.
- Small screens and reduced-motion preferences display decorative content in its
  static position. Sliders, menus, galleries and booking controls remain interactive.
- Calendly loads when booking is opened, with a direct booking-page fallback.
  Homepage videos no longer preload metadata before the player is opened.
- Tracking follows the existing cookie choice. Previously the Decline button also
  accepted cookies. Accept loads GTM, Meta and HubSpot once; Decline loads none of
  those scripts and persists the choice. Returning accepted visitors retain tracking.
- Added a single main landmark, corrected decorative image fitting and commented
  the unsupported `llms` robots directive.
- Apache gzip and static-asset cache directives are included in `public/.htaccess`.

## Build and deploy

Commit/deploy the new CSS bundles, JS helpers, `public/seo-images`, font files,
font CSS, manifest and Blade changes together. The server does not need Node/Python
when the generated assets are deployed.

After changing CSS sources, run from the repository root:

```powershell
npm ci --prefix scripts/performance
node scripts/performance/build.mjs
```

Regenerate image variants with `python scripts/optimize-seo-images.py` (Pillow
required). The font download script is only needed when intentionally refreshing
the vendored fonts; update the Albert Sans preload if its reported filename changes.
To refresh icon subsets after adding icons, install the pinned requirements with
`python -m pip install --target scripts/performance/python-packages -r scripts/performance/requirements.txt`,
run `python scripts/performance/subset-icons.py`, then rebuild the CSS bundles.
New icons continue to work via the complete font fallback before rebuilding.

On the production host:

1. Enable Apache `mod_deflate` and `mod_expires`, and allow the public `.htaccess`.
   For Nginx, apply equivalent gzip/cache settings in the virtual host.
2. Enable PHP OPcache. A typical configuration is `opcache.enable=1`,
   `opcache.memory_consumption=128`, `opcache.validate_timestamps=1`.
   Restart PHP after changing its extension/OPcache configuration.
3. Set the correct production environment and `APP_DEBUG=false`, then run
   `php artisan config:cache` and `php artisan view:cache`.
4. Purge any host/CDN HTML cache. Verify HTML/CSS have `Content-Encoding: gzip`
   or `br` and static assets have a nonzero `Cache-Control: max-age`.
5. Recheck the live URL in both mobile and desktop Lighthouse modes. Also test
   an accepted-consent visit, because analytics intentionally loads in that state.

The PHP development server (`artisan serve`) does not apply Apache `.htaccess`.
Local production-style checks used isolated Apache on port 8012 with gzip,
static caching and OPcache; the user's global Apache/PHP configuration was not changed.

## Validation

Final local Lighthouse 13.0.1 results (28 December 2026, fresh consent state):

| Mode | Performance | Accessibility | Best Practices | SEO |
| --- | ---: | ---: | ---: | ---: |
| Mobile | 71 | 94 | 100 | 92 |
| Desktop | 84 | 94 | 100 | 92 |

Reports: `output/lighthouse/mobile-final-verified.report.html` and
`output/lighthouse/desktop-final-verified.report.html`, with matching JSON files.
These used Edge's Chromium engine, default Lighthouse simulated throttling and
the isolated Apache configuration above. Full-page diagnostic screenshots were
disabled to reduce memory usage; the scoring audits were unchanged.
Scores vary with server response, device load and third-party tracking after consent.

`php artisan test`: 12 passing tests. Browser checks are reproducible with:

```powershell
$env:AUDIT_URL='http://127.0.0.1:8012'
node scripts/performance/check-browser.mjs
```

The browser script exercises hero navigation, deferred widgets on scroll,
cookie decline/reload/accept, booking popup, mobile navigation, and studio
specification-card layout. It does not submit a booking or a contact form.
The final isolated Chrome run passed these checks with no JavaScript errors;
all three studio specification cards retained their block layout, and the
mobile viewport had no horizontal overflow. Mobile hero cover images retain
at least a 960-pixel source to avoid blurry tall crops on low-DPI screens.

Run Lighthouse sequentially, without simultaneous browser tests, to avoid resource
contention. This workstation encountered a Windows paging-file exhaustion error
during concurrent validation; that failed test run is not a passing result.
