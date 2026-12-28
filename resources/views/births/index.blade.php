@extends('layouts.admin')

@section('title', 'Birth records')
@section('page-title', 'Birth records')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Registered births</h3>
        <a href="{{ route('births.create') }}" class="btn btn-primary btn-sm float-right">
            <i class="fas fa-plus mr-1"></i>Register birth
        </a>
    </div>

    <div class="card-body">

        <form method="GET" action="{{ route('births.index') }}" class="form-inline mb-3">
            <label for="search" class="sr-only">Search births</label>

            <input id="search" name="search" value="{{ $search }}" class="form-control form-control-sm mr-2"
                placeholder="Name, BRN, or parent">

            <button type="submit" class="btn btn-secondary btn-sm">
                <i class="fas fa-search mr-1"></i>Search
            </button>

            @if ($search !== '')
            <a href="{{ route('births.index') }}" class="btn btn-link btn-sm">Clear</a>
            @endif
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-hover">

                <thead>
                    <tr>
                        <th>Child</th>
                        <th>Birth registration no.</th>
                        <th>Date of birth</th>
                        <th>Gender</th>
                        <th>Mother / Father</th>
                        <th>Registered by</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($births as $birth)

                    <tr>
                        <td>{{ $birth->child_name }}</td>

                        <td>{{ $birth->birth_reg_no }}</td>

                        <td>
                            {{ $birth->dob?->format('d M Y') ?? '—' }}
                        </td>

                        <td>{{ $birth->gender }}</td>

                        <td>
                            {{ $birth->mother_name }}
                            <br>
                            <span class="text-muted">
                                {{ $birth->father_name }}
                            </span>
                        </td>

                        <td>
                            {{ $birth->registrar->name ?? '—' }}
                        </td>

                        <td>
                            <div class="d-flex flex-wrap" style="gap: 5px;">

                                {{-- Print Certificate --}}
                                <a href="{{ route('births.certificate', $birth) }}"
                                    class="btn btn-outline-primary btn-sm" target="_blank" rel="noopener"
                                    title="Print Certificate">
                                    <i class="fas fa-print"></i>
                                    Print
                                </a>

                                {{-- Download Certificate --}}
                                <button type="button" id="downloadPdfBtn">
                                    Download PDF
                                </button>

                                <script>
                                document.getElementById('downloadPdfBtn').addEventListener('click', async function() {

                                    const button = this;

                                    button.disabled = true;
                                    button.textContent = 'Generating PDF...';

                                    try {
                                        const response = await fetch(
                                            "{{ route('births.download', $birth->id) }}", {
                                                method: 'GET',
                                                headers: {
                                                    'Accept': 'application/pdf'
                                                }
                                            }
                                        );

                                        if (!response.ok) {
                                            throw new Error('PDF generation failed');
                                        }

                                        const blob = await response.blob();

                                        const url = window.URL.createObjectURL(blob);

                                        const link = document.createElement('a');

                                        link.href = url;
                                        link.download = 'Birth-Certificate-{{ $birth->birth_reg_no }}.pdf';

                                        document.body.appendChild(link);
                                        link.click();
                                        link.remove();

                                        window.URL.revokeObjectURL(url);

                                    } catch (error) {
                                        alert('PDF Download failed. Please try again.');
                                        console.error(error);

                                    } finally {
                                        button.disabled = false;
                                        button.textContent = 'Download PDF';
                                    }
                                });
                                </script>

                                {{-- Update Birth Record --}}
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
                        <td colspan="7" class="text-center text-muted py-4">
                            No matching birth records found.
                        </td>
                    </tr>

                    @endforelse
                </tbody>

            </table>
        </div>

        {{ $births->links() }}

    </div>
</div>
@endsection