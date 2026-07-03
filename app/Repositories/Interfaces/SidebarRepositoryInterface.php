<?php

namespace App\Repositories\Interfaces;

interface SidebarRepositoryInterface
{
    public function parentFind($id);

    public function store(array $data);
}
