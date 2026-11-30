<?php

namespace App\Livewire;

use App\Models\Tugas;
use Livewire\Component;

class BuatTugas extends Component
{
    public string $teksTugas = '';

    public function simpanTugas(): void
    {
        $this->validate(['teksTugas' => 'required|min:3']);

        sleep(2); // Simulasi server lambat agar efek loading terlihat.

        Tugas::create(['isi' => $this->teksTugas]);
        $this->reset('teksTugas');
        session()->flash('status', 'Tugas tersimpan.');
    }

    public function render()
    {
        return view('livewire.buat-tugas', ['jumlah' => Tugas::count()]);
    }
}
