<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    public function index() {
        $categories = Category::all();
        return response()->json($categories);
    }

    public function show($user_id) {
        $categories = Category::all();

        $categories->each(function ($category) use ($user_id) {
            $transactions = $category->transactions()->where('user_id', $user_id)->get();
            $category->transactions = $transactions;
            $category->spent = $transactions->where('type', 'expense')->sum('amount');
        });

        return response()->json($categories);
    }
}
