@extends('layouts.admin')

@section('title', 'Update Trade License')
@section('page-title', 'ট্রেড লাইসেন্স সংশোধন')

@section('content')

@php
$oldWard = old('ward', $tradeLicense->ward);

$wardIsStandard = $wards->contains(
fn ($item) => (string) $item->ward_number === (string) $oldWard
);

$selectedDivision = old('division_code', $tradeLicense->division_code);
$selectedDistrict = old('district_code', $tradeLicense->district_code);
$selectedUpazila = old('upazila_code', $tradeLicense->upazila_code);
$selectedUnion = old('union_code', $tradeLicense->union_code);
@endphp

<style>
.trade-license-form .form-section {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 10px;
    padding: 22px;
    margin-bottom: 22px;
}

.trade-license-form .section-title {
    font-size: 17px;
    font-weight: 700;
    color: #243247;
    border-bottom: 1px solid #e5e7eb;
    padding-bottom: 12px;
    margin-bottom: 20px;
}

.trade-license-form .form-label {
    font-weight: 600;
    color: #374151;
    margin-bottom: 7px;
}

.trade-license-form .form-control,
.trade-license-form .form-select {
    min-height: 42px;
    border-radius: 6px;
}

.trade-license-form .required {
    color: #dc3545;
}

.trade-license-form .form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    padding-bottom: 25px;
}

.trade-license-form .invalid-feedback {
    display: block;
}
</style>

