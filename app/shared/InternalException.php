<?php

namespace App\shared;

use Illuminate\Http\JsonResponse;

class InternalException {


    public function __construct(){}


    public static function exceptionJson(\Exception $e): JsonResponse{

        return response()->json([
            'status' => false,
            'message' => 'Internal Server Error',
            'warning' => $e->getMessage(),
            'code' => 500
        ],500);
    }

}

?>