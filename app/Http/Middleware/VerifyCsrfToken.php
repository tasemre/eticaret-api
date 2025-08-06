<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    // Buraya özel CSRF istisnaları ekleyebilirsin
    protected $except = [
        //
    ];
}