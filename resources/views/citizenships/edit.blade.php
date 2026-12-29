@extends('layouts.admin')

@section('title', 'Update Citizenship Certificate')
@section('page-title', 'Update Citizenship Certificate')

@section('content')

<div class="container-fluid">

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Update Citizenship Information</h5>
        </div>

        <div class="card-body">

            @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Please correct the following errors:</strong>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <div class="alert alert-info">
                Certificate Number:
                <strong>{{ $citizenship->certificate_no }}</strong>
            </div>

            <form method="POST" action="{{ route('citizenships.update', $citizenship->id) }}">

                @csrf
                @method('PUT')

                <h5 class="mb-3">Applicant Information</h5>

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label>Applicant Name (English) *</label>
                        <input type="text" name="applicant_name" class="form-control" required
                            value="{{ old('applicant_name', $citizenship->applicant_name) }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Applicant Name (বাংলা)</label>
                        <input type="text" name="applicant_name_bengali" class="form-control"
                            value="{{ old('applicant_name_bengali', $citizenship->applicant_name_bengali) }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Father's Name (English)</label>
                        <input type="text" name="father_name" class="form-control"
                            value="{{ old('father_name', $citizenship->father_name) }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>পিতার নাম (বাংলা)</label>
                        <input type="text" name="father_name_bengali" class="form-control"
                            value="{{ old('father_name_bengali', $citizenship->father_name_bengali) }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Mother's Name (English)</label>
                        <input type="text" name="mother_name" class="form-control"
                            value="{{ old('mother_name', $citizenship->mother_name) }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>মাতার নাম (বাংলা)</label>
                        <input type="text" name="mother_name_bengali" class="form-control"
                            value="{{ old('mother_name_bengali', $citizenship->mother_name_bengali) }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Spouse Name (English)</label>
                        <input type="text" name="spouse_name" class="form-control"
                            value="{{ old('spouse_name', $citizenship->spouse_name) }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>স্বামী/স্ত্রীর নাম (বাংলা)</label>
                        <input type="text" name="spouse_name_bengali" class="form-control"
                            value="{{ old('spouse_name_bengali', $citizenship->spouse_name_bengali) }}">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label>Date of Birth</label>
                        <input type="date" name="dob" class="form-control"
                            value="{{ old('dob', $citizenship->dob?->format('Y-m-d')) }}">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label>Gender</label>
                        <select name="gender" class="form-control">
                            <option value="">Select Gender</option>
                            @foreach(['Male', 'Female', 'Other'] as $value)
                            <option value="{{ $value }}" @selected(old('gender', $citizenship->gender) == $value)>
                                {{ $value }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label>Marital Status</label>
                        <select name="marital_status" class="form-control">
                            <option value="">Select Status</option>
                            @foreach(['Single', 'Married', 'Divorced', 'Widowed'] as $value)
                            <option value="{{ $value }}" @selected(old('marital_status', $citizenship->marital_status)
                                == $value)>
                                {{ $value }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label>Religion</label>
                        <input type="text" name="religion" class="form-control"
                            value="{{ old('religion', $citizenship->religion) }}">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label>Occupation</label>
                        <input type="text" name="occupation" class="form-control"
                            value="{{ old('occupation', $citizenship->occupation) }}">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label>Nationality</label>
                        <input type="text" name="nationality" class="form-control"
                            value="{{ old('nationality', $citizenship->nationality) }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>NID Number</label>
                        <input type="text" name="nid_number" class="form-control"
                            value="{{ old('nid_number', $citizenship->nid_number) }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Birth Registration Number</label>
                        <input type="text" name="birth_reg_no" class="form-control"
                            value="{{ old('birth_reg_no', $citizenship->birth_reg_no) }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Mobile</label>
                        <input type="text" name="mobile" class="form-control"
                            value="{{ old('mobile', $citizenship->mobile) }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control"
                            value="{{ old('email', $citizenship->email) }}">
                    </div>

                </div>

                <hr>

                <h5 class="mb-3">Address Information</h5>

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label>Division *</label>
                        <select name="division_code" id="division_code" class="form-control" required>
                            <option value="">Select Division</option>
                            @foreach($divisions as $item)
                            <option value="{{ $item->id }}" @selected(old('division_code', $citizenship->division_code)
                                == $item->id)>
                                {{ $item->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>District *</label>
                        <select name="district_code" id="district_code" class="form-control" required>
                            <option value="">Select District</option>
                            @foreach($districts as $item)
                            <option value="{{ $item->id }}" @selected(old('district_code', $citizenship->district_code)
                                == $item->id)>
                                {{ $item->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Upazila *</label>
                        <select name="upazila_code" id="upazila_code" class="form-control" required>
                            <option value="">Select Upazila</option>
                            @foreach($upazilas as $item)
                            <option value="{{ $item->id }}" @selected(old('upazila_code', $citizenship->upazila_code) ==
                                $item->id)>
                                {{ $item->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Union *</label>
                        <select name="union_code" id="union_code" class="form-control" required>
                            <option value="">Select Union</option>
                            @foreach($unions as $item)
                            <option value="{{ $item->id }}" @selected(old('union_code', $citizenship->union_code) ==
                                $item->id)>
                                {{ $item->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label>Ward Number</label>
                        <input type="text" name="ward" class="form-control"
                            value="{{ old('ward', $citizenship->ward) }}">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label>Village (English)</label>
                        <input type="text" name="village" class="form-control"
                            value="{{ old('village', $citizenship->village) }}">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label>গ্রাম (বাংলা)</label>
                        <input type="text" name="village_bengali" class="form-control"
                            value="{{ old('village_bengali', $citizenship->village_bengali) }}">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label>Post Office</label>
                        <input type="text" name="post_office" class="form-control"
                            value="{{ old('post_office', $citizenship->post_office) }}">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label>Post Code</label>
                        <input type="text" name="post_code" class="form-control"
                            value="{{ old('post_code', $citizenship->post_code) }}">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label>Holding Number</label>
                        <input type="text" name="holding_no" class="form-control"
                            value="{{ old('holding_no', $citizenship->holding_no) }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Present Address</label>
                        <textarea name="present_address" class="form-control"
                            rows="3">{{ old('present_address', $citizenship->present_address) }}</textarea>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Permanent Address</label>
                        <textarea name="permanent_address" class="form-control"
                            rows="3">{{ old('permanent_address', $citizenship->permanent_address) }}</textarea>
                    </div>

                </div>

                <hr>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update
                    </button>

                    <a href="{{ route('citizenships.index') }}" class="btn btn-secondary">
                        Cancel
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function() {

    const division = document.getElementById('division_code');
    const district = document.getElementById('district_code');
    const upazila = document.getElementById('upazila_code');
    const union = document.getElementById('union_code');

    const districtUrl = @json(url('/locations/districts'));
    const upazilaUrl = @json(url('/locations/upazilas'));
    const unionUrl = @json(url('/locations/unions'));

    function loadOptions(select, url, placeholder) {
        select.innerHTML = `<option value="">${placeholder}</option>`;

        if (!url) return;

        fetch(url, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => {
                if (!response.ok) throw new Error('Unable to load locations');
                return response.json();
            })
            .then(result => {
                const items = Array.isArray(result) ?
                    result :
                    (result.data ?? []);

                items.forEach(item => {
                    const option = document.createElement('option');
                    option.value = item.id;
                    option.textContent = item.name;
                    select.appendChild(option);
                });
            })
            .catch(error => console.error(error));
    }

    division.addEventListener('change', function() {
        loadOptions(
            district,
            this.value ? `${districtUrl}/${this.value}` : null,
            'Select District'
        );

        upazila.innerHTML = '<option value="">Select Upazila</option>';
        union.innerHTML = '<option value="">Select Union</option>';
    });

    district.addEventListener('change', function() {
        loadOptions(
            upazila,
            this.value ? `${upazilaUrl}/${this.value}` : null,
            'Select Upazila'
        );

        union.innerHTML = '<option value="">Select Union</option>';
    });

    upazila.addEventListener('change', function() {
        loadOptions(
            union,
            this.value ? `${unionUrl}/${this.value}` : null,
            'Select Union'
        );
    });

});
</script>

@endsection