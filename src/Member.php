<?php
declare(strict_types=1);
require_once "src/LibraryItem.php";

class Member {
    private array $borrowedItems = [];

    public function __construct(private readonly string $id, private string $name, private string $email, private int $maxItems = 3) {}

    public function getId(): string {
        return $this->id;
    }

    public function getName(): string {
        return $this->name;
    }

    public function getEmail(): string {
        return $this->email;
    }

    public function setEmail(string $email): bool {
        $trimmed = trim($email);

        if (!str_contains($trimmed, "@")) return false;

        $this->email = $trimmed;

        return true;
    }

    public function canBorrow(): bool {
        return count($this->borrowedItems) < $this->maxItems;
    }

    public function addItem(LibraryItem $item): void {
        $this->borrowedItems[$item->getId()] = $item;
    }

    public function removeItem(LibraryItem $item): void {
        unset($this->borrowedItems[$item->getId()]);
    }

    public function getBorrowedCount(): int {
        return count($this->borrowedItems);
    }

    public function getInfo(): string {
        $itemCount = count($this->borrowedItems);
        return "{$this->name} &lt;{$this->email}&gt; - {$itemCount}/{$this->maxItems} items";
    }
}