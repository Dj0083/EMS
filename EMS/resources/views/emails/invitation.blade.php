<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $data['subject'] }}</title>
</head>
<body style="margin:0;padding:32px 16px;background:#f2f6f8;font-family:Arial,Helvetica,sans-serif;color:#203548;">
    <table role="presentation" cellpadding="0" cellspacing="0" width="100%" style="max-width:620px;margin:0 auto;border:1px solid #e0e8ee;border-radius:16px;background:#ffffff;">
        <tr>
            <td style="padding:28px 32px;background:#12355b;border-radius:16px 16px 0 0;color:#ffffff;">
                <p style="margin:0;font-size:11px;font-weight:bold;letter-spacing:2px;color:#8be0d5;">EVENT MANAGEMENT</p>
                <h1 style="margin:16px 0 0;font-size:25px;line-height:1.3;">You're invited</h1>
            </td>
        </tr>
        <tr>
            <td style="padding:32px;">
                <h2 style="margin:0 0 18px;font-size:20px;line-height:1.4;color:#12355b;">{{ $data['subject'] }}</h2>
                <div style="font-size:15px;line-height:1.8;color:#526678;white-space:pre-line;">{{ $data['message'] }}</div>
                <p style="margin:28px 0 0;padding-top:20px;border-top:1px solid #e8eef2;font-size:13px;line-height:1.6;color:#718294;">
                    Sent by {{ $data['sender_email'] }}
                </p>
            </td>
        </tr>
    </table>
</body>
</html>
