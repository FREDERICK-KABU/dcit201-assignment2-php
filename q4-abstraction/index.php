<?php
declare(strict_types=1);

// Name: Blemano Frederick Kabu
// Student ID: 22457215
// Question: 4

require_once 'ReportExporters.php';

$rows = [
    ['StudentID' => '22457215', 'Name' => 'Blemano Frederick Kabu', 'Score' => 85],
    ['StudentID' => '22457216', 'Name' => 'Ama Mensah', 'Score' => 78],
    ['StudentID' => '22457217', 'Name' => 'Kwame Boateng', 'Score' => 92]
];

$csv = new CsvExporter("Lab Scores", "2026-12-29");
$markdown = new MarkdownExporter("Lab Scores", "2026-12-29");

echo "===== CSV REPORT =====\n";
echo $csv->export($rows) . "\n\n";

echo "===== MARKDOWN REPORT =====\n";
echo $markdown->export($rows) . "\n\n";

echo "Saved CSV: " . saveReport($csv, $rows, "lab_scores") . "\n";
echo "Saved Markdown: " . saveReport($markdown, $rows, "lab_scores") . "\n";

echo "\nTesting Abstract Class:\n";

try {
    new ReportExporter("Test", "2026-12-29");
} catch (Error $e) {
    echo "Rejected: Cannot instantiate an abstract class.\n";
}