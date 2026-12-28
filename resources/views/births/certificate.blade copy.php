<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Birth Registration {{ $birth->birth_reg_no }}</title>

    <style>
    :root {
        --green: #147a48;
        --ink: #171717;
    }

    * {
        box-sizing: border-box;
    }

    body {
        margin: 0;
        padding: 24px;
        background: #eceff1;
        color: var(--ink);
        font-family: Arial, "Noto Sans Bengali", sans-serif;
    }

    .toolbar {
        max-width: 768px;
        margin: 0 auto 12px;
        text-align: right;
    }

    .toolbar button {
        padding: 8px 14px;
        border: 0;
        border-radius: 4px;
        background: var(--green);
        color: white;
        cursor: pointer;
    }

    .sheet {
        position: relative;
        isolation: isolate;
        width: min(100%, 768px);
        min-height: 980px;
        margin: auto;
        padding: 36px 48px;
        background: white;
        box-shadow: 0 4px 24px #0002;
        overflow: hidden;
    }

    .sheet::before {
        position: absolute;
        z-index: -1;
        left: 50%;
        top: 50%;
        transform: translate(-50%, -50%) rotate(-32deg);
        color: rgba(180, 20, 20, .12);
        font-size: 38px;
        font-weight: 800;
        letter-spacing: 4px;
        white-space: nowrap;
    }

    .top {
        display: grid;
        grid-template-columns: 90px 1fr 90px;
        gap: 12px;
        align-items: center;
    }

    .code-image-wrap {
        width: 90px;
        height: 90px;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
    }

    .code-image {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }

    .code-stamp {
        position: absolute;
        inset: 0;
        pointer-events: none;
    }

    .logo-image {
        display: block;
        width: 72px;
        height: 72px;
        object-fit: contain;
        margin: 0 auto 6px;
    }

    .heading {
        text-align: center;
        min-width: 0;
    }

    .heading h1,
    .heading .gov {
        margin: 0 0 6px;
        color: var(--green);
        font-size: 20px;
    }

    .heading p,
    .heading .sub {
        margin: 0;
        font-size: 12px;
        line-height: 1.5;
    }

    .heading h2,
    .heading .cert {
        margin: 8px 0 0;
        font-family: Georgia, serif;
        font-size: 18px;
        font-weight: bold;
    }

    .sample-tag {
        color: #b31313;
        font-size: 9px;
        font-weight: bold;
        text-align: center;
    }

    .meta {
        display: grid;
        grid-template-columns: 1fr 1.35fr 1fr;
        gap: 12px;
        margin: 28px 0;
        font-size: 12px;
    }

    .meta div:nth-child(2) {
        text-align: center;
    }

    .meta div:last-child {
        text-align: right;
    }

    .meta strong {
        display: block;
        margin-top: 5px;
        font-size: 14px;
        overflow-wrap: anywhere;
    }

    /* Details */
    .details {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
        position: relative;
    }

    .field {
        display: grid;
        grid-template-columns: minmax(100px, 1fr) 8px minmax(90px, 1.15fr);
        gap: 4px;
        margin-bottom: 16px;
        font-size: 13px;
        line-height: 1.5;
    }

    /* In Word full width row */
    .field.full-width {
        grid-column: 1 / -1;
        grid-template-columns: 100px 8px 1fr;
        margin-bottom: 20px;
    }

    .label {
        font-weight: 600;
    }

    .value {
        overflow-wrap: anywhere;
    }

    .watermark-image {
        position: absolute;
        z-index: -1;
        width: 390px;
        height: 390px;
        object-fit: contain;
        opacity: .08;
        left: 50%;
        top: 52%;
        transform: translate(-50%, -50%);
        pointer-events: none;
    }

    .watermark-stamp {
        position: absolute;
        z-index: -1;
        left: 50%;
        top: 51%;
        transform: translate(-50%, -50%) rotate(-32deg);
        width: 140%;
        text-align: center;
        color: rgba(180, 20, 20, .12);
        font-size: 34px;
        font-weight: 900;
        letter-spacing: 4px;
        white-space: nowrap;
        pointer-events: none;
    }

    .signatures {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 70px;
        margin-top: 70px;
    }

    .sig {
        text-align: center;
        font-size: 12px;
        line-height: 1.4;
    }

    .sigline {
        border-top: 1px solid #333;
        padding-top: 5px;
        margin-top: 34px;
    }

    .note {
        margin-top: 36px;
        text-align: center;
        color: #555;
        font-size: 11px;
    }

    @media (max-width: 640px) {
        body {
            padding: 8px;
        }

        .sheet {
            min-height: 0;
            padding: 22px 16px;
        }

        .top {
            grid-template-columns: 58px 1fr;
            gap: 8px;
        }

        .top>.right-code {
            display: none;
        }

        .code-image-wrap {
            width: 58px;
            height: 58px;
        }

        .logo-image {
            width: 56px;
            height: 56px;
        }

        .heading .gov {
            font-size: 14px;
        }

        .heading .cert {
            font-size: 14px;
        }

        .heading .sub {
            font-size: 10px;
        }

        .meta,
        .details {
            grid-template-columns: 1fr;
        }

        .meta {
            gap: 8px;
            margin: 20px 0;
        }

        .meta div,
        .meta div:nth-child(2),
        .meta div:last-child {
            text-align: left;
        }

        .details {
            gap: 0;
        }

        .field.full-width {
            grid-column: 1;
            grid-template-columns: 100px 8px 1fr;
        }

        .signatures {
            gap: 18px;
            margin-top: 36px;
        }

        .watermark-image {
            width: 300px;
            height: 300px;
        }
    }

    @media print {
        body {
            padding: 0;
            background: white;
        }

        .toolbar {
            display: none;
        }

        .sheet {
            width: 100%;
            min-height: 0;
            box-shadow: none;
            margin: 0;
        }

        @page {
            size: A4 portrait;
            margin: 12mm;
        }
    }
    </style>
