<?php

namespace App\Repositories;

use App\Repositories\Interfaces\FileRepositoryInterface;
use Illuminate\Support\Facades\Storage;

class FileRepository implements FileRepositoryInterface
{
    public function headerLogoUpload($request)
    {
        // Handle Logo File Upload
        $logoFileName = null;

        if ($request->hasFile('header_logo_file')) {
            $logoFile = $request->file('header_logo_file');

            // Generate a unique name for the file
            $logoFileName = time().'_'.$logoFile->getClientOriginalName();

            // Store the logo file in the public storage folder
            $logoFile->storeAs('public/logos', $logoFileName);
        }

        return $logoFileName;
    }

    public function updateHeaderLogo($request, $oldLogoName)
    {
        if ($request->hasFile('header_logo_file')) {
            $logoFile = $request->file('header_logo_file');

            // Generate a unique name for the new logo
            $logoFileName = time().'_'.$logoFile->getClientOriginalName();

            // Store the new logo file
            $logoFile->storeAs('public/logos', $logoFileName);

            // Delete the old logo (if it exists)
            if ($oldLogoName && Storage::exists('public/logos/'.$oldLogoName)) {
                Storage::delete('public/logos/'.$oldLogoName);
            }
        }

        if (!isset($logoFileName) && empty($logoFileName)) {
            $logoFileName = $oldLogoName;
        }

        return $logoFileName;
    }
}
