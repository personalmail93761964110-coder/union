<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Unmarried Certificate {{ $certificate->certificate_no }}</title>

    @php
    $certificateNumber = $certificate->certificate_no ?? '';
    $downloadUrl = route('unmarried-certificates.download', $certificate->id);
    $verifyUrl = route('unmarried-certificates.verify', $certificate->verification_token);

    $division = \Illuminate\Support\Facades\DB::table('divisions')
    ->where('id', $certificate->division_code)->first();

    $district = \Illuminate\Support\Facades\DB::table('districts')
    ->where('id', $certificate->district_code)->first();

    $upazila = \Illuminate\Support\Facades\DB::table('upazilas')
    ->where('id', $certificate->upazila_code)->first();

    $union = \Illuminate\Support\Facades\DB::table('unions')
    ->where('id', $certificate->union_code)->first();

    $permanentAddressBn = [];
    $permanentAddressEn = [];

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

    if ($certificate->ward) {
    $permanentAddressBn[] = 'ওয়ার্ড নম্বর: ' . $certificate->ward;
    }

    if ($certificate->village_bn) {
    $permanentAddressBn[] = 'গ্রাম: ' . $certificate->village_bn;
    } elseif ($certificate->village) {
    $permanentAddressBn[] = 'গ্রাম: ' . $certificate->village;
    }

    if ($certificate->holding_no) {
    $permanentAddressBn[] = 'হোল্ডিং নম্বর: ' . $certificate->holding_no;
    }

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

    if ($certificate->ward) {
    $permanentAddressEn[] = 'Ward No.: ' . $certificate->ward;
    }

    if ($certificate->village) {
    $permanentAddressEn[] = 'Village: ' . $certificate->village;
    }

    if ($certificate->holding_no) {
    $permanentAddressEn[] = 'Holding No.: ' . $certificate->holding_no;
    }
    @endphp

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
        color: #000;
        font-size: 19.5px;
        font-weight: 500;
        letter-spacing: 0.2px;
        white-space: nowrap;
    }

    .heading .sub {
        font-family: Arial, sans-serif;
        margin: 0;
        font-size: 13.5px;
        line-height: 1.55;
        color: #111;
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
        margin-bottom: 24px;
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

    .declaration {
        font-size: 14px;
        line-height: 2;
        text-align: justify;
        margin-top: 25px;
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
                            ->generate($verifyUrl)
                    ) }}" alt="Secure Verification QR Code">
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
                    <span class="bangla">অবিবাহিত সনদপত্র</span>
                    /
                    <span class="english">Unmarried Certificate</span>
                </div>

            </div>

            <!-- Dynamic Barcode -->
            <div class="barcode-wrap">
                <svg id="unmarriedBarcode"></svg>
            </div>

        </header>

        <!-- Registration Information -->
        <section class="meta">

            <div class="meta-item">
                <span class="meta-label">Date of Registration</span>
                <span class="meta-value">
                    {{ $certificate->created_at?->format('d/m/Y') ?? '—' }}
                </span>
            </div>

            <div class="meta-item center">
                <span class="meta-label">Certificate Number</span>
                <span class="meta-value" style="font-weight: bold;">
                    {{ $certificateNumber ?: '—' }}
                </span>
            </div>

            <div class="meta-item right">
                <span class="meta-label">Date of Issuance</span>
                <span class="meta-value">
                    {{ $certificate->issue_date?->format('d/m/Y') ?? '—' }}
                </span>
            </div>

        </section>

        <!-- Details -->
        <section class="details">

            <!-- Applicant Name -->
            <div class="row-2col">

                <div class="field">
                    <span class="label bangla">নাম</span>
                    <span class="colon">:</span>
                    <span class="value bangla">
                        {{ $certificate->applicant_name_bn ?: $certificate->applicant_name ?: '—' }}
                    </span>
                </div>

                <div class="field eng-label">
                    <span class="label english">Name</span>
                    <span class="colon">:</span>
                    <span class="value english">
                        {{ $certificate->applicant_name ?: '—' }}
                    </span>
                </div>

            </div>

            <!-- Father -->
            <div class="row-2col">

                <div class="field">
                    <span class="label bangla">পিতার নাম</span>
                    <span class="colon">:</span>
                    <span class="value bangla">
                        {{ $certificate->father_name_bn ?: $certificate->father_name ?: '—' }}
                    </span>
                </div>

                <div class="field eng-label">
                    <span class="label english">Father's Name</span>
                    <span class="colon">:</span>
                    <span class="value english">
                        {{ $certificate->father_name ?: '—' }}
                    </span>
                </div>

            </div>

            <!-- Mother -->
            <div class="row-2col">

                <div class="field">
                    <span class="label bangla">মাতার নাম</span>
                    <span class="colon">:</span>
                    <span class="value bangla">
                        {{ $certificate->mother_name_bn ?: $certificate->mother_name ?: '—' }}
                    </span>
                </div>

                <div class="field eng-label">
                    <span class="label english">Mother's Name</span>
                    <span class="colon">:</span>
                    <span class="value english">
                        {{ $certificate->mother_name ?: '—' }}
                    </span>
                </div>

            </div>

            <!-- Date of Birth -->
            <div class="row-2col">

                <div class="field">
                    <span class="label bangla">জন্ম তারিখ</span>
                    <span class="colon">:</span>
                    <span class="value bangla">
                        {{ $certificate->dob?->format('d/m/Y') ?? '—' }}
                    </span>
                </div>

                <div class="field eng-label">
                    <span class="label english">Date of Birth</span>
                    <span class="colon">:</span>
                    <span class="value english">
                        {{ $certificate->dob?->format('d/m/Y') ?? '—' }}
                    </span>
                </div>

            </div>

            <!-- Gender -->
            <div class="row-2col">

                <div class="field">
                    <span class="label bangla">লিঙ্গ</span>
                    <span class="colon">:</span>
                    <span class="value bangla">
                        {{ $certificate->gender ?: '—' }}
                    </span>
                </div>

                <div class="field eng-label">
                    <span class="label english">Gender</span>
                    <span class="colon">:</span>
                    <span class="value english">
                        {{ $certificate->gender ?: '—' }}
                    </span>
                </div>

            </div>

            <!-- Religion -->
            <div class="row-2col">

                <div class="field">
                    <span class="label bangla">ধর্ম</span>
                    <span class="colon">:</span>
                    <span class="value bangla">
                        {{ $certificate->religion ?: '—' }}
                    </span>
                </div>

                <div class="field eng-label">
                    <span class="label english">Religion</span>
                    <span class="colon">:</span>
                    <span class="value english">
                        {{ $certificate->religion ?: '—' }}
                    </span>
                </div>

            </div>

            <!-- Occupation -->
            <div class="row-2col">

                <div class="field">
                    <span class="label bangla">পেশা</span>
                    <span class="colon">:</span>
                    <span class="value bangla">
                        {{ $certificate->occupation ?: '—' }}
                    </span>
                </div>

                <div class="field eng-label">
                    <span class="label english">Occupation</span>
                    <span class="colon">:</span>
                    <span class="value english">
                        {{ $certificate->occupation ?: '—' }}
                    </span>
                </div>

            </div>

            <!-- Permanent Address -->
            <div class="row-2col">

                <div class="field">
                    <span class="label bangla">স্থায়ী ঠিকানা</span>
                    <span class="colon">:</span>
                    <span class="value bangla">
                        {{ implode(', ', $permanentAddressBn) ?: '—' }}
                    </span>
                </div>

                <div class="field eng-label">
                    <span class="label english">Permanent Address</span>
                    <span class="colon">:</span>
                    <span class="value english">
                        {{ implode(', ', $permanentAddressEn) ?: '—' }}
                    </span>
                </div>

            </div>

            <!-- Purpose -->
            <div class="row-full">

                <div class="field">
                    <span class="label bangla">উদ্দেশ্য</span>
                    <span class="colon">:</span>
                    <span class="value bangla">
                        {{ $certificate->purpose ?: '—' }}
                    </span>
                </div>

            </div>

        </section>

        <!-- Declaration -->
        <section class="declaration bangla">

            এই মর্মে প্রত্যয়ন করা যাচ্ছে যে, উপরোক্ত ব্যক্তি আমার জানা মতে
            অদ্যাবধি অবিবাহিত। তিনি এই ইউনিয়ন পরিষদের
            {{ $certificate->ward ? 'ওয়ার্ড নং ' . $certificate->ward : '' }}
            এলাকার স্থায়ী বাসিন্দা।

            তাঁর আবেদনের প্রেক্ষিতে এবং প্রদত্ত তথ্যের ভিত্তিতে
            প্রয়োজনীয় কাজে ব্যবহারের জন্য এই সনদপত্র প্রদান করা হলো।

            <br><br>

            আমি তাঁর সর্বাঙ্গীণ মঙ্গল ও উজ্জ্বল ভবিষ্যৎ কামনা করি।

        </section>

        <!-- Signatures -->
        <section class="signatures">

            <div class="sig">
                <div class="sig-title">Seal &amp; Signature</div>
                <div class="sig-sub">Prepared By</div>
                <div class="sig-sub">Union Parishad Office</div>
            </div>

            <div class="sig">
                <div class="sig-title">Seal &amp; Signature</div>
                <div class="sig-sub">Chairman</div>
                <div class="sig-sub">Union Parishad</div>
            </div>

        </section>

        <!-- Footer -->
        <p class="note">
            This certificate can be verified by scanning the above QR Code
            or Barcode.
            <br>
            Certificate No: {{ $certificateNumber }}
        </p>

    </main>

    <!-- Dynamic Barcode -->
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"></script>

    <script>
    document.addEventListener('DOMContentLoaded', function() {

        const certificateNumber = @json($certificateNumber);

        if (
            certificateNumber !== '' &&
            typeof JsBarcode !== 'undefined'
        ) {
            JsBarcode("#unmarriedBarcode", certificateNumber, {
                format: "CODE128",
                width: 2,
                height: 44,
                displayValue: false,
                margin: 0,
                background: "#ffffff",
                lineColor: "#000000"
            });
        }

        const downloadButton = document.getElementById('downloadPdfBtn');

        if (downloadButton) {
            downloadButton.addEventListener('click', function() {
                window.location.href = @json($downloadUrl);
            });
        }

    });
    </script>

</body>

</html>