<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\DeanLister;
use App\Models\Department;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DeanListerBrowseController extends Controller
{
    public function index(Request $request): View
    {
        $deanListers = DeanLister::query()
            ->with('department')
            ->where('status', 'published')
            ->when($request->filled('department_id'), fn ($query) => $query->where('department_id', $request->integer('department_id')))
            ->when($request->filled('search'), function ($query) use ($request): void {
                $search = $request->string('search');
                $query->where(function ($builder) use ($search): void {
                    $builder->where('student_name', 'like', "%{$search}%")
                        ->orWhere('student_number', 'like', "%{$search}%");
                });
            })
            ->latest('published_at')
            ->paginate(10)
            ->withQueryString();

        return view('student.dean-listers.index', [
            'deanListers' => $deanListers,
            'departments' => Department::query()->orderBy('name')->get(),
        ]);
    }

    public function latest(): View
    {
        $latest = DeanLister::query()->with('department')->where('status', 'published')->latest('published_at')->first();

        return view('student.dean-listers.latest', compact('latest'));
    }

    public function show(DeanLister $deanLister): View
    {
        abort_unless($deanLister->status === 'published', 404);
        $deanLister->load('department');

        return view('student.dean-listers.show', compact('deanLister'));
    }
}
