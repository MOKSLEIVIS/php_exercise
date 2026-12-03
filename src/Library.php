<?php
declare(strict_types=1);
require_once "src/LibraryItem.php";
require_once "src/Member.php";

class Library {
    private array $items = [];
    private array $members = [];

    public function addItem(LibraryItem $item): bool {
        if (array_key_exists($item->getId(), $this->items)) return false;

        $this->items[$item->getId()] = $item;
        return true;
    }

    public function addMember(Member $member): bool {
        if (array_key_exists($member->getId(), $this->members)) return false;

        $this->members[$member->getId()] = $member;
        return true;
    }

    public function findItem(string $id): ?LibraryItem {
        return $this->items[$id] ?? null;
    }

    public function findMember(string $id): ?Member {
        return $this->members[$id] ?? null;
    }

    public function checkout(string $memberId, string $itemId): bool {
        if (!array_key_exists($memberId, $this->members)) return false;
        if (!array_key_exists($itemId, $this->items)) return false;

        return $this->items[$itemId]->borrow($this->members[$memberId]);
    }

    public function returnItem(string $itemId, int $daysKept): float {
        if (!array_key_exists($itemId, $this->items)) return 0.0;

        return $this->items[$itemId]->returnItem($daysKept);
    }

    public function getAvailableItems(): array {
        return array_filter($this->items, fn (LibraryItem $i): bool => $i->isAvailable());
    }

    public function searchByTitle(string $text): array {
        return array_filter($this->items, fn (LibraryItem $i): bool => str_contains(strtolower($i->getTitle()), strtolower($text)));
    }

    public function printReport(): void {
        foreach ($this->items as $key => $value) {
            echo $value->getInfo() . "<br>";
        }
    }
}