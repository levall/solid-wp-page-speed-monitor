<?php
namespace WPSpeed\Infrastructure;

use ReflectionClass;
use Closure;

class Container
{
    protected array $bindings = [];
    protected array $instances = [];

    public function bind(string $id, $concrete = null): void
    {
        $this->bindings[$id] = [
            'concrete' => $concrete ?? $id,
            'shared' => false,
        ];
    }

    public function singleton(string $id, $concrete = null): void
    {
        $this->bindings[$id] = [
            'concrete' => $concrete ?? $id,
            'shared' => true,
        ];
    }

    public function get(string $id)
    {
        if (isset($this->instances[$id])) {
            return $this->instances[$id];
        }

        $concrete = $this->bindings[$id]['concrete'] ?? $id;

        if ($concrete instanceof Closure) {
            return $concrete($this);
        }

        $reflection = new ReflectionClass($concrete);
        $constructor = $reflection->getConstructor();

        if (!$constructor) {
            $object = new $concrete;
        } else {
            $dependencies = [];

            foreach ($constructor->getParameters() as $param) {
                $dependencies[] = $this->get($param->getType()->getName());
            }

            $object = $reflection->newInstanceArgs($dependencies);
        }

        if (($this->bindings[$id]['shared'] ?? false)) {
            $this->instances[$id] = $object;
        }

        return $object;
    }
}
