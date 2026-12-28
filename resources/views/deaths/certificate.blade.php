<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Death record extract</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; padding: 24px; background: #eceff1; color: #171717; font-family: Arial, sans-serif; }
        .toolbar { max-width: 760px; margin: 0 auto 12px; text-align: right; }
        button { padding: 8px 14px; border: 0; border-radius: 4px; background: #545b62; color: white; cursor: pointer; }
        main { position: relative; isolation: isolate; max-width: 760px; min-height: 700px; margin: auto; padding: 48px; background: white; box-shadow: 0 4px 24px #0002; overflow: hidden; }
        main::before { content: "UNOFFICIAL REGISTER COPY"; position: absolute; z-index: -1; left: 50%; top: 50%; transform: translate(-50%, -50%) rotate(-32deg); color: rgba(180, 20, 20, .12); font-size: 34px; font-weight: 800; letter-spacing: 4px; white-space: nowrap; }
        h1 { margin: 0; color: #545b62; text-align: center; font-size: 24px; }
        .subtitle { margin: 8px 0 34px; color: #666; text-align: center; }
        dl { display: grid; grid-template-columns: 220px 1fr; gap: 0; margin: 0; }
        dt, dd { margin: 0; padding: 12px 8px; border-bottom: 1px solid #ddd; overflow-wrap: anywhere; }
        dt { font-weight: 700; }
        .note { margin-top: 40px; text-align: center; color: #555; font-size: 12px; }
        @media print { body { padding: 0; background: white; } .toolbar { display: none; } main { min-height: 0; box-shadow: none; } @page { size: A4; margin: 16mm; } }
        @media (max-width: 600px) { body { padding: 8px; } main { padding: 24px 16px; } dl { grid-template-columns: 1fr; } dt { padding-bottom: 2px; border-bottom: 0; } dd { padding-top: 2px; } }
    </style>
</head>
<body>
<div class="toolbar"><button type="button" onclick="window.print()">Print internal copy</button></div>
<main>
    <h1>Village Death Register</h1>
    <p class="subtitle">Death record extract</p>
    <dl>
        <dt>Deceased person's name</dt><dd>{{ $death->deceased_name }}</dd>
        <dt>Date of death</dt><dd>{{ $death->dod->format('d/m/Y') }}</dd>
        <dt>Gender / age</dt><dd>{{ $death->gender }} / {{ $death->age }}</dd>
        <dt>Cause of death</dt><dd>{{ $death->cause_of_death }}</dd>
        <dt>Family contact</dt><dd>{{ $death->family_contact }}</dd>
        <dt>Next of kin</dt><dd>{{ $death->next_of_kin ?: '—' }}</dd>
        <dt>Village / sector</dt><dd>{{ $death->village }} / {{ $death->sector }}</dd>
        <dt>Registered on</dt><dd>{{ $death->registration_date->format('d/m/Y') }}</dd>
        <dt>Registered by</dt><dd>{{ $death->registrar->name }}</dd>
    </dl>
    <p class="note">Internal record extract only. This document is not a government-issued death certificate.</p>
</main>
</body>
</html>
