<?php

namespace App\Services;

use App\Models\DeanLister;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;

class DeanListerService
{
    public function __construct(
        public MediaUploadService $mediaUploadService,
        public PublicationService $publicationService
    ) {
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function create(array $payload, User $actor): DeanLister
    {
        /** @var UploadedFile|null $image */
        $image = $payload['image'] ?? null;
        $imagePath = $this->mediaUploadService->uploadDeanListerImage($image);

        $deanLister = DeanLister::query()->create([
            ...Arr::except($payload, ['image']),
            'image_path' => $imagePath,
            'created_by' => $actor->id,
            'updated_by' => $actor->id,
        ]);

        if ($deanLister->status === 'published') {
            $this->publicationService->dispatchPublish($deanLister);
        }

        return $deanLister->load('department');
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function update(DeanLister $deanLister, array $payload, User $actor): DeanLister
    {
        /** @var UploadedFile|null $image */
        $image = $payload['image'] ?? null;
        $imagePath = $this->mediaUploadService->uploadDeanListerImage($image, $deanLister->image_path);

        $deanLister->update([
            ...Arr::except($payload, ['image']),
            'image_path' => $imagePath,
            'updated_by' => $actor->id,
        ]);

        if ($deanLister->status === 'published' && ! $deanLister->published_at) {
            $this->publicationService->dispatchPublish($deanLister);
        }

        return $deanLister->refresh()->load('department');
    }

    public function delete(DeanLister $deanLister): void
    {
        $this->mediaUploadService->deleteImage($deanLister->image_path);
        $deanLister->delete();
    }
}
