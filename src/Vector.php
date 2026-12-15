<?php

namespace App;

class Vector
{
    public float $x;
    public float $y;

    public function __construct(float $x, float $y)
    {
        $this->x = $x;
        $this->y = $y;
    }

    public function length(): float
    {
        return sqrt($this->x ** 2 + $this->y ** 2);
    }

    public function isZero(): bool
    {
        return $this->x == 0 && $this->y == 0;
    }

    public function isPerpendicularTo(Vector $other): bool
    {
        return abs($this->x * $other->x + $this->y * $other->y) < 1e-9;
    }

    public function __toString(): string
    {
        return "Вектор ({$this->x}; {$this->y})";
    }
}