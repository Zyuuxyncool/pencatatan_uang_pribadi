<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Category;
use App\Services\TransactionService;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    protected $transactionService;
    public function __construct()
    {
        $this->transactionService = new TransactionService();
    }

    public function index(Request $request)
    {
        $categories = Category::orderBy('name')->get();
        return view('transaction.index', compact('categories'));
    }

    public function search(Request $request)
    {
        $transactions = $this->transactionService->search($request->all());
        return view('transaction._table', compact('transactions'));
    }

    public function create()
    {
        $transaction = new Transaction();
        $categories = Category::orderBy('name')->get();
        return view('transaction._form', compact('transaction', 'categories'));
    }

    public function store(Request $request)
    {
        return $this->transactionService->store($request->all());
    }

    public function edit($id)
    {
        $transaction = $this->transactionService->find($id);
        $categories = Category::orderBy('name')->get();
        return view('transaction._form', compact('transaction', 'categories'));
    }

    public function update(Request $request, $id)
    {
        return $this->transactionService->update($id, $request->all());
    }

    public function destroy($id)
    {
        return $this->transactionService->delete($id);
    }
}