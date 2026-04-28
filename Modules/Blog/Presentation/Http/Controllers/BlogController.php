<?php

declare(strict_types=1);

namespace Modules\Blog\Presentation\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Modules\Blog\Application\Actions\CreateBlogAction;
use Modules\Blog\Domain\Models\Blog;
use Modules\Blog\Presentation\Http\Data\SaveBlogData;
use Modules\Blog\Presentation\Http\Requests\SaveBlogRequest;
use Symfony\Component\HttpFoundation\Response;

final readonly class BlogController
{
    /**
     * @throws \Throwable
     */
    public function create(SaveBlogRequest $request, CreateBlogAction $action) : JsonResponse
    {
        $data = SaveBlogData::from($request);

        $action->execute($data);

        return response()->json(["message" => 'Sucessfully Added'], Response::HTTP_CREATED);
    }
}
