<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;
use Dompdf\Dompdf;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');

        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('name', 'like', "%{$searchTerm}%")
                    ->orWhere('price', 'like', "%{$searchTerm}%");
            });
        }

        if ($request->filled('category_filter') && $request->category_filter != '') {
            $query->where('category_id', $request->category_filter);
        }
        $products = $query->latest()->get();
        $categories = Category::all();

        return view('dashboard', compact('products', 'categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string|max:1000',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

    if ($request->hasFile('photo')) {
        $photoPath = $request->file('photo')->store('product_photo', 'public');
        $validated['photo'] = $photoPath;
    }

        Product::create($validated);
        return redirect()->back()->with('success', 'Menu added successfully');
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string|max:1000',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            if ($product->photo) {
                Storage::disk('public')->delete($product->photo);
            }

            $photoPath = $request->file('photo')-> store('product_photo', 'public');
            $validated['photo'] = $photoPath;
        }

        $product->update($validated);
        return redirect()->back()->with('success', 'Menu updated successfully!');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.trash')->with('success', 'Menu deleted successfully!');
    }

    public function trash()
    { 
        $products = Product::onlyTrashed()->with('category')->latest('deleted_at')->get();
        $category = Category::all();

        return view('trash', compact('products', 'category'));
    }

    public function restore ($id)
    {
        $products = Product::withTrashed()->findOrFail($id);
        $products->restore();

        return redirect()->route('dashboard')->with('success', 'Product restores successfully');
    }

    public function forceDelete($id)
    {
        $product = Product::withTrashed()->findOrFail($id);

        if ($product->photo) {
            Storage::disk('public')->delete($product->photo);
        }

        $product->forceDelete();

        return redirect()->route('products.trash')->with('succes', 'Product permanently deleted successfuly');
    }

    public function export(Request $request)
    {
        $query = Product::with('category');

        if ($request->filled('search')) {
            $searchTerm = $request->search;
             $query->where(function($q) use ($searchTerm) {
                 $q->where('name', 'like', "%{$searchTerm}%")
                    ->orWhere('price', 'like', "%{$searchTerm}%");
             });
        }

        if ($request->filled('category_filter') && $request->category_filter != '') {
            $query->where('category_id', $request->category_filter);
        }

        $products = $query->latest()->get();

        $filename = 'products_report_' . date('Y-m-d_His') . '.pdf';

        $html = '<!DOCTYPE html>
                <html>
                <head>
                    <meta charset="UTF-8">
                    <title>Product Inventory Report</title>
                    <style>
                        body {
                            font-family: "Helvetica", Arial, sans-serif;
                            background: #f0f9ff; /* very light sky blue */
                            margin: 0;
                            padding: 30px;
                            color: #0f172a;
                        }

                        .container {
                            max-width: 1100px;
                            margin: auto;
                            background: #ffffff;
                            padding: 32px;
                            border-radius: 12px;
                            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
                        }

                        .header {
                            text-align: center;
                            margin-bottom: 25px;
                        }

                        .header h1 {
                            margin: 0;
                            font-size: 28px;
                            color: #0c4a6e; /* dark blue */
                            letter-spacing: 0.5px;
                        }

                        .header p {
                            margin-top: 6px;
                            font-size: 14px;
                            color: #64748b;
                        }

                        .divider {
                            height: 3px;
                            background: #0ea5e9; /* sky blue */
                            margin: 20px 0;
                            border-radius: 2px;
                        }

                        table {
                            width: 100%;
                            border-collapse: collapse;
                            font-size: 13px;
                        }

                        th {
                            background: #0c4a6e; /* dark blue */
                            color: #ffffff;
                            padding: 12px 10px;
                            text-align: left;
                            text-transform: uppercase;
                            font-size: 11px;
                        }

                        td {
                            padding: 10px;
                            border-bottom: 1px solid #e2e8f0;
                            vertical-align: middle;
                        }

                        tr:nth-child(even) {
                            background: #f8fafc;
                        }

                        .badge {
                            display: inline-block;
                            padding: 4px 10px;
                            font-size: 11px;
                            border-radius: 6px;
                            background: #e0f2fe; /* sky blue */
                            color: #0369a1; /* dark sky blue */
                            font-weight: 700;
                            text-transform: uppercase;
                        }

                        .price {
                            font-weight: bold;
                            color: #0c4a6e;
                        }

                        .footer {
                            margin-top: 30px;
                            text-align: center;
                            font-size: 12px;
                            color: #64748b;
                        }

                        @media print {
                            body { background: white; padding: 0; }
                            .container { border-radius: 0; box-shadow: none; }
                        }
                    </style>
                </head>
                <body>
                    <div class="container">

                        <div class="header">
                            <h1>Product Inventory Report</h1>
                            <p>
                                Generated on ' . date('F d, Y \\a\\t h:i A') . '<br>
                                Total Products: ' . $products->count() . '
                            </p>
                        </div>

                        <div class="divider"></div>

                        <table>
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Product Name</th>
                                    <th>Category</th>
                                    <th>Price</th>
                                    <th>Added Date</th>
                                </tr>
                            </thead>
                            <tbody>';
                $number = 1;
                foreach ($products as $product) {
                    $html .= '<tr>
                        <td>' . $number++ . '</td>
                        <td style="font-weight:600;">' . htmlspecialchars($product->name) . '</td>
                        <td><span class="badge">' . ($product->category?->name ?? 'General') . '</span></td>
                        <td class="price">$' . number_format($product->price, 2) . '</td>
                        <td>' . $product->created_at->format('Y-m-d') . '</td>
                    </tr>';
                }

                $html .= '</tbody>
                        </table>

                        <div class="footer">
                            <strong>Total Inventory Items: ' . $products->count() . '</strong><br/>
                            © ' . date('Y') . ' Product Management System. Confidential Document.
                        </div>
                    </div>
                </body>
                </html>';
        
        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        return $dompdf->stream($filename, ['Attachment' => true]);
    }
}
