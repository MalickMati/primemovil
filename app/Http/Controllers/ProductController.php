<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\ShopContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $category = $request->query('category');

        $products = ShopContext::scopeQuery(Product::query()->with('company'), 'products')
            ->when($search !== '', fn ($q) => $q->where(function ($sub) use ($search) {
                $sub->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            }))
            ->when($category, fn ($q) => $q->where('category', $category))
            ->orderBy('category')
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('products.index', compact('products', 'search', 'category'));
    }

    public function create(): View
    {
        return view('products.form', [
            'product' => new Product(['iva_rate' => 21.00, 'category' => 'moviles', 'is_active' => true, 'stock' => 1]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $companyId = ShopContext::writeCompanyId();
        $data = $this->validated($request, $companyId);
        $data['company_id'] = $companyId;
        Product::create($data);

        return redirect()->route('products.index')->with('success', 'Producto añadido al catálogo.');
    }

    public function edit(Product $product): View
    {
        $this->authorizeShop($product);

        return view('products.form', compact('product'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $this->authorizeShop($product);
        $product->update($this->validated($request, (int) $product->company_id, $product->id));

        return redirect()->route('products.index')->with('success', 'Producto actualizado.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $this->authorizeShop($product);
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Producto eliminado.');
    }

    private function authorizeShop(Product $product): void
    {
        $activeId = ShopContext::activeCompanyId();
        if ($activeId !== null && (int) $product->company_id !== $activeId) {
            abort(403, 'No tienes acceso a este producto.');
        }
    }

    private function validated(Request $request, int $companyId, ?int $ignoreId = null): array
    {
        $data = $request->validate([
            'sku' => [
                'required',
                'string',
                'max:64',
                Rule::unique('products', 'sku')
                    ->where(fn ($q) => $q->where('company_id', $companyId))
                    ->ignore($ignoreId),
            ],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'category' => ['required', 'in:moviles,accesorios,reparaciones,otros'],
            'price_without_iva' => ['required', 'numeric', 'min:0'],
            'iva_rate' => ['required', 'numeric', 'in:21,10,4,0'],
            'cost_price' => ['nullable', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
        ]);

        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
