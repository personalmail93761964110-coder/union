@extends('layouts.admin')

@section('title', 'Register death')
@section('page-title', 'Register a death')

@section('content')
<form method="POST" action="{{ route('deaths.store') }}">
    @csrf
    @if ($errors->any())
    <div class="alert alert-danger"><strong>Please correct the following:</strong>
        <ul class="mb-0 mt-2">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
    @endif
    <div class="card card-danger">
        <div class="card-header">
            <h3 class="card-title">Deceased details</h3>
        </div>
        <div class="card-body">
            <div class="form-row">
                <div class="form-group col-md-6"><label for="deceased_name">Full name *</label><input id="deceased_name"
                        name="deceased_name" value="{{ old('deceased_name') }}" class="form-control" required
                        maxlength="100"></div>
                <div class="form-group col-md-3"><label for="dod">Date of death *</label><input type="date" id="dod"
                        name="dod" value="{{ old('dod') }}" max="{{ now()->toDateString() }}" class="form-control"
                        required></div>
                <div class="form-group col-md-3"><label for="gender">Gender *</label><select id="gender" name="gender"
                        class="form-control" required>
                        <option value="">Select</option>@foreach (['Male', 'Female', 'Other'] as $gender)<option
                            value="{{ $gender }}" @selected(old('gender')===$gender)>{{ $gender }}</option>@endforeach
                    </select></div>
                <div class="form-group col-md-3"><label for="age">Age at death *</label><input type="number" id="age"
                        name="age" min="0" max="150" value="{{ old('age') }}" class="form-control" required></div>
                <div class="form-group col-md-9"><label for="cause_of_death">Cause of death *</label><textarea
                        id="cause_of_death" name="cause_of_death" rows="3" class="form-control"
                        required>{{ old('cause_of_death') }}</textarea></div>
                <div class="form-group col-md-6"><label for="family_contact">Family contact *</label><input
                        id="family_contact" name="family_contact" value="{{ old('family_contact') }}"
                        class="form-control" required maxlength="100"></div>
                <div class="form-group col-md-6"><label for="next_of_kin">Next of kin</label><input id="next_of_kin"
                        name="next_of_kin" value="{{ old('next_of_kin') }}" class="form-control" maxlength="100"></div>
                <div class="form-group col-md-6"><label for="village">Village *</label><input id="village"
                        name="village" value="{{ old('village') }}" class="form-control" required maxlength="100"></div>
                <div class="form-group col-md-6"><label for="sector">Sector *</label><input id="sector" name="sector"
                        value="{{ old('sector') }}" class="form-control" required maxlength="100"></div>
            </div>
        </div>
        <div class="card-footer text-right">
            <a href="{{ route('deaths.index') }}" class="btn btn-default">Cancel</a>
            <button type="submit" class="btn btn-danger"><i class="fas fa-save mr-1"></i>Save death record</button>
        </div>
    </div>
</form>
@endsection