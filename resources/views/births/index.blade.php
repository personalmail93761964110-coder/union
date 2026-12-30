@extends('layouts.admin')

@section('title', 'Birth Records')
@section('page-title', 'জন্ম নিবন্ধনের তালিকা')

@section('content')

<div class="card">

    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-baby text-primary mr-1"></i>
            Registered Birth Records
        </h3>

        <a href="{{ route('births.create') }}" class="btn btn-primary btn-sm float-right">
            <i class="fas fa-plus mr-1"></i>
            নতুন জন্ম নিবন্ধন
        </a>
    </div>

    <div class="card-body">

        {{-- SEARCH --}}
        <form method="GET" action="{{ route('births.index') }}" class="form-inline mb-3">

            <label for="search" class="sr-only">Search births</label>

            <input id="search" name="search" value="{{ $search ?? request('search') }}"
                class="form-control form-control-sm mr-2" placeholder="নাম, জন্ম নিবন্ধন নম্বর অথবা পিতা-মাতার নাম">

            <button type="submit" class="btn btn-secondary btn-sm">
                <i class="fas fa-search mr-1"></i>
                Search
            </button>

            @if(($search ?? request('search', '')) !== '')
            <a href="{{ route('births.index') }}" class="btn btn-link btn-sm">
                Clear
            </a>
            @endif

        </form>

        {{-- BIRTH RECORDS TABLE --}}
        <div class="table-responsive">

            <table class="table table-bordered table-hover">

                <thead>
                    <tr>
                        <th width="50">SL</th>
                        <th>শিশুর নাম</th>
                        <th>জন্ম নিবন্ধন নম্বর</th>
                        <th>জন্ম তারিখ</th>
                        <th>লিঙ্গ</th>
                        <th>মাতা / পিতার নাম</th>
                        <th>নিবন্ধনকারী</th>
                        <th width="240">কার্যক্রম</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($births as $birth)

                    <tr>

                        <td>
                            {{ $births->firstItem() + $loop->index }}
                        </td>

                        <td>
                            <strong>{{ $birth->child_name ?? '—' }}</strong>
                        </td>

                        <td>
                            {{ $birth->birth_reg_no ?? '—' }}
                        </td>

                        <td>
                            {{ $birth->dob
                                ? \Illuminate\Support\Carbon::parse($birth->dob)->format('d M Y')
                                : '—' }}
                        </td>

                        <td>
                            {{ $birth->gender ?? '—' }}
                        </td>

                        <td>
                            {{ $birth->mother_name ?? '—' }}

                            <br>

                            <span class="text-muted">
                                {{ $birth->father_name ?? '—' }}
                            </span>
                        </td>

                        <td>
                            {{ $birth->registrar?->name ?? '—' }}
                        </td>

                        <td>

                            <div class="d-flex flex-wrap" style="gap:5px;">

                                {{-- PRINT --}}
                                <a href="{{ route('births.certificate', $birth) }}"
                                    class="btn btn-outline-primary btn-sm" target="_blank" rel="noopener"
                                    title="Print Certificate">
                                    <i class="fas fa-print"></i>
                                    Print
                                </a>

                                {{-- DOWNLOAD PDF --}}
                                <a href="{{ route('births.download', $birth->id) }}"
                                    class="btn btn-outline-success btn-sm" title="Download PDF">
                                    <i class="fas fa-download"></i>
                                    Download
                                </a>

                                {{-- UPDATE --}}
                                <a href="{{ route('births.edit', $birth) }}" class="btn btn-outline-warning btn-sm"
                                    title="Update Birth Record">
                                    <i class="fas fa-edit"></i>
                                    Update
                                </a>

                            </div>

                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="8" class="text-center text-muted py-5">

                            <i class="fas fa-folder-open fa-3x mb-3"></i>

                            <h5>No matching birth records found.</h5>

                            <a href="{{ route('births.create') }}" class="btn btn-primary btn-sm mt-2">
                                <i class="fas fa-plus"></i>
                                Register New Birth
                            </a>

                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        <div class="d-flex justify-content-between align-items-center flex-wrap mt-3">

            <small class="text-muted">
                মোট {{ $births->total() }} টি জন্ম নিবন্ধন
            </small>

            {{ $births->appends(request()->query())->links() }}

        </div>

    </div>

</div>

@endsection