<?php

declare(strict_types=1);

namespace Modules\Blog\Infrastructure\Repositories;

use Illuminate\Support\Collection;
use Modules\Blog\Domain\Models\Blog;
use Modules\Blog\Infrastructure\Contracts\BlogRepositoryContract;
final readonly class BlogRepository implements BlogRepositoryContract
{
    public function create(array $attributes): void
    {
        Blog::create($attributes);
    }

    public function get() : Collection
    {
        return DB::raw('SELECT * FROM blog ORDER BY created_at DESC');
    }
}
