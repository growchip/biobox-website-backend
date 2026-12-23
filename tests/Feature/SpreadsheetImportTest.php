<?php

namespace Tests\Feature;

use Botble\DataSynchronize\Importer\Importer;
use Botble\DataSynchronize\Importer\ImportColumn;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Tests\TestCase;

class SpreadsheetImportTest extends TestCase
{
    public function test_data_synchronize_exports_an_xlsx_template(): void
    {
        $importer = new class extends Importer {
            public function getLabel(): string
            {
                return 'Products';
            }

            public function columns(): array
            {
                return [ImportColumn::make('product_name')];
            }

            public function examples(): array
            {
                return [['product_name' => 'Example']];
            }

            public function getValidateUrl(): string
            {
                return '';
            }

            public function getImportUrl(): string
            {
                return '';
            }

            public function handle(array $data): int
            {
                return count($data);
            }
        };

        $response = $importer->downloadExample('xlsx');
        $path = $response->getFile()->getPathname();

        try {
            $spreadsheet = IOFactory::load($path);
            $this->assertSame('Product Name', $spreadsheet->getActiveSheet()->getCell('A1')->getValue());
            $this->assertSame('Example', $spreadsheet->getActiveSheet()->getCell('A2')->getValue());
            $spreadsheet->disconnectWorksheets();
        } finally {
            unlink($path);
        }
    }

    public function test_data_synchronize_reads_csv_and_xlsx_with_offset_and_limit(): void
    {
        Storage::fake('local');
        $storage = Storage::disk('local');
        $directory = config('packages.data-synchronize.data-synchronize.storage.path');
        $storage->makeDirectory($directory);

        $storage->put("$directory/products.csv", "Product Name,Code\nFirst,001\nSecond,002\n");

        $spreadsheet = new Spreadsheet();
        $spreadsheet->getActiveSheet()->fromArray([
            ['Product Name', 'Code'],
            ['First', '001'],
            ['Second', '002'],
        ]);
        $spreadsheet->getActiveSheet()->setCellValueExplicit('B2', '001', DataType::TYPE_STRING);
        $spreadsheet->getActiveSheet()->setCellValueExplicit('B3', '002', DataType::TYPE_STRING);
        (new Xlsx($spreadsheet))->save($storage->path("$directory/products.xlsx"));
        $spreadsheet->disconnectWorksheets();

        $importer = new class extends Importer {
            public function columns(): array
            {
                return [];
            }

            public function getValidateUrl(): string
            {
                return '';
            }

            public function getImportUrl(): string
            {
                return '';
            }

            public function handle(array $data): int
            {
                return count($data);
            }
        };

        foreach (['csv', 'xlsx'] as $extension) {
            $rows = $importer->getRowsByOffset("products.$extension", 1, 1);

            $this->assertCount(1, $rows);
            $this->assertSame('Second', $rows[0]['product_name']);
            $this->assertSame('002', $rows[0]['code']);
        }
    }
}
