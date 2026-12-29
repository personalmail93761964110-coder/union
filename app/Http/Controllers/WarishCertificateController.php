<?php

namespace App\Http\Controllers;

use App\Models\WarishCertificate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Http\RedirectResponse;
use Spatie\Browsershot\Browsershot;

class WarishCertificateController extends Controller
{
    public function index(Request $request)
    {
        $query = WarishCertificate::query()
            ->with('registrar')
            ->latest();

        if ($request->filled('search')) {
            $search = $request->search;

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

    public function create()
    {
        return view(
            'warish-certificates.create',
            $this->getLocations()
        );
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateCertificate($request);

        DB::transaction(function () use ($validated) {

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

            $validated['certificate_no'] =
                'WC-' . now()->format('Y') . '-' .
                str_pad($nextNumber, 6, '0', STR_PAD_LEFT);

            $validated['verification_token'] = Str::random(64);
            $validated['registered_by'] = Auth::id();
            $validated['issue_date'] = now()->toDateString();
            $validated['status'] = 'registered';

            WarishCertificate::create($validated);
        });

        return redirect()
            ->route('warish-certificates.index')
            ->with('status', 'Warish certificate registered successfully.');
    }

    public function edit(WarishCertificate $warishCertificate)
    {
        return view(
            'warish-certificates.edit',
            array_merge(
                ['warishCertificate' => $warishCertificate],
                $this->getLocations($warishCertificate)
            )
        );
    }

    public function update(
        Request $request,
        WarishCertificate $warishCertificate
    ): RedirectResponse {

        $validated = $this->validateCertificate($request);

        unset(
            $validated['certificate_no'],
            $validated['verification_token'],
            $validated['issue_date'],
            $validated['status']
        );

        $warishCertificate->update($validated);

        return redirect()
            ->route('warish-certificates.index')
            ->with('status', 'Warish certificate updated successfully.');
    }

    public function certificate(WarishCertificate $warishCertificate)
    {
        $locations = $this->certificateLocations($warishCertificate);

        return view(
            'warish-certificates.certificate',
            array_merge(
                ['warishCertificate' => $warishCertificate],
                $locations
            )
        );
    }

    public function download(WarishCertificate $warishCertificate)
    {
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

        return response($pdf)
            ->header('Content-Type', 'application/pdf')
            ->header(
                'Content-Disposition',
                'attachment; filename="' .
                $warishCertificate->certificate_no . '.pdf"'
            );
    }

    public function verify(string $token)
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
                'required', 'integer',
                Rule::exists('divisions', 'id')
            ],
            'district_code' => [
                'required', 'integer',
                Rule::exists('districts', 'id')
                    ->where('division_id', $request->input('division_code'))
            ],
            'upazila_code' => [
                'required', 'integer',
                Rule::exists('upazilas', 'id')
                    ->where('district_id', $request->input('district_code'))
            ],
            'union_code' => [
                'required', 'integer',
                Rule::exists('unions', 'id')
                    ->where('upazila_id', $request->input('upazila_code'))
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
                Rule::in(['Living', 'Deceased'])
            ],

            'certificate_fee' => ['nullable', 'numeric', 'min:0'],
            'remarks' => ['nullable', 'string', 'max:2000'],
        ]);
    }

    private function getLocations($certificate = null): array
    {
        $divisions = DB::table('divisions')->orderBy('name')->get();

        $districts = $certificate
            ? DB::table('districts')
                ->where('division_id', $certificate->division_code)
                ->orderBy('name')->get()
            : collect();

        $upazilas = $certificate
            ? DB::table('upazilas')
                ->where('district_id', $certificate->district_code)
                ->orderBy('name')->get()
            : collect();

        $unions = $certificate
            ? DB::table('unions')
                ->where('upazila_id', $certificate->upazila_code)
                ->orderBy('name')->get()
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

    private function certificateLocations(
        WarishCertificate $certificate
    ): array {
        return [
            'division' => DB::table('divisions')
                ->where('id', $certificate->division_code)->first(),

            'district' => DB::table('districts')
                ->where('id', $certificate->district_code)->first(),

            'upazila' => DB::table('upazilas')
                ->where('id', $certificate->upazila_code)->first(),

            'union' => DB::table('unions')
                ->where('id', $certificate->union_code)->first(),
        ];
    }
}