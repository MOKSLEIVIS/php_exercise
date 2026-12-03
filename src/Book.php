<?php
declare(strict_types=1);
require_once "src/LibraryItem.php";

class Book extends LibraryItem {
    public function __construct(string $id, string $title, int $year, private string $author, private int $pages) {
        parent::__construct($id, $title, $year);
    }

    public function getLoanDays(): int {
        return 21;
    }

    public function getDailyFee(): float {
        return 0.20;
    }

    public function getType(): string {
        return "Book";
    }

    public function getInfo(): string {
        return parent::getInfo() . ", by {$this->author}, {$this->pages} pages";
    }
}