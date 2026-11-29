<x-layouts.app title="Pengajuan Komplain & Refund">

    <x-navbar variant="subpage" title="Form Pengajuan Komplain" :backUrl="route('support.complaint')" />

    <div class="px-4 py-4 flex-1 flex flex-col gap-4 pb-28" x-data="{ evidencePreview: '' }">
        @if($errors->any())
            <div class="rounded-xl border border-red-200 bg-red-50 px-3 py-2 text-xs font-semibold text-red-700">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('support.complaint.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 space-y-3">
                <h3 class="text-xs font-bold text-[#191c1d] uppercase tracking-wide">1. Informasi Pesanan</h3>

                <div>
                    <label class="block text-xs font-semibold text-[#58413b] mb-1">Nomor Pesanan:</label>
                    @if(isset($orders) && $orders->isNotEmpty())
                        <select name="order_number" required class="w-full h-10 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs font-mono font-bold">
                            @foreach($orders as $ord)
                                <option value="{{ $ord->order_number }}" {{ $preselectedOrder === $ord->order_number ? 'selected' : '' }}>#{{ $ord->order_number }}</option>
                            @endforeach
                        </select>
                    @else
                        <input type="text" name="order_number" value="{{ old('order_number', $preselectedOrder) }}" required
                               class="w-full h-10 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs font-mono font-bold">
                    @endif
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#58413b] mb-1">Kategori Masalah:</label>
                    <select name="issue_type" class="w-full h-10 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs">
                        <option value="print_defect">Hasil Cetak Salah / Warna Belang</option>
                        <option value="damaged_packaging">Kain Robek / Jahitan Lepas</option>
                        <option value="wrong_size">Salah Ukuran / Salah Warna Kaos</option>
                        <option value="other">Kendala Lainnya</option>
                    </select>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 space-y-3">
                <h3 class="text-xs font-bold text-[#191c1d] uppercase tracking-wide">2. Detail &amp; Bukti Foto</h3>
                <div>
                    <label class="block text-xs font-semibold text-[#58413b] mb-1">Penjelasan Kendala:</label>
                    <textarea name="description" rows="3" placeholder="Jelaskan kendala pada pesanan Anda..." required
                              class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:ring-2 focus:ring-[#f26b45]">{{ old('description') }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#58413b] mb-1">Foto Bukti Kerusakan (Opsional):</label>
                    <input type="file" name="photo_evidence" accept="image/jpeg,image/png,image/webp"
                           @change="evidencePreview = $event.target.files.length ? URL.createObjectURL($event.target.files[0]) : ''"
                           class="block w-full text-xs file:mr-2 file:rounded-lg file:border-0 file:bg-[#f26b45] file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-white">
                    <img x-show="evidencePreview" :src="evidencePreview" class="mt-2 max-h-36 rounded-lg border border-slate-200 object-contain">
                </div>
            </div>

            <button type="submit"
                    class="w-full h-12 bg-[#f26b45] hover:bg-orange-600 text-white font-bold text-xs rounded-xl shadow-md">
                Kirim Pengajuan Komplain
            </button>
        </form>
    </div>

</x-layouts.app>
