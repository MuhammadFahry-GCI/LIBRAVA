<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LoanController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim($request->string('q')->toString());
        $loans = Loan::with(['member', 'book'])
            ->when($search, fn (Builder $query) => $query->whereHas('member', fn (Builder $member) => $member
                ->where('name', 'like', "%{$search}%")
                ->orWhere('nim', 'like', "%{$search}%"))
                ->orWhereHas('book', fn (Builder $book) => $book->where('title', 'like', "%{$search}%")))
            ->latest('loan_date')
            ->paginate(12)
            ->withQueryString();

        return view('loans.index', [
            'loans' => $loans,
            'members' => User::where('role', 'member')->orderBy('name')->get(),
            'books' => Book::where('stock', '>', 0)->orderBy('title')->get(),
            'search' => $search,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'user_id' => ['required', 'integer', Rule::exists('users', 'id')->where(fn ($query) => $query->where('role', 'member'))],
            'book_id' => ['required', 'integer', 'exists:books,id'],
            'due_date' => ['required', 'date', 'after_or_equal:today'],
        ]);

        DB::transaction(function () use ($validated, $request): void {
            $book = Book::whereKey($validated['book_id'])->lockForUpdate()->firstOrFail();

            if ($book->stock < 1) {
                throw ValidationException::withMessages(['book_id' => 'Buku tersebut sedang tidak tersedia.']);
            }

            $book->decrement('stock');
            Loan::create([
                'user_id' => $validated['user_id'],
                'book_id' => $book->id,
                'admin_id' => $request->user()->id,
                'loan_date' => today(),
                'due_date' => $validated['due_date'],
                'status' => 'borrowed',
            ]);
        });

        return redirect()->route('loans.index')->with('success', 'Peminjaman berhasil dicatat.');
    }

    public function returnBook(Loan $loan): RedirectResponse
    {
        DB::transaction(function () use ($loan): void {
            $lockedLoan = Loan::whereKey($loan->id)->lockForUpdate()->firstOrFail();

            if ($lockedLoan->status !== 'borrowed') {
                throw ValidationException::withMessages(['loan' => 'Transaksi ini sudah dikembalikan.']);
            }

            $book = Book::whereKey($lockedLoan->book_id)->lockForUpdate()->firstOrFail();
            $book->increment('stock');
            $lockedLoan->update([
                'status' => 'returned',
                'returned_at' => today(),
            ]);
        });

        return back()->with('success', 'Pengembalian berhasil dicatat dan stok buku diperbarui.');
    }

    public function memberHistory(Request $request): View
    {
        $loans = $request->user()->loans()
            ->with('book')
            ->latest('loan_date')
            ->paginate(10);

        return view('loans.history', compact('loans'));
    }

    public function receipt(Request $request, Loan $loan): View
    {
        abort_unless($request->user()->role === 'admin' || $loan->user_id === $request->user()->id, 403);

        return view('loans.receipt', [
            'loan' => $loan->load(['member', 'book', 'admin']),
        ]);
    }
}
