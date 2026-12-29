<?php

namespace App\Http\Controllers;

use App\Models\TradeLicense;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Spatie\Browsershot\Browsershot;

class TradeLicenseController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $licenses = TradeLicense::with('registrar')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('license_no', 'like', "%{$search}%")
                        ->orWhere('applicant_name', 'like', "%{$search}%")
                        ->orWhere('business_name', 'like', "%{$search}%")
                        ->orWhere('mobile', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('trade-licenses.index', compact('licenses', 'search'));
    }

    public function create(Request $request): View
    {
        $divisionId = $request->old('division_code');
        $districtId = $request->old('district_code');
        $upazilaId = $request->old('upazila_code');

        $divisions = DB::table('divisions')->orderBy('name')->get();

        $districts = $divisionId
            ? DB::table('districts')->where('division_id', $divisionId)->orderBy('name')->get()
            : collect();

        $upazilas = $districtId
            ? DB::table('upazilas')->where('district_id', $districtId)->orderBy('name')->get()
            : collect();

        $unions = $upazilaId
            ? DB::table('unions')->where('upazila_id', $upazilaId)->orderBy('name')->get()
            : collect();

        $wards = DB::table('wards')->orderBy('ward_number')->get();

        return view('trade-licenses.create', compact(
            'divisions', 'districts', 'upazilas', 'unions', 'wards'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateLicense($request);

        DB::transaction(function () use ($validated, $request) {
            $year = now()->year;

            $lastLicense = TradeLicense::where('license_no', 'like', "TL-{$year}-%")
                ->lockForUpdate()
                ->orderByDesc('id')
                ->first();

            $lastSerial = $lastLicense
                ? (int) substr($lastLicense->license_no, -6)
                : 0;

            $serial = $lastSerial + 1;

            $validated['license_no'] = 'TL-' . $year . '-'
                . str_pad((string) $serial, 6, '0', STR_PAD_LEFT);

            $validated['registered_by'] = $request->user()->id;
            $validated['issue_date'] = now()->toDateString();
            $validated['status'] = 'registered';

            TradeLicense::create($validated);
        }, 5);

        return redirect()
            ->route('trade-licenses.index')
            ->with('status', 'Trade license registered successfully.');
    }

    public function edit(TradeLicense $tradeLicense): View
    {
        $divisions = DB::table('divisions')->orderBy('name')->get();

        $districts = DB::table('districts')
            ->where('division_id', $tradeLicense->division_code)
            ->orderBy('name')->get();

        $upazilas = DB::table('upazilas')
            ->where('district_id', $tradeLicense->district_code)
            ->orderBy('name')->get();

        $unions = DB::table('unions')
            ->where('upazila_id', $tradeLicense->upazila_code)
            ->orderBy('name')->get();

        $wards = DB::table('wards')->orderBy('ward_number')->get();

        return view('trade-licenses.edit', compact(
            'tradeLicense', 'divisions', 'districts', 'upazilas', 'unions', 'wards'
        ));
    }

    public function update(
    Request $request,
    TradeLicense $tradeLicense
): RedirectResponse {
    $validated = $this->validateLicense($request);

    // Preserve original license number and issue date.
    unset(
        $validated['license_no'],
        $validated['issue_date']
    );

    $tradeLicense->update($validated);

    return redirect()
        ->route('trade-licenses.index')
        ->with('status', 'Trade license updated successfully.');
}

    public function certificate(TradeLicense $tradeLicense): View
    {
        $locations = $this->getLocations($tradeLicense);

        return view('trade-licenses.certificate', array_merge(
            compact('tradeLicense'),
            $locations
        ));
    }

    public function download(TradeLicense $tradeLicense)
    {
        $locations = $this->getLocations($tradeLicense);

        $html = view('trade-licenses.certificate', array_merge(
            compact('tradeLicense'),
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
            'Content-Disposition' => 'attachment; filename="Trade-License-'
                . $tradeLicense->license_no . '.pdf"',
        ]);
    }

    
public function verify(string $token)
{
    $tradeLicense = TradeLicense::where(
        'verification_token',
        $token
    )->firstOrFail();

    $union = DB::table('unions')
        ->where('id', $tradeLicense->union_code)
        ->first();

    $upazila = DB::table('upazilas')
        ->where('id', $tradeLicense->upazila_code)
        ->first();

    $district = DB::table('districts')
        ->where('id', $tradeLicense->district_code)
        ->first();

    $division = DB::table('divisions')
        ->where('id', $tradeLicense->division_code)
        ->first();

    return view('trade-licenses.verify', compact(
        'tradeLicense',
        'union',
        'upazila',
        'district',
        'division'
    ));
}


    private function getLocations(TradeLicense $tradeLicense): array
    {
        return [
            'division' => DB::table('divisions')
                ->where('id', $tradeLicense->division_code)
                ->first(['name', 'name_bn']),

            'district' => DB::table('districts')
                ->where('id', $tradeLicense->district_code)
                ->first(['name', 'name_bn']),

            'upazila' => DB::table('upazilas')
                ->where('id', $tradeLicense->upazila_code)
                ->first(['name', 'name_bn']),

            'union' => DB::table('unions')
                ->where('id', $tradeLicense->union_code)
                ->first(['name', 'name_bn']),
        ];
    }

    private function validateLicense(Request $request): array
    {
        return $request->validate([
            'expiry_date' => ['nullable', 'date', 'after_or_equal:issue_date'],
            'license_fee' => ['nullable', 'numeric', 'min:0'],
            'applicant_name' => ['required', 'string', 'max:150'],
            'applicant_name_bengali' => ['nullable', 'string', 'max:150'],
            'father_name' => ['nullable', 'string', 'max:150'],
            'father_name_bengali' => ['nullable', 'string', 'max:150'],
            'mother_name' => ['nullable', 'string', 'max:150'],
            'mother_name_bengali' => ['nullable', 'string', 'max:150'],
            'dob' => ['nullable', 'date'],
            'nid_number' => ['nullable', 'string', 'max:30'],
            'mobile' => ['required', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],

            'business_name' => ['required', 'string', 'max:200'],
            'business_name_bengali' => ['nullable', 'string', 'max:200'],
            'business_category' => ['nullable', 'string', 'max:150'],
            'business_subcategory' => ['nullable', 'string', 'max:150'],
            'business_type' => ['nullable', 'string', 'max:150'],
            'business_type_bengali' => ['nullable', 'string', 'max:150'],
            'ownership_type' => ['nullable', 'string', 'max:100'],
            'capital_amount' => ['nullable', 'numeric', 'min:0'],
            'business_start_date' => ['nullable', 'date'],
            'business_mobile' => ['nullable', 'string', 'max:20'],
            'business_email' => ['nullable', 'email', 'max:255'],

            'division_code' => [
                'required', 'integer', Rule::exists('divisions', 'id')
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

            'ward' => ['nullable', 'string', 'max:20'],
            'village' => ['nullable', 'string', 'max:150'],
            'village_bengali' => ['nullable', 'string', 'max:150'],
            'post_office' => ['nullable', 'string', 'max:150'],
            'post_code' => ['nullable', 'string', 'max:20'],
            'holding_no' => ['nullable', 'string', 'max:100'],
            'business_address' => ['required', 'string', 'max:1000'],

            'remarks' => ['nullable', 'string', 'max:2000'],
        ]);
    }
}