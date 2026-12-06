<?php

namespace App\Http\Controllers;

use App\Models\BookCopy;
use App\Models\Loan;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Throwable;

class LoanController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        $loans = Loan::query()
            ->with(['student', 'bookCopy.book', 'handledBy'])
            ->when($search, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->whereHas('student', function ($studentQuery) use ($search) {
                        $studentQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('student_number', 'like', "%{$search}%");
                    })
                    ->orWhereHas('bookCopy', function ($copyQuery) use ($search) {
                        $copyQuery->where('copy_code', 'like', "%{$search}%")
                            ->orWhereHas('book', function ($bookQuery) use ($search) {
                                $bookQuery->where('title', 'like', "%{$search}%");
                            });
                    });
                });
            })
            ->latest('borrowed_at')
            ->paginate(10)
            ->withQueryString();

        return view('loans.index', compact('loans', 'search'));
    }

    public function create()
    {
        $loanDays = config('library.loan_days');
        $maxActiveLoans = config('library.max_active_loans');

        if (
            !is_numeric($loanDays) ||
            (int) $loanDays < 1 ||
            !is_numeric($maxActiveLoans) ||
            (int) $maxActiveLoans < 1
        ) {
            return redirect()
                ->route('loans.index')
                ->with('error', 'Please configure the library loan policy before creating loans.');
        }

        $students = Student::where('is_active', true)
            ->orderBy('name')
            ->get();

        $copies = BookCopy::with('book')
            ->where('status', BookCopy::STATUS_AVAILABLE)
            ->orderBy('copy_code')
            ->get();

        return view('loans.create', compact(
            'students',
            'copies',
            'loanDays',
            'maxActiveLoans'
        ));
    }

    public function store(Request $request)
    {
        $loanDays = config('library.loan_days');
        $maxActiveLoans = config('library.max_active_loans');

        if (
            !is_numeric($loanDays) ||
            (int) $loanDays < 1 ||
            !is_numeric($maxActiveLoans) ||
            (int) $maxActiveLoans < 1
        ) {
            return redirect()
                ->route('loans.index')
                ->with('error', 'Please configure the library loan policy before creating loans.');
        }

        $validated = $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'book_copy_id' => ['required', 'exists:book_copies,id'],
        ]);

        try {
            DB::transaction(function () use ($validated, $loanDays, $maxActiveLoans) {

                // Lock the student to serialize borrowing operations for this student.
                $student = Student::whereKey($validated['student_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if (!$student->is_active) {
                    throw new \DomainException('This student is inactive and cannot borrow books.');
                }

                $activeLoansCount = Loan::where('student_id', $student->id)
                    ->whereNull('returned_at')
                    ->count();

                if ($activeLoansCount >= (int) $maxActiveLoans) {
                    throw new \DomainException('This student has reached the maximum number of active loans.');
                }

                // Lock the physical copy to prevent simultaneous borrowing.
                $copy = BookCopy::whereKey($validated['book_copy_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($copy->status !== BookCopy::STATUS_AVAILABLE) {
                    throw new \DomainException('This book copy is not available.');
                }

                $hasActiveLoan = Loan::where('book_copy_id', $copy->id)
                    ->whereNull('returned_at')
                    ->exists();

                if ($hasActiveLoan) {
                    throw new \DomainException('This book copy already has an active loan.');
                }

                Loan::create([
                    'student_id' => $student->id,
                    'book_copy_id' => $copy->id,
                    'handled_by' => auth()->id(),
                    'borrowed_at' => now(),
                    'due_at' => now()->addDays((int) $loanDays),
                    'returned_at' => null,
                    'status' => Loan::STATUS_BORROWED,
                ]);

                $copy->update([
                    'status' => BookCopy::STATUS_BORROWED,
                ]);
            });

        } catch (\DomainException $exception) {
            return back()
                ->withInput()
                ->with('error', $exception->getMessage());

        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->withInput()
                ->with('error', 'An unexpected error occurred while creating the loan.');
        }

        return redirect()
            ->route('loans.index')
            ->with('success', 'Book borrowed successfully.');
    }

    public function returnForm(Loan $loan)
    {
        if ($loan->returned_at !== null) {
            return redirect()
                ->route('loans.index')
                ->with('error', 'This loan has already been returned.');
        }

        $loan->load(['student', 'bookCopy.book']);

        return view('loans.return', compact('loan'));
    }

    public function returnBook(Request $request, Loan $loan)
    {
        $validated = $request->validate([
            'copy_status' => [
                'required',
                Rule::in([
                    BookCopy::STATUS_AVAILABLE,
                    BookCopy::STATUS_DAMAGED,
                    BookCopy::STATUS_LOST,
                ]),
            ],
        ]);

        try {
            DB::transaction(function () use ($loan, $validated) {

                $lockedLoan = Loan::whereKey($loan->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($lockedLoan->returned_at !== null) {
                    throw new \DomainException('This loan has already been returned.');
                }

                $copy = BookCopy::whereKey($lockedLoan->book_copy_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $lockedLoan->update([
                    'returned_at' => now(),
                    'status' => Loan::STATUS_RETURNED,
                ]);

                $copy->update([
                    'status' => $validated['copy_status'],
                ]);
            });

        } catch (\DomainException $exception) {
            return redirect()
                ->route('loans.index')
                ->with('error', $exception->getMessage());

        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->with('error', 'An unexpected error occurred while returning the book.');
        }

        return redirect()
            ->route('loans.index')
            ->with('success', 'Book returned successfully.');
    }
}
