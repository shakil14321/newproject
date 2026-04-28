<?php

declare(strict_types=1);

namespace Modules\Blog\Application\Actions;

use Illuminate\Support\Facades\DB;
use Modules\Blog\Infrastructure\Contracts\BlogRepositoryContract;
use Modules\Blog\Presentation\Http\Data\SaveBlogData;
use Modules\CrudActions;

final class CreateBlogAction extends CrudActions
{
    public function __construct(
        private readonly BlogRepositoryContract $blogs
    ){}

    /**
     * @throws \Throwable
     */
    public function execute(SaveBlogData $data): void
    {
        DB::transaction(function () use ($data) {

           $filesPath =  $this->upload($data->image);

            $this->blogs->create([
                "title" => $data->title,
                "description" => $data->description,
                "image" => $filesPath,
            ]);
        });
    }
}
