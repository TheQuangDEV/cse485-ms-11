<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Read: with('category') de tranh N+1 + paginate(10) theo yeu cau phieu 11.
     */
    public function index()
    {
        $products = Product::with('category')
            ->orderByDesc('id')
            ->paginate(10);

        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.products.create', compact('categories'));
    }

    /**
     * Create: validate day du - unique sku, exists category (nhu P09).
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'sku' => ['required', 'string', 'max:50', 'unique:products,sku'],
            'name' => ['required', 'string', 'max:150'],
            'price' => ['required', 'integer', 'min:0'],
            'qty' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
        ], [
            'category_id.required' => 'Vui long chon danh muc.',
            'category_id.exists' => 'Danh muc khong hop le.',
            'sku.required' => 'SKU bat buoc.',
            'sku.unique' => 'SKU nay da ton tai.',
            'name.required' => 'Ten san pham bat buoc.',
            'price.required' => 'Gia bat buoc.',
            'qty.required' => 'So luong bat buoc.',
        ]);

        Product::create($data);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Them san pham thanh cong.');
    }

    // edit/update/destroy -> hoan thien o Phieu 12
}
