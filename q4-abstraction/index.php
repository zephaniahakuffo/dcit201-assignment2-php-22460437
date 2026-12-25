<?php
declare(strict_types=1);

// Name: Zephaniah Kwaku Akuffo
// Student ID: 22460437
// Question 4: Abstraction (Report Exporters)

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

$rows = [
    ['Student ID' => '10000001', 'Name' => 'Ama Mensah', 'Lab 1' => 18, 'Lab 2' => 15.5],
    ['Student ID' => '10000002', 'Name' => 'Kofi Boateng', 'Lab 1' => 12, 'Lab 2' => 17],
    ['Student ID' => '10000003', 'Name' => 'Owusu, Yaw', 'Lab 1' => 20, 'Lab 2' => 19],
];
$title = 'DCIT 201 Lab Scores';
$date = '2026-12-25'; // fixed so the output is the same every time

$exporters = [
    new CsvExporter($title, $date),
    new MarkdownExporter($title, $date),
];

foreach ($exporters as $exporter) {
    echo '--- ' . get_class($exporter) . " ---\n";
    echo $exporter->export($rows);
    echo 'Saved to ' . saveReport($exporter, $rows, 'lab-scores') . "\n\n";
}

echo "--- Things that must fail ---\n";
try {
    new ReportExporter($title, $date);
} catch (Error $e) {
    echo "new ReportExporter: {$e->getMessage()}\n";
}

try {
    $exporters[0]->export([]);
} catch (InvalidArgumentException $e) {
    echo "Export with no rows: {$e->getMessage()}\n";
}
