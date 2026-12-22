# Installation guide

This guide is for installing MGV Site on shared hosting or a VPS.

## 1. Server requirements

| Component | Requirement |
| --- | --- |
| PHP | 8.2 or newer |
| Framework | CodeIgniter 4.7.7 |
| Database | MySQL 5.7+ or MariaDB 10.3+ |
| Web server | Apache `mod_rewrite` or nginx |
| PHP extensions | mysqli, gd, mbstring, intl, curl, openssl, zip, json |

If `vendor/` is not in the download, run `composer install --no-dev` in the project folder before opening the site.

## 2. Upload files

Upload the project so `index.php` is in the domain document root.

Keep `.htaccess` in that same folder. It sends pretty URLs to `index.php`.

On nginx, use a config similar to:

```nginx
server {
    listen 80;
    server_name example.com www.example.com;
    root /var/www/example.com;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include fastcgi.conf;
        fastcgi_pass unix:/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
    }

    location ~* /(application|app|vendor|writable)/ {
        deny all;
    }
}
```

## 3. Create the database

### cPanel

1. Open **MySQL Databases**.
2. Create a database, for example `username_mgvsite`.
3. Create a user and assign it **All Privileges** on that database.
4. Leave the database **empty**. The setup screen imports the starter tables.

### Command line

```bash
mysql -u DB_USER -p -e "CREATE DATABASE mgv_site CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

## 4. Permissions

These paths must be writable by PHP:

- `application/config`
- `application/cache`
- `application/logs`
- `uploads`
- `captcha`
- `writable`
- `writable/cache`
- `writable/session`
- `writable/updates`
- `writable/backups`

On most shared hosts, `755` for folders and `644` for files is enough. If uploads fail, try `775` on `uploads` and `captcha`.

## 5. Run setup

Open `https://example.com/` in a browser. A new copy shows **Install MGV Site**.

Enter:

- Database host, port, name, user, and password
- Site name
- Full site URL, including `https://`
- Administrator username, email, and password

Setup imports `database/install.sql`, writes `application/config/database.php`, sets the site domain, and creates `writable/installed.lock`.

When setup finishes, open `https://example.com/admin/login` and sign in with the administrator account you created.

Do not open setup again on a site that is already installed.

### Manual install (optional)

If you prefer the command line:

```bash
mysql -u DB_USER -p mgv_site < database/install.sql
cp application/config/database.php.example application/config/database.php
```

Edit the database credentials, set `TOP_LEVEL_WILDCARD_DOMAIN` in `application/config/qm_constants.php`, and update the site domain:

```sql
UPDATE sites SET domain = 'example.com', title = 'My Website' WHERE id = 1;
UPDATE settings SET setting_value = 'https://example.com' WHERE setting_key = 'SEO_BASE_URL' AND site_id = 1;
```

The first visit then writes `writable/installed.lock`. The default admin login from `database/install.sql` is username `admin` and password `admin123`. Change that password immediately.

## 6. After installation

1. Change the administrator password if you used the default manual-install account.
2. Open **Updates** and check for a newer release. Update now saves a backup first.
3. Open **Pro license** to activate a Madhuma Global license key.
4. Open **Support** to sign in with a Madhuma Global account and create a ticket.

Keep `application/config/database.php` private. Do not replace it when you install an update.

## 7. Production checklist

- Set `CI_ENVIRONMENT = production` in `.env`
- Replace `$config['encryption_key']` in `application/config/config.php` with a unique random string
- Change the administrator password
- Point the domain DNS to the host
- Enable HTTPS

## Troubleshooting

**Blank page or 500 error**  
Turn on errors temporarily by setting `CI_ENVIRONMENT = development` in `.env`, then check `writable/logs` and `application/logs`.

**Setup screen does not appear**  
Confirm `application/config/database.php` is missing or still has the placeholder values, and that `writable/installed.lock` does not exist yet.

**Database connection error**  
Confirm `application/config/database.php` exists and the credentials match the database used during setup.

**Homepage redirects or cannot find the site**  
Confirm `sites.domain` matches the live domain, or open the site from localhost while configuring.

**CSS/JS missing**  
Confirm the document root is the project folder and `.htaccess` or nginx rewrite rules are active.

**Login fails**  
Use the administrator account created during setup, and complete the captcha.
