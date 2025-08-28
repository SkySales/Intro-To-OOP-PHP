<?php
class Rectangle {
    private float $width;
    private float $height;

    public function __construct(float $width = 1.0, float $height = 1.0) {
        $this->width = $width;
        $this->height = $height;
    }

    public function getWidth(): float { return $this->width; }
    public function getHeight(): float { return $this->height; }

    public function setWidth(float $width): void { $this->width = $width; }
    public function setHeight(float $height): void { $this->height = $height; }

    public function getArea(): float {
        return $this->width * $this->height;
    }

    public function getPerimeter(): float {
        return 2 * ($this->width + $this->height);
    }
}

if (php_sapi_name() === 'cli') {
    $rect = new Rectangle(3.5, 2.0);
    echo "Width: {$rect->getWidth()}\n";
    echo "Height: {$rect->getHeight()}\n";
    echo "Area: {$rect->getArea()}\n";
    echo "Perimeter: {$rect->getPerimeter()}\n";
}
