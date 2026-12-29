@extends('layouts.admin')

@section('title', 'Citizenship Application')
@section('page-title', 'নাগরিকত্ব সনদের আবেদন')

@section('content')

@php
$oldWard = old('ward');

$wardIsStandard = $wards->contains(
fn ($item) => (string) $item->ward_number === (string) $oldWard
);
@endphp

<style>
.citizenship-form .form-section {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 10px;
    padding: 22px;
    margin-bottom: 22px;
}

.citizenship-form .section-title {
    font-size: 17px;
    font-weight: 700;
    color: #243247;
    border-bottom: 1px solid #e5e7eb;
    padding-bottom: 12px;
    margin-bottom: 20px;
}

.citizenship-form .form-label {
    font-weight: 600;
    color: #374151;
    margin-bottom: 7px;
}

.citizenship-form .form-control,
.citizenship-form .form-select {
    min-height: 42px;
    border-radius: 6px;
}

.citizenship-form .required {
    color: #dc3545;
}

.citizenship-form .form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    padding-bottom: 25px;
}

.citizenship-form .invalid-feedback {
    display: block;
}
</style>

<div class="citizenship-form">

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

    <form method="POST" action="{{ route('citizenships.store') }}" id="citizenshipForm">

        @csrf

        {{-- Applicant Information --}}
        <div class="form-section">

            <h5 class="section-title">
                ১. আবেদনকারীর ব্যক্তিগত তথ্য / Applicant Information
            </h5>

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">
                        আবেদনকারীর নাম (বাংলা) <span class="required">*</span>
                    </label>
                    <input type="text" name="applicant_name_bengali" class="form-control"
                        value="{{ old('applicant_name_bengali') }}" placeholder="আবেদনকারীর বাংলা নাম">
                </div>

                <div class="col-md-6">
                    <label class="form-label">
                        Applicant Name (English) <span class="required">*</span>
                    </label>
                    <input type="text" name="applicant_name" class="form-control" value="{{ old('applicant_name') }}"
                        placeholder="Applicant full name" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">পিতার নাম (বাংলা)</label>
                    <input type="text" name="father_name_bengali" class="form-control"
                        value="{{ old('father_name_bengali') }}" placeholder="পিতার বাংলা নাম">
                </div>

                <div class="col-md-6">
                    <label class="form-label">
                        Father's Name (English) <span class="required">*</span>
                    </label>
                    <input type="text" name="father_name" class="form-control" value="{{ old('father_name') }}"
                        required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">মাতার নাম (বাংলা)</label>
                    <input type="text" name="mother_name_bengali" class="form-control"
                        value="{{ old('mother_name_bengali') }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">
                        Mother's Name (English) <span class="required">*</span>
                    </label>
                    <input type="text" name="mother_name" class="form-control" value="{{ old('mother_name') }}"
                        required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">স্বামী/স্ত্রীর নাম (বাংলা)</label>
                    <input type="text" name="spouse_name_bengali" class="form-control"
                        value="{{ old('spouse_name_bengali') }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Spouse Name (English)</label>
                    <input type="text" name="spouse_name" class="form-control" value="{{ old('spouse_name') }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label">জন্ম তারিখ / Date of Birth</label>
                    <input type="date" name="dob" class="form-control" value="{{ old('dob') }}"
                        max="{{ date('Y-m-d') }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label">লিঙ্গ / Gender</label>
                    <select name="gender" class="form-select">
                        <option value="">Select Gender</option>
                        @foreach (['Male', 'Female', 'Other'] as $gender)
                        <option value="{{ $gender }}" @selected(old('gender')===$gender)>
                            {{ $gender }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">বৈবাহিক অবস্থা / Marital Status</label>
                    <select name="marital_status" class="form-select">
                        <option value="">Select Status</option>
                        @foreach ([
                        'Single' => 'অবিবাহিত / Single',
                        'Married' => 'বিবাহিত / Married',
                        'Widowed' => 'বিধবা/বিপত্নীক / Widowed',
                        'Divorced' => 'তালাকপ্রাপ্ত / Divorced'
                        ] as $value => $label)
                        <option value="{{ $value }}" @selected(old('marital_status')===$value)>
                            {{ $label }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">ধর্ম / Religion</label>
                    <select name="religion" class="form-select">
                        <option value="">Select Religion</option>
                        @foreach (['Islam', 'Hinduism', 'Buddhism', 'Christianity', 'Other'] as $religion)
                        <option value="{{ $religion }}" @selected(old('religion')===$religion)>
                            {{ $religion }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">পেশা / Occupation</label>
                    <input type="text" name="occupation" class="form-control" value="{{ old('occupation') }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label">
                        জাতীয়তা / Nationality <span class="required">*</span>
                    </label>
                    <input type="text" name="nationality" class="form-control"
                        value="{{ old('nationality', 'Bangladeshi') }}" required>
                </div>

            </div>
        </div>

        {{-- Identity Information --}}
        <div class="form-section">

            <h5 class="section-title">
                ২. পরিচয় ও যোগাযোগ / Identity & Contact Information
            </h5>

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">জাতীয় পরিচয়পত্র নম্বর / NID Number</label>
                    <input type="text" name="nid_number" class="form-control" value="{{ old('nid_number') }}"
                        maxlength="30">
                </div>

                <div class="col-md-6">
                    <label class="form-label">জন্ম নিবন্ধন নম্বর / Birth Registration Number</label>
                    <input type="text" name="birth_reg_no" class="form-control" value="{{ old('birth_reg_no') }}"
                        maxlength="30">
                </div>

                <div class="col-md-6">
                    <label class="form-label">মোবাইল নম্বর / Mobile Number</label>
                    <input type="text" name="mobile" class="form-control" value="{{ old('mobile') }}" maxlength="20">
                </div>

                <div class="col-md-6">
                    <label class="form-label">ই-মেইল / Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}">
                </div>

            </div>
        </div>

        {{-- Location Information --}}
        <div class="form-section">

            <h5 class="section-title">
                ৩. ঠিকানা ও অবস্থান / Address & Location
            </h5>

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">
                        বিভাগ / Division <span class="required">*</span>
                    </label>
                    <select name="division_code" id="division" class="form-select" required>
                        <option value="">Select Division</option>
                        @foreach ($divisions as $item)
                        <option value="{{ $item->id }}" @selected((string) old('division_code')===(string) $item->id)>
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
                        data-selected="{{ old('district_code') }}" required>
                        <option value="">Select District</option>
                        @foreach ($districts as $item)
                        <option value="{{ $item->id }}" @selected((string) old('district_code')===(string) $item->id)>
                            {{ $item->name }} - {{ $item->name_bn }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">
                        উপজেলা / Upazila <span class="required">*</span>
                    </label>
                    <select name="upazila_code" id="upazila" class="form-select"
                        data-selected="{{ old('upazila_code') }}" required>
                        <option value="">Select Upazila</option>
                        @foreach ($upazilas as $item)
                        <option value="{{ $item->id }}" @selected((string) old('upazila_code')===(string) $item->id)>
                            {{ $item->name }} - {{ $item->name_bn }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">
                        ইউনিয়ন / Union <span class="required">*</span>
                    </label>
                    <select name="union_code" id="union" class="form-select" data-selected="{{ old('union_code') }}"
                        required>
                        <option value="">Select Union</option>
                        @foreach ($unions as $item)
                        <option value="{{ $item->id }}" @selected((string) old('union_code')===(string) $item->id)>
                            {{ $item->name }} - {{ $item->name_bn }}
                        </option>
                        @endforeach
                    </select>
                </div>

                {{-- Ward --}}
                <div class="col-md-4">
                    <label class="form-label">ওয়ার্ড নম্বর / Ward Number</label>

                    <select id="wardSelect" class="form-select"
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

                    <button type="button" class="btn btn-sm btn-link px-0" id="manualWardBtn">
                        Manual Ward Input
                    </button>

                    <button type="button" class="btn btn-sm btn-link px-0" id="standardWardBtn" hidden>
                        Choose Ward 1–9
                    </button>
                </div>

                <div class="col-md-4">
                    <label class="form-label">
                        গ্রাম / Village <span class="required">*</span>
                    </label>
                    <input type="text" name="village" class="form-control" value="{{ old('village') }}" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">গ্রামের নাম (বাংলা)</label>
                    <input type="text" name="village_bengali" class="form-control" value="{{ old('village_bengali') }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label">ডাকঘর / Post Office</label>
                    <input type="text" name="post_office" class="form-control" value="{{ old('post_office') }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label">পোস্ট কোড / Post Code</label>
                    <input type="text" name="post_code" class="form-control" value="{{ old('post_code') }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label">হোল্ডিং নম্বর / Holding Number</label>
                    <input type="text" name="holding_no" class="form-control" value="{{ old('holding_no') }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">বর্তমান ঠিকানা / Present Address</label>
                    <textarea name="present_address" class="form-control"
                        rows="3">{{ old('present_address') }}</textarea>
                </div>

                <div class="col-md-6">
                    <label class="form-label">স্থায়ী ঠিকানা / Permanent Address</label>
                    <textarea name="permanent_address" class="form-control"
                        rows="3">{{ old('permanent_address') }}</textarea>
                </div>

            </div>
        </div>

        {{-- Submit --}}
        <div class="form-actions">

            <a href="{{ route('citizenships.index') }}" class="btn btn-secondary">
                Cancel
            </a>

            <button type="submit" class="btn btn-primary" id="saveButton">
                <i class="fas fa-save"></i>
                Submit Application
            </button>

        </div>

    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {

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

    wardSelect.addEventListener('change', function() {
        manualWard.value = this.value;
    });


    // Prevent multiple submissions
    document.getElementById('citizenshipForm')
        .addEventListener('submit', function() {

            const button = document.getElementById('saveButton');

            button.disabled = true;
            button.innerHTML = 'Submitting...';

        });

});
</script>

@endsection