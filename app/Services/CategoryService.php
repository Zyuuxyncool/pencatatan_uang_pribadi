<?php

namespace App\Services;
use App\Models\Category;

class CategoryService extends Service
{
    public function search($params = [])
    {
        $category = Category::orderBy('name');
        
        // Filter by keyword (search in name and description)
        if (!empty($params['keyword'])) {
            $category = $category->where(function($q) use ($params) {
                $q->where('name', 'like', '%' . $params['keyword'] . '%')
                  ->orWhere('description', 'like', '%' . $params['keyword'] . '%');
            });
        }
        
        // Filter by type
        if (!empty($params['type'])) {
            $category = $category->where('type', $params['type']);
        }
        
        return $this->searchResponse($params, $category);
    }

    public function find($value, $column = 'id')
    {
        return Category::where($column, $value)->first();
    }

    public function store($params)
    {
        return Category::create($params);
    }

    public function update($id, $params)
    {
        $category = Category::find($id);
        if (!empty($category)) $category->update($params);
        return $category;
    }

    public function delete($id)
    {
        $category = $this->find($id);
        if ($category) {
            try {
                $category->delete();
                return true;
            } catch (\Exception $e) {
                return ['error' => 'Delete cari kata template failed! This entry is currently being used'];
            }
        }
        return $category;

    }
}