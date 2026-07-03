<?php

namespace App\Repositories\Interfaces;

interface HeaderRepositoryInterface
{
    public function parentFind($id);

    public function store(array $data);
}
