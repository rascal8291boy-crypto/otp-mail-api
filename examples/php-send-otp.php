<?php
$apiKey = getenv("OTP_MAIL_API_KEY");
if (!$apiKey) {
    fwrite(STDERR, "Missing OTP_MAIL_API_KEY\n");
    exit(1);
}

$ch = curl_init("https://otp-service-j2mi.onrender.com/api/v1/otp/send");
curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => [
        "Content-Type: application/json",
        "x-api-key: " . $apiKey,
    ],
    CURLOPT_POSTFIELDS => json_encode(["to" => "user@example.com"]),
]);

$response = curl_exec($ch);
$status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "HTTP $status\n$response\n";
