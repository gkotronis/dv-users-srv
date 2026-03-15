<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DvUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DvUserController extends Controller
{

    public function list(Request $request)
    {
        $query = DvUser::orderByDesc('id');

        if ($request->filled('search')) {
            $term = $request->search;
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', "%{$term}%")
                  ->orWhere('username', 'like', "%{$term}%")
                  ->orWhere('email', 'like', "%{$term}%");
            });
        }

        $users = $query->paginate($request->input('per_page', 10));

        return response()->json([
            'success' => true,
            'data' => $users
        ]);
    }

    public function get($id)
    {
        $user = DvUser::find($id);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $user
        ]);
    }

    public function create(Request $request)
    {
        $request->validate([
            'username'=>'required',
            'password'=>'required',
            'email'=>'required|email'
        ]);

        DB::beginTransaction();

        try {

            $user = DvUser::create([
                'name'=>$request->name,
                'username'=>$request->username,
                'password'=>Hash::make($request->password),
                'email'=>$request->email,
                'is_active'=>1,
                'wp_users_ID'=>1
            ]);

            DB::commit();

            return response()->json([
                'success'=>true,
                'user'=>$user
            ]);

        } catch (\Exception $e){

            DB::rollBack();

            return response()->json([
                'success'=>false,
                'message'=>$e->getMessage()
            ],500);
        }
    }

    public function update(Request $request,$id)
    {

        DB::beginTransaction();

        try {

            $user = DvUser::findOrFail($id);

            $user->update([
                'name'=>$request->name,
                'email'=>$request->email
            ]);

            DB::commit();

            return response()->json([
                'success'=>true
            ]);

        } catch (\Exception $e){

            DB::rollBack();

            return response()->json([
                'success'=>false
            ]);
        }
    }

    public function delete($id)
    {
        DB::beginTransaction();

        try {

            DvUser::destroy($id);

            DB::commit();

            return response()->json([
                'success'=>true
            ]);

        } catch (\Exception $e){

            DB::rollBack();

            return response()->json([
                'success'=>false
            ]);
        }
    }
}