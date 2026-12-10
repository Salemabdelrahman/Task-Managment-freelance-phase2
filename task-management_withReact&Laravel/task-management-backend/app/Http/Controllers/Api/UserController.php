<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();

        // Only admins can view all users
        if (!$user->isAdmin()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $users = User::select(['id', 'name', 'email', 'personal_email', 'role', 'mobile', 'avatar_url', 'created_at', 'updated_at'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($users);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        // Only admins can create users
        if (!$user->isAdmin()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
            'role' => 'nullable|in:user,admin,viewer',
            'mobile' => 'nullable|string|regex:/^\+?[0-9 ]{6,15}$/',
            'personal_email' => 'nullable|email',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 400);
        }

        $newUser = User::create([
            'name' => $request->name,
            'email' => strtolower($request->email),
            'password' => Hash::make($request->password),
            'role' => $request->role ?? 'user',
            'mobile' => $request->mobile,
            'personal_email' => $request->personal_email,
        ]);

        return response()->json($newUser, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $user = Auth::user();

        // Only admins can view any user, or users can view themselves
        if (!$user->isAdmin() && $user->id != $id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $targetUser = User::select(['id', 'name', 'email', 'personal_email', 'role', 'mobile', 'avatar_url', 'created_at', 'updated_at'])
            ->findOrFail($id);

        return response()->json($targetUser);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $user = Auth::user();
        $targetUser = User::findOrFail($id);

        // Only admins can update any user, or users can update themselves
        if (!$user->isAdmin() && $user->id != $id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|string|email|max:255|unique:users,email,' . $id,
            'password' => 'sometimes|string|min:6',
            'role' => 'sometimes|in:user,admin,viewer',
            'mobile' => 'nullable|string|regex:/^\+?[0-9 ]{6,15}$/',
            'personal_email' => 'nullable|email',
            'avatar_url' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 400);
        }

        $updateData = $request->only(['name', 'email', 'role', 'mobile', 'personal_email', 'avatar_url']);

        // Only admins can change roles
        if (!$user->isAdmin() && $request->has('role')) {
            unset($updateData['role']);
        }

        if ($request->has('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        if ($request->has('email')) {
            $updateData['email'] = strtolower($request->email);
        }

        $targetUser->update($updateData);

        return response()->json($targetUser);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = Auth::user();

        // Only admins can delete users
        if (!$user->isAdmin()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        // Prevent admin from deleting themselves
        if ($user->id == $id) {
            return response()->json(['message' => 'Cannot delete your own account'], 400);
        }

        $targetUser = User::findOrFail($id);
        $targetUser->delete();

        return response()->json(['message' => 'User deleted successfully']);
    }
}
