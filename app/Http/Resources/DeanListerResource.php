<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DeanListerResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'student_name' => $this->student_name,
            'student_number' => $this->student_number,
            'email' => $this->email,
            'department' => [
                'id' => $this->department?->id,
                'name' => $this->department?->name,
                'code' => $this->department?->code,
            ],
            'course' => $this->course,
            'year_level' => $this->year_level,
            'semester' => $this->semester,
            'school_year' => $this->school_year,
            'gpa' => $this->gpa,
            'remarks' => $this->remarks,
            'status' => $this->status,
            'published_at' => $this->published_at,
            'image_url' => $this->image_path ? asset("storage/{$this->image_path}") : asset('images/placeholders/dean-lister.svg'),
            'created_at' => $this->created_at,
        ];
    }
}
