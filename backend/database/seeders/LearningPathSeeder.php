<?php

namespace Database\Seeders;

use App\Models\LearningPath;
use App\Models\QuantumTopic;
use Illuminate\Database\Seeder;

class LearningPathSeeder extends Seeder
{
    /**
     * Seed curated learning paths, quizzes, and study notes.
     */
    public function run(): void
    {
        $paths = [
            [
                'title' => 'Fondasi Komputasi Kuantum',
                'slug' => 'fondasi-komputasi-kuantum',
                'description' => 'Jalur terstruktur untuk memahami qubit, gerbang dasar, hingga entanglement dua qubit.',
                'level' => 'Dasar',
                'is_featured' => true,
                'topic_slugs' => [
                    'qubit-dan-superposisi',
                    'gerbang-hadan-x',
                    'entanglement-bell-state',
                ],
            ],
            [
                'title' => 'Algoritma & Transformasi Kuantum',
                'slug' => 'algoritma-dan-transformasi-kuantum',
                'description' => 'Pelajari oracle Deutsch-Jozsa, Quantum Fourier Transform, dan pencarian kuadratik Grover.',
                'level' => 'Lanjutan',
                'is_featured' => true,
                'topic_slugs' => [
                    'algoritma-deutsch-jozsa',
                    'quantum-fourier-transform',
                    'algoritma-grover',
                ],
            ],
            [
                'title' => 'Hardware & Reliabilitas Sirkuit',
                'slug' => 'hardware-dan-reliabilitas-sirkuit',
                'description' => 'Memahami noise perangkat keras nyata, dekoherensi, dan mitigasi error pada eksperimen.',
                'level' => 'Menengah',
                'is_featured' => false,
                'topic_slugs' => [
                    'entanglement-bell-state',
                    'pengukuran-dan-noise',
                ],
            ],
        ];

        foreach ($paths as $pathData) {
            $slugs = $pathData['topic_slugs'];
            unset($pathData['topic_slugs']);

            $path = LearningPath::updateOrCreate(
                ['slug' => $pathData['slug']],
                $pathData
            );

            $topicsBySlug = QuantumTopic::whereIn('slug', $slugs)->get()->keyBy('slug');
            $syncData = [];

            foreach ($slugs as $index => $slug) {
                if ($topicsBySlug->has($slug)) {
                    $syncData[$topicsBySlug->get($slug)->getKey()] = ['sort_order' => $index + 1];
                }
            }

            $path->topics()->sync($syncData);
        }

        $qubitTopic = QuantumTopic::where('slug', 'qubit-dan-superposisi')->first();
        if ($qubitTopic && $qubitTopic->quizzes()->count() === 0) {
            $qubitTopic->quizzes()->create([
                'question' => 'Apa syarat normalisasi amplitudo probabilitas pada keadaan qubit |ψ⟩ = α|0⟩ + β|1⟩?',
                'options' => [
                    '|α|² + |β|² = 1',
                    'α + β = 1',
                    '|α| - |β| = 0',
                    'α × β = 1',
                ],
                'correct_index' => 0,
                'explanation' => 'Jumlah kuadrat magnitudo amplitudo probabilitas harus sama dengan 1 karena total peluang pengukuran adalah 100%.',
            ]);

            $qubitTopic->notes()->create([
                'author_name' => 'Azkiya',
                'content' => 'Catat bahwa fase relatif antara α dan β tidak mengubah peluang di basis Z, tetapi memengaruhi interferensi setelah gerbang Hadamard.',
            ]);
        }

        $groverTopic = QuantumTopic::where('slug', 'algoritma-grover')->first();
        if ($groverTopic && $groverTopic->quizzes()->count() === 0) {
            $groverTopic->quizzes()->create([
                'question' => 'Berapa kompleksitas query algoritma Grover untuk mencari 1 elemen pada N data tak terstruktur?',
                'options' => [
                    'O(N)',
                    'O(√N)',
                    'O(log N)',
                    'O(N²)',
                ],
                'correct_index' => 1,
                'explanation' => 'Amplifikasi amplitudo pada Grover memberikan percepatan kuadratik menjadi O(√N) pemanggilan oracle.',
            ]);
        }
    }
}
