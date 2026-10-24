<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::all();

        return response()->json([
            'users' => $users
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UserRequest $request)
    {
        try {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'role_id' => 1,
                'statut' => 'Actif',
                'password' => Hash::make($request->password),
            ]);

            return response()->json([
                'message' => 'Utilisateur enregistré avec succès',
                'status' => 'success',
                'user' => $user,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'status' => 'error',
            ]);
        }
    }
    public function updatePassword(Request $request, string $id): JsonResponse
    {
        $validate = $request->validate([
            'password' => 'required',
            'newPassword' => 'required',
        ]);
        try {
            $findUser = User::find($id);

            if (!Hash::check($validate['password'], $findUser->password)) {
                return response()->json([
                    'message' => 'Ancien Mot de passe incorrect',
                ], JsonResponse::HTTP_UNAUTHORIZED);
            }
            $findUser->update([
                'password' => Hash::make($validate['newPassword']),
            ]);
            return response()->json([
                'message' => 'Mot de passe mis à jour avec succès',
                'status' => 'success',
                'user' => $findUser,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'status' => 'error',
            ]);
        }
    }



    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validate = $request->validate([
            'name' => 'required',
            'email' => 'required',
            'statut' => 'required',
        ]);

        try {
            $user = User::find($id);
            $user->update(
                [
                    'name' => $validate['name'],
                    'email' => $validate['email'],
                    'statut' => $validate['statut'],
                ]
            );
            return response()->json([
                'message' => 'Utilisateur mis à jour avec succès',
                'status' => 'success',
                'user' => $user,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'status' => 'error',
            ]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
