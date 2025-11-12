<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserController extends Controller
{
    public function index() {
        $this->authorize('viewAny', User::class);
        return User::select('id','name','email','role','created_at')->paginate(20);
    }

    public function show(User $user) {
        $this->authorize('view', $user);
        return $user->only(['id','name','email','role','created_at','updated_at']);
    }

    public function update(\App\Http\Requests\UserUpdateRequest $req, User $user) {
        $this->authorize('update', $user);
        $data = $req->validated();
        if (isset($data['password'])) $data['password'] = Hash::make($data['password']);

        /** @var User $auth */
        $auth = auth('api')->user();
        if (isset($data['role']) && !$auth->isAdmin()) unset($data['role']);

        $user->update($data);
        return $user->only(['id','name','email','role']);
    }

    public function destroy(User $user) {
        $this->authorize('delete', $user);
        $user->delete();
        return response()->noContent();
    }
}
