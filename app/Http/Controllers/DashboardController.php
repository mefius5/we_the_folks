<?php

namespace App\Http\Controllers;

use App\Models\Advertisement;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $advertisements = Advertisement::query()
            ->withCount([
                'events as impressions_count' => fn ($q) => $q->where('type', 'impression'),
                'events as clicks_count' => fn ($q) => $q->where('type', 'click'),
            ])
            ->latest()
            ->get();

        return view('dashboard', compact('advertisements'));
    }
}
