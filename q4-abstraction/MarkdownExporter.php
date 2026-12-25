<?php
declare(strict_types=1);

// Name: Zephaniah Kwaku Akuffo
// Student ID: 22460437
// Question 4: Abstraction (Report Exporters)

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'md';
    }

    protected function formatHeader(array $columns): string
    {
        return "# {$this->title}\n\n"
            . $this->formatRow($columns) . "\n"
            . '|' . str_repeat(' --- |', count($columns));
    }

    protected function formatRow(array $row): string
    {
        // a | inside a value would start a new column, so it is escaped
        $values = array_map(fn($value) => str_replace('|', '\|', (string) $value), $row);
        return '| ' . implode(' | ', $values) . ' |';
    }

    // The blank line ends the table, or GitHub would show the footer as a row.
    protected function formatFooter(int $count): string
    {
        return "\n" . parent::formatFooter($count);
    }
}
