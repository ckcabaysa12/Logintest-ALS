<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // List all users (Only Admin and Owner)
    public function index(Request $request)
    {
        if ($request->user()->role !== 'admin' && $request->user()->role !== 'owner') {
            return response()->json(['message' => 'Forbidden'], 403);
        }
        return response()->json(User::all());
    }

    // Create a new user (Only Admin and Owner)
    public function store(Request $request)
    {
        if ($request->user()->role !== 'admin' && $request->user()->role !== 'owner') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $data = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'role' => 'required|string'
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => $data['role']
        ]);

        return response()->json($user, 201);
    }

    // Delete a user (Only Admin and Owner)
    public function destroy(Request $request, $id)
    {
        if ($request->user()->role !== 'admin' && $request->user()->role !== 'owner') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $userToDelete = User::find($id);

        if (!$userToDelete) {
            return response()->json(['message' => 'User not found'], 404);
        }

        // Safety: Prevent deleting your own logged-in account
        if ($request->user()->id == $id) {
            return response()->json(['message' => 'You cannot delete yourself!'], 400);
        }

        $userToDelete->delete();
        return response()->json(['message' => 'User deleted successfully']);
    }
    public function update(Request $request, $id)
{
    $user = User::findOrFail($id);
    
    $data = $request->validate([
        'name' => 'string|max:255',
        'email' => 'email|unique:users,email,'.$id,
        'role' => 'string'
    ]);

    $user->update($data);

    return response()->json(['message' => 'User updated successfully', 'user' => $user]);
}
}