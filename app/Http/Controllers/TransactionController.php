<?php

namespace App\Http\Controllers;

use App\Http\Requests\storeTransactionRequest;
use App\Http\Requests\updateTransactionRequest;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{

    public function index() {
        $transations = Transaction::with('category')->where('user_id', Auth::id())->get();
        return response()->json($transations);
    }

    public function store(storeTransactionRequest $request) {
        $data = $request->validated();
        $data['user_id'] = Auth::id();
        $transaction = Transaction::create($data);
        $transaction->load('category');
        return response()->json($transaction, 201);
    }

    public function update(updateTransactionRequest $request, $id) {
        $task = Transaction::findOrFail($id);
        $task->update($request->all());
        return response()->json($task, 200);
    }

    public function destroy($id) {
        Transaction::destroy($id);
        return response()->json(null, 204);
    }
}
