<?php

namespace App\Repositories\Interfaces;

interface FooterRepositoryInterface
{
    public function parentFind($id);

    public function store(array $data);
}
