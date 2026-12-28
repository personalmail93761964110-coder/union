<?php

namespace App\Http\Controllers;

use App\Models\DeathRecord;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DeathRecordController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $deaths = DeathRecord::with('registrar')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('deceased_name', 'like', "%{$search}%")
                        ->orWhere('family_contact', 'like', "%{$search}%")
                        ->orWhere('village', 'like', "%{$search}%");
                });
            })
            ->latest('registration_date')
            ->paginate(15)
            ->withQueryString();

        return view('deaths.index', compact('deaths', 'search'));
    }

    public function create(): View
    {
        return view('deaths.create');
    }

    public function certificate(DeathRecord $death): View
    {
        return view('deaths.certificate', compact('death'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'deceased_name' => ['required', 'string', 'max:100'],
            'dod' => ['required', 'date', 'before_or_equal:today'],
            'gender' => ['required', 'in:Male,Female,Other'],
            'age' => ['required', 'integer', 'between:0,150'],
            'cause_of_death' => ['required', 'string'],
            'family_contact' => ['required', 'string', 'max:100'],
            'next_of_kin' => ['nullable', 'string', 'max:100'],
            'village' => ['required', 'string', 'max:100'],
            'sector' => ['required', 'string', 'max:100'],
        ]);

        $validated['registered_by'] = $request->user()->id;
        DeathRecord::create($validated);

        return redirect()->route('deaths.index')->with('status', 'Death record registered.');
    }
}