<div class="trade-license-form">

    @if ($errors->any())
    <div class="alert alert-danger">
        <strong>দয়া করে নিচের ভুলগুলো সংশোধন করুন:</strong>
        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="alert alert-info">
        <strong>License No:</strong>
        {{ $tradeLicense->license_no }}
        <span class="mx-2">|</span>
        <strong>Issue Date:</strong>
        {{ $tradeLicense->issue_date?->format('d/m/Y') ?? '-' }}
    </div>

    <form method="POST" action="{{ route('trade-licenses.update', $tradeLicense->id) }}" id="tradeLicenseForm">

        @csrf
        @method('PUT')

        {{-- Applicant Information --}}
        <div class="form-section">

            <h5 class="section-title">
                ১. আবেদনকারীর ব্যক্তিগত তথ্য / Applicant Information
            </h5>

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">আবেদনকারীর নাম (বাংলা)</label>
                    <input type="text" name="applicant_name_bengali" class="form-control"
                        value="{{ old('applicant_name_bengali', $tradeLicense->applicant_name_bengali) }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">
                        Applicant Name (English) <span class="required">*</span>
                    </label>
                    <input type="text" name="applicant_name" class="form-control"
                        value="{{ old('applicant_name', $tradeLicense->applicant_name) }}" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">পিতার নাম (বাংলা)</label>
                    <input type="text" name="father_name_bengali" class="form-control"
                        value="{{ old('father_name_bengali', $tradeLicense->father_name_bengali) }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Father's Name (English)</label>
                    <input type="text" name="father_name" class="form-control"
                        value="{{ old('father_name', $tradeLicense->father_name) }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">মাতার নাম (বাংলা)</label>
                    <input type="text" name="mother_name_bengali" class="form-control"
                        value="{{ old('mother_name_bengali', $tradeLicense->mother_name_bengali) }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Mother's Name (English)</label>
                    <input type="text" name="mother_name" class="form-control"
                        value="{{ old('mother_name', $tradeLicense->mother_name) }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label">জন্ম তারিখ / Date of Birth</label>
                    <input type="date" name="dob" class="form-control"
                        value="{{ old('dob', $tradeLicense->dob?->format('Y-m-d')) }}" max="{{ date('Y-m-d') }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label">NID Number</label>
                    <input type="text" name="nid_number" class="form-control"
                        value="{{ old('nid_number', $tradeLicense->nid_number) }}" maxlength="30">
                </div>

                <div class="col-md-4">
                    <label class="form-label">
                        মোবাইল নম্বর / Mobile Number <span class="required">*</span>
                    </label>
                    <input type="text" name="mobile" class="form-control"
                        value="{{ old('mobile', $tradeLicense->mobile) }}" maxlength="20" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">ই-মেইল / Email</label>
                    <input type="email" name="email" class="form-control"
                        value="{{ old('email', $tradeLicense->email) }}">
                </div>

            </div>
        </div>

        {{-- Business Information --}}
        <div class="form-section">

            <h5 class="section-title">
                ২. ব্যবসার তথ্য / Business Information
            </h5>

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">প্রতিষ্ঠানের নাম (বাংলা)</label>
                    <input type="text" name="business_name_bengali" class="form-control"
                        value="{{ old('business_name_bengali', $tradeLicense->business_name_bengali) }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">
                        Business Name (English) <span class="required">*</span>
                    </label>
                    <input type="text" name="business_name" class="form-control"
                        value="{{ old('business_name', $tradeLicense->business_name) }}" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">ব্যবসার শ্রেণি / Business Category</label>

                    <select name="business_category" class="form-select">
                        <option value="">Select Category</option>

                        @foreach ([
                        'Retail Business',
                        'Wholesale Business',
                        'Manufacturing',
                        'Service Business',
                        'Food and Restaurant',
                        'Transport',
                        'Agriculture',
                        'Construction',
                        'Other'
                        ] as $category)

                        <option value="{{ $category }}" @selected(old('business_category', $tradeLicense->
                            business_category) === $category)>
                            {{ $category }}
                        </option>

                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">ব্যবসার উপশ্রেণি / Business Subcategory</label>
                    <input type="text" name="business_subcategory" class="form-control"
                        value="{{ old('business_subcategory', $tradeLicense->business_subcategory) }}"
                        placeholder="e.g. Grocery Shop, Pharmacy, Hotel">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Business Type</label>
                    <input type="text" name="business_type" class="form-control"
                        value="{{ old('business_type', $tradeLicense->business_type) }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">ব্যবসার ধরন (বাংলা)</label>
                    <input type="text" name="business_type_bengali" class="form-control"
                        value="{{ old('business_type_bengali', $tradeLicense->business_type_bengali) }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label">মালিকানার ধরন / Ownership Type</label>

                    <select name="ownership_type" class="form-select">
                        <option value="">Select Ownership</option>

                        @foreach (['Proprietorship', 'Partnership', 'Company'] as $ownership)

                        <option value="{{ $ownership }}" @selected(old('ownership_type', $tradeLicense->ownership_type)
                            === $ownership)>
                            {{ $ownership }}
                        </option>

                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">ব্যবসার মূলধন / Business Capital (BDT)</label>
                    <input type="number" name="capital_amount" class="form-control" min="0" step="0.01"
                        value="{{ old('capital_amount', $tradeLicense->capital_amount) }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label">ব্যবসা শুরুর তারিখ / Business Start Date</label>
                    <input type="date" name="business_start_date" class="form-control"
                        value="{{ old('business_start_date', $tradeLicense->business_start_date?->format('Y-m-d')) }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label">লাইসেন্সের মেয়াদ শেষ / Expiry Date</label>
                    <input type="date" name="expiry_date" class="form-control"
                        value="{{ old('expiry_date', $tradeLicense->expiry_date?->format('Y-m-d')) }}">

                    @error('expiry_date')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label">লাইসেন্স ফি / License Fee (৳)</label>
                    <input type="number" name="license_fee" class="form-control" min="0" step="0.01"
                        value="{{ old('license_fee', $tradeLicense->license_fee) }}" placeholder="Enter license fee">

                    @error('license_fee')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Business Mobile</label>
                    <input type="text" name="business_mobile" class="form-control"
                        value="{{ old('business_mobile', $tradeLicense->business_mobile) }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Business Email</label>
                    <input type="email" name="business_email" class="form-control"
                        value="{{ old('business_email', $tradeLicense->business_email) }}">
                </div>

            </div>
        </div>

        {{-- Business Location --}}
        <div class="form-section">

            <h5 class="section-title">
                ৩. ব্যবসার ঠিকানা ও অবস্থান / Business Address & Location
            </h5>

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">
                        বিভাগ / Division <span class="required">*</span>
                    </label>

                    <select name="division_code" id="division" class="form-select" required>

                        <option value="">Select Division</option>

                        @foreach ($divisions as $item)
                        <option value="{{ $item->id }}" @selected((string) $selectedDivision===(string) $item->id)>
                            {{ $item->name }} - {{ $item->name_bn }}
                        </option>
                        @endforeach

                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">
                        জেলা / District <span class="required">*</span>
                    </label>

                    <select name="district_code" id="district" class="form-select"
                        data-selected="{{ $selectedDistrict }}" required>

                        <option value="">Select District</option>

                        @foreach ($districts as $item)
                        <option value="{{ $item->id }}" @selected((string) $selectedDistrict===(string) $item->id)>
                            {{ $item->name }} - {{ $item->name_bn }}
                        </option>
                        @endforeach

                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">
                        উপজেলা / Upazila <span class="required">*</span>
                    </label>

                    <select name="upazila_code" id="upazila" class="form-select" data-selected="{{ $selectedUpazila }}"
                        required>

                        <option value="">Select Upazila</option>

                        @foreach ($upazilas as $item)
                        <option value="{{ $item->id }}" @selected((string) $selectedUpazila===(string) $item->id)>
                            {{ $item->name }} - {{ $item->name_bn }}
                        </option>
                        @endforeach

                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">
                        ইউনিয়ন / Union <span class="required">*</span>
                    </label>

                    <select name="union_code" id="union" class="form-select" data-selected="{{ $selectedUnion }}"
                        required>

                        <option value="">Select Union</option>

                        @foreach ($unions as $item)
                        <option value="{{ $item->id }}" @selected((string) $selectedUnion===(string) $item->id)>
                            {{ $item->name }} - {{ $item->name_bn }}
                        </option>
                        @endforeach

                    </select>
                </div>

                {{-- Ward --}}
                <div class="col-md-4">
                    <label class="form-label">ওয়ার্ড নম্বর / Ward Number</label>

                    <select name="ward" id="wardSelect" class="form-select"
                        {{ $oldWard && !$wardIsStandard ? 'hidden disabled' : '' }}>

                        <option value="">Select Ward</option>

                        @foreach ($wards as $item)
                        <option value="{{ $item->ward_number }}" @selected((string) $oldWard===(string) $item->
                            ward_number)>
                            Ward {{ $item->ward_number }}
                        </option>
                        @endforeach

                    </select>

                    <input type="text" name="ward" id="manualWard" class="form-control mt-2"
                        placeholder="Enter Ward Number" value="{{ $wardIsStandard ? '' : $oldWard }}"
                        {{ $oldWard && !$wardIsStandard ? '' : 'hidden disabled' }}>

                    <button type="button" class="btn btn-sm btn-link px-0" id="manualWardBtn"
                        {{ $oldWard && !$wardIsStandard ? 'hidden' : '' }}>
                        Manual Ward Input
                    </button>

                    <button type="button" class="btn btn-sm btn-link px-0" id="standardWardBtn"
                        {{ $oldWard && !$wardIsStandard ? '' : 'hidden' }}>
                        Choose Ward 1–9
                    </button>
                </div>

                <div class="col-md-4">
                    <label class="form-label">গ্রাম / Village</label>
                    <input type="text" name="village" class="form-control"
                        value="{{ old('village', $tradeLicense->village) }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label">গ্রামের নাম (বাংলা)</label>
                    <input type="text" name="village_bengali" class="form-control"
                        value="{{ old('village_bengali', $tradeLicense->village_bengali) }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label">ডাকঘর / Post Office</label>
                    <input type="text" name="post_office" class="form-control"
                        value="{{ old('post_office', $tradeLicense->post_office) }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label">পোস্ট কোড / Post Code</label>
                    <input type="text" name="post_code" class="form-control"
                        value="{{ old('post_code', $tradeLicense->post_code) }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label">হোল্ডিং নম্বর / Holding Number</label>
                    <input type="text" name="holding_no" class="form-control"
                        value="{{ old('holding_no', $tradeLicense->holding_no) }}">
                </div>

                <div class="col-md-12">
                    <label class="form-label">
                        বিস্তারিত ব্যবসার ঠিকানা / Business Address
                        <span class="required">*</span>
                    </label>

                    <textarea name="business_address" class="form-control" rows="3"
                        required>{{ old('business_address', $tradeLicense->business_address) }}</textarea>
                </div>

            </div>
        </div>

        {{-- Additional Information --}}
        <div class="form-section">

            <h5 class="section-title">
                ৪. অন্যান্য তথ্য / Additional Information
            </h5>

            <div class="row g-3">
                <div class="col-md-12">
                    <label class="form-label">Remarks / মন্তব্য</label>

                    <textarea name="remarks" class="form-control"
                        rows="3">{{ old('remarks', $tradeLicense->remarks) }}</textarea>
                </div>
            </div>

        </div>

        {{-- Submit --}}
        <div class="form-actions">

            <a href="{{ route('trade-licenses.index') }}" class="btn btn-secondary">
                <i class="fas fa-times"></i> Cancel
            </a>

            <button type="submit" class="btn btn-primary" id="saveButton">
                <i class="fas fa-save"></i>
                Update Trade License
            </button>

        </div>

    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {

    // Location Dropdown
    const division = document.getElementById('division');
    const district = document.getElementById('district');
    const upazila = document.getElementById('upazila');
    const union = document.getElementById('union');

    const oldDistrict = district.dataset.selected;
    const oldUpazila = upazila.dataset.selected;
    const oldUnion = union.dataset.selected;

    async function loadLocations(url, select, placeholder, selected = '') {

        select.innerHTML = `<option value="">${placeholder}</option>`;
        select.disabled = true;

        if (!url) {
            select.disabled = false;
            return;
        }

        try {
            const response = await fetch(url, {
                headers: {
                    'Accept': 'application/json'
                }
            });

            if (!response.ok) {
                throw new Error('Unable to load location data.');
            }

            const data = await response.json();

            data.forEach(item => {
                const option = document.createElement('option');

                option.value = item.id;
                option.textContent = item.name +
                    (item.name_bn ? ' - ' + item.name_bn : '');

                if (String(item.id) === String(selected)) {
                    option.selected = true;
                }

                select.appendChild(option);
            });

        } catch (error) {
            console.error(error);
            alert('Location information could not be loaded.');
        } finally {
            select.disabled = false;
        }
    }

    async function restoreLocations() {

        if (division.value) {
            await loadLocations(
                '/locations/districts/' + division.value,
                district,
                'Select District',
                oldDistrict
            );
        }

        if (district.value) {
            await loadLocations(
                '/locations/upazilas/' + district.value,
                upazila,
                'Select Upazila',
                oldUpazila
            );
        }

        if (upazila.value) {
            await loadLocations(
                '/locations/unions/' + upazila.value,
                union,
                'Select Union',
                oldUnion
            );
        }
    }

    division.addEventListener('change', async function() {

        await loadLocations(
            this.value ? '/locations/districts/' + this.value : '',
            district,
            'Select District'
        );

        upazila.innerHTML = '<option value="">Select Upazila</option>';
        union.innerHTML = '<option value="">Select Union</option>';
    });

    district.addEventListener('change', async function() {

        await loadLocations(
            this.value ? '/locations/upazilas/' + this.value : '',
            upazila,
            'Select Upazila'
        );

        union.innerHTML = '<option value="">Select Union</option>';
    });

    upazila.addEventListener('change', function() {

        loadLocations(
            this.value ? '/locations/unions/' + this.value : '',
            union,
            'Select Union'
        );
    });

    restoreLocations();

    // Ward Manual Input
    const wardSelect = document.getElementById('wardSelect');
    const manualWard = document.getElementById('manualWard');
    const manualWardBtn = document.getElementById('manualWardBtn');
    const standardWardBtn = document.getElementById('standardWardBtn');

    function showManualWard() {

        wardSelect.hidden = true;
        wardSelect.disabled = true;

        manualWard.hidden = false;
        manualWard.disabled = false;

        manualWardBtn.hidden = true;
        standardWardBtn.hidden = false;

        manualWard.focus();
    }

    function showWardDropdown() {

        manualWard.hidden = true;
        manualWard.disabled = true;

        wardSelect.hidden = false;
        wardSelect.disabled = false;

        manualWardBtn.hidden = false;
        standardWardBtn.hidden = true;

        manualWard.value = '';
    }

    manualWardBtn.addEventListener('click', showManualWard);
    standardWardBtn.addEventListener('click', showWardDropdown);

    // Prevent Multiple Form Submissions
    document.getElementById('tradeLicenseForm')
        .addEventListener('submit', function() {

            const button = document.getElementById('saveButton');

            button.disabled = true;
            button.innerHTML = 'Updating...';

        });

});
</script>

@endsection