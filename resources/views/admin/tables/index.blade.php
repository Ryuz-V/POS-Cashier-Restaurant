<x-layouts.app title="Tables" subtitle="Visual restaurant floor plan, seating capacity, and real-time status monitoring">
    <div x-data="{
        activeLocation: 'all',
        selectedTable: null,
        newOrderModal: false,
        customerName: '',
        addModal: false,
        editModal: false,
        editId: '',
        editNumber: '',
        editName: '',
        editCapacity: 4,
        editLocation: 'Lantai 1 Indoor',
        editStatus: 'available',

        openTable(t) {
            this.selectedTable = t;
            this.customerName = t.active_order?.customer_name || '';
            this.newOrderModal = true;
        },

        openEdit(t) {
            this.newOrderModal = false;
            this.editId = t.id;
            this.editNumber = t.number;
            this.editName = t.name;
            this.editCapacity = t.capacity;
            this.editLocation = t.location;
            this.editStatus = t.status;
            this.editModal = true;
        },

        goToPos() {
            if (!this.selectedTable) return;
            const tableId = this.selectedTable.id;
            const name = encodeURIComponent(this.customerName.trim() || 'Table Guest ' + this.selectedTable.number);
            window.location.href = '{{ route('pos.index') }}?table_id=' + tableId + '&customer_name=' + name;
        },

        formatTableCode(num) {
            return (num + '').startsWith('T-') ? num : 'T-' + num;
        }
    }" class="space-y-6">

        <!-- Top Header & Controls -->
        <div class="bg-white rounded-2xl p-5 sm:p-6 border border-gray-100 shadow-soft flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h3 class="font-black text-gray-900 text-lg">Restaurant Tables</h3>
                <p class="text-xs text-gray-400 mt-0.5">Total {{ $tables->count() }} tables across all restaurant areas</p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <!-- Location Filters -->
                <div class="flex items-center space-x-1.5 p-1 bg-gray-100/80 rounded-xl text-xs font-bold overflow-x-auto">
                    <button type="button" @click="activeLocation = 'all'"
                        class="px-3 py-1.5 rounded-lg transition-all"
                        :class="activeLocation === 'all' ? 'bg-white text-gray-900 shadow-xs' : 'text-gray-500 hover:text-gray-900'">
                        All Areas
                    </button>
                    @foreach ($locations as $loc)
                        <button type="button" @click="activeLocation = '{{ $loc }}'"
                            class="px-3 py-1.5 rounded-lg transition-all whitespace-nowrap"
                            :class="activeLocation === '{{ $loc }}' ? 'bg-white text-gray-900 shadow-xs' : 'text-gray-500 hover:text-gray-900'">
                            {{ $loc }}
                        </button>
                    @endforeach
                </div>

                <!-- Add Table Button -->
                <button type="button" @click="addModal = true"
                    class="py-2 px-4 rounded-xl bg-[#FF6B00] hover:bg-[#e66000] text-white font-bold text-xs shadow-md shadow-orange-500/20 transition-all flex items-center space-x-1.5">
                    <span>+</span>
                    <span>Add New Table</span>
                </button>
            </div>
        </div>

        <!-- ============================================================ -->
        <!-- FLOOR PLAN CANVAS (Matching Gambar 2 Visual Design)          -->
        <!-- ============================================================ -->
        <div class="bg-[#ECEFF4] rounded-3xl border border-gray-200/80 shadow-inner relative overflow-hidden flex flex-col min-h-[580px]">
            
            <!-- Top Arches: Cashier & Entry (Gambar 2) -->
            <div class="w-full flex items-start justify-between px-8 sm:px-16 pt-0 z-20 pointer-events-none">
                <!-- Cashier Arch -->
                <div class="px-7 sm:px-9 py-2.5 rounded-b-3xl bg-[#FDF0CD] text-[#785E1A] font-extrabold text-xs tracking-wider border-b border-x border-[#F7E19D] shadow-xs uppercase">
                    Cashier
                </div>

                <!-- Status Legend in Middle -->
                <div class="hidden xl:flex items-center space-x-4 pt-3 text-[11px] font-bold text-gray-600 bg-white/70 backdrop-blur-xs px-4 py-1.5 rounded-2xl border border-gray-200/60 shadow-xs pointer-events-auto">
                    <span class="flex items-center space-x-1.5">
                        <span class="w-3 h-3 rounded-full bg-emerald-500 inline-block"></span>
                        <span>Available</span>
                    </span>
                    <span class="flex items-center space-x-1.5">
                        <span class="w-3 h-3 rounded-full bg-[#E51E2B] inline-block"></span>
                        <span>Occupied (Dining)</span>
                    </span>
                    <span class="flex items-center space-x-1.5">
                        <span class="px-2 py-0.5 rounded-full bg-[#DCE0E8] text-[#555C6E] text-[10px]">Reserved</span>
                    </span>
                    <span class="flex items-center space-x-1.5">
                        <span class="px-1.5 py-0.5 rounded-full bg-[#FEF3C7] text-[#B45309] text-[10px]">🔔 Ready</span>
                    </span>
                    <span class="flex items-center space-x-1.5">
                        <span class="px-1.5 py-0.5 rounded-full bg-[#D1F2E8] text-[#0D8A68] text-[10px]">✓ Done</span>
                    </span>
                </div>

                <!-- Entry Arch -->
                <div class="px-7 sm:px-9 py-2.5 rounded-b-3xl bg-[#FDF0CD] text-[#785E1A] font-extrabold text-xs tracking-wider border-b border-x border-[#F7E19D] shadow-xs uppercase">
                    Entry
                </div>
            </div>

            <!-- Floor Grid Area -->
            <div class="flex-1 p-6 sm:p-10 flex items-center justify-center">
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-y-12 sm:gap-y-14 gap-x-6 sm:gap-x-10 w-full max-w-6xl justify-items-center py-6">
                    @foreach ($tables as $t)
                        @php
                            $tableCode = str_starts_with($t->number, 'T-') ? $t->number : 'T-' . $t->number;
                            $order = $t->activeOrder;
                            $isOccupied = ($t->status === 'occupied') || ($order && !in_array($order->status, ['completed', 'cancelled']));
                            $isReserved = ($t->status === 'reserved');
                            $isCleaning = ($t->status === 'cleaning');
                            
                            // Visual badges matching Gambar 2
                            $isReady = $order && $order->status === 'ready';
                            $isDone = $order && $order->status === 'completed';
                            $isCooking = $order && $order->status === 'processing';
                        @endphp

                        <div x-show="activeLocation === 'all' || activeLocation === '{{ $t->location }}'"
                            x-transition
                            class="flex flex-col items-center group relative cursor-pointer"
                            @click="openTable({{ $t->toJson() }})"
                            title="{{ $t->name }} ({{ $t->capacity }} Seats) - Click to manage / order">
                            
                            <!-- Top Chairs (2 white rounded tabs) -->
                            <div class="flex space-x-3 mb-[-6px] z-0 transition-transform group-hover:-translate-y-0.5 duration-200">
                                <span class="w-8 h-3.5 bg-white rounded-t-lg shadow-xs border border-b-0 border-gray-200/70"></span>
                                <span class="w-8 h-3.5 bg-white rounded-t-lg shadow-xs border border-b-0 border-gray-200/70"></span>
                            </div>

                            <!-- Dining Table Top Surface (Rounded Rectangle) -->
                            <div class="w-28 h-20 sm:w-32 sm:h-22 rounded-2xl bg-white shadow-soft border border-gray-200/80 relative z-10 flex flex-col items-center justify-center p-2.5 transition-all duration-200 group-hover:scale-105 group-hover:shadow-md">
                                
                                @if ($isOccupied && !$isReady && !$isCooking && !$isDone)
                                    <!-- 1. Terisi / Occupied: Bold Red Circle matching Gambar 2 (T-4, T-5, T-7, T-13, T-14, etc.) -->
                                    <div class="w-10 h-10 rounded-full bg-[#E51E2B] text-white flex items-center justify-center font-black text-xs font-mono shadow-sm">
                                        {{ $tableCode }}
                                    </div>
                                    @if ($order && $order->customer_name)
                                        <span class="text-[9px] text-gray-500 font-bold truncate max-w-[90px] mt-1">
                                            {{ $order->customer_name }}
                                        </span>
                                    @endif

                                @elseif ($isCooking)
                                    <!-- 2. Cooking / Waiting: Timer api badge matching Gambar 2 (T-15, T-22) -->
                                    <span class="text-xs font-black text-gray-800 font-mono mb-1">{{ $tableCode }}</span>
                                    <span class="px-2 py-0.5 rounded-full bg-[#FFEBEB] text-[#E51E2B] text-[10px] font-bold font-mono flex items-center space-x-1 shadow-2xs">
                                        <span>🔥</span>
                                        <span>{{ $order->created_at ? $order->created_at->diffInMinutes(now()) . 'm' : '10:20' }}</span>
                                    </span>

                                @elseif ($isReady)
                                    <!-- 3. Ready: Yellow Bell badge matching Gambar 2 (T-24, T-25) -->
                                    <span class="text-xs font-black text-gray-800 font-mono mb-1">{{ $tableCode }}</span>
                                    <span class="px-2 py-0.5 rounded-full bg-[#FEF3C7] text-[#B45309] text-[10px] font-bold flex items-center space-x-1 shadow-2xs">
                                        <span>🔔</span>
                                        <span>Ready</span>
                                    </span>

                                @elseif ($isDone)
                                    <!-- 4. Done: Green Check badge matching Gambar 2 (T-6, T-16) -->
                                    <span class="text-xs font-black text-gray-800 font-mono mb-1">{{ $tableCode }}</span>
                                    <span class="px-2 py-0.5 rounded-full bg-[#D1F2E8] text-[#0D8A68] text-[10px] font-bold flex items-center space-x-1 shadow-2xs">
                                        <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                        </svg>
                                        <span>Done</span>
                                    </span>

                                @elseif ($isReserved)
                                    <!-- 5. Reserved: Gray pill matching Gambar 2 (T-3) -->
                                    <span class="text-xs font-black text-gray-800 font-mono mb-1">{{ $tableCode }}</span>
                                    <span class="px-2.5 py-0.5 rounded-full bg-[#DCE0E8] text-[#555C6E] text-[10px] font-bold">
                                        Reserved
                                    </span>

                                @elseif ($isCleaning)
                                    <!-- 6. Cleaning Status -->
                                    <span class="text-xs font-black text-gray-700 font-mono mb-1">{{ $tableCode }}</span>
                                    <span class="px-2 py-0.5 rounded-full bg-gray-100 text-gray-500 text-[10px] font-bold">
                                        Cleaning
                                    </span>

                                @else
                                    <!-- 7. Available / Kosong (Clean minimal) -->
                                    <span class="text-sm font-black text-gray-800 font-mono">{{ $tableCode }}</span>
                                    <span class="text-[10px] text-emerald-600 font-bold mt-0.5 flex items-center space-x-1">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        <span>Available</span>
                                    </span>
                                @endif
                            </div>

                            <!-- Bottom Chairs (2 white rounded tabs) -->
                            <div class="flex space-x-3 mt-[-6px] z-0 transition-transform group-hover:translate-y-0.5 duration-200">
                                <span class="w-8 h-3.5 bg-white rounded-b-lg shadow-xs border border-t-0 border-gray-200/70"></span>
                                <span class="w-8 h-3.5 bg-white rounded-b-lg shadow-xs border border-t-0 border-gray-200/70"></span>
                            </div>

                            <!-- Capacity Sub-label -->
                            <span class="text-[10px] text-gray-400 font-medium mt-1">
                                {{ $t->capacity }} Seats
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- ============================================================ -->
        <!-- MODAL "NEW ORDER" (Exact Match to Gambar 3)                 -->
        <!-- ============================================================ -->
        <div x-show="newOrderModal" style="display: none;"
            class="fixed inset-0 z-50 overflow-y-auto bg-gray-900/60 backdrop-blur-sm flex items-center justify-center p-4">
            
            <div @click.away="newOrderModal = false"
                class="bg-white rounded-3xl p-6 sm:p-7 max-w-sm w-full shadow-2xl border border-gray-100 space-y-5 animate-in fade-in duration-200">
                
                <!-- Header with Close Button (Gambar 3) -->
                <div class="flex items-center justify-between pb-3 border-b border-gray-100">
                    <h3 class="text-lg font-black text-gray-900 tracking-tight">New Order</h3>
                    <button type="button" @click="newOrderModal = false"
                        class="w-8 h-8 rounded-full bg-gray-100 hover:bg-gray-200 text-gray-400 hover:text-gray-700 flex items-center justify-center text-sm font-bold transition-colors">
                        ✕
                    </button>
                </div>

                <!-- Form Fields (Gambar 3) -->
                <div class="space-y-4">
                    <!-- Table Box -->
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1.5">Table</label>
                        <div class="w-full px-4 py-2.5 bg-[#F4F5F7] border border-gray-200/80 rounded-xl text-sm font-mono font-bold text-gray-700">
                            <span x-text="selectedTable ? formatTableCode(selectedTable.number) : '-'"></span>
                            <span class="text-xs font-sans text-gray-400 font-normal ml-2" x-text="selectedTable ? '(' + selectedTable.capacity + ' Seats - ' + selectedTable.location + ')' : ''"></span>
                        </div>
                    </div>

                    <!-- Customer Name Field -->
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1.5">Customer Name</label>
                        <input type="text" x-model="customerName"
                            placeholder="Enter customer name"
                            @keydown.enter="goToPos()"
                            class="w-full px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#FF6B00]/20 focus:border-[#FF6B00] shadow-xs">
                    </div>
                </div>

                <!-- Quick Action Buttons -->
                <div class="space-y-3 pt-2">
                    <!-- Start Order Button -->
                    <button type="button" @click="goToPos()"
                        class="w-full py-3 px-4 rounded-xl bg-[#FF6B00] hover:bg-[#e66000] text-white font-extrabold text-sm shadow-md shadow-orange-500/25 transition-all flex items-center justify-center space-x-2">
                        <span>Open POS & Start Order →</span>
                    </button>

                    <!-- Quick Status Change Bar -->
                    <div class="pt-2 border-t border-gray-100">
                        <p class="text-[11px] font-bold text-gray-400 mb-2 uppercase tracking-wider">Quick Change Table Status:</p>
                        <div class="grid grid-cols-2 gap-2 text-xs font-bold">
                            <!-- Available -->
                            <form :action="'{{ url('admin/tables') }}/' + (selectedTable ? selectedTable.id : '')" method="POST">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="available">
                                <button type="submit" class="w-full py-1.5 px-2 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 transition-colors">
                                    ✓ Available
                                </button>
                            </form>

                            <!-- Occupied -->
                            <form :action="'{{ url('admin/tables') }}/' + (selectedTable ? selectedTable.id : '')" method="POST">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="occupied">
                                <button type="submit" class="w-full py-1.5 px-2 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 transition-colors">
                                    ● Occupied
                                </button>
                            </form>

                            <!-- Reserved -->
                            <form :action="'{{ url('admin/tables') }}/' + (selectedTable ? selectedTable.id : '')" method="POST">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="reserved">
                                <button type="submit" class="w-full py-1.5 px-2 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-700 border border-indigo-200 transition-colors">
                                    📌 Reserved
                                </button>
                            </form>

                            <!-- Cleaning -->
                            <form :action="'{{ url('admin/tables') }}/' + (selectedTable ? selectedTable.id : '')" method="POST">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="cleaning">
                                <button type="submit" class="w-full py-1.5 px-2 rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-700 border border-gray-300 transition-colors">
                                    🧹 Cleaning
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Manage Details Link -->
                    <div class="pt-2 flex items-center justify-between text-xs font-bold text-gray-400">
                        <button type="button" @click="if (selectedTable) openEdit(selectedTable)" class="hover:text-gray-700">
                            ⚙️ Edit Table Details
                        </button>
                        <form :action="'{{ url('admin/tables') }}/' + (selectedTable ? selectedTable.id : '')" method="POST"
                            onsubmit="return confirm('Remove this table from the system?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-rose-500 hover:text-rose-700">
                                🗑️ Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- ============================================================ -->
        <!-- MODAL TAMBAH MEJA                                            -->
        <!-- ============================================================ -->
        <div x-show="addModal" style="display: none;"
            class="fixed inset-0 z-50 overflow-y-auto bg-gray-900/60 backdrop-blur-sm flex items-center justify-center p-4">
            <div @click.away="addModal = false" class="bg-white rounded-3xl p-7 max-w-md w-full shadow-2xl border border-gray-100">
                <div class="flex items-center justify-between mb-4 pb-3 border-b border-gray-100">
                    <div>
                        <h3 class="font-black text-gray-900 text-lg">Add New Table</h3>
                        <p class="text-xs text-gray-400">Set the table number, capacity, and location</p>
                    </div>
                    <button type="button" @click="addModal = false" class="text-gray-400 hover:text-gray-600 font-bold text-sm">✕</button>
                </div>

                <form action="{{ route('admin.tables.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Number / Code</label>
                            <input type="text" name="number" required placeholder="01 / T-16"
                                class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-xs font-mono font-bold text-gray-900">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Seating Capacity</label>
                            <input type="number" name="capacity" value="4" min="1" required
                                class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-xs font-mono text-gray-900">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Table Name</label>
                        <input type="text" name="name" required placeholder="Table 16"
                            class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-xs text-gray-900">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Location / Area</label>
                        <input type="text" name="location" required placeholder="1st Floor Indoor, Outdoor Area, VIP"
                            class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-xs text-gray-900">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Initial Status</label>
                        <select name="status" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-xs text-gray-900">
                            <option value="available">Available</option>
                            <option value="occupied">Occupied</option>
                            <option value="reserved">Reserved</option>
                            <option value="cleaning">Cleaning</option>
                        </select>
                    </div>

                    <div class="pt-3 flex items-center justify-end space-x-3">
                        <button type="button" @click="addModal = false" class="px-4 py-2 rounded-xl bg-gray-100 text-gray-600 font-bold text-xs">Cancel</button>
                        <button type="submit" class="px-5 py-2 rounded-xl bg-[#FF6B00] hover:bg-[#e66000] text-white font-bold text-xs shadow-md shadow-orange-500/20">Save Table</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- ============================================================ -->
        <!-- MODAL EDIT MEJA                                              -->
        <!-- ============================================================ -->
        <div x-show="editModal" style="display: none;"
            class="fixed inset-0 z-50 overflow-y-auto bg-gray-900/60 backdrop-blur-sm flex items-center justify-center p-4">
            <div @click.away="editModal = false" class="bg-white rounded-3xl p-7 max-w-md w-full shadow-2xl border border-gray-100">
                <div class="flex items-center justify-between mb-4 pb-3 border-b border-gray-100">
                    <div>
                        <h3 class="font-black text-gray-900 text-lg">Edit Table</h3>
                        <p class="text-xs text-gray-400">Update restaurant table configuration</p>
                    </div>
                    <button type="button" @click="editModal = false" class="text-gray-400 hover:text-gray-600 font-bold text-sm">✕</button>
                </div>

                <form :action="'{{ url('admin/tables') }}/' + editId" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Number / Code</label>
                            <input type="text" name="number" x-model="editNumber" required
                                class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-xs font-mono font-bold text-gray-900">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Seating Capacity</label>
                            <input type="number" name="capacity" x-model="editCapacity" min="1" required
                                class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-xs font-mono text-gray-900">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Table Name</label>
                        <input type="text" name="name" x-model="editName" required
                            class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-xs text-gray-900">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Location / Area</label>
                        <input type="text" name="location" x-model="editLocation" required
                            class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-xs text-gray-900">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Table Status</label>
                        <select name="status" x-model="editStatus" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-xs text-gray-900">
                            <option value="available">Available</option>
                            <option value="occupied">Occupied</option>
                            <option value="reserved">Reserved</option>
                            <option value="cleaning">Cleaning</option>
                        </select>
                    </div>

                    <div class="pt-3 flex items-center justify-end space-x-3">
                        <button type="button" @click="editModal = false" class="px-4 py-2 rounded-xl bg-gray-100 text-gray-600 font-bold text-xs">Cancel</button>
                        <button type="submit" class="px-5 py-2 rounded-xl bg-[#FF6B00] hover:bg-[#e66000] text-white font-bold text-xs shadow-md shadow-orange-500/20">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layouts.app>