<?php

namespace App\Http\Controllers;

use App\Models\CharacterCertificate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Spatie\Browsershot\Browsershot;

class CharacterCertificateController extends Controller
{
    /**
     * Ensure that the authenticated admin owns this record.
     */
    private function authorizeCertificateOwner(
        CharacterCertificate $characterCertificate
    ): void {
        abort_unless(
            (int) $characterCertificate->registered_by === (int) Auth::id(),
            403,
            'আপনার এই সনদটি দেখার অনুমতি নেই।'
        );
    }

    /**
     * List only records created by the logged-in admin.
     */
    public function index(Request $request): View
    {
        $query = CharacterCertificate::with('registrar')
            ->where('registered_by', Auth::id());

        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where(function ($q) use ($search) {
                $q->where('certificate_no', 'like', "%{$search}%")
                    ->orWhere('applicant_name', 'like', "%{$search}%")
                    ->orWhere('applicant_name_bn', 'like', "%{$search}%")
                    ->orWhere('nid_number', 'like', "%{$search}%");
            });
        }

        $certificates = $query
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view(
            'character-certificates.index',
            compact('certificates')
        );
    }

    /**
     * Show create form.
     */
    public function create(): View
    {
        $locations = $this->getLocations();

        return view('character-certificates.create', $locations);
    }

    /**
     * Store new certificate.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateCertificate($request);

        $certificate = DB::transaction(function () use ($validated) {
            $year = now()->year;

            $lastCertificate = CharacterCertificate::whereYear(
                'created_at',
                $year
            )
                ->lockForUpdate()
                ->orderByDesc('id')
                ->first();

            $nextNumber = $lastCertificate
                ? ((int) substr($lastCertificate->certificate_no, -6)) + 1
                : 1;

            $certificateNo = 'CC-' . $year . '-'
                . str_pad($nextNumber, 6, '0', STR_PAD_LEFT);

            $certificate = new CharacterCertificate();

            // Fill only user-editable fields.
            $certificate->fill($validated);

            // Assign protected system fields directly.
            $certificate->certificate_no = $certificateNo;
            $certificate->issue_date = now()->toDateString();
            $certificate->status = 'registered';
            $certificate->registered_by = Auth::id();

            // Model event generates verification_token.
            $certificate->save();

            return $certificate;
        });

        return redirect()
            ->route('character-certificates.certificate', $certificate)
            ->with('status', 'চারিত্রিক সনদ সফলভাবে নিবন্ধিত হয়েছে।');
    }

    /**
     * Edit only own certificate.
     */
    public function edit(
        CharacterCertificate $characterCertificate
    ): View {
        $this->authorizeCertificateOwner($characterCertificate);

        $locations = $this->getLocations($characterCertificate);

        return view(
            'character-certificates.edit',
            array_merge(
                $locations,
                compact('characterCertificate')
            )
        );
    }

    /**
     * Update only editable fields.
     */
    public function update(
        Request $request,
        CharacterCertificate $characterCertificate
    ): RedirectResponse {
        $this->authorizeCertificateOwner($characterCertificate);

        $validated = $this->validateCertificate($request);

        $characterCertificate->fill($validated);
        $characterCertificate->save();

        return redirect()
            ->route('character-certificates.index')
            ->with('status', 'চারিত্রিক সনদের তথ্য আপডেট হয়েছে।');
    }

    /**
     * Display certificate.
     */
    public function certificate(
        CharacterCertificate $characterCertificate
    ): View {
        $this->authorizeCertificateOwner($characterCertificate);

        $locations = $this->getCertificateLocations(
            $characterCertificate
        );

        return view(
            'character-certificates.certificate',
            array_merge(
                $locations,
                compact('characterCertificate')
            )
        );
    }

    /**
     * Download certificate as PDF.
     */
    public function download(
        CharacterCertificate $characterCertificate
    ) {
        $this->authorizeCertificateOwner($characterCertificate);

        $locations = $this->getCertificateLocations(
            $characterCertificate
        );

        $html = view(
            'character-certificates.certificate',
            array_merge(
                $locations,
                compact('characterCertificate')
            )
        )->render();

        $pdf = Browsershot::html($html)
            ->setNodeBinary('C:\Program Files\nodejs\node.exe')
            ->setNpmBinary('C:\Program Files\nodejs\npm.cmd')
            ->format('A4')
            ->showBackground()
            ->waitUntilNetworkIdle()
            ->pdf();

        return response($pdf, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' =>
                'attachment; filename="character-certificate-' .
                $characterCertificate->certificate_no . '.pdf"',
        ]);
    }

    /**
     * Public QR verification.
     * No admin ownership restriction here.
     */
    public function verify(string $token): View
    {
        $characterCertificate = CharacterCertificate::where(
            'verification_token',
            $token
        )->firstOrFail();

        $locations = $this->getCertificateLocations(
            $characterCertificate
        );

        return view(
            'character-certificates.verify',
            array_merge(
                $locations,
                compact('characterCertificate')
            )
        );
    }

    /**
     * Validate application fields only.
     */
    private function validateCertificate(Request $request): array
    {
        return $request->validate([
            'applicant_name' => ['required', 'string', 'max:255'],
            'applicant_name_bn' => ['nullable', 'string', 'max:255'],

            'father_name' => ['nullable', 'string', 'max:255'],
            'father_name_bn' => ['nullable', 'string', 'max:255'],

            'mother_name' => ['nullable', 'string', 'max:255'],
            'mother_name_bn' => ['nullable', 'string', 'max:255'],

            'dob' => ['nullable', 'date'],
            'nid_number' => ['nullable', 'string', 'max:50'],
            'birth_reg_no' => ['nullable', 'string', 'max:50'],

            'gender' => ['nullable', 'string', 'max:50'],
            'religion' => ['nullable', 'string', 'max:100'],
            'marital_status' => ['nullable', 'string', 'max:100'],
            'occupation' => ['nullable', 'string', 'max:255'],

            'division_code' => [
                'nullable',
                'integer',
                Rule::exists('divisions', 'id'),
            ],
            'district_code' => [
                'nullable',
                'integer',
                Rule::exists('districts', 'id'),
            ],
            'upazila_code' => [
                'nullable',
                'integer',
                Rule::exists('upazilas', 'id'),
            ],
            'union_code' => [
                'nullable',
                'integer',
                Rule::exists('unions', 'id'),
            ],

            'ward' => ['nullable', 'string', 'max:50'],
            'village' => ['nullable', 'string', 'max:255'],
            'village_bn' => ['nullable', 'string', 'max:255'],
            'post_office' => ['nullable', 'string', 'max:255'],
            'post_code' => ['nullable', 'string', 'max:20'],
            'holding_no' => ['nullable', 'string', 'max:100'],

            'present_address' => ['nullable', 'string'],
            'permanent_address' => ['nullable', 'string'],

            'purpose' => ['nullable', 'string'],
            'remarks' => ['nullable', 'string'],

            'certificate_fee' => ['nullable', 'numeric', 'min:0'],
        ]);
    }

    /**
     * Get location dropdown data.
     */
    private function getLocations($certificate = null): array
    {
        $divisions = DB::table('divisions')
            ->orderBy('name')
            ->get();

        $districts = DB::table('districts')
            ->when(
                $certificate,
                fn ($q) => $q->where(
                    'division_id',
                    $certificate->division_code
                )
            )
            ->orderBy('name')
            ->get();

        $upazilas = DB::table('upazilas')
            ->when(
                $certificate,
                fn ($q) => $q->where(
                    'district_id',
                    $certificate->district_code
                )
            )
            ->orderBy('name')
            ->get();

        $unions = DB::table('unions')
            ->when(
                $certificate,
                fn ($q) => $q->where(
                    'upazila_id',
                    $certificate->upazila_code
                )
            )
            ->orderBy('name')
            ->get();

        $wards = DB::table('wards')
            ->orderBy('ward_number')
            ->get();

        return compact(
            'divisions',
            'districts',
            'upazilas',
            'unions',
            'wards'
        );
    }

    /**
     * Get location names for certificate.
     */
    private function getCertificateLocations(
        CharacterCertificate $certificate
    ): array {
        $division = DB::table('divisions')
            ->where('id', $certificate->division_code)
            ->first();

        $district = DB::table('districts')
            ->where('id', $certificate->district_code)
            ->first();

        $upazila = DB::table('upazilas')
            ->where('id', $certificate->upazila_code)
            ->first();

        $union = DB::table('unions')
            ->where('id', $certificate->union_code)
            ->first();

        return compact(
            'division',
            'district',
            'upazila',
            'union'
        );
    }
}