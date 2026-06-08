<?php

namespace App\Exports;

use App\Models\Order;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class OrdersExport implements FromCollection, WithHeadings, WithStyles, WithColumnWidths
{
    public function collection()
    {
        return Order::with('client')
            ->latest()
            ->get()
            ->map(fn($o) => [
                'Référence'  => $o->reference,
                'Client'     => $o->client->name ?? '—',
                'Montant'    => number_format($o->total_amount, 2) . ' MAD',
                'Statut'     => $o->status,
                'Date'       => $o->created_at->format('d/m/Y H:i'),
            ]);
    }

    public function headings(): array
    {
        return ['Référence', 'Client', 'Montant', 'Statut', 'Date'];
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
        return ['A' => 20, 'B' => 25, 'C' => 15, 'D' => 15, 'E' => 20];
    }
}