<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Character Certificate Verification</title>

    <style>
    * {
        box-sizing: border-box;
    }

    body {
        margin: 0;
        padding: 25px;
        background: #f1f5f9;
        color: #111827;
        font-family: Arial, sans-serif;
    }

    .container {
        max-width: 650px;
        margin: 40px auto;
        background: white;
        border-radius: 10px;
        padding: 30px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    }

    .header {
        text-align: center;
        border-bottom: 1px solid #ddd;
        padding-bottom: 20px;
    }

    .header h2 {
        margin: 0 0 8px;
        font-size: 22px;
    }

    .header p {
        margin: 0;
        color: #555;
    }

    .status {
        margin: 25px 0;
        padding: 14px;
        text-align: center;
        border-radius: 6px;
        font-weight: bold;
    }

    .status.valid {
        background: #e8f7ee;
        color: #147a48;
        border: 1px solid #b7e4c7;
    }

    .status.inactive {
        background: #fef2f2;
        color: #b91c1c;
        border: 1px solid #fecaca;
    }

    .details {
        width: 100%;
        border-collapse: collapse;
    }

    .details td {
        padding: 13px 8px;
        border-bottom: 1px solid #eee;
        font-size: 14px;
    }

    .details td:first-child {
        width: 42%;
        font-weight: bold;
    }

    .footer {
        text-align: center;
        margin-top: 25px;
        color: #777;
        font-size: 12px;
    }

    @media (max-width: 500px) {
        body {
            padding: 10px;
        }

        .container {
            padding: 18px;
            margin: 15px auto;
        }
    }
    </style>
</head>

<body>

    @php
    $isRegistered = ($characterCertificate->status ?? '') === 'registered';
    @endphp

    <div class="container">

        <div class="header">
            <h2>Character Certificate Verification</h2>
            <p>Government of the People's Republic of Bangladesh</p>
        </div>

        @if($isRegistered)
        <div class="status valid">
            ✓ CERTIFICATE RECORD VERIFIED
        </div>
        @else
        <div class="status inactive">
            ✗ CERTIFICATE IS NOT ACTIVE
        </div>
        @endif

        <table class="details">

            <tr>
                <td>Certificate Number</td>
                <td>{{ $characterCertificate->certificate_no ?: '—' }}</td>
            </tr>

            <tr>
                <td>Applicant Name</td>
                <td>{{ $characterCertificate->applicant_name ?: '—' }}</td>
            </tr>

            @if($characterCertificate->applicant_name_bn)
            <tr>
                <td>নাম</td>
                <td>{{ $characterCertificate->applicant_name_bn }}</td>
            </tr>
            @endif

            <tr>
                <td>Union</td>
                <td>{{ $union->name ?? '—' }}</td>
            </tr>

            <tr>
                <td>Upazila</td>
                <td>{{ $upazila->name ?? '—' }}</td>
            </tr>

            <tr>
                <td>District</td>
                <td>{{ $district->name ?? '—' }}</td>
            </tr>

            <tr>
                <td>Issue Date</td>
                <td>
                    {{ $characterCertificate->issue_date?->format('d/m/Y') ?? '—' }}
                </td>
            </tr>

            <tr>
                <td>Status</td>
                <td>{{ ucfirst($characterCertificate->status ?? 'unknown') }}</td>
            </tr>

        </table>

        <div class="footer">
            This verification confirms whether a matching certificate
            record exists and is registered in the system.
        </div>

    </div>

</body>

</html>