<?php

namespace App\Http\Controllers;

use App\Models\CitizenshipCertificate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Spatie\Browsershot\Browsershot;
class CitizenshipCertificateController extends Controller
{
    /**
     * Citizenship Certificate List
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $citizenships = CitizenshipCertificate::with('registrar')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('applicant_name', 'like', "%{$search}%")
                        ->orWhere('applicant_name_bengali', 'like', "%{$search}%")
                        ->orWhere('application_no', 'like', "%{$search}%")
                        ->orWhere('certificate_no', 'like', "%{$search}%")
                        ->orWhere('nid_number', 'like', "%{$search}%")
                        ->orWhere('mobile', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('citizenships.index', compact(
            'citizenships',
            'search'
        ));
    }

    /**
     * Create Citizenship Certificate
     */
    public function create(Request $request): View
    {
        $divisionId = $request->old('division_code');
        $districtId = $request->old('district_code');
        $upazilaId = $request->old('upazila_code');

        $divisions = DB::table('divisions')
            ->orderBy('name')
            ->get();

        $districts = $divisionId
            ? DB::table('districts')
                ->where('division_id', $divisionId)
                ->orderBy('name')
                ->get()
            : collect();

        $upazilas = $districtId
            ? DB::table('upazilas')
                ->where('district_id', $districtId)
                ->orderBy('name')
                ->get()
            : collect();

        $unions = $upazilaId
            ? DB::table('unions')
                ->where('upazila_id', $upazilaId)
                ->orderBy('name')
                ->get()
            : collect();

        $wards = DB::table('wards')
            ->orderBy('ward_number')
            ->get();

        return view('citizenships.create', compact(
            'divisions',
            'districts',
            'upazilas',
            'unions',
            'wards'
        ));
    }

    /**
     * Store Citizenship Certificate
     *
     * Registration and certificate number generation
     * happen immediately after form submission.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateCitizenship($request);

        $citizenship = DB::transaction(function () use ($data) {

            $data['registered_by'] = auth()->id();
            $data['nationality'] = $data['nationality'] ?? 'Bangladeshi';

            // Direct registration - no pending or approval.
            $data['status'] = 'registered';
            $data['issuance_date'] = now()->toDateString();

            // Generated after database ID is available.
            $data['certificate_no'] = null;
            $data['application_no'] = null;

            $citizenship = CitizenshipCertificate::create($data);

            $certificateNumber = 'CIT-'
                . now()->format('Y')
                . '-'
                . str_pad(
                    (string) $citizenship->id,
                    6,
                    '0',
                    STR_PAD_LEFT
                );

            $citizenship->update([
                'certificate_no' => $certificateNumber,
            ]);

            return $citizenship;
        });

        return redirect()
            ->route('citizenships.certificate', $citizenship)
            ->with(
                'success',
                'Citizenship Certificate registered successfully.'
            );
    }

    /**
     * Edit Citizenship Certificate
     */
    public function edit(CitizenshipCertificate $citizenship): View
    {
        $divisions = DB::table('divisions')
            ->orderBy('name')
            ->get();

        $districts = DB::table('districts')
            ->where('division_id', $citizenship->division_code)
            ->orderBy('name')
            ->get();

        $upazilas = DB::table('upazilas')
            ->where('district_id', $citizenship->district_code)
            ->orderBy('name')
            ->get();

        $unions = DB::table('unions')
            ->where('upazila_id', $citizenship->upazila_code)
            ->orderBy('name')
            ->get();

        $wards = DB::table('wards')
            ->orderBy('ward_number')
            ->get();

        return view('citizenships.edit', compact(
            'citizenship',
            'divisions',
            'districts',
            'upazilas',
            'unions',
            'wards'
        ));
    }

