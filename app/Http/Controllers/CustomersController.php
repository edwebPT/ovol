<?php

namespace App\Http\Controllers;
use App\Http\Resources\UserResource;
use App\Models\User;

class CustomersController
{
    public function list(){

        return response()->json([
            'customers' => UserResource::collection(
                User::where('role', 'client')->get()
            )
        ]);
    }
}
