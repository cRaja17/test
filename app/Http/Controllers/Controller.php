<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

/**
 * Base Controller class cho tất cả controllers trong ứng dụng
 * Kế thừa từ Laravel BaseController và sử dụng các trait cần thiết
 */
class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;
}
