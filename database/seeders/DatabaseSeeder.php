<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Enums\EvidenceStat;
use App\Enums\IncidentType;
use App\Enums\RepairedStat;
use App\Enums\Severity;
use App\Enums\TypeTest;
use App\Models\Application;
use App\Models\Incident;
use App\Models\Pentest;
use App\Models\Vulnerability;
use App\Models\User;
use App\Models\News;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $admin = User::create([
            'name'     => 'Administrator',
            'email'    => 'admin@security.local',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        $user1 = User::create([
            'name'     => 'Budi Santoso',
            'email'    => 'budi@security.local',
            'password' => Hash::make('password'),
            'role'     => 'user',
        ]);

        $user2 = User::create([
            'name'     => 'Siti Rahayu',
            'email'    => 'siti@security.local',
            'password' => Hash::make('password'),
            'role'     => 'user',
        ]);

        $programmer1 = User::create([
            'name'     => 'Rizky Pratama',
            'email'    => 'rizky@security.local',
            'password' => Hash::make('password'),
            'role'     => 'programmer',
        ]);

        $programmer2 = User::create([
            'name'     => 'Dewi Lestari',
            'email'    => 'dewi@security.local',
            'password' => Hash::make('password'),
            'role'     => 'programmer',
        ]);

        $programmer3 = User::create([
            'name'     => 'Andi Wijaya',
            'email'    => 'andi@security.local',
            'password' => Hash::make('password'),
            'role'     => 'programmer',
        ]);

        News::create([
            'title'   => 'MK Ikuti VVIP Program BSSN untuk Penguatan Keamanan Aplikasi',
            'slug'    => Str::slug('MK Ikuti VVIP Program BSSN untuk Penguatan Keamanan Aplikasi'),
            'image'   => 'assets/images/banner/landing1.png',
            'content' => '
                <p>Mahkamah Konstitusi melalui PUSTIK MK berpartisipasi dalam Voluntary Vulnerability Identification and Protection Program (VVIP Program) Tahun 2025 yang diselenggarakan oleh Badan Siber dan Sandi Negara (BSSN). Program ini merupakan inisiatif kolaboratif yang melibatkan instansi pemerintah dan komunitas bug hunter untuk mengidentifikasi serta memperbaiki kerentanan aplikasi secara legal, terstruktur, dan terjadwal.</p>
                <p><b>Kolaborasi Strategis</b></p>
                <p>Melalui program ini, MK memperoleh laporan kerentanan lebih awal beserta rekomendasi teknis perbaikan dari komunitas bug hunter. Hasil ini tidak hanya memperkuat keamanan sistem elektronik di lingkungan MK, tetapi juga menegaskan pentingnya kolaborasi antara instansi pemerintah, BSSN, dan komunitas keamanan siber dalam membangun ekosistem digital yang lebih aman.</p>
                <p><b>Paparan Hasil</b></p>
                <p>Kegiatan paparan hasil VVIP Program digelar pada 19 September 2025 di Gedung BSSN Ragunan, dihadiri oleh perwakilan instansi peserta. Dalam forum ini, BSSN menyampaikan temuan serta rekomendasi hasil pengujian, sekaligus menekankan perlunya respons cepat terhadap kerentanan agar tidak dieksploitasi pihak tidak bertanggung jawab.</p>
                <p><b>Penutup</b></p>
                <p>Dengan keterlibatannya dalam VVIP Program, MK menunjukkan komitmen dalam memperkuat keamanan aplikasi strategis dan mendukung agenda nasional ketahanan siber, khususnya di sektor pelayanan publik dan pemerintahan.</p>
            ',
        ]);

        News::create([
            'title'   => 'Benchmarking Kementerian Agama ke PUSTIK Mahkamah Konstitusi: Penguatan Pengelolaan TIK dan CSIRT',
            'slug'    => Str::slug('Benchmarking Kementerian Agama ke PUSTIK Mahkamah Konstitusi: Penguatan Pengelolaan TIK dan CSIRT'),
            'image'   => 'assets/images/banner/landing2.jpg',
            'content' => '
                <p>Pusat Data dan Teknologi Informasi Kementerian Agama melakukan kunjungan benchmarking ke Pusat Teknologi Informasi dan Komunikasi (PUSTIK) Mahkamah Konstitusi. Kegiatan ini bertujuan untuk memperkuat pengelolaan Teknologi Informasi dan Komunikasi (TIK) sekaligus menggali pengalaman MK dalam membangun sistem keamanan siber melalui MK-CSIRT.</p>
                <p><b>Fokus Benchmarking</b></p>
                <p>Dalam agenda kunjungan, tim Kementerian Agama berdiskusi langsung terkait tata kelola TIK di MK, mencakup pengelolaan Data Center, NOC, SOC, Internet dan Jaringan, aplikasi internal, serta layanan helpdesk. PUSTIK MKRI juga memaparkan strategi transformasi digital, mulai dari digitalisasi layanan, integrasi kecerdasan buatan (AI), hingga penguatan keamanan siber melalui IDS, EDR, penetration testing, dan threat hunting.</p>
                <p><b>Inovasi LINTANG dan Ketertarikan Kemenag</b></p>
                <p>Salah satu sorotan utama adalah presentasi inovasi sistem LINTANG (Live Intelligence Notification for Threat Awareness and Guarding), sebuah sistem deteksi dini ancaman siber real-time dengan dashboard interaktif. Tim Kementerian Agama menyampaikan apresiasi dan ketertarikan untuk mengadopsi LINTANG guna memperkuat pertahanan siber di lingkungan Kemenag.</p>
                <p><b>Arah Kolaborasi</b></p>
                <p>Selain itu, pertemuan ini juga membahas potensi kolaborasi teknis antar-institusi, terutama dalam interoperabilitas aplikasi dan standardisasi keamanan data. Kedua pihak sepakat melanjutkan koordinasi teknis sebagai tindak lanjut, khususnya untuk menjajaki implementasi sistem keamanan siber secara lebih luas di Kemenag.</p>
                <p><b>Dokumentasi Kegiatan</b></p>
                <p>Pertemuan berlangsung di Ruang Rapat Gedung 3 Lantai 8 MKRI dan dipimpin langsung oleh Kepala PUSTIK MK. Suasana diskusi yang produktif terlihat dalam dokumentasi kegiatan, di mana kedua tim aktif bertukar pengalaman serta strategi pengelolaan TIK dan keamanan siber.</p>
            ',
        ]);

        News::create([
            'title'   => 'MK Hadiri Seminar Internasional "Cybersecurity for Indonesia\'s Public Sector"',
            'slug'    => Str::slug('MK Hadiri Seminar Internasional Cybersecurity for Indonesias Public Sector'),
            'image'   => 'assets/images/banner/landing3.png',
            'content' => '
                <p>Mahkamah Konstitusi melalui Pusat Teknologi Informasi dan Komunikasi (PUSTIK MK) menghadiri seminar internasional bertajuk "Cybersecurity for Indonesia\'s Public Sector: Securing Indonesia\'s Digital Economy & Public Services" yang diselenggarakan oleh Kedutaan Besar Amerika Serikat bekerja sama dengan Fortinet di Hotel Fairmont Jakarta.</p>
                <p><b>Peserta dari MK</b></p>
                <p>Dalam kegiatan ini, MK diwakili oleh Nanang Subekti (Kepala Pusat TIK) dan Rico Setyawan (Penelaah Teknis Kebijakan).</p>
                <p><b>Rangkaian Acara</b></p>
                <p>Seminar dibuka oleh Mr. Eric Hsu, Counselor for Commercial Affairs US Embassy Jakarta. Dilanjutkan dengan keynote speech oleh Edwin Lim (Country Director Fortinet Indonesia), Edwin Hidayat Abdullah (Dirjen Ekosistem Digital Komdigi), serta Hartato (Senior Consultant Fortinet Indonesia).</p>
                <p><b>Topik dan Pembahasan</b></p>
                <p>Dalam sesi pemaparan, para pembicara menekankan pentingnya arsitektur keamanan siber modern yang adaptif, pemanfaatan Artificial Intelligence (AI) dalam sistem pertahanan digital, serta ancaman baru seperti fileless malware. Panel diskusi juga menyoroti tren anomali keamanan siber di Indonesia yang mencapai lebih dari 3 miliar kasus sepanjang Januari–Juli 2025, dengan malware sebagai jenis ancaman terbanyak.</p>
                <p><b>Penutup</b></p>
                <p>Partisipasi MK dalam forum internasional ini menjadi bagian penting dari upaya memperkuat wawasan dan jejaring dalam bidang keamanan siber, khususnya di sektor publik. Melalui kolaborasi dengan pemangku kepentingan global, MK berkomitmen untuk terus meningkatkan resiliensi siber dalam mendukung penyelenggaraan layanan publik yang aman dan andal.</p>
            ',
        ]);
    }
}