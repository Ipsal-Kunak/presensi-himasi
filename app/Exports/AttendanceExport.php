<?php

namespace App\Exports;

use App\Models\Event;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AttendanceExport implements FromCollection, WithHeadings, WithMapping, WithTitle, WithStyles
{
    protected Event $event;
    private int $rowNumber = 0;

    public function __construct(Event $event)
    {
        $this->event = $event;
    }

    public function collection()
    {
        return $this->event->attendances()
            ->with(['member.user', 'member.division'])
            ->get();
    }

    public function headings(): array
    {
        return [
            ['LAPORAN PRESENSI KEGIATAN HIMASI'],
            ['Nama Kegiatan: ' . $this->event->name],
            ['Lokasi: ' . $this->event->location],
            ['Waktu: ' . $this->event->start_time->format('d M Y H:i') . ' - ' . $this->event->end_time->format('d M Y H:i')],
            [''],
            ['No', 'NIM', 'Nama Anggota', 'Divisi', 'Status Presensi', 'Waktu Presensi']
        ];
    }

    public function map($attendance): array
    {
        $this->rowNumber++;

        return [
            $this->rowNumber,
            $attendance->member?->nim ?? '-',
            $attendance->member?->user?->name ?? 'Pengguna Terhapus',
            $attendance->member?->division?->name ?? '-',
            strtoupper($attendance->status),
            $attendance->checked_in_at ? $attendance->checked_in_at->format('d/m/Y H:i:s') : '-',
        ];
    }

    public function title(): string
    {
        return 'Laporan Presensi';
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'size' => 14]],
            6 => ['font' => ['bold' => true]],
        ];
    }
}
