<?php

namespace App\Repositories\Interfaces;

interface LayoutRepositoryInterface
{
    public function superAdminLayouts($superAdminId);

    public function ownLayouts($userId);

    public function ownDrafts($userId);

    public function find($id);

    public function findWithAllRelations($id);

    public function store(array $data);
}
