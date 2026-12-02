<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $products = Product::latest()->get();
        return view("products.index", compact("products"));
    }

    //Show the form for creating a new resource.
    // 2. CREATE (Form): Add product wala page dikhao
    public function create(): View
    {
        return view("products.create");
    }

    //Store a newly created resource in storage.
    // 3. CREATE (Save): Form validate karke DB mein save karo
    public function store(Request $request)
    {
        $validate = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'description' => ['required', 'string'],
        ]);

        Product::create($validate);
        return redirect()
            ->route('products.index')
            ->with('success', 'Product created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        //
    }

    //Show the form for editing the specified resource.
    // 4. UPDATE (Form): Edit page dikhao
    // Note: Laravel {product} ID dekh ke khud DB se Product fetch kar leta hai!
    public function edit(Product $product): View
    {
        return view('products.edit', compact('product'));
    }

    // Update the specified resource in storage.
    // 5. UPDATE (Save): Existing product update karo
    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
        ]);

        $product->update($validated);

        return redirect()
            ->route('products.index')
            ->with('success', 'Product update ho gaya!');
    }

    //Remove the specified resource from storage.
    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();
        return redirect()
            ->route('products.index')
            ->with('success', ' Product delete ho gyaa');
    }
}
