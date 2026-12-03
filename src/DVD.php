<?php
declare(strict_types=1);
require_once "src/LibraryItem.php";

class DVD extends LibraryItem {
    public function __construct(string $id, string $title, int $year, private int $minutes) {
        parent::__construct($id, $title, $year);
    }

    public function getLoanDays(): int {
        return 3;
    }

    public function getDailyFee(): float {
        return 1.00;
    }

    public function getType(): string {
        return "DVD";
    }

    public function calculateLateFee(int $daysKept): float {
        if ($daysKept === $this->getLoanDays()) return 0.0;

        return parent::calculateLateFee($daysKept) + 2.00;
    }

    public function getInfo(): string {
        return parent::getInfo() . ", {$this->minutes} min";
    }
}