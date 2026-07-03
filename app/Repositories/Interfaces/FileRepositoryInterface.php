<?php

namespace App\Repositories\Interfaces;

interface FileRepositoryInterface
{
    public function headerLogoUpload($request);

    public function updateHeaderLogo($request, $oldLogoName);
}
