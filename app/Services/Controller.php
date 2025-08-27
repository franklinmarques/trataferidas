<?php

namespace App\Services;

use PDO;

abstract class Controller
{
    protected PDO $pdo;
    protected Request $request;
    protected Session $session;
    protected CSRF_Protect $csrf;

    public function __construct()
    {
        $container = new Container();
        $this->pdo = $container->get('pdo');
        $this->request = $container->get('request');
        $this->session = $container->get('session');
        $this->csrf = $container->get('csrf');
    }
}