@extends('layouts.admin')

@section('title', 'Register Character Certificate')
@section('page-title', 'চারিত্রিক সনদের আবেদন')

@section('content')

@php
$oldWard = old('ward');

$wardIsStandard = $wards->contains(
fn ($item) => (string) $item->ward_number === (string) $oldWard
);
@endphp

<style>
.character-form .card {
    border-radius: 6px;
    margin-bottom: 20px;
    box-shadow: 0 1px 4px rgba(0, 0, 0, .07);
}

.character-form .card-header {
    padding: 13px 18px;
}

.character-form .card-title {
    font-size: 16px;
    font-weight: 600;
    margin: 0;
}

.character-form .card-body {
    padding: 22px;
}

.character-form label {
    font-weight: 600;
    font-size: 13px;
    margin-bottom: 6px;
}

.character-form label .required {
    color: #dc3545;
}

.character-form .form-control {
    height: 39px;
    font-size: 14px;
    border-radius: 4px;
}

.character-form textarea.form-control {
    height: auto;
}

.character-form .form-group {
    margin-bottom: 18px;
}

.character-form .section-note {
    font-size: 12px;
    color: #6c757d;
    margin-top: -5px;
    margin-bottom: 18px;
}

.character-form .invalid-feedback {
    display: block;
    font-size: 12px;
}

.character-form .section-number {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 25px;
    height: 25px;
    border-radius: 50%;
    background: rgba(255, 255, 255, .2);
    margin-right: 8px;
    font-size: 12px;
}

.character-form .form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    padding: 15px 0 25px;
}

@media(max-width: 576px) {
    .character-form .card-body {
        padding: 15px;
    }

    .character-form .form-actions {
        flex-direction: column-reverse;
    }

    .character-form .form-actions .btn {
        width: 100%;
    }
}
</style>

