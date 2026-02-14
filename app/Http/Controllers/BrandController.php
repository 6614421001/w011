<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    public function index()
    {
        $brands = Brand::orderByDesc('brand_id')->get();
        return view('brands.index', compact('brands'));
    }

    public function create()
    {
        return view('brands.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'brand_name' => 'required|string|max:255',
            'country' => 'required|string|max:255',
        ]);

        Brand::create($data);
        return redirect()->route('brands.index')->with('success', 'เพิ่มยี่ห้อแล้ว');
    }

    public function edit(Brand $brand)
    {
        return view('brands.edit', compact('brand'));
    }

    public function update(Request $request, Brand $brand)
    {
        $data = $request->validate([
            'brand_name' => 'required|string|max:255',
            'country' => 'required|string|max:255',
        ]);

        $brand->update($data);
        return redirect()->route('brands.index')->with('success', 'แก้ไขยี่ห้อแล้ว');
    }

    public function destroy(Brand $brand)
    {
        $brand->delete();
        return redirect()->route('brands.index')->with('success', 'ลบยี่ห้อแล้ว');
    }
}
