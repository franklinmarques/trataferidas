<?php

namespace App\Services;

class Request
{
    public function isAJAX(): bool
    {
        $headers = apache_request_headers();
        return strtolower($headers['X-Requested-With'] ?? null) === 'xmlhttprequest';
    }

    public function getGet(?string $key = null, $default = null)
    {
        return is_null($key) ? $_GET : ($_GET[$key] ?? $default);
    }

    public function getPost(?string $key = null, $default = null)
    {
        return is_null($key) ? $_POST : $_POST[$key] ?? $default;
    }

    public function getPut(?string $key = null, $default = null)
    {
        return is_null($key) ? $_POST : ($_PUT[$key] ?? $default);
    }

    public function getDelete(?string $key = null, $default = null)
    {
        return is_null($key) ? $_POST : ($_DELETE[$key] ?? $default);
    }
}