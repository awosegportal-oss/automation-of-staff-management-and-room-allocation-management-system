<?php

namespace App\Http\Controllers\Admin;

use App\Exports\ArrayReportExport;
use App\Http\Controllers\Controller;
use App\Services\ReportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ReportController extends Controller
{
    public function index(): View
    {
        return view('admin.reports.index', [
            'definitions' => app(ReportService::class)->definitions(),
        ]);
    }

    public function generate(Request $request, $type, ReportService $service): \Illuminate\Http\Response|BinaryFileResponse
    {
        $data = $service->build($type);
        $format = $request->input('format', 'xlsx');

        if ($format === 'pdf') {
            $pdf = Pdf::loadView('admin.reports.pdf', [
                'data' => $data,
            ]);

            return $pdf->download(str_replace(' ', '_', $data['title']) . '.pdf');
        }

        return Excel::download(
            new ArrayReportExport($data['headings'], $data['rows']->toArray()),
            str_replace(' ', '_', $data['title']) . '.xlsx'
        );
    }
}
