<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Member;
use App\Models\BorrowTransaction;
use Illuminate\Http\Request;

class BorrowTransactionController extends Controller
{
    public function issueForm()
    {
        return view('borrow.issue', [
            'books' => Book::all(),
            'members' => Member::all()
        ]);
    }

    public function issue(Request $request)
    {
        $data = $request->validate([
            'book_id' => 'required',
            'member_id' => 'required',
            'issue_date' => 'required',
            'due_date' => 'required'
        ]);

        BorrowTransaction::create($data + [
            'status' => 'issued'
        ]);

        $book = Book::find($request->book_id);
        $book->decrement('available_quantity');

        return back();
    }

    public function history()
    {
        $transactions = BorrowTransaction::with('book','member')->get();
        return view('borrow.history', compact('transactions'));
    }

    public function returnForm()
    {
        $transactions = BorrowTransaction::where('status','issued')->get();
        return view('borrow.returns', compact('transactions'));
    }

    public function returnBook(BorrowTransaction $transaction)
    {
        $transaction->update([
            'status' => 'returned',
            'return_date' => now()
        ]);

        $transaction->book->increment('available_quantity');

        return back();
    }
}