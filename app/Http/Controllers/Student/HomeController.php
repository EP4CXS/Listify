<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\DeanLister;
use App\Models\Department;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('student.home', [
            'latestDeanListers' => DeanLister::query()
                ->with('department')
                ->where('status', 'published')
                ->latest('published_at')
                ->take(6)
                ->get(),
            'departments' => Department::query()->withCount('deanListers')->get(),
            'latestAnnouncements' => Announcement::query()->where('status', 'published')->latest('published_at')->take(3)->get(),
        ]);
    }
}
