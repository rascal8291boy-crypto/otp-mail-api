# OTP Mail API — Quickstart Examples

Send transactional email OTPs using the OTP Mail API (Demo tier: 150 OTPs/month).

- **Dashboard & Docs:** https://otp-service-j2mi.onrender.com/
- **Endpoint:** `POST https://otp-service-j2mi.onrender.com/api/v1/otp/send`
- **Auth Header:** `x-api-key: <your_api_key>`

## Quick Start

1. Sign up and verify your sender email on the dashboard.
2. Copy your API key and store it in your backend environment variables (`.env`).
3. Run one of the examples below from your backend server (never expose API keys in frontend JS).

## Examples

- Node.js: `examples/node-send-otp.js`
- Python: `examples/python-send-otp.py`
- PHP: `examples/php-send-otp.php`
