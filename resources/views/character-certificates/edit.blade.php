@extends('layouts.admin')

@section('title', 'Update Character Certificate')
@section('page-title', 'চারিত্রিক সনদ সংশোধন')

@section('content')

<form method="POST" action="{{ route('character-certificates.update', $characterCertificate->id) }}"
    id="characterCertificateForm">

    @csrf
    @method('PUT')

    @if ($errors->any())
    <div class="alert alert-danger">
        <strong>অনুগ্রহ করে নিচের ভুলগুলো সংশোধন করুন:</strong>
        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <style>
    .character-form .card {
        border-radius: 8px;
        margin-bottom: 20px;
    }

    .character-form .card-header {
        background: #f8fafc;
        font-weight: 600;
    }

    .character-form label {
        font-weight: 600;
        margin-bottom: 6px;
    }

    .character-form .form-control {
        border-radius: 5px;
    }

    .character-form .required {
        color: red;
    }
    </style>

    <div class="character-form">

        {{-- Applicant Information --}}
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-user"></i>
                    আবেদনকারীর তথ্য
                </h3>
            </div>

            <div class="card-body">
                <div class="row">

                    <div class="col-md-6 form-group">
                        <label>আবেদনকারীর নাম (English) <span class="required">*</span></label>
                        <input type="text" name="applicant_name" class="form-control"
                            value="{{ old('applicant_name', $characterCertificate->applicant_name) }}" required>
                    </div>

                    <div class="col-md-6 form-group">
                        <label>আবেদনকারীর নাম (বাংলা)</label>
                        <input type="text" name="applicant_name_bn" class="form-control"
                            value="{{ old('applicant_name_bn', $characterCertificate->applicant_name_bn) }}">
                    </div>

                    <div class="col-md-4 form-group">
                        <label>জন্ম তারিখ</label>
                        <input type="date" name="dob" class="form-control"
                            value="{{ old('dob', optional($characterCertificate->dob)->format('Y-m-d')) }}">
                    </div>

                    <div class="col-md-4 form-group">
                        <label>লিঙ্গ</label>
                        <select name="gender" class="form-control">
                            <option value="">নির্বাচন করুন</option>
                            <option value="male" @selected(old('gender', $characterCertificate->gender) == 'male')>পুরুষ
                            </option>
                            <option value="female" @selected(old('gender', $characterCertificate->gender) ==
                                'female')>মহিলা</option>
                            <option value="other" @selected(old('gender', $characterCertificate->gender) ==
                                'other')>অন্যান্য</option>
                        </select>
                    </div>

                    <div class="col-md-4 form-group">
                        <label>ধর্ম</label>
                        <input type="text" name="religion" class="form-control"
                            value="{{ old('religion', $characterCertificate->religion) }}">
                    </div>

                    <div class="col-md-6 form-group">
                        <label>বৈবাহিক অবস্থা</label>
                        <select name="marital_status" class="form-control">
                            <option value="">নির্বাচন করুন</option>
                            <option value="single" @selected(old('marital_status', $characterCertificate->
                                marital_status) == 'single')>অবিবাহিত</option>
                            <option value="married" @selected(old('marital_status', $characterCertificate->
                                marital_status) == 'married')>বিবাহিত</option>
                            <option value="divorced" @selected(old('marital_status', $characterCertificate->
                                marital_status) == 'divorced')>তালাকপ্রাপ্ত</option>
                            <option value="widowed" @selected(old('marital_status', $characterCertificate->
                                marital_status) == 'widowed')>বিধবা/বিপত্নীক</option>
                        </select>
                    </div>

                    <div class="col-md-6 form-group">
                        <label>পেশা</label>
                        <input type="text" name="occupation" class="form-control"
                            value="{{ old('occupation', $characterCertificate->occupation) }}">
                    </div>

                </div>
            </div>
        </div>

        {{-- Parents Information --}}
        <div class="card card-info">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-users"></i>
                    পিতা-মাতার তথ্য
                </h3>
            </div>

            <div class="card-body">
                <div class="row">

                    <div class="col-md-6 form-group">
                        <label>পিতার নাম (English)</label>
                        <input type="text" name="father_name" class="form-control"
                            value="{{ old('father_name', $characterCertificate->father_name) }}">
                    </div>

                    <div class="col-md-6 form-group">
                        <label>পিতার নাম (বাংলা)</label>
                        <input type="text" name="father_name_bn" class="form-control"
                            value="{{ old('father_name_bn', $characterCertificate->father_name_bn) }}">
                    </div>

                    <div class="col-md-6 form-group">
                        <label>মাতার নাম (English)</label>
                        <input type="text" name="mother_name" class="form-control"
                            value="{{ old('mother_name', $characterCertificate->mother_name) }}">
                    </div>

                    <div class="col-md-6 form-group">
                        <label>মাতার নাম (বাংলা)</label>
                        <input type="text" name="mother_name_bn" class="form-control"
                            value="{{ old('mother_name_bn', $characterCertificate->mother_name_bn) }}">
                    </div>

                </div>
            </div>
        </div>

        {{-- Identity Information --}}
        <div class="card card-info">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-id-card"></i>
                    পরিচয় সংক্রান্ত তথ্য
                </h3>
            </div>

            <div class="card-body">
                <div class="row">

                    <div class="col-md-6 form-group">
                        <label>জাতীয় পরিচয়পত্র নম্বর (NID)</label>
                        <input type="text" name="nid_number" class="form-control"
                            value="{{ old('nid_number', $characterCertificate->nid_number) }}">
                    </div>

                    <div class="col-md-6 form-group">
                        <label>জন্ম নিবন্ধন নম্বর</label>
                        <input type="text" name="birth_reg_no" class="form-control"
                            value="{{ old('birth_reg_no', $characterCertificate->birth_reg_no) }}">
                    </div>

                </div>
            </div>
        </div>

        {{-- Location Information --}}
        <div class="card card-success">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-map-marker-alt"></i>
                    ঠিকানা ও অবস্থান
                </h3>
            </div>

            <div class="card-body">
                <div class="row">

                    <div class="col-md-3 form-group">
                        <label>বিভাগ</label>
                        <select name="division_code" id="division" class="form-control">
                            <option value="">নির্বাচন করুন</option>
                            @foreach ($divisions as $item)
                            <option value="{{ $item->id }}" @selected((string) old('division_code',
                                $characterCertificate->division_code) === (string) $item->id)>
                                {{ $item->name_bn ?: $item->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3 form-group">
                        <label>জেলা</label>
                        <select name="district_code" id="district" class="form-control">
                            <option value="">নির্বাচন করুন</option>
                            @foreach ($districts as $item)
                            <option value="{{ $item->id }}" @selected((string) old('district_code',
                                $characterCertificate->district_code) === (string) $item->id)>
                                {{ $item->name_bn ?: $item->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3 form-group">
                        <label>উপজেলা</label>
                        <select name="upazila_code" id="upazila" class="form-control">
                            <option value="">নির্বাচন করুন</option>
                            @foreach ($upazilas as $item)
                            <option value="{{ $item->id }}" @selected((string) old('upazila_code',
                                $characterCertificate->upazila_code) === (string) $item->id)>
                                {{ $item->name_bn ?: $item->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3 form-group">
                        <label>ইউনিয়ন</label>
                        <select name="union_code" id="union" class="form-control">
                            <option value="">নির্বাচন করুন</option>
                            @foreach ($unions as $item)
                            <option value="{{ $item->id }}" @selected((string) old('union_code', $characterCertificate->
                                union_code) === (string) $item->id)>
                                {{ $item->name_bn ?: $item->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4 form-group">
                        <label>ওয়ার্ড</label>
                        <select name="ward" class="form-control">
                            <option value="">নির্বাচন করুন</option>
                            @foreach ($wards as $item)
                            <option value="{{ $item->ward_number }}" @selected((string) old('ward',
                                $characterCertificate->ward) === (string) $item->ward_number)>
                                {{ $item->ward_number }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4 form-group">
                        <label>গ্রাম (English)</label>
                        <input type="text" name="village" class="form-control"
                            value="{{ old('village', $characterCertificate->village) }}">
                    </div>

                    <div class="col-md-4 form-group">
                        <label>গ্রাম (বাংলা)</label>
                        <input type="text" name="village_bn" class="form-control"
                            value="{{ old('village_bn', $characterCertificate->village_bn) }}">
                    </div>

                    <div class="col-md-4 form-group">
                        <label>ডাকঘর</label>
                        <input type="text" name="post_office" class="form-control"
                            value="{{ old('post_office', $characterCertificate->post_office) }}">
                    </div>

                    <div class="col-md-4 form-group">
                        <label>পোস্ট কোড</label>
                        <input type="text" name="post_code" class="form-control"
                            value="{{ old('post_code', $characterCertificate->post_code) }}">
                    </div>

                    <div class="col-md-4 form-group">
                        <label>হোল্ডিং নম্বর</label>
                        <input type="text" name="holding_no" class="form-control"
                            value="{{ old('holding_no', $characterCertificate->holding_no) }}">
                    </div>

                    <div class="col-md-6 form-group">
                        <label>বর্তমান ঠিকানা</label>
                        <textarea name="present_address" class="form-control"
                            rows="3">{{ old('present_address', $characterCertificate->present_address) }}</textarea>
                    </div>

                    <div class="col-md-6 form-group">
                        <label>স্থায়ী ঠিকানা</label>
                        <textarea name="permanent_address" class="form-control"
                            rows="3">{{ old('permanent_address', $characterCertificate->permanent_address) }}</textarea>
                    </div>

                </div>
            </div>
        </div>

        {{-- Certificate Information --}}
        <div class="card card-warning">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-certificate"></i>
                    সনদের তথ্য
                </h3>
            </div>

            <div class="card-body">
                <div class="row">

                    <div class="col-md-6 form-group">
                        <label>সনদ গ্রহণের উদ্দেশ্য</label>
                        <textarea name="purpose" class="form-control"
                            rows="3">{{ old('purpose', $characterCertificate->purpose) }}</textarea>
                    </div>

                    <div class="col-md-6 form-group">
                        <label>মন্তব্য</label>
                        <textarea name="remarks" class="form-control"
                            rows="3">{{ old('remarks', $characterCertificate->remarks) }}</textarea>
                    </div>

                    <div class="col-md-4 form-group">
                        <label>সনদ ফি</label>
                        <input type="number" step="0.01" min="0" name="certificate_fee" class="form-control"
                            value="{{ old('certificate_fee', $characterCertificate->certificate_fee) }}">
                    </div>

                </div>
            </div>
        </div>

        <div class="mb-4">
            <button type="submit" class="btn btn-success">
                <i class="fas fa-save"></i>
                Update Certificate
            </button>

            <a href="{{ route('character-certificates.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i>
                Back
            </a>
        </div>

    </div>
</form>

@endsection