<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookCopy;
use App\Models\Loan;
use App\Models\Student;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        // General statistics
        $totalStudents = Student::count();
        $activeStudents = Student::where('is_active', true)->count();

        $totalBooks = Book::count();
        $totalCopies = BookCopy::count();

        // Copies by status
        $copyStats = BookCopy::select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $availableCopies = $copyStats[BookCopy::STATUS_AVAILABLE] ?? 0;
        $borrowedCopies = $copyStats[BookCopy::STATUS_BORROWED] ?? 0;
        $damagedCopies = $copyStats[BookCopy::STATUS_DAMAGED] ?? 0;
        $lostCopies = $copyStats[BookCopy::STATUS_LOST] ?? 0;

        // Loan statistics
        $activeLoans = Loan::whereNull('returned_at')->count();

        $overdueLoans = Loan::whereNull('returned_at')
            ->where('due_at', '<', now())
            ->count();

        $returnedLoans = Loan::whereNotNull('returned_at')->count();

        $totalLoans = Loan::count();

        // Top 5 most borrowed books
        $mostBorrowedBooks = DB::table('loans')
            ->join('book_copies', 'loans.book_copy_id', '=', 'book_copies.id')
            ->join('books', 'book_copies.book_id', '=', 'books.id')
            ->select(
                'books.id',
                'books.title',
                'books.author',
                DB::raw('COUNT(loans.id) as loans_count')
            )
            ->groupBy('books.id', 'books.title', 'books.author')
            ->orderByDesc('loans_count')
            ->limit(5)
            ->get();

        return view('reports.index', compact(
            'totalStudents',
            'activeStudents',
            'totalBooks',
            'totalCopies',
            'availableCopies',
            'borrowedCopies',
            'damagedCopies',
            'lostCopies',
            'activeLoans',
            'overdueLoans',
            'returnedLoans',
            'totalLoans',
            'mostBorrowedBooks'
        ));
    }
}
