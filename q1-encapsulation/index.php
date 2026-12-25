<?php
declare(strict_types=1);

// Name: Zephaniah Kwaku Akuffo
// Student ID: 22460437
// Question 1: Encapsulation (Student Academic Record)

require_once __DIR__ . '/StudentRecord.php';

function showAdd(StudentRecord $record, string $courseCode, float $score, string $note): void
{
    $result = $record->addScore($courseCode, $score) ? 'true' : 'false';
    echo "Add $courseCode = $score ($note): $result\n";
}

$record = new StudentRecord('22460437', '  Zephaniah Akuffo ');
echo "--- New record ---\n";
echo "ID: {$record->studentId}\n";
echo "Name (spaces trimmed): '{$record->getName()}'\n";
printf("Average with no scores: %.2f\n", $record->getAverage());

echo "--- Valid scores ---\n";
showAdd($record, 'DCIT 201', 85, 'valid');
showAdd($record, 'DCIT 203', 76.5, 'valid');
showAdd($record, 'MATH 223', 62, 'valid');
showAdd($record, 'STAT 221', 100, 'highest allowed');
showAdd($record, 'UGRC 210', 0, 'lowest allowed');

echo "--- Rejected scores ---\n";
showAdd($record, 'DCIT 205', 101, 'above 100');
showAdd($record, 'DCIT 205', -1, 'below 0');
showAdd($record, 'DCIT 201', 90, 'duplicate course');
showAdd($record, 'dcit 205', 70, 'small letters');
showAdd($record, 'DCIT205', 70, 'no space');
showAdd($record, 'DCIT 2055', 70, 'too many digits');

echo "--- Results ---\n";
echo "Courses: {$record->getCourseCount()}\n";
echo "DCIT 201 is still: {$record->getScore('DCIT 201')}\n";
printf("Average: %.2f\n", $record->getAverage());
foreach (['DCIT 201', 'DCIT 203', 'MATH 223', 'UGRC 210', 'DCIT 205'] as $courseCode) {
    echo "Grade for $courseCode: {$record->getGrade($courseCode)}\n";
}

echo "--- Grade boundaries ---\n";
$boundaries = new StudentRecord('10000001', 'Boundary Test');
foreach ([80, 79, 75, 74, 70, 69, 65, 64, 60, 59, 55, 54, 50, 49, 45, 44] as $i => $score) {
    $courseCode = 'TEST ' . (100 + $i);
    $boundaries->addScore($courseCode, $score);
    echo "$score={$boundaries->getGrade($courseCode)} ";
}
echo "\n";

echo "--- Things that must fail ---\n";
try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo "Empty name: {$e->getMessage()}\n";
}

try {
    new StudentRecord('12345', 'Ama Mensah');
} catch (InvalidArgumentException $e) {
    echo "Bad ID: {$e->getMessage()}\n";
}

try {
    print_r($record->scores);
} catch (Error $e) {
    echo "Reading \$scores: {$e->getMessage()}\n";
}

try {
    $record->studentId = '99999999';
} catch (Error $e) {
    echo "Changing \$studentId: {$e->getMessage()}\n";
}
echo "ID is still {$record->studentId} and name is still {$record->getName()}\n";
