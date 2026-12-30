@extends('layouts.admin')

@section('title', 'Warish Certificates')
@section('page-title', 'ওয়ারিশ সনদের তালিকা')

@section('content')

<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-users text-primary mr-1"></i>
            নিবন্ধিত ওয়ারিশ সনদ
        </h3>

        <a href="{{ route('warish-certificates.create') }}" class="btn btn-primary btn-sm float-right">
            <i class="fas fa-plus mr-1"></i> নতুন ওয়ারিশ সনদ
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

        <form method="GET" action="{{ route('warish-certificates.index') }}" class="form-inline mb-3">
            <label for="search" class="sr-only">Search</label>

            <input id="search" name="search" value="{{ request('search') }}" class="form-control form-control-sm mr-2"
                placeholder="সনদ নম্বর, মৃত ব্যক্তি অথবা আবেদনকারীর নাম">

            <button type="submit" class="btn btn-secondary btn-sm">
                <i class="fas fa-search mr-1"></i> Search
            </button>

            @if(request('search'))
            <a href="{{ route('warish-certificates.index') }}" class="btn btn-link btn-sm">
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
                        <th>মৃত ব্যক্তির নাম</th>
                        <th>আবেদনকারীর নাম</th>
                        <th>মোবাইল</th>
                        <th>ইস্যুর তারিখ</th>
                        <th>স্ট্যাটাস</th>
                        <th>কার্যক্রম</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($certificates as $certificate)
                    <tr>
                        <td>{{ $certificates->firstItem() + $loop->index }}</td>

                        <td>
                            <strong>{{ $certificate->certificate_no ?? '—' }}</strong>
                        </td>

                        <td>
                            {{ $certificate->deceased_name_bn ?: $certificate->deceased_name }}
                        </td>

                        <td>
                            {{ $certificate->applicant_name_bn ?: $certificate->applicant_name }}
                        </td>

                        <td>{{ $certificate->applicant_mobile ?? '—' }}</td>

                        <td>
                            {{ $certificate->issue_date
                                ? \Illuminate\Support\Carbon::parse($certificate->issue_date)->format('d/m/Y')
                                : '—' }}
                        </td>

                        <td>
                            <span class="badge badge-success">
                                {{ ucfirst($certificate->status ?? 'registered') }}
                            </span>
                        </td>

                        <td>
                            <div class="d-flex flex-wrap" style="gap:5px;">

                                <a href="{{ route('warish-certificates.certificate', $certificate) }}"
                                    class="btn btn-outline-primary btn-sm" target="_blank" rel="noopener">
                                    <i class="fas fa-print"></i> Print
                                </a>

                                <a href="{{ route('warish-certificates.download', $certificate) }}"
                                    class="btn btn-outline-success btn-sm">
                                    <i class="fas fa-download"></i> Download
                                </a>

                                <a href="{{ route('warish-certificates.edit', $certificate) }}"
                                    class="btn btn-outline-warning btn-sm">
                                    <i class="fas fa-edit"></i> Update
                                </a>

                            </div>
                        </td>
                    </tr>

                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">
                            কোনো ওয়ারিশ সনদ পাওয়া যায়নি।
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