<?php

namespace App\Http\Controllers;

abstract class Controller
{
    protected function authorizeSession(): bool
    {
        return session()->has('user_id');
    }
}
