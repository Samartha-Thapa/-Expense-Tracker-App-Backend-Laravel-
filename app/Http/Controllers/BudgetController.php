<?php

namespace App\Http\Controllers;

use App\Http\Requests\storeBudgetRequest;
use App\Http\Requests\updateBudgetRequest;
use App\Models\Budget;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BudgetController extends Controller
{
    public function index(){
        $budgets = Budget::with(['category', 'transactions'])->where('user_id', Auth::id())->get();

        $budgets->each(function ($budget) {
            $budget->spent = $budget->transactions->where('type', 'expense')->sum('amount');
            $budget->percentage = $budget->limit > 0 
                    ? round(($budget->spent / $budget->limit) * 100)
                    : 0;
        });
        return response()->json($budgets);
}

    public function store(storeBudgetRequest $request) {

        $existing = Budget::where('user_id', Auth::id())
            ->where('category_id', $request['category_id'])
            ->where('active', true)
            ->first();

        if($existing) {
            return response()->json([
                'message' => 'You already have an active budget for this category',
            ], 400);
        }

        $start = Carbon::today();
        
        $end = match($request['period']) {
            'weekly' => $start->copy()->addWeek(),
            'monthly' => $start->copy()->addMonth(),
            'yearly' => $start->copy()->addYear(),
        };

        $budget = Budget::create([
            'user_id' => Auth::id(),
            'category_id' => $request['category_id'],
            'limit' => $request['limit'],
            'spent' => 0,
            'start_date' => $start,
            'end_date' => $end,
            'active' => true,
        ]);

        return response()->json($budget, 201);
    }

    public function update(updateBudgetRequest $request, $id) {
        $budget = Budget::findOrFail($id);
        $start = Carbon::parse($budget->start_date);

        $end = match($request->period) {
            'weekly' => $start->copy()->addWeek(),
            'monthly' => $start->copy()->addMonth(),
            'yearly' => $start->copy()->addYear(),
        };

        $budget->update([
            'category_id' => $request->category_id,
            'limit' => $request->limit,
            'end_date' => $end,
        ]);

        return response()->json($budget, 200);
    }

    public function destroy($id) {
        Budget::destroy($id);
        return response()->json(null, 204);
    }
}
