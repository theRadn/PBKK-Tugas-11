<?php

namespace App\Livewire;

use App\Models\ChatMessage;
use App\Services\LlmService;
use Illuminate\Support\Facades\Log;
use Livewire\Component;
use Throwable;

class DbChat extends Component
{
    public string $prompt = '';

    /** @var array<int, array<string, mixed>> */
    public array $riwayat = [];

    public function mount(): void
    {
        $this->riwayat = ChatMessage::where('user_id', auth()->id())
            ->orderBy('id')
            ->get(['id', 'role', 'content'])
            ->toArray();
    }

    public function kirim(LlmService $llm): void
    {
        $this->validate(['prompt' => 'required|min:3|max:1000']);

        // 1. Simpan pesan fisik user ke DB
        $msgUser = ChatMessage::create([
            'user_id' => auth()->id(),
            'role' => 'user',
            'content' => $this->prompt,
        ]);

        $history = collect($this->riwayat)->map->only(['role', 'content'])->take(-10)->values()->all();
        $this->riwayat[] = $msgUser->only(['id', 'role', 'content']);

        $promptKirim = $this->prompt;
        $this->prompt = ''; // Kosongkan box input instan

        // 2. Kirim ke LLM server & simpan respon
        try {
            $aiContent = $llm->complete($promptKirim, $history);
        } catch (Throwable $e) {
            Log::warning('DbChat LLM gagal.', ['exception_type' => $e::class]);
            $aiContent = 'AI Gagal';
        }

        $msgAi = ChatMessage::create([
            'user_id' => auth()->id(),
            'role' => 'assistant',
            'content' => $aiContent,
        ]);
        $this->riwayat[] = $msgAi->only(['id', 'role', 'content']);
    }

    public function hapusRiwayat(): void
    {
        ChatMessage::where('user_id', auth()->id())->delete();
        $this->riwayat = [];
    }

    public function render()
    {
        return view('livewire.db-chat');
    }
}
