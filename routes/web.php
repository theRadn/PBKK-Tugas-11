<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::view('/chat', 'chat')->name('chat');

Route::redirect('/', '/chat');

Route::get('/login', fn () => view('auth.login'))
    ->middleware('guest')
    ->name('login.form');

Route::get('/register', fn () => view('auth.register'))
    ->middleware('guest')
    ->name('register.form');

// Tugas Livewire: Soal 1-5
Route::get('/soal/{no}', function (int $no) {
    $soal = [
        1 => ['judul' => 'Pencarian Mahasiswa Real-Time', 'ket' => 'wire:model.live + Eloquent where di render().', 'komponen' => 'cari-mahasiswa'],
        2 => ['judul' => 'Anti Spam Double Click', 'ket' => 'wire:loading.attr="disabled" + spinner (server diberi jeda 2 detik).', 'komponen' => 'buat-tugas'],
        3 => ['judul' => 'Validasi Real-Time + Penghitung Karakter', 'ket' => 'Hook updatedPrompt() + validateOnly max:500.', 'komponen' => 'secure-input'],
        4 => ['judul' => 'Chat Box Riwayat Database', 'ket' => 'Setiap balon chat disimpan ke tabel chat_messages.', 'komponen' => 'db-chat'],
        5 => ['judul' => 'Split-Panel Workspace Code Editor', 'ket' => 'Grid 12 kolom: prompt col-4, output <pre> col-8.', 'komponen' => 'ai-workspace'],
    ];
    abort_unless(isset($soal[$no]), 404);
    if ($no === 4 && ! auth()->check()) {
        return redirect()->guest(route('login.form'));
    }

    return view('soal', compact('no', 'soal'));
})->whereNumber('no')->name('soal');

Route::redirect('/soal', '/soal/1');
Route::redirect('/dashboard', '/soal/4')->name('dashboard');

Route::fallback(function () {
    return view('errors.404');
});

require __DIR__.'/auth.php';
