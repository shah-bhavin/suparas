<?php

namespace App\Console\Commands;

use App\Actions\Catalogue\ImportCatalogueCsvAction;
use Illuminate\Console\Command;
use Throwable;

class ImportCatalogueCommand extends Command
{
    protected $signature = 'suparas:import-catalogue
                            {path : Path to CSV file (relative to project root or absolute path)}
                            {--business=suparas : Business slug}';

    protected $description = 'Bulk import SUPARAS hardware products, variants, retail/dealer prices, MOQ, and stock from CSV';

    public function handle(ImportCatalogueCsvAction $importAction): int
    {
        $rawPath = trim((string) $this->argument('path'));
        $resolvedPath = $this->resolvePath($rawPath);
        $businessSlug = (string) ($this->option('business') ?: 'suparas');

        $this->info("Importing catalogue from: {$resolvedPath}");

        try {
            $summary = $importAction->execute($resolvedPath, $businessSlug);

            $this->table(
                ['Metric', 'Count'],
                [
                    ['Data Rows Read', $summary['total_rows']],
                    ['Variants Imported / Updated', $summary['imported_variants']],
                    ['Skipped Rows', $summary['skipped_rows']],
                ]
            );

            if (! empty($summary['warnings'])) {
                $this->warn('Warnings:');
                foreach ($summary['warnings'] as $warning) {
                    $this->line(" - {$warning}");
                }
            }

            return self::SUCCESS;
        } catch (Throwable $e) {
            $this->error("Import failed: {$e->getMessage()}");

            return self::FAILURE;
        }
    }

    private function resolvePath(string $path): string
    {
        if (str_starts_with($path, '/') || preg_match('/^[A-Za-z]:\\\\/', $path)) {
            return $path;
        }

        return base_path($path);
    }
}