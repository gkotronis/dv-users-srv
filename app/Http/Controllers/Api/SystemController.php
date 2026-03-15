<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class SystemController extends Controller
{

    public function dbCheck()
    {
        try {

            DB::connection()->getPdo();

            return response()->json([
                'success'=>true,
                'message'=>'Database connected successfully1'
            ]);

        } catch (\Exception $e){

            return response()->json([
                'success'=>false,
                'message'=>'Database connection failed'
            ]);
        }
    }
}