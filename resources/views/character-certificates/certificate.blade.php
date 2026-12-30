<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Character Certificate {{ $characterCertificate->certificate_no }}</title>

    <style>
    @font-face {
        font-family: 'Noto Sans Bengali';
        src: url('{{ asset("assets/fonts/NotoSansBengali-Regular.ttf") }}') format('truetype');
        font-weight: 100 900;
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
        font-family: 'Noto Sans Bengali', sans-serif;
        -webkit-font-smoothing: antialiased;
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

    .toolbar .download {
        background: #2563eb;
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
    }

    .meta-item.center .meta-value {
        font-size: 16px;
        letter-spacing: 1px;
        font-weight: bold;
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

    .purpose-box {
        border: 1px solid #555;
        padding: 12px;
        margin-top: 10px;
        line-height: 1.8;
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

        <button type="button" class="download"
            onclick="window.location.href='{{ route('character-certificates.download', $characterCertificate->id) }}'">
            Download PDF
        </button>

        <button type="button" onclick="window.print()">
            Print Certificate
        </button>

    </div>

    <main class="sheet" data-certificate-number="{{ $characterCertificate->certificate_no ?? '' }}">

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
                        ->generate(route('character-certificates.verify', $characterCertificate->verification_token))
                ) }}" alt="Verification QR Code">
            </div>

            <!-- Heading -->
            <div class="heading">

                <img class="logo-image" src="{{ asset('assets/images/logo.png') }}" alt="Logo">

                <div class="gov">
                    Government of the People's Republic of Bangladesh
                </div>

                <div class="sub">
                    Office of the Chairman<br>
                    {{ $union?->name ?? '' }} Union Parishad<br>
                    {{ $upazila?->name ?? '' }}, {{ $district?->name ?? '' }}
                </div>

                <div class="cert">
                    <span class="bangla">চারিত্রিক সনদ</span>
                    /
                    <span>Character Certificate</span>
                </div>

            </div>

            <!-- Barcode -->
            <div class="barcode-wrap">
                <svg id="characterBarcode"></svg>
            </div>

        </header>

        <!-- Certificate Information -->
        <section class="meta">

            <div class="meta-item">
                <span class="meta-label">Date of Registration</span>
                <span class="meta-value">
                    {{ $characterCertificate->created_at?->format('d/m/Y') ?? '—' }}
                </span>
            </div>

            <div class="meta-item center">
                <span class="meta-label">Certificate Number</span>
                <span class="meta-value">
                    {{ $characterCertificate->certificate_no ?? '—' }}
                </span>
            </div>

            <div class="meta-item right">
                <span class="meta-label">Date of Issuance</span>
                <span class="meta-value">
                    {{ $characterCertificate->issue_date?->format('d/m/Y') ?? '—' }}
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
                        {{ $characterCertificate->applicant_name_bn ?: $characterCertificate->applicant_name ?: '—' }}
                    </span>
                </div>

                <div class="field eng-label">
                    <span class="label">Name</span>
                    <span class="colon">:</span>
                    <span class="value english">
                        {{ $characterCertificate->applicant_name ?? '—' }}
                    </span>
                </div>

            </div>

            <!-- Father -->
            <div class="row-2col">

                <div class="field">
                    <span class="label bangla">পিতার নাম</span>
                    <span class="colon">:</span>
                    <span class="value bangla">
                        {{ $characterCertificate->father_name_bn ?: $characterCertificate->father_name ?: '—' }}
                    </span>
                </div>

                <div class="field eng-label">
                    <span class="label">Father</span>
                    <span class="colon">:</span>
                    <span class="value english">
                        {{ $characterCertificate->father_name ?? '—' }}
                    </span>
                </div>

            </div>

            <!-- Mother -->
            <div class="row-2col">

                <div class="field">
                    <span class="label bangla">মাতার নাম</span>
                    <span class="colon">:</span>
                    <span class="value bangla">
                        {{ $characterCertificate->mother_name_bn ?: $characterCertificate->mother_name ?: '—' }}
                    </span>
                </div>

                <div class="field eng-label">
                    <span class="label">Mother</span>
                    <span class="colon">:</span>
                    <span class="value english">
                        {{ $characterCertificate->mother_name ?? '—' }}
                    </span>
                </div>

            </div>

            <!-- Date of Birth -->
            <div class="row-2col">

                <div class="field">
                    <span class="label bangla">জন্ম তারিখ</span>
                    <span class="colon">:</span>
                    <span class="value">
                        {{ $characterCertificate->dob?->format('d/m/Y') ?? '—' }}
                    </span>
                </div>

                <div class="field eng-label">
                    <span class="label">Date of Birth</span>
                    <span class="colon">:</span>
                    <span class="value english">
                        {{ $characterCertificate->dob?->format('d/m/Y') ?? '—' }}
                    </span>
                </div>

            </div>

            <!-- Gender and Religion -->
            <div class="row-2col">

                <div class="field">
                    <span class="label bangla">লিঙ্গ</span>
                    <span class="colon">:</span>
                    <span class="value">
                        @switch($characterCertificate->gender)
                        @case('male') পুরুষ @break
                        @case('female') মহিলা @break
                        @case('other') অন্যান্য @break
                        @default {{ $characterCertificate->gender ?? '—' }}
                        @endswitch
                    </span>
                </div>

                <div class="field eng-label">
                    <span class="label">Religion</span>
                    <span class="colon">:</span>
                    <span class="value english">
                        {{ $characterCertificate->religion ?? '—' }}
                    </span>
                </div>

            </div>

            <!-- Occupation and Marital Status -->
            <div class="row-2col">

                <div class="field">
                    <span class="label bangla">পেশা</span>
                    <span class="colon">:</span>
                    <span class="value">
                        {{ $characterCertificate->occupation ?? '—' }}
                    </span>
                </div>

                <div class="field eng-label">
                    <span class="label">Marital Status</span>
                    <span class="colon">:</span>
                    <span class="value english">
                        {{ ucfirst($characterCertificate->marital_status ?? '—') }}
                    </span>
                </div>

            </div>

            <!-- Identity -->
            <div class="row-2col">

                <div class="field">
                    <span class="label bangla">জাতীয় পরিচয়পত্র</span>
                    <span class="colon">:</span>
                    <span class="value">
                        {{ $characterCertificate->nid_number ?? '—' }}
                    </span>
                </div>

                <div class="field eng-label">
                    <span class="label">Birth Reg. No.</span>
                    <span class="colon">:</span>
                    <span class="value english">
                        {{ $characterCertificate->birth_reg_no ?? '—' }}
                    </span>
                </div>

            </div>

            <!-- Permanent Address -->
            <div class="row-full">

                <div class="field">
                    <span class="label bangla">স্থায়ী ঠিকানা</span>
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
                        $addressBn[] = 'ইউনিয়ন: ' . $union->name_bn;
                        }

                        if ($characterCertificate->ward) {
                        $addressBn[] = 'ওয়ার্ড: ' . $characterCertificate->ward;
                        }

                        if ($characterCertificate->village_bn) {
                        $addressBn[] = 'গ্রাম: ' . $characterCertificate->village_bn;
                        } elseif ($characterCertificate->village) {
                        $addressBn[] = 'গ্রাম: ' . $characterCertificate->village;
                        }

                        if ($characterCertificate->post_office) {
                        $addressBn[] = 'ডাকঘর: ' . $characterCertificate->post_office;
                        }
                        @endphp

                        {{ implode(', ', $addressBn) ?: '—' }}

                    </span>
                </div>

            </div>

            <!-- English Address -->
            <div class="row-full">

                <div class="field eng-label">
                    <span class="label">Address</span>
                    <span class="colon">:</span>

                    <span class="value english">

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

                        if ($characterCertificate->ward) {
                        $addressEn[] = 'Ward: ' . $characterCertificate->ward;
                        }

                        if ($characterCertificate->village) {
                        $addressEn[] = 'Village: ' . $characterCertificate->village;
                        }

                        if ($characterCertificate->post_office) {
                        $addressEn[] = 'Post Office: ' . $characterCertificate->post_office;
                        }

                        if ($characterCertificate->post_code) {
                        $addressEn[] = 'Post Code: ' . $characterCertificate->post_code;
                        }
                        @endphp

                        {{ implode(', ', $addressEn) ?: '—' }}

                    </span>
                </div>

            </div>

            <!-- Character Declaration -->
            <div class="purpose-box">

                <div class="bangla" style="font-weight: bold; margin-bottom: 8px;">
                    প্রত্যয়নপত্র
                </div>

                <div class="bangla">
                    এই মর্মে প্রত্যয়ন করা যাচ্ছে যে,
                    <strong>
                        {{ $characterCertificate->applicant_name_bn ?: $characterCertificate->applicant_name }}
                    </strong>,
                    পিতা:
                    <strong>
                        {{ $characterCertificate->father_name_bn ?: $characterCertificate->father_name ?? '—' }}
                    </strong>,
                    মাতা:
                    <strong>
                        {{ $characterCertificate->mother_name_bn ?: $characterCertificate->mother_name ?? '—' }}
                    </strong>,
                    অত্র ইউনিয়নের
                    <strong>{{ $characterCertificate->village_bn ?: $characterCertificate->village ?? '—' }}</strong>
                    গ্রামের একজন বাসিন্দা।

                    আমার জানামতে তিনি ব্যক্তিগতভাবে পরিচিত এবং তাঁর স্বভাব-চরিত্র সম্পর্কে
                    আমার কাছে কোনো বিরূপ তথ্য নেই।
                </div>

                @if($characterCertificate->purpose)
                <div style="margin-top: 10px;">
                    <strong class="bangla">সনদ গ্রহণের উদ্দেশ্য:</strong>
                    <span class="bangla">
                        {{ $characterCertificate->purpose }}
                    </span>
                </div>
                @endif

            </div>

        </section>

        <!-- Signatures -->
        <section class="signatures">

            <div class="sig">
                <div class="sig-title">Seal &amp; Signature</div>
                <div class="sig-sub">Assistant to Chairman</div>
                <div class="sig-sub">(Preparation &amp; Verification)</div>
            </div>

            <div class="sig">
                <div class="sig-title">Seal &amp; Signature</div>
                <div class="sig-sub">Chairman</div>
                <div class="sig-sub">{{ $union?->name ?? 'Union Parishad' }}</div>
            </div>

        </section>

        <!-- Footer -->
        <p class="note">
            This certificate is issued by the Union Parishad.
            To verify this certificate, please scan the above QR Code.
        </p>

    </main>

    <!-- Barcode Library -->
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"></script>

    <script>
    document.addEventListener('DOMContentLoaded', function() {

        const certificateNumber =
            document.querySelector('.sheet')?.dataset.certificateNumber || '';

        if (certificateNumber !== '' && typeof JsBarcode !== 'undefined') {
            JsBarcode("#characterBarcode", certificateNumber, {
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