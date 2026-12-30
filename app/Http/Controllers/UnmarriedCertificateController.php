<?php

namespace App\Http\Controllers;

use App\Models\UnmarriedCertificate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Spatie\Browsershot\Browsershot;

class UnmarriedCertificateController extends Controller
{
    /**
     * Display all unmarried certificates.
     */
    public function index(Request $request)
    {
        $certificates = UnmarriedCertificate::query()
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('applicant_name', 'like', "%{$search}%")
                        ->orWhere('applicant_name_bn', 'like', "%{$search}%")
                        ->orWhere('certificate_no', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view(
            'unmarried-certificates.index',
            compact('certificates')
        );
    }

    /**
     * Show create form.
     */
    public function create()
    {
        $divisions = DB::table('divisions')
            ->orderBy('name')
            ->get();

        $wards = DB::table('wards')
            ->orderBy('ward_number')
            ->get();

        return view(
            'unmarried-certificates.create',
            compact('divisions', 'wards')
        );
    }

    /**
     * Store a new unmarried certificate.
     */
    public function store(Request $request)
    {
        $validated = $this->validateCertificate($request);

        $validated['certificate_no'] = $this->generateCertificateNumber();
        $validated['verification_token'] = Str::random(64);
        $validated['issue_date'] = now()->toDateString();
        $validated['status'] = 'registered';
        $validated['registered_by'] = Auth::id();

        UnmarriedCertificate::create($validated);

        return redirect()
            ->route('unmarried-certificates.index')
            ->with('success', 'অবিবাহিত সনদ সফলভাবে নিবন্ধন করা হয়েছে।');
    }

    /**
     * Show edit form.
     */
    public function edit(UnmarriedCertificate $unmarriedCertificate)
    {
        $divisions = DB::table('divisions')
            ->orderBy('name')
            ->get();

        $wards = DB::table('wards')
            ->orderBy('ward_number')
            ->get();

        return view('unmarried-certificates.edit', [
            'certificate' => $unmarriedCertificate,
            'divisions' => $divisions,
            'wards' => $wards,
        ]);
    }

    /**
     * Update unmarried certificate.
     */
    public function update(
        Request $request,
        UnmarriedCertificate $unmarriedCertificate
    ) {
        $validated = $this->validateCertificate($request);

        $unmarriedCertificate->update($validated);

        return redirect()
            ->route('unmarried-certificates.index')
            ->with('success', 'অবিবাহিত সনদের তথ্য আপডেট হয়েছে।');
    }

    /**
     * Display certificate.
     */
    public function certificate(UnmarriedCertificate $unmarriedCertificate)
    {
        return view('unmarried-certificates.certificate', [
            'certificate' => $unmarriedCertificate,
        ]);
    }

    /**
     * Download certificate as PDF.
     */
    public function download(UnmarriedCertificate $unmarriedCertificate)
    {
        $html = view('unmarried-certificates.certificate', [
            'certificate' => $unmarriedCertificate,
            'pdf' => true,
        ])->render();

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
                'attachment; filename="unmarried-certificate-' .
                $unmarriedCertificate->certificate_no . '.pdf"'
            );
    }

    /**
     * Public certificate verification.
     */
    public function verify(string $token)
    {
        $certificate = UnmarriedCertificate::where(
            'verification_token',
            $token
        )->firstOrFail();

        return view(
            'unmarried-certificates.verify',
            compact('certificate')
        );
    }

    /**
     * Validate certificate form data.
     */
    private function validateCertificate(Request $request): array
    {
        return $request->validate([

            // Applicant information
            'applicant_name' => [
                'required',
                'string',
                'max:255',
            ],

            'applicant_name_bn' => [
                'nullable',
                'string',
                'max:255',
            ],

            // Father information
            'father_name' => [
                'required',
                'string',
                'max:255',
            ],

            'father_name_bn' => [
                'nullable',
                'string',
                'max:255',
            ],

            // Mother information
            'mother_name' => [
                'required',
                'string',
                'max:255',
            ],

            'mother_name_bn' => [
                'nullable',
                'string',
                'max:255',
            ],

            // Personal information
            'dob' => [
                'nullable',
                'date',
            ],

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

            'gender' => [
                'nullable',
                'string',
                'max:30',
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

            // Location information
            'division_code' => [
                'nullable',
                'string',
                'max:20',
            ],

            'district_code' => [
                'nullable',
                'string',
                'max:20',
            ],

            'upazila_code' => [
                'nullable',
                'string',
                'max:20',
            ],

            'union_code' => [
                'nullable',
                'string',
                'max:20',
            ],

            'ward' => [
                'nullable',
                'string',
                'max:50',
            ],

            'village' => [
                'nullable',
                'string',
                'max:255',
            ],

            'village_bn' => [
                'nullable',
                'string',
                'max:255',
            ],

            // Address information
            'post_office' => [
                'nullable',
                'string',
                'max:255',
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

            // Certificate information
            'purpose' => [
                'nullable',
                'string',
                'max:1000',
            ],

            'remarks' => [
                'nullable',
                'string',
                'max:2000',
            ],

            'certificate_fee' => [
                'nullable',
                'numeric',
                'min:0',
            ],
        ]);
    }

    /**
     * Generate unique certificate number.
     */
    private function generateCertificateNumber(): string
    {
        do {
            $number = 'UM-' .
                now()->format('Ymd') .
                '-' .
                strtoupper(Str::random(5));

        } while (
            UnmarriedCertificate::where(
                'certificate_no',
                $number
            )->exists()
        );

        return $number;
    }
}