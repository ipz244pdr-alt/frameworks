<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TokenController extends Controller
{
    public function index()
    {
        return response()->json([
            ['id' => 1, 'token' => 'jwt_access_token_example_123', 'type' => 'access', 'status' => 'active'],
            ['id' => 2, 'token' => 'jwt_refresh_token_example_456', 'type' => 'refresh', 'status' => 'expired']
        ], 200);
    }

    public function store(Request $request)
    {

        $type = $request->input('type', 'access');
        
        return response()->json([
            'message' => 'Token created successfully!',
            'data' => [
                'id' => rand(3, 999),
                'token' => bin2hex(random_bytes(16)),
                'type' => $type,
                'status' => 'active'
            ]
        ], 201);
    }

    public function show($id)
    {
        return response()->json([
            'id' => (int)$id,
            'token' => 'mocked_token_data_for_id_' . $id,
            'type' => 'access',
            'status' => 'active'
        ], 200);
    }

    public function update(Request $request, $id)
    {
        return response()->json([
            'message' => "Token with ID {$id} updated successfully",
            'updated_data' => $request->all()
        ], 200);
    }

    public function destroy($id)
    {
        return response()->json([
            'message' => "Token with ID {$id} has been revoked and deleted"
        ], 200);
    }
}