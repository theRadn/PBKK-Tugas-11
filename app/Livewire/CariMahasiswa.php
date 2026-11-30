<?php

namespace App\Livewire;

use App\Models\Mahasiswa;
use Livewire\Component;
use Livewire\WithPagination;

class CariMahasiswa extends Component
{
    use WithPagination;

    public string $cari = '';

    // Kembali ke halaman 1 setiap kata kunci berubah.
    public function updatedCari(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $data = Mahasiswa::where('nama', 'like', '%'.$this->cari.'%')
            ->orWhere('nrp', 'like', '%'.$this->cari.'%')
            ->orderBy('nrp')
            ->paginate(5);

        return view('livewire.cari-mahasiswa', ['mahasiswas' => $data]);
    }
}
