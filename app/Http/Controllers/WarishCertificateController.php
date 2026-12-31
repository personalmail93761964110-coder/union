<?php

namespace App\Http\Controllers;

use App\Models\WarishCertificate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Spatie\Browsershot\Browsershot;

class WarishCertificateController extends Controller
{
    /**
     * Verify record ownership.
     */
    private function authorizeWarishOwner(
        WarishCertificate $warishCertificate
    ): void {
        abort_unless(
            (int) $warishCertificate->registered_by === (int) auth()->id(),
            403,
            'আপনার এই Warish Certificate দেখার অনুমতি নেই।'
        );
    }

    /**
     * Show only current admin's certificates.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $query = WarishCertificate::query()
            ->with('registrar')
            ->where('registered_by', auth()->id())
            ->latest();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('certificate_no', 'like', "%{$search}%")
                    ->orWhere('deceased_name', 'like', "%{$search}%")
                    ->orWhere('applicant_name', 'like', "%{$search}%")
                    ->orWhere('applicant_mobile', 'like', "%{$search}%");
            });
        }

        $certificates = $query->paginate(15)->withQueryString();

        return view('warish-certificates.index', compact('certificates'));
    }

    /**
     * Create form.
     */
    public function create(): View
    {
        return view(
            'warish-certificates.create',
            $this->getLocations()
        );
    }

    /**
     * Store certificate.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateCertificate($request);

        $warishCertificate = DB::transaction(function () use ($validated) {

            $last = WarishCertificate::whereYear(
                'created_at',
                now()->year
            )
                ->lockForUpdate()
                ->orderByDesc('id')
                ->first();

            $nextNumber = $last
                ? ((int) substr($last->certificate_no, -6)) + 1
                : 1;

            $certificateNumber =
                'WC-' . now()->format('Y') . '-' .
                str_pad($nextNumber, 6, '0', STR_PAD_LEFT);

            $warishCertificate = new WarishCertificate();

            $warishCertificate->fill($validated);

            // System-controlled fields.
            $warishCertificate->certificate_no = $certificateNumber;
            $warishCertificate->registered_by = auth()->id();
            $warishCertificate->issue_date = now()->toDateString();
            $warishCertificate->status = 'registered';

            $warishCertificate->save();

            return $warishCertificate;
        }, 5);

        return redirect()
            ->route('warish-certificates.index')
            ->with('status', 'Warish certificate registered successfully.');
    }

    /**
     * Edit form with ownership verification.
     */
    public function edit(WarishCertificate $warishCertificate): View
    {
        $this->authorizeWarishOwner($warishCertificate);

        return view(
            'warish-certificates.edit',
            array_merge(
                ['warishCertificate' => $warishCertificate],
                $this->getLocations($warishCertificate)
            )
        );
    }

    /**
     * Update certificate.
     */
    public function update(
        Request $request,
        WarishCertificate $warishCertificate
    ): RedirectResponse {

        $this->authorizeWarishOwner($warishCertificate);

        $validated = $this->validateCertificate($request);

        $warishCertificate->fill($validated);
        $warishCertificate->save();

        return redirect()
            ->route('warish-certificates.index')
            ->with('status', 'Warish certificate updated successfully.');
    }

    /**
     * Show certificate after ownership verification.
     */
    public function certificate(WarishCertificate $warishCertificate): View
    {
        $this->authorizeWarishOwner($warishCertificate);

        $locations = $this->certificateLocations($warishCertificate);

        return view(
            'warish-certificates.certificate',
            array_merge(
                ['warishCertificate' => $warishCertificate],
                $locations
            )
        );
    }

    /**
     * Download certificate after ownership verification.
     */
    public function download(WarishCertificate $warishCertificate)
    {
        $this->authorizeWarishOwner($warishCertificate);

        $locations = $this->certificateLocations($warishCertificate);

        $html = view(
            'warish-certificates.certificate',
            array_merge(
                [
                    'warishCertificate' => $warishCertificate,
                    'isPdf' => true,
                ],
                $locations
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
                'attachment; filename="' .
                $warishCertificate->certificate_no . '.pdf"',
        ]);
    }

    /**
     * Public verification.
     * No admin ownership check here.
     */
    public function verify(string $token): View
    {
        $warishCertificate = WarishCertificate::where(
            'verification_token',
            $token
        )->firstOrFail();

        $locations = $this->certificateLocations($warishCertificate);

        return view(
            'warish-certificates.verify',
            array_merge(
                ['warishCertificate' => $warishCertificate],
                $locations
            )
        );
    }

