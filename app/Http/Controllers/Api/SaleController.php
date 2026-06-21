<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use Illuminate\Http\Request;

class SaleController extends Controller
{
    public function index(Request $request)
    {
        $query = Sale::with('user')->orderBy('id', 'desc');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                  ->orWhere('remarks', 'like', "%{$search}%");
            });
        }

        if ($dateFrom = $request->input('date_from')) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }

        if ($dateTo = $request->input('date_to')) {
            $query->whereDate('created_at', '<=', $dateTo);
        }

        $sales = $query->paginate(10);

        return response()->json([
            'status' => true,
            'message' => 'Sales list fetched successfully',
            'data' => $sales
        ]);
    }



       public function store(Request $request)
    {
        $request->validate([
            'grand_total' => 'required|numeric',
        ]);

        $invoiceNumber = $this->generateInvoiceNumber();

        $sale = Sale::create([
            'invoice_number' => $invoiceNumber,
            'invoice_date' => now(),
            'user_id' => auth()->id(),
            'sub_total' => $request->sub_total ?? 0,
            'discount' => $request->discount ?? 0,
            'tax_amount' => $request->tax_amount ?? 0,
            'grand_total' => $request->grand_total,
            'paid_amount' => $request->paid_amount ?? 0,
            'due_amount' => $request->due_amount ?? 0,
            'payment_status' => 'pending',
            'status' => 'completed',
            'remarks' => $request->remarks ?? null,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Sale created successfully',
            'data' => $sale
        ]);
    }

    private function generateInvoiceNumber()
    {
        $bsYear = $this->getNepaliFiscalYear();
        $adYear = $this->getEnglishFiscalYear();

        $last = Sale::latest('id')->first();

        $next = 1;

        if ($last) {
            preg_match('/(\d+)$/', $last->invoice_number, $match);
            $next = isset($match[1]) ? ((int)$match[1] + 1) : 1;
        }

        return sprintf(
            'INV-%s-%s-%06d',
            $bsYear,
            $adYear,
            $next
        );
    }

    private function getEnglishFiscalYear()
    {
        $year = date('Y');
        $month = date('n');

        if ($month >= 7) {
            return $year.'/'.substr($year + 1, -2);
        }

        return ($year - 1).'/'.substr($year, -2);
    }

    private function getNepaliFiscalYear()
    {
        // Approximation (better: use nepali calendar package)
        $year = date('Y') + 57;
        $month = date('n');

        if ($month >= 7) {
            return $year.'/'.substr($year + 1, -2);
        }

        return ($year - 1).'/'.substr($year, -2);
    }
}


