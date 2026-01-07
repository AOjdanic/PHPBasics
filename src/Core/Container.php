<?php

namespace App\Core;

use ReflectionClass;

class Container
{
    private array $bindings = [];

    public function bind(string $abstract, callable $factory): void
    {
        $this->bindings[$abstract] = $factory;
    }

    public function get(string $class)
    {

        if (isset($this->bindings[$class])) {
            return $this->bindings[$class]($this);
        }

        $reflectionClass = new ReflectionClass($class);

        if (!$reflectionClass->getConstructor()) {
            return new $class();
        }


        $params = $reflectionClass->getConstructor()->getParameters();


        $dependencies = [];

        foreach ($params as $param) {
            $type = $param->getType()->getName();
            $dependencies[] = $this->get($type);
        }

        return $reflectionClass->newInstanceArgs($dependencies);
    }
}
