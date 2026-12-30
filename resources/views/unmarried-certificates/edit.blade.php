@extends('layouts.admin')

@section('title', 'Edit Unmarried Certificate')
@section('page-title', 'অবিবাহিত সনদ সংশোধন')

@section('content')

@php
$oldWard = old('ward', $certificate->ward);

$wardIsStandard = $wards->contains(function ($item) use ($oldWard) {
return (string) $item->ward_number === (string) $oldWard;
});
@endphp

<style>
.unmarried-edit .card {
    border: 0;
    border-radius: 12px;
    margin-bottom: 22px;
    box-shadow: 0 3px 15px rgba(0, 0, 0, .06);
    overflow: hidden;
}

.unmarried-edit .card-header {
    padding: 15px 20px;
    font-weight: 600;
}

.unmarried-edit .card-body {
    padding: 22px;
}

.unmarried-edit label {
    font-weight: 600;
    font-size: 13px;
    color: #344054;
    margin-bottom: 7px;
}

.unmarried-edit .form-control {
    min-height: 42px;
    border-radius: 7px;
    border-color: #dce1e8;
    font-size: 14px;
}

.unmarried-edit textarea.form-control {
    min-height: 90px;
}

.unmarried-edit .section-number {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 30px;
    height: 30px;
    border-radius: 50%;
    background: #fff;
    color: #3c8dbc;
    margin-right: 9px;
    font-weight: 700;
}

.unmarried-edit .required {
    color: #dc3545;
}

.unmarried-edit .form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    flex-wrap: wrap;
}

.unmarried-edit .form-actions .btn {
    min-width: 130px;
    border-radius: 7px;
    padding: 10px 18px;
    font-weight: 600;
}

@media(max-width:767px) {
    .unmarried-edit .card-body {
        padding: 16px;
    }
}
</style>

