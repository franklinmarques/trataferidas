<?php

namespace App\Services;

class Session
{
    public function get($data)
    {
        return $_SESSION['user'][$data] ?? null;
    }

    public function set($data, $value = null): void
    {
        $_SESSION['user'][$data] = $value;
    }
}