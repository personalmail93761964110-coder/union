@extends('layouts.admin')

@section('title', 'Death Records')
@section('page-title', 'মৃত্যু নিবন্ধনের তালিকা')

@section('content')

<div class="card card-outline card-danger">

    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-cross text-danger mr-1"></i>
            নিবন্ধিত মৃত্যু রেকর্ড
        </h3>

        <div class="card-tools">
            <a href="{{ route('deaths.create') }}" class="btn btn-danger btn-sm">
                <i class="fas fa-plus mr-1"></i>
                নতুন মৃত্যু নিবন্ধন
            </a>
        </div>
    </div>

    <div class="card-body">

        {{-- Search --}}
        <form method="GET" action="{{ route('deaths.index') }}" class="mb-3">
            <div class="input-group input-group-sm" style="max-width: 450px;">

                <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                    placeholder="মৃত ব্যক্তির নাম, যোগাযোগ অথবা গ্রাম দিয়ে খুঁজুন...">

                <div class="input-group-append">
                    <button type="submit" class="btn btn-secondary">
                        <i class="fas fa-search mr-1"></i>
                        Search
                    </button>

                    @if(request('search'))
                    <a href="{{ route('deaths.index') }}" class="btn btn-outline-danger">
                        <i class="fas fa-times mr-1"></i>
                        Clear
                    </a>
                    @endif
                </div>

            </div>
        </form>

        {{-- Records Table --}}
        <div class="table-responsive">

            <table class="table table-bordered table-hover table-striped">

                <thead class="thead-light">
                    <tr>
                        <th width="65">ক্রমিক</th>
                        <th>মৃত ব্যক্তির নাম</th>
                        <th>মৃত্যুর তারিখ</th>
                        <th>লিঙ্গ / বয়স</th>
                        <th>গ্রাম / সেক্টর</th>
                        <th>পারিবারিক যোগাযোগ</th>
                        <th>নিবন্ধনকারী</th>
                        <th width="110" class="text-center">কার্যক্রম</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($deaths as $death)

                    <tr>

                        <td>
                            {{ $deaths->firstItem() + $loop->index }}
                        </td>

                        <td>
                            <strong>
                                {{ $death->deceased_name ?? '—' }}
                            </strong>
                        </td>

                        <td>
                            @if($death->dod)
                            {{ \Illuminate\Support\Carbon::parse($death->dod)->format('d M Y') }}
                            @else
                            —
                            @endif
                        </td>

                        <td>
                            {{ $death->gender ?? '—' }}
                            /
                            {{ $death->age ?? '—' }}
                        </td>

                        <td>
                            {{ $death->village ?? '—' }}
                            /
                            {{ $death->sector ?? '—' }}
                        </td>

                        <td>
                            {{ $death->family_contact ?? '—' }}
                        </td>

                        <td>
                            {{ $death->registrar?->name ?? '—' }}
                        </td>

                        <td class="text-center">

                            <a href="{{ route('deaths.certificate', $death->id) }}"
                                class="btn btn-outline-primary btn-sm" target="_blank" rel="noopener"
                                title="Print Death Certificate">
                                <i class="fas fa-print"></i>
                                Print
                            </a>

                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">

                            <i class="fas fa-folder-open fa-2x mb-2"></i>

                            <p class="mb-0">
                                কোনো মৃত্যু রেকর্ড পাওয়া যায়নি।
                            </p>

                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        @if($deaths->hasPages())
        <div class="d-flex justify-content-between align-items-center flex-wrap mt-3">

            <div class="text-muted text-sm mb-2">
                Showing
                {{ $deaths->firstItem() ?? 0 }}
                to
                {{ $deaths->lastItem() ?? 0 }}
                of
                {{ $deaths->total() }}
                records
            </div>

            <div>
                {{ $deaths->appends(request()->query())->links() }}
            </div>

        </div>
        @endif

    </div>

</div>

@endsection