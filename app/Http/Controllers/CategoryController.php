<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Services\CategoryService;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    protected $categoryService;
    public function __construct()
    {
        $this->categoryService = new CategoryService();
    }

    public function index(Request $request)
    {
        $params = $request->all();
        $params['paginate'] = $params['paginate'] ?? 10;
        $categories = $this->categoryService->search($params);
        return view('category.index', compact('categories'));
    }

    public function search(Request $request)
    {
        $categories = $this->categoryService->search($request->all());
        return view('category._table', compact('categories'));
    }

    public function create()
    {
        return view('category._form');
    }

    public function store(Request $request)
    {
        $this->categoryService->store($request->all());
        return redirect()->route('category.index');
    }

    public function edit($id)
    {
        $category = $this->categoryService->find($id);
        return view('category._form', compact('category'));
    }

    public function update(Request $request, $id)
    {
        return $this->categoryService->update($id, $request->all());
    }

    public function destroy($id)
    {
        return $this->categoryService->delete($id);
    }
}