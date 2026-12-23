const apiKey = process.env.OTP_MAIL_API_KEY;
if (!apiKey) throw new Error("Missing OTP_MAIL_API_KEY");

async function sendOtp(to) {
  const res = await fetch("https://otp-service-j2mi.onrender.com/api/v1/otp/send", {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
      "x-api-key": apiKey,
    },
    body: JSON.stringify({ to }),
  });
  const data = await res.json();
  if (!res.ok) throw new Error(data.error || "OTP request failed");
  return data;
}

sendOtp("user@example.com").then(console.log).catch(console.error);
