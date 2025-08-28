<?php
class Rectangle {

    private float $width;
    private float $height;

    // constructor with default values 1
    public function __construct(float $width = 1.0, float $height = 1.0) {
        $this->width = $width;
        $this->height = $height;
    }

    // method for area of the rectangle
    public function getArea(): float {
        return $this->width * $this->height;
    }

    // method for perimeter of the rectangle
    public function getPerimeter(): float {
        return 2 * ($this->width + $this->height);
    }
}

// sample usage with default values
$rect1 = new Rectangle(); 
echo "Default Rectangle: Area = " . $rect1->getArea() . ", Perimeter = " . $rect1->getPerimeter() . "\n";

// sample usage with arguments
$rect2 = new Rectangle(5, 3);
echo "Rectangle 5x3: Area = " . $rect2->getArea() . ", Perimeter = " . $rect2->getPerimeter() . "\n";
?>
