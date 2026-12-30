@extends('layouts.admin')

@section('title', 'Trade Licenses')
@section('page-title', 'ট্রেড লাইসেন্সের তালিকা')

@section('content')

<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-store text-primary mr-1"></i>
            নিবন্ধিত ট্রেড লাইসেন্স
        </h3>

        <a href="{{ route('trade-licenses.create') }}" class="btn btn-primary btn-sm float-right">
            <i class="fas fa-plus mr-1"></i> নতুন ট্রেড লাইসেন্স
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

        <form method="GET" action="{{ route('trade-licenses.index') }}" class="form-inline mb-3">
            <label for="search" class="sr-only">Search licenses</label>

            <input id="search" name="search" value="{{ request('search') }}" class="form-control form-control-sm mr-2"
                placeholder="লাইসেন্স, আবেদনকারী, ব্যবসা অথবা মোবাইল">

            <button type="submit" class="btn btn-secondary btn-sm">
                <i class="fas fa-search mr-1"></i> Search
            </button>

            @if(request('search'))
            <a href="{{ route('trade-licenses.index') }}" class="btn btn-link btn-sm">
                Clear
            </a>
            @endif
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>ক্রমিক</th>
                        <th>লাইসেন্স নম্বর</th>
                        <th>আবেদনকারী</th>
                        <th>ব্যবসার নাম</th>
                        <th>মোবাইল</th>
                        <th>ইস্যুর তারিখ</th>
                        <th>স্ট্যাটাস</th>
                        <th>কার্যক্রম</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($licenses as $license)
                    <tr>
                        <td>{{ $licenses->firstItem() + $loop->index }}</td>

                        <td>
                            <strong>{{ $license->license_no ?? '—' }}</strong>
                        </td>

                        <td>{{ $license->applicant_name }}</td>

                        <td>{{ $license->business_name ?? '—' }}</td>

                        <td>{{ $license->mobile ?? '—' }}</td>

                        <td>
                            {{ $license->issue_date
                                ? \Illuminate\Support\Carbon::parse($license->issue_date)->format('d/m/Y')
                                : '—' }}
                        </td>

                        <td>
                            <span class="badge badge-success">
                                {{ ucfirst($license->status ?? 'registered') }}
                            </span>
                        </td>

                        <td>
                            <div class="d-flex flex-wrap" style="gap:5px;">

                                <a href="{{ route('trade-licenses.certificate', $license->id) }}"
                                    class="btn btn-outline-primary btn-sm" target="_blank" rel="noopener">
                                    <i class="fas fa-print"></i> Print
                                </a>

                                <a href="{{ route('trade-licenses.download', $license->id) }}"
                                    class="btn btn-outline-success btn-sm">
                                    <i class="fas fa-download"></i> Download
                                </a>

                                <a href="{{ route('trade-licenses.edit', $license->id) }}"
                                    class="btn btn-outline-warning btn-sm">
                                    <i class="fas fa-edit"></i> Update
                                </a>

                            </div>
                        </td>
                    </tr>

                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">
                            কোনো ট্রেড লাইসেন্স পাওয়া যায়নি।
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $licenses->appends(request()->query())->links() }}

    </div>
</div>

@endsection