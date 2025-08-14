<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>OTP Verification</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 0; margin: 0;">

    <table align="center" cellpadding="0" cellspacing="0" width="100%" style="max-width: 600px; background-color: #ffffff; border-radius: 8px; overflow: hidden;">
        <tr>
            <td align="center" bgcolor="#4CAF50" style="padding: 20px;">
                <h1 style="color: #ffffff; margin: 0;">{{$subject}}</h1>
            </td>
        </tr>

        <tr>
            <td style="padding: 20px; text-align: center;">
                <h2 style="color: #333;">OTP Verification</h2>
                <p style="color: #555;">Hello,</p>
                <p style="color: #555;">We received a request to verify your account. Please use the OTP below to complete your verification process.</p>

                <h1 style="color: #4CAF50; letter-spacing: 4px; margin: 20px 0;">{{ $otp }}</h1>

                <p style="color: #999; font-size: 14px;">This OTP is valid for 10 minutes. Do not share it with anyone for security reasons.</p>
            </td>
        </tr>

        <tr>
            <td bgcolor="#f4f4f4" style="padding: 15px; text-align: center; font-size: 12px; color: #888;">
                © {{ date('Y') }} {{$subject}}. All rights reserved.
            </td>
        </tr>
    </table>

</body>
</html>
