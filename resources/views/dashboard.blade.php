@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-lg-6 col-12">
        <div class="small-box bg-info">
            <div class="inner"><h3>{{ number_format($birthCount) }}</h3><p>Birth registrations</p></div>
            <div class="icon"><i class="fas fa-baby"></i></div>
            <a href="{{ route('births.index') }}" class="small-box-footer">Open birth register <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <div class="col-lg-6 col-12">
        <div class="small-box bg-danger">
            <div class="inner"><h3>{{ number_format($deathCount) }}</h3><p>Death registrations</p></div>
            <div class="icon"><i class="fas fa-book-dead"></i></div>
            <a href="{{ route('deaths.index') }}" class="small-box-footer">Open death register <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Recent births</h3><a href="{{ route('births.create') }}" class="btn btn-sm btn-primary float-right"><i class="fas fa-plus mr-1"></i>Register birth</a></div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover">
                    <thead><tr><th>Name</th><th>Date of birth</th><th>Registered by</th></tr></thead>
                    <tbody>
                    @forelse ($recentBirths as $birth)
                        <tr><td>{{ $birth->child_name }}</td><td>{{ $birth->dob->format('d M Y') }}</td><td>{{ $birth->registrar->name }}</td></tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-muted py-4">No birth registrations yet.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Recent deaths</h3><a href="{{ route('deaths.create') }}" class="btn btn-sm btn-danger float-right"><i class="fas fa-plus mr-1"></i>Register death</a></div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover">
                    <thead><tr><th>Name</th><th>Date of death</th><th>Registered by</th></tr></thead>
                    <tbody>
                    @forelse ($recentDeaths as $death)
                        <tr><td>{{ $death->deceased_name }}</td><td>{{ $death->dod->format('d M Y') }}</td><td>{{ $death->registrar->name }}</td></tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-muted py-4">No death registrations yet.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
