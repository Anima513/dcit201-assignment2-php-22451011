<?php
declare(strict_types=1);

// Name: Ernestina Sarpong 
// Student ID: 22451011 
// Question: 1

require_once __DIR__ . '/StudentRecord.php';

$record = new StudentRecord("22451011", "Michael Carter");

echo "STUDENT RECORD\n";
echo "Name: " . $record->getName() . "\n";
echo "ID: " . $record->studentId . "\n\n";

echo "Adding DCIT 201: " . ($record->addScore("DCIT 201", 86.5) ? "Accepted" : "Rejected") . "\n";
echo "Adding MATH 123: " . ($record->addScore("MATH 123", 74.0) ? "Accepted" : "Rejected") . "\n";
echo "Adding score 120: " . ($record->addScore("DCIT 202", 120.0) ? "Accepted" : "Rejected") . "\n";
echo "Adding duplicate DCIT 201: " . ($record->addScore("DCIT 201", 90.0) ? "Accepted" : "Rejected") . "\n";
echo "Adding bad course code: " . ($record->addScore("dcit201", 60.0) ? "Accepted" : "Rejected") . "\n\n";

echo "Courses: " . $record->getCourseCount() . "\n";
echo "Average: " . number_format($record->getAverage(), 2) . "\n";
echo "DCIT 201 grade: " . $record->getGrade("DCIT 201") . "\n";
echo "MATH 123 grade: " . $record->getGrade("MATH 123") . "\n";
echo "Unknown course grade: " . $record->getGrade("DCIT 299") . "\n\n";

try {
    $record->setName("   ");
} catch (InvalidArgumentException $error) {
    echo "Empty name rejected: " . $error->getMessage() . "\n";
}

try {
    echo $record->scores;
} catch (Error $error) {
    echo "Private scores cannot be accessed: " . $error->getMessage() . "\n";
}

try {
    $record->studentId = "12345678";
} catch (Error $error) {
    echo "Readonly ID cannot be changed: " . $error->getMessage() . "\n";
}
