<?php

namespace App\Services;
use App\Models\Transaction;

class TransactionService extends Service
{
    public function search($params = [])
    {
        $transaction = Transaction::orderBy('date', 'desc');
        
        // Filter by keyword (search in description and notes)
        if (!empty($params['keyword'])) {
            $transaction = $transaction->where(function($q) use ($params) {
                $q->where('description', 'like', '%' . $params['keyword'] . '%')
                  ->orWhere('notes', 'like', '%' . $params['keyword'] . '%');
            });
        }
        
        // Filter by type
        if (!empty($params['type'])) {
            $transaction = $transaction->where('type', $params['type']);
        }
        
        // Filter by category
        if (!empty($params['category_id'])) {
            $transaction = $transaction->where('category_id', $params['category_id']);
        }
        
        return $this->searchResponse($params, $transaction);
    }

    public function find($value, $column = 'id')
    {
        return Transaction::where($column, $value)->first();
    }

    public function store($params)
    {
        return Transaction::create($params);
    }

    public function update($id, $params)
    {
        $transaction = Transaction::find($id);
        if (!empty($transaction)) $transaction->update($params);
        return $transaction;
    }

    public function delete($id)
    {
        $transaction = $this->find($id);
        if ($transaction) {
            try {
                $transaction->delete();
                return true;
            } catch (\Exception $e) {
                return ['error' => 'Delete cari kata template failed! This entry is currently being used'];
            }
        }
        return $transaction;

    }
}