<?php
namespace App\Http\Controllers;

use App\Models\CitizenshipCertificate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Mpdf\Mpdf;
use Mpdf\Config\ConfigVariables;
use Mpdf\Config\FontVariables;
use Mpdf\Output\Destination;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Picqer\Barcode\BarcodeGenerator;
use Picqer\Barcode\BarcodeGeneratorSVG;

class CitizenshipCertificateController extends Controller
{
    /**
     * Verify record ownership.
     */
    private function authorizeCitizenshipOwner(
        CitizenshipCertificate $citizenship
    ): void {
        abort_unless(
            (int) $citizenship->registered_by === (int) auth()->id(),
            403,
            'আপনার এই Citizenship Certificate দেখার অনুমতি নেই।'
        );
    }

    /**
     * Citizenship Certificate List.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $citizenships = CitizenshipCertificate::with('registrar')
            ->where('registered_by', auth()->id())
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
     * Create Citizenship Certificate.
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
     * Store Citizenship Certificate.
     */
    public function store(Request $request): RedirectResponse
    {
        abort_unless(auth()->check(), 401);

        $data = $this->validateCitizenship($request);

        $citizenship = DB::transaction(function () use ($data) {
            $citizenship = new CitizenshipCertificate();

            $citizenship->fill($data);
            $citizenship->registered_by = auth()->id();
            $citizenship->nationality = $data['nationality'] ?? 'Bangladeshi';
            $citizenship->status = 'registered';
            $citizenship->issuance_date = now()->toDateString();

            $citizenship->certificate_no = null;
            $citizenship->application_no = null;

            $citizenship->save();

            $citizenship->certificate_no = 'CIT-'
                . now()->format('Y')
                . '-'
                . str_pad(
                    (string) $citizenship->id,
                    6,
                    '0',
                    STR_PAD_LEFT
                );

            $citizenship->save();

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
     * Edit Citizenship Certificate.
     */
    public function edit(CitizenshipCertificate $citizenship): View
    {
        $this->authorizeCitizenshipOwner($citizenship);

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
     * Update Citizenship Certificate.
     */
    public function update(
        Request $request,
        CitizenshipCertificate $citizenship
    ): RedirectResponse {
        $this->authorizeCitizenshipOwner($citizenship);

        $validated = $this->validateCitizenship($request);

        $citizenship->fill($validated);
        $citizenship->save();

        return redirect()
            ->route('citizenships.index')
            ->with(
                'success',
                'Citizenship certificate information updated successfully.'
            );
    }

    /**
     * Show Citizenship Certificate Details.
     */
    public function show(CitizenshipCertificate $citizenship): View
    {
        $this->authorizeCitizenshipOwner($citizenship);

        $locations = $this->getLocations($citizenship);

        return view('citizenships.show', array_merge(
            compact('citizenship'),
            $locations
        ));
    }

    /**
     * Print Citizenship Certificate.
     */
    public function certificate(CitizenshipCertificate $citizenship): View
    {
        $this->authorizeCitizenshipOwner($citizenship);

        $locations = $this->getLocations($citizenship);
        $assets = $this->getCertificateAssets($citizenship);

        return view('citizenships.certificate', array_merge(
            compact('citizenship'),
            $locations,
            $assets,
            ['isPdf' => false]
        ));
    }

    /**
     * Download Citizenship Certificate PDF using mPDF.
     */
    
/**
 * Download Citizenship Certificate PDF using mPDF.
 */
public function download(CitizenshipCertificate $citizenship)
{
    $this->authorizeCitizenshipOwner($citizenship);

    $locations = $this->getLocations($citizenship);
    $assets = $this->getCertificateAssets($citizenship);

    // Hind Siliguri Bengali font directory.
    $fontDirectory = public_path('assets/fonts');

    $regularFont = $fontDirectory . DIRECTORY_SEPARATOR
        . 'HindSiliguri-Regular.ttf';

    $boldFont = $fontDirectory . DIRECTORY_SEPARATOR
        . 'HindSiliguri-Bold.ttf';

    abort_unless(
        file_exists($regularFont) && file_exists($boldFont),
        500,
        'Hind Siliguri Bengali font files were not found.'
    );

    // Create mPDF temporary directory.
    $tempDirectory = storage_path('app/mpdf-temp');

    if (!is_dir($tempDirectory)) {
        mkdir($tempDirectory, 0775, true);
    }

    // Default mPDF font configuration.
    $defaultConfig = (new ConfigVariables())->getDefaults();
    $fontDirs = $defaultConfig['fontDir'];

    $defaultFontConfig = (new FontVariables())->getDefaults();
    $fontData = $defaultFontConfig['fontdata'];

    // Register Hind Siliguri.
    $fontData['hindsiliguri'] = [
        'R' => 'HindSiliguri-Regular.ttf',
        'B' => 'HindSiliguri-Bold.ttf',
        'useOTL' => 0xFF,
    ];

    // Initialize mPDF.
    $mpdf = new Mpdf([
        'mode' => 'utf-8',
        'format' => 'A4',
        'orientation' => 'P',

        'margin_left' => 10,
        'margin_right' => 10,
        'margin_top' => 10,
        'margin_bottom' => 10,

        'fontDir' => array_merge(
            $fontDirs,
            [$fontDirectory]
        ),

        'fontdata' => $fontData,

        'default_font' => 'hindsiliguri',

        'autoScriptToLang' => true,
        'autoLangToFont' => true,

        'tempDir' => $tempDirectory,
    ]);

    // Render certificate Blade template.
    $html = view(
        'citizenships.certificate',
        array_merge(
            compact('citizenship'),
            $locations,
            $assets,
            ['isPdf' => true]
        )
    )->render();

    $mpdf->WriteHTML($html);

    $filename = 'Citizenship-Certificate-'
        . $citizenship->certificate_no
        . '.pdf';

    $pdfContent = $mpdf->Output(
        $filename,
        Destination::STRING_RETURN
    );

    return response($pdfContent, 200, [
        'Content-Type' => 'application/pdf',
        'Content-Disposition' => 'attachment; filename="'
            . $filename
            . '"',
    ]);
}


    /**
     * Generate QR Code and Barcode SVG.
     */
    private function getCertificateAssets(
        CitizenshipCertificate $citizenship
    ): array {
        $verificationUrl = route(
            'citizenships.verify',
            $citizenship->verification_token
        );

        // QR Code SVG.
        $qrCodeSvg = QrCode::format('svg')
            ->size(220)
            ->margin(1)
            ->generate($verificationUrl);

        // Remove XML declaration and DOCTYPE for mPDF compatibility.
        $qrCodeSvg = preg_replace(
            '/<\?xml.*?\?>/si',
            '',
            (string) $qrCodeSvg
        );

        $qrCodeSvg = preg_replace(
            '/<!DOCTYPE.*?>/si',
            '',
            $qrCodeSvg
        );

        // Barcode SVG.
        $barcodeSvg = '';

        if (!empty($citizenship->certificate_no)) {
            $generator = new BarcodeGeneratorSVG();

            $barcodeSvg = $generator->getBarcode(
                $citizenship->certificate_no,
                BarcodeGenerator::TYPE_CODE_128,
                2,
                44
            );

            $barcodeSvg = preg_replace(
                '/<\?xml.*?\?>/si',
                '',
                (string) $barcodeSvg
            );

            $barcodeSvg = preg_replace(
                '/<!DOCTYPE.*?>/si',
                '',
                $barcodeSvg
            );
        }

        return [
            'qrCodeSvg' => $qrCodeSvg,
            'barcodeSvg' => $barcodeSvg,
        ];
    }

    /**
     * Public Citizenship Certificate Verification.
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
     * Get Location Information.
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
     * Shared Store and Update Validation.
     */
    private function validateCitizenship(Request $request): array
    {
        return $request->validate([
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