</head>

<body>

    <div class="toolbar">
        <button type="button" onclick="window.print()">
            Print Certificate
        </button>
    </div>

    <main class="sheet">

        <!-- Header -->
        <header class="top">

            <!-- QR Code -->
            <div class="code-image-wrap">
                <img class="code-image" src="{{ asset('assets/images/qrcode.png') }}" alt="QR Code">
            </div>

            <!-- Heading -->
            <div class="heading">

                <img class="logo-image" src="{{ asset('assets/images/logo.png') }}" alt="Logo">

                <div class="gov">
                    Government of the People’s Republic of Bangladesh
                </div>

                <div class="sub">
                    Office of the Registrar, Birth and Death Registration<br>
                    {{ $birth->registration_office }}<br>
                    {{ $birth->village }}
                    {{ $birth->sector ? ', '.$birth->sector : '' }}
                </div>

                <div class="cert">
                    জন্ম নিবন্ধন সনদ / Birth Registration Certificate
                </div>

            </div>

            <!-- Barcode -->
            <div class="right-code">
                <div class="code-image-wrap">
                    <img class="code-image" src="{{ asset('assets/images/barcode.png') }}" alt="Barcode">
                </div>
            </div>

        </header>

        <!-- Registration Information -->
        <section class="meta">

            <div>
                Date of Registration
                <strong>
                    {{ $birth->registration_date?->format('d/m/Y') ?? '—' }}
                </strong>
            </div>

            <div>
                Birth Registration Number
                <strong>
                    {{ $birth->birth_reg_no ?? '—' }}
                </strong>
            </div>

            <div>
                Date of Issuance
                <strong>
                    {{ $birth->issuance_date?->format('d/m/Y') ?? '—' }}
                </strong>
            </div>

        </section>

        <!-- Watermark -->
        <img class="watermark-image" src="{{ asset('assets/images/watermark.png') }}" alt="Watermark">

        <!-- Details -->
        <section class="details">

            <!-- In Word: Full Width -->
            <div class="field full-width">

                <span class="label">In Word</span>

                <span>:</span>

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

                    $formatter = new \NumberFormatter(
                    'en',
                    \NumberFormatter::SPELLOUT
                    );

                    $year = (int) $date->format('Y');

                    if ($year >= 1000 && $year <= 1999) { $century=(int) substr((string) $year, 0, 2); $remainder=(int)
                        substr((string) $year, 2, 2); $yearWords=$formatter->format($century);

                        $yearWords .= $remainder === 0
                        ? ' hundred'
                        : ' ' . $formatter->format($remainder);

                        } else {

                        $yearWords = $formatter->format($year);

                        }
                        @endphp

                        {{ $ordinalDays[(int) $date->format('j')] }}
                        of {{ $date->format('F') }}
                        {{ ucwords(str_replace('-', ' ', $yearWords)) }}

                        @else

                        —

                        @endif

                </span>

            </div>

            <!-- Bengali Column -->
            <div>

                <div class="field">
                    <span class="label">Date of Birth</span>
                    <span>:</span>
                    <span class="value">
                        {{ $birth->dob?->format('d/m/Y') ?? '—' }}
                    </span>
                </div>

                <div class="field">
                    <span class="label">নাম</span>
                    <span>:</span>
                    <span class="value">
                        {{ $birth->name_bengali ?: $birth->child_name }}
                    </span>
                </div>

                <div class="field">
                    <span class="label">মাতা</span>
                    <span>:</span>
                    <span class="value">
                        {{ $birth->mother_name_bengali ?: $birth->mother_name }}
                    </span>
                </div>

                <div class="field">
                    <span class="label">মাতার জাতীয়তা</span>
                    <span>:</span>
                    <span class="value">
                        {{ $birth->mother_nationality === 'Bangladeshi'
                            ? 'বাংলাদেশী'
                            : $birth->mother_nationality }}
                    </span>
                </div>

                <div class="field">
                    <span class="label">পিতা</span>
                    <span>:</span>
                    <span class="value">
                        {{ $birth->father_name_bengali ?: $birth->father_name }}
                    </span>
                </div>

                <div class="field">
                    <span class="label">পিতার জাতীয়তা</span>
                    <span>:</span>
                    <span class="value">
                        {{ $birth->father_nationality === 'Bangladeshi'
                            ? 'বাংলাদেশী'
                            : $birth->father_nationality }}
                    </span>
                </div>

                <div class="field">
                    <span class="label">জন্মস্থান</span>
                    <span>:</span>
                    <span class="value">
                        {{ $birth->hospital_name ?: ($birth->village_bengali ?: $birth->village) }}
                    </span>
                </div>

                <div class="field">
                    <span class="label">স্থায়ী ঠিকানা</span>
                    <span>:</span>
                    <span class="value">
                        {{ $birth->address_bengali
                            ?: (($birth->village_bengali ?: $birth->village)
                            . ($birth->sector ? ', '.$birth->sector : '')) }}
                        {{ $birth->ward ? ', ওয়ার্ড-'.$birth->ward : '' }}
                    </span>
                </div>

            </div>

            <!-- English Column -->
            <div>

                <div class="field">
                    <span class="label">Sex</span>
                    <span>:</span>
                    <span class="value">
                        {{ $birth->gender }}
                    </span>
                </div>

                <div class="field">
                    <span class="label">Name</span>
                    <span>:</span>
                    <span class="value">
                        {{ $birth->child_name }}
                    </span>
                </div>

                <div class="field">
                    <span class="label">Mother</span>
                    <span>:</span>
                    <span class="value">
                        {{ $birth->mother_name }}
                    </span>
                </div>

                <div class="field">
                    <span class="label">Nationality</span>
                    <span>:</span>
                    <span class="value">
                        {{ $birth->mother_nationality }}
                    </span>
                </div>

                <div class="field">
                    <span class="label">Father</span>
                    <span>:</span>
                    <span class="value">
                        {{ $birth->father_name }}
                    </span>
                </div>

                <div class="field">
                    <span class="label">Nationality</span>
                    <span>:</span>
                    <span class="value">
                        {{ $birth->father_nationality }}
                    </span>
                </div>

                <div class="field">
                    <span class="label">Place of Birth</span>
                    <span>:</span>
                    <span class="value">
                        {{ $birth->hospital_name ?: $birth->village }}
                    </span>
                </div>

                <div class="field">
                    <span class="label">Permanent Address</span>
                    <span>:</span>
                    <span class="value">
                        {{ $birth->address
                            ?: ($birth->village . ($birth->sector ? ', '.$birth->sector : '')) }}
                        {{ $birth->ward ? ', Ward-'.$birth->ward : '' }}
                    </span>
                </div>

            </div>

        </section>

        <!-- Signatures -->
        <section class="signatures">

            <div class="sig">
                <div class="sigline">Seal &amp; Signature</div>
                <div>Assistant to Registrar (reference only)</div>
                <div>{{ $birth->registrar?->name ?? '—' }}</div>
            </div>

            <div class="sig">
                <div class="sigline">Seal &amp; Signature</div>
                <div>Registrar (reference only)</div>
                <div>{{ $birth->registration_office }}</div>
            </div>

        </section>

        <p class="note">
            This certificate is generated from bdris.gov.bd, and to verify this certificate, please scan the above QR
            Code &amp; Bar Code
        </p>

    </main>

</body>

</html>