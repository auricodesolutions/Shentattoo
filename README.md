# Shen Studio — PHP admin and MySQL

Start MySQL in XAMPP on port **3306**. Database **shentattoo_db** and tables are created automatically on first access. Connection settings are in `admin/database.php` (defaults: 127.0.0.1, root, empty password); environment variables DB_HOST, DB_PORT, DB_USER and DB_PASSWORD override them. Use a dedicated database user for production. Existing SQLite data is imported once; back up old SQLite files before removing them.

Run `npm run build`, then `./start-local.ps1`. Open http://127.0.0.1:8091/admin/ and http://127.0.0.1:8091/. First administrator setup is available only from localhost. Existing migrated accounts keep their passwords.

Portfolio: 40 total images, Tattoo and Piercing categories. Use the pin icon on portfolio cards to select up to 8 homepage images. Unpinned published images appear on the full portfolio page. Collection: 50 total items; pin up to 4 to the homepage. Hidden items never appear publicly, even when pinned. Refresh the website after admin changes.

Uploads: maximum 2 MB, JPG/PNG/WebP input, up to 20 megapixels and 8000 px per side. PHP GD converts new uploads to WebP quality 80 and resizes proportionally to at most 1600 px. Existing images remain unchanged. The local startup script enables GD. Enable GD on production PHP too.

Back up MySQL and uploads/admin together. Deploy dist at the web document root. Apache must honor .htaccess and use HTTPS in production. The frontend reads api/content.php; visitor reviews go to api/review_submit.php for approval. The sidebar scrolls on smaller-height screens.

SEO: Apache rewrites /sitemap.xml to api/sitemap.php (current published products) and /shop/{slug}/ to api/product_page.php (database-backed initial metadata). Enable mod_rewrite and AllowOverride All. Run node scripts/check-build.js after each build. See UI-SEO-REPORT.md for validation and production limitations.

