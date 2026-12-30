<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Unmarried Certificate Verification</title>

    <style>
    @font-face {
        font-family: 'Noto Sans Bengali';
        src: url('{{ asset("assets/fonts/NotoSansBengali-Regular.ttf") }}') format('truetype');
    }

    * {
        box-sizing: border-box;
    }

    body {
        margin: 0;
        padding: 25px;
        background: #f1f5f9;
        color: #111827;
        font-family: Arial, 'Noto Sans Bengali', sans-serif;
    }

    .container {
        max-width: 850px;
        margin: 25px auto;
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 4px 25px rgba(0, 0, 0, .10);
        overflow: hidden;
    }

    .header {
        background: #147a48;
        color: white;
        padding: 25px;
        text-align: center;
    }

    .header img {
        width: 75px;
        height: 75px;
        object-fit: contain;
        background: white;
        border-radius: 50%;
        padding: 5px;
    }

    .header h2 {
        margin: 12px 0 5px;
        font-size: 22px;
    }

    .header p {
        margin: 0;
        font-size: 14px;
    }

    .content {
        padding: 30px;
    }

    .status {
        text-align: center;
        padding: 15px;
        margin-bottom: 25px;
        background: #e8f7ee;
        color: #147a48;
        border: 1px solid #b7e4c7;
        border-radius: 6px;
        font-weight: bold;
    }

    .status span {
        display: block;
        font-size: 13px;
        margin-top: 5px;
        font-weight: normal;
    }

    .section-title {
        font-size: 17px;
        font-weight: bold;
        color: #147a48;
        border-bottom: 2px solid #147a48;
        padding-bottom: 9px;
        margin: 25px 0 15px;
    }

    .details {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
    }

    .item {
        padding: 12px;
        background: #f8fafc;
        border: 1px solid #e5e7eb;
        border-radius: 5px;
        overflow-wrap: anywhere;
    }

    .label {
        display: block;
        color: #64748b;
        font-size: 12px;
        margin-bottom: 5px;
    }

    .value {
        font-size: 14px;
        font-weight: 600;
        color: #111827;
    }

    .footer {
        background: #f8fafc;
        border-top: 1px solid #e5e7eb;
        padding: 18px;
        text-align: center;
        color: #64748b;
        font-size: 12px;
        line-height: 1.7;
    }

    .back-btn {
        display: inline-block;
        padding: 10px 18px;
        margin-top: 20px;
        background: #147a48;
        color: white;
        text-decoration: none;
        border-radius: 5px;
    }

    @media(max-width: 600px) {
        body {
            padding: 10px;
        }

        .content {
            padding: 18px;
        }

        .details {
            grid-template-columns: 1fr;
        }
    }

    @media print {
        body {
            padding: 0;
            background: white;
        }

        .container {
            box-shadow: none;
            margin: 0;
        }

        .back-btn {
            display: none;
        }
    }
    </style>
</head>

<body>

    <main class="container">

        <header class="header">

            <img src="{{ asset('assets/images/logo.png') }}" alt="Union Parishad Logo">

            <h2>Government of the People's Republic of Bangladesh</h2>

            <p>Union Parishad Certificate Verification System</p>

            <p class="bangla">অবিবাহিত সনদপত্র যাচাই ব্যবস্থা</p>

        </header>

        <section class="content">

            <div class="status">
                ✓ Certificate Record Found
                <span>সনদের তথ্য ডাটাবেজে পাওয়া গেছে</span>
            </div>

            <div class="section-title">
                Certificate Information
            </div>

            <div class="details">

                <div class="item">
                    <span class="label">Certificate Number</span>
                    <span class="value">
                        {{ $certificate->certificate_no ?? '—' }}
                    </span>
                </div>

                <div class="item">
                    <span class="label">Issue Date</span>
                    <span class="value">
                        {{ $certificate->issue_date?->format('d/m/Y') ?? '—' }}
                    </span>
                </div>

                <div class="item">
                    <span class="label">Certificate Type</span>
                    <span class="value">Unmarried Certificate</span>
                </div>

                <div class="item">
                    <span class="label">Registration Status</span>
                    <span class="value">
                        {{ ucfirst($certificate->status ?? 'registered') }}
                    </span>
                </div>

            </div>

            <div class="section-title">
                Applicant Information
            </div>

            <div class="details">

                <div class="item">
                    <span class="label">Applicant Name (English)</span>
                    <span class="value">
                        {{ $certificate->applicant_name ?: '—' }}
                    </span>
                </div>

                <div class="item">
                    <span class="label">আবেদনকারীর নাম (বাংলা)</span>
                    <span class="value">
                        {{ $certificate->applicant_name_bn ?: '—' }}
                    </span>
                </div>

                <div class="item">
                    <span class="label">Father's Name</span>
                    <span class="value">
                        {{ $certificate->father_name ?: '—' }}
                    </span>
                </div>

                <div class="item">
                    <span class="label">পিতার নাম</span>
                    <span class="value">
                        {{ $certificate->father_name_bn ?: '—' }}
                    </span>
                </div>

                <div class="item">
                    <span class="label">Mother's Name</span>
                    <span class="value">
                        {{ $certificate->mother_name ?: '—' }}
                    </span>
                </div>

                <div class="item">
                    <span class="label">মাতার নাম</span>
                    <span class="value">
                        {{ $certificate->mother_name_bn ?: '—' }}
                    </span>
                </div>

            </div>

            <div class="section-title">
                Address Information
            </div>

            <div class="details">

                <div class="item">
                    <span class="label">Village</span>
                    <span class="value">
                        {{ $certificate->village ?: '—' }}
                    </span>
                </div>

                <div class="item">
                    <span class="label">গ্রাম</span>
                    <span class="value">
                        {{ $certificate->village_bn ?: '—' }}
                    </span>
                </div>

                <div class="item">
                    <span class="label">Ward Number</span>
                    <span class="value">
                        {{ $certificate->ward ?: '—' }}
                    </span>
                </div>

                <div class="item">
                    <span class="label">Post Office</span>
                    <span class="value">
                        {{ $certificate->post_office ?: '—' }}
                    </span>
                </div>

            </div>

            <div style="text-align:center;">
                <a href="javascript:window.print()" class="back-btn">
                    Print Verification
                </a>
            </div>

        </section>

        <footer class="footer">
            This verification information is retrieved from the Union Parishad database.
            <br>
            সনদের তথ্য যাচাইয়ের জন্য ইউনিয়ন পরিষদের মূল রেকর্ড অনুসরণ করুন।
        </footer>

    </main>

</body>

</html>