<div class="container-fluid unmarried-edit">

    {{-- SUCCESS MESSAGE --}}
    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    {{-- VALIDATION ERRORS --}}
    @if($errors->any())
    <div class="alert alert-danger">
        <strong>অনুগ্রহ করে ভুলগুলো সংশোধন করুন:</strong>
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('unmarried-certificates.update', $certificate->id) }}" method="POST" id="unmarriedEditForm">
        @csrf
        @method('PUT')

        {{-- CERTIFICATE INFORMATION --}}
        <div class="card">
            <div class="card-header bg-dark text-white">
                <i class="fas fa-certificate"></i>
                সনদের পরিচিতি
            </div>

            <div class="card-body">
                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label>সনদ নম্বর</label>
                        <input type="text" class="form-control" value="{{ $certificate->certificate_no }}" readonly>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>ইস্যুর তারিখ</label>
                        <input type="text" class="form-control"
                            value="{{ $certificate->issue_date ? $certificate->issue_date->format('d/m/Y') : '' }}"
                            readonly>
                    </div>

                </div>
            </div>
        </div>

        {{-- SECTION 1 --}}
        <div class="card">
            <div class="card-header bg-primary text-white">
                <span class="section-number">১</span>
                আবেদনকারীর পরিচিতি
            </div>

            <div class="card-body">
                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label>আবেদনকারীর নাম (বাংলা)</label>
                        <input type="text" name="applicant_name_bn" class="form-control"
                            value="{{ old('applicant_name_bn', $certificate->applicant_name_bn) }}">
                        @error('applicant_name_bn')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>
                            Applicant Name (English)
                            <span class="required">*</span>
                        </label>
                        <input type="text" name="applicant_name" class="form-control"
                            value="{{ old('applicant_name', $certificate->applicant_name) }}" required>
                        @error('applicant_name')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>পিতার নাম (বাংলা)</label>
                        <input type="text" name="father_name_bn" class="form-control"
                            value="{{ old('father_name_bn', $certificate->father_name_bn) }}">
                        @error('father_name_bn')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>
                            Father's Name (English)
                            <span class="required">*</span>
                        </label>
                        <input type="text" name="father_name" class="form-control"
                            value="{{ old('father_name', $certificate->father_name) }}" required>
                        @error('father_name')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>মাতার নাম (বাংলা)</label>
                        <input type="text" name="mother_name_bn" class="form-control"
                            value="{{ old('mother_name_bn', $certificate->mother_name_bn) }}">
                        @error('mother_name_bn')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>
                            Mother's Name (English)
                            <span class="required">*</span>
                        </label>
                        <input type="text" name="mother_name" class="form-control"
                            value="{{ old('mother_name', $certificate->mother_name) }}" required>
                        @error('mother_name')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                </div>
            </div>
        </div>

        {{-- SECTION 2 --}}
        <div class="card">
            <div class="card-header bg-info text-white">
                <span class="section-number">২</span>
                ব্যক্তিগত তথ্য
            </div>

            <div class="card-body">
                <div class="row">

                    <div class="col-md-4 mb-3">
                        <label>জন্ম তারিখ</label>
                        <input type="date" name="dob" class="form-control"
                            value="{{ old('dob', $certificate->dob ? $certificate->dob->format('Y-m-d') : '') }}">
                        @error('dob')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label>লিঙ্গ</label>
                        <select name="gender" class="form-control">
                            <option value="">নির্বাচন করুন</option>
                            <option value="Male" @selected(old('gender', $certificate->gender) == 'Male')>পুরুষ</option>
                            <option value="Female" @selected(old('gender', $certificate->gender) == 'Female')>মহিলা
                            </option>
                            <option value="Other" @selected(old('gender', $certificate->gender) == 'Other')>অন্যান্য
                            </option>
                        </select>
                        @error('gender')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label>ধর্ম</label>
                        <select name="religion" class="form-control">
                            <option value="">নির্বাচন করুন</option>
                            <option value="Islam" @selected(old('religion', $certificate->religion) == 'Islam')>ইসলাম
                            </option>
                            <option value="Hinduism" @selected(old('religion', $certificate->religion) ==
                                'Hinduism')>হিন্দু</option>
                            <option value="Christianity" @selected(old('religion', $certificate->religion) ==
                                'Christianity')>খ্রিষ্টান</option>
                            <option value="Buddhism" @selected(old('religion', $certificate->religion) ==
                                'Buddhism')>বৌদ্ধ</option>
                            <option value="Other" @selected(old('religion', $certificate->religion) == 'Other')>অন্যান্য
                            </option>
                        </select>
                        @error('religion')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label>পেশা</label>
                        <input type="text" name="occupation" class="form-control"
                            value="{{ old('occupation', $certificate->occupation) }}">
                        @error('occupation')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label>জাতীয় পরিচয়পত্র নম্বর</label>
                        <input type="text" name="nid_number" class="form-control"
                            value="{{ old('nid_number', $certificate->nid_number) }}">
                        @error('nid_number')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label>জন্ম নিবন্ধন নম্বর</label>
                        <input type="text" name="birth_reg_no" class="form-control"
                            value="{{ old('birth_reg_no', $certificate->birth_reg_no) }}">
                        @error('birth_reg_no')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                </div>
            </div>
        </div>

        {{-- SECTION 3 --}}
        <div class="card">
            <div class="card-header bg-success text-white">
                <span class="section-number">৩</span>
                ঠিকানা ও স্থানীয় পরিচিতি
            </div>

            <div class="card-body">
                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label>বিভাগ</label>
                        <select name="division_code" id="division_code" class="form-control"
                            data-selected="{{ old('division_code', $certificate->division_code) }}">
                            <option value="">বিভাগ নির্বাচন করুন</option>
                            @foreach($divisions as $division)
                            <option value="{{ $division->id }}" @selected((string) old('division_code', $certificate->
                                division_code) === (string) $division->id)
                                >
                                {{ $division->name }}
                                {{ $division->name_bn ? ' - ' . $division->name_bn : '' }}
                            </option>
                            @endforeach
                        </select>
                        @error('division_code')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>জেলা</label>
                        <select name="district_code" id="district_code" class="form-control"
                            data-selected="{{ old('district_code', $certificate->district_code) }}">
                            <option value="">জেলা নির্বাচন করুন</option>
                        </select>
                        @error('district_code')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>উপজেলা</label>
                        <select name="upazila_code" id="upazila_code" class="form-control"
                            data-selected="{{ old('upazila_code', $certificate->upazila_code) }}">
                            <option value="">উপজেলা নির্বাচন করুন</option>
                        </select>
                        @error('upazila_code')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>ইউনিয়ন</label>
                        <select name="union_code" id="union_code" class="form-control"
                            data-selected="{{ old('union_code', $certificate->union_code) }}">
                            <option value="">ইউনিয়ন নির্বাচন করুন</option>
                        </select>
                        @error('union_code')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>ওয়ার্ড নম্বর</label>

                        <select id="wardSelect" class="form-control" @if ($oldWard && !$wardIsStandard) hidden @endif>
                            <option value="">ওয়ার্ড নির্বাচন করুন</option>

                            @foreach($wards as $item)
                            <option value="{{ $item->ward_number }}" @selected((string) $oldWard===(string) $item->
                                ward_number)
                                >
                                ওয়ার্ড {{ $item->ward_number }}
                                {{ $item->ward_number_bn ? ' - ' . $item->ward_number_bn : '' }}
                            </option>
                            @endforeach

                            <option value="manual">অন্যান্য / ম্যানুয়াল লিখুন</option>
                        </select>

                        <input type="text" name="ward" id="wardManual" class="form-control" value="{{ $oldWard }}"
                            placeholder="ওয়ার্ড নম্বর লিখুন" @if (!$oldWard || $wardIsStandard) hidden @endif>

                        <button type="button" id="wardBack" class="btn btn-sm btn-link px-0" @if (!$oldWard ||
                            $wardIsStandard) hidden @endif>
                            <i class="fas fa-arrow-left"></i>
                            তালিকা থেকে নির্বাচন করুন
                        </button>

                        @error('ward')
                        <small class="text-danger d-block">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>গ্রামের নাম (বাংলা)</label>
                        <input type="text" name="village_bn" class="form-control"
                            value="{{ old('village_bn', $certificate->village_bn) }}">
                        @error('village_bn')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Village Name (English)</label>
                        <input type="text" name="village" class="form-control"
                            value="{{ old('village', $certificate->village) }}">
                        @error('village')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                </div>
            </div>
        </div>

        {{-- SECTION 4 --}}
        <div class="card">
            <div class="card-header bg-warning">
                <span class="section-number">৪</span>
                বিস্তারিত ঠিকানা
            </div>

            <div class="card-body">
                <div class="row">

                    <div class="col-md-4 mb-3">
                        <label>হোল্ডিং নম্বর</label>
                        <input type="text" name="holding_no" class="form-control"
                            value="{{ old('holding_no', $certificate->holding_no) }}">
                        @error('holding_no')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label>ডাকঘর</label>
                        <input type="text" name="post_office" class="form-control"
                            value="{{ old('post_office', $certificate->post_office) }}">
                        @error('post_office')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label>পোস্ট কোড</label>
                        <input type="text" name="post_code" class="form-control"
                            value="{{ old('post_code', $certificate->post_code) }}">
                        @error('post_code')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>বর্তমান ঠিকানা</label>
                        <textarea name="present_address" class="form-control"
                            rows="3">{{ old('present_address', $certificate->present_address) }}</textarea>
                        @error('present_address')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>স্থায়ী ঠিকানা</label>
                        <textarea name="permanent_address" class="form-control"
                            rows="3">{{ old('permanent_address', $certificate->permanent_address) }}</textarea>
                        @error('permanent_address')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                </div>
            </div>
        </div>

        {{-- SECTION 5 --}}
        <div class="card">
            <div class="card-header bg-secondary text-white">
                <span class="section-number">৫</span>
                সনদের তথ্য
            </div>

            <div class="card-body">
                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label>সনদ গ্রহণের উদ্দেশ্য</label>
                        <textarea name="purpose" class="form-control"
                            rows="3">{{ old('purpose', $certificate->purpose) }}</textarea>
                        @error('purpose')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>মন্তব্য</label>
                        <textarea name="remarks" class="form-control"
                            rows="3">{{ old('remarks', $certificate->remarks) }}</textarea>
                        @error('remarks')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label>সনদ ফি (টাকা)</label>
                        <input type="number" name="certificate_fee" class="form-control"
                            value="{{ old('certificate_fee', $certificate->certificate_fee) }}" min="0" step="0.01">
                        @error('certificate_fee')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                </div>
            </div>
        </div>

        {{-- ACTION BUTTONS --}}
        <div class="card">
            <div class="card-body">
                <div class="form-actions">

                    <a href="{{ route('unmarried-certificates.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i>
                        ফিরে যান
                    </a>

                    <button type="submit" id="updateBtn" class="btn btn-success">
                        <i class="fas fa-save"></i>
                        তথ্য আপডেট করুন
                    </button>

                </div>
            </div>
        </div>

    </form>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {

    const division = document.getElementById('division_code');
    const district = document.getElementById('district_code');
    const upazila = document.getElementById('upazila_code');
    const union = document.getElementById('union_code');

    const wardSelect = document.getElementById('wardSelect');
    const wardManual = document.getElementById('wardManual');
    const wardBack = document.getElementById('wardBack');

    const form = document.getElementById('unmarriedEditForm');
    const updateBtn = document.getElementById('updateBtn');

    function resetSelect(select, placeholder) {
        select.innerHTML = '';

        const option = document.createElement('option');
        option.value = '';
        option.textContent = placeholder;

        select.appendChild(option);
    }

    async function loadOptions(url, select, placeholder, selectedValue = '') {
        resetSelect(select, 'লোড হচ্ছে...');

        try {
            const response = await fetch(url, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            if (!response.ok) {
                throw new Error('Location request failed');
            }

            const data = await response.json();

            resetSelect(select, placeholder);

            data.forEach(function(item) {
                const option = document.createElement('option');

                option.value = item.id;
                option.textContent = item.name_bn ?
                    item.name + ' - ' + item.name_bn :
                    item.name;

                if (String(item.id) === String(selectedValue)) {
                    option.selected = true;
                }

                select.appendChild(option);
            });

        } catch (error) {
            resetSelect(select, placeholder);
            console.error(error);
        }
    }

    division.addEventListener('change', async function() {
        resetSelect(district, 'জেলা নির্বাচন করুন');
        resetSelect(upazila, 'উপজেলা নির্বাচন করুন');
        resetSelect(union, 'ইউনিয়ন নির্বাচন করুন');

        if (this.value) {
            await loadOptions(
                '/locations/districts/' + this.value,
                district,
                'জেলা নির্বাচন করুন'
            );
        }
    });

    district.addEventListener('change', async function() {
        resetSelect(upazila, 'উপজেলা নির্বাচন করুন');
        resetSelect(union, 'ইউনিয়ন নির্বাচন করুন');

        if (this.value) {
            await loadOptions(
                '/locations/upazilas/' + this.value,
                upazila,
                'উপজেলা নির্বাচন করুন'
            );
        }
    });

    upazila.addEventListener('change', async function() {
        resetSelect(union, 'ইউনিয়ন নির্বাচন করুন');

        if (this.value) {
            await loadOptions(
                '/locations/unions/' + this.value,
                union,
                'ইউনিয়ন নির্বাচন করুন'
            );
        }
    });

    // Restore saved location values.
    async function restoreLocations() {
        const selectedDivision = division.dataset.selected;
        const selectedDistrict = district.dataset.selected;
        const selectedUpazila = upazila.dataset.selected;
        const selectedUnion = union.dataset.selected;

        if (selectedDivision) {
            division.value = selectedDivision;
        }

        if (selectedDivision) {
            await loadOptions(
                '/locations/districts/' + selectedDivision,
                district,
                'জেলা নির্বাচন করুন',
                selectedDistrict
            );
        }

        if (selectedDistrict) {
            await loadOptions(
                '/locations/upazilas/' + selectedDistrict,
                upazila,
                'উপজেলা নির্বাচন করুন',
                selectedUpazila
            );
        }

        if (selectedUpazila) {
            await loadOptions(
                '/locations/unions/' + selectedUpazila,
                union,
                'ইউনিয়ন নির্বাচন করুন',
                selectedUnion
            );
        }
    }

    restoreLocations();

    // Ward selection.
    wardSelect.addEventListener('change', function() {

        if (this.value === 'manual') {
            this.hidden = true;
            wardManual.hidden = false;
            wardBack.hidden = false;
            wardManual.value = '';
            wardManual.focus();
            return;
        }

        wardManual.value = this.value;
    });

    wardBack.addEventListener('click', function() {
        wardManual.hidden = true;
        wardManual.value = '';
        wardSelect.hidden = false;
        wardBack.hidden = true;
        wardSelect.value = '';
    });

    // Prevent duplicate submission.
    form.addEventListener('submit', function() {
        if (!form.checkValidity()) {
            return;
        }

        updateBtn.disabled = true;
        updateBtn.innerHTML =
            '<i class="fas fa-spinner fa-spin"></i> আপডেট হচ্ছে...';
    });

});
</script>
@endpush