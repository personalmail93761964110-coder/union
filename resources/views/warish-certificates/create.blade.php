@extends('layouts.admin')

@section('title', 'Register Warish Certificate')
@section('page-title', 'ওয়ারিশ সনদ নিবন্ধন')

@section('content')

@php
$record = $warishCertificate ?? null;

$heirs = old('heirs', $record?->heirs ?? [
[
'name_bn' => '',
'name' => '',
'relationship_bn' => '',
'relationship' => '',
'age' => '',
'nid' => '',
'birth_reg_no' => '',
'marital_status' => '',
'living_status' => 'Living',
],
]);

$oldWard = old('ward', $record?->ward);

$wardIsStandard = $wards->contains(
fn ($item) => (string) $item->ward_number === (string) $oldWard
);
@endphp

<style>
.warish-form .card {
    border-radius: 6px;
    margin-bottom: 20px;
    box-shadow: 0 1px 4px rgba(0, 0, 0, .07);
}

.warish-form .card-header {
    padding: 13px 18px;
}

.warish-form .card-title {
    font-size: 16px;
    font-weight: 600;
    margin: 0;
}

.warish-form .card-body {
    padding: 22px;
}

.warish-form label {
    font-weight: 600;
    font-size: 13px;
    margin-bottom: 6px;
}

.warish-form label .required {
    color: #dc3545;
}

.warish-form .form-control {
    height: 39px;
    font-size: 14px;
    border-radius: 4px;
}

.warish-form textarea.form-control {
    height: auto;
}

.warish-form .form-group {
    margin-bottom: 18px;
}

.warish-form .section-note {
    font-size: 12px;
    color: #6c757d;
    margin-bottom: 18px;
}

.warish-form .invalid-feedback {
    display: block;
    font-size: 12px;
}

.warish-form .section-number {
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

.warish-form .form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    padding: 15px 0 25px;
}

.warish-form .heir-card {
    border: 1px solid #dee2e6;
    border-radius: 5px;
    padding: 18px;
    margin-bottom: 15px;
    background: #fafafa;
}

@media(max-width:576px) {
    .warish-form .card-body {
        padding: 15px;
    }

    .warish-form .form-actions {
        flex-direction: column-reverse;
    }

    .warish-form .form-actions .btn {
        width: 100%;
    }
}
</style>

