<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Birth Certificate Verification</title>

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

    <div class="container">

        <div class="header">
            <h2>Birth Registration Verification</h2>
            <p>Government of the People's Republic of Bangladesh</p>
        </div>

        <div class="status">
            ✓ Certificate Record Found
        </div>

        <table class="details">

            <tr>
                <td>Name</td>
                <td>{{ $birth->child_name ?: '—' }}</td>
            </tr>

            <tr>
                <td>Birth Registration Number</td>
                <td>{{ $birth->birth_reg_no ?: '—' }}</td>
            </tr>

            <tr>
                <td>Date of Birth</td>
                <td>
                    {{ $birth->dob?->format('d/m/Y') ?? '—' }}
                </td>
            </tr>

            <tr>
                <td>Registration Office</td>
                <td>{{ $birth->registration_office ?: '—' }} Union Parishad</td>
            </tr>

        </table>

        <div class="footer">
            This verification confirms that a matching record exists
            in the registration system.
        </div>

    </div>

</body>

</html>