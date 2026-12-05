@extends('layouts.app')

@section('title', 'Metode Pembayaran Baru')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-6 rounded-lg shadow">
    <h1 class="text-xl font-bold mb-4">Metode Pembayaran Baru</h1>

    <form method="POST" action="{{ route('payment-methods.store') }}">
        @include('payment-methods._form', ['paymentMethod' => null])

        <div class="mt-4 flex gap-2">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded text-sm hover:bg-blue-700">
                Simpan
            </button>
            <a href="{{ route('payment-methods.index') }}"
               class="px-4 py-2 rounded text-sm border hover:bg-gray-50">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection