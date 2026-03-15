<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DvUserRole;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class DvUserRoleController extends Controller
{
    public function list(Request $request)
    {
        $query = DvUserRole::orderBy('id', 'desc');

        if ($request->filled('search')) {
            $term = $request->search;
            $query->where('name', 'like', "%{$term}%");
        }

        $roles = $query->paginate($request->input('per_page', 10));

        return response()->json([
            'success' => true,
            'data' => $roles
        ]);
    }

    public function get($id)
    {
        $role = DvUserRole::find($id);

        if (!$role) {
            return response()->json([
                'success' => false,
                'message' => 'Role not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $role
        ]);
    }

    public function create(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:dv_roles,name',
            'is_active' => 'nullable|integer|in:0,1'
        ]);

        DB::beginTransaction();

        try {
            $role = DvUserRole::create([
                'name' => $request->name,
                'is_active' => $request->input('is_active', 1)
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'data' => $role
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
            'name' => [
                'sometimes',
                'required',
                'string',
                'max:255',
                Rule::unique('dv_roles', 'name')->ignore($id)
            ],
            'is_active' => 'sometimes|integer|in:0,1'
        ]);

        DB::beginTransaction();

        try {
            $role = DvUserRole::find($id);

            if (!$role) {
                return response()->json([
                    'success' => false,
                    'message' => 'Role not found'
                ], 404);
            }

            $role->update($request->only(['name', 'is_active']));

            DB::commit();

            return response()->json([
                'success' => true,
                'data' => $role->fresh()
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
            $role = DvUserRole::find($id);

            if (!$role) {
                return response()->json([
                    'success' => false,
                    'message' => 'Role not found'
                ], 404);
            }

            DB::table('dv_user_role')->where('dv_role_id', $id)->delete();
            $role->delete();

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
