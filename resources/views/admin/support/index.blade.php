@extends('layouts.admin')
@section('title', 'Dukungan')
@section('breadcrumb')
    <span class="text-gray-700 font-medium">Tiket Dukungan</span>
@endsection

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
    <h1 class="text-xl font-bold text-gray-800">Tiket Dukungan</h1>
</div>

<form method="GET" class="bg-white rounded-xl border border-gray-100 shadow-sm p-4 mb-5 flex flex-wrap gap-3">
    <input name="search" value="{{ request('search') }}" placeholder="Cari no. tiket atau judul kendala…"
           class="flex-1 min-w-56 px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-orange-300">
    <select name="status" class="px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none">
        <option value="">Semua Status</option>
        @foreach(['submitted'=>'Diajukan','under_review'=>'Ditinjau','approved_return'=>'Disetujui Retur','rejected'=>'Ditolak','resolved'=>'Selesai'] as $st => $label)
            <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $label }}</option>
        @endforeach
    </select>
    <button type="submit" class="px-4 py-2 bg-gray-800 text-white text-sm rounded-lg">Cari</button>
    <a href="{{ route('admin.support.index') }}" class="px-4 py-2 border border-gray-200 text-gray-600 text-sm rounded-lg hover:bg-gray-50">Reset</a>
</form>

<div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="border-b border-gray-100">
                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Tiket</th>
                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Pelanggan</th>
                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Dibuat</th>
                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($tickets as $ticket)
            @php
            $badge = match($ticket->status) {
                'submitted'       => 'bg-red-100 text-red-700',
                'under_review'    => 'bg-yellow-100 text-yellow-700',
                'approved_return' => 'bg-blue-100 text-blue-700',
                'resolved'        => 'bg-green-100 text-green-700',
                'rejected'        => 'bg-gray-100 text-gray-500',
                default           => 'bg-gray-100 text-gray-500',
            };
            @endphp
            <tr>
                <td class="px-5 py-3">
                    <div class="font-medium text-gray-800">{{ $ticket->ticket_number }}</div>
                    <div class="text-xs text-gray-400 truncate max-w-xs">{{ $ticket->issue_title }}</div>
                </td>
                <td class="px-5 py-3 text-gray-600">{{ $ticket->user->name ?? '—' }}</td>
                <td class="px-5 py-3">
                    <span class="px-2 py-1 rounded-full text-[11px] font-semibold {{ $badge }}">
                        {{ ucfirst(str_replace('_', ' ', $ticket->status)) }}
                    </span>
                </td>
                <td class="px-5 py-3 text-xs text-gray-400">{{ $ticket->created_at->format('d M Y') }}</td>
                <td class="px-5 py-3">
                    <a href="{{ route('admin.support.show', $ticket) }}"
                       class="text-xs px-3 py-1 rounded-lg border border-gray-200 text-gray-600 hover:bg-gray-50">Detail</a>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="text-center py-12 text-gray-400">Tidak ada tiket ditemukan.</td></tr>
            @endforelse
        </tbody>
    </table>
    @if($tickets->hasPages())
    <div class="px-5 py-4 border-t border-gray-100">{{ $tickets->links() }}</div>
    @endif
</div>
@endsection
