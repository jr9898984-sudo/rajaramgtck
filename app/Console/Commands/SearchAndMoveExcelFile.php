<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Illuminate\Support\Str;

class SearchAndMoveExcelFile extends Command
{
    protected $signature = 'excel:search-move {filePath} {searchText}';
    protected $description = 'Search for text in an Excel file, create a folder, and move the file if found.';

    public function handle()
    {
        $filePath = $this->argument('filePath');
        $searchText = $this->argument('searchText');

        $filesToProcess = [];
        if (is_dir($filePath)) {
            // Recursively get all Excel files in the folder and subfolders
            $rii = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($filePath));
            foreach ($rii as $file) {
                if ($file->isFile() && preg_match('/\.(xlsx|xls)$/i', $file->getFilename())) {
                    $filesToProcess[] = $file->getPathname();
                }
            }
            if (empty($filesToProcess)) {
                $this->warn("No Excel files found in folder or subfolders: $filePath");
                return 0;
            }
        } elseif (is_file($filePath)) {
            $filesToProcess[] = $filePath;
        } else {
            $this->error("File or folder not found: $filePath");
            return 1;
        }

        $movedCount = 0;
        foreach ($filesToProcess as $excelFile) {
            try {
                $spreadsheet = IOFactory::load($excelFile);
            } catch (\Exception $e) {
                $this->warn("Failed to read file: $excelFile");
                continue;
            }
            $found = false;
            foreach ($spreadsheet->getAllSheets() as $sheet) {
                $rows = $sheet->toArray();
                foreach ($rows as $row) {
                    foreach ($row as $cell) {
                        if (Str::contains((string)$cell, $searchText)) {
                            $found = true;
                            break 2;
                        }
                    }
                }
            }
            if ($found) {
                $folder = dirname($excelFile) . '/found_files';
                if (!is_dir($folder)) {
                    mkdir($folder, 0777, true);
                }
                $newPath = $folder . '/' . basename($excelFile);
                rename($excelFile, $newPath);
                $this->info("Text found. File moved to: $newPath");
                $movedCount++;
            } else {
                $this->warn("Text not found in file: $excelFile");
            }
        }
        $this->info("Total files moved: $movedCount");
        return 0;
    }
}
