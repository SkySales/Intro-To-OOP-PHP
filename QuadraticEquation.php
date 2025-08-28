<?php
class QuadraticEquation {
    private float $a;
    private float $b;
    private float $c;

    public function __construct(float $a, float $b, float $c) {
        $this->a = $a;
        $this->b = $b;
        $this->c = $c;
    }

    public function getA(): float { return $this->a; }
    public function getB(): float { return $this->b; }
    public function getC(): float { return $this->c; }

    public function getDiscriminant(): float {
        return ($this->b * $this->b) - (4 * $this->a * $this->c);
    }

    public function getRoot1(): ?float {
        $d = $this->getDiscriminant();
        if ($d < 0 || $this->a == 0) return null;
        return (-$this->b + sqrt($d)) / (2 * $this->a);
    }

    public function getRoot2(): ?float {
        $d = $this->getDiscriminant();
        if ($d < 0 || $this->a == 0) return null;
        return (-$this->b - sqrt($d)) / (2 * $this->a);
    }
}

// Demo
if (php_sapi_name() === 'cli') {
    $eq = new QuadraticEquation(1, -3, 2); // x^2 - 3x + 2 = 0
    echo "Equation: x^2 - 3x + 2 = 0\n";
    echo "Discriminant: " . $eq->getDiscriminant() . "\n";
    echo "Root 1: " . $eq->getRoot1() . "\n";
    echo "Root 2: " . $eq->getRoot2() . "\n";
}
