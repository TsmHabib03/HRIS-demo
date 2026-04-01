<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Employee;
use App\Models\EmployeeStatusHistory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $employees = Employee::query()
            ->with(['department:id,name', 'position:id,name', 'manager:id,first_name,last_name'])
            ->orderBy('id', 'desc')
            ->paginate((int) $request->integer('per_page', 20));

        return response()->json($employees);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'user_id' => ['nullable', 'exists:users,id'],
            'employee_code' => ['required', 'string', 'max:50', 'unique:employees,employee_code'],
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'date_of_birth' => ['nullable', 'date'],
            'hire_date' => ['nullable', 'date'],
            'phone' => ['nullable', 'string', 'max:40'],
            'status' => ['nullable', 'string', 'max:30'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'position_id' => ['nullable', 'exists:positions,id'],
            'manager_id' => ['nullable', 'exists:employees,id'],
        ]);

        $employee = Employee::query()->create($data);

        EmployeeStatusHistory::query()->create([
            'employee_id' => $employee->id,
            'status' => $employee->status,
            'effective_date' => now()->toDateString(),
            'notes' => 'Initial status on employee creation',
            'changed_by' => $request->user()?->id,
        ]);

        AuditLog::record('employee_created', $employee, [], $employee->toArray());

        return response()->json([
            'message' => 'Employee created.',
            'data' => $employee,
        ], 201);
    }

    public function show(Employee $employee): JsonResponse
    {
        $employee->load(['department:id,name', 'position:id,name', 'manager:id,first_name,last_name']);

        return response()->json([
            'data' => $employee,
        ]);
    }

    public function update(Request $request, Employee $employee): JsonResponse
    {
        $before = $employee->toArray();

        $data = $request->validate([
            'user_id' => ['nullable', 'exists:users,id'],
            'employee_code' => ['sometimes', 'required', 'string', 'max:50', 'unique:employees,employee_code,'.$employee->id],
            'first_name' => ['sometimes', 'required', 'string', 'max:255'],
            'last_name' => ['sometimes', 'required', 'string', 'max:255'],
            'date_of_birth' => ['nullable', 'date'],
            'hire_date' => ['nullable', 'date'],
            'phone' => ['nullable', 'string', 'max:40'],
            'status' => ['sometimes', 'required', 'string', 'max:30'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'position_id' => ['nullable', 'exists:positions,id'],
            'manager_id' => ['nullable', 'exists:employees,id'],
        ]);

        $employee->update($data);

        if (array_key_exists('status', $data) && $before['status'] !== $data['status']) {
            EmployeeStatusHistory::query()->create([
                'employee_id' => $employee->id,
                'status' => $data['status'],
                'effective_date' => now()->toDateString(),
                'notes' => 'Status changed from API update',
                'changed_by' => $request->user()?->id,
            ]);
        }

        AuditLog::record('employee_updated', $employee, $before, $employee->fresh()->toArray());

        return response()->json([
            'message' => 'Employee updated.',
            'data' => $employee->fresh(),
        ]);
    }

    public function destroy(Employee $employee): JsonResponse
    {
        $snapshot = $employee->toArray();
        $employee->delete();

        AuditLog::record('employee_deleted', null, $snapshot, []);

        return response()->json([
            'message' => 'Employee deleted.',
        ]);
    }
}
