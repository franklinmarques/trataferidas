<?php

namespace App\Services;

use ReflectionClass;

class ContainerBuilder
{
    public static function build(array $config = []): void
    {
        $reflectedClass = new ReflectionClass(Container::class);
        $reflectedClass->setStaticPropertyValue('config', $config);
    }
}