<?php
declare(strict_types=1);

// Name: Ernestina Sarpong
// Student ID: 22451011
// Question: 4

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $folder = __DIR__ . '/output';

    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    $path = $folder . '/' . $basename . '.' . $e->getFileExtension();
    file_put_contents($path, $e->export($rows));

    return $path;
}

$rows = [
    ["Name" => "Michael Carter", "Course" => "DCIT 201", "Score" => 86],
    ["Name" => "Daniel Brooks", "Course" => "MATH 123", "Score" => 74],
    ["Name" => "Kevin Parker", "Course" => "STAT 111", "Score" => 91],
];

$csv = new CsvExporter("Student Scores", "2026-12-28");
$markdown = new MarkdownExporter("Student Scores", "2026-12-28");

echo "CSV REPORT\n";
echo $csv->export($rows) . "\n\n";

echo "MARKDOWN REPORT\n";
echo $markdown->export($rows) . "\n\n";

echo "Saved CSV: " . saveReport($csv, $rows, "student-scores") . "\n";
echo "Saved Markdown: " . saveReport($markdown, $rows, "student-scores") . "\n\n";

try {
    $report = new ReportExporter("Test", "2026-12-28");
} catch (Error $error) {
    echo "Abstract class cannot be created: " . $error->getMessage() . "\n";
}
