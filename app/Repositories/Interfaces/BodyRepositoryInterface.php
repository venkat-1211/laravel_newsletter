<?php

namespace App\Repositories\Interfaces;

interface BodyRepositoryInterface
{
    public function parentFind($id);

    public function store(array $data);
}
