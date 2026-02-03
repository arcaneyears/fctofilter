<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ReportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ReportController extends Controller
{
    public function __construct(
        private ReportService $reportService
    ) {}

    /**
     * Генерация отчета покупок
     */
    public function purchases(Request $request)
    {
        $validated = $request->validate([
            'format' => 'required|in:json,csv',
            'from'   => 'required|date',
            'to'     => 'nullable|date|after_or_equal:from',
        ]);

        $data = $this->reportService->getPurchasesReport(
            $validated['format'],
            $validated['from'],
            $validated['to'] ?? null
        );

//        if ($validated['format'] === 'csv') {
//            return $this->reportService->exportToCsv($data);
//        }

        return response()->json($data);
    }

}
