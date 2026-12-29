<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Birth Registration {{ $birth->birth_reg_no }}</title>

    <style>
    /* ==============================
           FONT CONFIGURATION
        ============================== */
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

    /* All Bengali Text */
    .bangla {
        font-family: 'Nikosh', 'Noto Sans Bengali', sans-serif;
        font-weight: normal;
    }

    /* ==============================
           PRINT BUTTON
        ============================== */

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
    }

    /* ==============================
           A4 SHEET
        ============================== */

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

    /* ==============================
           HEADER
        ============================== */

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

    /* English Government Heading */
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

    .heading .rule {
        font-family: Arial, sans-serif;
        font-size: 12.5px;
        margin-top: 2px;
    }

    /* Certificate Title */
    .heading .cert {
        font-family: "Times New Roman", serif;
        margin: 14px 0 0;
        font-size: 17.5px;
        font-weight: 700;
        color: #000;
    }

    .heading .cert .bangla {
        font-family: 'Nikosh', sans-serif;
    }

    /* ==============================
           REGISTRATION META
        ============================== */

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

    /* ==============================
           WATERMARK
        ============================== */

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

    /* ==============================
           DETAILS
        ============================== */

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

    .row-top-dob {
        display: grid;
        grid-template-columns: 1.55fr 1fr;
        column-gap: 24px;
        margin-bottom: 10px;
    }

    .row-full {
        margin-bottom: 28px;
    }

    .field {
        display: grid;
        grid-template-columns: 118px 10px 1fr;
        align-items: start;
    }

    .field.eng-label {
        grid-template-columns: 112px 10px 1fr;
    }

    .field.sex-field {
        grid-template-columns: auto 10px auto;
        justify-content: end;
        gap: 2px;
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

    /* ==============================
           SIGNATURES
        ============================== */

    .signatures {
        display: flex;
        justify-content: space-between;
        margin-top: auto;
        padding: 120px 10px 0;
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

    /* ==============================
           FOOTER
        ============================== */

    .note {
        margin: 48px 0 0;
        text-align: center;
        color: #111;
        font-size: 10.5px;
    }

    /* ==============================
           MOBILE RESPONSIVE
        ============================== */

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
        .row-2col,
        .row-top-dob {
            grid-template-columns: 1fr;
            gap: 8px;
        }

        .meta-item.center,
        .meta-item.right {
            text-align: left;
        }

        .field.sex-field {
            justify-content: start;
            grid-template-columns: 118px 10px 1fr;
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

    /* ==============================
           PRINT STYLES
        ============================== */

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
                ->generate(route('births.verify', $birth->verification_token))
        ) }}" alt="Secure Verification QR Code">
            </div>

            <!-- Heading -->
            <div class="heading">

                <img class="logo-image" src="{{ asset('assets/images/logo.png') }}" alt="Logo">

                <div class="gov">
                    Government of the People's Republic of Bangladesh
                </div>

                <div class="sub">
                    Office of the Registrar, Birth and Death Registration<br>
                    {{ $birth->registration_office }} Union Parishad<br>
                    {{ $upazila?->name ?? '' }}, {{ $district?->name ?? '' }}
                </div>

                <div class="rule">(Rule 9, 10)</div>

                <div class="cert" style="white-space: nowrap; text-align: center;">
                    <span class="bangla" style="font-weight: bold;">জন্ম নিবন্ধন সনদ</span>
                    /
                    <span>Birth Registration Certificate</span>
                </div>

            </div>

            <!-- Dynamic Barcode -->
            <div class="barcode-wrap">
                <svg id="birthBarcode"></svg>
            </div>

        </header>

        <!-- Registration Information -->
        <section class="meta">

            <div class="meta-item">
                <span class="meta-label">Date of Registration</span>
                <span class="meta-value">
                    {{ $birth->registration_date?->format('d/m/Y') ?? '—' }}
                </span>
            </div>

            <div class="meta-item center">
                <span class="meta-label">Birth Registration Number</span>
                <span class="meta-value" style="font-weight: bold;">
                    {{ $birth->birth_reg_no ?? '—' }}
                </span>
            </div>

            <div class="meta-item right">
                <span class="meta-label">Date of Issuance</span>
                <span class="meta-value">
                    {{ $birth->issuance_date?->format('d/m/Y') ?? '—' }}
                </span>
            </div>

        </section>

        <!-- Details -->
        <section class="details">

            <!-- Date of Birth & Sex -->
            <div class="row-top-dob">

                <div class="field">
                    <span class="label">Date of Birth</span>
                    <span class="colon">:</span>
                    <span class="value">
                        {{ $birth->dob?->format('d/m/Y') ?? '—' }}
                    </span>
                </div>

                <div class="field sex-field">
                    <span class="label">Sex</span>
                    <span class="colon">:</span>
                    <span class="value">{{ $birth->gender }}</span>
                </div>

            </div>

            <!-- In Word -->
            <div class="row-full">

                <div class="field">
                    <span class="label">In Word</span>
                    <span class="colon">:</span>

                    <span class="value">
                        @if($birth->dob)
                        @php
                        $date = $birth->dob;

                        $ordinalDays = [
                        1 => 'First',
                        2 => 'Second',
                        3 => 'Third',
                        4 => 'Fourth',
                        5 => 'Fifth',
                        6 => 'Sixth',
                        7 => 'Seventh',
                        8 => 'Eighth',
                        9 => 'Ninth',
                        10 => 'Tenth',
                        11 => 'Eleventh',
                        12 => 'Twelfth',
                        13 => 'Thirteenth',
                        14 => 'Fourteenth',
                        15 => 'Fifteenth',
                        16 => 'Sixteenth',
                        17 => 'Seventeenth',
                        18 => 'Eighteenth',
                        19 => 'Nineteenth',
                        20 => 'Twentieth',
                        21 => 'Twenty First',
                        22 => 'Twenty Second',
                        23 => 'Twenty Third',
                        24 => 'Twenty Fourth',
                        25 => 'Twenty Fifth',
                        26 => 'Twenty Sixth',
                        27 => 'Twenty Seventh',
                        28 => 'Twenty Eighth',
                        29 => 'Twenty Ninth',
                        30 => 'Thirtieth',
                        31 => 'Thirty First',
                        ];

                        $formatter = new \NumberFormatter('en', \NumberFormatter::SPELLOUT);
                        $year = (int) $date->format('Y');

                        if ($year >= 1000 && $year <= 1999) { $century=(int) substr((string) $year, 0, 2);
                            $remainder=(int) substr((string) $year, 2, 2); $yearWords=$formatter->format($century);
                            $yearWords .= $remainder === 0
                            ? ' hundred'
                            : ' ' . $formatter->format($remainder);
                            } else {
                            $yearWords = $formatter->format($year);
                            }
                            @endphp

                            {{ $ordinalDays[(int) $date->format('j')] }} of
                            {{ $date->format('F') }}
                            {{ ucwords(str_replace('-', ' ', $yearWords)) }}
                            @else
                            —
                            @endif
                    </span>

                </div>

            </div>

            <!-- Name -->
            <div class="row-2col">

                <div class="field">
                    <span class="label bangla">নাম</span>
                    <span class="colon">:</span>
                    <span class="value bangla">
                        {{ $birth->name_bengali ?: $birth->child_name }}
                    </span>
                </div>

                <div class="field eng-label">
                    <span class="label">Name</span>
                    <span class="colon">:</span>
                    <span class="value">{{ $birth->child_name }}</span>
                </div>

            </div>

            <!-- Mother -->
            <div class="row-2col">

                <div class="field">
                    <span class="label bangla">মাতা</span>
                    <span class="colon">:</span>
                    <span class="value bangla">
                        {{ $birth->mother_name_bengali ?: $birth->mother_name }}
                    </span>
                </div>

                <div class="field eng-label">
                    <span class="label">Mother</span>
                    <span class="colon">:</span>
                    <span class="value">{{ $birth->mother_name }}</span>
                </div>

            </div>

            <!-- Mother Nationality -->
            <div class="row-2col">

                <div class="field">
                    <span class="label bangla">মাতার জাতীয়তা</span>
                    <span class="colon">:</span>
                    <span class="value bangla">
                        {{ $birth->mother_nationality === 'Bangladeshi' ? 'বাংলাদেশী' : $birth->mother_nationality }}
                    </span>
                </div>

                <div class="field eng-label">
                    <span class="label">Nationality</span>
                    <span class="colon">:</span>
                    <span class="value">{{ $birth->mother_nationality }}</span>
                </div>

            </div>

            <!-- Father -->
            <div class="row-2col">

                <div class="field">
                    <span class="label bangla">পিতা</span>
                    <span class="colon">:</span>
                    <span class="value bangla">
                        {{ $birth->father_name_bengali ?: $birth->father_name }}
                    </span>
                </div>

                <div class="field eng-label">
                    <span class="label">Father</span>
                    <span class="colon">:</span>
                    <span class="value">{{ $birth->father_name }}</span>
                </div>

            </div>

            <!-- Father Nationality -->
            <div class="row-2col">

                <div class="field">
                    <span class="label bangla">পিতার জাতীয়তা</span>
                    <span class="colon">:</span>
                    <span class="value bangla">
                        {{ $birth->father_nationality === 'Bangladeshi' ? 'বাংলাদেশী' : $birth->father_nationality }}
                    </span>
                </div>

                <div class="field eng-label">
                    <span class="label">Nationality</span>
                    <span class="colon">:</span>
                    <span class="value">{{ $birth->father_nationality }}</span>
                </div>

            </div>

            <!-- Place of Birth -->
            <div class="row-2col">

                <div class="field">
                    <span class="label bangla">জন্মস্থান</span>
                    <span class="colon">:</span>
                    <span class="value bangla">
                        {{ $birth->hospital_name ?: ($birth->village_bengali ?: $birth->village) }}
                    </span>
                </div>

                <div class="field eng-label">
                    <span class="label">Place of Birth</span>
                    <span class="colon">:</span>
                    <span class="value">
                        {{ $birth->hospital_name ?: $birth->village }}
                    </span>
                </div>

            </div>

            <!-- Permanent Address -->
            <div class="row-2col">

                <div class="field">
                    <span class="label bangla">স্থায়ী ঠিকানা</span>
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

                        if ($birth->ward) {
                        $permanentAddressBn[] = 'ওয়ার্ড নম্বর: ' . $birth->ward;
                        }

                        if ($birth->village_bengali) {
                        $permanentAddressBn[] = 'গ্রাম/মহল্লা: ' . $birth->village_bengali;
                        }

                        if ($birth->address_bengali) {
                        $permanentAddressBn[] = 'বাড়ি/হোল্ডিং নম্বর: ' . $birth->address_bengali;
                        }
                        @endphp

                        {{ implode(', ', $permanentAddressBn) }}

                    </span>
                </div>

                <div class="field eng-label">
                    <span class="label">Permanent Address</span>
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

                        if ($birth->ward) {
                        $permanentAddressEn[] = 'Ward No.: ' . $birth->ward;
                        }

                        if ($birth->village) {
                        $permanentAddressEn[] = 'Village/Mohalla: ' . $birth->village;
                        }

                        if ($birth->address) {
                        $permanentAddressEn[] = 'Holding No.: ' . $birth->address;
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
                <div class="sig-title">Seal &amp; Signature</div>
                <div class="sig-sub">Assistant to Registrar</div>
                <div class="sig-sub">(Preparation, Verification)</div>
            </div>

            <div class="sig">
                <div class="sig-title">Seal &amp; Signature</div>
                <div class="sig-sub">Registrar</div>
            </div>

        </section>

        <!-- Footer Note -->
        <p class="note">
            This certificate is generated from bdris.gov.bd, and to verify this certificate, please scan the above QR
            Code &amp; Bar Code
        </p>

    </main>

    <!-- Dynamic Barcode -->
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"></script>

    <script>
    document.addEventListener('DOMContentLoaded', function() {

        const registrationNumber = "{{ $birth->birth_reg_no ?? '' }}";

        if (registrationNumber !== '') {
            JsBarcode("#birthBarcode", registrationNumber, {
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