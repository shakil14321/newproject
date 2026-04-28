<?php

namespace Modules\Blog\Domain\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
#[Fillable(['title', 'description', 'image'])]
class Blog extends Model
{

}
