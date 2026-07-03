<?php

namespace App\Repositories;

use App\Models\Layout;
use App\Repositories\Interfaces\LayoutRepositoryInterface;

class LayoutRepository implements LayoutRepositoryInterface
{
    public function superAdminLayouts($superAdminId)
    {
        return Layout::where('user_id', $superAdminId)->get();
    }

    public function ownLayouts($userId)
    {
        return Layout::where('user_id', $userId)->activeLayouts()->get();   // this one is active layouts only fetch, now i am using for local query scope. codes are mention in Model.php
    }

    public function ownDrafts($userId)
    {
        return Layout::where('user_id', $userId)->draftLayouts()->get();   // this one is inactive layouts only fetch, now i am using for local query scope. codes are mention in Model.php
    }

    public function find($id)
    {
        return Layout::findOrFail($id);
    }

    public function findWithAllRelations($id)
    {
        return Layout::with(['header', 'sidebar', 'body', 'footer'])->find($id);
    }

    public function store(array $data)
    {
        return Layout::create($data);
    }
}
