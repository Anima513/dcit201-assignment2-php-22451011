# DCIT 201 Assignment 2 – Object-Oriented Programming in PHP

Name: Ernestina Sarpong  
Student ID: 22451011    
Repository link: https://github.com/anima513/dcit201-assignment2-php-22451011.git


## Question 1 – Encapsulation

After opening the terminal, Run: type "cd q1-encapsulation". press "ENTER" and type "php index.php". press "ENTER" again.

### Output

```text
STUDENT RECORD
Name: Michael Carter
ID: 22451011

Adding DCIT 201: Accepted
Adding MATH 123: Accepted
Adding score 120: Rejected
Adding duplicate DCIT 201: Rejected
Adding bad course code: Rejected

Courses: 2
Average: 80.25
DCIT 201 grade: A
MATH 123 grade: B
Unknown course grade: N/A

Empty name rejected: Name cannot be empty.
Private scores cannot be accessed: Cannot access private property StudentRecord::$scores
Readonly ID cannot be changed: Cannot modify readonly property StudentRecord::$studentId
```

### Answer to "In your README" question

A private property can only be accessed inside the class that owns it. A readonly property can be assigned once and cannot be changed after it has been initialized. The `studentId` is public so it can be read from outside the class, but readonly so nobody can change it. The scores are private because they should only be added or viewed through the class methods, which check the values first.

## Question 2 – Inheritance

After opening the terminal, Run: type "cd q2-inheritance". press "ENTER" and type "php index.php". press "ENTER" again.

### Output

```text
CAMPUS SHOP PRODUCTS
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2026-12-01
Fresh Milk (FD-002) - GHS 28.50 | Expires: 2027-06-30
Laptop (EL-001) - GHS 4,500.00 | Warranty: 24 months
Smartphone (EL-002) - GHS 3,200.00 | Warranty: 12 months | Storage: 256 GB

Jasmine Rice expired: Yes
Fresh Milk expired: No

Phone after 10% discount:
Smartphone (EL-002) - GHS 2,880.00 | Warranty: 12 months | Storage: 256 GB

SmartPhone is a Product: Yes
SmartPhone parent class: ElectronicItem
```

### Answer to "In your README" question

A `SmartPhone` can use `$this->name` because `name` is protected. Protected properties can be used inside the class and its child classes. It cannot use `$this->sku` directly because `sku` is private and belongs only to the `Product` class. It can still get the SKU by calling the public `getSku()` method.

If `FoodItem` tries to replace `getSku()`, PHP gives an error similar to:

```text
Fatal error: Cannot override final method Product::getSku()
```

The method is marked `final`, so child classes are not allowed to override it. This protects the method from being changed in subclasses. In this assignment, `getSummary()` must be overridable because each child class is required to add its own details to the summary. Therefore, `getSummary()` is not marked `final` in the working code; otherwise PHP would stop the program with a fatal error.

## Question 3 – Polymorphism

After opening the terminal, Run: type "cd q3-polymorphism". press "ENTER" and type "php index.php". press "ENTER" again.

### Output

```text
CHECKOUT PAYMENTS
Mobile Money (MTN) | Amount: GHS 200.00 | Fee: GHS 2.00 | Total: GHS 202.00
Card ending in 5678 | Amount: GHS 200.00 | Fee: GHS 5.00 | Total: GHS 205.00
Cash | Amount: GHS 200.00 | Fee: GHS 0.00 | Total: GHS 200.00
Bank Transfer (First National Bank) | Amount: GHS 200.00 | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50

Invalid mobile money number rejected: Phone number must be 10 digits and start with 0.
```

### Answer to "In your README" question

The `checkout()` function accepts any object that follows the `PaymentMethod` interface. Each payment object has its own `getName()` and `getFee()` methods. When `checkout()` calls those methods, PHP uses the version belonging to the object passed in. This is polymorphism: one function works with different payment types without checking their classes.

To add a gift voucher, I would create a `GiftVoucher` class that implements `PaymentMethod` and write its own `getName()` and `getFee()` methods. I would not need to change the existing `checkout()` function.

## Question 4 – Abstraction

After opening the terminal, Run: type "cd q4-abstraction". press "ENTER" and type "php index.php". press "ENTER" again. 

The program prints both reports and creates these files:

- `q4-abstraction/output/student-scores.csv`
- `q4-abstraction/output/student-scores.md`

### Output

```text
CSV REPORT
Name,Course,Score
Michael Carter,DCIT 201,86
Daniel Brooks,MATH 123,74
Kevin Parker,STAT 111,91
3 records
Generated on 2026-12-28

MARKDOWN REPORT
# Student Scores

| Name | Course | Score |
| --- | --- | --- |
| Michael Carter | DCIT 201 | 86 |
| Daniel Brooks | MATH 123 | 74 |
| Kevin Parker | STAT 111 | 91 |

3 records

Generated on 2026-12-28

Saved CSV: q4-abstraction/output/student-scores.csv
Saved Markdown: q4-abstraction/output/student-scores.md

Abstract class cannot be created: Cannot instantiate abstract class ReportExporter
```

The two saved-file lines show the full local path when you run the program on your computer. The report contents are the same as the contents printed above.

### Answer to "In your README" question

The `export()` method is final because both exporters should follow the same main steps: create a header, add each row and add a footer. The child classes should not change that process. `formatHeader()` and `formatRow()` are abstract because CSV and Markdown need different formatting. Each child class must provide its own versions.

- **Interface:** `Exportable` states which methods an exporter must have.
- **Abstract class:** `ReportExporter` provides the shared export process and leaves the formatting details for child classes.
- **Trait:** `Timestampable` provides the reusable `stamp()` method, which adds the generation date.

## AI use statement

I used ChatGPT to help me understand the assignment requirements, give me inspiration to help me write, and to explain the PHP code. It also helped me prepare this README. ChatGPT and a friend also helped me come up with the sample names used in the program. I am responsible for reviewing the work and making sure I understand how the code runs.
