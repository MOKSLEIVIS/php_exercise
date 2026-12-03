<?php
declare(strict_types=1);

require_once 'src/Borrowable.php';
require_once 'src/Member.php';
require_once 'src/LibraryItem.php';
require_once 'src/Book.php';
require_once 'src/Magazine.php';
require_once 'src/DVD.php';
require_once 'src/Library.php';

$library = new Library();
$library->addItem(new Book('B001', 'Clean Code', 2008, 'Robert C. Martin', 464));
$library->addItem(new Book('B002', 'The Pragmatic Programmer', 1999, 'Andrew Hunt', 352));
$library->addItem(new Magazine('M001', 'PHP Architect', 2026, 11));
$library->addItem(new DVD('D001', 'The Social Network', 2010, 120));

echo "=== 1. Adding items ===<br>\n";
var_dump($library->addItem(new Book('B001', 'Duplicate', 2020, 'Nobody', 10)));

$ana = new Member('U01', 'Ana', 'ana@school.lt', 2);
$tom = new Member('U02', 'Tom', 'tom@school.lt');
$library->addMember($ana);
$library->addMember($tom);

echo "<br>\n=== 2. Catalog ===<br>\n";
$library->printReport();

echo "<br>\n=== 3. Checkout ===<br>\n";
var_dump($library->checkout('U01', 'B001'));  // true
var_dump($library->checkout('U01', 'D001'));  // true
var_dump($library->checkout('U01', 'M001'));  // false: Ana's limit is 2
var_dump($library->checkout('U02', 'B001'));  // false: already on loan
var_dump($library->checkout('U02', 'X999'));  // false: no such item
echo $ana->getInfo() . "<br>\n";
echo $tom->getInfo() . "<br>\n";

echo "<br>\n=== 4. Catalog after checkout ===<br>\n";
$library->printReport();

echo "<br>\n=== 5. Available items ===<br>\n";
foreach ($library->getAvailableItems() as $item) {
    echo $item->getTitle() . "<br>\n";
}

echo "<br>\n=== 6. Returns and late fees ===<br>\n";
echo 'B001 fee: ' . number_format($library->returnItem('B001', 25), 2) . "<br>\n";
echo 'D001 fee: ' . number_format($library->returnItem('D001', 5), 2) . "<br>\n";
echo 'B001 again: ' . number_format($library->returnItem('B001', 30), 2) . "<br>\n";
echo $ana->getInfo() . "<br>\n";

echo "<br>\n=== 7. Search \"the\" ===<br>\n";
foreach ($library->searchByTitle('the') as $item) {
    echo $item->getInfo() . "<br>\n";
}

echo "<br>\n=== 8. Validation ===<br>\n";
var_dump($tom->setEmail('tom.school.lt'));
var_dump($tom->setEmail('  tom@gmail.com '));
echo $tom->getInfo() . "<br>\n";