# SHEN TATTOO — Admin Dashboard (PHP + MySQL)

This package adds an **Admin Dashboard** to manage:
- Tattoo Ideas images (CRUD) — shows **20** images on the Tattoo Ideas page
- Gallery images (CRUD)
- Bookings (Visitors submit → Admin approve / reject / delete)
- Reviews (Visitors submit → Admin approve / hide / delete)
- Admin login (MySQL)

## Requirements
- XAMPP (Apache + MySQL + PHP 8+)
- phpMyAdmin

## 1) Setup Database
1. Open phpMyAdmin
2. Import: `schema.sql`
3. Database name: `shentattoo_db`

## 2) Configure DB Connection
Edit: `config/db.php`
- host: localhost
- user: root
- pass: (empty by default in XAMPP)

## 3) Create First Admin (One-time)
Open in browser:
- `http://localhost/SHENTATTOO_ADMIN_PACKAGE/admin/create_admin.php`

It will create:
- Email: `admin@shentattoo.com`
- Password: `ChangeMe@123`

✅ After creating admin, **delete**:
- `admin/create_admin.php`

## 4) Admin Login
- `http://localhost/SHENTATTOO_ADMIN_PACKAGE/admin/login.php`

## 5) Website Pages (Dynamic)
- `index.html` loads approved reviews + gallery preview
- `tattoo_ideas.html` loads **20** ideas from DB
- `gallery.html` loads gallery from DB
- `booking.html` posts to `api/booking_submit.php`

## Notes
- Uploaded images are saved to:
  - `uploads/ideas/`
  - `uploads/gallery/`
- `uploads/.htaccess` blocks folder listing & scripts.
- If you upload to a Linux server, folder names are case-sensitive.
