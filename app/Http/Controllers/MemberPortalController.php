<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BorrowTransaction;
use Illuminate\Support\Facades\Auth;

class MemberPortalController extends Controller
{
    public function books()
    {
        $books = Book::all();
        return view('portal.books', compact('books'));
    }

    public function history()
    {
        $member = Auth::user()->member;

        $transactions = BorrowTransaction::where('member_id', $member->id)
            ->with('book')
            ->get();

        return view('portal.history', compact('transactions'));
    }
}