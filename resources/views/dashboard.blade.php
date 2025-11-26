<x-layouts.app :title="__('Menu Items')">

    <div class="space-y-6">

        @if(session('success'))
            <div class="rounded-lg bg-green-100 p-4 text-green-700 dark:bg-green-900/30 dark:text-green-300">
                {{ session('success') }}
            </div>
        @endif

        <!-- TOP SUMMARY CARDS -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <!-- Total Dishes -->
            <div class="rounded-xl border border-neutral-200 bg-white p-6 shadow-sm dark:border-neutral-700 dark:bg-neutral-800 flex items-center justify-between">
                <!-- Text -->
                <div>
                    <p class="text-sm text-neutral-500 dark:text-neutral-400">Total Menu</p>
                    <h2 class="mt-2 text-3xl font-bold text-neutral-900 dark:text-neutral-100">
                        {{ $products->count() }}
                    </h2>
                </div>
            
                <!-- Logo -->
                <div class="flex items-center">
                    <img src="{{ asset('images/menu.jpg') }}" 
                         alt="Logo" 
                         class="w-14 h-14 rounded-full object-cover">
                </div>
            </div>

            <!-- Active Dishes (same count for now) -->
            <div class="rounded-xl border border-neutral-200 bg-white p-6 shadow-sm dark:border-neutral-700 dark:bg-neutral-800 flex items-center justify-between">
                <!-- Text -->
                <div>
                    <p class="text-sm text-neutral-500 dark:text-neutral-400">Total Menu</p>
                    <h2 class="mt-2 text-3xl font-bold text-neutral-900 dark:text-neutral-100">
                        Salted Caramel
                    </h2>
                </div>
            
                <!-- Logo -->
                <div class="flex items-center">
                    <img src="{{ asset('images/seller.jpg') }}" 
                         alt="Logo" 
                         class="w-14 h-14 rounded-full object-cover">
                </div>
            </div>

            <!-- Total Categories -->
            <div class="rounded-xl border border-neutral-200 bg-white p-6 shadow-sm dark:border-neutral-700 dark:bg-neutral-800 flex items-center justify-between">
                <!-- Text -->
                <div>
                    <p class="text-sm text-neutral-500 dark:text-neutral-400">Total Menu</p>
                    <h2 class="mt-2 text-3xl font-bold text-neutral-900 dark:text-neutral-100">
                        {{ $categories->count() }}
                    </h2>
                </div>
            
                <!-- Logo -->
                <div class="flex items-center">
                    <img src="{{ asset('images/categories.jpg') }}" 
                         alt="Logo" 
                         class="w-14 h-14 rounded-full object-cover">
                </div>
            </div>

        </div>
        <!-- END TOP CARDS -->

        <!-- CARD WRAPPER -->
        <div class="relative h-full flex-1 overflow-hidden rounded-xl border border-neutral-200 bg-white shadow-sm dark:border-neutral-700 dark:bg-neutral-800">
            <div class="flex h-full flex-col p-6 space-y-6">

                <!-- ADD NEW DISH FORM -->
                <div class="rounded-xl border border-neutral-200 bg-neutral-50 p-6 shadow-sm dark:border-neutral-700 dark:bg-neutral-900/50">
                    <h2 class="mb-4 text-xl font-semibold text-neutral-900 dark:text-neutral-100">
                        Add New Menu
                    </h2>

                    <form action="{{ route('products.store') }}" method="POST" class="grid gap-6 md:grid-cols-2">
                        @csrf

                        <!-- Dish Name -->
                        <div>
                            <label class="mb-1 block text-sm font-medium text-neutral-700 dark:text-neutral-300">Dish Name</label>
                            <input type="text" name="name" value="{{ old('name') }}" required
                                   placeholder="Enter menu name"
                                   class="w-full rounded-xl border border-neutral-300 bg-white px-4 py-2.5 text-sm shadow-sm
                                          focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20
                                          dark:border-neutral-600 dark:bg-neutral-800 dark:text-neutral-100">
                            @error('name')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Price -->
                        <div>
                            <label class="mb-1 block text-sm font-medium text-neutral-700 dark:text-neutral-300">Price</label>
                            <input type="number" step="0.01" name="price" value="{{ old('price') }}" required
                                   placeholder="Enter price"
                                   class="w-full rounded-xl border border-neutral-300 bg-white px-4 py-2.5 text-sm shadow-sm
                                          focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20
                                          dark:border-neutral-600 dark:bg-neutral-800 dark:text-neutral-100">
                            @error('price')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Category -->
                        <div class="md:col-span-2">
                            <label class="mb-1 block text-sm font-medium text-neutral-700 dark:text-neutral-300">Category</label>
                            <select name="category_id"
                                    class="w-full rounded-xl border border-neutral-300 bg-white px-4 py-2.5 text-sm shadow-sm
                                           focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20
                                           dark:border-neutral-600 dark:bg-neutral-800 dark:text-neutral-100">
                                <option value="">Select Category</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div class="md:col-span-2">
                            <label class="mb-1 block text-sm font-medium text-neutral-700 dark:text-neutral-300">Description</label>
                            <textarea name="description" rows="2"
                                      placeholder="Enter menu description"
                                      class="w-full rounded-xl border border-neutral-300 bg-white px-4 py-2.5 text-sm shadow-sm
                                             focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20
                                             dark:border-neutral-600 dark:bg-neutral-800 dark:text-neutral-100">{{ old('description') }}</textarea>
                            @error('description')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="md:col-span-2">
                            <button type="submit"
                                    class="rounded-xl bg-blue-600 px-6 py-2.5 text-sm font-medium text-white shadow-sm
                                           transition hover:bg-blue-700 focus:ring-2 focus:ring-blue-500/20">
                                Add Dish
                            </button>
                        </div>
                    </form>
                </div>

                <!-- MENU TABLE -->
                <div class="flex-1 overflow-auto">
                    <h2 class="mb-4 text-xl font-semibold text-neutral-900 dark:text-neutral-100">
                        Menu List
                    </h2>

                    <div class="overflow-x-auto rounded-xl border border-neutral-200 shadow-sm dark:border-neutral-700">
                        <table class="w-full min-w-full">
                            <thead>
                                <tr class="bg-neutral-100 dark:bg-neutral-900/40 border-b border-neutral-300 dark:border-neutral-700">
                                    <th class="px-4 py-3 text-sm font-semibold text-neutral-700 text-center">#</th>
                                    <th class="px-4 py-3 text-sm font-semibold text-neutral-700 text-center">Menu</th>
                                    <th class="px-4 py-3 text-sm font-semibold text-neutral-700 text-center">Category</th>
                                    <th class="px-4 py-3 text-sm font-semibold text-neutral-700 text-center">Price</th>
                                    <th class="px-4 py-3 text-sm font-semibold text-neutral-700 text-center">Description</th>
                                    <th class="px-4 py-3 text-sm font-semibold text-neutral-700 text-center">Actions</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-neutral-200 dark:divide-neutral-700">
                                @forelse($products as $item)
                                    <tr class="transition hover:bg-neutral-50 dark:hover:bg-neutral-800/60 dark:text-neutral-100" id="menu-row-{{ $item->id }}">
                                        <td class="px-4 py-3 text-center text-sm text-neutral-600 dark:text-neutral-200">{{ $loop->iteration }}</td>
                                        <td class="px-4 py-3 text-center text-sm text-neutral-700 dark:text-neutral-100">{{ $item->name }}</td>
                                        <td class="px-4 py-3 text-center text-sm text-neutral-600 dark:text-neutral-200">{{ $item->category->name ?? 'N/A' }}</td>
                                        <td class="px-4 py-3 text-center text-sm font-medium text-neutral-700 dark:text-neutral-100">
                                            ${{ number_format($item->price, 2) }}
                                        </td>
                                        <td class="px-4 py-3 text-center text-sm text-neutral-600">
                                            {{ Str::limit($item->description, 50) ?? 'N/A' }}
                                        </td>

                                        <td class="px-4 py-3 text-center text-sm">
                                            <button onclick="editDish({{ $item->id }}, '{{ addslashes($item->name) }}', '{{ $item->category_id }}', '{{ $item->price }}', '{{ addslashes($item->description) }}')"
                                                    class="font-medium text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300">
                                                Edit
                                            </button>

                                            <span class="mx-2 text-neutral-400">•</span>

                                            <form action="{{ route('products.destroy', $item->id) }}"
                                                  method="POST"
                                                  class="inline"
                                                  onsubmit="return confirm('Are you sure you want to delete this menu?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="font-medium text-red-600 hover:text-red-700 dark:text-red-400 dark:hover:text-red-300">
                                                    Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-4 py-8 text-center text-sm text-neutral-500 dark:text-neutral-400">
                                            No dishes found. Add your first dish above!
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- EDIT MODAL -->
    <div id="editDishModal" class="fixed inset-0 z-[9999] hidden items-center justify-center bg-black/50 backdrop-blur-sm">
        <div class="w-full max-w-2xl rounded-xl border border-neutral-300 bg-white p-6 shadow-xl dark:border-neutral-700 dark:bg-neutral-800">

            <h2 class="mb-6 text-xl font-semibold text-neutral-900 dark:text-neutral-100">
                Edit Dish
            </h2>

            <form id="editDishForm" method="POST">
                @csrf
                @method('PUT')

                <div class="grid gap-6 md:grid-cols-2">

                    <div>
                        <label class="mb-1 block text-sm font-medium">Dish Name</label>
                        <input type="text" id="edit_dish_name" name="name"
                               class="w-full rounded-xl border border-neutral-300 bg-white px-4 py-2.5 text-sm shadow-sm
                                      focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20
                                      dark:border-neutral-600 dark:bg-neutral-800 dark:text-neutral-100">
                    </div>

                    <div class="md:col-span-2">
                        <label class="mb-1 block text-sm font-medium">Category</label>
                        <select id="edit_category" name="category_id"
                                class="w-full rounded-xl border border-neutral-300 bg-white px-4 py-2.5 text-sm shadow-sm
                                       focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20
                                       dark:border-neutral-600 dark:bg-neutral-800 dark:text-neutral-100">
                            <option value="">Select Category</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-medium">Price</label>
                        <input type="number" step="0.01" id="edit_price" name="price"
                               class="w-full rounded-xl border border-neutral-300 bg-white px-4 py-2.5 text-sm shadow-sm
                                      focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20
                                      dark:border-neutral-600 dark:bg-neutral-800 dark:text-neutral-100">
                    </div>

                    <div class="md:col-span-2">
                        <label class="mb-1 block text-sm font-medium">Description</label>
                        <textarea id="edit_description" name="description" rows="2"
                                  class="w-full rounded-xl border border-neutral-300 bg-white px-4 py-2.5 text-sm shadow-sm
                                         focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20
                                         dark:border-neutral-600 dark:bg-neutral-800 dark:text-neutral-100"></textarea>
                    </div>

                </div>

                <div class="mt-6 flex justify-end gap-3">
                    <button type="button" onclick="closeEditDishModal()"
                            class="rounded-xl border border-neutral-300 px-5 py-2.5 text-sm font-medium text-neutral-700 shadow-sm
                                   hover:bg-neutral-100 dark:border-neutral-600 dark:text-neutral-300 dark:hover:bg-neutral-700">
                        Cancel
                    </button>

                    <button type="submit"
                            class="rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-medium text-white shadow-sm
                                   hover:bg-blue-700">
                        Update Dish
                    </button>
                </div>

            </form>
        </div>
    </div>

    <script>
        function editDish(id, name, category_id, price, description) {
            document.getElementById('editDishModal').classList.remove('hidden');
            document.getElementById('editDishModal').classList.add('flex');

            document.getElementById('editDishForm').action = `/products/${id}`;

            document.getElementById('edit_dish_name').value = name;
            document.getElementById('edit_category').value = category_id;
            document.getElementById('edit_price').value = price;
            document.getElementById('edit_description').value = description || '';
        }

        function closeEditDishModal() {
            document.getElementById('editDishModal').classList.add('hidden');
            document.getElementById('editDishModal').classList.remove('flex');
            document.getElementById('editDishForm').reset();
        }
    </script>

</x-layouts.app>