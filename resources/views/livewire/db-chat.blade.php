<div class="space-y-3">
    <div class="h-96 overflow-y-auto border border-slate-200 rounded-lg p-3 space-y-2 bg-slate-50">
        @forelse ($riwayat as $msg)
            <div wire:key="msg-{{ $msg['id'] }}" class="flex {{ $msg['role'] === 'user' ? 'justify-end' : 'justify-start' }}">
                <div class="max-w-[80%] whitespace-pre-wrap rounded-2xl px-3 py-2 text-sm
                    {{ $msg['role'] === 'user' ? 'bg-blue-600 text-white' : 'bg-white border border-slate-200' }}">{{ $msg['content'] }}</div>
            </div>
        @empty
            <p class="text-center text-slate-500 text-sm">Belum ada percakapan.</p>
        @endforelse
        <div wire:loading wire:target="kirim" class="text-sm text-slate-500 animate-pulse">AI sedang mengetik...</div>
    </div>

    <form wire:submit.prevent="kirim" class="flex gap-2">
        <input type="text" wire:model="prompt" placeholder="Tulis pesan..." class="flex-1 border border-slate-300 rounded-lg p-2">
        <button type="submit" wire:loading.attr="disabled" class="bg-blue-600 disabled:opacity-50 text-white px-4 rounded-lg">Kirim</button>
    </form>
    @error('prompt') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror

    <button type="button" wire:click="hapusRiwayat" wire:confirm="Hapus semua riwayat chat?" class="text-xs text-red-600 underline">Hapus riwayat</button>
</div>
