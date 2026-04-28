<?php

use Modules\Blog\Presentation\Http\Controllers\BlogController;

Route::post('blog/post', [BlogController::class, 'create']);
