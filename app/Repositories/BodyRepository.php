<?php

namespace App\Repositories;

use App\Models\Body;
use App\Repositories\Interfaces\BodyRepositoryInterface;

class BodyRepository implements BodyRepositoryInterface
{
    public function parentFind($id)
    {
        return Body::where('layout_id', $id)->first();
    }

    public function store(array $data)
    {
        return Body::create($data);
    }
}
