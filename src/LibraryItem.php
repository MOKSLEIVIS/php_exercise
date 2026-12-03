<?php
declare(strict_types=1);
require_once "src/Member.php";
require_once "src/Borrowable.php";

abstract class LibraryItem implements Borrowable {
    private ?Member $borrowedBy = null;

    public function __construct(protected readonly string $id, protected string $title, protected int $year) {}

    public function getId(): string {
        return $this->id;
    }

    public function getTitle(): string {
        return $this->title;
    }

    public function isAvailable(): bool {
        return is_null($this->borrowedBy);
    }

    public function borrow(Member $member): bool {
        if (!is_null($this->borrowedBy)) return false;
        if (!$member->canBorrow()) return false;

        $this->borrowedBy = $member;
        $member->addItem($this);
        return true;
    }

    public function returnItem(int $daysKept): float {
        if (is_null($this->borrowedBy)) return 0.0;

        $lateFee = $this->calculateLateFee($daysKept);

        $this->borrowedBy->removeItem($this);
        $this->borrowedBy = null;

        return $lateFee;
    }

    public function calculateLateFee(int $daysKept): float {
        $daysLate = $daysKept - $this->getLoanDays();
        return $daysLate * $this->getDailyFee();
    }

    public function getInfo(): string {
        $av = $this->isAvailable() ? "available" : "on loan to {$this->borrowedBy->getName()}";
        return "[{$this->id}] {$this->title} ({$this->year}) - {$this->getType()} - {$av}";
    }

    abstract public function getLoanDays(): int;

    abstract public function getDailyFee(): float;

    abstract public function getType(): string;
}