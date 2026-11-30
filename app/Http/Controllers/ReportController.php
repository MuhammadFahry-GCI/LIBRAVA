<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'start' => ['nullable', 'date'],
            'end' => ['nullable', 'date', 'after_or_equal:start'],
        ]);

        $loans = Loan::with(['member', 'book'])
            ->when($validated['start'] ?? null, fn ($query, string $start) => $query->whereDate('loan_date', '>=', $start))
            ->when($validated['end'] ?? null, fn ($query, string $end) => $query->whereDate('loan_date', '<=', $end))
            ->latest('loan_date')
            ->get();

        return view('reports.index', [
            'loans' => $loans,
            'start' => $validated['start'] ?? '',
            'end' => $validated['end'] ?? '',
        ]);
    }
}
