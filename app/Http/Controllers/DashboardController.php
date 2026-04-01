<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        return view('dashboard.index', [
            'csrfToken' => csrf_token(),
            'school'    => config('soalai.school.name', 'SMP YPPGI Bethani Bomou'),
            'year'      => config('soalai.school.year', '2024/2025'),
            'mapelList' => config('soalai.mapel', []),
        ]);
    }

    public function logout(Request $request): RedirectResponse
    {
        auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}