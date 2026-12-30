<?php

namespace Database\Seeders;

use App\Models\QuantumTopic;
use Illuminate\Database\Seeder;

class QuantumTopicSeeder extends Seeder
{
    public function run(): void
    {
        $topics = [
            [
                'title' => 'Qubit dan Superposisi',
                'slug' => 'qubit-dan-superposisi',
                'category' => 'Fundamental',
                'difficulty' => 'Dasar',
                'summary' => 'Memahami representasi keadaan kuantum dan probabilitas pengukuran.',
                'description' => "Qubit adalah satuan informasi kuantum yang dapat berada pada superposisi keadaan |0> dan |1>. Berbeda dari bit klasik, pengukuran mengubah keadaan menjadi salah satu hasil basis.\n\nMulailah dengan notasi ket dan visualisasi Bloch sphere untuk membangun intuisi yang tepat.",
                'equation' => '|ψ⟩ = α|0⟩ + β|1⟩,  |α|² + |β|² = 1',
                'code_example' => "qc = QuantumCircuit(1)\nqc.h(0)\nqc.measure_all()",
                'estimated_minutes' => 20,
            ],
            [
                'title' => 'Gerbang Quantum H dan X',
                'slug' => 'gerbang-hadan-x',
                'category' => 'Fundamental',
                'difficulty' => 'Dasar',
                'summary' => 'Menerapkan transformasi unitary dasar pada satu qubit.',
                'description' => 'Gerbang Pauli-X membalik keadaan |0> menjadi |1>. Gerbang Hadamard menghasilkan superposisi yang seimbang dan menjadi fondasi banyak algoritma.',
                'equation' => 'H|0⟩ = (|0⟩ + |1⟩)/√2',
                'code_example' => "qc = QuantumCircuit(1)\nqc.x(0)\nqc.h(0)",
                'estimated_minutes' => 25,
            ],
            [
                'title' => 'Entanglement Bell State',
                'slug' => 'entanglement-bell-state',
                'category' => 'Fundamental',
                'difficulty' => 'Menengah',
                'summary' => 'Membangun korelasi kuantum antara dua qubit.',
                'description' => 'Entanglement terjadi saat keadaan gabungan tidak dapat ditulis sebagai produk keadaan masing-masing qubit. Bell state adalah contoh korelasi maksimal.',
                'equation' => '|Φ⁺⟩ = (|00⟩ + |11⟩)/√2',
                'code_example' => "qc = QuantumCircuit(2)\nqc.h(0)\nqc.cx(0, 1)",
                'estimated_minutes' => 35,
            ],
            [
                'title' => 'Algoritma Deutsch-Jozsa',
                'slug' => 'algoritma-deutsch-jozsa',
                'category' => 'Algorithm',
                'difficulty' => 'Menengah',
                'summary' => 'Melihat contoh kecepatan algoritma kuantum pada oracle.',
                'description' => 'Deutsch-Jozsa menentukan apakah sebuah fungsi bernilai konstan atau seimbang menggunakan satu panggilan oracle kuantum.',
                'equation' => 'U_f|x⟩|y⟩ = |x⟩|y ⊕ f(x)⟩',
                'code_example' => "qc = QuantumCircuit(n + 1)\nqc.h(range(n + 1))\nqc.append(oracle, range(n + 1))",
                'estimated_minutes' => 50,
            ],
            [
                'title' => 'Quantum Fourier Transform',
                'slug' => 'quantum-fourier-transform',
                'category' => 'Mathematics',
                'difficulty' => 'Lanjutan',
                'summary' => 'Mempelajari transformasi fase untuk algoritma kuantum lanjutan.',
                'description' => 'QFT memetakan basis komputasi ke basis frekuensi dan menjadi inti Shor, phase estimation, serta variasi algoritma period finding.',
                'equation' => '|j⟩ → (1/√N) Σₖ exp(2πijk/N)|k⟩',
                'code_example' => "for i in range(n):\n    qc.h(i)\n    for j in range(i + 1, n):\n        qc.cp(pi / 2**(j-i), j, i)",
                'estimated_minutes' => 75,
            ],
            [
                'title' => 'Algoritma Grover',
                'slug' => 'algoritma-grover',
                'category' => 'Algorithm',
                'difficulty' => 'Lanjutan',
                'summary' => 'Mencari item dalam data takterstruktur secara kuadratik lebih cepat.',
                'description' => 'Grover mengamplifikasi probabilitas keadaan target melalui iterasi oracle dan diffuser, cocok untuk pencarian pada ruang solusi tidak terstruktur.',
                'equation' => 'O(√N)',
                'code_example' => "qc = QuantumCircuit(n)\nqc.h(range(n))\nqc.append(oracle, range(n))\nqc.append(diffuser, range(n))",
                'estimated_minutes' => 65,
            ],
            [
                'title' => 'Pengukuran dan Noise',
                'slug' => 'pengukuran-dan-noise',
                'category' => 'Hardware',
                'difficulty' => 'Menengah',
                'summary' => 'Memahami kesalahan, dekoherensi, dan pembacaan hasil pada hardware nyata.',
                'description' => 'Perangkat kuantum nyata dipengaruhi noise gate, readout error, dan dekoherensi. Mitigasi error dan desain sirkuit dangkal penting untuk hasil yang dapat diandalkan.',
                'equation' => 'ρ(t) = E_t(ρ)',
                'code_example' => "from qiskit_aer.noise import NoiseModel\nnoise_model = NoiseModel()\nresult = backend.run(circuit, noise_model=noise_model).result()",
                'estimated_minutes' => 45,
            ],
            [
                'title' => 'Quantum Phase Estimation',
                'slug' => 'quantum-phase-estimation',
                'category' => 'Algorithm',
                'difficulty' => 'Ahli',
                'summary' => 'Memperkirakan fase eigenvalue melalui interference terkontrol.',
                'description' => 'Phase estimation menggunakan register ancilla dan inverse QFT untuk memperkirakan fase eigenvalue sebuah unitary. Topik ini menjadi pondasi banyak aplikasi lanjutan.',
                'equation' => 'U|u⟩ = e^{2πiφ}|u⟩',
                'code_example' => "for k in range(t):\n    qc.cp(2 * pi * phi * 2**k, k, target)\nqc.append(inverse_qft(t), range(t))",
                'estimated_minutes' => 120,
            ],
        ];

        foreach ($topics as $topic) {
            QuantumTopic::query()->updateOrCreate(
                ['slug' => $topic['slug']],
                [...$topic, 'published' => true],
            );
        }
    }
}
