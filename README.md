# ACEP TechStore VWA Lab

Intentionally vulnerable PHP/MySQL e-commerce lab for **authorized** web application security training (pentesting, Burp Suite, OWASP-style exercises).

**Author:** [Anisetti Chaitanya Eshwar Prasad](https://chaitanyaeshwarprasad.com)

> **Disclaimer:** Use only on systems you own or have written permission to test. Do not deploy on the public internet.

---

## Features

- 24 hands-on labs (SQLi, XSS, IDOR, SSRF, LFI, file upload, command injection, auth bypass, and more)
- Realistic storefront UI (products, cart, checkout, reviews, admin panel)
- Works on **Windows (XAMPP)** and **Kali Linux**
- Single student guide: [`ACEP_MASTER_GUIDE.md`](ACEP_MASTER_GUIDE.md)
- In-browser lab hub: `/lab/index.php`

---

## Requirements

| Component | Version |
|-----------|---------|
| PHP | 7.4+ (8.x supported) |
| MySQL / MariaDB | 5.7+ / 10.x |
| Web server | Apache (XAMPP or `apache2`) |
| Optional | [Burp Suite](https://portswigger.net/burp) for proxy labs |

PHP extensions: `mysqli`, `curl` (recommended for SSRF lab).

---

## Quick start — Windows (XAMPP)

1. Install [XAMPP](https://www.apachefriends.org/) and start **Apache** + **MySQL**.
2. Copy this folder to:
   ```
   C:\xampp\htdocs\ACEP VWA Lab\
   ```
3. Open **phpMyAdmin** → create/import database **`acep_shop`** using [`acep_shop.sql`](acep_shop.sql).
4. Open in browser:
   ```
   http://localhost/ACEP%20VWA%20Lab/
   ```
   (Use `%20` for the space in the folder name.)

Default DB settings (in [`config/db.php`](config/db.php)): `root` with empty password — typical XAMPP setup.

---

## Quick start — Kali Linux

```bash
# First install (creates DB, acep user, sample data):
sudo bash kali_setup_lab.sh "/home/kali/ACEP VWA Lab" "ACEP VWA Lab"

# After updating files — keep existing database:
sudo bash kali_setup_lab.sh "/home/kali/ACEP VWA Lab" "ACEP VWA Lab" keep
```

Lab URL: `http://localhost/ACEP%20VWA%20Lab/` or `http://<your-ip>/ACEP%20VWA%20Lab/`

Kali DB user: `acep` / `acep123` (written to `config/local.php` by the setup script).

---

## Login accounts

| Role | Username | Password |
|------|----------|----------|
| Admin | `admin` | `admin123` |
| User | `user` | `user123` |

---

## Documentation

| File | Purpose |
|------|---------|
| [`ACEP_MASTER_GUIDE.md`](ACEP_MASTER_GUIDE.md) | Full setup, all 24 labs, payloads, troubleshooting |
| [`lab/index.php`](lab/index.php) | Quick links to vulnerable endpoints |
| [`config/local.php.example`](config/local.php.example) | Template for local DB/URL overrides |

---

## Sample lab entry points

| Lab | URL |
|-----|-----|
| SQLi login bypass | `/user/login.php` — user: `admin' --` |
| Reflected XSS | `/products/shop.php?q=<script>alert(1)</script>` |
| Product SQLi | `/products/product.php?id=8 AND 1=2` |
| UNION SQLi | `/products/product.php?id=-1 UNION SELECT 1,2,3,4,5,6,7,8` |
| Directory traversal | Product page → **View product manual** → change `file=` |
| SSRF | `/admin/fetch_image.php?url=http://127.0.0.1/` (admin login) |

See the master guide for the complete list.

---

## Project structure

```
ACEP VWA Lab/
├── admin/           Admin panel (SSRF, upload, command injection)
├── api/             IDOR-prone JSON endpoints
├── assets/          CSS, JS, images (local vendor files)
├── cart/            Cart and checkout (price tampering)
├── config/          Database config
├── includes/        Shared PHP (header, auth, seed data)
├── lab/             Lab hub index
├── manuals/         Product manuals (LFI/traversal target)
├── products/        Shop, product pages, track order
├── sql/             Extra SQL seeds
├── user/            Login, profile, orders, OTP lab
├── acep_shop.sql    Database schema + sample data
├── kali_setup_lab.sh
└── ACEP_MASTER_GUIDE.md
```

---

## 👤 About the Author

Created and maintained by **Chaitanya Eshwar Prasad**. Connect with me or follow my work:

[![Website](https://img.shields.io/badge/Website-chaitanyaeshwarprasad.com-005F9E?style=for-the-badge&logo=google-chrome&logoColor=white)](https://chaitanyaeshwarprasad.com)
[![GitHub](https://img.shields.io/badge/GitHub-chaitanyaeshwarprasad-181717?style=for-the-badge&logo=github&logoColor=white)](https://github.com/chaitanyaeshwarprasad)
[![LinkedIn](https://img.shields.io/badge/LinkedIn-Chaitanya%20Eshwar%20Prasad-0A66C2?style=for-the-badge&logo=linkedin&logoColor=white)](https://linkedin.com/in/chaitanya-eshwar-prasad)
[![YouTube](https://img.shields.io/badge/YouTube-@chaitanya.eshwar.prasad-FF0000?style=for-the-badge&logo=youtube&logoColor=white)](https://www.youtube.com/@chaitanya.eshwar.prasad)
[![Instagram](https://img.shields.io/badge/Instagram-@acep.tech.in.telugu-E4405F?style=for-the-badge&logo=instagram&logoColor=white)](https://instagram.com/acep.tech.in.telugu)
[![YesWeHack](https://img.shields.io/badge/YesWeHack-chaitanya--eshwar--prasad-FF5E00?style=for-the-badge&logo=securityscorecard&logoColor=white)](https://yeswehack.com/hunters/chaitanya-eshwar-prasad)

---
*Disclaimer: This repository is for educational and training purposes only.*

## License / use

Educational use only. Not for production. Students and instructors accept responsibility for running this software in a controlled lab environment.
