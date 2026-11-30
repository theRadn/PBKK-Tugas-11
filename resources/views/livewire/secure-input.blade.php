<div class="space-y-2">
    <textarea wire:model.live="prompt" class="border border-slate-300 rounded-lg p-2 w-full" rows="5"
        placeholder="Tulis instruksi untuk asisten AI (maks. 500 karakter)..."></textarea>
    <div class="{{ $sisaKarakter < 0 ? 'text-red-500 font-semibold' : 'text-gray-500' }} text-sm">
        Sisa Karakter: {{ $sisaKarakter }} karakter
    </div>
    @error('prompt') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
</div>
