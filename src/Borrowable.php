<?php
declare(strict_types=1);
require_once "src/Member.php";

interface Borrowable {
    public function borrow(Member $member): bool;

    public function returnItem(int $daysKept): float;

    public function isAvailable(): bool;
}