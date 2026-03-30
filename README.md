# Bill Onyoni — Portfolio Setup Guide

## 📁 File Structure
```
portfolio/
├── index.php               ← Main portfolio page
├── send_mail.php           ← Contact form email handler (PHPMailer)
├── PHPMailer/
│   └── src/
│       ├── PHPMailer.php   ← Bundled core class
│       ├── SMTP.php        ← Bundled SMTP class
│       └── Exception.php   ← Bundled Exception class
├── assets/
│   └── img/
│       └── profile.jpg     ← ⬅ DROP YOUR PHOTO HERE
└── README.md
```

---

## 🖼️ Adding Your Profile Photo

1. Copy your photo into `assets/img/`
2. Name it `profile.jpg` (or `.png` / `.webp`)
3. Open `index.php` and update line ~14:
   ```php
   $photo_file = 'assets/img/profile.jpg';
   ```
4. Reload — your photo auto-appears inside the avatar ring

---

## 📧 Setting Up the Contact Form (PHPMailer SMTP)

Open `send_mail.php` and fill in the SMTP section (~line 55):

```php
define('SMTP_HOST',     'smtp.gmail.com');
define('SMTP_USERNAME', 'your-gmail@gmail.com');
define('SMTP_PASSWORD', 'xxxx xxxx xxxx xxxx'); // Gmail App Password
define('SMTP_PORT',     587);
define('SMTP_SECURE',   'tls');
define('MAIL_TO',       'bill.onyoni@email.com'); // where to receive msgs
define('MAIL_FROM',     'your-gmail@gmail.com');
```

### Gmail App Password (recommended)
1. Go to https://myaccount.google.com
2. Security → 2-Step Verification (enable if not on)
3. Security → App Passwords → Select app: Mail → Generate
4. Copy the 16-character password (no spaces) → paste into SMTP_PASSWORD

### Other providers
| Provider   | Host                 | Port | Secure |
|------------|----------------------|------|--------|
| Gmail      | smtp.gmail.com       | 587  | tls    |
| Outlook    | smtp.office365.com   | 587  | tls    |
| Yahoo      | smtp.mail.yahoo.com  | 587  | tls    |
| Zoho       | smtp.zoho.com        | 587  | tls    |
| Custom     | mail.yourdomain.com  | 587  | tls    |

---

## 🚀 Deployment

### Option A — Shared Hosting (cPanel / Namecheap / Bluehost)
1. Upload the entire `portfolio/` folder via File Manager or FTP
2. Place it in `public_html/` (or a subfolder)
3. Make sure PHP ≥ 8.0 is selected in cPanel

### Option B — VPS (Ubuntu + Nginx/Apache)
```bash
sudo cp -r portfolio/ /var/www/html/bill/
sudo chown -R www-data:www-data /var/www/html/bill/
```

### Option C — Local dev (XAMPP / Laragon / WAMP)
```
Copy portfolio/ → htdocs/portfolio/
Visit: http://localhost/portfolio/
```

---

## ✏️ Personalizing Content

All personal data is in PHP variables at the top of `index.php`:

```php
$name     = "Bill Onyoni";
$email    = "bill.onyoni@email.com";
$phone    = "+254 700 000 000";
$location = "Nairobi, Kenya";
```

Update `$projects`, `$skills`, and `$socials` arrays to match your real work.

---

## 🛠️ Tech Stack Used
- PHP 8+
- PHPMailer (bundled — no Composer needed)
- Bootstrap 5.3
- Tailwind CSS (CDN)
- Vanilla JavaScript
- Font Awesome 6
- Google Fonts (Clash Display, Space Mono, Outfit)
