<!DOCTYPE html>
<html>
<head>
    <title>Password Reset</title>
</head>
<body>
    <h2>Hello {{ $admin->name }},</h2>
    <p>Your temporary password is:</p>
    <h3 style="color:#96004B;">{{ $tempPassword }}</h3>
    <p>Please log in using this password and change it immediately for security reasons.</p>
    <br>
    <p>Thanks,</p>
    <p><strong>Support Team</strong></p>
</body>
</html>
