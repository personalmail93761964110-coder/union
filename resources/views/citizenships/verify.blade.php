<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Citizenship Certificate Verification | {{ config('app.name') }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
    body {
        background: #f3f6f9;
        font-family: Arial, sans-serif;
        color: #263238;
    }

    .verification-wrapper {
        max-width: 850px;
        margin: 45px auto;
        padding: 15px;
    }

    .verification-card {
        background: #fff;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0, 0, 0, .08);
    }

    .verification-header {
        background: #087b48;
        color: #fff;
        text-align: center;
        padding: 25px 15px;
    }

    .verification-header h3 {
        margin: 0;
        font-weight: 700;
    }

    .verification-body {
        padding: 30px;
    }

    .status {
        display: inline-block;
        padding: 8px 20px;
        border-radius: 30px;
        font-weight: 700;
        font-size: 14px;
    }

    .status-valid {
        background: #d1e7dd;
        color: #0f5132;
    }

    .info-table td {
        padding: 11px 8px;
        border-bottom: 1px solid #eee;
        vertical-align: top;
    }

    .info-table td:first-child {
        width: 38%;
        font-weight: 600;
    }

    .footer {
        text-align: center;
        color: #777;
        padding: 18px;
        border-top: 1px solid #eee;
        font-size: 13px;
    }

    @media(max-width:576px) {
        .verification-body {
            padding: 18px;
        }

        .info-table td:first-child {
            width: 42%;
        }
    }
    </style>
</head>

<body>

    <div class="verification-wrapper">

        <div class="verification-card">

            <div class="verification-header">

                <h3>নাগরিকত্ব সনদ যাচাই</h3>

                <div class="mt-2">
                    Citizenship Certificate Verification
                </div>

                <div class="mt-2">
                    {{ config('app.name') }}
                </div>

            </div>

            <div class="verification-body">

                <div class="text-center mb-4">

                    <div class="status status-valid">
                        ✓ VERIFIED
                    </div>

                    <h5 class="mt-3 mb-1">
                        This certificate is registered in the system.
                    </h5>

                    <p class="text-muted mb-0">
                        এই নাগরিকত্ব সনদটি সিস্টেমে নিবন্ধিত।
                    </p>

                </div>

                <hr>

                <h5 class="mb-3">Certificate Information</h5>

                <div class="table-responsive">

                    <table class="table info-table">

                        <tr>
                            <td>Certificate Number</td>
                            <td>{{ $citizenship->certificate_no }}</td>
                        </tr>

                        <tr>
                            <td>Applicant Name</td>
                            <td>
                                {{ $citizenship->applicant_name }}
                                @if($citizenship->applicant_name_bengali)
                                <br>
                                {{ $citizenship->applicant_name_bengali }}
                                @endif
                            </td>
                        </tr>

                        <tr>
                            <td>Father's Name</td>
                            <td>
                                {{ $citizenship->father_name }}
                                @if($citizenship->father_name_bengali)
                                <br>
                                {{ $citizenship->father_name_bengali }}
                                @endif
                            </td>
                        </tr>

                        <tr>
                            <td>Mother's Name</td>
                            <td>
                                {{ $citizenship->mother_name }}
                                @if($citizenship->mother_name_bengali)
                                <br>
                                {{ $citizenship->mother_name_bengali }}
                                @endif
                            </td>
                        </tr>

                        <tr>
                            <td>Date of Birth</td>
                            <td>
                                {{ $citizenship->dob?->format('d/m/Y') ?? 'N/A' }}
                            </td>
                        </tr>

                        <tr>
                            <td>Gender</td>
                            <td>{{ $citizenship->gender ?? 'N/A' }}</td>
                        </tr>

                        <tr>
                            <td>Nationality</td>
                            <td>{{ $citizenship->nationality ?? 'N/A' }}</td>
                        </tr>

                        <tr>
                            <td>Religion</td>
                            <td>{{ $citizenship->religion ?? 'N/A' }}</td>
                        </tr>

                        <tr>
                            <td>Occupation</td>
                            <td>{{ $citizenship->occupation ?? 'N/A' }}</td>
                        </tr>

                        <tr>
                            <td>Village</td>
                            <td>
                                {{ $citizenship->village ?? 'N/A' }}
                                @if($citizenship->village_bengali)
                                ({{ $citizenship->village_bengali }})
                                @endif
                            </td>
                        </tr>

                        <tr>
                            <td>Post Office</td>
                            <td>{{ $citizenship->post_office ?? 'N/A' }}</td>
                        </tr>

                        <tr>
                            <td>Post Code</td>
                            <td>{{ $citizenship->post_code ?? 'N/A' }}</td>
                        </tr>

                        <tr>
                            <td>Union</td>
                            <td>{{ $union?->name ?? 'N/A' }}</td>
                        </tr>

                        <tr>
                            <td>Upazila</td>
                            <td>{{ $upazila?->name ?? 'N/A' }}</td>
                        </tr>

                        <tr>
                            <td>District</td>
                            <td>{{ $district?->name ?? 'N/A' }}</td>
                        </tr>

                        <tr>
                            <td>Issuance Date</td>
                            <td>
                                {{ $citizenship->issuance_date?->format('d/m/Y') ?? 'N/A' }}
                            </td>
                        </tr>

                        <tr>
                            <td>Registration Status</td>
                            <td>
                                <span class="badge bg-success">
                                    {{ ucfirst($citizenship->status) }}
                                </span>
                            </td>
                        </tr>

                    </table>

                </div>

                <div class="alert alert-info mt-4 mb-0">
                    <strong>Verification Notice:</strong>
                    This information confirms that the certificate number
                    exists in the registration system. For official
                    confirmation, contact the issuing Union Parishad.
                </div>

            </div>

            <div class="footer">
                {{ config('app.name') }} |
                Citizenship Certificate Verification
                <br>
                This is a computer-generated verification page.
            </div>

        </div>

    </div>

</body>

</html>