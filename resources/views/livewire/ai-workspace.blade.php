<div class="grid grid-cols-1 md:grid-cols-12 gap-4 min-h-[70vh] p-4 bg-gray-100 rounded-xl">
    <!-- PANEL KIRI: Kotak Obrolan AI (Col-4) -->
    <div class="md:col-span-4 bg-white p-4 rounded-lg shadow">
        <h3 class="font-bold text-gray-700 mb-2">Asisten Pintar</h3>
        <textarea wire:model="prompt" rows="6" class="w-full border border-slate-300 rounded p-2"
            placeholder="Contoh: fungsi PHP untuk menghitung IPK"></textarea>
        @error('prompt') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        <button wire:click="prosesKode" wire:loading.attr="disabled"
            class="bg-teal-600 disabled:opacity-50 text-white w-full py-2 mt-2 rounded">Koding!</button>
    </div>

    <!-- PANEL KANAN: Editor Output Monospaced (Col-8) -->
    <div class="md:col-span-8 bg-gray-900 text-green-400 p-6 rounded-lg shadow-inner overflow-auto">
        <h3 class="text-white font-mono mb-2">output_file.php</h3>
        <pre class="font-mono text-sm leading-relaxed whitespace-pre-wrap">{{ $hasilKode }}</pre>
        <div wire:loading wire:target="prosesKode" class="text-yellow-400 text-xs animate-pulse mt-4">
            AI Sedang Menulis Baris Kode Baru...
        </div>
    </div>
</div>
