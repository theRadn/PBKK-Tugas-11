<div class="space-y-3">
    <form wire:submit.prevent="simpanTugas" class="space-y-3">
        <textarea wire:model="teksTugas" class="border border-slate-300 rounded-lg w-full p-2" rows="3"
            placeholder="Tulis tugas kuliah..."></textarea>
        @error('teksTugas') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror

        <button type="submit" wire:loading.attr="disabled"
            class="bg-blue-600 disabled:opacity-50 text-white px-4 py-2 rounded-lg">
            <!-- Sembunyikan saat loading -->
            <span wire:loading.remove>Simpan Tugas Kuliah</span>

            <!-- Tampil hanya ketika server sedang menyimpan -->
            <span wire:loading>
                <i class="fa fa-spinner animate-spin"></i>
                Sedang Mengirim ke Database...
            </span>
        </button>
    </form>

    @if (session('status'))
        <p class="text-green-600 text-sm">{{ session('status') }}</p>
    @endif
    <p class="text-sm text-slate-500">Total baris di tabel <code>tugas</code>: <b>{{ $jumlah }}</b></p>
</div>
