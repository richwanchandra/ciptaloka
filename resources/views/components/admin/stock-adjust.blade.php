@props([
    'targets' => [],
    'label' => 'Atur Stok',
    'anchor' => null,
])

@php
    $targets = collect($targets)->values()->all();
@endphp

@if(count($targets) > 0)
<div class="inline-block"
     x-data="{
         open: false,
         selected: 0,
         mode: 'increment',
         quantity: 10,
         notes: '',
         targets: {{ Js::from($targets) }},
         get target() { return this.targets[this.selected] || {}; },
         get currentStock() { return Number(this.target.stock || 0); },
         get resultStock() {
             const qty = Number(this.quantity) || 0;
             if (this.mode === 'set') return qty;
             if (this.mode === 'increment') return this.currentStock + qty;
             return this.currentStock - qty;
         },
         get invalid() { return this.mode === 'decrement' && (Number(this.quantity) || 0) > this.currentStock; },
         openModal() {
             this.open = true;
             this.selected = 0;
             this.mode = 'increment';
             this.quantity = 10;
             this.notes = '';
         },
         onTargetChange() { this.quantity = this.mode === 'set' ? this.currentStock : 10; }
     }">
    <button type="button" @click="openModal()"
            class="text-xs px-3 py-1 rounded-lg border border-orange-200 text-orange-600 hover:bg-orange-50 font-semibold whitespace-nowrap">
        {{ $label }}
    </button>

    <div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4" @click.self="open = false">
        <div class="bg-white rounded-xl shadow-xl w-full max-w-md p-5 text-left">
            <div class="flex items-start justify-between gap-3 mb-3">
                <div>
                    <h3 class="font-bold text-gray-800 text-sm">Penyesuaian Stok</h3>
                    <p class="text-[11px] text-gray-400 mt-0.5">Perubahan langsung tercatat di riwayat mutasi stok.</p>
                </div>
                <button type="button" @click="open = false" class="text-gray-400 hover:text-gray-600 text-lg leading-none">&times;</button>
            </div>

            <form method="POST" action="{{ route('admin.stock.adjust') }}" class="space-y-3">
                @csrf
                @method('PATCH')

                <input type="hidden" name="product_id" :value="target.product_id || ''">
                <input type="hidden" name="target_type" :value="target.target_type || 'product'">
                <input type="hidden" name="target_id" :value="target.target_id || ''">
                @if($anchor)
                    <input type="hidden" name="anchor" value="{{ $anchor }}">
                @endif

                <div x-show="targets.length > 1">
                    <label class="block text-xs font-medium text-gray-700 mb-1">Target Stok</label>
                    <select x-model.number="selected" @change="onTargetChange()"
                            class="w-full px-3 py-2 border border-gray-200 rounded-lg text-xs">
                        <template x-for="(t, index) in targets" :key="t.key">
                            <option :value="index" x-text="t.label + ' · stok ' + t.stock"></option>
                        </template>
                    </select>
                </div>
                <div x-show="targets.length === 1" class="rounded-lg bg-gray-50 border border-gray-100 px-3 py-2">
                    <div class="text-xs font-semibold text-gray-700" x-text="target.label"></div>
                    <div class="text-[11px] text-gray-400" x-text="'Stok saat ini: ' + currentStock + ' pcs'"></div>
                </div>

                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Mode</label>
                        <select name="mode" x-model="mode" @change="onTargetChange()"
                                class="w-full px-3 py-2 border border-gray-200 rounded-lg text-xs">
                            <option value="increment">Tambah Stok (+)</option>
                            <option value="decrement">Kurangi Stok (−)</option>
                            <option value="set">Set Stok Baru</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Jumlah (pcs)</label>
                        <input type="number" name="quantity" min="0" max="1000000" required x-model.number="quantity"
                               class="w-full px-3 py-2 border border-gray-200 rounded-lg text-xs">
                    </div>
                </div>

                <div class="rounded-lg px-3 py-2 text-xs border"
                     :class="invalid ? 'bg-red-50 border-red-200 text-red-700' : 'bg-emerald-50 border-emerald-100 text-emerald-700'">
                    <span x-show="!invalid">
                        Stok akhir: <strong x-text="resultStock"></strong> pcs
                        <span class="text-[10px] opacity-75" x-text="'(' + currentStock + ' → ' + resultStock + ')'"></span>
                    </span>
                    <span x-show="invalid">Jumlah pengurangan melebihi stok tersedia (<span x-text="currentStock"></span> pcs).</span>
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Catatan (opsional)</label>
                    <input type="text" name="notes" x-model="notes" maxlength="500" placeholder="Mis. restock dari supplier / koreksi opname"
                           class="w-full px-3 py-2 border border-gray-200 rounded-lg text-xs">
                </div>

                <div class="flex gap-2 pt-1">
                    <button type="button" @click="open = false"
                            class="flex-1 py-2 border border-gray-200 rounded-lg text-xs text-gray-600 hover:bg-gray-50">Batal</button>
                    <button type="submit" :disabled="invalid"
                            class="flex-1 py-2 bg-primary hover:bg-orange-600 disabled:bg-gray-300 text-white text-xs font-semibold rounded-lg">
                        Simpan Stok
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
