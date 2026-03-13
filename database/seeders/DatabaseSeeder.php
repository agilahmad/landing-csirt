<?php

namespace Database\Seeders;

use App\Models\News;
use App\Models\PedomanTeknis;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $admin = User::create([
            'name'     => 'Admin Landing Page',
            'email'    => 'landing@panel.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        News::create([
            'title'      => 'MK Ikuti VVIP Program BSSN untuk Penguatan Keamanan Aplikasi',
            'slug'       => Str::slug('MK Ikuti VVIP Program BSSN untuk Penguatan Keamanan Aplikasi'),
            'image'      => 'news/NhjtzoaAjkDcjdBvIZzJxqWDaZQ5SHPXjW2Te4zO.png',
            'created_at' => '2025-09-19 08:00:00',
            'content'    => '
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
            'title'      => 'Benchmarking Kementerian Agama ke PUSTIK Mahkamah Konstitusi: Penguatan Pengelolaan TIK dan CSIRT',
            'slug'       => Str::slug('Benchmarking Kementerian Agama ke PUSTIK Mahkamah Konstitusi: Penguatan Pengelolaan TIK dan CSIRT'),
            'image'      => 'news/KsB2bZXrTYYPpnOi5rwDPrr5yGSF4TL7t0UWZuwA.jpg',
            'created_at' => '2025-10-05 09:00:00',
            'content'    => '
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
            'title'      => 'MK Hadiri Seminar Internasional "Cybersecurity for Indonesia\'s Public Sector"',
            'slug'       => Str::slug('MK Hadiri Seminar Internasional Cybersecurity for Indonesias Public Sector'),
            'image'      => 'news/EE26wrgmGLBKeN5DrZbeR0oCywyHIm1svIvmIjdF.png',
            'created_at' => '2025-11-12 10:00:00',
            'content'    => '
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

        PedomanTeknis::insert([
            [
                'category'   => 'Insiden',
                'platform'   => 'Web',
                'icon'       => '<svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15 15 0 0 1 0 20"/><path d="M12 2a15 15 0 0 0 0 20"/></svg>',
                'title'      => 'Panduan Penanganan Insiden Web Defacement',
                'file_path'  => 'pedoman/hBuDjoR727zVgtmSNe30OXRpVkv80pDPin2VnPrD.pdf',
                'created_at' => '2025-01-10 08:00:00',
                'updated_at' => '2025-01-10 08:00:00',
            ],
            [
                'category'   => 'Serangan',
                'platform'   => 'Database',
                'icon'       => '<svg viewBox="0 0 24 24"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M3 5v6c0 1.7 4 3 9 3s9-1.3 9-3V5"/><path d="M3 11v6c0 1.7 4 3 9 3s9-1.3 9-3v-6"/></svg>',
                'title'      => 'Panduan Penanganan Insiden Serangan SQL Injection',
                'file_path'  => 'pedoman/KLFM0QyQkYuGqjxAPWsSURwdpgeZgP0TQik5vngO.pdf',
                'created_at' => '2025-02-14 08:00:00',
                'updated_at' => '2025-02-14 08:00:00',
            ],
            [
                'category'   => 'Serangan',
                'platform'   => 'Email',
                'icon'       => '<svg viewBox="0 0 24 24"><rect x="2" y="4" width="20" height="16" rx="2"/><polyline points="22,6 12,13 2,6"/></svg>',
                'title'      => 'Panduan Penanganan Insiden Serangan Phishing',
                'file_path'  => 'pedoman/G40qVKy5kCt9UCCnHCaJ8zHHckc4FThCdp5mPegv.pdf',
                'created_at' => '2025-03-20 08:00:00',
                'updated_at' => '2025-03-20 08:00:00',
            ],
            [
                'category'   => 'Serangan',
                'platform'   => 'Jaringan',
                'icon'       => '<svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="6" rx="2"/><rect x="3" y="14" width="18" height="6" rx="2"/><circle cx="7" cy="7" r="1"/><circle cx="7" cy="17" r="1"/></svg>',
                'title'      => 'Panduan Penanganan Insiden Serangan DDoS',
                'file_path'  => 'pedoman/2WI9GM7OmZ9s4RpgY2wQkyTHCBNQ66b9Wyr7NjuI.pdf',
                'created_at' => '2025-04-08 08:00:00',
                'updated_at' => '2025-04-08 08:00:00',
            ],
            [
                'category'   => 'Ancaman',
                'platform'   => 'Sistem',
                'icon'       => '<svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><circle cx="12" cy="16" r="1"/></svg>',
                'title'      => 'Panduan Penanganan Insiden Malware',
                'file_path'  => 'pedoman/kYi3SBdg6AR5ETkISKaYDLfiSXQBFGH9Hw1jNutX.pdf',
                'created_at' => '2025-05-15 08:00:00',
                'updated_at' => '2025-05-15 08:00:00',
            ],
        ]);
    }
}