<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class CustomersController
{
    public function list(): JsonResponse{

        return response()->json([
            'customers' => UserResource::collection(
                User::where('role', 'client')->get()
            )
        ]);
    }
}
