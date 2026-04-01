<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Position;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PositionController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $positions = Position::query()
            ->orderBy('name')
            ->paginate((int) $request->integer('per_page', 20));

        return response()->json($positions);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'department_id' => ['nullable', 'exists:departments,id'],
            'name' => ['required', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:30', 'unique:positions,code'],
            'description' => ['nullable', 'string'],
        ]);

        $position = Position::query()->create($data);
        AuditLog::record('position_created', $position, [], $position->toArray());

        return response()->json([
            'message' => 'Position created.',
            'data' => $position,
        ], 201);
    }

    public function update(Request $request, Position $position): JsonResponse
    {
        $before = $position->toArray();

        $data = $request->validate([
            'department_id' => ['nullable', 'exists:departments,id'],
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:30', 'unique:positions,code,'.$position->id],
            'description' => ['nullable', 'string'],
        ]);

        $position->update($data);
        AuditLog::record('position_updated', $position, $before, $position->fresh()->toArray());

        return response()->json([
            'message' => 'Position updated.',
            'data' => $position->fresh(),
        ]);
    }

    public function destroy(Position $position): JsonResponse
    {
        $snapshot = $position->toArray();
        $position->delete();

        AuditLog::record('position_deleted', null, $snapshot, []);

        return response()->json([
            'message' => 'Position deleted.',
        ]);
    }
}
