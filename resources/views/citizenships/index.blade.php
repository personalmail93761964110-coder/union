@extends('layouts.admin')

@section('title', 'Citizenship Records')
@section('page-title', 'নাগরিকত্ব সনদের তালিকা')

@section('content')

<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-id-card text-primary mr-1"></i>
            নিবন্ধিত নাগরিকত্ব সনদ
        </h3>

        <a href="{{ route('citizenships.create') }}" class="btn btn-primary btn-sm float-right">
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

        <form method="GET" action="{{ route('citizenships.index') }}" class="form-inline mb-3">
            <label for="search" class="sr-only">Search</label>

            <input id="search" name="search" value="{{ request('search') }}" class="form-control form-control-sm mr-2"
                placeholder="নাম, সনদ নম্বর অথবা NID দিয়ে খুঁজুন">

            <button type="submit" class="btn btn-secondary btn-sm">
                <i class="fas fa-search mr-1"></i> Search
            </button>

            @if(request('search'))
            <a href="{{ route('citizenships.index') }}" class="btn btn-link btn-sm">
                Clear
            </a>
            @endif
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>ক্রমিক</th>
                        <th>আবেদনকারী</th>
                        <th>সনদ নম্বর</th>
                        <th>জন্ম তারিখ</th>
                        <th>পিতা / মাতা</th>
                        <th>মোবাইল</th>
                        <th>ইস্যুর তারিখ</th>
                        <th>কার্যক্রম</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($citizenships as $citizenship)
                    <tr>
                        <td>{{ $citizenships->firstItem() + $loop->index }}</td>

                        <td>
                            {{ $citizenship->applicant_name }}

                            @if($citizenship->applicant_name_bengali)
                            <br>
                            <span class="text-muted">
                                {{ $citizenship->applicant_name_bengali }}
                            </span>
                            @endif
                        </td>

                        <td>
                            {{ $citizenship->certificate_no ?? '—' }}
                        </td>

                        <td>
                            {{ $citizenship->dob
                                ? \Illuminate\Support\Carbon::parse($citizenship->dob)->format('d M Y')
                                : '—' }}
                        </td>

                        <td>
                            {{ $citizenship->father_name ?? '—' }}
                            <br>
                            <span class="text-muted">
                                {{ $citizenship->mother_name ?? '—' }}
                            </span>
                        </td>

                        <td>{{ $citizenship->mobile ?? '—' }}</td>

                        <td>
                            {{ $citizenship->issuance_date
                                ? \Illuminate\Support\Carbon::parse($citizenship->issuance_date)->format('d M Y')
                                : '—' }}
                        </td>

                        <td>
                            <div class="d-flex flex-wrap" style="gap:5px;">

                                <a href="{{ route('citizenships.certificate', $citizenship) }}" target="_blank"
                                    rel="noopener" class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-print"></i> Print
                                </a>

                                <a href="{{ route('citizenships.download', $citizenship) }}"
                                    class="btn btn-outline-success btn-sm">
                                    <i class="fas fa-download"></i> Download
                                </a>

                                <a href="{{ route('citizenships.edit', $citizenship) }}"
                                    class="btn btn-outline-warning btn-sm">
                                    <i class="fas fa-edit"></i> Update
                                </a>

                            </div>
                        </td>
                    </tr>

                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">
                            কোনো নাগরিকত্ব সনদ পাওয়া যায়নি।
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $citizenships->appends(request()->query())->links() }}

    </div>
</div>

@endsection