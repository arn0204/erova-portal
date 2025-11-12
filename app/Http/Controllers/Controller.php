<?php

namespace App\Http\Controllers;

use App\Http\Traits\HelpersForRedirects;
use App\Http\Traits\HelpersForViews;
use Illuminate\Foundation\Validation\ValidatesRequests;

abstract class Controller
{
    use ValidatesRequests;
    use HelpersForRedirects;
    use HelpersForViews;
}
