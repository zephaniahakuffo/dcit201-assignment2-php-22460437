<?php
declare(strict_types=1);

// Name: Zephaniah Kwaku Akuffo
// Student ID: 22460437
// Question 4: Abstraction (Report Exporters)

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}
