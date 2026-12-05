@extends('layouts.app')

@section('title', 'Harga Cabang Baru')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-6 rounded-lg shadow">
    <h1 class="text-xl font-bold mb-4">Harga Cabang Baru</h1>

    <form method="POST" action="{{ route('branch-prices.store') }}">
        @include('branch-prices._form')

        <div class="mt-4 flex gap-2">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded text-sm hover:bg-blue-700">
                Simpan
            </button>
            <a href="{{ route('branch-prices.index', ['branch_id' => session('active_branch_id')]) }}"
               class="px-4 py-2 rounded text-sm border hover:bg-gray-50">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection