# Security Checklist — Product Management System (Homework 14)

## 1. CSRF Protection
- [x] Token generated per session (`bin2hex(random_bytes(32))` in `app/core/Csrf.php`)
- [x] Token embedded in all forms via `Csrf::field()` (login, register, profile, change-password, product create/edit, category create/edit)
- [x] Token validated on all POST requests globally in `public/index.php` via `Csrf::verifyOrAbort()` using `hash_equals()`, returning HTTP 403 Forbidden if invalid

## 2. XSS Prevention
- [x] All dynamic output escaped with `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`
- [x] List of files audited:
  - `app/views/layout.php`
  - `app/views/auth/login.php`, `app/views/auth/register.php`
  - `app/views/user/profile.php`, `app/views/user/change-password.php`
  - `app/views/products/index.php`, `app/views/products/create.php`, `app/views/products/edit.php`
  - `app/views/categories/index.php`, `app/views/categories/create.php`, `app/views/categories/edit.php`

## 3. SQL Injection Prevention
- [x] All queries use PDO prepared statements with bound parameters (`:param`)
- [x] PDO `ATTR_EMULATE_PREPARES` explicitly set to `false` in `app/core/Database.php`
- [x] List of models/queries verified: `UserModel.php`, `ProductModel.php`, `CategoryModel.php`

## 4. Security Headers
- [x] `X-Content-Type-Options: nosniff`
- [x] `X-Frame-Options: DENY`
- [x] `X-XSS-Protection: 1; mode=block`
- [x] `Referrer-Policy: strict-origin-when-cross-origin`
- [x] `Content-Security-Policy` configured in `app/core/Security.php` and sent on every response

## 5. Rate Limiting
- [x] Max 5 failed login attempts per 15 minutes per IP (`app/core/RateLimiter.php`)
- [x] Lockout message displayed with remaining minutes
- [x] Counter resets automatically upon successful login

## 6. File Upload Security
- [x] Extension allowlist (`jpg`, `jpeg`, `png`, `gif`)
- [x] Real MIME type validation with `finfo_file()`
- [x] Image integrity verification with `getimagesize()`
- [x] Max file size enforced (2 MB) and randomized hex filenames (`bin2hex(random_bytes(16))`)
- [x] Upload directory protected against script execution via `public/uploads/.htaccess`

## 7. Authentication Security
- [x] `password_hash()` with `PASSWORD_DEFAULT` and `password_verify()`
- [x] `session_regenerate_id(true)` on login to prevent session fixation
- [x] Remember-me tokens stored as SHA-256 hashes in DB with `HttpOnly` and `SameSite=Lax` cookie flags

## 8. Additional Measures
- [x] Generic login error messages (no username enumeration)
- [x] Database credentials isolated in `config/database.php`