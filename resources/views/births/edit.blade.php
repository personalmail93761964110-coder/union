@extends('layouts.admin')

@section('title', 'Edit Birth Record')
@section('page-title', 'Edit Birth Record')

@section('content')

@php
$oldWard = old('ward', $birth->ward);

$wardIsStandard = $wards->contains(
fn ($item) => (string) $item->ward_number === (string) $oldWard
);
@endphp

<style>
.birth-form .card {
    border-radius: 6px;
    margin-bottom: 20px;
    box-shadow: 0 1px 4px rgba(0, 0, 0, .07);
}

.birth-form .card-header {
    padding: 13px 18px;
}

.birth-form .card-title {
    font-size: 16px;
    font-weight: 600;
    margin: 0;
}

.birth-form .card-body {
    padding: 22px;
}

.birth-form label {
    font-weight: 600;
    font-size: 13px;
    margin-bottom: 6px;
}

.birth-form label .required {
    color: #dc3545;
}

.birth-form .form-control {
    height: 39px;
    font-size: 14px;
    border-radius: 4px;
}

.birth-form textarea.form-control {
    height: auto;
}

.birth-form .form-group {
    margin-bottom: 18px;
}

.birth-form .section-note {
    font-size: 12px;
    color: #6c757d;
    margin-top: -5px;
    margin-bottom: 18px;
}

.birth-form .invalid-feedback {
    display: block;
    font-size: 12px;
}

.birth-form .section-number {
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

.birth-form .form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    padding: 15px 0 25px;
}

@media(max-width: 576px) {
    .birth-form .card-body {
        padding: 15px;
    }

    .birth-form .form-actions {
        flex-direction: column-reverse;
    }

    .birth-form .form-actions .btn {
        width: 100%;
    }
}
</style>

