<?php

namespace App\Repositories;

use App\Models\User;
use App\Repositories\Interfaces\UserRepositoryInterface;

class UserRepository implements UserRepositoryInterface
{
    public function superAdminId()
    {
        return User::whereHas('roles', function ($query) {
            $query->where('name', 'Super Admin');  // Replace with your actual role name
        })->pluck('id');
    }
}
