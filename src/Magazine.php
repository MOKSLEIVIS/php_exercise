<?php
declare(strict_types=1);
require_once "src/LibraryItem.php";

class Magazine extends LibraryItem {
    public function __construct(string $id, string $title, int $year, private int $issue) {
        parent::__construct($id, $title, $year);
    }

    public function getLoanDays(): int {
        return 7;
    }

    public function getDailyFee(): float {
        return 0.10;
    }

    public function getType(): string {
        return "Magazine";
    }

    public function getInfo(): string {
        return parent::getInfo() . ", issue #{$this->issue}";
    }
}