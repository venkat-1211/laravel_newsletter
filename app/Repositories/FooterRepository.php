<?php

namespace App\Repositories;

use App\Models\Footer;
use App\Repositories\Interfaces\FooterRepositoryInterface;

class FooterRepository implements FooterRepositoryInterface
{
    public function parentFind($id)
    {
        return Footer::where('layout_id', $id)->first();
    }

    public function store(array $data)
    {
        return Footer::create($data);
    }
}
