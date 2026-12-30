@extends('layouts.admin')

@section('title', 'Unmarried Certificates')
@section('page-title', 'অবিবাহিত সনদের তালিকা')

@section('content')

<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-file-alt text-primary mr-1"></i>
            নিবন্ধিত অবিবাহিত সনদ
        </h3>

        <a href="{{ route('unmarried-certificates.create') }}" class="btn btn-primary btn-sm float-right">
            <i class="fas fa-plus mr-1"></i> নতুন আবেদন
        </a>
    </div>

    <div class="card-body">

        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
        @endif

        <form method="GET" action="{{ route('unmarried-certificates.index') }}" class="form-inline mb-3">
            <label for="search" class="sr-only">Search</label>

            <input id="search" name="search" value="{{ request('search') }}" class="form-control form-control-sm mr-2"
                placeholder="নাম অথবা সনদ নম্বর দিয়ে খুঁজুন">

            <button type="submit" class="btn btn-secondary btn-sm">
                <i class="fas fa-search mr-1"></i> Search
            </button>

            @if(request('search'))
            <a href="{{ route('unmarried-certificates.index') }}" class="btn btn-link btn-sm">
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
                        <th>মাতার নাম</th>
                        <th>ইস্যুর তারিখ</th>
                        <th>ফি</th>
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
                            {{ $certificate->applicant_name_bn ?: $certificate->applicant_name }}
                        </td>

                        <td>
                            {{ $certificate->father_name_bn ?: $certificate->father_name }}
                        </td>

                        <td>
                            {{ $certificate->mother_name_bn ?: $certificate->mother_name }}
                        </td>

                        <td>
                            {{ $certificate->issue_date
                                ? \Illuminate\Support\Carbon::parse($certificate->issue_date)->format('d/m/Y')
                                : '—' }}
                        </td>

                        <td>
                            ৳{{ number_format((float) $certificate->certificate_fee, 2) }}
                        </td>

                        <td>
                            @if($certificate->status === 'registered')
                            <span class="badge badge-success">নিবন্ধিত</span>
                            @elseif($certificate->status === 'pending')
                            <span class="badge badge-warning">অপেক্ষমাণ</span>
                            @else
                            <span class="badge badge-secondary">
                                {{ ucfirst($certificate->status ?? 'Unknown') }}
                            </span>
                            @endif
                        </td>

                        <td>
                            <div class="d-flex flex-wrap" style="gap:5px;">

                                <a href="{{ route('unmarried-certificates.certificate', $certificate->id) }}"
                                    class="btn btn-outline-primary btn-sm" target="_blank" rel="noopener">
                                    <i class="fas fa-print"></i> Print
                                </a>

                                <a href="{{ route('unmarried-certificates.download', $certificate->id) }}"
                                    class="btn btn-outline-success btn-sm">
                                    <i class="fas fa-download"></i> Download
                                </a>

                                <a href="{{ route('unmarried-certificates.edit', $certificate->id) }}"
                                    class="btn btn-outline-warning btn-sm">
                                    <i class="fas fa-edit"></i> Update
                                </a>

                            </div>
                        </td>
                    </tr>

                    @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">
                            কোনো অবিবাহিত সনদ পাওয়া যায়নি।
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center flex-wrap mt-3">
            <small class="text-muted">
                মোট {{ $certificates->total() }} টি রেকর্ড
            </small>

            {{ $certificates->appends(request()->query())->links() }}
        </div>

    </div>
</div>

@endsection