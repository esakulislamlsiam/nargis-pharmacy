# নার্গিস ফার্মেসি (Nargis Pharmacy) — মুবাশির হোসেন মান্না

Raw PHP 8.2 web application for **Nargis Pharmacy**, Vatipara Bazar (`Reg No: S-61031`).

## Features
- **Bilingual (বাংলা / English)** server-side rendering (`config/i18n.php`).
- **Live Chamber Open/Closed Indicator** (`Asia/Dhaka`: 9 AM–1 PM & 4 PM–9 PM).
- **Enhanced Studio Practitioner Portrait & Chamber Card Showcase** (`assets/images/`).
- **Smart Appointment Booking (`appointment.php`)** with live slot availability, CSRF protection, instant printable Digital Serial Token (`NP-YYMMDD-XX`), and WhatsApp confirmation.
- **Serial Status Tracker (`track.php`)** & **Chamber Admin Panel (`admin.php`)** (Default password in `config/config.php`: `manna@61031`).

## Run Locally
```bash
php -S localhost:8000
```
