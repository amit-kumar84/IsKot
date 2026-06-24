<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmiSchedule;
use App\Models\LoanApplication;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        return view('admin.reports.index');
    }

    public function collection(Request $request)
    {
        $from = $request->from ?? now()->startOfMonth()->toDateString();
        $to   = $request->to   ?? now()->endOfMonth()->toDateString();

        $rows = Transaction::query()
            ->where('type','credit')
            ->whereBetween('created_at', [$from, $to])
            ->with('user')
            ->latest()->paginate(50);

        $total = Transaction::where('type','credit')->whereBetween('created_at',[$from,$to])->sum('amount');

        return view('admin.reports.collection', compact('rows','total','from','to'));
    }

    public function defaulter()
    {
        $rows = EmiSchedule::query()
            ->where('status','overdue')
            ->orWhere(fn($q) => $q->where('status','pending')->where('due_date','<',now()))
            ->with('application.user')
            ->latest()->paginate(50);
        return view('admin.reports.defaulter', compact('rows'));
    }

    public function loan(Request $request)
    {
        $rows = LoanApplication::query()
            ->with('user','offer')
            ->when($request->status, fn($q,$s) => $q->where('status',$s))
            ->latest()->paginate(50);
        return view('admin.reports.loan', compact('rows'));
    }

    public function export(string $type)
    {
        // CSV stub
        $filename = "report_$type-".now()->format('Ymd_His').".csv";
        return response()->streamDownload(function () use ($type) {
            $out = fopen('php://output','w');
            if ($type === 'collection') {
                fputcsv($out, ['Date','User','Amount','Mode','Reference']);
                Transaction::where('type','credit')->chunk(500, function ($chunk) use ($out) {
                    foreach ($chunk as $r) fputcsv($out, [$r->created_at, $r->user_id, $r->amount, $r->mode, $r->txn_no]);
                });
            } elseif ($type === 'loan') {
                fputcsv($out, ['Application No','Customer','Type','Amount','Status']);
                LoanApplication::with('user')->chunk(500, function ($chunk) use ($out) {
                    foreach ($chunk as $r) fputcsv($out, [$r->application_no, $r->user->mobile_number, $r->loan_type, $r->requested_amount, $r->status]);
                });
            }
            fclose($out);
        }, $filename);
    }
}
