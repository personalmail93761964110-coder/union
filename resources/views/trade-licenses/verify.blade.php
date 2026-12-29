<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Trade License Verification</title>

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
        background: #e8f7ee;
        color: #147a48;
        border: 1px solid #b7e4c7;
        border-radius: 6px;
        font-weight: bold;
    }

    .status.expired {
        background: #fee2e2;
        color: #b91c1c;
        border-color: #fecaca;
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
    $isExpired = $tradeLicense->expiry_date
    && $tradeLicense->expiry_date->lt(now()->startOfDay());

    $isRegistered = $tradeLicense->status === 'registered';
    $isValid = $isRegistered && !$isExpired;
    @endphp

    <div class="container">

        <div class="header">
            <h2>Trade License Verification</h2>
            <p>Government of the People's Republic of Bangladesh</p>
        </div>

        <div class="status {{ !$isValid ? 'expired' : '' }}">
            @if ($isValid)
            ✓ Trade License Record Found
            @elseif ($isExpired)
            ✗ Trade License Expired
            @else
            ✗ Trade License Not Active
            @endif
        </div>

        <table class="details">

            <tr>
                <td>Trade License Number</td>
                <td>{{ $tradeLicense->license_no ?: '—' }}</td>
            </tr>

            <tr>
                <td>Business Name</td>
                <td>{{ $tradeLicense->business_name ?: '—' }}</td>
            </tr>

            <tr>
                <td>Business Name (Bangla)</td>
                <td>{{ $tradeLicense->business_name_bengali ?: '—' }}</td>
            </tr>

            <tr>
                <td>Applicant Name</td>
                <td>{{ $tradeLicense->applicant_name ?: '—' }}</td>
            </tr>

            <tr>
                <td>Business Category</td>
                <td>{{ $tradeLicense->business_category ?: '—' }}</td>
            </tr>

            <tr>
                <td>Business Subcategory</td>
                <td>{{ $tradeLicense->business_subcategory ?: '—' }}</td>
            </tr>

            <tr>
                <td>Business Type</td>
                <td>{{ $tradeLicense->business_type ?: '—' }}</td>
            </tr>

            <tr>
                <td>Ownership Type</td>
                <td>{{ $tradeLicense->ownership_type ?: '—' }}</td>
            </tr>

            <tr>
                <td>Business Address</td>
                <td>{{ $tradeLicense->business_address ?: '—' }}</td>
            </tr>

            <tr>
                <td>Village</td>
                <td>{{ $tradeLicense->village ?: '—' }}</td>
            </tr>

            <tr>
                <td>Ward</td>
                <td>{{ $tradeLicense->ward ?: '—' }}</td>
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
                <td>{{ $tradeLicense->issue_date?->format('d/m/Y') ?? '—' }}</td>
            </tr>

            <tr>
                <td>Expiry Date</td>
                <td>{{ $tradeLicense->expiry_date?->format('d/m/Y') ?? '—' }}</td>
            </tr>

            <tr>
                <td>License Status</td>
                <td>{{ ucfirst($tradeLicense->status ?? 'Unknown') }}</td>
            </tr>

        </table>

        <div class="footer">
            This verification confirms that a matching trade license
            record exists in the registration system.
        </div>

    </div>

</body>

</html>