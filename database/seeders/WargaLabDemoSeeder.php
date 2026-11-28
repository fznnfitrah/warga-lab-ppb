<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\Assessment;
use App\Models\ClassAssignment;
use App\Models\Quota;
use App\Models\RecruitmentPeriod;
use App\Models\TeachingClass;
use App\Models\TestSchedule;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class WargaLabDemoSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password');

        // 1. Staf (1 Koordinator + 2 Panitia)
        $koordinator = User::updateOrCreate(
            ['email' => 'koordinator@wargalab.test'],
            ['name' => 'Koordinator Lab TI', 'password' => $password, 'role' => 'koordinator']
        );

        $panitia1 = User::updateOrCreate(
            ['email' => 'panitia1@wargalab.test'],
            ['name' => 'Panitia Seleksi 1', 'password' => $password, 'role' => 'panitia']
        );

        $panitia2 = User::updateOrCreate(
            ['email' => 'panitia2@wargalab.test'],
            ['name' => 'Panitia Seleksi 2', 'password' => $password, 'role' => 'panitia']
        );

        // 2. 30 Calon Asisten
        $candidates = collect();
        for ($i = 1; $i <= 30; $i++) {
            $candidates->push(User::updateOrCreate(
                ['email' => "calon{$i}@wargalab.test"],
                [
                    'name' => sprintf('Mahasiswa Calon Asprak %02d', $i),
                    'password' => $password,
                    'role' => 'calon_asisten',
                ]
            ));
        }

        // 3. 3 Periode Rekrutmen
        $periodClosed = RecruitmentPeriod::updateOrCreate(
            ['name' => 'Rekrutmen Asprak Genap 2025/2026'],
            [
                'semester' => 'Genap',
                'academic_year' => '2025/2026',
                'registration_start' => '2026-01-10',
                'registration_end' => '2026-01-25',
                'status' => 'closed',
                'notes' => 'Periode arsip semester sebelumnya.',
            ]
        );

        $periodOpen = RecruitmentPeriod::updateOrCreate(
            ['name' => 'Rekrutmen Asprak Ganjil 2026/2027'],
            [
                'semester' => 'Ganjil',
                'academic_year' => '2026/2027',
                'registration_start' => '2026-08-01',
                'registration_end' => '2026-08-20',
                'status' => 'open',
                'notes' => 'Periode aktif pendaftaran dan seleksi asisten laboratorium.',
            ]
        );

        $periodDraft = RecruitmentPeriod::updateOrCreate(
            ['name' => 'Rekrutmen Asprak Genap 2026/2027'],
            [
                'semester' => 'Genap',
                'academic_year' => '2026/2027',
                'registration_start' => '2027-01-12',
                'registration_end' => '2027-01-26',
                'status' => 'draft',
                'notes' => 'Draf persiapan kebutuhan asisten semester berikutnya.',
            ]
        );

        // 4. Kuota per Periode (6 baris)
        foreach ([$periodClosed, $periodOpen, $periodDraft] as $idx => $p) {
            Quota::updateOrCreate(
                ['recruitment_period_id' => $p->id, 'label' => 'Asisten Praktikum Dasar'],
                ['target_count' => 14, 'approved_count' => $idx === 2 ? 0 : 12, 'notes' => 'Alpro, Struktur Data, Basis Data']
            );
            Quota::updateOrCreate(
                ['recruitment_period_id' => $p->id, 'label' => 'Asisten Praktikum Lanjut'],
                ['target_count' => 10, 'approved_count' => $idx === 2 ? 0 : 8, 'notes' => 'PBO, Pemrograman Web, Jarkom']
            );
        }

        // 5. Jadwal Tes (5 baris)
        $schedules = [
            [$periodClosed, 'Tes Pemrograman Dasar (Arsip)', '2026-01-28 09:00:00', 'Lab Komputasi 1', 'Membawa KTM dan alat tulis.'],
            [$periodClosed, 'Wawancara & Microteaching (Arsip)', '2026-01-30 13:00:00', 'Lab Rekayasa Perangkat Lunak', 'Siapkan materi presentasi 10 menit.'],
            [$periodOpen, 'Tes Tulis & Live Coding', '2026-08-24 08:30:00', 'Lab Komputasi 1 & 2', 'Hadir 15 menit sebelum tes dimulai.'],
            [$periodOpen, 'Tes Microteaching Praktikum', '2026-08-26 09:00:00', 'Lab RPL & Lab Jaringan', 'Simulasi penyampaian modul praktikum 10 menit.'],
            [$periodOpen, 'Wawancara Komitmen & Jadwal', '2026-08-28 10:00:00', 'Ruang Asisten Lab TI', 'Membawa KRS semester berjalan.'],
        ];

        foreach ($schedules as [$p, $title, $at, $loc, $inst]) {
            TestSchedule::updateOrCreate(
                ['recruitment_period_id' => $p->id, 'title' => $title],
                ['scheduled_at' => $at, 'location' => $loc, 'instructions' => $inst]
            );
        }

        // 6. Kelas Mengajar (10 kelas)
        $closedClasses = collect([
            ['IF101', 'Algoritma & Pemrograman', 'Senin', '08:00', '10:30', 'Lab Komputasi 1', 3],
            ['IF102', 'Basis Data', 'Rabu', '10:30', '13:00', 'Lab Basis Data', 3],
            ['IF103', 'Pemrograman Web', 'Jumat', '13:30', '16:00', 'Lab RPL', 2],
        ])->map(fn($c) => TeachingClass::updateOrCreate(
            ['recruitment_period_id' => $periodClosed->id, 'class_code' => $c[0]],
            [
                'course_name' => $c[1],
                'day_of_week' => $c[2],
                'start_time' => $c[3],
                'end_time' => $c[4],
                'room' => $c[5],
                'assistant_quota' => $c[6],
                'notes' => 'Kelas praktikum reguler.',
            ]
        ));

        $openClasses = collect([
            ['TI-A', 'Algoritma & Pemrograman', 'Senin', '08:00', '10:30', 'Lab Komputasi 1', 3],
            ['TI-B', 'Algoritma & Pemrograman', 'Senin', '13:00', '15:30', 'Lab Komputasi 1', 3],
            ['TI-C', 'Struktur Data', 'Selasa', '08:00', '10:30', 'Lab Komputasi 2', 3],
            ['TI-D', 'Basis Data', 'Rabu', '10:00', '12:30', 'Lab Basis Data', 3],
            ['TI-E', 'Pemrograman Berorientasi Objek', 'Kamis', '08:00', '10:30', 'Lab RPL', 2],
            ['TI-F', 'Pemrograman Web', 'Jumat', '13:30', '16:00', 'Lab RPL', 3],
            ['TI-G', 'Jaringan Komputer', 'Sabtu', '09:00', '11:30', 'Lab Jaringan', 2],
        ])->map(fn($c) => TeachingClass::updateOrCreate(
            ['recruitment_period_id' => $periodOpen->id, 'class_code' => $c[0]],
            [
                'course_name' => $c[1],
                'day_of_week' => $c[2],
                'start_time' => $c[3],
                'end_time' => $c[4],
                'room' => $c[5],
                'assistant_quota' => $c[6],
                'notes' => 'Tersedia untuk plotting asisten aktif.',
            ]
        ));

        // 7. Pendaftaran, Penilaian, & Plotting Periode Arsip (10 pendaftar)
        for ($i = 0; $i < 10; $i++) {
            $user = $candidates[$i];
            $app = Application::updateOrCreate(
                ['user_id' => $user->id, 'recruitment_period_id' => $periodClosed->id],
                [
                    'nim' => sprintf('220411100%03d', $i + 1),
                    'angkatan' => 2022,
                    'phone' => sprintf('081234560%03d', $i + 1),
                    'portfolio_or_link' => "https://github.com/wargalab-calon-" . ($i + 1),
                    'motivation' => 'Ingin berkontribusi membimbing praktikum mahasiswa.',
                    'admin_status' => 'passed',
                    'admin_notes' => 'Berkas lengkap dan terverifikasi.',
                    'verified_by' => $panitia1->id,
                    'verified_at' => '2026-01-26 10:00:00',
                    'hardcopy_submitted' => true,
                    'hardcopy_submitted_at' => '2026-01-26 14:00:00',
                ]
            );

            $accepted = $i < 8;
            Assessment::updateOrCreate(
                ['application_id' => $app->id],
                [
                    'attended_all_tests' => true,
                    'technical_score' => 80 + ($i % 15),
                    'teaching_score' => 82 + ($i % 12),
                    'interview_score' => 84 + ($i % 10),
                    'final_score' => round((80 + ($i % 15) + 82 + ($i % 12) + 84 + ($i % 10)) / 3, 2),
                    'final_status' => $accepted ? 'accepted' : 'rejected',
                    'acceptance_confirmation' => $accepted ? 'confirmed' : 'pending',
                    'confirmed_at' => $accepted ? '2026-02-01 09:00:00' : null,
                    'evaluator_notes' => $accepted ? 'Layak bertugas sebagai asisten.' : 'Perlu pendalaman materi dasar.',
                ]
            );

            if ($accepted) {
                $targetClass = $closedClasses[$i % $closedClasses->count()];
                ClassAssignment::updateOrCreate(
                    ['application_id' => $app->id, 'teaching_class_id' => $targetClass->id],
                    ['status' => 'selected']
                );
            }
        }

        // 8. Pendaftaran, Penilaian, & Plotting Periode Aktif (26 pendaftar)
        for ($i = 0; $i < 26; $i++) {
            $user = $candidates[$i];

            // 0..17 passed (18), 18..22 pending (5), 23..25 failed (3)
            $adminStatus = match (true) {
                $i < 18 => 'passed',
                $i < 23 => 'pending',
                default => 'failed',
            };

            $app = Application::updateOrCreate(
                ['user_id' => $user->id, 'recruitment_period_id' => $periodOpen->id],
                [
                    'nim' => sprintf('230411100%03d', $i + 1),
                    'angkatan' => $i % 2 === 0 ? 2023 : 2024,
                    'phone' => sprintf('085712340%03d', $i + 1),
                    'portfolio_or_link' => "https://github.com/utm-asprak-" . ($i + 1),
                    'motivation' => 'Tertarik memperdalam keilmuan lab dan membantu adik tingkat.',
                    'admin_status' => $adminStatus,
                    'admin_notes' => match ($adminStatus) {
                        'passed' => 'Transkrip dan KTM sesuai syarat.',
                        'failed' => 'IPK / prasyarat mata kuliah belum terpenuhi.',
                        default => null,
                    },
                    'verified_by' => $adminStatus === 'pending' ? null : ($i % 2 === 0 ? $panitia1->id : $panitia2->id),
                    'verified_at' => $adminStatus === 'pending' ? null : '2026-08-21 11:00:00',
                    'hardcopy_submitted' => $adminStatus === 'passed' && $i < 15,
                    'hardcopy_submitted_at' => ($adminStatus === 'passed' && $i < 15) ? '2026-08-22 15:00:00' : null,
                ]
            );

            // Penilaian hanya untuk yang admin_status = passed (0..17)
            if ($adminStatus === 'passed') {
                // 0..11 accepted (12), 12..14 rejected (3), 15..17 pending penilaian (3)
                $finalStatus = match (true) {
                    $i < 12 => 'accepted',
                    $i < 15 => 'rejected',
                    default => 'pending',
                };

                // Dari 12 accepted: 0..8 confirmed (9), 9..10 pending konfirmasi (2), 11 declined (1)
                $confirmation = match (true) {
                    $finalStatus !== 'accepted' => 'pending',
                    $i < 9 => 'confirmed',
                    $i < 11 => 'pending',
                    default => 'declined',
                };

                $tech = $finalStatus === 'pending' ? null : (78 + ($i % 18));
                $teach = $finalStatus === 'pending' ? null : (80 + ($i % 15));
                $inter = $finalStatus === 'pending' ? null : (81 + ($i % 16));
                $finalScore = $finalStatus === 'pending' ? null : round(($tech + $teach + $inter) / 3, 2);

                Assessment::updateOrCreate(
                    ['application_id' => $app->id],
                    [
                        'attended_all_tests' => $finalStatus !== 'pending',
                        'technical_score' => $tech,
                        'teaching_score' => $teach,
                        'interview_score' => $inter,
                        'final_score' => $finalScore,
                        'final_status' => $finalStatus,
                        'acceptance_confirmation' => $confirmation,
                        'confirmed_at' => $confirmation === 'confirmed' ? '2026-08-29 14:00:00' : null,
                        'evaluator_notes' => match ($finalStatus) {
                            'accepted' => 'Penguasaan materi praktikum dan komunikasi baik.',
                            'rejected' => 'Nilai tes teknis masih di bawah ambang batas.',
                            default => 'Menunggu rekapitulasi akhir.',
                        },
                    ]
                );

                // Plotting kelas hanya untuk yang confirmed (0..8)
                if ($confirmation === 'confirmed') {
                    $primaryClass = $openClasses[$i % $openClasses->count()];
                    ClassAssignment::updateOrCreate(
                        ['application_id' => $app->id, 'teaching_class_id' => $primaryClass->id],
                        ['status' => 'selected']
                    );

                    // Contoh riwayat batal kelas untuk 2 peserta pertama
                    if ($i < 2) {
                        $cancelledClass = $openClasses[($i + 3) % $openClasses->count()];
                        ClassAssignment::updateOrCreate(
                            ['application_id' => $app->id, 'teaching_class_id' => $cancelledClass->id],
                            ['status' => 'cancelled']
                        );
                    }
                }
            }
        }
    }
}
