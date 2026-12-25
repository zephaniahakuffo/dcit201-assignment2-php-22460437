# DCIT 201 Assignment 2: Object-Oriented Programming Principles in PHP

- **Name:** Zephaniah Kwaku Akuffo
- **Student ID:** 22460437
- **Repository:** https://github.com/zephaniahakuffo/dcit201-assignment2-php-22460437

## How to run

You need PHP 8.1 or newer, because I used enums and readonly properties. Run each command from the top folder of the repository.

| Question | Command |
|---|---|
| 1. Encapsulation | `cd q1-encapsulation && php index.php` |
| 2. Inheritance | `cd q2-inheritance && php index.php` |
| 3. Polymorphism | `cd q3-polymorphism && php index.php` |
| 4. Abstraction | `cd q4-abstraction && php index.php` |

Question 4 also saves its two reports in `q4-abstraction/output`.

## Question 1: Encapsulation

### Output

```
--- New record ---
ID: 22460437
Name (spaces trimmed): 'Zephaniah Akuffo'
Average with no scores: 0.00
--- Valid scores ---
Add DCIT 201 = 85 (valid): true
Add DCIT 203 = 76.5 (valid): true
Add MATH 223 = 62 (valid): true
Add STAT 221 = 100 (highest allowed): true
Add UGRC 210 = 0 (lowest allowed): true
--- Rejected scores ---
Add DCIT 205 = 101 (above 100): false
Add DCIT 205 = -1 (below 0): false
Add DCIT 201 = 90 (duplicate course): false
Add dcit 205 = 70 (small letters): false
Add DCIT205 = 70 (no space): false
Add DCIT 2055 = 70 (too many digits): false
--- Results ---
Courses: 5
DCIT 201 is still: 85
Average: 64.70
Grade for DCIT 201: A
Grade for DCIT 203: B+
Grade for MATH 223: C
Grade for UGRC 210: F
Grade for DCIT 205: N/A
--- Grade boundaries ---
80=A 79=B+ 75=B+ 74=B 70=B 69=C+ 65=C+ 64=C 60=C 59=D+ 55=D+ 54=D 50=D 49=E 45=E 44=F 
--- Things that must fail ---
Empty name: Name cannot be empty
Bad ID: Student ID must be exactly 8 digits
Reading $scores: Cannot access private property StudentRecord::$scores
Changing $studentId: Cannot modify readonly property StudentRecord::$studentId
ID is still 22460437 and name is still Zephaniah Akuffo
```

### The difference between `private` and `readonly`

`private` is about who can touch a property. Only the code inside the class can read it or change it, but that code can change it as many times as it likes.

`readonly` is about how many times a property can be set. I give it a value once, in the constructor, and after that it stays the same. Even the class itself can't change it.

### Why `$studentId` is public and readonly while `$scores` is private

A student ID is not something I need to hide. Lecturers and other parts of the program will want to read it, I just don't want anyone changing it after the record is created. `public readonly` does exactly that, so I didn't have to write a `getStudentId()` method.

`$scores` is different because it has to keep changing as courses are added, so it can't be readonly. If I made it public, someone could write `$record->scores['DCIT 201'] = 500;` and give themselves a score that is not even possible. With `private`, they have to go through `addScore()`, and it checks the course code, the score and whether the course is already there.

## Question 2: Inheritance

### Output

