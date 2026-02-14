<?php

namespace App\Http\Controllers;

use App\Models\Shoe;
use App\Models\Brand;
use App\Models\Category;
use Illuminate\Http\Request;

class ShoeController extends Controller
{
    public function index()
    {
        $shoes = Shoe::with(['brand','category'])->orderByDesc('shoe_id')->get();
        return view('shoes.index', compact('shoes'));
    }

    public function create()
    {
        $brands = Brand::orderBy('brand_name')->get();
        $categories = Category::orderBy('category_name')->get();
        return view('shoes.create', compact('brands','categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'model_name' => 'required|string|max:255',
            'color' => 'required|string|max:255',
            'size' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'release_date' => 'required|date',
            'brand_id' => 'required|exists:brands,brand_id',
            'category_id' => 'required|exists:categories,category_id',
        ]);

        // created_at ใน DB ใช้ค่า default current ได้
        Shoe::create($data);

        return redirect()->route('shoes.index')->with('success', 'เพิ่มรองเท้าแล้ว');
    }

    public function edit(Shoe $shoe)
    {
        $brands = Brand::orderBy('brand_name')->get();
        $categories = Category::orderBy('category_name')->get();
        return view('shoes.edit', compact('shoe','brands','categories'));
    }

    public function update(Request $request, Shoe $shoe)
    {
        $data = $request->validate([
            'model_name' => 'required|string|max:255',
            'color' => 'required|string|max:255',
            'size' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'release_date' => 'required|date',
            'brand_id' => 'required|exists:brands,brand_id',
            'category_id' => 'required|exists:categories,category_id',
        ]);

        $shoe->update($data);
        return redirect()->route('shoes.index')->with('success', 'แก้ไขรองเท้าแล้ว');
    }

    public function destroy(Shoe $shoe)
    {
        $shoe->delete();
        return redirect()->route('shoes.index')->with('success', 'ลบรองเท้าแล้ว');
    }
}
