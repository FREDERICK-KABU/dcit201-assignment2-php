<?php
declare(strict_types=1);

// Name: Blemano Frederick Kabu
// Student ID: 22457215
// Question: 4

interface Exportable
{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on " . $date;
    }
}

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date
    ) {}

    abstract protected function formatHeader(array $columns): string;
    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "Records: " . $count . " | " . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        $columns = count($rows) > 0 ? array_keys($rows[0]) : [];
        $output = [$this->formatHeader($columns)];

        foreach ($rows as $row) {
            $output[] = $this->formatRow($row);
        }

        $output[] = $this->formatFooter(count($rows));

        return implode("\n", $output);
    }
}

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return implode(",", $columns);
    }

    protected function formatRow(array $row): string
    {
        return implode(",", array_map('strval', array_values($row)));
    }

    public function getFileExtension(): string
    {
        return "csv";
    }
}

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return "# " . $this->title . "\n\n| "
            . implode(" | ", $columns)
            . " |\n| "
            . implode(" | ", array_fill(0, count($columns), "---"))
            . " |";
    }

    protected function formatRow(array $row): string
    {
        return "| " . implode(" | ", array_map('strval', array_values($row))) . " |";
    }

    public function getFileExtension(): string
    {
        return "md";
    }
}

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $outputDir = __DIR__ . '/output';

    if (!is_dir($outputDir)) {
        mkdir($outputDir, 0777, true);
    }

    $path = $outputDir . '/' . $basename . '.' . $e->getFileExtension();

    file_put_contents($path, $e->export($rows));

    return $path;
}
