<?php

namespace Modules\Blog\Infrastructure\Contracts;

use Modules\Blog\Presentation\Http\Data\SaveBlogData;

interface BlogRepositoryContract
{
    public function create(array $attributes) :void;
}