    /**
     * Update Citizenship Certificate
     */
    
public function update(Request $request, CitizenshipCertificate $citizenship)
{
    $validated = $request->validate([
        'applicant_name' => ['required', 'string', 'max:255'],
        'applicant_name_bengali' => ['nullable', 'string', 'max:255'],

        'father_name' => ['nullable', 'string', 'max:255'],
        'father_name_bengali' => ['nullable', 'string', 'max:255'],

        'mother_name' => ['nullable', 'string', 'max:255'],
        'mother_name_bengali' => ['nullable', 'string', 'max:255'],

        'spouse_name' => ['nullable', 'string', 'max:255'],
        'spouse_name_bengali' => ['nullable', 'string', 'max:255'],

        'dob' => ['nullable', 'date'],
        'gender' => ['nullable', 'in:Male,Female,Other'],
        'marital_status' => ['nullable', 'in:Single,Married,Divorced,Widowed'],

        'religion' => ['nullable', 'string', 'max:100'],
        'occupation' => ['nullable', 'string', 'max:255'],
        'nationality' => ['nullable', 'string', 'max:100'],

        'nid_number' => ['nullable', 'string', 'max:50'],
        'birth_reg_no' => ['nullable', 'string', 'max:50'],
        'mobile' => ['nullable', 'string', 'max:30'],
        'email' => ['nullable', 'email', 'max:255'],

        'division_code' => [
            'required',
            Rule::exists('divisions', 'id'),
        ],

        'district_code' => [
            'required',
            Rule::exists('districts', 'id')
                ->where('division_id', $request->division_code),
        ],

        'upazila_code' => [
            'required',
            Rule::exists('upazilas', 'id')
                ->where('district_id', $request->district_code),
        ],

        'union_code' => [
            'required',
            Rule::exists('unions', 'id')
                ->where('upazila_id', $request->upazila_code),
        ],

        'ward' => ['nullable', 'string', 'max:50'],
        'village' => ['nullable', 'string', 'max:255'],
        'village_bengali' => ['nullable', 'string', 'max:255'],
        'post_office' => ['nullable', 'string', 'max:255'],
        'post_code' => ['nullable', 'string', 'max:20'],
        'holding_no' => ['nullable', 'string', 'max:50'],

        'present_address' => ['nullable', 'string'],
        'permanent_address' => ['nullable', 'string'],
    ]);

    // Only editable fields are updated.
    // Certificate number, verification token, status,
    // issuance date and registration information remain unchanged.

    $citizenship->update($validated);

    return redirect()
        ->route('citizenships.index')
        ->with('success', 'Citizenship certificate information updated successfully.');
}


    /**
     * Show Citizenship Certificate Details
     */
    public function show(CitizenshipCertificate $citizenship): View
    {
        $locations = $this->getLocations($citizenship);

        return view('citizenships.show', array_merge(
            compact('citizenship'),
            $locations
        ));
    }

    /**
     * Print Citizenship Certificate
     */
    public function certificate(CitizenshipCertificate $citizenship): View
    {
        $locations = $this->getLocations($citizenship);

        return view('citizenships.certificate', array_merge(
            compact('citizenship'),
            $locations
        ));
    }

