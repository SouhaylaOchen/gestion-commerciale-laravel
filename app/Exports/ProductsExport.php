<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ProductsExport implements FromCollection, WithHeadings, WithStyles, WithColumnWidths
{
    public function collection()
    {
        return Product::with('category')
            ->get()
            ->map(fn($p) => [
                'Référence'  => $p->reference,
                'Nom'        => $p->name,
                'Catégorie'  => $p->category->name ?? '—',
                'Prix'       => number_format($p->price, 2) . ' MAD',
                'Stock'      => $p->stock_quantity,
                'Stock Min'  => $p->stock_min,
                'Unité'      => $p->unit,
                'Statut'     => $p->status,
            ]);
    }

    public function headings(): array
    {
        return ['Référence', 'Nom', 'Catégorie', 'Prix', 'Stock', 'Stock Min', 'Unité', 'Statut'];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill'      => ['fillType' => 'solid', 'startColor' => ['rgb' => '2d6a4f']],
                'alignment' => ['horizontal' => 'center'],
            ],
        ];
    }

    public function columnWidths(): array
    {
        return ['A' => 15, 'B' => 25, 'C' => 15, 'D' => 12, 'E' => 10, 'F' => 10, 'G' => 10, 'H' => 10];
    }
}