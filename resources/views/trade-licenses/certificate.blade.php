<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Trade License {{ $tradeLicense->license_no }}</title>

    <style>
    @font-face {
        font-family: 'Noto Sans Bengali';
        src: url('{{ asset("assets/fonts/NotoSansBengali-Regular.ttf") }}') format('truetype');
        font-weight: 100 900;
        font-style: normal;
    }

    :root {
        --ink: #111111;
        --green: #147a48;
    }

    * {
        box-sizing: border-box;
    }

    body {
        margin: 0;
        padding: 24px;
        background: #eceff1;
        color: var(--ink);
        font-family: Arial, Calibri, sans-serif;
        -webkit-font-smoothing: antialiased;
    }

    body,
    body * {
        font-family: 'Noto Sans Bengali', sans-serif;
    }

    .english {
        font-family: Arial, sans-serif !important;
    }

    .bangla {
        font-family: 'Nikosh', 'Noto Sans Bengali', sans-serif;
        font-weight: normal;
    }

    .toolbar {
        max-width: 794px;
        margin: 0 auto 12px;
        text-align: right;
    }

    .toolbar a,
    .toolbar button {
        display: inline-block;
        padding: 8px 16px;
        border: 0;
        border-radius: 4px;
        background: var(--green);
        color: white;
        font-size: 14px;
        text-decoration: none;
        cursor: pointer;
        margin-left: 5px;
    }

    .sheet {
        position: relative;
        isolation: isolate;
        width: min(100%, 794px);
        min-height: 1050px;
        margin: auto;
        padding: 40px 48px;
        background: #ffffff;
        box-shadow: 0 4px 24px rgba(0, 0, 0, 0.12);
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }

    .top {
        display: grid;
        grid-template-columns: 115px 1fr 180px;
        gap: 10px;
        align-items: start;
    }

    .qr-wrap {
        width: 110px;
        height: 110px;
        margin-top: 32px;
    }

    .qr-wrap img {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }

    .barcode-wrap {
        width: 100%;
        max-width: 180px;
        height: 44px;
        margin-top: 46px;
        justify-self: end;
    }

    .barcode-wrap svg {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }

    .heading {
        text-align: center;
        min-width: 0;
    }

    .logo-image {
        display: block;
        width: 78px;
        height: 78px;
        object-fit: contain;
        margin: 0 auto 10px;
    }

    .heading .gov {
        font-family: "Times New Roman", serif;
        margin: 0 0 6px;
        color: #000000;
        font-size: 19.5px;
        font-weight: 500;
        letter-spacing: 0.2px;
        white-space: nowrap;
    }

    .heading .sub {
        font-family: Arial, Calibri, sans-serif;
        margin: 0;
        font-size: 13.5px;
        line-height: 1.55;
        color: #111;
    }

    .heading .cert {
        font-family: "Times New Roman", serif;
        margin: 14px 0 0;
        font-size: 18px;
        font-weight: 700;
        color: #000;
    }

    .meta {
        display: grid;
        grid-template-columns: 1fr 1.6fr 1fr;
        gap: 12px;
        margin: 26px 0 32px;
        font-size: 13.5px;
        color: #000;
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

    .meta-label {
        font-weight: 400;
        margin-bottom: 4px;
    }

    .meta-item.center .meta-label {
        font-size: 15px;
    }

    .meta-value {
        font-size: 14.5px;
        font-weight: 400;
        letter-spacing: 0.4px;
        overflow-wrap: anywhere;
    }

    .meta-item.center .meta-value {
        font-size: 16px;
        letter-spacing: 1px;
    }

    .watermark-image {
        position: absolute;
        z-index: -1;
        width: 480px;
        height: 480px;
        object-fit: contain;
        opacity: 0.14;
        left: 50%;
        top: 52%;
        transform: translate(-50%, -50%);
        pointer-events: none;
    }

    .details {
        position: relative;
        font-size: 13.5px;
        line-height: 1.5;
        color: #000;
    }

    .section-title {
        font-size: 15px;
        font-weight: bold;
        margin: 18px 0 12px;
        padding-bottom: 5px;
        border-bottom: 1px solid #777;
    }

    .row-2col {
        display: grid;
        grid-template-columns: 1.05fr 1fr;
        column-gap: 24px;
        align-items: start;
        margin-bottom: 15px;
    }

    .row-full {
        margin-bottom: 15px;
    }

    .field {
        display: grid;
        grid-template-columns: 118px 10px 1fr;
        align-items: start;
    }

    .field.eng-label {
        grid-template-columns: 112px 10px 1fr;
    }

    .label {
        font-weight: 400;
    }

    .colon {
        text-align: center;
    }

    .value {
        overflow-wrap: anywhere;
        font-weight: 400;
    }

    .signatures {
        display: flex;
        justify-content: space-between;
        margin-top: auto;
        padding: 100px 10px 0;
    }

    .sig {
        text-align: center;
        font-size: 13.5px;
        line-height: 1.45;
        min-width: 190px;
    }

    .sig-title {
        font-size: 14.5px;
        font-weight: 400;
        margin-bottom: 2px;
    }

    .sig-sub {
        font-size: 12.5px;
    }

    .note {
        margin: 40px 0 0;
        text-align: center;
        color: #111;
        font-size: 10.5px;
    }

    @media (max-width: 700px) {
        body {
            padding: 8px;
        }

        .sheet {
            min-height: 0;
            padding: 20px 16px;
        }

        .top {
            grid-template-columns: 65px 1fr;
        }

        .qr-wrap {
            width: 65px;
            height: 65px;
            margin-top: 10px;
        }

        .barcode-wrap {
            display: none;
        }

        .heading .gov {
            font-size: 13px;
            white-space: normal;
        }

        .heading .sub,
        .heading .cert {
            font-size: 12px;
        }

        .meta,
        .row-2col {
            grid-template-columns: 1fr;
            gap: 8px;
        }

        .meta-item.center,
        .meta-item.right {
            text-align: left;
        }

        .signatures {
            padding-top: 50px;
            gap: 16px;
        }

        .sig {
            min-width: 0;
        }

        .watermark-image {
            width: 280px;
            height: 280px;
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
            box-shadow: none;
            margin: 0;
            padding: 16px 24px;
        }

        @page {
            size: A4 portrait;
            margin: 10mm;
        }
    }
    </style>
</head>

<body>

    <div class="toolbar">
        <a href="{{ route('trade-licenses.download', $tradeLicense->id) }}">
            Download PDF
        </a>

        <button type="button" onclick="window.print()">
            Print Certificate
        </button>
    </div>

    <main class="sheet">

        <!-- Watermark -->
        <img class="watermark-image" src="{{ asset('assets/images/watermark.png') }}" alt="Watermark">

        <!-- Header -->
        <header class="top">

            <!-- QR Code -->
            <div class="qr-wrap">
                <img src="data:image/svg+xml;base64,{{ base64_encode(
                        \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')
                            ->size(220)
                            ->margin(1)
                            ->generate(route('trade-licenses.verify', $tradeLicense->verification_token))
                    ) }}" alt="Trade License Verification QR Code">
            </div>

            <!-- Heading -->
            <div class="heading">

                <img class="logo-image" src="{{ asset('assets/images/logo.png') }}" alt="Logo">

                <div class="gov">
                    Government of the People's Republic of Bangladesh
                </div>

                <div class="sub">
                    Office of the Chairman, Union Parishad<br>
                    {{ $union?->name ?? '' }} Union Parishad<br>
                    {{ $upazila?->name ?? '' }}, {{ $district?->name ?? '' }}
                </div>

                <div class="cert">
                    <span class="bangla">ট্রেড লাইসেন্স</span>
                    /
                    <span>Trade License Certificate</span>
                </div>

            </div>

            <!-- Barcode -->
            <div class="barcode-wrap">
                <svg id="tradeLicenseBarcode"></svg>
            </div>

        </header>

        <!-- License Information -->
        <section class="meta">

            <div class="meta-item">
                <span class="meta-label">Date of Issue</span>
                <span class="meta-value">
                    {{ $tradeLicense->issue_date?->format('d/m/Y') ?? '—' }}
                </span>
            </div>

            <div class="meta-item center">
                <span class="meta-label">Trade License Number</span>
                <span class="meta-value" style="font-weight: bold;">
                    {{ $tradeLicense->license_no ?? '—' }}
                </span>
            </div>

            <div class="meta-item right">
                <span class="meta-label">Expiry Date</span>
                <span class="meta-value">
                    {{ $tradeLicense->expiry_date?->format('d/m/Y') ?? '—' }}
                </span>
            </div>

        </section>

        <section class="details">

            <!-- Applicant Information -->
            <div class="section-title">
                Applicant Information / আবেদনকারীর তথ্য
            </div>

            <div class="row-2col">

                <div class="field">
                    <span class="label bangla">আবেদনকারীর নাম</span>
                    <span class="colon">:</span>
                    <span class="value bangla">
                        {{ $tradeLicense->applicant_name_bengali ?: $tradeLicense->applicant_name }}
                    </span>
                </div>

                <div class="field eng-label">
                    <span class="label">Applicant Name</span>
                    <span class="colon">:</span>
                    <span class="value">
                        {{ $tradeLicense->applicant_name ?? '—' }}
                    </span>
                </div>

            </div>

            <div class="row-2col">

                <div class="field">
                    <span class="label bangla">পিতার নাম</span>
                    <span class="colon">:</span>
                    <span class="value bangla">
                        {{ $tradeLicense->father_name_bengali ?: $tradeLicense->father_name ?: '—' }}
                    </span>
                </div>

                <div class="field eng-label">
                    <span class="label">Father's Name</span>
                    <span class="colon">:</span>
                    <span class="value">
                        {{ $tradeLicense->father_name ?? '—' }}
                    </span>
                </div>

            </div>

            <div class="row-2col">

                <div class="field">
                    <span class="label bangla">মাতার নাম</span>
                    <span class="colon">:</span>
                    <span class="value bangla">
                        {{ $tradeLicense->mother_name_bengali ?: $tradeLicense->mother_name ?: '—' }}
                    </span>
                </div>

                <div class="field eng-label">
                    <span class="label">Mother's Name</span>
                    <span class="colon">:</span>
                    <span class="value">
                        {{ $tradeLicense->mother_name ?? '—' }}
                    </span>
                </div>

            </div>

            <div class="row-2col">

                <div class="field">
                    <span class="label bangla">জাতীয় পরিচয়পত্র</span>
                    <span class="colon">:</span>
                    <span class="value">
                        {{ $tradeLicense->nid_number ?: '—' }}
                    </span>
                </div>

                <div class="field eng-label">
                    <span class="label">Mobile</span>
                    <span class="colon">:</span>
                    <span class="value">
                        {{ $tradeLicense->mobile ?? '—' }}
                    </span>
                </div>

            </div>

            <!-- Business Information -->
            <div class="section-title">
                Business Information / ব্যবসা প্রতিষ্ঠানের তথ্য
            </div>

            <div class="row-2col">

                <div class="field">
                    <span class="label bangla">প্রতিষ্ঠানের নাম</span>
                    <span class="colon">:</span>
                    <span class="value bangla">
                        {{ $tradeLicense->business_name_bengali ?: $tradeLicense->business_name }}
                    </span>
                </div>

                <div class="field eng-label">
                    <span class="label">Business Name</span>
                    <span class="colon">:</span>
                    <span class="value">
                        {{ $tradeLicense->business_name ?? '—' }}
                    </span>
                </div>

            </div>

            <div class="row-2col">

                <div class="field">
                    <span class="label bangla">ব্যবসার শ্রেণি</span>
                    <span class="colon">:</span>
                    <span class="value">
                        {{ $tradeLicense->business_category ?? '—' }}
                    </span>
                </div>

                <div class="field eng-label">
                    <span class="label">Subcategory</span>
                    <span class="colon">:</span>
                    <span class="value">
                        {{ $tradeLicense->business_subcategory ?? '—' }}
                    </span>
                </div>

            </div>

            <div class="row-2col">

                <div class="field">
                    <span class="label bangla">ব্যবসার ধরন</span>
                    <span class="colon">:</span>
                    <span class="value bangla">
                        {{ $tradeLicense->business_type_bengali ?: $tradeLicense->business_type ?: '—' }}
                    </span>
                </div>

                <div class="field eng-label">
                    <span class="label">Business Type</span>
                    <span class="colon">:</span>
                    <span class="value">
                        {{ $tradeLicense->business_type ?? '—' }}
                    </span>
                </div>

            </div>

            <div class="row-2col">

                <div class="field">
                    <span class="label bangla">মালিকানার ধরন</span>
                    <span class="colon">:</span>
                    <span class="value">
                        {{ $tradeLicense->ownership_type ?? '—' }}
                    </span>
                </div>

                <div class="field eng-label">
                    <span class="label">Capital Amount</span>
                    <span class="colon">:</span>
                    <span class="value">
                        {{ $tradeLicense->capital_amount !== null ? number_format((float) $tradeLicense->capital_amount, 2) : '—' }}
                    </span>
                </div>

            </div>

            <div class="row-2col">

                <div class="field">
                    <span class="label bangla">ব্যবসা শুরুর তারিখ</span>
                    <span class="colon">:</span>
                    <span class="value">
                        {{ $tradeLicense->business_start_date?->format('d/m/Y') ?? '—' }}
                    </span>
                </div>

                <div class="field eng-label">
                    <span class="label">Business Mobile</span>
                    <span class="colon">:</span>
                    <span class="value">
                        {{ $tradeLicense->business_mobile ?? '—' }}
                    </span>
                </div>

            </div>

            <!-- Address -->
            <div class="section-title">
                Business Address / ব্যবসা প্রতিষ্ঠানের ঠিকানা
            </div>

            <div class="row-full">

                <div class="field">
                    <span class="label bangla">ঠিকানা</span>
                    <span class="colon">:</span>
                    <span class="value bangla">

                        @php
                        $addressBn = [];

                        if ($division?->name_bn) {
                        $addressBn[] = 'বিভাগ: ' . $division->name_bn;
                        }

                        if ($district?->name_bn) {
                        $addressBn[] = 'জেলা: ' . $district->name_bn;
                        }

                        if ($upazila?->name_bn) {
                        $addressBn[] = 'উপজেলা: ' . $upazila->name_bn;
                        }

                        if ($union?->name_bn) {
                        $addressBn[] = 'ইউনিয়ন: ' . $union->name_bn;
                        }

                        if ($tradeLicense->ward) {
                        $addressBn[] = 'ওয়ার্ড: ' . $tradeLicense->ward;
                        }

                        if ($tradeLicense->village_bengali) {
                        $addressBn[] = 'গ্রাম: ' . $tradeLicense->village_bengali;
                        }

                        if ($tradeLicense->post_office) {
                        $addressBn[] = 'ডাকঘর: ' . $tradeLicense->post_office;
                        }

                        if ($tradeLicense->holding_no) {
                        $addressBn[] = 'হোল্ডিং: ' . $tradeLicense->holding_no;
                        }
                        @endphp

                        {{ implode(', ', $addressBn) ?: '—' }}

                    </span>
                </div>

            </div>

            <div class="row-full">

                <div class="field">
                    <span class="label">Address</span>
                    <span class="colon">:</span>
                    <span class="value">

                        @php
                        $addressEn = [];

                        if ($division?->name) {
                        $addressEn[] = 'Division: ' . $division->name;
                        }

                        if ($district?->name) {
                        $addressEn[] = 'District: ' . $district->name;
                        }

                        if ($upazila?->name) {
                        $addressEn[] = 'Upazila: ' . $upazila->name;
                        }

                        if ($union?->name) {
                        $addressEn[] = 'Union: ' . $union->name;
                        }

                        if ($tradeLicense->ward) {
                        $addressEn[] = 'Ward: ' . $tradeLicense->ward;
                        }

                        if ($tradeLicense->village) {
                        $addressEn[] = 'Village: ' . $tradeLicense->village;
                        }

                        if ($tradeLicense->post_office) {
                        $addressEn[] = 'Post Office: ' . $tradeLicense->post_office;
                        }

                        if ($tradeLicense->post_code) {
                        $addressEn[] = 'Post Code: ' . $tradeLicense->post_code;
                        }

                        if ($tradeLicense->holding_no) {
                        $addressEn[] = 'Holding No.: ' . $tradeLicense->holding_no;
                        }

                        if ($tradeLicense->business_address) {
                        $addressEn[] = $tradeLicense->business_address;
                        }
                        @endphp

                        {{ implode(', ', $addressEn) ?: '—' }}

                    </span>
                </div>

            </div>

            <!-- Fee -->
            <div class="row-2col">

                <div class="field">
                    <span class="label bangla">লাইসেন্স ফি</span>
                    <span class="colon">:</span>
                    <span class="value">
                        {{ $tradeLicense->license_fee !== null ? number_format((float) $tradeLicense->license_fee, 2) . ' BDT' : '—' }}
                    </span>
                </div>

                <div class="field eng-label">
                    <span class="label">License Status</span>
                    <span class="colon">:</span>
                    <span class="value">
                        {{ ucfirst($tradeLicense->status ?? 'registered') }}
                    </span>
                </div>

            </div>

        </section>

        <!-- Signatures -->
        <section class="signatures">

            <div class="sig">
                <div class="sig-title">Seal &amp; Signature</div>
                <div class="sig-sub">Authorized Officer</div>
                <div class="sig-sub">(Preparation &amp; Verification)</div>
            </div>

            <div class="sig">
                <div class="sig-title">Seal &amp; Signature</div>
                <div class="sig-sub">Chairman</div>
                <div class="sig-sub">Union Parishad</div>
            </div>

        </section>

        <!-- Footer -->
        <p class="note">
            This Trade License is issued by the Union Parishad.
            To verify this certificate, please scan the QR Code or Barcode.
        </p>

    </main>

    <!-- Barcode Library -->
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"></script>

    @php
    $licenseNumberForBarcode = $tradeLicense->license_no ?? '';
    @endphp

    <script>
    document.addEventListener('DOMContentLoaded', function() {

        const licenseNumber = @json($licenseNumberForBarcode);

        if (licenseNumber !== '' && typeof JsBarcode !== 'undefined') {
            JsBarcode("#tradeLicenseBarcode", licenseNumber, {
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