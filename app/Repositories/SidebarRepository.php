<?php

namespace App\Repositories;

use App\Models\Sidebar;
use App\Repositories\Interfaces\SidebarRepositoryInterface;

class SidebarRepository implements SidebarRepositoryInterface
{
    public function parentFind($id)
    {
        return Sidebar::where('layout_id', $id)->first();
    }

    public function store(array $data)
    {
        return Sidebar::create($data);
    }
}
