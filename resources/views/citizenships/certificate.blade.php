
<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Citizenship Certificate {{ $citizenship->certificate_no }}</title>

    @php
        $isPdf = !empty($isPdf);

        $logoPath = public_path('assets/images/logo.png');
        $watermarkPath = public_path('assets/images/watermark.png');

        $dobFormatted = $citizenship->dob
            ? \Illuminate\Support\Carbon::parse($citizenship->dob)->format('d/m/Y')
            : '—';

        $registrationDate = $citizenship->created_at
            ? \Illuminate\Support\Carbon::parse($citizenship->created_at)->format('d/m/Y')
            : '—';

        $issuanceDate = $citizenship->issuance_date
            ? \Illuminate\Support\Carbon::parse($citizenship->issuance_date)->format('d/m/Y')
            : '—';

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

        $genderBn = match ($citizenship->gender) {
            'Male' => 'পুরুষ',
            'Female' => 'মহিলা',
            'Other' => 'অন্যান্য',
            default => '—',
        };

        $nationalityBn = $citizenship->nationality === 'Bangladeshi'
            ? 'বাংলাদেশী'
            : ($citizenship->nationality ?: '—');
    @endphp

    <style>
        @font-face {
            font-family: 'Hind Siliguri';
            src: url('{{ asset("assets/fonts/HindSiliguri-Regular.ttf") }}') format('truetype');
            font-weight: 400;
            font-style: normal;
        }

        @font-face {
            font-family: 'Hind Siliguri';
            src: url('{{ asset("assets/fonts/HindSiliguri-Bold.ttf") }}') format('truetype');
            font-weight: 700;
            font-style: normal;
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            padding: 0;
            background: #f1f3f5;
            color: #111;
            font-family: hindsiliguri, sans-serif;
        }

        .bangla {
            font-family: hindsiliguri, sans-serif;
            font-weight: normal;
        }

        .english {
            font-family: Arial, Helvetica, sans-serif;
        }

        .toolbar {
            max-width: 794px;
            margin: 15px auto;
            text-align: right;
        }

        .toolbar button {
            padding: 9px 17px;
            border: 0;
            border-radius: 4px;
            background: #198754;
            color: #fff;
            font-size: 14px;
            cursor: pointer;
            margin-left: 5px;
        }

        .toolbar button:hover {
            background: #146c43;
        }

        .sheet {
            position: relative;
            width: 794px;
            min-height: 1123px;
            margin: 0 auto 20px;
            padding: 38px 42px;
            background: #fff;
            box-shadow: 0 4px 24px rgba(0, 0, 0, .12);
            overflow: hidden;
        }

        .watermark-image {
            position: absolute;
        z-index: -1;
        width: 480px;
        height: 480px;
            left: 50%;
            top: 50%;
            margin-left: -195px;
            margin-top: -195px;
            opacity: .10;
            z-index: 0;
        }

        .certificate-content {
            position: relative;
            z-index: 1;
        }

        /* Header */

        .top {
            display: table;
            width: 100%;
            table-layout: fixed;
        }

        .top-left,
        .top-center,
        .top-right {
            display: table-cell;
            vertical-align: top;
        }

        .top-left {
            width: 18%;
            padding-top: 35px;
        }

        .top-center {
            width: 57%;
            text-align: center;
        }

        .top-right {
            width: 25%;
            padding-top: 48px;
            text-align: right;
        }

        .qr-wrap {
            width: 105px;
            height: 105px;
        }

        .qr-wrap svg {
            width: 105px;
            height: 105px;
        }

        .barcode-wrap {
            width: 175px;
            height: 48px;
            margin-left: auto;
        }

        .barcode-wrap svg {
            width: 175px;
            height: 48px;
        }

        .logo-image {
            display: block;
            width: 75px;
            height: 75px;
            margin: 0 auto 8px;
        }

        .gov {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 16px;
            line-height: 1.35;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .heading-sub {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 14px;
            line-height: 1.5;
        }

        .cert-title {
            margin-top: 12px;
            font-size: 18px;
            font-weight: bold;
            line-height: 1.5;
        }

        /* Certificate Metadata */

        .meta {
            display: table;
            width: 100%;
            table-layout: fixed;
            margin-top: 28px;
            margin-bottom: 28px;
            font-size: 12px;
        }

        .meta-item {
            display: table-cell;
            width: 33.33%;
            vertical-align: top;
        }

        .meta-item.center {
            text-align: center;
        }

        .meta-item.right {
            text-align: right;
        }

        .meta-label {
            display: block;
            margin-bottom: 4px;
        }

        .meta-value {
            display: block;
            font-size: 12px;
            font-weight: bold;
        }

        /* Certificate Details */

        .details {
            font-size: 13px;
            line-height: 1.55;
        }

        .row-2col {
            display: table;
            width: 100%;
            table-layout: fixed;
            margin-bottom: 13px;
        }

        .field {
            display: table-cell;
            width: 50%;
            vertical-align: top;
            padding-right: 10px;
        }

        .field-inner {
            display: table;
            width: 100%;
            table-layout: fixed;
        }

        .label {
            display: table-cell;
            width: 100px;
            vertical-align: top;
            font-weight: normal;
        }

        .eng-label .label {
            width: 100px;
        }

        .colon {
            display: table-cell;
            width: 10px;
            vertical-align: top;
            text-align: center;
        }

        .value {
            display: table-cell;
            vertical-align: top;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }

        /* Signatures */

        .signatures {
            display: table;
            width: 100%;
            margin-top: 58px;
            padding: 15px 8px 0;
            table-layout: fixed;
        }

        .sig {
            display: table-cell;
            width: 50%;
            text-align: center;
            vertical-align: top;
            font-size: 12px;
            line-height: 1.5;
        }

        .sig-title {
            font-size: 13px;
            font-weight: bold;
        }

        .sig-sub {
            font-size: 11px;
        }

        .note {
            margin: 32px 0 0;
            text-align: center;
            font-size: 10px;
            line-height: 1.5;
        }

        /* Browser Print */

        @media print {
            html,
            body {
                background: #fff;
            }

            .toolbar {
                display: none !important;
            }

            .sheet {
                width: 100%;
                min-height: 273mm;
                margin: 0;
                padding: 12mm 10mm;
                box-shadow: none;
            }
        }

        /* Mobile */

        @media (max-width: 800px) {
            .sheet {
                width: 100%;
                min-height: 0;
                padding: 20px;
            }

            .top-left {
                width: 15%;
            }

            .top-center {
                width: 65%;
            }

            .top-right {
                width: 20%;
            }

            .qr-wrap,
            .qr-wrap svg {
                width: 65px;
                height: 65px;
            }

            .barcode-wrap {
                display: none;
            }

            .gov {
                font-size: 12px;
            }

            .heading-sub {
                font-size: 10px;
            }

            .row-2col {
                display: block;
            }

            .field {
                display: block;
                width: 100%;
                margin-bottom: 8px;
            }

            .field-inner {
                display: table;
            }

            .signatures {
                margin-top: 35px;
            }
        }

        /* PDF-specific styles */

        @if($isPdf)
            @page {
                size: A4 portrait;
                margin: 10mm;
            }

            html,
            body {
                margin: 0;
                padding: 0;
                background: #fff;
                font-family: hindsiliguri, sans-serif;
                font-size: 9.5pt;
            }

            .toolbar {
                display: none !important;
            }

            .sheet {
                width: 100%;
                min-height: 0;
                margin: 0;
                padding: 5mm 3mm;
                box-shadow: none;
                overflow: visible;
            }

            .watermark-image {
                width: 330px;
                height: 330px;
                margin-left: -165px;
                margin-top: -165px;
                opacity: .10;
            }

            .top-left {
                width: 18%;
                padding-top: 22px;
            }

            .top-center {
                width: 57%;
            }

            .top-right {
                width: 25%;
                padding-top: 34px;
            }

            .qr-wrap,
            .qr-wrap svg {
                width: 78px;
                height: 78px;
            }

            .barcode-wrap,
            .barcode-wrap svg {
                width: 145px;
                height: 40px;
            }

            .logo-image {
                width: 58px;
                height: 58px;
                margin-bottom: 5px;
            }

            .gov {
                font-size: 10pt;
            }

            .heading-sub {
                font-size: 8pt;
            }

            .cert-title {
                margin-top: 8px;
                font-size: 12pt;
            }

            .meta {
                margin-top: 17px;
                margin-bottom: 20px;
                font-size: 8.5pt;
            }

            .meta-value {
                font-size: 9pt;
            }

            .details {
                font-size: 8.5pt;
                line-height: 1.45;
            }

            .row-2col {
                margin-bottom: 9px;
            }

            .field {
                padding-right: 5px;
            }

            .label {
                width: 82px;
            }

            .eng-label .label {
                width: 85px;
            }

            .signatures {
                margin-top: 38px;
                padding-top: 10px;
            }

            .sig {
                font-size: 9pt;
            }

            .sig-title {
                font-size: 10pt;
            }

            .sig-sub {
                font-size: 8pt;
            }

            .note {
                margin-top: 20px;
                font-size: 7.5pt;
            }
        @endif

    </style>
</head>

<body>

    @if(!$isPdf)
        <div class="toolbar">
            <button type="button" onclick="window.print()">
                Print Certificate
            </button>

            <button
                type="button"
                id="downloadPdfBtn"
                onclick="window.location.href='{{ route('citizenships.download', $citizenship) }}'">
                Download PDF
            </button>
        </div>
    @endif

    <main class="sheet">

        @if(file_exists($watermarkPath))
            <img
                class="watermark-image"
                src="{{ $isPdf ? $watermarkPath : asset('assets/images/watermark.png') }}"
                alt="Watermark"
            >
        @endif

        <div class="certificate-content">

            <!-- Certificate Header -->

            <header class="top">

                <div class="top-left">
                    <div class="qr-wrap">
                        {!! $qrCodeSvg !!}
                    </div>
                </div>

                <div class="top-center">

                    @if(file_exists($logoPath))
                        <img
                            class="logo-image"
                            src="{{ $isPdf ? $logoPath : asset('assets/images/logo.png') }}"
                            alt="Union Parishad Logo"
                        >
                    @endif

                    <div class="gov">
                        Government of the People's Republic of Bangladesh
                    </div>

                    <div class="heading-sub">
                        Office of the Chairman, Union Parishad<br>
                        {{ $union?->name ?? '' }} Union Parishad<br>
                        {{ $upazila?->name ?? '' }},
                        {{ $district?->name ?? '' }}
                    </div>

                    <div class="cert-title">
                        <span class="bangla">নাগরিকত্ব সনদ</span>
                        /
                        <span class="english">Citizenship Certificate</span>
                    </div>

                </div>

                <div class="top-right">
                    <div class="barcode-wrap">
                        {!! $barcodeSvg !!}
                    </div>
                </div>

            </header>

            <!-- Certificate Meta -->

            <section class="meta">

                <div class="meta-item">
                    <span class="meta-label english">
                        Date of Registration
                    </span>

                    <span class="meta-value english">
                        {{ $registrationDate }}
                    </span>
                </div>

                <div class="meta-item center">
                    <span class="meta-label english">
                        Certificate Number
                    </span>

                    <span class="meta-value english">
                        {{ $citizenship->certificate_no ?? '—' }}
                    </span>
                </div>

                <div class="meta-item right">
                    <span class="meta-label english">
                        Date of Issuance
                    </span>

                    <span class="meta-value english">
                        {{ $issuanceDate }}
                    </span>
                </div>

            </section>

            <!-- Certificate Details -->

            <section class="details">

                @php
                    $fields = [
                        [
                            'বাংলা নাম',
                            'Name',
                            $citizenship->applicant_name_bengali ?: $citizenship->applicant_name,
                            $citizenship->applicant_name,
                        ],
                        [
                            'পিতার নাম',
                            "Father's Name",
                            $citizenship->father_name_bengali ?: $citizenship->father_name,
                            $citizenship->father_name,
                        ],
                        [
                            'মাতার নাম',
                            "Mother's Name",
                            $citizenship->mother_name_bengali ?: $citizenship->mother_name,
                            $citizenship->mother_name,
                        ],
                    ];

                    if ($citizenship->spouse_name || $citizenship->spouse_name_bengali) {
                        $fields[] = [
                            'স্বামী/স্ত্রীর নাম',
                            'Spouse Name',
                            $citizenship->spouse_name_bengali ?: $citizenship->spouse_name,
                            $citizenship->spouse_name ?: '—',
                        ];
                    }

                    $fields = array_merge($fields, [
                        ['জন্ম তারিখ', 'Date of Birth', $dobFormatted, $dobFormatted],
                        ['লিঙ্গ', 'Gender', $genderBn, $citizenship->gender ?: '—'],
                        ['ধর্ম', 'Religion', $citizenship->religion ?: '—', $citizenship->religion ?: '—'],
                        ['পেশা', 'Occupation', $citizenship->occupation ?: '—', $citizenship->occupation ?: '—'],
                        ['জাতীয়তা', 'Nationality', $nationalityBn, $citizenship->nationality ?: '—'],
                        ['জাতীয় পরিচয়পত্র নং', 'NID Number', $citizenship->nid_number ?: '—', $citizenship->nid_number ?: '—'],
                        ['জন্ম নিবন্ধন নং', 'Birth Reg. No.', $citizenship->birth_reg_no ?: '—', $citizenship->birth_reg_no ?: '—'],
                        ['মোবাইল', 'Mobile', $citizenship->mobile ?: '—', $citizenship->mobile ?: '—'],
                        ['স্থায়ী ঠিকানা', 'Permanent Address', implode(', ', $permanentAddressBn) ?: '—', implode(', ', $permanentAddressEn) ?: '—'],
                    ]);
                @endphp

                @foreach($fields as $field)
                    <div class="row-2col">
                        <div class="field">
                            <div class="field-inner">
                                <span class="label bangla">{{ $field[0] }}</span>
                                <span class="colon">:</span>
                                <span class="value bangla">{{ $field[2] }}</span>
                            </div>
                        </div>

                        <div class="field eng-label">
                            <div class="field-inner">
                                <span class="label english">{{ $field[1] }}</span>
                                <span class="colon">:</span>
                                <span class="value english">{{ $field[3] }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach

            </section>

            <!-- Signatures -->

            <section class="signatures">

                <div class="sig">
                    <div class="sig-title english">
                        Seal &amp; Signature
                    </div>

                    <div class="sig-sub english">
                        Assistant to Chairman
                    </div>

                    <div class="sig-sub english">
                        (Preparation, Verification)
                    </div>
                </div>

                <div class="sig">
                    <div class="sig-title english">
                        Seal &amp; Signature
                    </div>

                    <div class="sig-sub english">
                        Chairman
                    </div>

                    <div class="sig-sub english">
                        {{ $union?->name ?? 'Union Parishad' }}
                    </div>
                </div>

            </section>

            <!-- Footer -->

            <p class="note english">
                This certificate is issued by the Union Parishad.
                To verify this certificate, please scan the above QR Code or Barcode.
            </p>

        </div>

    </main>

</body>
</html>
