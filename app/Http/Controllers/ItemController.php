<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\Category;

class ItemController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        //nanti add lendings
        $items = Item::with(['category', 'lendings'])->get();

        return view('admin.items', compact('items', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'category_id' => 'required',
            'total' => 'required|integer'
        ]);

        Item::create([
            'name' => $request->name,
            'category_id' => $request->category_id,
            'stock' => $request->total,
            'damaged_items' => 0,
            'repaired_items' => 0
        ]);

        return redirect()->back()->with('success', 'Item berhasil ditambahkan');
    }

    public function showItemStaff()
    {
        $items = Item::with(['category', 'lendings'])->get();
        return view('staff.items', compact('items'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required',
            'category_id' => 'required',
            'total' => 'required|integer',
            'new_broken' => 'nullable|integer|min:0'
        ]);

        $item = Item::findOrFail($id);
        // ambil repair lama
        $currentBroken = $item->damaged_items;
        // input baru
        $newBroken = $request->new_broken ?? 0;
        $item->update([
            'name' => $request->name,
            'category_id' => $request->category_id,
            'stock' => $request->total,
            'damaged_items' => $currentBroken + $newBroken,
        ]);
        return redirect()->back()->with('success', 'Item berhasil diupdate');
    }
}