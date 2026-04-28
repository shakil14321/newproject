<?php

namespace Modules;

use Illuminate\Http\UploadedFile;

class CrudActions
{
    public function upload(UploadedFile $image): string
    {
        return "public/logo.png";
    }
}
