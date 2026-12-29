@extends('layouts.admin')

@section('title', 'Warish Certificates')
@section('page-title', 'ওয়ারিশ সনদ তালিকা')

@section('content')

@if(session('status'))
<div class="alert alert-success alert-dismissible">
    {{ session('status') }}
    <button type="button" class="close" data-dismiss="alert">&times;</button>
</div>
@endif

<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">ওয়ারিশ সনদ তালিকা</h3>
        <div class="card-tools">
            <a href="{{ route('warish-certificates.create') }}" class="btn btn-light btn-sm">
                <i class="fas fa-plus mr-1"></i> নতুন ওয়ারিশ সনদ
            </a>
        </div>
    </div>

    <div class="card-body">

        <form method="GET" action="{{ route('warish-certificates.index') }}" class="mb-3">
            <div class="input-group">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                    placeholder="Search certificate no, deceased name, applicant or mobile">

                <div class="input-group-append">
                    <button class="btn btn-primary" type="submit">
                        <i class="fas fa-search"></i> Search
                    </button>
                </div>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>SL</th>
                        <th>Certificate No.</th>
                        <th>Deceased Name</th>
                        <th>Applicant Name</th>
                        <th>Mobile</th>
                        <th>Issue Date</th>
                        <th>Status</th>
                        <th width="190">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($certificates as $certificate)
                    <tr>
                        <td>{{ $certificates->firstItem() + $loop->index }}</td>
                        <td>{{ $certificate->certificate_no }}</td>
                        <td>{{ $certificate->deceased_name }}</td>
                        <td>{{ $certificate->applicant_name }}</td>
                        <td>{{ $certificate->applicant_mobile }}</td>
                        <td>{{ $certificate->issue_date?->format('d/m/Y') }}</td>
                        <td>
                            <span class="badge badge-success">
                                {{ ucfirst($certificate->status) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('warish-certificates.certificate', $certificate) }}"
                                class="btn btn-sm btn-info" title="Print">
                                <i class="fas fa-print"></i>
                            </a>

                            <a href="{{ route('warish-certificates.download', $certificate) }}"
                                class="btn btn-sm btn-success" title="Download">
                                <i class="fas fa-download"></i>
                            </a>

                            <a href="{{ route('warish-certificates.edit', $certificate) }}"
                                class="btn btn-sm btn-warning" title="Update">
                                <i class="fas fa-edit"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center">
                            No warish certificates found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $certificates->links() }}
    </div>
</div>
@endsection