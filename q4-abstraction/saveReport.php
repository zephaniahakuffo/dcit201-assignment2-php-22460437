<?php
declare(strict_types=1);

// Name: Zephaniah Kwaku Akuffo
// Student ID: 22460437
// Question 4: Abstraction (Report Exporters)

require_once __DIR__ . '/Exportable.php';

// Saves to the output folder inside the folder the program is run from.
function saveReport(Exportable $e, array $rows, string $basename): string
{
    if (!is_dir('output')) {
        mkdir('output');
    }

    $path = "output/$basename." . $e->getFileExtension();
    if (file_put_contents($path, $e->export($rows)) === false) {
        throw new RuntimeException("Could not save $path");
    }
    return $path;
}
