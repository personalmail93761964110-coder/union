@extends('layouts.admin')

@section('title', 'Character Certificates')
@section('page-title', 'চারিত্রিক সনদের তালিকা')

@section('content')

<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-user-check text-primary mr-1"></i>
            নিবন্ধিত চারিত্রিক সনদ
        </h3>

        <a href="{{ route('character-certificates.create') }}" class="btn btn-primary btn-sm float-right">
            <i class="fas fa-plus mr-1"></i> নতুন আবেদন
        </a>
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

        <form method="GET" action="{{ route('character-certificates.index') }}" class="form-inline mb-3">
            <label for="search" class="sr-only">Search</label>

            <input id="search" name="search" value="{{ request('search') }}" class="form-control form-control-sm mr-2"
                placeholder="নাম, সনদ নম্বর অথবা NID দিয়ে খুঁজুন">

            <button type="submit" class="btn btn-secondary btn-sm">
                <i class="fas fa-search mr-1"></i> Search
            </button>

            @if(request('search'))
            <a href="{{ route('character-certificates.index') }}" class="btn btn-link btn-sm">
                Clear
            </a>
            @endif
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>ক্রমিক</th>
                        <th>সনদ নম্বর</th>
                        <th>আবেদনকারী</th>
                        <th>পিতার নাম</th>
                        <th>NID</th>
                        <th>ইস্যুর তারিখ</th>
                        <th>স্ট্যাটাস</th>
                        <th>কার্যক্রম</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($certificates as $certificate)
                    <tr>
                        <td>{{ $certificates->firstItem() + $loop->index }}</td>

                        <td>{{ $certificate->certificate_no ?? '—' }}</td>

                        <td>
                            {{ $certificate->applicant_name_bn ?: $certificate->applicant_name }}
                        </td>

                        <td>
                            {{ $certificate->father_name_bn ?: ($certificate->father_name ?? '—') }}
                        </td>

                        <td>{{ $certificate->nid_number ?? '—' }}</td>

                        <td>
                            {{ $certificate->issue_date
                                ? \Illuminate\Support\Carbon::parse($certificate->issue_date)->format('d M Y')
                                : '—' }}
                        </td>

                        <td>
                            <span class="badge badge-success">
                                {{ ucfirst($certificate->status ?? 'registered') }}
                            </span>
                        </td>

                        <td>
                            <div class="d-flex flex-wrap" style="gap:5px;">

                                <a href="{{ route('character-certificates.certificate', $certificate->id) }}"
                                    class="btn btn-outline-primary btn-sm" target="_blank" rel="noopener" title="Print">
                                    <i class="fas fa-print"></i> Print
                                </a>

                                <a href="{{ route('character-certificates.download', $certificate->id) }}"
                                    class="btn btn-outline-success btn-sm" title="Download PDF">
                                    <i class="fas fa-download"></i> Download
                                </a>

                                <a href="{{ route('character-certificates.edit', $certificate->id) }}"
                                    class="btn btn-outline-warning btn-sm" title="Update">
                                    <i class="fas fa-edit"></i> Update
                                </a>

                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">
                            কোনো চারিত্রিক সনদ পাওয়া যায়নি।
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $certificates->appends(request()->query())->links() }}

    </div>
</div>

@endsection