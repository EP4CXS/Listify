<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DeanLister;
use App\Models\Department;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'totalDeanListers' => DeanLister::query()->count(),
            'publishedCount' => DeanLister::query()->where('status', 'published')->count(),
            'departmentCount' => Department::query()->count(),
            'recentDeanListers' => DeanLister::query()
                ->with('department')
                ->latest()
                ->take(8)
                ->get(),
        ]);
    }
}
