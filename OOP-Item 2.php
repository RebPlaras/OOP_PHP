<?php
class QuadraticEquation {

    // private data fields
    private float $a;
    private float $b;
    private float $c;

    // constructor for a, b, c
    public function __construct(float $a, float $b, float $c) {
        $this->a = $a;
        $this->b = $b;
        $this->c = $c;
    }

    // getter methods for each term
    public function getA(): float {
        return $this->a;
    }

    public function getB(): float {
        return $this->b;
    }

    public function getC(): float {
        return $this->c;
    }

    // method for discriminant
    public function getDiscriminant(): float {
        return ($this->b ** 2) - (4 * $this->a * $this->c); // b^2 - 4ac
    }

    // method for first root
    public function getRoot1(): ?float {
        $disc = $this->getDiscriminant();
        if ($disc < 0) {
            return null; // No real root
        }
        return (-$this->b + sqrt($disc)) / (2 * $this->a);
    }

    // method for second root
    public function getRoot2(): ?float {
        $disc = $this->getDiscriminant();
        if ($disc < 0) {
            return null; // No real root
        }
        return (-$this->b - sqrt($disc)) / (2 * $this->a);
    }
}

// example with arguments
$eq = new QuadraticEquation(1, -9, 27); // x^2 - 9x + 27 = 0


echo "Discriminant: " . $eq->getDiscriminant() . "\n";
echo "Root 1: " . $eq->getRoot1() . "\n";
echo "Root 2: " . $eq->getRoot2() . "\n";
?>
