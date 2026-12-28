@extends('layouts.admin')

@section('title', 'Death records')
@section('page-title', 'Death records')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Registered deaths</h3>
        <a href="{{ route('deaths.create') }}" class="btn btn-danger btn-sm float-right"><i class="fas fa-plus mr-1"></i>Register death</a>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('deaths.index') }}" class="form-inline mb-3">
            <label for="search" class="sr-only">Search deaths</label>
            <input id="search" name="search" value="{{ $search }}" class="form-control form-control-sm mr-2" placeholder="Name, contact, or village">
            <button type="submit" class="btn btn-secondary btn-sm"><i class="fas fa-search mr-1"></i>Search</button>
            @if ($search !== '')<a href="{{ route('deaths.index') }}" class="btn btn-link btn-sm">Clear</a>@endif
        </form>
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead><tr><th>Deceased</th><th>Date of death</th><th>Gender / age</th><th>Village / sector</th><th>Family contact</th><th>Registered by</th><th>Record</th></tr></thead>
                <tbody>
                @forelse ($deaths as $death)
                    <tr>
                        <td>{{ $death->deceased_name }}</td><td>{{ $death->dod->format('d M Y') }}</td>
                        <td>{{ $death->gender }} / {{ $death->age }}</td><td>{{ $death->village }} / {{ $death->sector }}</td>
                        <td>{{ $death->family_contact }}</td><td>{{ $death->registrar->name }}</td>
                        <td><a href="{{ route('deaths.certificate', $death) }}" class="btn btn-outline-secondary btn-sm" target="_blank" rel="noopener"><i class="fas fa-print mr-1"></i>Print</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">No matching death records found.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        {{ $deaths->links() }}
    </div>
</div>
@endsection
