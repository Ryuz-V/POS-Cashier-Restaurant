<x-layouts.app title="Add New User" subtitle="Create an account for cashiers, kitchen chefs, or restaurant admin staff">
    <div class="max-w-3xl mx-auto">
        <div class="bg-white rounded-3xl p-8 border border-gray-100 shadow-soft">
            <div class="flex items-center justify-between pb-6 mb-6 border-b border-gray-100">
                <div>
                    <h3 class="text-lg font-black text-gray-900">New User Form</h3>
                    <p class="text-xs text-gray-400 mt-0.5">Fill in all credential details completely</p>
                </div>
                <a href="{{ route('admin.users.index') }}" class="text-xs font-bold text-gray-500 hover:text-gray-800">
                    ← Back
                </a>
            </div>

            <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-6">
                @csrf

                <!-- Name -->
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Full Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="e.g., Rian Hidayat"
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-2xl text-xs focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 text-gray-900">
                    @error('name') <p class="text-xs text-rose-500 mt-1 font-semibold">{{ $message }}</p> @enderror
                </div>

                <!-- Email & Phone Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Login Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" required placeholder="name@amartaboga.com"
                            class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-2xl text-xs focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 text-gray-900">
                        @error('email') <p class="text-xs text-rose-500 mt-1 font-semibold">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Phone / WhatsApp Number</label>
                        <input type="text" name="phone" value="{{ old('phone') }}" placeholder="081234567890"
                            class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-2xl text-xs focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 text-gray-900">
                        @error('phone') <p class="text-xs text-rose-500 mt-1 font-semibold">{{ $message }}</p> @enderror
                    </div>
                </div>

                <!-- Role Selection -->
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Role (Access Permission)</label>
                    <div class="grid grid-cols-3 gap-3">
                        @foreach ($roles as $r)
                            <label class="p-4 rounded-2xl border border-gray-200 hover:border-brand-500 bg-gray-50 hover:bg-brand-50/20 cursor-pointer flex items-center space-x-3 transition-all">
                                <input type="radio" name="role" value="{{ $r->name }}" {{ old('role', 'staff') === $r->name ? 'checked' : '' }}
                                    class="text-brand-500 focus:ring-brand-500">
                                <div>
                                    <p class="text-xs font-bold uppercase text-gray-800">{{ $r->name }}</p>
                                    <p class="text-[10px] text-gray-400 mt-0.5">
                                        {{ $r->name === 'admin' ? 'Full Access' : ($r->name === 'koki' ? 'Kitchen Display' : 'Cashier & POS') }}
                                    </p>
                                </div>
                            </label>
                        @endforeach
                    </div>
                    @error('role') <p class="text-xs text-rose-500 mt-1 font-semibold">{{ $message }}</p> @enderror
                </div>

                <!-- Password -->
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Initial Password</label>
                    <input type="password" name="password" required placeholder="Minimum 6 characters"
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-2xl text-xs focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 text-gray-900">
                    @error('password') <p class="text-xs text-rose-500 mt-1 font-semibold">{{ $message }}</p> @enderror
                </div>

                <!-- Status Aktif -->
                <div class="flex items-center space-x-3 pt-2">
                    <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}
                        class="w-4 h-4 rounded text-brand-500 border-gray-300 focus:ring-brand-500 cursor-pointer">
                    <label for="is_active" class="text-xs font-bold text-gray-700 cursor-pointer">Activate Account Immediately</label>
                </div>

                <!-- Action Button -->
                <div class="pt-6 border-t border-gray-100 flex items-center justify-end space-x-3">
                    <a href="{{ route('admin.users.index') }}" class="px-5 py-3 rounded-2xl bg-gray-100 text-gray-600 font-bold text-xs hover:bg-gray-200 transition-colors">
                        Cancel
                    </a>
                    <button type="submit"
                        class="px-6 py-3 rounded-2xl bg-gradient-to-r from-brand-500 to-brand-600 hover:from-brand-600 hover:to-brand-700 text-white font-bold text-xs shadow-md shadow-brand-500/25 transition-all">
                        Save User
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
