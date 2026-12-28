<?php
declare(strict_types=1);

// Name: Ernestina Sarpong
// Student ID: 22451011
// Question: 4

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $header = "# " . $this->title . "\n\n";
        $header .= "| " . implode(" | ", $columns) . " |\n";
        $header .= "| " . implode(" | ", array_fill(0, count($columns), "---")) . " |";

        return $header;
    }

    protected function formatRow(array $row): string
    {
        return "| " . implode(" | ", array_map('strval', array_values($row))) . " |";
    }

    protected function formatFooter(int $count): string
    {
        return "\n\n" . $count . " records\n\n" . $this->stamp($this->date);
    }

    public function getFileExtension(): string
    {
        return "md";
    }
}
