<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Warish Certificate Verification</title>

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
    }

    .details td:first-child {
        width: 42%;
        font-weight: bold;
    }

    .heirs-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
    }

    .heirs-table th,
    .heirs-table td {
        border: 1px solid #ddd;
        padding: 9px 6px;
        text-align: left;
        font-size: 13px;
    }

    .heirs-table th {
        background: #f3f4f6;
    }

    .footer {
        text-align: center;
        margin-top: 25px;
        color: #777;
        font-size: 12px;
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
            <h2>Warish Certificate Verification</h2>
            <p>Government of the People's Republic of Bangladesh</p>
        </div>

        <div class="status">
            ✓ Certificate Record Found
        </div>

        <table class="details">
            <tr>
                <td>Certificate Number</td>
                <td>{{ $warishCertificate->certificate_no }}</td>
            </tr>

            <tr>
                <td>Deceased Person</td>
                <td>{{ $warishCertificate->deceased_name ?: '—' }}</td>
            </tr>

            <tr>
                <td>Deceased Person (Bangla)</td>
                <td>{{ $warishCertificate->deceased_name_bn ?: '—' }}</td>
            </tr>

            <tr>
                <td>Father / Spouse Name</td>
                <td>{{ $warishCertificate->deceased_father_name ?: '—' }}</td>
            </tr>

            <tr>
                <td>Death Date</td>
                <td>{{ $warishCertificate->death_date?->format('d/m/Y') ?? '—' }}</td>
            </tr>

            <tr>
                <td>Death Registration No.</td>
                <td>{{ $warishCertificate->deceased_death_reg_no ?: '—' }}</td>
            </tr>

            <tr>
                <td>Applicant Name</td>
                <td>{{ $warishCertificate->applicant_name ?: '—' }}</td>
            </tr>

            <tr>
                <td>Union Parishad</td>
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
                <td>{{ $warishCertificate->issue_date?->format('d/m/Y') ?? '—' }}</td>
            </tr>

            <tr>
                <td>Status</td>
                <td>{{ ucfirst($warishCertificate->status) }}</td>
            </tr>
        </table>

        <h4 style="margin-top:25px;">List of Heirs / ওয়ারিশগণের তালিকা</h4>

        <table class="heirs-table">
            <thead>
                <tr>
                    <th>SL</th>
                    <th>Name</th>
                    <th>Relationship</th>
                    <th>Age</th>
                    <th>Living Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($warishCertificate->heirs ?? [] as $heir)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $heir['name_bn'] ?? $heir['name'] ?? '—' }}</td>
                    <td>{{ $heir['relationship_bn'] ?? '—' }}</td>
                    <td>{{ $heir['age'] ?? '—' }}</td>
                    <td>{{ $heir['living_status'] ?? '—' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="footer">
            This verification confirms that a matching warish certificate
            record exists in the registration system.
        </div>

    </div>

</body>

</html>