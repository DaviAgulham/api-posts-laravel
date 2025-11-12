<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class PostPolicy
{
    public function viewAny(User $u): bool { return true; }
    public function view(User $u, Post $p): bool { return true; }
    public function create(User $u): bool { return true; }
    public function update(User $u, Post $p): bool { return $u->id === $p->user_id || $u->isAdmin(); }
    public function delete(User $u, Post $p): bool { return $u->id === $p->user_id || $u->isAdmin(); }
}
