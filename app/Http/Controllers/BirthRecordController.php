<?php

namespace App\Http\Controllers;

use App\Models\BirthRecord;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Spatie\Browsershot\Browsershot;
class BirthRecordController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $births = BirthRecord::with('registrar')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('child_name', 'like', "%{$search}%")
                        ->orWhere('birth_reg_no', 'like', "%{$search}%")
                        ->orWhere('mother_name', 'like', "%{$search}%")
                        ->orWhere('father_name', 'like', "%{$search}%");
                });
            })
            ->latest('registration_date')
            ->paginate(15)
            ->withQueryString();

        return view('births.index', compact('births', 'search'));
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

        return view('births.create', compact(
            'divisions',
            'districts',
            'upazilas',
            'unions',
            'wards'
        ));
    }

    public function districts($division): \Illuminate\Http\JsonResponse
    {
        return response()->json(
            DB::table('districts')
                ->where('division_id', $division)
                ->orderBy('name')
                ->get(['id', 'name', 'name_bn'])
        );
    }

    public function upazilas($district): \Illuminate\Http\JsonResponse
    {
        return response()->json(
            DB::table('upazilas')
                ->where('district_id', $district)
                ->orderBy('name')
                ->get(['id', 'name', 'name_bn'])
        );
    }

    public function unions($upazila): \Illuminate\Http\JsonResponse
    {
        return response()->json(
            DB::table('unions')
                ->where('upazila_id', $upazila)
                ->orderBy('name')
                ->get(['id', 'name', 'name_bn'])
        );
    }

    public function certificate(BirthRecord $birth): View
    {
        $division = DB::table('divisions')
            ->where('id', $birth->division_code)
            ->first(['name', 'name_bn']);

        $district = DB::table('districts')
            ->where('id', $birth->district_code)
            ->first(['name', 'name_bn']);

        $upazila = DB::table('upazilas')
            ->where('id', $birth->upazila_code)
            ->first(['name', 'name_bn']);

        $union = DB::table('unions')
            ->where('id', $birth->union_code)
            ->first(['name', 'name_bn']);

        return view('births.certificate', compact(
            'birth',
            'division',
            'district',
            'upazila',
            'union'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateBirth($request);

        $validated['registered_by'] = $request->user()->id;
        $validated['issuance_date'] = $validated['issuance_date'] ?? now()->toDateString();

        DB::transaction(function () use ($validated) {
            $year = (int) substr($validated['dob'], 0, 4);

            $lastSerial = BirthRecord::query()
                ->where('division_code', $validated['division_code'])
                ->where('district_code', $validated['district_code'])
                ->where('upazila_code', $validated['upazila_code'])
                ->where('union_code', $validated['union_code'])
                ->whereBetween('dob', [$year . '-01-01', $year . '-12-31'])
                ->orderByDesc('serial_no')
                ->lockForUpdate()
                ->value('serial_no');

            $serial = ((int) $lastSerial) + 1;

            if ($serial > 999) {
                throw new \RuntimeException(
                    'Birth registration serial is exhausted for this location and year.'
                );
            }

            $prefix = sprintf(
                '%04d%s%s%s%s',
                $year,
                str_pad((string) $validated['division_code'], 1, '0', STR_PAD_LEFT),
                str_pad((string) $validated['district_code'], 2, '0', STR_PAD_LEFT),
                str_pad((string) $validated['upazila_code'], 3, '0', STR_PAD_LEFT),
                str_pad((string) $validated['union_code'], 4, '0', STR_PAD_LEFT)
            );

            $validated['serial_no'] = $serial;
            $validated['birth_reg_no'] = $prefix
                . str_pad((string) $serial, 3, '0', STR_PAD_LEFT);

            BirthRecord::create($validated);
        }, 5);

        return redirect()
            ->route('births.index')
            ->with('status', 'Birth record registered.');
    }

    // Show existing birth record for editing
    public function edit(BirthRecord $birth): View
    {
        $divisions = DB::table('divisions')->orderBy('name')->get();

        $districts = DB::table('districts')
            ->where('division_id', $birth->division_code)
            ->orderBy('name')
            ->get();

        $upazilas = DB::table('upazilas')
            ->where('district_id', $birth->district_code)
            ->orderBy('name')
            ->get();

        $unions = DB::table('unions')
            ->where('upazila_id', $birth->upazila_code)
            ->orderBy('name')
            ->get();

        $wards = DB::table('wards')->orderBy('ward_number')->get();

        return view('births.edit', compact(
            'birth',
            'divisions',
            'districts',
            'upazilas',
            'unions',
            'wards'
        ));
    }

    // Update existing birth record
    public function update(Request $request, BirthRecord $birth): RedirectResponse
    {
        $validated = $this->validateBirth($request);

        // Do not regenerate registration number, serial or verification token.
        unset(
            $validated['birth_reg_no'],
            $validated['serial_no'],
            $validated['verification_token']
        );

        $birth->update($validated);

        return redirect()
            ->route('births.index')
            ->with('status', 'Birth record updated successfully.');
    }

    // Download birth certificate as PDF
// Download birth certificate as PDF using Chromium
public function download(BirthRecord $birth)
{
    $division = DB::table('divisions')
        ->where('id', $birth->division_code)
        ->first(['name', 'name_bn']);

    $district = DB::table('districts')
        ->where('id', $birth->district_code)
        ->first(['name', 'name_bn']);

    $upazila = DB::table('upazilas')
        ->where('id', $birth->upazila_code)
        ->first(['name', 'name_bn']);

    $union = DB::table('unions')
        ->where('id', $birth->union_code)
        ->first(['name', 'name_bn']);

    $html = view('births.certificate', compact(
        'birth',
        'division',
        'district',
        'upazila',
        'union'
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
        'Content-Disposition' => 'attachment; filename="Birth-Certificate-'
            . $birth->birth_reg_no . '.pdf"',
    ]);
}
    // Shared validation for creating and updating records
    private function validateBirth(Request $request): array
    {
        return $request->validate([
            'child_name' => ['required', 'string', 'max:100'],
            'name_bengali' => ['nullable', 'string', 'max:100'],
            'dob' => ['required', 'date', 'before_or_equal:today'],
            'gender' => ['required', 'in:Male,Female'],

            'mother_name' => ['required', 'string', 'max:100'],
            'mother_name_bengali' => ['nullable', 'string', 'max:100'],
            'mother_nationality' => ['required', 'string', 'max:100'],
            'father_name' => ['required', 'string', 'max:100'],
            'father_name_bengali' => ['nullable', 'string', 'max:100'],
            'father_nationality' => ['required', 'string', 'max:100'],

            'village' => ['required', 'string', 'max:100'],
            'village_bengali' => ['nullable', 'string', 'max:100'],
            'sector' => ['required', 'string', 'max:100'],
            'ward' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string', 'max:255'],
            'address_bengali' => ['nullable', 'string', 'max:255'],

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

            'hospital_name' => ['nullable', 'string', 'max:150'],
            'attendant_name' => ['nullable', 'string', 'max:150'],
            'registration_office' => ['required', 'string', 'max:150'],
            'issuance_date' => ['nullable', 'date', 'before_or_equal:today'],
        ]);
    }

    // Public QR verification
    public function verify(string $token): View
    {
        $birth = BirthRecord::where('verification_token', $token)
            ->firstOrFail();

        return view('births.verify', compact('birth'));
    }
}