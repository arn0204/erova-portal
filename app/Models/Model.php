<?php

namespace App\Models;

use App\Models\Traits\LocalDates;

abstract class Model extends \Illuminate\Database\Eloquent\Model
{
    use LocalDates;
}
