# VulnMart Practice Lab

A deliberately vulnerable PHP + MySQL practice site, built to match the attacks
in your 4 guide documents (Cybersecurity_Pentest_Guide, JuiceShop_PenTest_Guide,
Advanced_Pentest_Guide_Part3, Final_Part4_Guide). Use it to actually *do* every
step instead of just reading it.

## ⚠️ Important — read before running

This app contains **real, working vulnerabilities**, including real code
execution (`discount-calculator.php`) and real file-read (`upload.php`).

- Run it **only on `localhost`**, inside XAMPP on your own machine.
- **Never** put this on a shared network, a public IP, a school server other
  students can reach, or a hosting platform. Treat it like a firing range:
  great for practice, dangerous if pointed at other people.
- Don't reuse any of these techniques against real websites without written
  authorization — that's the line between "pentest exam" and a crime.

## Setup (XAMPP)

1. Copy the `VulnMart-PracticeLab` folder into `C:\xampp\htdocs\` (or your
   Linux/Mac equivalent `htdocs`).
2. Start **Apache** and **MySQL** in the XAMPP control panel.
3. Open phpMyAdmin (`http://localhost/phpmyadmin`) → Import → select
   `sql/schema.sql` → Go. This creates the `vulnmart` database and seed data.
4. Visit `http://localhost/VulnMart-PracticeLab/` in your browser.
5. Seeded accounts (passwords are intentionally weak/unsalted MD5):
   - `admin@vulnmart.test` / `SuperAdmin2024!` (admin)
   - `john@vulnmart.test` / `password123`
   - `mc.safesearch@vulnmart.test` / `Bobbity`

If your XAMPP's PHP is 8.0+, the classic XXE payload in `upload.php` may not
fire because PHP disabled external entity loading by default starting in 8.0
— still worth noting as a finding either way (see that file's comments).

## Vulnerability map → your guide documents

### Cybersecurity_Pentest_Guide.docx

| Step in guide | Where to test it |
|---|---|
| robots.txt reveals hidden dirs | `/robots.txt` |
| HTML comments with hardcoded creds | View source on `/index.php` |
| Missing security headers / cookie flags | F12 → Network/Application on any page (no CSP/X-Frame-Options are set anywhere; cookies lack HttpOnly/Secure) |
| Hidden `.env` exposed | `/.env` |
| SQL error / login bypass / UNION dump | `login.php`, `search.php` |
| Reflected XSS / image-tag XSS | `search.php` |
| IDOR | `profile.php?id=` |

### JuiceShop_PenTest_Guide.docx

| Challenge | Where to test it |
|---|---|
| SQLi login as admin | `login.php` → `' OR '1'='1' -- ` |
| DOM/reflected XSS in search | `search.php` |
| Sensitive data exposure via API | `/api/users.php` |
| IDOR on basket | `basket.php` + `/api/basket-update.php` |

### Advanced_Pentest_Guide_Part3.docx

| Attack | Where to test it |
|---|---|
| CSRF | `change-email.php` + `csrf-poc.html` |
| XXE via file/SVG upload | `upload.php` |
| SSTI → RCE | `discount-calculator.php` |
| Insecure Deserialization (PHP object injection) | `login.php` "remember me" → forged `remember_me` cookie (see `includes/session.php` comments for how to forge one) |
| nmap / gobuster / nikto / sqlmap | Run these tools from your terminal **against** `http://localhost/VulnMart-PracticeLab/` once it's live — gobuster will find `/admin/`, `/backup/`, `/old/`, `/api/`; sqlmap works great against `login.php` and `search.php?q=` |
| Negative price / quantity (Juice Shop "Payback Time" style) | `basket.php` → `/api/basket-update.php` |
| Forged coupon / 2FA bypass | Not implemented here — these are very Juice-Shop-specific (Z85 coupon encoding, TOTP secrets); practice those directly on the real OWASP Juice Shop if your exam needs them |

### Final_Part4_Guide.docx

| Attack | Where to test it |
|---|---|
| Captcha bypass (answer leaked to client) | `feedback.php` |
| DOM XSS via cookie | `comments.php`/`search.php` reflect raw input — same root cause |
| Clickjacking | `clickjacking-poc.html` (no X-Frame-Options anywhere in the app) |
| HTTP Parameter Pollution | `/api/transfer.php?amount=10&amount=99999` |
| Mass Assignment (role/isAdmin escalation) | `register.php` |
| SSRF | `fetch-avatar.php` |
| Weak password hashing (John/Hashcat practice) | Dump hashes via `/api/users.php`, they're unsalted MD5 |
| Subdomain takeover, OS-level privilege escalation, post-exploitation, data exfiltration | These need real infrastructure/a VM, not a single website — best practiced on a dedicated VM (e.g. TryHackMe/HackTheBox rooms) rather than built into this app |

## Suggested run order for exam practice

1. Recon: `/robots.txt`, view-source on `index.php`, F12 headers/cookies, `/.env`
2. Scanning: gobuster/nikto against the live local site
3. SQLi: `login.php`, `search.php`
4. XSS: `search.php` (reflected), `comments.php` (stored)
5. IDOR: `profile.php`, `basket.php`
6. CSRF: `change-email.php` + `csrf-poc.html`
7. Clickjacking: `clickjacking-poc.html`
8. Mass assignment: `register.php`
9. Object injection: forged `remember_me` cookie
10. XXE: `upload.php`
11. SSTI: `discount-calculator.php`
12. SSRF: `fetch-avatar.php`
13. Sensitive data + password cracking: `/api/users.php` → John/Hashcat
14. Write up findings using the report template from Part 3 of your Advanced guide

Goodluck sa exam! 🔐
