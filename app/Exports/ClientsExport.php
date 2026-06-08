<?php

namespace App\Exports;

use App\Models\Client;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ClientsExport implements FromCollection, WithHeadings, WithStyles, WithColumnWidths
{
    public function collection()
    {
        return Client::withCount('orders')
            ->get()
            ->map(fn($c) => [
                'Nom'        => $c->name,
                'Email'      => $c->email ?? '—',
                'Téléphone'  => $c->phone ?? '—',
                'Ville'      => $c->city ?? '—',
                'Commandes'  => $c->orders_count,
                'Statut'     => $c->status,
                'Depuis'     => $c->created_at->format('d/m/Y'),
            ]);
    }

    public function headings(): array
    {
        return ['Nom', 'Email', 'Téléphone', 'Ville', 'Commandes', 'Statut', 'Depuis'];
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
        return ['A' => 25, 'B' => 25, 'C' => 15, 'D' => 15, 'E' => 12, 'F' => 10, 'G' => 12];
    }
}