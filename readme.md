1. Add $item = new LibraryItem('X1', 'Test', 2020); to index.php. What happens and why?
What happens: Fatal error: Uncaught Error: Cannot instantiate abstract class LibraryItem.
Why: you can't create a new object from an abstract class.

2. Remove getType() from Magazine. Copy the error message and explain it.
Fatal error: Class Magazine contains 1 abstract method and must therefore be declared abstract or implement the remaining method (LibraryItem::getType) 

because LibraryItem is an abstract class and children that extend that class must also implement its methods.

3. Why is borrowedBy private, while title is protected? Would the program still work if title were private?
borrowedBy is private because child classes don't need to see it. title is protected because LibraryItem's child classes also need to see title.
yes the program will still work.

4. In DVD::calculateLateFee(), what happens if you write $this->calculateLateFee($daysKept) instead of parent::calculateLateFee($daysKept)?
recursion and a memory exhaust error appears.

5. Find two places in your code where polymorphism is used. Explain what would change without it.
1st place is in LibraryItem's child classes: Book, Magazine, DVD where methods get overridden.
2nd place is in Borrowable interface and LibraryItem where LibraryItem implements Borrowable interface.

6. The constructor of Member accepts any email, even one without @. A constructor cannot return false. How could the class refuse an invalid email when the object is created? (We will answer this with exceptions.)
i don't know. exceptions?