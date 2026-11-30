<div class="space-y-4">
    <input type="text" wire:model.live="cari" placeholder="Ketik nama/NRP..."
        class="w-full border border-slate-300 rounded-lg p-2">

    <table class="w-full text-sm border border-slate-200">
        <thead class="bg-slate-100 text-left">
            <tr><th class="p-2">NRP</th><th class="p-2">Nama</th><th class="p-2">Departemen</th></tr>
        </thead>
        <tbody>
            @forelse ($mahasiswas as $mhs)
                <tr class="border-t" wire:key="mhs-{{ $mhs->id }}">
                    <td class="p-2 font-mono">{{ $mhs->nrp }}</td>
                    <td class="p-2">{{ $mhs->nama }}</td>
                    <td class="p-2">{{ $mhs->departemen }}</td>
                </tr>
            @empty
                <tr><td colspan="3" class="p-4 text-center text-slate-500">Tidak ada mahasiswa yang cocok.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $mahasiswas->links() }}
</div>
