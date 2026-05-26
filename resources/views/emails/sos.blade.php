<!DOCTYPE html>
<html>
<head>
    <title>SOS Alert</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #fee2e2; padding: 20px;">
    <div style="background-color: #ffffff; padding: 30px; border-radius: 15px; border: 2px solid #ef4444;">
        <h1 style="color: #ef4444; text-align: center;">🚨 EMERGENCY SOS ALERT 🚨</h1>
        <p style="font-size: 18px; color: #1f2937;">An emergency SOS has been triggered from the Smart Healthcare Assistant app.</p>
        <hr style="border: 0; border-top: 1px solid #fee2e2;">
        <p><strong>Device Location:</strong> {{ $location }}</p>
        <p><strong>Time:</strong> {{ now()->toDateTimeString() }}</p>
        <p style="background-color: #ef4444; color: white; padding: 15px; border-radius: 5px; text-align: center; font-weight: bold;">
            IMMEDIATE ACTION REQUIRED
        </p>
    </div>
</body>
</html>