<div class="character-form">

    <form method="POST" action="{{ route('character-certificates.store') }}" id="characterForm">

        @csrf

        {{-- Validation Summary --}}
        @if ($errors->any())
        <div class="alert alert-danger">
            <strong>
                <i class="fas fa-exclamation-circle mr-1"></i>
                Please correct the following errors:
            </strong>

            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        {{-- 1. Applicant Information --}}
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">
                    <span class="section-number">1</span>
                    Applicant Information / আবেদনকারীর তথ্য
                </h3>
            </div>

            <div class="card-body">

                <p class="section-note">
                    Enter the applicant's personal information.
                </p>

                <div class="form-row">

                    <div class="form-group col-md-6">
                        <label for="applicant_name">
                            Applicant's Full Name <span class="required">*</span>
                        </label>

                        <input type="text" id="applicant_name" name="applicant_name" value="{{ old('applicant_name') }}"
                            class="form-control @error('applicant_name') is-invalid @enderror" maxlength="255" required
                            placeholder="Enter applicant's full name">

                        @error('applicant_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group col-md-6">
                        <label for="applicant_name_bn">
                            আবেদনকারীর নাম (বাংলা)
                        </label>

                        <input type="text" id="applicant_name_bn" name="applicant_name_bn"
                            value="{{ old('applicant_name_bn') }}"
                            class="form-control @error('applicant_name_bn') is-invalid @enderror" maxlength="255"
                            placeholder="আবেদনকারীর নাম বাংলায় লিখুন">

                        @error('applicant_name_bn')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group col-md-6">
                        <label for="dob">Date of Birth</label>

                        <input type="date" id="dob" name="dob" value="{{ old('dob') }}"
                            max="{{ now()->toDateString() }}" class="form-control @error('dob') is-invalid @enderror">

                        @error('dob')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group col-md-6">
                        <label for="gender">Gender</label>

                        <select id="gender" name="gender" class="form-control @error('gender') is-invalid @enderror">

                            <option value="">Select Gender</option>

                            @foreach (['Male', 'Female', 'Other'] as $gender)
                            <option value="{{ $gender }}" @selected(old('gender')===$gender)>
                                {{ $gender }}
                            </option>
                            @endforeach

                        </select>

                        @error('gender')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group col-md-4">
                        <label for="religion">Religion</label>

                        <select id="religion" name="religion"
                            class="form-control @error('religion') is-invalid @enderror">

                            <option value="">Select Religion</option>

                            @foreach (['Islam', 'Hinduism', 'Buddhism', 'Christianity', 'Other'] as $religion)
                            <option value="{{ $religion }}" @selected(old('religion')===$religion)>
                                {{ $religion }}
                            </option>
                            @endforeach

                        </select>

                        @error('religion')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group col-md-4">
                        <label for="marital_status">Marital Status</label>

                        <select id="marital_status" name="marital_status"
                            class="form-control @error('marital_status') is-invalid @enderror">

                            <option value="">Select Status</option>

                            @foreach (['Single', 'Married', 'Divorced', 'Widowed'] as $status)
                            <option value="{{ $status }}" @selected(old('marital_status')===$status)>
                                {{ $status }}
                            </option>
                            @endforeach

                        </select>

                        @error('marital_status')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group col-md-4">
                        <label for="occupation">Occupation / পেশা</label>

                        <input type="text" id="occupation" name="occupation" value="{{ old('occupation') }}"
                            class="form-control @error('occupation') is-invalid @enderror" maxlength="255"
                            placeholder="Enter occupation">

                        @error('occupation')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </div>
        </div>

        {{-- 2. Parents Information --}}
        <div class="card card-info">
            <div class="card-header">
                <h3 class="card-title">
                    <span class="section-number">2</span>
                    Parents Information / পিতা-মাতার তথ্য
                </h3>
            </div>

            <div class="card-body">

                <div class="form-row">

                    <div class="form-group col-md-6">
                        <label for="father_name">Father's Full Name</label>

                        <input type="text" id="father_name" name="father_name" value="{{ old('father_name') }}"
                            class="form-control @error('father_name') is-invalid @enderror" maxlength="255"
                            placeholder="Enter father's name">

                        @error('father_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group col-md-6">
                        <label for="father_name_bn">পিতার নাম (বাংলা)</label>

                        <input type="text" id="father_name_bn" name="father_name_bn" value="{{ old('father_name_bn') }}"
                            class="form-control @error('father_name_bn') is-invalid @enderror" maxlength="255"
                            placeholder="পিতার নাম বাংলায়">

                        @error('father_name_bn')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group col-md-6">
                        <label for="mother_name">Mother's Full Name</label>

                        <input type="text" id="mother_name" name="mother_name" value="{{ old('mother_name') }}"
                            class="form-control @error('mother_name') is-invalid @enderror" maxlength="255"
                            placeholder="Enter mother's name">

                        @error('mother_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group col-md-6">
                        <label for="mother_name_bn">মাতার নাম (বাংলা)</label>

                        <input type="text" id="mother_name_bn" name="mother_name_bn" value="{{ old('mother_name_bn') }}"
                            class="form-control @error('mother_name_bn') is-invalid @enderror" maxlength="255"
                            placeholder="মাতার নাম বাংলায়">

                        @error('mother_name_bn')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </div>
        </div>

        {{-- 3. Identity Information --}}
        <div class="card card-secondary">
            <div class="card-header">
                <h3 class="card-title">
                    <span class="section-number">3</span>
                    Identity Information / পরিচয় সংক্রান্ত তথ্য
                </h3>
            </div>

            <div class="card-body">

                <div class="form-row">

                    <div class="form-group col-md-6">
                        <label for="nid_number">National ID Number (NID)</label>

                        <input type="text" id="nid_number" name="nid_number" value="{{ old('nid_number') }}"
                            class="form-control @error('nid_number') is-invalid @enderror" maxlength="50"
                            placeholder="Enter NID number">

                        @error('nid_number')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group col-md-6">
                        <label for="birth_reg_no">Birth Registration Number</label>

                        <input type="text" id="birth_reg_no" name="birth_reg_no" value="{{ old('birth_reg_no') }}"
                            class="form-control @error('birth_reg_no') is-invalid @enderror" maxlength="50"
                            placeholder="Enter birth registration number">

                        @error('birth_reg_no')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </div>
        </div>

        {{-- 4. Location Information --}}
        <div class="card card-success">
            <div class="card-header">
                <h3 class="card-title">
                    <span class="section-number">4</span>
                    Location Information / ঠিকানা
                </h3>
            </div>

            <div class="card-body">

                <p class="section-note">
                    Select the administrative location in order:
                    Division, District, Upazila and Union.
                </p>

                <div class="form-row">

                    {{-- Division --}}
                    <div class="form-group col-md-3">
                        <label for="division_code">Division</label>

                        <select id="division_code" name="division_code"
                            class="form-control @error('division_code') is-invalid @enderror"
                            data-selected="{{ old('division_code') }}">

                            <option value="">Select Division</option>

                            @foreach ($divisions as $division)
                            <option value="{{ $division->id }}" @selected((string) old('division_code')===(string)
                                $division->id)>
                                {{ $division->name }} - {{ $division->name_bn }}
                            </option>
                            @endforeach

                        </select>

                        @error('division_code')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- District --}}
                    <div class="form-group col-md-3">
                        <label for="district_code">District</label>

                        <select id="district_code" name="district_code"
                            class="form-control @error('district_code') is-invalid @enderror"
                            data-selected="{{ old('district_code') }}">

                            <option value="">Select District</option>

                        </select>

                        @error('district_code')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Upazila --}}
                    <div class="form-group col-md-3">
                        <label for="upazila_code">Upazila</label>

                        <select id="upazila_code" name="upazila_code"
                            class="form-control @error('upazila_code') is-invalid @enderror"
                            data-selected="{{ old('upazila_code') }}">

                            <option value="">Select Upazila</option>

                        </select>

                        @error('upazila_code')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Union --}}
                    <div class="form-group col-md-3">
                        <label for="union_code">Union</label>

                        <select id="union_code" name="union_code"
                            class="form-control @error('union_code') is-invalid @enderror"
                            data-selected="{{ old('union_code') }}">

                            <option value="">Select Union</option>

                        </select>

                        @error('union_code')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Village --}}
                    <div class="form-group col-md-4">
                        <label for="village">Village</label>

                        <input type="text" id="village" name="village" value="{{ old('village') }}"
                            class="form-control @error('village') is-invalid @enderror" maxlength="255"
                            placeholder="Enter village name">

                        @error('village')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group col-md-4">
                        <label for="village_bn">গ্রামের নাম (বাংলা)</label>

                        <input type="text" id="village_bn" name="village_bn" value="{{ old('village_bn') }}"
                            class="form-control @error('village_bn') is-invalid @enderror" maxlength="255"
                            placeholder="গ্রামের নাম বাংলায়">

                        @error('village_bn')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Ward --}}
                    <div class="form-group col-md-4">

                        <label for="ward_select">Ward</label>

                        <select id="ward_select" class="form-control" @if ($oldWard && !$wardIsStandard) hidden disabled
                            @endif>

                            <option value="">Select Ward</option>

                            @foreach ($wards as $item)
                            <option value="{{ $item->ward_number }}" @selected($wardIsStandard && (string)
                                $oldWard===(string) $item->ward_number)>
                                Ward {{ $item->ward_number }}
                                @if ($item->ward_number_bn > 0)
                                - {{ $item->ward_number_bn }}
                                @endif
                            </option>
                            @endforeach

                            <option value="manual">Other / Manual Input</option>

                        </select>

                        <input type="text" id="ward_manual" name="ward" value="{{ $wardIsStandard ? '' : $oldWard }}"
                            class="form-control @error('ward') is-invalid @enderror" maxlength="50"
                            placeholder="Enter Ward manually" @if (!$oldWard || $wardIsStandard) hidden disabled @endif>

                        @error('ward')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="text-muted">
                            Select Ward 1–9 or choose manual input.
                        </small>

                        <button type="button" id="wardBackButton" class="btn btn-sm btn-outline-secondary mt-2" hidden>
                            Choose Ward 1–9
                        </button>

                    </div>

                    <div class="form-group col-md-6">
                        <label for="post_office">Post Office</label>

                        <input type="text" id="post_office" name="post_office" value="{{ old('post_office') }}"
                            class="form-control @error('post_office') is-invalid @enderror" maxlength="255"
                            placeholder="Enter post office">

                        @error('post_office')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group col-md-3">
                        <label for="post_code">Post Code</label>

                        <input type="text" id="post_code" name="post_code" value="{{ old('post_code') }}"
                            class="form-control @error('post_code') is-invalid @enderror" maxlength="20"
                            placeholder="Post code">

                        @error('post_code')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group col-md-3">
                        <label for="holding_no">Holding Number</label>

                        <input type="text" id="holding_no" name="holding_no" value="{{ old('holding_no') }}"
                            class="form-control @error('holding_no') is-invalid @enderror" maxlength="100"
                            placeholder="Holding number">

                        @error('holding_no')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group col-md-6">
                        <label for="present_address">Present Address</label>

                        <textarea id="present_address" name="present_address" rows="3"
                            class="form-control @error('present_address') is-invalid @enderror"
                            placeholder="Enter present address">{{ old('present_address') }}</textarea>

                        @error('present_address')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group col-md-6">
                        <label for="permanent_address">Permanent Address</label>

                        <textarea id="permanent_address" name="permanent_address" rows="3"
                            class="form-control @error('permanent_address') is-invalid @enderror"
                            placeholder="Enter permanent address">{{ old('permanent_address') }}</textarea>

                        @error('permanent_address')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </div>
        </div>

        {{-- 5. Certificate Purpose --}}
        <div class="card card-warning">
            <div class="card-header">
                <h3 class="card-title">
                    <span class="section-number">5</span>
                    Certificate Information / সনদের বিবরণ
                </h3>
            </div>

            <div class="card-body">

                <div class="form-row">

                    <div class="form-group col-md-12">
                        <label for="purpose">
                            Purpose of Certificate / সনদ গ্রহণের উদ্দেশ্য
                        </label>

                        <textarea id="purpose" name="purpose" rows="3"
                            class="form-control @error('purpose') is-invalid @enderror"
                            placeholder="Mention the purpose for which the character certificate is required">{{ old('purpose') }}</textarea>

                        @error('purpose')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group col-md-6">
                        <label for="certificate_fee">Certificate Fee</label>

                        <input type="number" id="certificate_fee" name="certificate_fee"
                            value="{{ old('certificate_fee', 0) }}" min="0" step="0.01"
                            class="form-control @error('certificate_fee') is-invalid @enderror">

                        @error('certificate_fee')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group col-md-12">
                        <label for="remarks">Remarks / মন্তব্য</label>

                        <textarea id="remarks" name="remarks" rows="3"
                            class="form-control @error('remarks') is-invalid @enderror"
                            placeholder="Additional remarks">{{ old('remarks') }}</textarea>

                        @error('remarks')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <div class="alert alert-info mb-0">
                    <i class="fas fa-info-circle mr-1"></i>
                    Certificate number and verification QR code will be generated automatically when the record is
                    saved.
                </div>

            </div>
        </div>

        {{-- Form Actions --}}
        <div class="form-actions">

            <a href="{{ route('character-certificates.index') }}" class="btn btn-default">
                <i class="fas fa-times mr-1"></i>
                Cancel
            </a>

            <button type="submit" class="btn btn-primary" id="saveCharacterButton">

                <i class="fas fa-save mr-1"></i>
                Save Character Certificate

            </button>

        </div>

    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {

    // Location dropdowns
    const division = document.getElementById('division_code');
    const district = document.getElementById('district_code');
    const upazila = document.getElementById('upazila_code');
    const union = document.getElementById('union_code');

    const oldDistrict = district.dataset.selected;
    const oldUpazila = upazila.dataset.selected;
    const oldUnion = union.dataset.selected;

    function resetSelect(select, placeholder) {
        select.innerHTML = '';

        const option = document.createElement('option');
        option.value = '';
        option.textContent = placeholder;

        select.appendChild(option);
    }

    async function loadLocations(url, select, placeholder, selectedValue = '') {

        resetSelect(select, 'Loading...');

        try {
            const response = await fetch(url, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            if (!response.ok) {
                throw new Error('Could not load location data.');
            }

            const data = await response.json();

            resetSelect(select, placeholder);

            data.forEach(function(item) {
                const option = document.createElement('option');

                option.value = item.id;
                option.textContent = item.name + ' - ' + (item.name_bn || '');

                if (String(item.id) === String(selectedValue)) {
                    option.selected = true;
                }

                select.appendChild(option);
            });

        } catch (error) {
            resetSelect(select, 'Unable to load data');
            console.error(error);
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

        resetSelect(district, 'Select District');
        resetSelect(upazila, 'Select Upazila');
        resetSelect(union, 'Select Union');

        if (this.value) {
            await loadLocations(
                '/locations/districts/' + this.value,
                district,
                'Select District'
            );
        }
    });

    district.addEventListener('change', async function() {

        resetSelect(upazila, 'Select Upazila');
        resetSelect(union, 'Select Union');

        if (this.value) {
            await loadLocations(
                '/locations/upazilas/' + this.value,
                upazila,
                'Select Upazila'
            );
        }
    });

    upazila.addEventListener('change', async function() {

        resetSelect(union, 'Select Union');

        if (this.value) {
            await loadLocations(
                '/locations/unions/' + this.value,
                union,
                'Select Union'
            );
        }
    });

    restoreLocations();

    // Ward dropdown / manual input
    const wardSelect = document.getElementById('ward_select');
    const wardManual = document.getElementById('ward_manual');
    const wardBackButton = document.getElementById('wardBackButton');

    function showManualWard() {
        wardSelect.hidden = true;
        wardSelect.disabled = true;

        wardManual.hidden = false;
        wardManual.disabled = false;

        wardBackButton.hidden = false;
        wardManual.focus();
    }

    function showWardDropdown() {
        wardSelect.hidden = false;
        wardSelect.disabled = false;

        wardManual.hidden = true;
        wardManual.disabled = true;
        wardManual.value = '';

        wardBackButton.hidden = true;
    }

    if (wardManual.value.trim() !== '') {
        showManualWard();
    } else {
        wardManual.disabled = true;
    }

    wardSelect.addEventListener('change', function() {
        if (this.value === 'manual') {
            wardManual.value = '';
            showManualWard();
        }
    });

    wardBackButton.addEventListener('click', function() {
        showWardDropdown();
        wardSelect.value = '';
    });

    // Prevent duplicate submission
    const form = document.getElementById('characterForm');
    const saveButton = document.getElementById('saveCharacterButton');

    form.addEventListener('submit', function() {

        if (!form.checkValidity()) {
            return;
        }

        saveButton.disabled = true;
        saveButton.innerHTML =
            '<i class="fas fa-spinner fa-spin mr-1"></i> Saving...';
    });

});
</script>

@endsection