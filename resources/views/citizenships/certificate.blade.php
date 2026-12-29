<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Citizenship Certificate {{ $citizenship->certificate_no }}</title>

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

    .toolbar button {
        padding: 8px 16px;
        border: 0;
        border-radius: 4px;
        background: var(--green);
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
        color: #000;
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

    .heading .rule {
        font-family: Arial, sans-serif;
        font-size: 12.5px;
        margin-top: 2px;
    }

    .heading .cert {
        font-family: "Times New Roman", serif;
        margin: 14px 0 0;
        font-size: 17.5px;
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

    .row-2col {
        display: grid;
        grid-template-columns: 1.05fr 1fr;
        column-gap: 24px;
        align-items: start;
        margin-bottom: 18px;
    }

    .row-full {
        margin-bottom: 18px;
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
        padding: 90px 10px 0;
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
        margin: 48px 0 0;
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

        .bangla {
            font-family: 'Nikosh', 'Noto Sans Bengali', sans-serif;
        }

        @page {
            size: A4 portrait;
            margin: 10mm;
        }
    }
    </style>
</head>

<body>

    <!-- Toolbar -->
    <div class="toolbar">

        <button type="button" id="downloadPdfBtn">
            Download PDF
        </button>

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
                            ->generate(route('citizenships.verify', $citizenship->verification_token))
                    ) }}" alt="Certificate Verification QR Code">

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

                    {{ $upazila?->name ?? '' }},
                    {{ $district?->name ?? '' }}

                </div>

                <div class="rule">
                    Citizenship Certificate
                </div>

                <div class="cert" style="white-space: nowrap; text-align: center;">

                    <span class="bangla">
                        নাগরিকত্ব সনদ
                    </span>

                    /

                    <span>
                        Citizenship Certificate
                    </span>

                </div>

            </div>

            <!-- Barcode -->
            <div class="barcode-wrap">
                <svg id="citizenshipBarcode"></svg>
            </div>

        </header>


        <!-- Registration Information -->
        <section class="meta">

            <div class="meta-item">

                <span class="meta-label">
                    Date of Registration
                </span>

                <span class="meta-value">
                    {{ $citizenship->created_at?->format('d/m/Y') ?? '—' }}
                </span>

            </div>

            <div class="meta-item center">

                <span class="meta-label">
                    Certificate Number
                </span>

                <span class="meta-value" style="font-weight: bold;">
                    {{ $citizenship->certificate_no ?? '—' }}
                </span>

            </div>

            <div class="meta-item right">

                <span class="meta-label">
                    Date of Issuance
                </span>

                <span class="meta-value">
                    {{ $citizenship->issuance_date?->format('d/m/Y') ?? '—' }}
                </span>

            </div>

        </section>


        <!-- Citizenship Details -->
        <section class="details">

            <!-- Applicant Name -->
            <div class="row-2col">

                <div class="field">

                    <span class="label bangla">
                        নাম
                    </span>

                    <span class="colon">:</span>

                    <span class="value bangla">
                        {{ $citizenship->applicant_name_bengali ?: $citizenship->applicant_name }}
                    </span>

                </div>

                <div class="field eng-label">

                    <span class="label">
                        Name
                    </span>

                    <span class="colon">:</span>

                    <span class="value">
                        {{ $citizenship->applicant_name }}
                    </span>

                </div>

            </div>


            <!-- Father -->
            <div class="row-2col">

                <div class="field">

                    <span class="label bangla">
                        পিতার নাম
                    </span>

                    <span class="colon">:</span>

                    <span class="value bangla">
                        {{ $citizenship->father_name_bengali ?: $citizenship->father_name }}
                    </span>

                </div>

                <div class="field eng-label">

                    <span class="label">
                        Father's Name
                    </span>

                    <span class="colon">:</span>

                    <span class="value">
                        {{ $citizenship->father_name }}
                    </span>

                </div>

            </div>


            <!-- Mother -->
            <div class="row-2col">

                <div class="field">

                    <span class="label bangla">
                        মাতার নাম
                    </span>

                    <span class="colon">:</span>

                    <span class="value bangla">
                        {{ $citizenship->mother_name_bengali ?: $citizenship->mother_name }}
                    </span>

                </div>

                <div class="field eng-label">

                    <span class="label">
                        Mother's Name
                    </span>

                    <span class="colon">:</span>

                    <span class="value">
                        {{ $citizenship->mother_name }}
                    </span>

                </div>

            </div>


            <!-- Spouse -->
            @if($citizenship->spouse_name || $citizenship->spouse_name_bengali)

            <div class="row-2col">

                <div class="field">

                    <span class="label bangla">
                        স্বামী/স্ত্রীর নাম
                    </span>

                    <span class="colon">:</span>

                    <span class="value bangla">
                        {{ $citizenship->spouse_name_bengali ?: $citizenship->spouse_name }}
                    </span>

                </div>

                <div class="field eng-label">

                    <span class="label">
                        Spouse Name
                    </span>

                    <span class="colon">:</span>

                    <span class="value">
                        {{ $citizenship->spouse_name ?? '—' }}
                    </span>

                </div>

            </div>

            @endif


            <!-- Date of Birth -->
            <div class="row-2col">

                <div class="field">

                    <span class="label bangla">
                        জন্ম তারিখ
                    </span>

                    <span class="colon">:</span>

                    <span class="value">
                        {{ $citizenship->dob?->format('d/m/Y') ?? '—' }}
                    </span>

                </div>

                <div class="field eng-label">

                    <span class="label">
                        Date of Birth
                    </span>

                    <span class="colon">:</span>

                    <span class="value">
                        {{ $citizenship->dob?->format('d/m/Y') ?? '—' }}
                    </span>

                </div>

            </div>


            <!-- Gender -->
            <div class="row-2col">

                <div class="field">

                    <span class="label bangla">
                        লিঙ্গ
                    </span>

                    <span class="colon">:</span>

                    <span class="value bangla">

                        @switch($citizenship->gender)
                        @case('Male')
                        পুরুষ
                        @break

                        @case('Female')
                        মহিলা
                        @break

                        @case('Other')
                        অন্যান্য
                        @break

                        @default
                        —
                        @endswitch

                    </span>

                </div>

                <div class="field eng-label">

                    <span class="label">
                        Gender
                    </span>

                    <span class="colon">:</span>

                    <span class="value">
                        {{ $citizenship->gender ?? '—' }}
                    </span>

                </div>

            </div>


            <!-- Religion -->
            <div class="row-2col">

                <div class="field">

                    <span class="label bangla">
                        ধর্ম
                    </span>

                    <span class="colon">:</span>

                    <span class="value bangla">
                        {{ $citizenship->religion ?? '—' }}
                    </span>

                </div>

                <div class="field eng-label">

                    <span class="label">
                        Religion
                    </span>

                    <span class="colon">:</span>

                    <span class="value">
                        {{ $citizenship->religion ?? '—' }}
                    </span>

                </div>

            </div>


            <!-- Occupation -->
            <div class="row-2col">

                <div class="field">

                    <span class="label bangla">
                        পেশা
                    </span>

                    <span class="colon">:</span>

                    <span class="value bangla">
                        {{ $citizenship->occupation ?? '—' }}
                    </span>

                </div>

                <div class="field eng-label">

                    <span class="label">
                        Occupation
                    </span>

                    <span class="colon">:</span>

                    <span class="value">
                        {{ $citizenship->occupation ?? '—' }}
                    </span>

                </div>

            </div>


            <!-- Nationality -->
            <div class="row-2col">

                <div class="field">

                    <span class="label bangla">
                        জাতীয়তা
                    </span>

                    <span class="colon">:</span>

                    <span class="value bangla">
                        {{ $citizenship->nationality === 'Bangladeshi' ? 'বাংলাদেশী' : ($citizenship->nationality ?? '—') }}
                    </span>

                </div>

                <div class="field eng-label">

                    <span class="label">
                        Nationality
                    </span>

                    <span class="colon">:</span>

                    <span class="value">
                        {{ $citizenship->nationality ?? '—' }}
                    </span>

                </div>

            </div>


            <!-- NID -->
            <div class="row-2col">

                <div class="field">

                    <span class="label bangla">
                        জাতীয় পরিচয়পত্র নং
                    </span>

                    <span class="colon">:</span>

                    <span class="value">
                        {{ $citizenship->nid_number ?? '—' }}
                    </span>

                </div>

                <div class="field eng-label">

                    <span class="label">
                        NID Number
                    </span>

                    <span class="colon">:</span>

                    <span class="value">
                        {{ $citizenship->nid_number ?? '—' }}
                    </span>

                </div>

            </div>


            <!-- Birth Registration -->
            <div class="row-2col">

                <div class="field">

                    <span class="label bangla">
                        জন্ম নিবন্ধন নং
                    </span>

                    <span class="colon">:</span>

                    <span class="value">
                        {{ $citizenship->birth_reg_no ?? '—' }}
                    </span>

                </div>

                <div class="field eng-label">

                    <span class="label">
                        Birth Reg. No.
                    </span>

                    <span class="colon">:</span>

                    <span class="value">
                        {{ $citizenship->birth_reg_no ?? '—' }}
                    </span>

                </div>

            </div>


            <!-- Mobile -->
            <div class="row-2col">

                <div class="field">

                    <span class="label bangla">
                        মোবাইল
                    </span>

                    <span class="colon">:</span>

                    <span class="value">
                        {{ $citizenship->mobile ?? '—' }}
                    </span>

                </div>

                <div class="field eng-label">

                    <span class="label">
                        Mobile
                    </span>

                    <span class="colon">:</span>

                    <span class="value">
                        {{ $citizenship->mobile ?? '—' }}
                    </span>

                </div>

            </div>


            <!-- Permanent Address -->
            <div class="row-2col">

                <div class="field">

                    <span class="label bangla">
                        স্থায়ী ঠিকানা
                    </span>

                    <span class="colon">:</span>

                    <span class="value bangla">

                        @php
                        $permanentAddressBn = [];

                        if ($division?->name_bn) {
                        $permanentAddressBn[] = 'বিভাগ: ' . $division->name_bn;
                        }

                        if ($district?->name_bn) {
                        $permanentAddressBn[] = 'জেলা: ' . $district->name_bn;
                        }

                        if ($upazila?->name_bn) {
                        $permanentAddressBn[] = 'উপজেলা: ' . $upazila->name_bn;
                        }

                        if ($union?->name_bn) {
                        $permanentAddressBn[] = 'ইউনিয়ন: ' . $union->name_bn;
                        }

                        if ($citizenship->ward) {
                        $permanentAddressBn[] = 'ওয়ার্ড: ' . $citizenship->ward;
                        }

                        if ($citizenship->village_bengali) {
                        $permanentAddressBn[] = 'গ্রাম: ' . $citizenship->village_bengali;
                        }

                        if ($citizenship->holding_no) {
                        $permanentAddressBn[] = 'হোল্ডিং নং: ' . $citizenship->holding_no;
                        }

                        if ($citizenship->post_office) {
                        $permanentAddressBn[] = 'ডাকঘর: ' . $citizenship->post_office;
                        }
                        @endphp

                        {{ implode(', ', $permanentAddressBn) }}

                    </span>

                </div>


                <div class="field eng-label">

                    <span class="label">
                        Permanent Address
                    </span>

                    <span class="colon">:</span>

                    <span class="value">

                        @php
                        $permanentAddressEn = [];

                        if ($division?->name) {
                        $permanentAddressEn[] = 'Division: ' . $division->name;
                        }

                        if ($district?->name) {
                        $permanentAddressEn[] = 'District: ' . $district->name;
                        }

                        if ($upazila?->name) {
                        $permanentAddressEn[] = 'Upazila: ' . $upazila->name;
                        }

                        if ($union?->name) {
                        $permanentAddressEn[] = 'Union: ' . $union->name;
                        }

                        if ($citizenship->ward) {
                        $permanentAddressEn[] = 'Ward: ' . $citizenship->ward;
                        }

                        if ($citizenship->village) {
                        $permanentAddressEn[] = 'Village: ' . $citizenship->village;
                        }

                        if ($citizenship->holding_no) {
                        $permanentAddressEn[] = 'Holding No.: ' . $citizenship->holding_no;
                        }

                        if ($citizenship->post_office) {
                        $permanentAddressEn[] = 'Post Office: ' . $citizenship->post_office;
                        }

                        if ($citizenship->post_code) {
                        $permanentAddressEn[] = 'Post Code: ' . $citizenship->post_code;
                        }
                        @endphp

                        {{ implode(', ', $permanentAddressEn) }}

                    </span>

                </div>

            </div>


        </section>


        <!-- Signatures -->
        <section class="signatures">

            <div class="sig">

                <div class="sig-title">
                    Seal &amp; Signature
                </div>

                <div class="sig-sub">
                    Assistant to Chairman
                </div>

                <div class="sig-sub">
                    (Preparation, Verification)
                </div>

            </div>


            <div class="sig">

                <div class="sig-title">
                    Seal &amp; Signature
                </div>

                <div class="sig-sub">
                    Chairman
                </div>

                <div class="sig-sub">
                    {{ $union?->name ?? 'Union Parishad' }}
                </div>

            </div>

        </section>


        <!-- Footer -->
        <p class="note">

            This certificate is issued by the Union Parishad.
            To verify this certificate, please scan the above QR Code or Barcode.

        </p>

    </main>


    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"></script>

    @php
    $certificateNumberForBarcode = $citizenship->certificate_no ?? '';
    @endphp

    <script>
    document.addEventListener('DOMContentLoaded', function() {

        const certificateNumber = @json($certificateNumberForBarcode);

        if (certificateNumber && typeof JsBarcode !== 'undefined') {
            JsBarcode("#citizenshipBarcode", certificateNumber, {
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