<div class="warish-form">

    <form method="POST"
        action="{{ $record ? route('warish-certificates.update', $record) : route('warish-certificates.store') }}"
        id="warishForm">

        @csrf

        @if($record)
        @method('PUT')
        @endif

        @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Please correct the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        {{-- 1. Deceased Person --}}
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">
                    <span class="section-number">1</span>
                    মৃত ব্যক্তির তথ্য / Deceased Person Details
                </h3>
            </div>

            <div class="card-body">
                <p class="section-note">মৃত ব্যক্তির পরিচয় ও মৃত্যুর তথ্য প্রদান করুন।</p>

                <div class="form-row">

                    @foreach([
                    'deceased_name' => 'Name (English)',
                    'deceased_name_bn' => 'নাম (বাংলা)',
                    'deceased_father_name' => 'পিতা / স্বামীর নাম',
                    'deceased_mother_name' => 'মাতার নাম',
                    'deceased_spouse_name' => 'স্বামী / স্ত্রীর নাম',
                    'deceased_nid' => 'NID Number',
                    'deceased_birth_reg_no' => 'Birth Registration Number',
                    'deceased_death_reg_no' => 'Death Registration Number',
                    ] as $field => $label)

                    <div class="form-group col-md-6">
                        <label for="{{ $field }}">
                            {{ $label }}
                            @if($field === 'deceased_name')
                            <span class="required">*</span>
                            @endif
                        </label>

                        <input type="text" id="{{ $field }}" name="{{ $field }}"
                            value="{{ old($field, $record?->$field) }}"
                            class="form-control @error($field) is-invalid @enderror" @if($field==='deceased_name' )
                            required @endif>

                        @error($field)
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    @endforeach

                    <div class="form-group col-md-4">
                        <label for="death_date">মৃত্যুর তারিখ</label>
                        <input type="date" id="death_date" name="death_date" max="{{ now()->toDateString() }}"
                            value="{{ old('death_date', $record?->death_date?->format('Y-m-d')) }}"
                            class="form-control">
                    </div>

                    <div class="form-group col-md-4">
                        <label for="deceased_gender">লিঙ্গ</label>
                        <select id="deceased_gender" name="deceased_gender" class="form-control">
                            <option value="">Select</option>
                            @foreach(['Male'=>'পুরুষ','Female'=>'মহিলা','Other'=>'অন্যান্য'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('deceased_gender', $record?->deceased_gender) ===
                                $value)>
                                {{ $label }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group col-md-4">
                        <label for="deceased_religion">ধর্ম</label>
                        <select id="deceased_religion" name="deceased_religion" class="form-control">
                            <option value="">Select Religion</option>
                            @foreach(['Islam','Hinduism','Christianity','Buddhism','Other'] as $religion)
                            <option value="{{ $religion }}" @selected(old('deceased_religion', $record?->
                                deceased_religion) === $religion)>
                                {{ $religion }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                </div>
            </div>
        </div>

        {{-- 2. Applicant --}}
        <div class="card card-info">
            <div class="card-header">
                <h3 class="card-title">
                    <span class="section-number">2</span>
                    আবেদনকারীর তথ্য / Applicant Details
                </h3>
            </div>

            <div class="card-body">
                <div class="form-row">

                    @foreach([
                    'applicant_name' => 'Applicant Name (English)',
                    'applicant_name_bn' => 'আবেদনকারীর নাম (বাংলা)',
                    'applicant_father_name' => 'পিতার নাম',
                    'applicant_mother_name' => 'মাতার নাম',
                    'applicant_spouse_name' => 'স্বামী / স্ত্রীর নাম',
                    'applicant_nid' => 'NID Number',
                    'applicant_birth_reg_no' => 'Birth Registration Number',
                    'applicant_mobile' => 'Mobile Number',
                    'applicant_email' => 'Email Address',
                    ] as $field => $label)

                    <div class="form-group col-md-6">
                        <label for="{{ $field }}">
                            {{ $label }}
                            @if(in_array($field, ['applicant_name','applicant_mobile']))
                            <span class="required">*</span>
                            @endif
                        </label>

                        <input type="{{ $field === 'applicant_email' ? 'email' : 'text' }}" id="{{ $field }}"
                            name="{{ $field }}" value="{{ old($field, $record?->$field) }}"
                            class="form-control @error($field) is-invalid @enderror" @if(in_array($field,
                            ['applicant_name','applicant_mobile'])) required @endif>

                        @error($field)
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    @endforeach

                    <div class="form-group col-md-4">
                        <label for="applicant_dob">Date of Birth</label>
                        <input type="date" id="applicant_dob" name="applicant_dob" max="{{ now()->toDateString() }}"
                            value="{{ old('applicant_dob', $record?->applicant_dob?->format('Y-m-d')) }}"
                            class="form-control">
                    </div>

                    <div class="form-group col-md-4">
                        <label for="applicant_gender">Gender</label>
                        <select name="applicant_gender" id="applicant_gender" class="form-control">
                            <option value="">Select</option>
                            @foreach(['Male','Female','Other'] as $gender)
                            <option value="{{ $gender }}" @selected(old('applicant_gender', $record?->applicant_gender)
                                === $gender)>
                                {{ $gender }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group col-md-4">
                        <label for="applicant_marital_status">Marital Status</label>
                        <select name="applicant_marital_status" id="applicant_marital_status" class="form-control">
                            <option value="">Select</option>
                            @foreach(['Single','Married','Widowed','Divorced'] as $status)
                            <option value="{{ $status }}" @selected(old('applicant_marital_status', $record?->
                                applicant_marital_status) === $status)>
                                {{ $status }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                </div>
            </div>
        </div>

        {{-- 3. Address --}}
        <div class="card card-success">
            <div class="card-header">
                <h3 class="card-title">
                    <span class="section-number">3</span>
                    ঠিকানা / Address Details
                </h3>
            </div>

            <div class="card-body">
                <div class="form-row">

                    @foreach([
                    'division_code' => 'Division',
                    'district_code' => 'District',
                    'upazila_code' => 'Upazila',
                    'union_code' => 'Union',
                    ] as $field => $label)

                    <div class="form-group col-md-3">
                        <label for="{{ $field }}">
                            {{ $label }} <span class="required">*</span>
                        </label>

                        <select name="{{ $field }}" id="{{ $field }}" class="form-control" required
                            data-selected="{{ old($field, $record?->$field) }}">

                            <option value="">Select {{ $label }}</option>

                            @if($field === 'division_code')
                            @foreach($divisions as $item)
                            <option value="{{ $item->id }}" @selected((string)old($field, $record?->$field) ===
                                (string)$item->id)>
                                {{ $item->name }} - {{ $item->name_bn }}
                            </option>
                            @endforeach
                            @elseif($field === 'district_code')
                            @foreach($districts as $item)
                            <option value="{{ $item->id }}" @selected((string)old($field, $record?->$field) ===
                                (string)$item->id)>
                                {{ $item->name }} - {{ $item->name_bn }}
                            </option>
                            @endforeach
                            @elseif($field === 'upazila_code')
                            @foreach($upazilas as $item)
                            <option value="{{ $item->id }}" @selected((string)old($field, $record?->$field) ===
                                (string)$item->id)>
                                {{ $item->name }} - {{ $item->name_bn }}
                            </option>
                            @endforeach
                            @elseif($field === 'union_code')
                            @foreach($unions as $item)
                            <option value="{{ $item->id }}" @selected((string)old($field, $record?->$field) ===
                                (string)$item->id)>
                                {{ $item->name }} - {{ $item->name_bn }}
                            </option>
                            @endforeach
                            @endif

                        </select>

                        @error($field)
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    @endforeach

                    @foreach([
                    'village' => 'Village (English)',
                    'village_bn' => 'গ্রাম (বাংলা)',
                    'post_office' => 'Post Office',
                    'post_code' => 'Post Code',
                    'holding_no' => 'Holding Number',
                    'road_block_sector' => 'Road / Block / Sector',
                    ] as $field => $label)

                    <div class="form-group col-md-4">
                        <label for="{{ $field }}">{{ $label }}</label>
                        <input type="text" id="{{ $field }}" name="{{ $field }}"
                            value="{{ old($field, $record?->$field) }}" class="form-control">
                    </div>

                    @endforeach

                    <div class="form-group col-md-4">
                        <label for="ward_select">Ward</label>

                        <select id="ward_select" class="form-control" @if($oldWard && !$wardIsStandard) hidden disabled
                            @endif>

                            <option value="">Select Ward</option>

                            @foreach($wards as $item)
                            <option value="{{ $item->ward_number }}" @selected($wardIsStandard &&
                                (string)$oldWard===(string)$item->ward_number)>
                                Ward {{ $item->ward_number }}
                            </option>
                            @endforeach

                            <option value="manual">Other / Manual Input</option>
                        </select>

                        <input type="text" id="ward_manual" name="ward" value="{{ $oldWard }}" class="form-control"
                            placeholder="Enter Ward" @if($wardIsStandard || !$oldWard) hidden disabled @endif>
                    </div>

                    <div class="form-group col-md-6">
                        <label for="permanent_address">Permanent Address</label>
                        <textarea id="permanent_address" name="permanent_address" rows="2"
                            class="form-control">{{ old('permanent_address', $record?->permanent_address) }}</textarea>
                    </div>

                    <div class="form-group col-md-6">
                        <label for="current_address">Current Address</label>
                        <textarea id="current_address" name="current_address" rows="2"
                            class="form-control">{{ old('current_address', $record?->current_address) }}</textarea>
                    </div>

                </div>
            </div>
        </div>

        {{-- 4. Heirs --}}
        <div class="card card-warning">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title">
                    <span class="section-number">4</span>
                    ওয়ারিশগণের তালিকা / List of Heirs
                </h3>

                <button type="button" class="btn btn-sm btn-light" id="addHeir">
                    <i class="fas fa-plus mr-1"></i> Add Heir
                </button>
            </div>

            <div class="card-body">
                <p class="section-note">
                    সকল বৈধ ওয়ারিশের তথ্য যুক্ত করুন। কোনো ওয়ারিশ বাদ দেবেন না।
                </p>

                <div id="heirsContainer">

                    @foreach($heirs as $i => $heir)

                    <div class="heir-card">

                        <div class="d-flex justify-content-between mb-3">
                            <strong>ওয়ারিশ #{{ $i + 1 }}</strong>

                            <button type="button" class="btn btn-sm btn-danger remove-heir">
                                <i class="fas fa-trash"></i> Remove
                            </button>
                        </div>

                        <div class="form-row">

                            @foreach([
                            'name_bn' => 'নাম (বাংলা)',
                            'name' => 'Name (English)',
                            'relationship_bn' => 'সম্পর্ক (বাংলা)',
                            'relationship' => 'Relationship (English)',
                            'age' => 'Age',
                            'nid' => 'NID Number',
                            'birth_reg_no' => 'Birth Registration Number',
                            ] as $field => $label)

                            <div class="form-group col-md-4">
                                <label>
                                    {{ $label }}
                                    @if(in_array($field, ['name_bn','relationship_bn']))
                                    <span class="required">*</span>
                                    @endif
                                </label>

                                <input type="{{ $field === 'age' ? 'number' : 'text' }}"
                                    name="heirs[{{ $i }}][{{ $field }}]" value="{{ $heir[$field] ?? '' }}"
                                    class="form-control" @if(in_array($field, ['name_bn','relationship_bn'])) required
                                    @endif @if($field==='age' ) min="0" max="150" @endif>
                            </div>

                            @endforeach

                            <div class="form-group col-md-4">
                                <label>Marital Status</label>
                                <select name="heirs[{{ $i }}][marital_status]" class="form-control">
                                    <option value="">Select</option>
                                    @foreach(['Single','Married','Widowed','Divorced'] as $status)
                                    <option value="{{ $status }}" @selected(($heir['marital_status'] ?? '' )===$status)>
                                        {{ $status }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group col-md-4">
                                <label>Living Status <span class="required">*</span></label>
                                <select name="heirs[{{ $i }}][living_status]" class="form-control" required>
                                    <option value="Living" @selected(($heir['living_status'] ?? 'Living' )==='Living' )>
                                        Living
                                    </option>
                                    <option value="Deceased" @selected(($heir['living_status'] ?? '' )==='Deceased' )>
                                        Deceased
                                    </option>
                                </select>
                            </div>

                        </div>
                    </div>

                    @endforeach

                </div>
            </div>
        </div>

        {{-- 5. Certificate Information --}}
        <div class="card card-secondary">
            <div class="card-header">
                <h3 class="card-title">
                    <span class="section-number">5</span>
                    Certificate Information
                </h3>
            </div>

            <div class="card-body">
                <div class="form-row">

                    <div class="form-group col-md-4">
                        <label for="certificate_fee">Certificate Fee</label>
                        <input type="number" min="0" step="0.01" name="certificate_fee" id="certificate_fee"
                            value="{{ old('certificate_fee', $record?->certificate_fee ?? 0) }}" class="form-control">
                    </div>

                    <div class="form-group col-md-8">
                        <label for="remarks">Remarks</label>
                        <textarea name="remarks" id="remarks" rows="2"
                            class="form-control">{{ old('remarks', $record?->remarks) }}</textarea>
                    </div>

                </div>

                <div class="alert alert-info mb-0">
                    <i class="fas fa-info-circle mr-1"></i>
                    Certificate number and QR verification token will be generated automatically when the record is
                    saved.
                </div>
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ route('warish-certificates.index') }}" class="btn btn-default">
                <i class="fas fa-times mr-1"></i> Cancel
            </a>

            <button type="submit" class="btn btn-primary" id="saveWarishButton">
                <i class="fas fa-save mr-1"></i>
                {{ $record ? 'Update Warish Certificate' : 'Save Warish Certificate' }}
            </button>
        </div>

    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {

    // Heirs add/remove
    const container = document.getElementById('heirsContainer');
    const addButton = document.getElementById('addHeir');

    function renumberHeirs() {
        const cards = container.querySelectorAll('.heir-card');

        cards.forEach((card, index) => {
            card.querySelector('strong').textContent = 'ওয়ারিশ #' + (index + 1);

            card.querySelectorAll('[name]').forEach(input => {
                input.name = input.name.replace(/heirs\[\d+\]/, 'heirs[' + index + ']');
            });

            card.querySelector('.remove-heir').disabled = cards.length === 1;
        });
    }

    addButton.addEventListener('click', function() {
        const index = container.querySelectorAll('.heir-card').length;
        const card = document.createElement('div');

        card.className = 'heir-card';

        card.innerHTML = `
            <div class="d-flex justify-content-between mb-3">
                <strong>ওয়ারিশ #${index + 1}</strong>
                <button type="button" class="btn btn-sm btn-danger remove-heir">
                    <i class="fas fa-trash"></i> Remove
                </button>
            </div>

            <div class="form-row">
                <div class="form-group col-md-4">
                    <label>নাম (বাংলা) *</label>
                    <input name="heirs[${index}][name_bn]" class="form-control" required>
                </div>

                <div class="form-group col-md-4">
                    <label>Name (English)</label>
                    <input name="heirs[${index}][name]" class="form-control">
                </div>

                <div class="form-group col-md-4">
                    <label>সম্পর্ক (বাংলা) *</label>
                    <input name="heirs[${index}][relationship_bn]" class="form-control" required>
                </div>

                <div class="form-group col-md-4">
                    <label>Relationship (English)</label>
                    <input name="heirs[${index}][relationship]" class="form-control">
                </div>

                <div class="form-group col-md-4">
                    <label>Age</label>
                    <input type="number" min="0" max="150"
                        name="heirs[${index}][age]" class="form-control">
                </div>

                <div class="form-group col-md-4">
                    <label>NID Number</label>
                    <input name="heirs[${index}][nid]" class="form-control">
                </div>

                <div class="form-group col-md-4">
                    <label>Birth Registration Number</label>
                    <input name="heirs[${index}][birth_reg_no]" class="form-control">
                </div>

                <div class="form-group col-md-4">
                    <label>Marital Status</label>
                    <select name="heirs[${index}][marital_status]" class="form-control">
                        <option value="">Select</option>
                        <option value="Single">Single</option>
                        <option value="Married">Married</option>
                        <option value="Widowed">Widowed</option>
                        <option value="Divorced">Divorced</option>
                    </select>
                </div>

                <div class="form-group col-md-4">
                    <label>Living Status *</label>
                    <select name="heirs[${index}][living_status]"
                        class="form-control" required>
                        <option value="Living">Living</option>
                        <option value="Deceased">Deceased</option>
                    </select>
                </div>
            </div>
        `;

        container.appendChild(card);
        renumberHeirs();
    });

    container.addEventListener('click', function(event) {
        const button = event.target.closest('.remove-heir');

        if (button && container.querySelectorAll('.heir-card').length > 1) {
            button.closest('.heir-card').remove();
            renumberHeirs();
        }
    });

    renumberHeirs();

    // Location dropdowns
    const division = document.getElementById('division_code');
    const district = document.getElementById('district_code');
    const upazila = document.getElementById('upazila_code');
    const union = document.getElementById('union_code');

    async function loadLocations(url, select, placeholder, selected = '') {
        select.innerHTML = `<option value="">${placeholder}</option>`;

        if (!url) return;

        const response = await fetch(url, {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        });

        if (!response.ok) {
            throw new Error('Location loading failed');
        }

        const data = await response.json();

        data.forEach(item => {
            const option = document.createElement('option');
            option.value = item.id;
            option.textContent = item.name + ' - ' + (item.name_bn || '');
            option.selected = String(item.id) === String(selected);
            select.appendChild(option);
        });
    }

    async function restoreLocations() {
        try {
            const districtSelected = district.dataset.selected;
            const upazilaSelected = upazila.dataset.selected;
            const unionSelected = union.dataset.selected;

            if (division.value) {
                await loadLocations(
                    '/locations/districts/' + division.value,
                    district,
                    'Select District',
                    districtSelected
                );
            }

            if (district.value) {
                await loadLocations(
                    '/locations/upazilas/' + district.value,
                    upazila,
                    'Select Upazila',
                    upazilaSelected
                );
            }

            if (upazila.value) {
                await loadLocations(
                    '/locations/unions/' + upazila.value,
                    union,
                    'Select Union',
                    unionSelected
                );
            }
        } catch (error) {
            console.error(error);
        }
    }

    division.addEventListener('change', async function() {
        district.dataset.selected = '';
        upazila.dataset.selected = '';
        union.dataset.selected = '';

        await loadLocations(
            this.value ? '/locations/districts/' + this.value : '',
            district,
            'Select District'
        );

        await loadLocations('', upazila, 'Select Upazila');
        await loadLocations('', union, 'Select Union');
    });

    district.addEventListener('change', async function() {
        upazila.dataset.selected = '';
        union.dataset.selected = '';

        await loadLocations(
            this.value ? '/locations/upazilas/' + this.value : '',
            upazila,
            'Select Upazila'
        );

        await loadLocations('', union, 'Select Union');
    });

    upazila.addEventListener('change', async function() {
        union.dataset.selected = '';

        await loadLocations(
            this.value ? '/locations/unions/' + this.value : '',
            union,
            'Select Union'
        );
    });

    restoreLocations();

    // Ward manual input
    const wardSelect = document.getElementById('ward_select');
    const wardManual = document.getElementById('ward_manual');

    wardSelect.addEventListener('change', function() {
        if (this.value === 'manual') {
            this.hidden = true;
            this.disabled = true;

            wardManual.hidden = false;
            wardManual.disabled = false;
            wardManual.value = '';
            wardManual.focus();
        } else {
            wardManual.value = this.value;
        }
    });

    // Prevent duplicate submission
    document.getElementById('warishForm').addEventListener('submit', function() {
        if (!this.checkValidity()) return;

        const button = document.getElementById('saveWarishButton');
        button.disabled = true;
        button.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Saving...';
    });

});
</script>

@endsection