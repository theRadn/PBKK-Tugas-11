<?php

namespace App\Livewire;

use App\Services\LlmService;
use Illuminate\Support\Facades\Log;
use Livewire\Component;
use Throwable;

class AiWorkspace extends Component
{
    public string $prompt = '';

    public string $hasilKode = '// Kode hasil AI akan muncul di sini.';

    public function prosesKode(LlmService $llm): void
    {
        $this->validate(['prompt' => 'required|min:3|max:1000']);

        try {
            $jawaban = $llm->complete(
                'Tuliskan HANYA kode PHP tanpa penjelasan dan tanpa markdown untuk permintaan berikut: '.$this->prompt
            );
            // Buang tag <think> dan pagar markdown bila model tetap menambahkannya.
            $jawaban = preg_replace('/<think>.*?<\/think>/s', '', $jawaban);
            $jawaban = preg_replace('/^```[a-z]*\s*|```\s*$/m', '', (string) $jawaban);
            $this->hasilKode = trim((string) $jawaban);
        } catch (Throwable $e) {
            Log::warning('AiWorkspace LLM gagal.', ['exception_type' => $e::class]);
            $this->hasilKode = '// AI Gagal menghasilkan kode.';
        }
    }

    public function render()
    {
        return view('livewire.ai-workspace');
    }
}
