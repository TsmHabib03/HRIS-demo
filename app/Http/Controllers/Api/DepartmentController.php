<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Department;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $departments = Department::query()
            ->orderBy('name')
            ->paginate((int) $request->integer('per_page', 20));

        return response()->json($departments);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:30', 'unique:departments,code'],
            'description' => ['nullable', 'string'],
        ]);

        $department = Department::query()->create($data);
        AuditLog::record('department_created', $department, [], $department->toArray());

        return response()->json([
            'message' => 'Department created.',
            'data' => $department,
        ], 201);
    }

    public function update(Request $request, Department $department): JsonResponse
    {
        $before = $department->toArray();

        $data = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:30', 'unique:departments,code,'.$department->id],
            'description' => ['nullable', 'string'],
        ]);

        $department->update($data);
        AuditLog::record('department_updated', $department, $before, $department->fresh()->toArray());

        return response()->json([
            'message' => 'Department updated.',
            'data' => $department->fresh(),
        ]);
    }

    public function destroy(Department $department): JsonResponse
    {
        $snapshot = $department->toArray();
        $department->delete();

        AuditLog::record('department_deleted', null, $snapshot, []);

        return response()->json([
            'message' => 'Department deleted.',
        ]);
    }
}
