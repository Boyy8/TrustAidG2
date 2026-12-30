<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your TrustAid token is ready</title>
</head>
<body style="margin:0; padding:24px; background:#f3f5f9; color:#18213b; font-family:Arial,sans-serif;">
    <div style="max-width:600px; margin:0 auto; padding:28px; background:#ffffff; border-radius:12px;">
        <h1 style="margin-top:0; color:#f96302;">Your TrustAid token is ready</h1>
        <p>Hello {{ $token->user->fullName ?: $token->user->userName }},</p>
        <p>Your digital welfare token has been verified and is available in TrustAid.</p>

        <table style="width:100%; border-collapse:collapse; margin:20px 0;">
            <tr>
                <td style="padding:8px 0; color:#64748b;">Token ID</td>
                <td style="padding:8px 0; font-weight:bold;">#{{ $token->tokenId }}</td>
            </tr>
            <tr>
                <td style="padding:8px 0; color:#64748b;">Token value</td>
                <td style="padding:8px 0; font-weight:bold;">RM {{ number_format((float) $token->tokenValue, 2) }}</td>
            </tr>
            <tr>
                <td style="padding:8px 0; color:#64748b;">Valid until</td>
                <td style="padding:8px 0; font-weight:bold;">{{ \Illuminate\Support\Carbon::parse($token->expiryDate)->format('d M Y') }}</td>
            </tr>
        </table>

        <p>
            <a href="{{ route('student.redemption') }}" style="display:inline-block; padding:12px 18px; background:#f96302; color:#ffffff; text-decoration:none; border-radius:7px; font-weight:bold;">
                View My Token
            </a>
        </p>
        <p style="color:#64748b; font-size:13px;">Please present your TrustAid token at PETAKOM Mart before it expires.</p>
    </div>
</body>
</html>
