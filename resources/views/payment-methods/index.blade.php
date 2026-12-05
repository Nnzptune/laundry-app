@extends('layouts.app')

@section('title', 'Metode Pembayaran')

@section('content')
<div class="max-w-5xl mx-auto bg-white p-6 rounded-lg shadow">
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-xl font-bold">Metode Pembayaran</h1>
        <a href="{{ route('payment-methods.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded text-sm hover:bg-blue-700">
            + Metode Baru
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4 p-3 rounded bg-green-100 text-green-800 text-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="w-full text-sm border-collapse">
            <thead>
                <tr class="border-b bg-gray-50 text-left">
                    <th class="py-2 px-3">Kode</th>
                    <th class="py-2 px-3">Nama</th>
                    <th class="py-2 px-3">Tipe</th>
                    <th class="py-2 px-3">Urutan</th>
                    <th class="py-2 px-3">Status</th>
                    <th class="py-2 px-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($paymentMethods as $method)
                    <tr class="border-b">
                        <td class="py-2 px-3 font-mono text-xs">{{ $method->code }}</td>
                        <td class="py-2 px-3 font-medium">{{ $method->name }}</td>
                        <td class="py-2 px-3 uppercase text-xs">{{ $method->type }}</td>
                        <td class="py-2 px-3">{{ $method->sort_order }}</td>
                        <td class="py-2 px-3">
                            @if($method->is_active)
                                <span class="px-2 py-0.5 text-xs rounded bg-green-100 text-green-800">Aktif</span>
                            @else
                                <span class="px-2 py-0.5 text-xs rounded bg-gray-200 text-gray-700">Nonaktif</span>
                            @endif
                        </td>
                        <td class="py-2 px-3 text-right whitespace-nowrap">
                            <a href="{{ route('payment-methods.edit', $method) }}"
                               class="text-blue-600 hover:underline mr-2">
                                Edit
                            </a>
                            <form action="{{ route('payment-methods.destroy', $method) }}"
                                  method="POST" class="inline"
                                  onsubmit="return confirm('Hapus metode pembayaran ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-4 px-3 text-center text-gray-500">
                            Belum ada data metode pembayaran.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection