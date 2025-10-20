<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Category;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $stats = [];

        switch ($user->role) {
            case User::ROLE_ADMIN:
                $stats = [
                    'total_books'      => Book::count(),
                    'total_categories' => Category::count(),
                    'total_members'    => User::where('role', '!=', User::ROLE_ADMIN)->count(),
                    'total_borrowings' => Borrowing::count(),
                    'active_borrowings'=> Borrowing::where('status', 'borrowed')->count(),
                ];
                break;

            case User::ROLE_GURU:
                $stats = [
                    'total_books'            => Book::count(),
                    'borrowings_by_students' => Borrowing::whereHas('user', fn($q) => $q->where('role', User::ROLE_SISWA))->count(),
                    'active_borrowings'      => Borrowing::where('status', 'borrowed')->count(),
                ];
                break;

            case User::ROLE_SISWA:
                $stats = [
                    'my_borrowings'     => Borrowing::where('user_id', $user->id)->count(),
                    'currently_borrowed'=> Borrowing::where('user_id', $user->id)->where('status', 'borrowed')->count(),
                ];
                break;
        }

        return view('dashboard', compact('stats'));
    }
}
