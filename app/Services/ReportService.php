<?php

namespace App\Services;

use App\Models\Purchase;
use Carbon\Carbon;

use Illuminate\Support\Facades\DB;

class ReportService
{
    /**
     * Получить отчет по покупкам за последний месяц
     */

    public function getPurchasesReport(
        string $format,
        string $from,
        ?string $to = null
    ): array
    {
        $startDate = Carbon::parse($from)->startOfDay();

        $endDate = $to
            ? Carbon::parse($to)->endOfDay()
            : $startDate->copy()->endOfDay();

        $purchases = Purchase::whereBetween('purchased_at', [$startDate, $endDate])
            ->select(
                DB::raw('DATE(purchased_at) as date'),
                DB::raw('COUNT(*) as purchases_count')
            )
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return [
            'format' => $format,
            'period' => [
                'from' => $startDate->toDateString(),
                'to'   => $endDate->toDateString(),
            ],
            'data' => $purchases->map(fn ($item) => [
                'date' => $item->date,
                'purchases_count' => $item->purchases_count,
            ])->toArray(),
        ];
    }



    /**
     * Экспорт в CSV
     */
//    public function exportToCsv(array $data)
//    {
//        $filename = 'purchases_report_' . date('Y-m-d') . '.csv';
//
//        $headers = [
//            'Content-Type' => 'text/csv',
//            'Content-Disposition' => "attachment; filename=\"$filename\"",
//        ];
//
//        $callback = function () use ($data) {
//            $file = fopen('php://output', 'w');
//
//            // Заголовки CSV
//            fputcsv($file, ['Date', 'Purchases Count']);
//
//            // Данные
//            foreach ($data['data'] as $row) {
//                fputcsv($file, [
//                    $row['date'],
//                    $row['purchases_count'],
//                ]);
//            }
//
//            fclose($file);
//        };
//
//        return response()->stream($callback, 200, $headers);
//    }
}
