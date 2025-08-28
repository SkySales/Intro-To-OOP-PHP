<?php
class Course {
    private string $code;
    private string $title;
    public const PRICE = 1450.0;

    public function __construct(string $code, string $title) {
        $this->code = $code;
        $this->title = $title;
    }

    public function getCode(): string { return $this->code; }
    public function getTitle(): string { return $this->title; }
    public function getPrice(): float { return self::PRICE; }
}