    /**
     * Download Citizenship Certificate PDF
     */
    public function download(CitizenshipCertificate $citizenship)
    {
        $locations = $this->getLocations($citizenship);

        $html = view('citizenships.certificate', array_merge(
            compact('citizenship'),
            $locations
        ))->render();

        $pdf = Browsershot::html($html)
            ->setNodeBinary('C:\Program Files\nodejs\node.exe')
            ->setNpmBinary('C:\Program Files\nodejs\npm.cmd')
            ->format('A4')
            ->showBackground()
            ->waitUntilNetworkIdle()
            ->pdf();

        return response($pdf, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="Citizenship-Certificate-'
                . $citizenship->certificate_no . '.pdf"',
        ]);
    }

    /**
     * Public Citizenship Certificate Verification
     */
    public function verify(string $token): View
    {
        $citizenship = CitizenshipCertificate::where(
            'verification_token',
            $token
        )->firstOrFail();

        $locations = $this->getLocations($citizenship);

        return view('citizenships.verify', array_merge(
            compact('citizenship'),
            $locations
        ));
    }

    /**
     * Get Location Information
     */
    private function getLocations(
        CitizenshipCertificate $citizenship
    ): array {

        return [
            'division' => DB::table('divisions')
                ->where('id', $citizenship->division_code)
                ->first(['name', 'name_bn']),

            'district' => DB::table('districts')
                ->where('id', $citizenship->district_code)
                ->first(['name', 'name_bn']),

            'upazila' => DB::table('upazilas')
                ->where('id', $citizenship->upazila_code)
                ->first(['name', 'name_bn']),

            'union' => DB::table('unions')
                ->where('id', $citizenship->union_code)
                ->first(['name', 'name_bn']),
        ];
    }

    /**
     * Shared Validation
     */
    private function validateCitizenship(Request $request): array
    {
        return $request->validate([

            // Applicant Information
            'applicant_name' => [
                'required',
                'string',
                'max:100',
            ],

            'applicant_name_bengali' => [
                'nullable',
                'string',
                'max:100',
            ],

            // Parents Information
            'father_name' => [
                'required',
                'string',
                'max:100',
            ],

            'father_name_bengali' => [
                'nullable',
                'string',
                'max:100',
            ],

            'mother_name' => [
                'required',
                'string',
                'max:100',
            ],

            'mother_name_bengali' => [
                'nullable',
                'string',
                'max:100',
            ],

            // Spouse Information
            'spouse_name' => [
                'nullable',
                'string',
                'max:100',
            ],

            'spouse_name_bengali' => [
                'nullable',
                'string',
                'max:100',
            ],

            // Personal Information
            'dob' => [
                'nullable',
                'date',
                'before_or_equal:today',
            ],

            'gender' => [
                'nullable',
                'in:Male,Female,Other',
            ],

            'marital_status' => [
                'nullable',
                'in:Single,Married,Widowed,Divorced',
            ],

            'religion' => [
                'nullable',
                'string',
                'max:50',
            ],

            'occupation' => [
                'nullable',
                'string',
                'max:100',
            ],

            'nationality' => [
                'required',
                'string',
                'max:100',
            ],

            // Identification
            'nid_number' => [
                'nullable',
                'string',
                'max:30',
            ],

            'birth_reg_no' => [
                'nullable',
                'string',
                'max:30',
            ],

            'mobile' => [
                'nullable',
                'string',
                'max:20',
            ],

            'email' => [
                'nullable',
                'email',
                'max:255',
            ],

            // Location Information
            'division_code' => [
                'required',
                'integer',
                Rule::exists('divisions', 'id'),
            ],

            'district_code' => [
                'required',
                'integer',
                Rule::exists('districts', 'id')
                    ->where(
                        'division_id',
                        $request->input('division_code')
                    ),
            ],

            'upazila_code' => [
                'required',
                'integer',
                Rule::exists('upazilas', 'id')
                    ->where(
                        'district_id',
                        $request->input('district_code')
                    ),
            ],

            'union_code' => [
                'required',
                'integer',
                Rule::exists('unions', 'id')
                    ->where(
                        'upazila_id',
                        $request->input('upazila_code')
                    ),
            ],

            // Address Information
            'ward' => [
                'nullable',
                'string',
                'max:50',
            ],

            'village' => [
                'required',
                'string',
                'max:100',
            ],

            'village_bengali' => [
                'nullable',
                'string',
                'max:100',
            ],

            'post_office' => [
                'nullable',
                'string',
                'max:100',
            ],

            'post_code' => [
                'nullable',
                'string',
                'max:20',
            ],

            'holding_no' => [
                'nullable',
                'string',
                'max:50',
            ],

            'present_address' => [
                'nullable',
                'string',
                'max:1000',
            ],

            'permanent_address' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);
    }
}