<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreDeanListerRequest;
use App\Http\Requests\Admin\UpdateDeanListerRequest;
use App\Models\DeanLister;
use App\Models\Department;
use App\Services\DeanListerService;
use App\Services\PublicationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DeanListerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function __construct(
        public DeanListerService $deanListerService,
        public PublicationService $publicationService
    ) {
    }

    public function index(Request $request): View
    {
        $deanListers = DeanLister::query()
            ->with('department')
            ->when($request->filled('department_id'), fn ($query) => $query->where('department_id', $request->integer('department_id')))
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->when($request->filled('search'), function ($query) use ($request): void {
                $search = $request->string('search');
                $query->where(fn ($builder) => $builder
                    ->where('student_name', 'like', "%{$search}%")
                    ->orWhere('student_number', 'like', "%{$search}%"));
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.dean-listers.index', [
            'deanListers' => $deanListers,
            'departments' => Department::query()->orderBy('name')->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.dean-listers.create', [
            'departments' => Department::query()->orderBy('name')->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreDeanListerRequest $request): RedirectResponse
    {
        $this->deanListerService->create($request->validated(), $request->user());

        return redirect()->route('admin.dean-listers.index')->with('success', 'Dean lister created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(DeanLister $deanLister): View
    {
        return view('admin.dean-listers.show', ['deanLister' => $deanLister->load('department')]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(DeanLister $deanLister): View
    {
        return view('admin.dean-listers.edit', [
            'deanLister' => $deanLister,
            'departments' => Department::query()->orderBy('name')->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateDeanListerRequest $request, DeanLister $deanLister): RedirectResponse
    {
        $this->deanListerService->update($deanLister, $request->validated(), $request->user());

        return redirect()->route('admin.dean-listers.index')->with('success', 'Dean lister updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DeanLister $deanLister): RedirectResponse
    {
        $this->deanListerService->delete($deanLister);

        return redirect()->route('admin.dean-listers.index')->with('success', 'Dean lister deleted successfully.');
    }

    public function publish(DeanLister $deanLister): RedirectResponse
    {
        $this->publicationService->dispatchPublish($deanLister);

        return redirect()->route('admin.dean-listers.index')->with('success', 'Publish job was queued successfully.');
    }
}
