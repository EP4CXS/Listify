<?php

namespace App\Services;

use App\Models\Department;

class DepartmentService
{
    /**
     * @param array{name: string, code: string, description?: string|null} $payload
     */
    public function create(array $payload): Department
    {
        return Department::query()->create($payload);
    }

    /**
     * @param array{name: string, code: string, description?: string|null} $payload
     */
    public function update(Department $department, array $payload): Department
    {
        $department->update($payload);

        return $department->refresh();
    }
}
