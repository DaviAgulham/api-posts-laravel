<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\Response;

class UserPolicy
{
    public function viewAny(User $u): bool { return true; }
    public function view(User $auth, User $target): bool { return true; }
    public function update(User $auth, User $target): bool { return $auth->id === $target->id || $auth->isAdmin(); }
    public function delete(User $auth, User $target): bool { return $auth->id === $target->id || $auth->isAdmin(); }
}
