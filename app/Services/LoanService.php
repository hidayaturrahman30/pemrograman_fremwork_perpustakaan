<?php

namespace App\Services;

use App\Models\Book;
use App\Models\Loan;
use App\Models\User;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\DB;

class LoanService
{
    public function borrow(int $userId, int $bookId): Loan
    {
        return DB::transaction(function () use ($userId, $bookId) {
            $user = User::where('role', 'member')->findOrFail($userId);
            $book = Book::lockForUpdate()->findOrFail($bookId);

            if ($book->stock < 1) {
                throw new Exception("Buku '{$book->title}' tidak tersedia (stok kosong).");
            }

            $maxLoans = config('perpustakaan.max_active_loans', 3);
            $activeCount = Loan::where('user_id', $userId)->where('status', 'dipinjam')->count();

            if ($activeCount >= $maxLoans) {
                throw new Exception("Anggota telah meminjam {$activeCount} buku. Batas maksimal adalah {$maxLoans} buku.");
            }

            $hasOverdue = Loan::where('user_id', $userId)
                ->where('status', 'dipinjam')
                ->where('due_date', '<', Carbon::today())
                ->exists();

            if ($hasOverdue) {
                throw new Exception('Anggota memiliki pinjaman yang melewati batas waktu. Kembalikan buku terlebih dahulu.');
            }

            $book->decrement('stock');
            $loanDate = Carbon::today();
            $dueDate = $loanDate->copy()->addDays(config('perpustakaan.loan_duration_days', 7));

            return Loan::create([
                'user_id'   => $user->id,
                'book_id'   => $book->id,
                'loan_date' => $loanDate,
                'due_date'  => $dueDate,
                'status'    => 'dipinjam',
                'fine'      => 0,
            ]);
        });
    }

    public function returnBook(int $loanId): Loan
    {
        return DB::transaction(function () use ($loanId) {
            $loan = Loan::lockForUpdate()->findOrFail($loanId);

            if ($loan->status !== 'dipinjam') {
                throw new Exception('Buku sudah dikembalikan atau batal.');
            }

            $loan->book->increment('stock');

            $fine = 0;
            $status = 'dikembalikan';

            if ($loan->due_date->lt(today())) {
                $lateDays = (int) $loan->due_date->diffInDays(today());
                $fine = $lateDays * config('perpustakaan.fine_per_day', 1000);
                $status = 'terlambat';
            }

            $loan->update([
                'return_date' => today()->toDateString(),
                'status'      => $status,
                'fine'        => $fine,
            ]);

            return $loan->fresh();
        });
    }
}
