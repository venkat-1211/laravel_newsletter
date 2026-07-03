<?php

namespace App\Repositories;

use App\Models\Header;
use App\Repositories\Interfaces\HeaderRepositoryInterface;

class HeaderRepository implements HeaderRepositoryInterface
{
    public function parentFind($id)
    {
        return Header::where('layout_id', $id)->first();
    }

    public function store(array $data)
    {
        return Header::create($data);
    }
}
