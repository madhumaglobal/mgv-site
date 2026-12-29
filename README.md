# MGV Site

Self-hosted PHP CMS for websites and blogs. This repository is the application source plus a first-run installer so the project can be downloaded and installed on shared hosting or a VPS. Ecommerce is a separate MGV product.

**Version:** 0.1.0

## Requirements

- PHP 8.2 or newer
- MySQL 5.7+ or MariaDB 10.3+
- Apache with `mod_rewrite`, or nginx with PHP-FPM
- PHP extensions: `mysqli`, `gd`, `mbstring`, `intl`, `curl`, `openssl`, `zip`, `json`
- Composer, if `vendor/` is not already included in the download

The database user needs permission to create tables in an **empty** database.

This release runs on CodeIgniter 4.7.7. The CMS modules, installer, and admin panel keep their existing URLs and workflows.

## Quick install

1. Upload the project files to your hosting account. Point the domain document root at this folder. If `vendor/` is missing, run `composer install --no-dev` in the project folder.
2. Create an empty MySQL database and user.
3. Make these folders writable: the project folder, `application/config`, `application/cache`, `application/logs`, `uploads`, `captcha`, `writable`, and `writable/session`.
4. Open the site in a browser. The setup screen appears on a new copy.
5. Enter the database details, the site name, the public site URL, and the first administrator username, email, and password. The password needs at least 10 characters.
6. Submit the form. Setup imports the starter website, writes the database settings, and signs the installation as complete.

When setup finishes, open `/admin/login` and sign in with the administrator account you created.

Setup will not run again after `writable/installed.lock` exists. If setup fails halfway, empty the database, remove `application/config/database.php` if it was created, and start again.

See [INSTALL.md](INSTALL.md) for cPanel, Apache, and nginx notes.

## After installation

- Open **Updates** in the admin menu to check for a newer release. Update now saves a backup, installs the release, and restores the backup if the update does not finish. Database settings and uploaded files stay in place.
- Open **Pro license** to activate a license key from Madhuma Global. The free core stays available either way.
- Open **Support** to sign in with a Madhuma Global account, create a ticket, and follow replies.

A notice stays on admin pages when a newer release is available. If Madhuma Global cannot be reached, the site keeps running.

## Local development

```bash
# create an empty database
mysql -u root -e "CREATE DATABASE mgv_site CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# run with PHP 8.2+
php -S 127.0.0.1:8090 router.php
```

Then open [http://127.0.0.1:8090/](http://127.0.0.1:8090/) and complete the setup screen.

If this copy is already installed, open `/admin/login`.

## What is included

- Public website renderer (`application/modules/web`)
- Admin CMS, users, media, menus, and contact forms
- First-run installer and `database/install.sql`
- Admin updates, Pro license activation, and Madhuma Global support tickets

## License

Application source in this project is released under the MIT License. See [LICENSE](LICENSE). Bundled third-party libraries keep their original licenses.
