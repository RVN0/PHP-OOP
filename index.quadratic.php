<?php
class QuadraticEquation {
    private float $a;
    private float $b;
    private float $c;

    // Constructor
    public function __construct(float $a, float $b, float $c) {
        $this->a = $a;
        $this->b = $b;
        $this->c = $c;
    }

    // Getters
    public function getA(): float {
        return $this->a;
    }

    public function getB(): float {
        return $this->b;
    }

    public function getC(): float {
        return $this->c;
    }

    // Discriminant: b² - 4ac
    public function getDiscriminant(): float {
        return ($this->b ** 2) - (4 * $this->a * $this->c);
    }

    // Root 1: (-b + √(b² - 4ac)) / 2a
    public function getRoot1(): ?float {
        $d = $this->getDiscriminant();
        if ($d < 0) {
            return null; // no real root
        }
        return (-$this->b + sqrt($d)) / (2 * $this->a);
    }

    // Root 2: (-b - √(b² - 4ac)) / 2a
    public function getRoot2(): ?float {
        $d = $this->getDiscriminant();
        if ($d < 0) {
            return null; // no real root
        }
        return (-$this->b - sqrt($d)) / (2 * $this->a);
    }
}

// Example
$eq = new QuadraticEquation(1, -3, 2); // x² - 3x + 2 = 0
echo "a = " . $eq->getA() . "<br>";
echo "b = " . $eq->getB() . "<br>";
echo "c = " . $eq->getC() . "<br>";
echo "Discriminant = " . $eq->getDiscriminant() . "<br>";

$root1 = $eq->getRoot1();
$root2 = $eq->getRoot2();

if ($root1 !== null && $root2 !== null) {
    echo "Root 1 = " . $root1 . "<br>";
    echo "Root 2 = " . $root2 . "<br>";
} else {
    echo "No real roots.<br>";
}
?>
