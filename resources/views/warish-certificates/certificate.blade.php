<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Warish Certificate {{ $warishCertificate->certificate_no }}</title>

    <style>
    @font-face {
        font-family: 'Noto Sans Bengali';
        src: url('{{ asset("assets/fonts/NotoSansBengali-Regular.ttf") }}') format('truetype');
        font-weight: 100 900;
    }

    * {
        box-sizing: border-box;
    }

    body {
        margin: 0;
        padding: 24px;
        background: #eceff1;
        color: #111;
        font-family: Arial, sans-serif;
    }

    body,
    body * {
        font-family: 'Noto Sans Bengali', sans-serif;
    }

    .english {
        font-family: Arial, sans-serif !important;
    }

    .bangla {
        font-family: 'Noto Sans Bengali', sans-serif;
    }

    .toolbar {
        max-width: 794px;
        margin: 0 auto 12px;
        text-align: right;
    }

    .toolbar button {
        padding: 8px 16px;
        border: 0;
        border-radius: 4px;
        background: #147a48;
        color: white;
        font-size: 14px;
        cursor: pointer;
        margin-left: 5px;
    }

    .sheet {
        position: relative;
        isolation: isolate;
        width: min(100%, 794px);
        min-height: 1050px;
        margin: auto;
        padding: 35px 45px;
        background: white;
        box-shadow: 0 4px 24px rgba(0, 0, 0, .12);
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }

    .watermark-image {
        position: absolute;
        z-index: -1;
        width: 430px;
        height: 430px;
        object-fit: contain;
        opacity: .12;
        left: 50%;
        top: 52%;
        transform: translate(-50%, -50%);
        pointer-events: none;
    }

    .top {
        display: grid;
        grid-template-columns: 100px 1fr 150px;
        gap: 10px;
        align-items: start;
    }

    .qr-wrap {
        width: 95px;
        height: 95px;
        margin-top: 30px;
    }

    .qr-wrap img {
        width: 100%;
        height: 100%;
    }

    .barcode-wrap {
        width: 150px;
        height: 44px;
        margin-top: 42px;
        justify-self: end;
    }

    .barcode-wrap svg {
        width: 100%;
        height: 100%;
    }

    .heading {
        text-align: center;
        min-width: 0;
    }

    .logo-image {
        display: block;
        width: 75px;
        height: 75px;
        object-fit: contain;
        margin: 0 auto 8px;
    }

    .gov {
        font-family: "Times New Roman", serif !important;
        margin: 0 0 5px;
        font-size: 18px;
        font-weight: 500;
        white-space: nowrap;
    }

    .sub {
        font-family: Arial, sans-serif !important;
        font-size: 13px;
        line-height: 1.5;
    }

    .rule {
        font-family: Arial, sans-serif !important;
        font-size: 12px;
        margin-top: 3px;
    }

    .cert {
        margin-top: 12px;
        font-size: 19px;
        font-weight: bold;
        text-align: center;
    }

    .meta {
        display: grid;
        grid-template-columns: 1fr 1.6fr 1fr;
        gap: 10px;
        margin: 24px 0 22px;
        font-size: 13px;
    }

    .meta-item {
        display: flex;
        flex-direction: column;
    }

    .meta-item.center {
        text-align: center;
    }

    .meta-item.right {
        text-align: right;
    }

    .meta-value {
        font-size: 14px;
        font-weight: bold;
    }

    .details {
        position: relative;
        font-size: 13px;
        line-height: 1.6;
    }

    .section-title {
        font-size: 15px;
        font-weight: bold;
        margin: 15px 0 8px;
        padding-bottom: 4px;
        border-bottom: 1px solid #555;
    }

    .info-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px 20px;
    }

    .field {
        display: grid;
        grid-template-columns: 125px 10px 1fr;
        align-items: start;
    }

    .label {
        font-weight: 500;
    }

    .colon {
        text-align: center;
    }

    .value {
        overflow-wrap: anywhere;
    }

    .heirs-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 8px;
        font-size: 11.5px;
    }

    .heirs-table th,
    .heirs-table td {
        border: 1px solid #555;
        padding: 6px 5px;
        text-align: left;
        vertical-align: middle;
    }

    .heirs-table th {
        background: #e9ecef;
        font-weight: bold;
        text-align: center;
    }

    .heirs-table td:first-child {
        text-align: center;
    }

    .signatures {
        display: flex;
        justify-content: space-between;
        margin-top: auto;
        padding: 75px 10px 0;
    }

    .sig {
        text-align: center;
        font-size: 13px;
        min-width: 180px;
    }

    .sig-title {
        font-size: 14px;
        margin-bottom: 3px;
    }

    .note {
        margin: 35px 0 0;
        text-align: center;
        font-size: 10px;
    }

    @media(max-width:700px) {
        body {
            padding: 8px;
        }

        .sheet {
            min-height: 0;
            padding: 20px 14px;
        }

        .top {
            grid-template-columns: 60px 1fr;
        }

        .qr-wrap {
            width: 60px;
            height: 60px;
            margin-top: 10px;
        }

        .barcode-wrap {
            display: none;
        }

        .gov {
            font-size: 12px;
            white-space: normal;
        }

        .sub {
            font-size: 11px;
        }

        .meta,
        .info-grid {
            grid-template-columns: 1fr;
            gap: 8px;
        }

        .meta-item.center,
        .meta-item.right {
            text-align: left;
        }

        .heirs-table {
            font-size: 9px;
        }

        .heirs-table th,
        .heirs-table td {
            padding: 4px 2px;
        }

        .signatures {
            padding-top: 50px;
            gap: 10px;
        }

        .sig {
            min-width: 0;
        }
    }

    @media print {
        body {
            padding: 0;
            background: white;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .toolbar {
            display: none;
        }

        .sheet {
            width: 100%;
            min-height: 273mm;
            margin: 0;
            padding: 12px 20px;
            box-shadow: none;
            overflow: visible;
        }

        @page {
            size: A4 portrait;
            margin: 10mm;
        }

        .heirs-table {
            page-break-inside: auto;
        }

        .heirs-table tr {
            page-break-inside: avoid;
        }
    }
    </style>
</head>

<body>

    <div class="toolbar">
        <button type="button" id="downloadPdfBtn">Download PDF</button>
        <button type="button" onclick="window.print()">Print Certificate</button>
    </div>

    <main class="sheet">

        <img class="watermark-image" src="{{ asset('assets/images/watermark.png') }}" alt="Watermark">

        <header class="top">

            <div class="qr-wrap">
                <img src="data:image/svg+xml;base64,{{ base64_encode(
                        \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')
                            ->size(220)
                            ->margin(1)
                            ->generate(route('warish-certificates.verify', $warishCertificate->verification_token))
                    ) }}" alt="Verification QR Code">
            </div>

            <div class="heading">

                <img class="logo-image" src="{{ asset('assets/images/logo.png') }}" alt="Logo">

                <div class="gov">
                    Government of the People's Republic of Bangladesh
                </div>

                <div class="sub">
                    Office of the Chairman<br>
                    {{ $union?->name ?? config('app.name') }} Union Parishad<br>
                    {{ $upazila?->name ?? '' }}, {{ $district?->name ?? '' }}
                </div>

                <div class="rule">(Warish Certificate)</div>

                <div class="cert">
                    <span class="bangla">ওয়ারিশ সনদ</span>
                    /
                    <span class="english">Warish Certificate</span>
                </div>

            </div>

            <div class="barcode-wrap">
                <svg id="warishBarcode"></svg>
            </div>

        </header>

        <section class="meta">

            <div class="meta-item">
                <span>Issue Date</span>
                <span class="meta-value">
                    {{ $warishCertificate->issue_date?->format('d/m/Y') ?? '—' }}
                </span>
            </div>

            <div class="meta-item center">
                <span>Certificate Number</span>
                <span class="meta-value">
                    {{ $warishCertificate->certificate_no ?? '—' }}
                </span>
            </div>

            <div class="meta-item right">
                <span>Status</span>
                <span class="meta-value">
                    {{ ucfirst($warishCertificate->status ?? 'Registered') }}
                </span>
            </div>

        </section>

        <section class="details">

            <div class="section-title">মৃত ব্যক্তির পরিচিতি / Deceased Person Information</div>

            <div class="info-grid">

                <div class="field">
                    <span class="label">নাম</span>
                    <span class="colon">:</span>
                    <span class="value">
                        {{ $warishCertificate->deceased_name_bn ?: $warishCertificate->deceased_name }}
                    </span>
                </div>

                <div class="field">
                    <span class="label">Name</span>
                    <span class="colon">:</span>
                    <span class="value">
                        {{ $warishCertificate->deceased_name ?? '—' }}
                    </span>
                </div>

                <div class="field">
                    <span class="label">পিতার নাম</span>
                    <span class="colon">:</span>
                    <span class="value">
                        {{ $warishCertificate->deceased_father_name ?? '—' }}
                    </span>
                </div>

                <div class="field">
                    <span class="label">মাতার নাম</span>
                    <span class="colon">:</span>
                    <span class="value">
                        {{ $warishCertificate->deceased_mother_name ?? '—' }}
                    </span>
                </div>

                <div class="field">
                    <span class="label">স্বামী/স্ত্রী</span>
                    <span class="colon">:</span>
                    <span class="value">
                        {{ $warishCertificate->deceased_spouse_name ?? '—' }}
                    </span>
                </div>

                <div class="field">
                    <span class="label">মৃত্যুর তারিখ</span>
                    <span class="colon">:</span>
                    <span class="value">
                        {{ $warishCertificate->death_date?->format('d/m/Y') ?? '—' }}
                    </span>
                </div>

            </div>

            <div class="section-title">আবেদনকারীর পরিচিতি / Applicant Information</div>

            <div class="info-grid">

                <div class="field">
                    <span class="label">নাম</span>
                    <span class="colon">:</span>
                    <span class="value">
                        {{ $warishCertificate->applicant_name_bn ?: $warishCertificate->applicant_name }}
                    </span>
                </div>

                <div class="field">
                    <span class="label">Name</span>
                    <span class="colon">:</span>
                    <span class="value">
                        {{ $warishCertificate->applicant_name ?? '—' }}
                    </span>
                </div>

                <div class="field">
                    <span class="label">পিতার নাম</span>
                    <span class="colon">:</span>
                    <span class="value">
                        {{ $warishCertificate->applicant_father_name ?? '—' }}
                    </span>
                </div>

                <div class="field">
                    <span class="label">মাতার নাম</span>
                    <span class="colon">:</span>
                    <span class="value">
                        {{ $warishCertificate->applicant_mother_name ?? '—' }}
                    </span>
                </div>

            </div>

            <div class="section-title">ওয়ারিশগণের তালিকা / List of Legal Heirs</div>

            <table class="heirs-table">
                <thead>
                    <tr>
                        <th style="width: 35px;">ক্রমিক</th>
                        <th>ওয়ারিশের নাম</th>
                        <th>সম্পর্ক</th>
                        <th style="width: 50px;">বয়স</th>
                        <th>NID / Birth Registration</th>
                        <th>বৈবাহিক অবস্থা</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse(($warishCertificate->heirs ?? []) as $index => $heir)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>
                            {{ $heir['name_bn'] ?? $heir['name'] ?? '—' }}
                            @if(!empty($heir['name']))
                            <br>
                            <span class="english">{{ $heir['name'] }}</span>
                            @endif
                        </td>
                        <td>
                            {{ $heir['relationship_bn'] ?? $heir['relationship'] ?? '—' }}
                        </td>
                        <td>{{ $heir['age'] ?? '—' }}</td>
                        <td>
                            {{ $heir['nid'] ?? $heir['birth_reg_no'] ?? '—' }}
                        </td>
                        <td>
                            {{ $heir['marital_status'] ?? '—' }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="text-align:center;">
                            কোনো ওয়ারিশের তথ্য পাওয়া যায়নি।
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="section-title">ঠিকানা / Address</div>

            <div class="info-grid">

                <div class="field">
                    <span class="label">গ্রাম</span>
                    <span class="colon">:</span>
                    <span class="value">
                        {{ $warishCertificate->village_bn ?: $warishCertificate->village ?? '—' }}
                    </span>
                </div>

                <div class="field">
                    <span class="label">Village</span>
                    <span class="colon">:</span>
                    <span class="value">
                        {{ $warishCertificate->village ?? '—' }}
                    </span>
                </div>

                <div class="field">
                    <span class="label">ডাকঘর</span>
                    <span class="colon">:</span>
                    <span class="value">
                        {{ $warishCertificate->post_office ?? '—' }}
                    </span>
                </div>

                <div class="field">
                    <span class="label">ওয়ার্ড নম্বর</span>
                    <span class="colon">:</span>
                    <span class="value">
                        {{ $warishCertificate->ward ?? '—' }}
                    </span>
                </div>

                <div class="field">
                    <span class="label">ইউনিয়ন</span>
                    <span class="colon">:</span>
                    <span class="value">
                        {{ $union?->name_bn ?? $union?->name ?? '—' }}
                    </span>
                </div>

                <div class="field">
                    <span class="label">উপজেলা, জেলা</span>
                    <span class="colon">:</span>
                    <span class="value">
                        {{ $upazila?->name ?? '' }}, {{ $district?->name ?? '' }}
                    </span>
                </div>

            </div>

            @if($warishCertificate->remarks)
            <div class="section-title">মন্তব্য / Remarks</div>
            <p>{{ $warishCertificate->remarks }}</p>
            @endif

        </section>

        <section class="signatures">

            <div class="sig">
                <div class="sig-title">Seal &amp; Signature</div>
                <div>সচিব</div>
                <div>Union Parishad Secretary</div>
            </div>

            <div class="sig">
                <div class="sig-title">Seal &amp; Signature</div>
                <div>চেয়ারম্যান</div>
                <div>Chairman</div>
            </div>

        </section>

        <p class="note">
            This certificate is digitally generated. To verify this certificate,
            please scan the QR Code or Barcode.
        </p>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"></script>

    @php
    $barcodeNumber = $warishCertificate->certificate_no ?? '';
    @endphp

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const certificateNumber = @json($barcodeNumber);

        if (certificateNumber && typeof JsBarcode !== 'undefined') {
            JsBarcode("#warishBarcode", certificateNumber, {
                format: "CODE128",
                width: 2,
                height: 44,
                displayValue: false,
                margin: 0,
                background: "#ffffff",
                lineColor: "#000000"
            });
        }
    });
    </script>
</body>

</html>