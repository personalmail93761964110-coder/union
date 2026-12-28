<?php

namespace App\Http\Controllers;

use App\Models\BirthRecord;
use App\Models\DeathRecord;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('dashboard', [
            'birthCount' => BirthRecord::count(),
            'deathCount' => DeathRecord::count(),
            'recentBirths' => BirthRecord::with('registrar')->latest('registration_date')->limit(5)->get(),
            'recentDeaths' => DeathRecord::with('registrar')->latest('registration_date')->limit(5)->get(),
        ]);
    }
}
