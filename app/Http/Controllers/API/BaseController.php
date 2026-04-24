<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

use App\Traits\ApiResponse;

class BaseController extends Controller
{
    use ApiResponse;
    use AuthorizesRequests;
}