<div class="birth-form">

    <form method="POST" action="{{ route('births.update', $birth->id) }}" id="birthForm">
        @csrf
        @method('PUT')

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

        {{-- 1. Child Details --}}
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">
                    <span class="section-number">1</span>
                    Child Details
                </h3>
            </div>

            <div class="card-body">
                <p class="section-note">
                    Edit the child's personal information.
                </p>

                <div class="form-row">

                    <div class="form-group col-md-6">
                        <label for="child_name">
                            Child's Full Name <span class="required">*</span>
                        </label>

                        <input type="text" id="child_name" name="child_name"
                            value="{{ old('child_name', $birth->child_name) }}"
                            class="form-control @error('child_name') is-invalid @enderror" maxlength="100" required
                            autocomplete="off">

                        @error('child_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group col-md-6">
                        <label for="name_bengali">Name in Bengali</label>

                        <input type="text" id="name_bengali" name="name_bengali"
                            value="{{ old('name_bengali', $birth->name_bengali) }}"
                            class="form-control @error('name_bengali') is-invalid @enderror" maxlength="100">

                        @error('name_bengali')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group col-md-4">
                        <label for="dob">
                            Date of Birth <span class="required">*</span>
                        </label>

                        <input type="date" id="dob" name="dob" value="{{ old('dob', $birth->dob?->format('Y-m-d')) }}"
                            max="{{ now()->toDateString() }}" class="form-control @error('dob') is-invalid @enderror"
                            required>

                        @error('dob')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group col-md-4">
                        <label for="gender">
                            Gender <span class="required">*</span>
                        </label>

                        <select id="gender" name="gender" class="form-control @error('gender') is-invalid @enderror"
                            required>
                            <option value="">Select Gender</option>

                            @foreach (['Male', 'Female'] as $gender)
                            <option value="{{ $gender }}" @selected(old('gender', $birth->gender) === $gender)>
                                {{ $gender }}
                            </option>
                            @endforeach
                        </select>

                        @error('gender')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group col-md-4">
                        <label for="issuance_date">Date of Issuance</label>

                        <input type="date" id="issuance_date" name="issuance_date"
                            value="{{ old('issuance_date', $birth->issuance_date?->format('Y-m-d')) }}"
                            max="{{ now()->toDateString() }}"
                            class="form-control @error('issuance_date') is-invalid @enderror">

                        @error('issuance_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </div>
        </div>

        {{-- 2. Parent Details --}}
        <div class="card card-info">
            <div class="card-header">
                <h3 class="card-title">
                    <span class="section-number">2</span>
                    Parent Details
                </h3>
            </div>

            <div class="card-body">
                <p class="section-note">
                    Edit the mother's and father's information.
                </p>

                <div class="form-row">

                    <div class="form-group col-md-6">
                        <label for="mother_name">
                            Mother's Full Name <span class="required">*</span>
                        </label>

                        <input type="text" id="mother_name" name="mother_name"
                            value="{{ old('mother_name', $birth->mother_name) }}"
                            class="form-control @error('mother_name') is-invalid @enderror" maxlength="100" required>

                        @error('mother_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group col-md-6">
                        <label for="mother_name_bengali">Mother's Name in Bengali</label>

                        <input type="text" id="mother_name_bengali" name="mother_name_bengali"
                            value="{{ old('mother_name_bengali', $birth->mother_name_bengali) }}"
                            class="form-control @error('mother_name_bengali') is-invalid @enderror" maxlength="100">

                        @error('mother_name_bengali')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group col-md-6">
                        <label for="mother_nationality">
                            Mother's Nationality <span class="required">*</span>
                        </label>

                        <input type="text" id="mother_nationality" name="mother_nationality"
                            value="{{ old('mother_nationality', $birth->mother_nationality) }}"
                            class="form-control @error('mother_nationality') is-invalid @enderror" maxlength="100"
                            required>

                        @error('mother_nationality')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group col-md-6">
                        <label for="father_name">
                            Father's Full Name <span class="required">*</span>
                        </label>

                        <input type="text" id="father_name" name="father_name"
                            value="{{ old('father_name', $birth->father_name) }}"
                            class="form-control @error('father_name') is-invalid @enderror" maxlength="100" required>

                        @error('father_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group col-md-6">
                        <label for="father_name_bengali">Father's Name in Bengali</label>

                        <input type="text" id="father_name_bengali" name="father_name_bengali"
                            value="{{ old('father_name_bengali', $birth->father_name_bengali) }}"
                            class="form-control @error('father_name_bengali') is-invalid @enderror" maxlength="100">

                        @error('father_name_bengali')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group col-md-6">
                        <label for="father_nationality">
                            Father's Nationality <span class="required">*</span>
                        </label>

                        <input type="text" id="father_nationality" name="father_nationality"
                            value="{{ old('father_nationality', $birth->father_nationality) }}"
                            class="form-control @error('father_nationality') is-invalid @enderror" maxlength="100"
                            required>

                        @error('father_nationality')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </div>
        </div>

        {{-- 3. Location Details --}}
        <div class="card card-success">
            <div class="card-header">
                <h3 class="card-title">
                    <span class="section-number">3</span>
                    Location Details
                </h3>
            </div>

            <div class="card-body">
                <p class="section-note">
                    Select the administrative location in order: Division, District, Upazila and Union.
                </p>

                <div class="form-row">

                    <div class="form-group col-md-3">
                        <label for="division_code">
                            Division <span class="required">*</span>
                        </label>

                        <select id="division_code" name="division_code"
                            class="form-control @error('division_code') is-invalid @enderror" required>
                            <option value="">Select Division</option>

                            @foreach ($divisions as $division)
                            <option value="{{ $division->id }}" @selected((string) old('division_code', $birth->
                                division_code) === (string) $division->id)>
                                {{ $division->name }} - {{ $division->name_bn }}
                            </option>
                            @endforeach
                        </select>

                        @error('division_code')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group col-md-3">
                        <label for="district_code">
                            District <span class="required">*</span>
                        </label>

                        <select id="district_code" name="district_code"
                            class="form-control @error('district_code') is-invalid @enderror" required
                            data-selected="{{ old('district_code', $birth->district_code) }}">
                            <option value="">Select District</option>

                            @foreach ($districts as $district)
                            <option value="{{ $district->id }}" @selected((string) old('district_code', $birth->
                                district_code) === (string) $district->id)>
                                {{ $district->name }} - {{ $district->name_bn }}
                            </option>
                            @endforeach
                        </select>

                        @error('district_code')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group col-md-3">
                        <label for="upazila_code">
                            Upazila <span class="required">*</span>
                        </label>

                        <select id="upazila_code" name="upazila_code"
                            class="form-control @error('upazila_code') is-invalid @enderror" required
                            data-selected="{{ old('upazila_code', $birth->upazila_code) }}">
                            <option value="">Select Upazila</option>

                            @foreach ($upazilas as $upazila)
                            <option value="{{ $upazila->id }}" @selected((string) old('upazila_code', $birth->
                                upazila_code) === (string) $upazila->id)>
                                {{ $upazila->name }} - {{ $upazila->name_bn }}
                            </option>
                            @endforeach
                        </select>

                        @error('upazila_code')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group col-md-3">
                        <label for="union_code">
                            Union <span class="required">*</span>
                        </label>

                        <select id="union_code" name="union_code"
                            class="form-control @error('union_code') is-invalid @enderror" required
                            data-selected="{{ old('union_code', $birth->union_code) }}">
                            <option value="">Select Union</option>

                            @foreach ($unions as $union)
                            <option value="{{ $union->id }}" @selected((string) old('union_code', $birth->union_code)
                                === (string) $union->id)>
                                {{ $union->name }} - {{ $union->name_bn }}
                            </option>
                            @endforeach
                        </select>

                        @error('union_code')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group col-md-4">
                        <label for="village">
                            Village <span class="required">*</span>
                        </label>

                        <input type="text" id="village" name="village" value="{{ old('village', $birth->village) }}"
                            class="form-control @error('village') is-invalid @enderror" maxlength="100" required>

                        @error('village')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group col-md-4">
                        <label for="village_bengali">Village in Bengali</label>

                        <input type="text" id="village_bengali" name="village_bengali"
                            value="{{ old('village_bengali', $birth->village_bengali) }}"
                            class="form-control @error('village_bengali') is-invalid @enderror" maxlength="100">

                        @error('village_bengali')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group col-md-4">
                        <label for="sector">
                            Sector <span class="required">*</span>
                        </label>

                        <input type="text" id="sector" name="sector" value="{{ old('sector', $birth->sector) }}"
                            class="form-control @error('sector') is-invalid @enderror" maxlength="100" required>

                        @error('sector')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Ward --}}
                    <div class="form-group col-md-4">
                        <label for="ward_select">Ward</label>

                        <select id="ward_select" class="form-control @error('ward') is-invalid @enderror" @if ($oldWard
                            && !$wardIsStandard) hidden @endif>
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
                            Select Ward 1–9 or choose Other / Manual Input.
                        </small>
                    </div>

                    <div class="form-group col-md-8">
                        <label for="address">Permanent Address</label>

                        <input type="text" id="address" name="address" value="{{ old('address', $birth->address) }}"
                            class="form-control @error('address') is-invalid @enderror" maxlength="255">

                        @error('address')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group col-md-6">
                        <label for="address_bengali">Permanent Address in Bengali</label>

                        <input type="text" id="address_bengali" name="address_bengali"
                            value="{{ old('address_bengali', $birth->address_bengali) }}"
                            class="form-control @error('address_bengali') is-invalid @enderror" maxlength="255">

                        @error('address_bengali')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group col-md-6">
                        <label for="hospital_name">Hospital / Place of Birth</label>

                        <input type="text" id="hospital_name" name="hospital_name"
                            value="{{ old('hospital_name', $birth->hospital_name) }}"
                            class="form-control @error('hospital_name') is-invalid @enderror" maxlength="150">

                        @error('hospital_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </div>
        </div>

        {{-- 4. Registration Information --}}
        <div class="card card-warning">
            <div class="card-header">
                <h3 class="card-title">
                    <span class="section-number">4</span>
                    Registration Information
                </h3>
            </div>

            <div class="card-body">
                <div class="form-row">

                    <div class="form-group col-md-6">
                        <label for="attendant_name">Birth Attendant</label>

                        <input type="text" id="attendant_name" name="attendant_name"
                            value="{{ old('attendant_name', $birth->attendant_name) }}"
                            class="form-control @error('attendant_name') is-invalid @enderror" maxlength="150">

                        @error('attendant_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group col-md-6">
                        <label for="registration_office">
                            Registration Office <span class="required">*</span>
                        </label>

                        <input type="text" id="registration_office" name="registration_office"
                            value="{{ old('registration_office', $birth->registration_office) }}"
                            class="form-control @error('registration_office') is-invalid @enderror" maxlength="150"
                            required>

                        @error('registration_office')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <div class="alert alert-info mb-0">
                    <i class="fas fa-info-circle mr-1"></i>
                    Birth Registration Number:
                    <strong>{{ $birth->birth_reg_no }}</strong>
                    <br>
                    <small>
                        The existing registration number, serial number and verification token will remain unchanged.
                    </small>
                </div>
            </div>
        </div>

        {{-- Form Actions --}}
        <div class="form-actions">
            <a href="{{ route('births.index') }}" class="btn btn-default">
                <i class="fas fa-times mr-1"></i>
                Cancel
            </a>

            <button type="submit" class="btn btn-primary" id="saveBirthButton">
                <i class="fas fa-save mr-1"></i>
                Update Birth Record
            </button>
        </div>

    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {

    const division = document.getElementById('division_code');
    const district = document.getElementById('district_code');
    const upazila = document.getElementById('upazila_code');
    const union = document.getElementById('union_code');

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

    // Location dropdown changes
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

    // Ward dropdown / manual input
    const wardSelect = document.getElementById('ward_select');
    const wardManual = document.getElementById('ward_manual');

    function showManualWard() {
        wardSelect.hidden = true;
        wardSelect.disabled = true;

        wardManual.hidden = false;
        wardManual.disabled = false;
        wardManual.focus();
    }

    function showWardDropdown() {
        wardSelect.hidden = false;
        wardSelect.disabled = false;

        wardManual.hidden = true;
        wardManual.disabled = true;
        wardManual.value = '';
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

    const wardBackButton = document.createElement('button');

    wardBackButton.type = 'button';
    wardBackButton.className = 'btn btn-sm btn-outline-secondary mt-2';
    wardBackButton.textContent = 'Choose Ward 1–9';
    wardBackButton.hidden = wardManual.hidden;

    wardManual.insertAdjacentElement('afterend', wardBackButton);

    wardBackButton.addEventListener('click', function() {
        showWardDropdown();
        wardSelect.value = '';
        wardBackButton.hidden = true;
    });

    wardSelect.addEventListener('change', function() {
        wardBackButton.hidden = this.value !== 'manual';
    });

    // Prevent duplicate form submission
    const form = document.getElementById('birthForm');
    const saveButton = document.getElementById('saveBirthButton');

    form.addEventListener('submit', function() {
        if (!form.checkValidity()) {
            return;
        }

        saveButton.disabled = true;
        saveButton.innerHTML =
            '<i class="fas fa-spinner fa-spin mr-1"></i> Updating...';
    });

});
</script>

@endsection