@extends('layouts.admin')
@section('title', 'Detail Tiket')
@section('breadcrumb')
    <a href="{{ route('admin.support.index') }}" class="text-gray-500 hover:text-gray-700">Dukungan</a>
    <span class="mx-2 text-gray-300">/</span>
    <span class="text-gray-700 font-medium">{{ $supportTicket->ticket_number }}</span>
@endsection

@section('content')
<div class="max-w-2xl space-y-5">

    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
        <div class="flex items-start justify-between gap-3 mb-4">
            <div>
                <h1 class="text-lg font-bold text-gray-800">{{ $supportTicket->ticket_number }}</h1>
                <p class="text-sm text-gray-600 mt-0.5">{{ $supportTicket->issue_title }}</p>
            </div>
            @php
            $badge = match($supportTicket->status) {
                'submitted'       => 'bg-red-100 text-red-700',
                'under_review'    => 'bg-yellow-100 text-yellow-700',
                'approved_return' => 'bg-blue-100 text-blue-700',
                'resolved'        => 'bg-green-100 text-green-700',
                'rejected'        => 'bg-gray-100 text-gray-500',
                default           => 'bg-gray-100 text-gray-500',
            };
            @endphp
            <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $badge }}">
                {{ ucfirst(str_replace('_', ' ', $supportTicket->status)) }}
            </span>
        </div>

        <div class="text-sm text-gray-700 leading-relaxed bg-gray-50 rounded-lg p-4 mb-4">
            {{ $supportTicket->description ?? 'Tidak ada deskripsi.' }}
        </div>

        <dl class="grid sm:grid-cols-2 gap-x-6 gap-y-2 text-sm">
            <div><dt class="text-gray-500">Pelanggan</dt><dd class="font-medium text-gray-800">{{ $supportTicket->user->name ?? '—' }}</dd></div>
            <div><dt class="text-gray-500">Email</dt><dd class="text-gray-600">{{ $supportTicket->user->email ?? '—' }}</dd></div>
            <div><dt class="text-gray-500">Pesanan</dt><dd class="text-gray-600">{{ $supportTicket->order->order_number ?? '—' }}</dd></div>
            <div><dt class="text-gray-500">Dibuat</dt><dd class="text-gray-600">{{ $supportTicket->created_at->format('d F Y, H:i') }}</dd></div>
        </dl>
    </div>

    {{-- Update Status --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
        <h2 class="font-semibold text-gray-700 text-sm mb-3">Perbarui Status Tiket</h2>
        <form method="POST" action="{{ route('admin.support.updateStatus', $supportTicket) }}" class="space-y-3">
            @csrf @method('PATCH')
            <select name="status" class="w-full px-3 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-orange-300">
                @foreach(['submitted'=>'Diajukan','under_review'=>'Ditinjau','approved_return'=>'Disetujui Retur','rejected'=>'Ditolak','resolved'=>'Selesai'] as $st => $label)
                <option value="{{ $st }}" {{ $supportTicket->status === $st ? 'selected' : '' }}>
                    {{ $label }}
                </option>
                @endforeach
            </select>
            <textarea name="resolution_notes" rows="2" placeholder="Catatan resolusi QA / Admin…"
                      class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-orange-300">{{ old('resolution_notes', $supportTicket->resolution_notes) }}</textarea>
            <div class="flex gap-3">
                <button type="submit"
                        class="px-5 py-2.5 bg-primary hover:bg-orange-600 text-white text-sm font-semibold rounded-lg transition-colors">
                    Simpan
                </button>
                <a href="{{ route('admin.support.index') }}"
                   class="px-5 py-2.5 border border-gray-200 rounded-lg text-sm text-gray-600 hover:bg-gray-50">← Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection
