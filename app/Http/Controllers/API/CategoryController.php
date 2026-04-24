<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\API\BaseController;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CategoryController extends BaseController
{
    public function index(Request $request)
    {

        $query = Category::query();

        if ($request->has('search') && !empty($request->search)) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }


        $categories = $query->orderBy('name', 'asc')->get();

        return $this->successResponse($categories, 'Categories retrieved successfully');
    }
    //store created categories
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|unique:categories,name',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse($validator->errors(), 422);
        }

        $category = Category::create($request->all());

        return $this->successResponse($category, 'Category created successfully');
    }
}
