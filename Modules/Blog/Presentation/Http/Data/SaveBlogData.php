<?php

namespace Modules\Blog\Presentation\Http\Data;

use Illuminate\Http\UploadedFile;
use Spatie\LaravelData\Data;

class SaveBlogData extends Data
{
    public function __construct(
        public string $title,
        public string $description,
        public UploadedFile $image
    ){}

}
