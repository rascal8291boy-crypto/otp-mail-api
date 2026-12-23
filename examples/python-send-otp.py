import os
import requests

api_key = os.environ.get("OTP_MAIL_API_KEY")
if not api_key:
    raise RuntimeError("Missing OTP_MAIL_API_KEY")

res = requests.post(
    "https://otp-service-j2mi.onrender.com/api/v1/otp/send",
    headers={"Content-Type": "application/json", "x-api-key": api_key},
    json={"to": "user@example.com"},
    timeout=20,
)
res.raise_for_status()
print(res.json())
