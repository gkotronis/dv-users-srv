<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DvUserRoleMap;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DvUserRoleMapController extends Controller
{
    public function list(Request $request)
    {
        $query = DB::table('dv_user_role as ur')
            ->join('dv_users as u', 'u.id', '=', 'ur.dv_user_id')
            ->join('dv_roles as r', 'r.id', '=', 'ur.dv_role_id')
            ->select(
                'ur.id',
                'ur.dv_user_id',
                'u.username',
                'u.email',
                'ur.dv_role_id',
                'r.name as role_name',
                'ur.date_created',
                'ur.last_changed'
            )
            ->orderByDesc('ur.id');

        if ($request->filled('search')) {
            $term = $request->search;
            $query->where(function ($q) use ($term) {
                $q->where('u.username', 'like', "%{$term}%")
                  ->orWhere('u.email', 'like', "%{$term}%")
                  ->orWhere('r.name', 'like', "%{$term}%");
            });
        }

        $rows = $query->paginate($request->input('per_page', 10));

        return response()->json([
            'success' => true,
            'data' => $rows
        ]);
    }

    public function get($id)
    {
        $row = DB::table('dv_user_role as ur')
            ->join('dv_users as u', 'u.id', '=', 'ur.dv_user_id')
            ->join('dv_roles as r', 'r.id', '=', 'ur.dv_role_id')
            ->select(
                'ur.id',
                'ur.dv_user_id',
                'u.username',
                'u.email',
                'ur.dv_role_id',
                'r.name as role_name',
                'ur.date_created',
                'ur.last_changed'
            )
            ->where('ur.id', $id)
            ->first();

        if (!$row) {
            return response()->json([
                'success' => false,
                'message' => 'User role mapping not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $row
        ]);
    }

    public function create(Request $request)
    {
        $request->validate([
            'dv_user_id' => 'required|integer|exists:dv_users,id',
            'dv_role_id' => 'required|integer|exists:dv_roles,id',
        ]);

        DB::beginTransaction();

        try {
            $mapping = DvUserRoleMap::create([
                'dv_user_id' => $request->dv_user_id,
                'dv_role_id' => $request->dv_role_id,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'data' => $mapping
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'dv_user_id' => [
                'sometimes',
                'required',
                'integer',
                'exists:dv_users,id',
            ],
            'dv_role_id' => [
                'sometimes',
                'required',
                'integer',
                'exists:dv_roles,id',
            ],
        ]);

        DB::beginTransaction();

        try {
            $mapping = DvUserRoleMap::find($id);

            if (!$mapping) {
                return response()->json([
                    'success' => false,
                    'message' => 'User role mapping not found'
                ], 404);
            }

            $payload = $request->only(['dv_user_id', 'dv_role_id']);

            if (empty($payload)) {
                return response()->json([
                    'success' => false,
                    'message' => 'No fields to update'
                ], 422);
            }

            $nextUserId = $payload['dv_user_id'] ?? $mapping->dv_user_id;
            $nextRoleId = $payload['dv_role_id'] ?? $mapping->dv_role_id;

            $duplicate = DvUserRoleMap::where('dv_user_id', $nextUserId)
                ->where('dv_role_id', $nextRoleId)
                ->where('id', '!=', $mapping->id)
                ->exists();

            if ($duplicate) {
                return response()->json([
                    'success' => false,
                    'message' => 'This user-role mapping already exists'
                ], 422);
            }

            $mapping->update($payload);

            DB::commit();

            return response()->json([
                'success' => true,
                'data' => $mapping->fresh()
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function delete($id)
    {
        DB::beginTransaction();

        try {
            $mapping = DvUserRoleMap::find($id);

            if (!$mapping) {
                return response()->json([
                    'success' => false,
                    'message' => 'User role mapping not found'
                ], 404);
            }

            $mapping->delete();

            DB::commit();

            return response()->json([
                'success' => true
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
