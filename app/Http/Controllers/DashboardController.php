<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        if ($request->user()->role !== 'admin') {
            return view('dashboard.member', [
                'activeLoans' => $request->user()->loans()
                    ->with('book')
                    ->where('status', 'borrowed')
                    ->latest('loan_date')
                    ->take(4)
                    ->get(),
                'loanCount' => $request->user()->loans()->count(),
                'reminderLoans' => $request->user()->loans()
                    ->with('book')
                    ->where('status', 'borrowed')
                    ->whereDate('due_date', '<=', today()->addDays(2))
                    ->orderBy('due_date')
                    ->get(),
            ]);
        }

        $weeklyActivity = collect(range(6, 0))->map(function (int $daysAgo): array {
            $date = today()->subDays($daysAgo);

            return [
                'date' => $date,
                'total' => Loan::whereDate('loan_date', $date)->count(),
            ];
        });

        return view('dashboard.admin', [
            'bookCount' => Book::count(),
            'memberCount' => User::where('role', 'member')->count(),
            'activeLoans' => Loan::where('status', 'borrowed')->count(),
            'overdueCount' => Loan::where('status', 'borrowed')->whereDate('due_date', '<', today())->count(),
            'recentLoans' => Loan::with(['member', 'book'])->latest('loan_date')->take(6)->get(),
            'popularBooks' => Book::withCount('loans')->orderByDesc('loans_count')->take(4)->get(),
            'weeklyActivity' => $weeklyActivity,
            'maxActivity' => max(1, (int) $weeklyActivity->max('total')),
        ]);
    }
}