```
--- Summaries ---
Jasmine Rice 5kg (FD-001) - GHS 120.00, expires 2027-06-30
Fresh Milk 1L (FD-002) - GHS 25.50, expires 2026-12-01
Electric Kettle (EL-001) - GHS 180.00, 12 months warranty
Galaxy A15 (PH-001) - GHS 2400.00, 24 months warranty, 128GB storage
--- Expiry check on 2026-12-25 ---
Rice expired: no
Milk expired: yes
--- Discount ---
Phone price before: GHS 2400.00
After 10% off: Galaxy A15 (PH-001) - GHS 2160.00, 24 months warranty, 128GB storage
150% off: Discount must be from 0 to 100
--- Inheritance ---
Phone SKU, using getSku() from Product: PH-001
Phone is a SmartPhone: yes
Phone is an ElectronicItem: yes
Phone is a Product: yes
Phone is a FoodItem: no
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

### Why `SmartPhone` can use `$this->name` but not `$this->sku`

`$name` is `protected` in `Product`, so `Product` and all the classes below it can use it. `SmartPhone` is two levels down, but it is still a `Product`, so `$this->name` works.

`$sku` is `private`, so only code written inside `Product` can use it. The phone still has a SKU, it just can't reach it directly. If a child class tries `$this->sku`, PHP gives the warning `Undefined property` and the value is `null`. The way to get it is `getSku()`, which is public.

### Overriding `getSku()` in `FoodItem`

This is the method to try in `FoodItem`:

```php
public function getSku(): string
{
    return 'FOOD-' . parent::getSku();
}
```

It did not run:

```
Fatal error: Cannot override final method Product::getSku() in FoodItem.php on line 28
```

The error is because `getSku()` is marked `final` in `Product`, and PHP does not let a subclass override a `final` method. It stops as soon as it loads `FoodItem.php`, so not even the first summary gets printed. A `FoodItem` can still use `getSku()`, it just can't change it. I think this is right for a shop, because the SKU is how you find an item in the stock, so a food item should not be able to return a different one. The method is not in the final code, since the program can't run with it.

## Question 3: Polymorphism

### Output

```
--- Checkout ---
GHS 200.00 by MTN Mobile Money (0241234567), fee GHS 2.00, total GHS 202.00
GHS 200.00 by Card ending in 4242, fee GHS 5.00, total GHS 205.00
GHS 200.00 by Cash, fee GHS 0.00, total GHS 200.00
GHS 200.00 by Bank Transfer (GCB Bank), fee GHS 3.50, total GHS 203.50
Total of all fees: GHS 10.50
--- Networks ---
MTN
Telecel
AirtelTigo
--- Invalid mobile money numbers ---
12345 rejected: Phone number must be 10 digits starting with 0
2412345678 rejected: Phone number must be 10 digits starting with 0
02412345678 rejected: Phone number must be 10 digits starting with 0
024123456a rejected: Phone number must be 10 digits starting with 0
```

### How `checkout()` gives different results when its code never changes

`checkout()` doesn't know if it was given mobile money, a card, cash or a bank transfer. All it knows is that the object is a `PaymentMethod`, so it must have `getName()` and `getFee()`.

When it calls `$method->getFee($amount)`, PHP checks what the object really is and runs that class's version. For GHS 200, the card works out 2.5% and returns 5.00, while the bank transfer just returns 3.50. So the code in `checkout()` stays the same and the object I pass in is what changes the answer.

### Adding a gift voucher

I would write one new class, `GiftVoucher`, that implements `PaymentMethod` and has its own `getName()` and `getFee()`. Then I would add one to the array in `index.php` to test it.

I would not touch `checkout()`, the `PaymentMethod` interface or the four classes I already have. If I had used `if` or `instanceof` inside `checkout()`, I would have to go back and edit it for every new payment type, and I could break the ones that already work.

## Question 4: Abstraction

### Output

```
--- CsvExporter ---
Student ID,Name,Lab 1,Lab 2
10000001,Ama Mensah,18,15.5
10000002,Kofi Boateng,12,17
10000003,"Owusu, Yaw",20,19
Number of records: 3. Generated on 2026-12-25
Saved to output/lab-scores.csv

--- MarkdownExporter ---
# DCIT 201 Lab Scores

| Student ID | Name | Lab 1 | Lab 2 |
| --- | --- | --- | --- |
| 10000001 | Ama Mensah | 18 | 15.5 |
| 10000002 | Kofi Boateng | 12 | 17 |
| 10000003 | Owusu, Yaw | 20 | 19 |

Number of records: 3. Generated on 2026-12-25
Saved to output/lab-scores.md

--- Things that must fail ---
new ReportExporter: Cannot instantiate abstract class ReportExporter
Export with no rows: There are no rows to export
```

### Why `export()` is `final` while `formatHeader()` and `formatRow()` are abstract

Every report is built the same way: the header, then the rows, then the footer. I wrote that once in `export()` and made it `final` so that a subclass can't change the order or leave out the footer.

`formatHeader()` and `formatRow()` are the parts that are not the same. A CSV row uses commas and a Markdown row uses `|`, so there is nothing sensible for `ReportExporter` to put in them. Making them abstract means each exporter has to write its own, and PHP gives an error if one is missing.

`formatFooter()` is a normal method because the footer is the same for both. `MarkdownExporter` only adds a blank line before it, because without that GitHub shows the footer as another row in the table.

### Comparing the interface, the abstract class and the trait

- **`Exportable` (interface)** only lists what an exporter must be able to do and has no code inside. `saveReport()` asks for an `Exportable`, so it doesn't care if it gets CSV, Markdown or something I add later.
- **`ReportExporter` (abstract class)** has the parts that both exporters share: the title, the date and `export()`. I can't create one by itself because it is not finished. It still needs a subclass to say what a header and a row look like.
- **`Timestampable` (trait)** is a small method, `stamp()`, that I can drop into any class. If I wrote a receipt class later, it could use `stamp()` too without having to be a `ReportExporter`.

I needed all three because they do different jobs. The interface is the promise, the abstract class is the shared work, and the trait is a small extra that can be reused anywhere.
