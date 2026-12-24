<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use App\Models\Loan;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBooks     = Book::count();
        $totalStock     = (int) Book::sum('stock');
        $totalMembers   = User::where('role', 'member')->count();
        $totalCategories = Category::count();
        $activeLoans    = Loan::where('status', 'dipinjam')->count();
        $overdueLoans   = Loan::where('status', 'dipinjam')
            ->where('due_date', '<', today()->toDateString())
            ->count();
        $recentLoans    = Loan::with(['user', 'book'])
            ->latest('loan_date')
            ->latest('id')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalBooks',
            'totalStock',
            'totalMembers',
            'totalCategories',
            'activeLoans',
            'overdueLoans',
            'recentLoans'
        ));
    }
}
