<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>TrustAid Eligibility Approved</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #222;">
    <h2>Congratulations, {{ $student->fullName ?? $student->userName }}!</h2>
    <p>
        Your application for TrustAid student assistance
        @if($semester)
            for semester <strong>{{ $semester }}</strong>
        @endif
        has been <strong>approved</strong>.
    </p>
    <p>Please use the credentials below to log in and complete your profile:</p>
    <ul>
        <li><strong>Username:</strong> {{ $student->userName }}</li>
        <li><strong>Email:</strong> {{ $student->userEmail }}</li>
        <li><strong>Temporary Password:</strong> <code>{{ $temporaryPassword }}</code></li>
    </ul>
    <p>
        You will be required to change your password upon your first login, and then update your personal, contact, and bank details.
    </p>
    <p>Regards,<br>Faculty of Computing (FK), UMPSA — TrustAid</p>
</body>
</html>
