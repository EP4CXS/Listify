<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Admin\StoreDeanListerRequest;
use App\Http\Requests\Api\Admin\UpdateDeanListerRequest;
use App\Http\Resources\DeanListerResource;
use App\Models\DeanLister;
use App\Services\DeanListerService;
use App\Services\PublicationService;
use Illuminate\Http\JsonResponse;

class DeanListerController extends Controller
{
    public function __construct(
        public DeanListerService $deanListerService,
        public PublicationService $publicationService
    ) {
    }

    public function index(): JsonResponse
    {
        $deanListers = DeanLister::query()->with('department')->latest()->paginate(15);

        return response()->json([
            'success' => true,
            'message' => 'Dean listers fetched successfully.',
            'data' => DeanListerResource::collection($deanListers),
        ]);
    }

    public function store(StoreDeanListerRequest $request): JsonResponse
    {
        $deanLister = $this->deanListerService->create($request->validated(), $request->user());

        return response()->json([
            'success' => true,
            'message' => 'Dean lister created successfully.',
        ], 201);
    }

    public function show(DeanLister $deanLister): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Dean lister fetched successfully.',
            'data' => new DeanListerResource($deanLister->load('department')),
        ]);
    }

    public function update(UpdateDeanListerRequest $request, DeanLister $deanLister): JsonResponse
    {
        $updated = $this->deanListerService->update($deanLister, $request->validated(), $request->user());

        return response()->json([
            'success' => true,
            'message' => 'Dean lister updated successfully.',
            'data' => new DeanListerResource($updated),
        ]);
    }

    public function destroy(DeanLister $deanLister): JsonResponse
    {
        $this->deanListerService->delete($deanLister);

        return response()->json([
            'success' => true,
            'message' => 'Dean lister deleted successfully.',
        ]);
    }

    public function publish(DeanLister $deanLister): JsonResponse
    {
        $this->publicationService->dispatchPublish($deanLister);

        return response()->json([
            'success' => true,
            'message' => 'Publish job dispatched successfully.',
        ]);
    }
}
