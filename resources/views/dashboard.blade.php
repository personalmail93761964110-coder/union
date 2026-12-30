@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

{{-- Registration Statistics --}}
<div class="row">

    <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>{{ number_format($birthCount ?? 0) }}</h3>
                <p>Birth Registrations</p>
            </div>
            <div class="icon">
                <i class="fas fa-baby"></i>
            </div>
            <a href="{{ route('births.index') }}" class="small-box-footer">
                Open Birth Register <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
            <div class="inner">
                <h3>{{ number_format($deathCount ?? 0) }}</h3>
                <p>Death Registrations</p>
            </div>
            <div class="icon">
                <i class="fas fa-book-dead"></i>
            </div>
            <a href="{{ route('deaths.index') }}" class="small-box-footer">
                Open Death Register <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>{{ number_format($tradeLicenseCount ?? 0) }}</h3>
                <p>Trade Licenses</p>
            </div>
            <div class="icon">
                <i class="fas fa-store"></i>
            </div>
            <a href="{{ route('trade-licenses.index') }}" class="small-box-footer">
                Open Trade Licenses <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>{{ number_format($warishCount ?? 0) }}</h3>
                <p>Warish Certificates</p>
            </div>
            <div class="icon">
                <i class="fas fa-users"></i>
            </div>
            <a href="{{ route('warish-certificates.index') }}" class="small-box-footer">
                Open Warish Register <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

</div>


{{-- Certificate Statistics --}}
<div class="row">

    <div class="col-lg-4 col-6">
        <div class="small-box bg-primary">
            <div class="inner">
                <h3>{{ number_format($citizenshipCount ?? 0) }}</h3>
                <p>Citizenship Certificates</p>
            </div>
            <div class="icon">
                <i class="fas fa-id-card"></i>
            </div>
            <a href="{{ route('citizenships.index') }}" class="small-box-footer">
                Open Citizenship <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-4 col-6">
        <div class="small-box bg-secondary">
            <div class="inner">
                <h3>{{ number_format($characterCount ?? 0) }}</h3>
                <p>Character Certificates</p>
            </div>
            <div class="icon">
                <i class="fas fa-user-check"></i>
            </div>
            <a href="{{ route('character-certificates.index') }}" class="small-box-footer">
                Open Character Register <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-4 col-6">
        <div class="small-box bg-dark">
            <div class="inner">
                <h3>{{ number_format($unmarriedCount ?? 0) }}</h3>
                <p>Unmarried Certificates</p>
            </div>
            <div class="icon">
                <i class="fas fa-user"></i>
            </div>
            <a href="{{ route('unmarried-certificates.index') }}" class="small-box-footer">
                Open Unmarried Register <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

</div>


{{-- Quick Actions --}}
<div class="card card-outline card-primary">

    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-bolt mr-1"></i>
            Quick Actions
        </h3>
    </div>

    <div class="card-body">

        <div class="row">

            <div class="col-md-3 col-6 mb-2">
                <a href="{{ route('births.create') }}" class="btn btn-outline-info btn-block">
                    <i class="fas fa-baby mr-1"></i>
                    Register Birth
                </a>
            </div>

            <div class="col-md-3 col-6 mb-2">
                <a href="{{ route('deaths.create') }}" class="btn btn-outline-danger btn-block">
                    <i class="fas fa-book-dead mr-1"></i>
                    Register Death
                </a>
            </div>

            <div class="col-md-3 col-6 mb-2">
                <a href="{{ route('trade-licenses.create') }}" class="btn btn-outline-success btn-block">
                    <i class="fas fa-store mr-1"></i>
                    Trade License
                </a>
            </div>

            <div class="col-md-3 col-6 mb-2">
                <a href="{{ route('unmarried-certificates.create') }}" class="btn btn-outline-secondary btn-block">
                    <i class="fas fa-file-alt mr-1"></i>
                    Unmarried Certificate
                </a>
            </div>

        </div>

    </div>

</div>


{{-- Recent Registrations --}}
<div class="row">

    {{-- Recent Births --}}
    <div class="col-lg-6">

        <div class="card card-outline card-info">

            <div class="card-header">

                <h3 class="card-title">
                    <i class="fas fa-baby mr-1"></i>
                    Recent Births
                </h3>

                <div class="card-tools">
                    <a href="{{ route('births.index') }}" class="btn btn-sm btn-info">
                        View All
                    </a>
                </div>

            </div>

            <div class="card-body table-responsive p-0">

                <table class="table table-hover table-striped">

                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Date of Birth</th>
                            <th>Registered By</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($recentBirths ?? [] as $birth)

                        <tr>

                            <td>
                                {{ $birth->child_name ?? '—' }}
                            </td>

                            <td>
                                {{ $birth->dob
                                    ? \Illuminate\Support\Carbon::parse($birth->dob)->format('d M Y')
                                    : '—' }}
                            </td>

                            <td>
                                {{ $birth->registrar?->name ?? '—' }}
                            </td>

                        </tr>

                        @empty

                        <tr>
                            <td colspan="3" class="text-center text-muted py-4">
                                No birth registrations yet.
                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>


    {{-- Recent Deaths --}}
    <div class="col-lg-6">

        <div class="card card-outline card-danger">

            <div class="card-header">

                <h3 class="card-title">
                    <i class="fas fa-book-dead mr-1"></i>
                    Recent Deaths
                </h3>

                <div class="card-tools">
                    <a href="{{ route('deaths.index') }}" class="btn btn-sm btn-danger">
                        View All
                    </a>
                </div>

            </div>

            <div class="card-body table-responsive p-0">

                <table class="table table-hover table-striped">

                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Date of Death</th>
                            <th>Registered By</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($recentDeaths ?? [] as $death)

                        <tr>

                            <td>
                                {{ $death->deceased_name ?? '—' }}
                            </td>

                            <td>
                                {{ $death->dod
                                    ? \Illuminate\Support\Carbon::parse($death->dod)->format('d M Y')
                                    : '—' }}
                            </td>

                            <td>
                                {{ $death->registrar?->name ?? '—' }}
                            </td>

                        </tr>

                        @empty

                        <tr>
                            <td colspan="3" class="text-center text-muted py-4">
                                No death registrations yet.
                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection