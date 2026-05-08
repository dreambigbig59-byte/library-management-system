<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Member;
use App\Models\BorrowTransaction;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'books' => Book::count(),
            'members' => Member::count(),
            'issued' => BorrowTransaction::where('status', 'issued')->count(),
            'overdue' => BorrowTransaction::where('status', 'overdue')->count(),
        ]);
    }
}