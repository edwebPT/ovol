<?php

namespace App\Http\Controllers;
use App\Http\Resources\UserResource;
use App\Models\User;

class CustomersController
{
    public function list(){
        $response = null;
        $clients = User::where('role', 'client')->get();

        if(!empty($clients)){
            foreach($clients as $client){ $response[] = new UserResource($client); }
        }

        return response()->json([
            'customers' => $response,
        ], 201);
    }
}
