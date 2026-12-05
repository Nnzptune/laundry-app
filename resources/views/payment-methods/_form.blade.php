@csrf
<div class="space-y-3">
    <div class="grid grid-cols-2 gap-3">
        <div>
            <label class="block text-sm font-medium">Kode</label>
            <input type="text" name="code" required maxlength="30"
                   value="{{ old('code', $paymentMethod?->code ?? '') }}"
                   placeholder="CASH / TRF-BCA / QRIS"
                   class="w-full border-gray-300 rounded">
            @error('code') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium">Tipe</label>
            <select name="type" required class="w-full border-gray-300 rounded">
                @foreach(\App\Models\PaymentMethod::TYPES as $type)
                    <option value="{{ $type }}"
                        @selected(old('type', $paymentMethod?->type ?? 'cash') === $type)>
                        {{ strtoupper($type) }}
                    </option>
                @endforeach
            </select>
            @error('type') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
    </div>

    <div>
        <label class="block text-sm font-medium">Nama Metode</label>
        <input type="text" name="name" required maxlength="80"
               value="{{ old('name', $paymentMethod?->name ?? '') }}"
               placeholder="Tunai / Transfer BCA / QRIS"
               class="w-full border-gray-300 rounded">
        @error('name') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="grid grid-cols-2 gap-3">
        <div>
            <label class="block text-sm font-medium">Urutan</label>
            <input type="number" name="sort_order" min="0"
                   value="{{ old('sort_order', $paymentMethod?->sort_order ?? 0) }}"
                   class="w-full border-gray-300 rounded">
            @error('sort_order') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="flex items-end">
            <label class="inline-flex items-center">
                <input type="checkbox" name="is_active" value="1"
                       @checked(old('is_active', $paymentMethod?->is_active ?? true))
                       class="rounded">
                <span class="ml-2 text-sm">Aktif</span>
            </label>
        </div>
    </div>
</div>