@extends('layouts.admin')

@section('title', 'Trade Licenses')
@section('page-title', 'Trade License Register')

@section('content')

<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-store mr-1"></i>
            Trade License List
        </h3>

        <div class="card-tools">
            <a href="{{ route('trade-licenses.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> New Trade License
            </a>
        </div>
    </div>

    <div class="card-body">

        @if(session('status'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('status') }}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
        @endif

        <form method="GET" action="{{ route('trade-licenses.index') }}" class="mb-3">

            <div class="input-group">
                <input type="text" name="search" class="form-control" value="{{ $search }}"
                    placeholder="Search license, applicant, business or mobile">

                <div class="input-group-append">
                    <button class="btn btn-primary" type="submit">
                        <i class="fas fa-search"></i> Search
                    </button>

                    <a href="{{ route('trade-licenses.index') }}" class="btn btn-secondary">
                        Reset
                    </a>
                </div>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover">
                <thead>
                    <tr>
                        <th width="50">SL</th>
                        <th>License No.</th>
                        <th>Applicant Name</th>
                        <th>Business Name</th>
                        <th>Mobile</th>
                        <th>Issue Date</th>
                        <th>Status</th>
                        <th width="190">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($licenses as $license)
                    <tr>
                        <td>
                            {{ $licenses->firstItem() + $loop->index }}
                        </td>

                        <td>
                            <strong>{{ $license->license_no }}</strong>
                        </td>

                        <td>{{ $license->applicant_name }}</td>

                        <td>{{ $license->business_name }}</td>

                        <td>{{ $license->mobile }}</td>

                        <td>
                            {{ $license->issue_date?->format('d/m/Y') ?? '-' }}
                        </td>

                        <td>
                            <span class="badge badge-success">
                                {{ ucfirst($license->status) }}
                            </span>
                        </td>

                        <td>
                            <a href="{{ route('trade-licenses.certificate', $license->id) }}"
                                class="btn btn-info btn-xs" target="_blank" title="Print">
                                <i class="fas fa-print"></i>
                            </a>

                            <a href="{{ route('trade-licenses.download', $license->id) }}"
                                class="btn btn-success btn-xs" title="Download PDF">
                                <i class="fas fa-download"></i>
                            </a>

                            <a href="{{ route('trade-licenses.edit', $license->id) }}" class="btn btn-warning btn-xs"
                                title="Update">
                                <i class="fas fa-edit"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-4">
                            <i class="fas fa-folder-open fa-2x text-muted mb-2"></i>
                            <p class="mb-0">No trade license records found.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $licenses->links() }}
        </div>

    </div>
</div>

@endsection