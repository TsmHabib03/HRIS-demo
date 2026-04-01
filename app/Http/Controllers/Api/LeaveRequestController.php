<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\LeaveRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LeaveRequestController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $requests = LeaveRequest::query()
            ->when($request->filled('employee_id'), fn ($q) => $q->where('employee_id', $request->integer('employee_id')))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')->value()))
            ->orderByDesc('id')
            ->paginate((int) $request->integer('per_page', 20));

        return response()->json($requests);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'leave_type_id' => ['required', 'exists:leave_types,id'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'days' => ['required', 'numeric', 'min:0.5'],
            'reason' => ['nullable', 'string'],
        ]);

        $leaveRequest = LeaveRequest::query()->create([
            ...$data,
            'status' => 'pending',
        ]);

        AuditLog::record('leave_request_created', $leaveRequest, [], $leaveRequest->toArray());

        return response()->json([
            'message' => 'Leave request submitted.',
            'data' => $leaveRequest,
        ], 201);
    }

    public function approve(Request $request, LeaveRequest $leaveRequest): JsonResponse
    {
        $before = $leaveRequest->toArray();

        $leaveRequest->update([
            'status' => 'approved',
            'reviewed_by' => $request->user()?->id,
            'reviewed_at' => now(),
        ]);

        AuditLog::record('leave_request_approved', $leaveRequest, $before, $leaveRequest->fresh()->toArray());

        return response()->json([
            'message' => 'Leave request approved.',
            'data' => $leaveRequest->fresh(),
        ]);
    }

    public function reject(Request $request, LeaveRequest $leaveRequest): JsonResponse
    {
        $before = $leaveRequest->toArray();

        $leaveRequest->update([
            'status' => 'rejected',
            'reviewed_by' => $request->user()?->id,
            'reviewed_at' => now(),
        ]);

        AuditLog::record('leave_request_rejected', $leaveRequest, $before, $leaveRequest->fresh()->toArray());

        return response()->json([
            'message' => 'Leave request rejected.',
            'data' => $leaveRequest->fresh(),
        ]);
    }
}
