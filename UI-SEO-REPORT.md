# UI and SEO verification

Implemented: faster preloader; duplicate font request removed; image decoding and lazy loading improvements; global keyboard skip link and visible focus; mobile menu initial focus, focus wrapping and Escape handling; touch target and reduced motion styles; compact inline expanding reviews; smaller testimonial endpoint polled every 30 seconds only while the tab is visible, with no rerenders for unchanged data.

SEO: unique titles/descriptions and canonical URLs in generated HTML for five main routes and the 17 bundled catalogue routes; Open Graph and Twitter cards; local studio JSON-LD using existing site contact details; runtime metadata for database-managed products; invalid product routes marked noindex after rendering; robots and primary-route sitemap packaged in dist. No invented pricing, reviews or rating schema added. Domain: https://shentattoo.com.

Checks: production build; PHP syntax for testimonials endpoint; browser checks of Home, Portfolio, Collection, Reviews, Booking and a product page at mobile/tablet/desktop widths (320, 768, 1440), plus mobile navigation at 390. No horizontal overflow in tested views. Headings/alt attributes checked; review heading confirmed after data finished loading. No console errors reported during the page checks. Screenshots inspected for the mobile collection layout.

Run `node scripts/check-build.js` after building to verify static metadata and referenced entry assets.

Production limitations: this remains a React client-rendered site. Apache rewrite rules now serve database-backed product metadata before JavaScript and a live sitemap including published products. These require AllowOverride and mod_rewrite on the host; the PHP development server ignores .htaccess. The static sitemap remains a primary-route fallback. SEO indexing, real-user Core Web Vitals, search rankings, slow-network performance and real-device behavior require testing on the deployed HTTPS domain. This audit is not a guaranteed Lighthouse score or complete accessibility certification. Confirm business contact information before publishing. Hosting/database configuration, backups and final content approval remain deployment tasks.

