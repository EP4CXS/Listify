<?php

namespace App\Http\Controllers\Api\Student;

use App\Http\Controllers\Controller;
use App\Http\Resources\DeanListerResource;
use App\Models\DeanLister;
use App\Models\Department;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DeanListerController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $deanListers = DeanLister::query()
            ->with('department')
            ->where('status', 'published')
            ->when($request->filled('search'), function ($query) use ($request): void {
                $search = $request->string('search');
                $query->where(fn ($builder) => $builder
                    ->where('student_name', 'like', "%{$search}%")
                    ->orWhere('student_number', 'like', "%{$search}%"));
            })
            ->when($request->filled('department_id'), fn ($query) => $query->where('department_id', $request->integer('department_id')))
            ->latest('published_at')
            ->paginate(15);

        return response()->json([
            'success' => true,
            'message' => 'Published dean listers fetched successfully.',
            'data' => DeanListerResource::collection($deanListers),
        ]);
    }

    public function latest(): JsonResponse
    {
        $latest = DeanLister::query()->with('department')->where('status', 'published')->latest('published_at')->first();

        return response()->json([
            'success' => true,
            'message' => 'Latest dean lister fetched successfully.',
            'data' => $latest ? new DeanListerResource($latest) : null,
        ]);
    }

    public function byDepartment(Department $department): JsonResponse
    {
        $deanListers = DeanLister::query()->with('department')
            ->where('status', 'published')
            ->where('department_id', $department->id)
            ->latest('published_at')
            ->paginate(15);

        return response()->json([
            'success' => true,
            'message' => 'Department dean listers fetched successfully.',
            'data' => DeanListerResource::collection($deanListers),
        ]);
    }

    public function show(DeanLister $deanLister): JsonResponse
    {
        if ($deanLister->status !== 'published') {
            return response()->json([
                'success' => false,
                'message' => 'Dean lister not found.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Dean lister fetched successfully.',
            'data' => new DeanListerResource($deanLister->load('department')),
        ]);
    }
}
