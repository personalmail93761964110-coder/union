@extends('layouts.admin')

@section('title', 'Citizenship records')
@section('page-title', 'Citizenship records')

@section('content')
<div class="card">

    <div class="card-header">
        <h3 class="card-title">Registered citizenship certificates</h3>

        <a href="{{ route('citizenships.create') }}" class="btn btn-primary btn-sm float-right">

            <i class="fas fa-plus mr-1"></i>
            Register citizenship

        </a>
    </div>

    <div class="card-body">

        {{-- Success Message --}}
        @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}

            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
        @endif

        {{-- Search --}}
        <form method="GET" action="{{ route('citizenships.index') }}" class="form-inline mb-3">

            <label for="search" class="sr-only">
                Search citizenship records
            </label>

            <input id="search" name="search" value="{{ $search }}" class="form-control form-control-sm mr-2"
                placeholder="Name, certificate no., NID, or mobile">

            <button type="submit" class="btn btn-secondary btn-sm">
                <i class="fas fa-search mr-1"></i>
                Search
            </button>

            @if ($search !== '')
            <a href="{{ route('citizenships.index') }}" class="btn btn-link btn-sm">
                Clear
            </a>
            @endif

        </form>


        {{-- Citizenship Records Table --}}
        <div class="table-responsive">

            <table class="table table-bordered table-hover">

                <thead>
                    <tr>
                        <th>Applicant</th>
                        <th>Certificate no.</th>
                        <th>Date of birth</th>
                        <th>Father / Mother</th>
                        <th>Mobile</th>
                        <th>Registration date</th>
                        <th>Registered by</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($citizenships as $citizenship)

                    <tr>

                        {{-- Applicant --}}
                        <td>
                            {{ $citizenship->applicant_name }}

                            @if ($citizenship->applicant_name_bengali)
                            <br>
                            <span class="text-muted">
                                {{ $citizenship->applicant_name_bengali }}
                            </span>
                            @endif
                        </td>


                        {{-- Certificate Number --}}
                        <td>
                            <strong>
                                {{ $citizenship->certificate_no ?? '—' }}
                            </strong>
                        </td>


                        {{-- Date of Birth --}}
                        <td>
                            {{ $citizenship->dob?->format('d M Y') ?? '—' }}
                        </td>


                        {{-- Father / Mother --}}
                        <td>
                            {{ $citizenship->father_name }}

                            <br>

                            <span class="text-muted">
                                {{ $citizenship->mother_name }}
                            </span>
                        </td>


                        {{-- Mobile --}}
                        <td>
                            {{ $citizenship->mobile ?? '—' }}
                        </td>


                        {{-- Registration Date --}}
                        <td>
                            {{ $citizenship->issuance_date?->format('d M Y') ?? '—' }}
                        </td>


                        {{-- Registered By --}}
                        <td>
                            {{ $citizenship->registrar->name ?? '—' }}
                        </td>


                        {{-- Actions --}}
                        <td>
                            <div class="d-flex gap-2">

                                {{-- Print --}}
                                <a href="{{ route('citizenships.certificate', $citizenship) }}" target="_blank"
                                    class="btn btn-sm btn-primary">
                                    <i class="fas fa-print"></i> Print
                                </a>

                                {{-- Download PDF --}}
                                <a href="{{ route('citizenships.download', $citizenship) }}"
                                    class="btn btn-sm btn-success">
                                    <i class="fas fa-download"></i> Download
                                </a>

                                {{-- Update --}}
                                <a href="{{ route('citizenships.edit', $citizenship) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i> Update
                                </a>

                            </div>
                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">

                            No matching citizenship records found.

                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- Pagination --}}
        {{ $citizenships->links() }}

    </div>

</div>
@endsection