    /**
     * Validation.
     */
    private function validateCertificate(Request $request): array
    {
        return $request->validate([

            // Deceased person
            'deceased_name' => ['required', 'string', 'max:150'],
            'deceased_name_bn' => ['nullable', 'string', 'max:150'],
            'deceased_father_name' => ['nullable', 'string', 'max:150'],
            'deceased_mother_name' => ['nullable', 'string', 'max:150'],
            'deceased_spouse_name' => ['nullable', 'string', 'max:150'],
            'deceased_nid' => ['nullable', 'string', 'max:30'],
            'deceased_birth_reg_no' => ['nullable', 'string', 'max:30'],
            'deceased_death_reg_no' => ['nullable', 'string', 'max:50'],
            'death_date' => ['nullable', 'date', 'before_or_equal:today'],
            'deceased_gender' => ['nullable', Rule::in(['Male', 'Female', 'Other'])],
            'deceased_religion' => ['nullable', 'string', 'max:50'],

            // Applicant
            'applicant_name' => ['required', 'string', 'max:150'],
            'applicant_name_bn' => ['nullable', 'string', 'max:150'],
            'applicant_father_name' => ['nullable', 'string', 'max:150'],
            'applicant_mother_name' => ['nullable', 'string', 'max:150'],
            'applicant_spouse_name' => ['nullable', 'string', 'max:150'],
            'applicant_nid' => ['nullable', 'string', 'max:30'],
            'applicant_birth_reg_no' => ['nullable', 'string', 'max:30'],
            'applicant_mobile' => ['required', 'string', 'max:20'],
            'applicant_email' => ['nullable', 'email', 'max:150'],
            'applicant_dob' => ['nullable', 'date', 'before_or_equal:today'],
            'applicant_gender' => ['nullable', Rule::in(['Male', 'Female', 'Other'])],
            'applicant_marital_status' => ['nullable', 'string', 'max:50'],

            // Location
            'division_code' => [
                'required',
                'integer',
                Rule::exists('divisions', 'id'),
            ],

            'district_code' => [
                'required',
                'integer',
                Rule::exists('districts', 'id')
                    ->where('division_id', $request->input('division_code')),
            ],

            'upazila_code' => [
                'required',
                'integer',
                Rule::exists('upazilas', 'id')
                    ->where('district_id', $request->input('district_code')),
            ],

            'union_code' => [
                'required',
                'integer',
                Rule::exists('unions', 'id')
                    ->where('upazila_id', $request->input('upazila_code')),
            ],

            'ward' => ['nullable', 'string', 'max:50'],
            'village' => ['nullable', 'string', 'max:150'],
            'village_bn' => ['nullable', 'string', 'max:150'],
            'post_office' => ['nullable', 'string', 'max:150'],
            'post_code' => ['nullable', 'string', 'max:20'],
            'holding_no' => ['nullable', 'string', 'max:100'],
            'road_block_sector' => ['nullable', 'string', 'max:150'],
            'permanent_address' => ['nullable', 'string', 'max:2000'],
            'current_address' => ['nullable', 'string', 'max:2000'],

            // Heirs
            'heirs' => ['required', 'array', 'min:1', 'max:100'],
            'heirs.*.name_bn' => ['required', 'string', 'max:150'],
            'heirs.*.name' => ['nullable', 'string', 'max:150'],
            'heirs.*.relationship_bn' => ['required', 'string', 'max:100'],
            'heirs.*.relationship' => ['nullable', 'string', 'max:100'],
            'heirs.*.age' => ['nullable', 'integer', 'min:0', 'max:150'],
            'heirs.*.nid' => ['nullable', 'string', 'max:30'],
            'heirs.*.birth_reg_no' => ['nullable', 'string', 'max:30'],
            'heirs.*.marital_status' => ['nullable', 'string', 'max:50'],
            'heirs.*.living_status' => [
                'required',
                Rule::in(['Living', 'Deceased']),
            ],

            'certificate_fee' => ['nullable', 'numeric', 'min:0'],
            'remarks' => ['nullable', 'string', 'max:2000'],
        ]);
    }

    /**
     * Form location data.
     */
    private function getLocations($certificate = null): array
    {
        $divisions = DB::table('divisions')
            ->orderBy('name')
            ->get();

        $districts = $certificate
            ? DB::table('districts')
                ->where('division_id', $certificate->division_code)
                ->orderBy('name')
                ->get()
            : collect();

        $upazilas = $certificate
            ? DB::table('upazilas')
                ->where('district_id', $certificate->district_code)
                ->orderBy('name')
                ->get()
            : collect();

        $unions = $certificate
            ? DB::table('unions')
                ->where('upazila_id', $certificate->upazila_code)
                ->orderBy('name')
                ->get()
            : collect();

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
     * Certificate location data.
     */
    private function certificateLocations(
        WarishCertificate $certificate
    ): array {
        return [
            'division' => DB::table('divisions')
                ->where('id', $certificate->division_code)
                ->first(),

            'district' => DB::table('districts')
                ->where('id', $certificate->district_code)
                ->first(),

            'upazila' => DB::table('upazilas')
                ->where('id', $certificate->upazila_code)
                ->first(),

            'union' => DB::table('unions')
                ->where('id', $certificate->union_code)
                ->first(),
        ];
    }
}