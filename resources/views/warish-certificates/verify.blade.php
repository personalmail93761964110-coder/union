<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Warish Certificate Verification | {{ config('app.name') }}</title>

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
        box-shadow: 0 4px 20px rgba(0, 0, 0, .08);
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
        background: #e8f7ee;
        color: #147a48;
        border: 1px solid #b7e4c7;
        border-radius: 6px;
        font-weight: bold;
    }

    .details {
        width: 100%;
        border-collapse: collapse;
    }

    .details td {
        padding: 13px 8px;
        border-bottom: 1px solid #eee;
        font-size: 14px;
        vertical-align: top;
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
        line-height: 1.7;
    }

    @media(max-width:500px) {
        body {
            padding: 10px;
        }

        .container {
            padding: 18px;
            margin: 15px auto;
        }

        .details td {
            font-size: 12px;
        }
    }
    </style>
</head>

<body>

    <div class="container">

        <div class="header">

            <h2>ওয়ারিশ সনদ যাচাই</h2>

            <p>Warish Certificate Verification</p>

            <p style="margin-top:8px;">
                {{ config('app.name') }}
            </p>

        </div>

        <div class="status">
            ✓ CERTIFICATE RECORD VERIFIED
            <br>
            <small>সনদটি নিবন্ধন সিস্টেমে পাওয়া গেছে।</small>
        </div>

        <table class="details">

            <tr>
                <td>Certificate Number</td>
                <td>
                    {{ $warishCertificate->certificate_no ?? '—' }}
                </td>
            </tr>

            <tr>
                <td>Deceased Person</td>
                <td>
                    {{ $warishCertificate->deceased_name ?? '—' }}
                </td>
            </tr>

            <tr>
                <td>Deceased Person (বাংলা)</td>
                <td>
                    {{ $warishCertificate->deceased_name_bn ?? '—' }}
                </td>
            </tr>

            <tr>
                <td>Applicant Name</td>
                <td>
                    {{ $warishCertificate->applicant_name ?? '—' }}
                </td>
            </tr>

            <tr>
                <td>Union Parishad</td>
                <td>
                    {{ $union->name ?? '—' }}
                </td>
            </tr>

            <tr>
                <td>Upazila</td>
                <td>
                    {{ $upazila->name ?? '—' }}
                </td>
            </tr>

            <tr>
                <td>District</td>
                <td>
                    {{ $district->name ?? '—' }}
                </td>
            </tr>

            <tr>
                <td>Issue Date</td>
                <td>
                    {{ $warishCertificate->issue_date?->format('d/m/Y') ?? '—' }}
                </td>
            </tr>

            <tr>
                <td>Certificate Status</td>
                <td>
                    {{ ucfirst($warishCertificate->status ?? 'Unknown') }}
                </td>
            </tr>

        </table>

        <div class="footer">

            This verification confirms that a matching Warish Certificate
            record exists in the registration system.

            <br>

            For official confirmation, contact the issuing Union Parishad.

            <br><br>

            {{ config('app.name') }}

            <br>

            This is a computer-generated verification page.

        </div>

    </div>

</body>

</html>