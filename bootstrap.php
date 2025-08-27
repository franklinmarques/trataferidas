<?php

const ROOT_PATH = __DIR__;

include ROOT_PATH . '/vendor/autoload.php';

Dotenv\Dotenv::createImmutable(ROOT_PATH)->safeLoad();

require ROOT_PATH . '/app/config.php';
