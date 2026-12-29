<?php
declare(strict_types=1);

// Name: Blemano Frederick Kabu
// Student ID: 22457215
// Question: 1

require_once 'StudentRecord.php';

echo "===== STUDENT ACADEMIC RECORD =====\n";

$student = new StudentRecord("22457215", "Blemano Frederick Kabu");

echo "Student Name: " . $student->getName() . "\n";
echo "Student ID: " . $student->studentId . "\n\n";

// Adding valid scores
echo "Adding Scores:\n";
var_dump($student->addScore("DCIT 201", 85));
var_dump($student->addScore("MATH 223", 78));
var_dump($student->addScore("DCIT 211", 65));

// Testing rejected scores
echo "\nTesting Invalid Entries:\n";
var_dump($student->addScore("DCIT 207", 120));
var_dump($student->addScore("DCIT 201", 90));
var_dump($student->addScore("dcit201", 80));

// Average and grades
echo "\nAverage: " . $student->getAverage() . "\n";
echo "Number of Courses: " . $student->getCourseCount() . "\n";

echo "\nGrades:\n";
echo "DCIT 201: " . $student->getGrade("DCIT 201") . "\n";
echo "MATH 223: " . $student->getGrade("MATH 223") . "\n";
echo "Unknown Course: " . $student->getGrade("DCIT 999") . "\n";

// Empty name test
echo "\nTesting Empty Name:\n";
try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Rejected: " . $e->getMessage() . "\n";
}

// Private scores test
echo "\nTesting Private Scores:\n";
try {
    var_dump($student->scores);
} catch (Error $e) {
    echo "Rejected: Cannot access private scores.\n";
}

// Readonly student ID test
echo "\nTesting Readonly Student ID:\n";
try {
    $student->studentId = "12345678";
} catch (Error $e) {
    echo "Rejected: Student ID cannot be changed.\n";
}
?>