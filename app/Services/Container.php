<?php

namespace App\Services;

use Psr\Container\ContainerInterface;

class Container implements ContainerInterface
{
    private static array $instances = [];
    private static array $config = [];

    public function get(string $id = '')
    {
        if (strlen($id) == 0) {
            throw new NotFoundException();
        }
        if (!$this->has($id)) {
            exit($id);
            throw new ContainerException();
        }
        self::$instances[$id] ??= $this->createInstance($id);
        return self::$instances[$id];
    }

    public function has(string $id): bool
    {
        return array_key_exists($id, self::$config);
    }

    private function createInstance(string $id)
    {
        $config = self::$config[$id];
        if (is_array($config)) {
            $key = key($config);
            $args = $config[$key];
            $config = $key;
        } else {
            $args = [];
        }
        return new $config(...$args);
    }
}