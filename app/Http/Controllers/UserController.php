<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Resources\UserResource;
use App\Http\Requests\PatchUserRequest;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $request->validate([
            'username' => 'sometimes|string|max:255',
            'email' => 'sometimes|string|max:255',
            'is_trashed' => 'sometimes|string|in:true,false',
        ]);

        $query = User::query();

        if ($request->filled('username')) {
            $query->where('username', 'like', '%' . $request->username . '%');
        }

        if ($request->filled('email')) {
            $query->where('email', 'like', '%' . $request->email . '%');
        }

        if ($request->input('is_trashed') === 'true') {
        $query->onlyTrashed();
        }

        return UserResource::collection($query->get());
    }

    public function show($id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json([
                'message' => 'Usuario no encontrado'
            ], 404);
        }

        return UserResource::make($user);
    }

    // PUT → actualización completa
    public function update(UpdateUserRequest $request, $id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json([
                'message' => 'Usuario no encontrado'
            ], 404);
        }

        $user->update($request->validated());

        return UserResource::make($user);
    }



   
    // PATCH → actualización parcial
    public function patch(PatchUserRequest $request, $id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json([
                'message' => 'Usuario no encontrado'
            ], 404);
        }

        $user->update($request->validated());

        return UserResource::make($user);
    }


    public function destroy($id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json([
                'message' => 'Usuario no encontrado'
            ], 404);
        }

        $user->delete();

        return response()->json([
            'message' => 'Usuario eliminado correctamente'
        ], 200);
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUserRequest $request)
    {
        $data = $request->validated();
        $data['password'] = Str::random(8); // Le colocamos una contraseña por defecto

        if (!isset($data['hiring_date'])) {
        $data['hiring_date'] = now()->toDateString();
    }

        $user = User::create($data);
        
        return response()->json(UserResource::make($user), 201);
    }

    public function restore($id)
{
    $user = User::onlyTrashed()->find($id);

    if (!$user) {
        return response()->json([
            'message' => 'Usuario no encontrado'
        ], 404);
    }

    $user->restore();

    return response()->json([
        'message' => 'Usuario restaurado correctamente.'
    ]);
}

}

    

