<x-layouts.app :title="'Product Trash'">
    <div class="px-4 py-6 max-w-7xl mx-auto space-y-8">

        {{-- Success Message --}}
        @if(session('success'))
            <div class="rounded-lg bg-sky-100 p-4 text-sm text-sky-800 dark:bg-sky-900/30 dark:text-sky-200 border border-sky-200 dark:border-sky-800">
                {{ session('success') }}
            </div>
        @endif

        {{-- Header --}}
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-slate-900 dark:text-sky-50">Product Trash</h1>
                <p class="mt-1 text-sm text-slate-500 dark:text-sky-300/60">
                    Restore or permanently delete removed products
                </p>
            </div>
            <a href="{{ route('dashboard') }}"
               class="rounded-lg bg-blue-900 px-4 py-2 text-sm font-medium text-sky-50 hover:bg-blue-800 transition shadow-sm ring-1 ring-blue-700">
                Back to Products
            </a>
        </div>

        {{-- Summary Card --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <div class="bg-white dark:bg-blue-950/40 border border-slate-200 dark:border-blue-900 rounded-xl shadow-sm p-6 flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-600 dark:text-sky-300">Products in Trash</p>
                    <h3 class="mt-2 text-3xl font-bold text-blue-900 dark:text-sky-400">
                        {{ $products->count() }}
                    </h3>
                </div>
                <div class="rounded-full bg-red-50 p-3 dark:bg-red-900/20">
                    <svg class="w-7 h-7 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                              d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4h6v3"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Trash Table --}}
        <div class="bg-white dark:bg-blue-950/20 border border-slate-200 dark:border-blue-900 rounded-xl shadow-sm p-6 overflow-x-auto">
            <h2 class="text-lg font-semibold text-blue-950 dark:text-sky-100 mb-4">
                Deleted Products
            </h2>

            @if($products->isEmpty())
                <div class="rounded-lg border border-dashed border-slate-300 dark:border-blue-800 p-12 text-center">
                    <p class="text-sm text-slate-500 dark:text-sky-400/50">
                        No deleted products found in the archive.
                    </p>
                </div>
            @else
                <table class="w-full min-w-[900px] table-auto border-collapse">
                    <thead>
                        <tr class="bg-slate-50 dark:bg-blue-900/40">
                            <th class="px-4 py-2 text-left text-sm font-semibold text-blue-900 dark:text-sky-200">Image</th>
                            <th class="px-4 py-2 text-left text-sm font-semibold text-blue-900 dark:text-sky-200">Product Name</th>
                            <th class="px-4 py-2 text-left text-sm font-semibold text-blue-900 dark:text-sky-200">Category</th>
                            <th class="px-4 py-2 text-left text-sm font-semibold text-blue-900 dark:text-sky-200">SKU</th>
                            <th class="px-4 py-2 text-left text-sm font-semibold text-blue-900 dark:text-sky-200">Price</th>
                            <th class="px-4 py-2 text-left text-sm font-semibold text-blue-900 dark:text-sky-200">Deleted At</th>
                            <th class="px-4 py-2 text-center text-sm font-semibold text-blue-900 dark:text-sky-200">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100 dark:divide-blue-900/50">
                        @foreach($products as $product)
                            <tr class="hover:bg-sky-50/50 dark:hover:bg-blue-900/20 transition-colors">

                                {{-- Image --}}
                                <td class="px-4 py-3">
                                    @if($product->image)
                                        <img
                                            src="{{ Storage::url($product->image) }}"
                                            class="h-12 w-12 rounded-lg object-cover ring-2 ring-sky-100 dark:ring-blue-800"
                                        >
                                    @else
                                        <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-sky-100 text-sky-600 dark:bg-blue-900/50 dark:text-sky-400">
                                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                            </svg>
                                        </div>
                                    @endif
                                </td>

                                {{-- Name --}}
                                <td class="px-4 py-2 text-sm font-medium text-slate-900 dark:text-sky-50">
                                    {{ $product->name }}
                                </td>

                                {{-- Category --}}
                                <td class="px-4 py-2 text-sm text-slate-600 dark:text-sky-200">
                                    {{ $product->category?->name ?? 'Uncategorized' }}
                                </td>

                                {{-- SKU --}}
                                <td class="px-4 py-2 text-sm font-mono text-slate-500 dark:text-sky-400">
                                    {{ $product->sku ?? 'N/A' }}
                                </td>

                                {{-- Price --}}
                                <td class="px-4 py-2 text-sm font-semibold text-blue-900 dark:text-sky-300">
                                    ${{ number_format($product->price, 2) }}
                                </td>

                                {{-- Deleted At --}}
                                <td class="px-4 py-2 text-sm text-slate-500 dark:text-sky-400/70">
                                    {{ $product->deleted_at->format('M d, Y') }}
                                    <div class="text-xs opacity-75">
                                        {{ $product->deleted_at->format('h:i A') }}
                                    </div>
                                </td>

                                {{-- Actions --}}
                                <td class="px-4 py-2 text-center">
                                    <div class="flex justify-center gap-3">

                                        {{-- Restore --}}
                                        <form method="POST" action="{{ route('products.restore', $product->id) }}">
                                            @csrf
                                            <button type="submit"
                                                onclick="return confirm('Restore this product?')"
                                                class="text-sky-600 hover:text-sky-700 dark:text-sky-400 dark:hover:text-sky-300 font-medium text-sm">
                                                Restore
                                            </button>
                                        </form>

                                        <span class="text-slate-300 dark:text-blue-900">|</span>

                                        {{-- Delete Forever --}}
                                        <form method="POST" action="{{ route('products.force-delete', $product->id) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                onclick="return confirm('Permanently delete this product? This cannot be undone!')"
                                                class="text-red-600 hover:text-red-700 font-medium text-sm">
                                                Delete Forever
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>

    </div>
</x-layouts.app>