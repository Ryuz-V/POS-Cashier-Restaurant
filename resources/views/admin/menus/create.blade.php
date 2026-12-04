<x-layouts.app title="Add New Menu Item" subtitle="Add a new dish with variants, add-ons, and pricing">
    <div class="max-w-4xl mx-auto" x-data="{
        variants: [],
        addons: [],
        addVariant() {
            this.variants.push({ group: 'Size', name: '', price: 0 });
        },
        removeVariant(index) {
            this.variants.splice(index, 1);
        },
        addAddon() {
            this.addons.push({ name: '', price: 0 });
        },
        removeAddon(index) {
            this.addons.splice(index, 1);
        }
    }">
        <div class="bg-white rounded-3xl p-8 border border-gray-100 shadow-soft">
            <div class="flex items-center justify-between pb-6 mb-6 border-b border-gray-100">
                <div>
                    <h3 class="text-lg font-black text-gray-900">Food & Beverage Menu Form</h3>
                    <p class="text-xs text-gray-400 mt-0.5">Complete the basic information, pricing, and order modifiers</p>
                </div>
                <a href="{{ route('admin.menus.index') }}" class="text-xs font-bold text-gray-500 hover:text-gray-800">
                    ← Back to Catalog
                </a>
            </div>

            <form method="POST" action="{{ route('admin.menus.store') }}" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <!-- Basic Info Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Menu Name</label>
                        <input type="text" name="name" value="{{ old('name') }}" required placeholder="e.g., Shoyu Broth Ramen"
                            class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-2xl text-xs focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 text-gray-900">
                        @error('name') <p class="text-xs text-rose-500 mt-1 font-semibold">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Category</label>
                        <select name="category_id" required
                            class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-2xl text-xs focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 text-gray-900">
                            <option value="">Select Category</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id') <p class="text-xs text-rose-500 mt-1 font-semibold">{{ $message }}</p> @enderror
                    </div>
                </div>

                <!-- Description -->
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Dish Description</label>
                    <textarea name="description" rows="2" placeholder="Describe the flavor, main ingredients, or signature details..."
                        class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-2xl text-xs focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 text-gray-900">{{ old('description') }}</textarea>
                </div>

                <!-- Pricing Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Selling Price (Rp)</label>
                        <input type="number" name="price" value="{{ old('price') }}" required min="0" placeholder="50000"
                            class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-2xl text-xs focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 font-mono font-bold text-gray-900">
                        @error('price') <p class="text-xs text-rose-500 mt-1 font-semibold">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">COGS / Cost Price (Rp)</label>
                        <input type="number" name="cost_price" value="{{ old('cost_price', 0) }}" min="0" placeholder="20000"
                            class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-2xl text-xs focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 font-mono text-gray-900">
                    </div>
                </div>

                <!-- Image Upload / URL -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Upload Menu Photo (File)</label>
                        <input type="file" name="image" accept="image/*"
                            class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-2xl text-xs text-gray-700 file:mr-4 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-brand-50 file:text-brand-600 hover:file:bg-brand-100">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Or Menu Photo URL (Unsplash / CDN)</label>
                        <input type="url" name="image_url" value="{{ old('image_url') }}" placeholder="https://images.unsplash.com/..."
                            class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-2xl text-xs focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 text-gray-900">
                    </div>
                </div>

                <!-- Dynamic Variants Builder -->
                <div class="pt-4 border-t border-gray-100">
                    <div class="flex items-center justify-between mb-3">
                        <div>
                            <h4 class="text-xs font-black uppercase tracking-wider text-gray-900">Menu Variants (Options)</h4>
                            <p class="text-[11px] text-gray-400">e.g., Size (Regular, Large), Temperature (Hot, Cold), Spice Level</p>
                        </div>
                        <button type="button" @click="addVariant()"
                            class="px-3 py-1.5 rounded-xl bg-gray-100 hover:bg-brand-50 text-gray-700 hover:text-brand-600 font-bold text-xs transition-colors">
                            + Add Variant
                        </button>
                    </div>

                    <div class="space-y-2">
                        <template x-for="(v, index) in variants" :key="index">
                            <div class="flex items-center space-x-2 p-2 rounded-2xl bg-gray-50 border border-gray-100">
                                <input type="text" :name="'variants[' + index + '][group]'" x-model="v.group" placeholder="Group (Size/Spice)"
                                    class="w-32 px-3 py-1.5 bg-white border border-gray-200 rounded-xl text-xs">
                                <input type="text" :name="'variants[' + index + '][name]'" x-model="v.name" placeholder="Option Name (Large)"
                                    class="flex-1 px-3 py-1.5 bg-white border border-gray-200 rounded-xl text-xs">
                                <input type="number" :name="'variants[' + index + '][price]'" x-model="v.price" placeholder="+Price (Rp)"
                                    class="w-28 px-3 py-1.5 bg-white border border-gray-200 rounded-xl text-xs font-mono">
                                <button type="button" @click="removeVariant(index)" class="text-rose-500 hover:text-rose-700 px-2 font-bold">✕</button>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- Dynamic Addons Builder -->
                <div class="pt-4 border-t border-gray-100">
                    <div class="flex items-center justify-between mb-3">
                        <div>
                            <h4 class="text-xs font-black uppercase tracking-wider text-gray-900">Add-ons / Extras (Toppings)</h4>
                            <p class="text-[11px] text-gray-400">e.g., Extra Mozzarella (+12k), Fried Egg (+6k)</p>
                        </div>
                        <button type="button" @click="addAddon()"
                            class="px-3 py-1.5 rounded-xl bg-gray-100 hover:bg-brand-50 text-gray-700 hover:text-brand-600 font-bold text-xs transition-colors">
                            + Add Add-on
                        </button>
                    </div>

                    <div class="space-y-2">
                        <template x-for="(a, index) in addons" :key="index">
                            <div class="flex items-center space-x-2 p-2 rounded-2xl bg-gray-50 border border-gray-100">
                                <input type="text" :name="'addons[' + index + '][name]'" x-model="a.name" placeholder="Topping Name"
                                    class="flex-1 px-3 py-1.5 bg-white border border-gray-200 rounded-xl text-xs">
                                <input type="number" :name="'addons[' + index + '][price]'" x-model="a.price" placeholder="Extra Price (Rp)"
                                    class="w-36 px-3 py-1.5 bg-white border border-gray-200 rounded-xl text-xs font-mono">
                                <button type="button" @click="removeAddon(index)" class="text-rose-500 hover:text-rose-700 px-2 font-bold">✕</button>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- Flags -->
                <div class="pt-4 border-t border-gray-100 flex items-center space-x-6">
                    <label class="flex items-center space-x-2 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" checked class="w-4 h-4 rounded text-brand-500">
                        <span class="text-xs font-bold text-gray-700">Active in System</span>
                    </label>
                    <label class="flex items-center space-x-2 cursor-pointer">
                        <input type="checkbox" name="is_available" value="1" checked class="w-4 h-4 rounded text-brand-500">
                        <span class="text-xs font-bold text-gray-700">Available (Ready to Order)</span>
                    </label>
                    <label class="flex items-center space-x-2 cursor-pointer">
                        <input type="checkbox" name="is_favorite" value="1" class="w-4 h-4 rounded text-brand-500">
                        <span class="text-xs font-bold text-amber-600">★ Favorite Item</span>
                    </label>
                </div>

                <!-- Submit Button -->
                <div class="pt-6 border-t border-gray-100 flex items-center justify-end space-x-3">
                    <a href="{{ route('admin.menus.index') }}" class="px-5 py-3 rounded-2xl bg-gray-100 text-gray-600 font-bold text-xs hover:bg-gray-200">
                        Cancel
                    </a>
                    <button type="submit"
                        class="px-6 py-3 rounded-2xl bg-gradient-to-r from-brand-500 to-brand-600 hover:from-brand-600 text-white font-bold text-xs shadow-md shadow-brand-500/25">
                        Save New Menu Item
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
