<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

/**
 * SoalGeneratorService
 *
 * Memanggil Anthropic Claude API untuk generate soal ujian.
 * Fallback ke mode template REALISTIS per mapel jika ANTHROPIC_API_KEY tidak diset.
 *
 * .env:
 *   ANTHROPIC_API_KEY=sk-ant-...
 *   ANTHROPIC_MODEL=claude-haiku-4-5-20251001   (opsional)
 */
class SoalGeneratorService
{
    // ── Konstanta ────────────────────────────────────────────────────────────

    private const API_URL = 'https://api.anthropic.com/v1/messages';
    private const API_VER = '2023-06-01';
    private const MAX_TOKENS = 8000;
    private const TIMEOUT = 90;
    private const MAX_RETRY = 2;

    private const COLOR_MAP = [
        'Pilihan Ganda' => '#c8401a',
        'Benar/Salah' => '#1e7a6e',
        'Isian Singkat' => '#c9a227',
        'Esai Pendek' => '#5a4fcf',
    ];

    private const BLOOM = [
        'Mudah' => 'C1 (Mengingat) dan C2 (Memahami)',
        'Sedang' => 'C3 (Mengaplikasikan) dan C4 (Menganalisis)',
        'Sulit' => 'C5 (Mengevaluasi) dan C6 (Mencipta)',
    ];

    /**
     * Bank soal template per mapel.
     * Format tiap item: [jenis, pertanyaan, opsi|null, jawaban_idx|null, jawaban, penjelasan]
     */
    private const TEMPLATE_BANK = [

        'Matematika' => [
            ['Pilihan Ganda', 'Hasil dari 3/4 + 1/2 adalah …', ['5/4', '4/6', '3/8', '1/4'], 0, '5/4', 'Samakan penyebut: 3/4 + 2/4 = 5/4.'],
            ['Pilihan Ganda', 'Nilai x yang memenuhi 2x + 5 = 13 adalah …', ['3', '4', '5', '6'], 1, '4', '2x = 13 − 5 = 8, sehingga x = 4.'],
            ['Pilihan Ganda', 'Jika A = {1,2,3} dan B = {2,3,4}, maka A ∩ B adalah …', ['{1,2,3,4}', '{2,3}', '{1,4}', '{1,2,3}'], 1, '{2,3}', 'Irisan adalah elemen yang ada di kedua himpunan: 2 dan 3.'],
            ['Pilihan Ganda', 'Teorema Pythagoras pada segitiga siku-siku menyatakan …', ['a² + b² = c', 'a + b = c²', 'a² + b² = c²', 'a² − b² = c²'], 2, 'a² + b² = c²', 'Kuadrat sisi miring (c) = jumlah kuadrat dua sisi lainnya.'],
            ['Pilihan Ganda', 'Persamaan garis yang melewati titik (0,3) dengan gradien 2 adalah …', ['y = 2x', 'y = 3x + 2', 'y = 2x + 3', 'y = 2x − 3'], 2, 'y = 2x + 3', 'Persamaan garis: y = mx + c. Gradien m=2, konstanta c=3 (titik potong y).'],
            ['Pilihan Ganda', 'Luas trapesium dengan alas 8 cm, sisi sejajar 4 cm, dan tinggi 5 cm adalah …', ['25 cm²', '28 cm²', '30 cm²', '40 cm²'], 2, '30 cm²', 'Luas trapesium = ½ × (a₁ + a₂) × t = ½ × (8+4) × 5 = 30 cm².'],
            ['Pilihan Ganda', 'Bentuk sederhana dari 12/16 adalah …', ['1/2', '2/3', '3/4', '4/5'], 2, '3/4', '12/16 dibagi 4 = 3/4.'],
            ['Pilihan Ganda', 'Hasil dari (-3) × (-4) adalah …', ['-12', '-7', '7', '12'], 3, '12', 'Perkalian dua bilangan negatif menghasilkan bilangan positif: (-3) × (-4) = 12.'],
            ['Pilihan Ganda', 'Keliling lingkaran dengan jari-jari 7 cm (π = 22/7) adalah …', ['22 cm', '44 cm', '154 cm', '308 cm'], 1, '44 cm', 'K = 2πr = 2 × 22/7 × 7 = 44 cm.'],
            ['Pilihan Ganda', 'Volume kubus dengan panjang rusuk 5 cm adalah …', ['25 cm³', '75 cm³', '100 cm³', '125 cm³'], 3, '125 cm³', 'Volume kubus = s³ = 5³ = 125 cm³.'],
            ['Benar/Salah', 'Bilangan prima adalah bilangan yang hanya memiliki dua faktor: 1 dan dirinya sendiri.', null, null, 'Benar', 'Definisi bilangan prima memang tepat: faktornya hanya 1 dan bilangan itu sendiri.'],
            ['Benar/Salah', 'Perbandingan 3:6 senilai dengan perbandingan 1:3.', null, null, 'Salah', '3:6 disederhanakan menjadi 1:2, bukan 1:3.'],
            ['Benar/Salah', 'Diagram batang digunakan untuk menyajikan data statistik dalam bentuk batang-batang tegak.', null, null, 'Benar', 'Diagram batang adalah salah satu cara menyajikan data statistik menggunakan batang tegak atau mendatar.'],
            ['Benar/Salah', 'Jumlah sudut dalam segitiga adalah 180 derajat.', null, null, 'Benar', 'Teorema sudut segitiga: jumlah ketiga sudutnya selalu 180°.'],
            ['Benar/Salah', 'Bilangan 1 termasuk bilangan prima.', null, null, 'Salah', 'Bilangan 1 bukan prima karena hanya memiliki satu faktor (dirinya sendiri), bukan dua.'],
            ['Isian Singkat', 'Luas persegi dengan sisi 7 cm adalah … cm².', null, null, '49', 'Luas persegi = sisi × sisi = 7 × 7 = 49 cm².'],
            ['Isian Singkat', 'FPB dari 24 dan 36 adalah …', null, null, '12', 'FPB dari 24 dan 36: faktorisasi 24 = 2³×3, 36 = 2²×3². FPB = 2²×3 = 12.'],
            ['Isian Singkat', 'Nilai dari 2³ + 3² adalah …', null, null, '17', '2³ = 8 dan 3² = 9. Hasil: 8 + 9 = 17.'],
            ['Isian Singkat', 'KPK dari 4 dan 6 adalah …', null, null, '12', 'KPK dari 4 dan 6: 4=2², 6=2×3. KPK = 2²×3 = 12.'],
            ['Isian Singkat', 'Luas lingkaran dengan jari-jari 7 cm (π = 22/7) adalah … cm².', null, null, '154', 'L = πr² = 22/7 × 7² = 22/7 × 49 = 154 cm².'],
            ['Esai Pendek', 'Jelaskan langkah-langkah menentukan KPK dari dua bilangan menggunakan faktorisasi prima!', null, null, '1. Faktorkan setiap bilangan ke bentuk prima. 2. Pilih semua faktor prima dengan pangkat tertinggi. 3. Kalikan hasilnya.', 'Jawaban mencakup: pengertian KPK, 3 langkah faktorisasi prima, dan contoh perhitungan.'],
            ['Esai Pendek', 'Jelaskan perbedaan antara himpunan irisan (∩) dan himpunan gabungan (∪) beserta contohnya!', null, null, '∩ (irisan): elemen yang ada di kedua himpunan. ∪ (gabungan): semua elemen dari kedua himpunan. Contoh: A={1,2,3}, B={2,3,4} → A∩B={2,3}, A∪B={1,2,3,4}.', 'Jawaban memuat definisi, simbol, dan contoh konkret keduanya.'],
        ],

        'IPA (Sains)' => [
            ['Pilihan Ganda', 'Proses pembuatan makanan pada tumbuhan dengan bantuan cahaya matahari disebut …', ['Respirasi', 'Fotosintesis', 'Transpirasi', 'Fermentasi'], 1, 'Fotosintesis', 'Fotosintesis mengubah CO₂ + H₂O → glukosa + O₂ menggunakan energi cahaya matahari.'],
            ['Pilihan Ganda', 'Planet yang paling dekat dengan Matahari dalam tata surya adalah …', ['Venus', 'Bumi', 'Merkurius', 'Mars'], 2, 'Merkurius', 'Merkurius adalah planet pertama, paling dekat dengan Matahari dalam urutan tata surya.'],
            ['Pilihan Ganda', 'Organel sel yang berfungsi sebagai pusat kendali aktivitas sel adalah …', ['Mitokondria', 'Ribosom', 'Nukleus', 'Vakuola'], 2, 'Nukleus', 'Nukleus (inti sel) mengandung DNA dan mengatur semua aktivitas sel.'],
            ['Pilihan Ganda', 'Hubungan antara ikan badut dan anemon laut yang saling menguntungkan disebut …', ['Parasitisme', 'Komensalisme', 'Mutualisme', 'Predasi'], 2, 'Mutualisme', 'Mutualisme adalah simbiosis yang menguntungkan kedua pihak.'],
            ['Pilihan Ganda', 'Benda yang dapat mengubah energi listrik menjadi energi cahaya adalah …', ['Generator', 'Dinamo', 'Lampu', 'Transformator'], 2, 'Lampu', 'Lampu adalah konverter energi listrik → cahaya (dan sebagian panas).'],
            ['Pilihan Ganda', 'Proses perubahan wujud dari gas menjadi cair disebut …', ['Menguap', 'Mencair', 'Mengembun', 'Menyublim'], 2, 'Mengembun', 'Mengembun (kondensasi) adalah perubahan wujud gas → cair, terjadi ketika gas didinginkan.'],
            ['Pilihan Ganda', 'Sistem pencernaan manusia yang berfungsi menyerap sari-sari makanan adalah …', ['Lambung', 'Usus halus', 'Usus besar', 'Hati'], 1, 'Usus halus', 'Usus halus (jejunum dan ileum) adalah tempat penyerapan nutrisi utama.'],
            ['Pilihan Ganda', 'Zat yang dapat mempercepat reaksi kimia tanpa ikut bereaksi disebut …', ['Reaktan', 'Produk', 'Katalis', 'Pelarut'], 2, 'Katalis', 'Katalis menurunkan energi aktivasi sehingga reaksi berlangsung lebih cepat.'],
            ['Pilihan Ganda', 'Lapisan atmosfer tempat terjadinya cuaca dan iklim adalah …', ['Stratosfer', 'Mesosfer', 'Troposfer', 'Termosfer'], 2, 'Troposfer', 'Troposfer adalah lapisan atmosfer paling bawah (0-12 km) tempat semua fenomena cuaca terjadi.'],
            ['Pilihan Ganda', 'Fungsi utama tulang rusuk pada tubuh manusia adalah …', ['Tempat melekat otot kaki', 'Melindungi jantung dan paru-paru', 'Membentuk rongga perut', 'Menyangga kepala'], 1, 'Melindungi jantung dan paru-paru', 'Tulang rusuk membentuk sangkar dada yang melindungi organ vital jantung dan paru-paru.'],
            ['Benar/Salah', 'Fotosintesis menghasilkan oksigen (O₂) sebagai produk sampingan.', null, null, 'Benar', 'Persamaan fotosintesis: 6CO₂ + 6H₂O → C₆H₁₂O₆ + 6O₂. O₂ adalah produk sampingan.'],
            ['Benar/Salah', 'Matahari termasuk dalam kategori planet dalam tata surya kita.', null, null, 'Salah', 'Matahari adalah bintang (pusat tata surya), bukan planet.'],
            ['Benar/Salah', 'Sel hewan tidak memiliki dinding sel, sedangkan sel tumbuhan memiliki dinding sel.', null, null, 'Benar', 'Dinding sel (cell wall) hanya dimiliki oleh sel tumbuhan, memberikan bentuk kaku dan perlindungan.'],
            ['Benar/Salah', 'Air mendidih pada suhu 100°C di tekanan 1 atm (standar).', null, null, 'Benar', 'Titik didih air pada tekanan atmosfer standar (1 atm) adalah 100°C.'],
            ['Benar/Salah', 'Virus termasuk dalam kelompok makhluk hidup karena dapat berkembang biak.', null, null, 'Salah', 'Virus bukan makhluk hidup sejati — tidak memiliki sel, tidak bisa bereproduksi sendiri tanpa sel inang.'],
            ['Isian Singkat', 'Satuan dasar kehidupan yang menyusun semua makhluk hidup disebut …', null, null, 'Sel', 'Sel adalah unit struktural dan fungsional terkecil dari makhluk hidup.'],
            ['Isian Singkat', 'Alat optik yang menggunakan dua lensa untuk mengamati benda sangat kecil disebut …', null, null, 'Mikroskop', 'Mikroskop menggunakan lensa objektif dan lensa okuler untuk memperbesar benda yang sangat kecil.'],
            ['Isian Singkat', 'Proses pelepasan energi dari glukosa di dalam sel disebut …', null, null, 'Respirasi sel', 'Respirasi sel: C₆H₁₂O₆ + 6O₂ → 6CO₂ + 6H₂O + energi (ATP).'],
            ['Isian Singkat', 'Zat hijau daun yang berperan dalam fotosintesis disebut …', null, null, 'Klorofil', 'Klorofil adalah pigmen hijau dalam kloroplas yang menyerap energi cahaya untuk fotosintesis.'],
            ['Isian Singkat', 'Lapisan terluar bumi yang terdiri dari lempeng-lempeng tektonik disebut …', null, null, 'Litosfer', 'Litosfer adalah lapisan kerak bumi yang terbagi menjadi lempeng tektonik.'],
            ['Esai Pendek', 'Jelaskan perbedaan antara rantai makanan dan jaring-jaring makanan dalam suatu ekosistem!', null, null, '1. Rantai makanan: aliran energi satu arah dari produsen ke konsumen. 2. Jaring makanan: gabungan beberapa rantai yang saling berkaitan. 3. Jaring makanan lebih kompleks dan stabil.', 'Jawaban memuat definisi, perbedaan, dan contoh keduanya.'],
            ['Esai Pendek', 'Uraikan proses terjadinya gerhana matahari total dan bedakan dengan gerhana matahari sebagian!', null, null, 'Total: umbra Bulan jatuh ke Bumi → Matahari tertutup penuh. Sebagian: penumbra Bulan → Matahari tertutup sebagian. Posisi Bumi-Bulan-Matahari sejajar lurus untuk total.', 'Jawaban harus menyebutkan posisi ketiga benda langit dan jenis bayangan.'],
        ],

        'IPS' => [
            ['Pilihan Ganda', 'Indonesia terletak di antara dua samudra, yaitu …', ['Atlantik dan Hindia', 'Pasifik dan Atlantik', 'Hindia dan Pasifik', 'Arktik dan Pasifik'], 2, 'Hindia dan Pasifik', 'Indonesia diapit Samudra Hindia (barat-selatan) dan Samudra Pasifik (timur-utara).'],
            ['Pilihan Ganda', 'Revolusi Industri pertama kali terjadi di negara …', ['Amerika Serikat', 'Prancis', 'Inggris', 'Jerman'], 2, 'Inggris', 'Revolusi Industri dimulai di Inggris abad ke-18 dengan penemuan mesin uap oleh James Watt.'],
            ['Pilihan Ganda', 'Kegiatan ekonomi yang menyalurkan barang dari produsen ke konsumen disebut …', ['Produksi', 'Konsumsi', 'Distribusi', 'Investasi'], 2, 'Distribusi', 'Distribusi adalah kegiatan menyebarkan hasil produksi kepada konsumen.'],
            ['Pilihan Ganda', 'Lembaga yang bertugas mencetak dan mengedarkan uang rupiah di Indonesia adalah …', ['OJK', 'Kementerian Keuangan', 'Bank Indonesia', 'BPK'], 2, 'Bank Indonesia', 'Bank Indonesia adalah bank sentral yang berwenang mencetak dan mengedarkan uang rupiah.'],
            ['Pilihan Ganda', 'Perpindahan penduduk dari desa ke kota untuk mencari pekerjaan disebut …', ['Transmigrasi', 'Emigrasi', 'Urbanisasi', 'Imigrasi'], 2, 'Urbanisasi', 'Urbanisasi adalah migrasi penduduk dari pedesaan ke perkotaan.'],
            ['Pilihan Ganda', 'Sistem pemerintahan Indonesia berdasarkan UUD 1945 adalah …', ['Monarki', 'Oligarki', 'Republik Demokrasi', 'Aristokrasi'], 2, 'Republik Demokrasi', 'Indonesia adalah negara republik yang menganut sistem demokrasi berdasarkan Pancasila dan UUD 1945.'],
            ['Pilihan Ganda', 'Benua yang memiliki luas terbesar di dunia adalah …', ['Amerika', 'Afrika', 'Asia', 'Australia'], 2, 'Asia', 'Asia adalah benua terluas di dunia dengan luas sekitar 44,6 juta km².'],
            ['Pilihan Ganda', 'Organisasi kerjasama negara-negara Asia Tenggara disebut …', ['APEC', 'ASEAN', 'OPEC', 'G20'], 1, 'ASEAN', 'ASEAN (Association of Southeast Asian Nations) didirikan 8 Agustus 1967 di Bangkok.'],
            ['Pilihan Ganda', 'Proklamasi kemerdekaan Indonesia dikumandangkan pada tanggal …', ['17 Agustus 1945', '18 Agustus 1945', '1 Juni 1945', '28 Oktober 1928'], 0, '17 Agustus 1945', 'Proklamasi kemerdekaan Indonesia dibacakan Soekarno-Hatta pada 17 Agustus 1945 pukul 10.00 WIB.'],
            ['Pilihan Ganda', 'Pelaut Portugis yang pertama kali menemukan jalur laut ke Maluku (Kepulauan Rempah) adalah …', ['Vasco da Gama', 'Alfonso de Albuquerque', 'Ferdinand Magellan', 'Bartolomeu Dias'], 1, 'Alfonso de Albuquerque', 'Alfonso de Albuquerque menaklukkan Malaka (1511) dan membuka jalur ke Maluku untuk perdagangan rempah.'],
            ['Benar/Salah', 'Indonesia memiliki iklim tropis karena terletak di sekitar garis khatulistiwa.', null, null, 'Benar', 'Posisi Indonesia di khatulistiwa menyebabkan iklim tropis dengan suhu tinggi dan curah hujan merata.'],
            ['Benar/Salah', 'Globalisasi hanya membawa dampak positif bagi masyarakat Indonesia.', null, null, 'Salah', 'Globalisasi membawa dampak positif (kemajuan teknologi) maupun negatif (ancaman budaya lokal).'],
            ['Benar/Salah', 'Pulau Jawa adalah pulau terbesar di Indonesia.', null, null, 'Salah', 'Pulau terbesar di Indonesia adalah Papua (Kalimantan urutan 2). Jawa adalah yang terpadat penduduknya.'],
            ['Benar/Salah', 'ASEAN didirikan pada tahun 1967 oleh 5 negara pendiri.', null, null, 'Benar', '5 pendiri ASEAN: Indonesia, Malaysia, Filipina, Singapura, Thailand — ditandatangani Deklarasi Bangkok 1967.'],
            ['Benar/Salah', 'Benua Australia sekaligus merupakan negara dengan nama yang sama.', null, null, 'Benar', 'Australia adalah satu-satunya negara yang menempati satu benua penuh.'],
            ['Isian Singkat', 'Perpindahan penduduk dari desa ke kota disebut …', null, null, 'Urbanisasi', 'Urbanisasi terjadi karena daya tarik kota (lapangan kerja, fasilitas) yang lebih besar dari desa.'],
            ['Isian Singkat', 'Nama lembaga PBB yang menangani masalah kesehatan dunia adalah …', null, null, 'WHO', 'WHO (World Health Organization) adalah badan PBB yang mengkoordinasi kesehatan internasional.'],
            ['Isian Singkat', 'Ibu kota negara Filipina adalah …', null, null, 'Manila', 'Manila adalah ibu kota dan kota terbesar di Filipina, terletak di Pulau Luzon.'],
            ['Isian Singkat', 'Sistem ekonomi yang memberikan kebebasan penuh kepada individu untuk berusaha disebut …', null, null, 'Ekonomi liberal / kapitalis', 'Sistem ekonomi liberal memberi kebebasan kepada individu/swasta untuk menguasai faktor produksi.'],
            ['Isian Singkat', 'Badan dunia yang bertugas menjaga perdamaian internasional adalah …', null, null, 'PBB (Perserikatan Bangsa-Bangsa)', 'PBB atau UN (United Nations) didirikan 24 Oktober 1945 untuk menjaga perdamaian dan keamanan dunia.'],
            ['Esai Pendek', 'Jelaskan dampak positif dan negatif globalisasi terhadap kehidupan masyarakat Indonesia!', null, null, 'Positif: kemajuan teknologi, akses informasi, peluang ekspor. Negatif: ancaman budaya lokal, kesenjangan ekonomi, ketergantungan produk asing.', 'Mencakup minimal 2 dampak positif dan 2 dampak negatif beserta contoh nyata.'],
            ['Esai Pendek', 'Mengapa letak geografis Indonesia sangat strategis dalam perdagangan internasional?', null, null, '1. Berada di jalur perdagangan dunia (ALKI). 2. Diapit dua samudra besar. 3. Diapit dua benua (Asia-Australia). 4. Kaya sumber daya alam ekspor.', 'Jawaban memuat minimal 3 alasan dengan penjelasan logis.'],
        ],

        'Bahasa Indonesia' => [
            ['Pilihan Ganda', 'Teks yang berisi langkah-langkah melakukan sesuatu secara urut disebut teks …', ['Deskripsi', 'Narasi', 'Prosedur', 'Eksposisi'], 2, 'Prosedur', 'Teks prosedur berisi cara melakukan sesuatu melalui langkah-langkah berurutan.'],
            ['Pilihan Ganda', 'Pantun adalah puisi rakyat yang bersajak …', ['a-b-a-b', 'a-a-b-b', 'a-b-b-a', 'a-a-a-a'], 0, 'a-b-a-b', 'Pantun bersajak a-b-a-b: baris 1 bersajak dengan 3, baris 2 dengan 4.'],
            ['Pilihan Ganda', 'Unsur intrinsik cerpen yang berkaitan dengan tempat, waktu, dan suasana disebut …', ['Tema', 'Alur', 'Latar', 'Amanat'], 2, 'Latar', 'Latar (setting) mencakup latar tempat, waktu, dan suasana dalam cerita.'],
            ['Pilihan Ganda', 'Majas yang membandingkan dua hal berbeda menggunakan kata "seperti" atau "bagai" disebut majas …', ['Metafora', 'Personifikasi', 'Simile', 'Hiperbola'], 2, 'Simile', 'Simile (perbandingan langsung) menggunakan kata pembanding eksplisit: seperti, bagai, laksana.'],
            ['Pilihan Ganda', 'Bagian teks eksposisi yang menyatakan pendapat atau gagasan utama penulis disebut …', ['Argumentasi', 'Tesis', 'Penegasan ulang', 'Isu'], 1, 'Tesis', 'Tesis adalah bagian pembuka teks eksposisi yang memuat pernyataan atau pendapat utama penulis.'],
            ['Pilihan Ganda', 'Kata "berlari" merupakan contoh kata kerja berimbuhan …', ['ber-', 'me-', 'di-', 'ter-'], 0, 'ber-', 'Kata "berlari" terbentuk dari prefiks ber- + kata dasar "lari".'],
            ['Pilihan Ganda', 'Kalimat yang menggunakan kata hubung "karena" atau "sehingga" adalah kalimat …', ['Tunggal', 'Majemuk setara', 'Majemuk bertingkat', 'Pasif'], 2, 'Majemuk bertingkat', 'Kata hubung "karena/sehingga" menunjukkan hubungan sebab-akibat dalam kalimat majemuk bertingkat.'],
            ['Pilihan Ganda', 'Jenis paragraf yang kalimat utamanya terletak di awal paragraf disebut …', ['Induktif', 'Deduktif', 'Campuran', 'Ineratif'], 1, 'Deduktif', 'Paragraf deduktif: kalimat utama di awal, diikuti kalimat penjelas.'],
            ['Pilihan Ganda', 'Surat yang ditulis atas nama lembaga atau instansi resmi disebut …', ['Surat pribadi', 'Surat niaga', 'Surat dinas', 'Surat elektronik'], 2, 'Surat dinas', 'Surat dinas adalah surat resmi yang dikeluarkan oleh instansi/lembaga pemerintah atau swasta.'],
            ['Pilihan Ganda', 'Puisi yang tidak terikat oleh rima, baris, dan bait disebut …', ['Pantun', 'Syair', 'Gurindam', 'Puisi bebas'], 3, 'Puisi bebas', 'Puisi bebas tidak terikat oleh aturan baku seperti jumlah baris, rima, atau irama tertentu.'],
            ['Benar/Salah', 'Teks eksposisi bertujuan meyakinkan pembaca agar mengikuti pendapat penulis.', null, null, 'Salah', 'Teks eksposisi bertujuan menjelaskan/memaparkan informasi. Yang meyakinkan adalah teks persuasi.'],
            ['Benar/Salah', 'Dalam pantun, dua baris pertama adalah sampiran dan dua baris terakhir adalah isi.', null, null, 'Benar', 'Struktur pantun: baris 1-2 = sampiran (tidak mengandung makna pokok), baris 3-4 = isi.'],
            ['Benar/Salah', 'Syair bersajak a-a-b-b dan seluruh baris merupakan isi.', null, null, 'Salah', 'Syair bersajak a-a-a-a (bukan a-a-b-b) dan seluruh barisnya adalah isi (tidak ada sampiran).'],
            ['Benar/Salah', 'Paragraf induktif adalah paragraf yang kalimat utamanya terletak di akhir paragraf.', null, null, 'Benar', 'Paragraf induktif dimulai dengan kalimat penjelas dan diakhiri dengan kalimat utama/kesimpulan.'],
            ['Benar/Salah', 'Antonim dari kata "siang" adalah "malam".', null, null, 'Benar', 'Antonim adalah kata yang berlawanan makna. Siang ↔ malam adalah pasangan antonim yang tepat.'],
            ['Isian Singkat', 'Bagian teks prosedur yang berisi perlengkapan sebelum memulai langkah disebut …', null, null, 'Alat dan bahan', 'Teks prosedur: judul → tujuan → alat dan bahan → langkah-langkah → penutup.'],
            ['Isian Singkat', 'Puisi rakyat yang terdiri dari 2 baris bersajak a-a berisi hubungan sebab-akibat disebut …', null, null, 'Gurindam', 'Gurindam terdiri dari 2 baris: baris 1 sebab/syarat, baris 2 akibat/jawaban. Contoh karya Raja Ali Haji.'],
            ['Isian Singkat', 'Kalimat yang memiliki dua klausa: induk kalimat dan anak kalimat disebut kalimat majemuk …', null, null, 'Bertingkat', 'Kalimat majemuk bertingkat memiliki klausa utama (induk) dan klausa bawahan (anak kalimat).'],
            ['Isian Singkat', 'Kata yang bermakna sama atau mirip disebut …', null, null, 'Sinonim', 'Sinonim adalah kata yang memiliki makna sama atau hampir sama, contoh: cantik = indah = elok.'],
            ['Isian Singkat', 'Bagian akhir teks eksposisi yang berisi penegasan kembali pendapat penulis disebut …', null, null, 'Penegasan ulang', 'Struktur teks eksposisi: tesis → argumentasi → penegasan ulang (restatement).'],
            ['Esai Pendek', 'Jelaskan perbedaan antara pantun, syair, dan gurindam sebagai bentuk puisi rakyat!', null, null, '1. Pantun: 4 baris, a-b-a-b, ada sampiran dan isi. 2. Syair: 4 baris, a-a-a-a, semua baris isi. 3. Gurindam: 2 baris, a-a, hubungan sebab-akibat.', 'Jawaban memuat ciri khas (jumlah baris, sajak, isi) ketiga jenis puisi rakyat.'],
            ['Esai Pendek', 'Apa yang dimaksud dengan unsur ekstrinsik dalam karya sastra? Sebutkan 3 contohnya!', null, null, 'Unsur ekstrinsik: faktor luar yang memengaruhi lahirnya karya sastra. Contoh: latar belakang pengarang, kondisi sosial-budaya saat karya dibuat, nilai-nilai masyarakat.', 'Jawaban memuat definisi dan minimal 3 contoh unsur ekstrinsik.'],
        ],

        'Bahasa Inggris' => [
            ['Pilihan Ganda', 'The correct sentence using Simple Present Tense is …', ['She go to school every day', 'She goes to school every day', 'She going to school every day', 'She went to school every day'], 1, 'She goes to school every day', 'Third person singular (she/he/it) + verb + -s/-es in Simple Present Tense.'],
            ['Pilihan Ganda', 'A text that describes characteristics of a specific person, place, or thing is called …', ['Narrative text', 'Descriptive text', 'Procedure text', 'Recount text'], 1, 'Descriptive text', 'Descriptive text aims to describe a particular subject in detail using sense impressions.'],
            ['Pilihan Ganda', 'The correct response to "How are you?" is …', ['I am fine, thank you', 'I am 12 years old', 'My name is Andi', 'I live in Jakarta'], 0, 'I am fine, thank you', '"How are you?" asks about your current condition/state.'],
            ['Pilihan Ganda', 'The adjective form of the noun "beauty" is …', ['beautifully', 'beautify', 'beautiful', 'beauties'], 2, 'beautiful', 'Suffix -ful converts a noun to adjective: beauty → beautiful.'],
            ['Pilihan Ganda', 'Which sentence uses Simple Past Tense correctly?', ['I go to the market yesterday', 'I goes to the market yesterday', 'I went to the market yesterday', 'I going to the market yesterday'], 2, 'I went to the market yesterday', '"Went" is the past form of "go". Simple Past Tense uses V2 (past form of verb).'],
            ['Pilihan Ganda', 'In a narrative text, the part that introduces the setting and characters is called …', ['Complication', 'Resolution', 'Orientation', 'Coda'], 2, 'Orientation', 'Narrative structure: Orientation (intro) → Complication (problem) → Resolution (solution).'],
            ['Pilihan Ganda', 'The plural form of "child" is …', ['childs', 'childes', 'children', 'childrens'], 2, 'children', '"Child" is an irregular noun. Its plural form is "children".'],
            ['Pilihan Ganda', 'Which word is an antonym of "happy"?', ['Glad', 'Joyful', 'Sad', 'Cheerful'], 2, 'Sad', 'Antonym means opposite in meaning. The opposite of happy is sad.'],
            ['Pilihan Ganda', '"She ___ a book right now." The correct verb form is …', ['read', 'reads', 'is reading', 'has read'], 2, 'is reading', 'Present Continuous Tense (am/is/are + V-ing) is used for actions happening right now.'],
            ['Pilihan Ganda', 'The expression "Could you please help me?" is used to express …', ['Obligation', 'Prohibition', 'Polite request', 'Certainty'], 2, 'Polite request', '"Could you please…" is a polite way to make a request.'],
            ['Benar/Salah', 'In a narrative text, the "complication" section introduces a problem the characters face.', null, null, 'Benar', 'Complication is the rising conflict or problem in a narrative that drives the story forward.'],
            ['Benar/Salah', 'The sentence "Yesterday, I go to the market" is grammatically correct.', null, null, 'Salah', 'Should use past tense: "Yesterday, I went to the market." (go → went).'],
            ['Benar/Salah', 'Recount text uses Simple Present Tense to retell past events.', null, null, 'Salah', 'Recount text uses Simple Past Tense because it retells events that have already happened.'],
            ['Benar/Salah', 'The word "beautiful" is an adjective.', null, null, 'Benar', '"Beautiful" describes a noun (e.g., a beautiful flower), so it is an adjective.'],
            ['Benar/Salah', '"They" is a singular pronoun.', null, null, 'Salah', '"They" is a plural pronoun referring to more than one person or thing.'],
            ['Isian Singkat', 'The past tense form of the verb "buy" is …', null, null, 'bought', '"Buy" is an irregular verb. Its V2 (past tense) form is "bought".'],
            ['Isian Singkat', 'A text that retells past events in chronological order is called … text.', null, null, 'Recount', 'Recount text retells personal experiences or events in the order they happened.'],
            ['Isian Singkat', 'The comparative form of the adjective "good" is …', null, null, 'better', '"Good" is an irregular adjective: good → better → best.'],
            ['Isian Singkat', 'The opposite of "expensive" is …', null, null, 'cheap / inexpensive', 'The antonym of expensive (mahal) is cheap or inexpensive (murah).'],
            ['Isian Singkat', 'The past tense of "go" is …', null, null, 'went', '"Go" is irregular: go (V1) → went (V2) → gone (V3).'],
            ['Esai Pendek', 'Explain the differences between Descriptive Text and Recount Text in terms of purpose and language features!', null, null, '1. Purpose: Descriptive = describe a thing; Recount = retell past events. 2. Tense: Descriptive = Simple Present; Recount = Simple Past. 3. Structure: Descriptive (Identification + Description); Recount (Orientation + Events + Reorientation).', 'Answer must cover purpose, tense, and text structure of both.'],
            ['Esai Pendek', 'Write a short self-introduction paragraph in English covering your name, age, school, and hobby!', null, null, 'My name is [Name]. I am [age] years old. I study at [school] in grade [grade]. My hobby is [hobby] because [reason].', 'Assess: present tense accuracy, completeness of required info (name, age, school, hobby).'],
        ],

        'PKn / PPKn' => [
            ['Pilihan Ganda', 'Pancasila sebagai dasar negara Indonesia disahkan oleh …', ['DPR', 'PPKI', 'BPUPKI', 'MPR'], 1, 'PPKI', 'Pancasila disahkan PPKI pada 18 Agustus 1945, sehari setelah proklamasi kemerdekaan.'],
            ['Pilihan Ganda', 'Hak mendapatkan pendidikan yang layak merupakan contoh hak …', ['Pribadi', 'Politik', 'Ekonomi', 'Sosial dan budaya'], 3, 'Sosial dan budaya', 'Hak atas pendidikan termasuk hak sosial dan budaya yang dijamin negara dalam UUD 1945.'],
            ['Pilihan Ganda', 'UUD 1945 telah diamandemen sebanyak … kali.', ['2', '3', '4', '5'], 2, '4', 'UUD 1945 diamandemen 4 kali oleh MPR: 1999, 2000, 2001, dan 2002.'],
            ['Pilihan Ganda', 'Semboyan "Bhinneka Tunggal Ika" berarti …', ['Satu nusa satu bangsa', 'Berbeda-beda tetapi tetap satu', 'Bersatu kita teguh', 'Maju bersama rakyat'], 1, 'Berbeda-beda tetapi tetap satu', 'Bhinneka Tunggal Ika (Sansekerta) = berbeda-beda namun tetap satu. Semboyan persatuan Indonesia.'],
            ['Pilihan Ganda', 'Lembaga negara yang bertugas membuat undang-undang di Indonesia adalah …', ['BPK', 'MA', 'DPR', 'KPK'], 2, 'DPR', 'DPR memiliki fungsi legislasi (membuat UU), anggaran, dan pengawasan terhadap pemerintah.'],
            ['Pilihan Ganda', 'Sila ke-3 Pancasila berbunyi …', ['Ketuhanan Yang Maha Esa', 'Kemanusiaan yang Adil dan Beradab', 'Persatuan Indonesia', 'Keadilan Sosial bagi Seluruh Rakyat Indonesia'], 2, 'Persatuan Indonesia', '5 sila Pancasila: 1. Ketuhanan, 2. Kemanusiaan, 3. Persatuan, 4. Kerakyatan, 5. Keadilan.'],
            ['Pilihan Ganda', 'Hak untuk memilih dan dipilih dalam pemilu termasuk hak …', ['Ekonomi', 'Sosial', 'Politik', 'Hukum'], 2, 'Politik', 'Hak pilih dalam pemilu adalah hak politik warga negara yang dijamin UUD 1945.'],
            ['Pilihan Ganda', 'Lembaga yang bertugas mengawasi keuangan negara Indonesia adalah …', ['DPR', 'MA', 'BPK', 'KPK'], 2, 'BPK', 'BPK (Badan Pemeriksa Keuangan) bertugas memeriksa pengelolaan keuangan negara.'],
            ['Pilihan Ganda', 'Sikap yang mencerminkan pengamalan sila ke-1 Pancasila adalah …', ['Gotong royong', 'Menghormati pemeluk agama lain', 'Mengutamakan kepentingan bangsa', 'Menjunjung persamaan hak'], 1, 'Menghormati pemeluk agama lain', 'Sila ke-1 (Ketuhanan) → toleransi dan menghormati keyakinan agama lain.'],
            ['Pilihan Ganda', 'Negara Kesatuan Republik Indonesia terbagi menjadi … provinsi (per 2022).', ['32', '34', '37', '38'], 3, '38', 'Sejak 2022, Indonesia memiliki 38 provinsi dengan penambahan beberapa provinsi baru di Papua.'],
            ['Benar/Salah', 'Setiap warga negara Indonesia berhak memperoleh perlindungan hukum yang sama.', null, null, 'Benar', 'Pasal 27 ayat 1 UUD 1945: semua warga negara bersamaan kedudukannya di dalam hukum.'],
            ['Benar/Salah', 'Sila pertama Pancasila berbunyi "Kemanusiaan yang Adil dan Beradab".', null, null, 'Salah', 'Sila pertama adalah "Ketuhanan Yang Maha Esa". "Kemanusiaan yang Adil dan Beradab" adalah sila kedua.'],
            ['Benar/Salah', 'Dalam sistem demokrasi, rakyat memegang kekuasaan tertinggi dalam negara.', null, null, 'Benar', 'Demokrasi berasal dari demos (rakyat) + kratos (kekuasaan). Rakyat adalah sumber kekuasaan.'],
            ['Benar/Salah', 'Indonesia menganut sistem pemerintahan parlementer seperti Inggris.', null, null, 'Salah', 'Indonesia menganut sistem presidensial — presiden adalah kepala negara sekaligus kepala pemerintahan.'],
            ['Benar/Salah', 'HAM (Hak Asasi Manusia) bersifat universal dan berlaku untuk semua orang.', null, null, 'Benar', 'HAM bersifat universal, inalienable (tidak dapat dicabut), dan inherent (melekat sejak lahir).'],
            ['Isian Singkat', 'Nilai dasar yang terkandung dalam sila ke-3 Pancasila adalah nilai …', null, null, 'Persatuan', 'Sila ke-3 "Persatuan Indonesia" mengandung nilai persatuan dan kesatuan bangsa.'],
            ['Isian Singkat', 'Negara Indonesia berbentuk republik dengan sistem pemerintahan …', null, null, 'Presidensial', 'Indonesia menganut sistem presidensial di mana presiden adalah kepala negara sekaligus kepala pemerintahan.'],
            ['Isian Singkat', 'Tanggal berapa Pancasila ditetapkan sebagai dasar negara Indonesia?', null, null, '18 Agustus 1945', 'PPKI mengesahkan UUD 1945 beserta Pancasila sebagai dasar negara pada 18 Agustus 1945.'],
            ['Isian Singkat', 'Lembaga legislatif di Indonesia yang terdiri dari DPR dan DPD disebut …', null, null, 'MPR', 'MPR (Majelis Permusyawaratan Rakyat) terdiri dari anggota DPR dan DPD.'],
            ['Isian Singkat', 'Hak yang melekat pada diri manusia sejak lahir dan tidak dapat dicabut disebut …', null, null, 'Hak Asasi Manusia (HAM)', 'HAM adalah hak dasar yang dimiliki setiap manusia sejak lahir, tidak bisa dicabut oleh siapapun.'],
            ['Esai Pendek', 'Jelaskan makna Bhinneka Tunggal Ika dalam kehidupan berbangsa dan bernegara Indonesia!', null, null, '1. Artinya: berbeda-beda tetapi tetap satu. 2. Mencerminkan keberagaman suku, agama, bahasa, budaya. 3. Menjadi dasar toleransi dan persatuan. 4. Kekuatan Indonesia dalam keberagaman.', 'Jawaban mencakup arti, makna filosofis, dan penerapan dalam kehidupan nyata.'],
            ['Esai Pendek', 'Sebutkan dan jelaskan hak dan kewajiban warga negara di bidang pendidikan menurut UUD 1945!', null, null, 'Hak: mendapat pendidikan layak (Pasal 31 ayat 1), mengembangkan ilmu. Kewajiban: mengikuti wajib belajar 12 tahun (Pasal 31 ayat 2), menghargai guru, menjaga fasilitas sekolah.', 'Jawaban memuat minimal 2 hak dan 2 kewajiban dengan dasar hukumnya.'],
        ],

        'Seni Budaya' => [
            ['Pilihan Ganda', 'Batik yang dibuat menggunakan canting dan malam (lilin batik) disebut batik …', ['Printing', 'Cap', 'Tulis', 'Jumputan'], 2, 'Tulis', 'Batik tulis dibuat manual menggunakan canting untuk menuangkan malam pada kain, menghasilkan karya unik.'],
            ['Pilihan Ganda', 'Tari Saman adalah tarian tradisional dari provinsi …', ['Jawa Tengah', 'Bali', 'Aceh', 'Sulawesi Selatan'], 2, 'Aceh', 'Tari Saman berasal dari Suku Gayo, Aceh, dan telah diakui UNESCO sebagai warisan budaya tak benda.'],
            ['Pilihan Ganda', 'Alat musik gamelan dari perunggu yang dipukul dan menjadi penanda akhir frase adalah …', ['Kendang', 'Rebab', 'Gong', 'Suling'], 2, 'Gong', 'Gong adalah alat musik pukul perunggu dalam gamelan yang berfungsi sebagai penanda/penutup frase melodi.'],
            ['Pilihan Ganda', 'Unsur seni rupa yang berkaitan dengan nilai gelap-terang pada objek gambar disebut …', ['Garis', 'Warna', 'Tekstur', 'Nada (Value)'], 3, 'Nada (Value)', 'Value/nada adalah perbedaan gelap-terang yang memberikan kesan tiga dimensi pada karya seni rupa.'],
            ['Pilihan Ganda', 'Pencampuran warna merah dan kuning menghasilkan warna …', ['Ungu', 'Hijau', 'Jingga', 'Coklat'], 2, 'Jingga', 'Merah + kuning = jingga (oranye). Ini adalah campuran warna primer menghasilkan warna sekunder.'],
            ['Pilihan Ganda', 'Seni pertunjukan yang memadukan gerak, musik, dan cerita disebut …', ['Pantomim', 'Tari', 'Teater', 'Akrobat'], 2, 'Teater', 'Teater adalah seni pertunjukan yang mengintegrasikan gerak/akting, dialog, musik, dan tata panggung.'],
            ['Pilihan Ganda', 'Teknik menggambar dengan membuat titik-titik kecil untuk membentuk gambar disebut …', ['Arsir', 'Pointilis', 'Blok', 'Aquarel'], 1, 'Pointilis', 'Teknik pointilis menggunakan titik-titik kecil yang disusun untuk menciptakan gambar atau gradasi warna.'],
            ['Pilihan Ganda', 'Alat musik yang dimainkan dengan cara dipetik adalah …', ['Suling', 'Gendang', 'Gitar', 'Terompet'], 2, 'Gitar', 'Gitar dimainkan dengan cara memetik atau menggenjreng senar.'],
            ['Pilihan Ganda', 'Tari Kecak berasal dari daerah …', ['Jawa Tengah', 'Bali', 'Sumatera', 'Kalimantan'], 1, 'Bali', 'Tari Kecak adalah tari sakral Bali yang diiringi suara "cak" dari kelompok penari pria.'],
            ['Pilihan Ganda', 'Warna yang dihasilkan dari campuran warna primer disebut warna …', ['Primer', 'Sekunder', 'Tersier', 'Netral'], 1, 'Sekunder', 'Warna sekunder dihasilkan dari campuran dua warna primer: merah+kuning=jingga, kuning+biru=hijau, merah+biru=ungu.'],
            ['Benar/Salah', 'Tari Kecak berasal dari Bali dan menampilkan gerak kelompok pria dengan vokal "cak".', null, null, 'Benar', 'Tari Kecak adalah tari sakral Bali ditarikan kelompok pria dengan suara "cak" sebagai iringan.'],
            ['Benar/Salah', 'Warna merah dan biru jika dicampur menghasilkan warna hijau.', null, null, 'Salah', 'Merah + biru = ungu (violet). Hijau dihasilkan dari biru + kuning.'],
            ['Benar/Salah', 'Batik cap dibuat menggunakan stempel tembaga bermotif sehingga lebih cepat dari batik tulis.', null, null, 'Benar', 'Batik cap menggunakan cap/stempel dari tembaga sehingga proses lebih cepat dan motif lebih seragam.'],
            ['Benar/Salah', 'Gamelan adalah alat musik tradisional yang berasal dari Jawa dan Bali.', null, null, 'Benar', 'Gamelan adalah ansambel musik tradisional Jawa dan Bali yang terdiri dari berbagai instrumen perkusi.'],
            ['Benar/Salah', 'Seni patung termasuk dalam kategori seni rupa tiga dimensi.', null, null, 'Benar', 'Seni patung memiliki tiga dimensi: panjang, lebar, dan tinggi — berbeda dengan seni lukis (2D).'],
            ['Isian Singkat', 'Tiga warna primer dalam seni rupa adalah …', null, null, 'Merah, kuning, biru', 'Warna primer: merah, kuning, biru — tidak dapat dibuat dari campuran warna lain.'],
            ['Isian Singkat', 'Seni membuat benda dari tanah liat yang dibakar disebut seni …', null, null, 'Keramik', 'Keramik adalah seni membentuk dan membakar tanah liat menjadi benda pakai atau hias.'],
            ['Isian Singkat', 'Tari Pendet dan Tari Legong adalah tari tradisional yang berasal dari daerah …', null, null, 'Bali', 'Tari Pendet dan Tari Legong adalah tari klasik Bali yang masih dilestarikan hingga kini.'],
            ['Isian Singkat', 'Cabang seni yang mengekspresikan keindahan melalui suara/bunyi disebut seni …', null, null, 'Musik', 'Seni musik adalah cabang seni yang menggunakan suara/bunyi sebagai media ekspresi artistik.'],
            ['Isian Singkat', 'Teknik menggambar menggunakan garis-garis sejajar atau bersilang untuk mengisi bidang disebut …', null, null, 'Arsir', 'Teknik arsir menggunakan garis-garis berulang untuk memberikan kesan gelap-terang pada gambar.'],
            ['Esai Pendek', 'Jelaskan perbedaan antara batik tulis, batik cap, dan batik printing!', null, null, '1. Tulis: canting + malam manual, unik, mahal, lama. 2. Cap: stempel tembaga, lebih cepat, motif berulang. 3. Printing: cetak mesin, paling murah dan cepat, bukan batik sejati.', 'Jawaban memuat proses, ciri khas, dan perbandingan harga/waktu ketiganya.'],
            ['Esai Pendek', 'Mengapa seni dan budaya daerah perlu dilestarikan? Sebutkan cara-cara pelestariannya!', null, null, 'Alasan: identitas bangsa, warisan leluhur, nilai edukasi, daya tarik wisata. Cara: diajarkan di sekolah, festival budaya, dokumentasi digital, sanggar seni, promosi pariwisata.', 'Jawaban mencakup minimal 2 alasan dan 3 cara konkret pelestarian.'],
        ],

        'PJOK' => [
            ['Pilihan Ganda', 'Kemampuan otot melakukan kontraksi berulang tanpa kelelahan dalam waktu lama disebut …', ['Kelincahan', 'Kecepatan', 'Daya tahan otot', 'Kelenturan'], 2, 'Daya tahan otot', 'Daya tahan otot (muscular endurance) diperlukan untuk aktivitas fisik berkelanjutan.'],
            ['Pilihan Ganda', 'Teknik serangan dalam bola voli dengan memukul bola keras ke lapangan lawan disebut …', ['Servis', 'Passing', 'Smash', 'Block'], 2, 'Smash', 'Smash adalah teknik menyerang dengan memukul bola sekeras mungkin ke lapangan lawan.'],
            ['Pilihan Ganda', 'Gaya renang yang menggunakan gerakan tangan bergantian memutar di atas air disebut gaya …', ['Dada', 'Punggung', 'Bebas (crawl)', 'Kupu-kupu'], 2, 'Bebas (crawl)', 'Gaya bebas/crawl: lengan bergantian di atas air, kaki flutter kick, wajah menghadap bawah.'],
            ['Pilihan Ganda', 'Dalam permainan sepak bola, penjaga gawang boleh menggunakan tangan di area …', ['Seluruh lapangan', 'Setengah lapangan sendiri', 'Kotak penalti (area gawang)', 'Garis tengah lapangan'], 2, 'Kotak penalti (area gawang)', 'Kiper hanya boleh memegang bola di dalam kotak penalti. Di luarnya berlaku aturan pemain biasa.'],
            ['Pilihan Ganda', 'Nomor atletik lari yang menempuh jarak 100 meter termasuk kategori lari …', ['Jarak menengah', 'Jarak jauh', 'Sprint (jarak pendek)', 'Estafet'], 2, 'Sprint (jarak pendek)', 'Sprint adalah lari jarak pendek (60-400m) yang membutuhkan kecepatan maksimal.'],
            ['Pilihan Ganda', 'Seni bela diri asli Indonesia yang telah diakui UNESCO adalah …', ['Karate', 'Taekwondo', 'Pencak Silat', 'Judo'], 2, 'Pencak Silat', 'Pencak Silat adalah seni bela diri tradisional Indonesia, diakui UNESCO sebagai warisan budaya tak benda pada 2019.'],
            ['Pilihan Ganda', 'Jumlah pemain dalam satu tim bola basket adalah …', ['5 orang', '6 orang', '7 orang', '11 orang'], 0, '5 orang', 'Bola basket dimainkan 5 lawan 5 di lapangan, ditambah pemain cadangan di bench.'],
            ['Pilihan Ganda', 'Teknik dasar bola voli yang digunakan untuk menerima servis lawan adalah …', ['Smash', 'Block', 'Passing bawah', 'Set'], 2, 'Passing bawah', 'Passing bawah (underhand pass) adalah teknik menerima bola rendah menggunakan dua lengan sejajar.'],
            ['Pilihan Ganda', 'Cabang olahraga atletik yang mengkombinasikan lari dan lemparan adalah …', ['Tolak peluru', 'Lompat jauh', 'Lari estafet', 'Lempar lembing'], 3, 'Lempar lembing', 'Lempar lembing menggabungkan awalan lari dengan gerakan melempar lembing sejauh mungkin.'],
            ['Pilihan Ganda', 'Induk organisasi sepak bola dunia adalah …', ['IOC', 'FIFA', 'FIBA', 'IAAF'], 1, 'FIFA', 'FIFA (Fédération Internationale de Football Association) adalah federasi sepak bola internasional.'],
            ['Benar/Salah', 'Pemanasan (warming up) sebelum olahraga bertujuan mengurangi risiko cedera otot.', null, null, 'Benar', 'Pemanasan meningkatkan suhu tubuh dan aliran darah ke otot, membuat otot lebih elastis dan siap beraktivitas.'],
            ['Benar/Salah', 'Dalam bola voli, satu tim boleh menyentuh bola lebih dari 3 kali secara berturut-turut.', null, null, 'Salah', 'Peraturan voli: satu tim hanya boleh menyentuh bola maksimal 3 kali sebelum melewati net.'],
            ['Benar/Salah', 'Renang gaya dada menggunakan gerakan kaki seperti katak (frog kick).', null, null, 'Benar', 'Gaya dada menggunakan gerakan kaki seperti tendangan katak (breaststroke kick) yang simetris.'],
            ['Benar/Salah', 'Lari maraton menempuh jarak 42,195 km.', null, null, 'Benar', 'Jarak resmi lari maraton internasional adalah 42,195 km (42 km 195 meter).'],
            ['Benar/Salah', 'Dalam permainan badminton, kok dianggap masuk jika menyentuh garis batas lapangan.', null, null, 'Benar', 'Garis adalah bagian dari lapangan — kok yang menyentuh garis dianggap masuk (in).'],
            ['Isian Singkat', 'Komponen kebugaran jasmani yang mengukur kemampuan bergerak dengan cepat dan mengubah arah disebut …', null, null, 'Kelincahan (agility)', 'Kelincahan adalah kemampuan mengubah posisi atau arah gerakan tubuh dengan cepat dan tepat.'],
            ['Isian Singkat', 'Jarak lintasan lari sprint standar internasional yang paling umum adalah … meter.', null, null, '100', 'Lari 100 meter adalah nomor sprint paling bergengsi dalam atletik, membutuhkan kecepatan maksimal.'],
            ['Isian Singkat', 'Latihan fisik yang dilakukan secara teratur, terukur, dan berkelanjutan untuk meningkatkan kesehatan tubuh disebut …', null, null, 'Olahraga', 'Olahraga yang baik harus FITT: Frequency (frekuensi), Intensity (intensitas), Time (waktu), Type (jenis).'],
            ['Isian Singkat', 'Teknik melempar bola basket ke keranjang dari jarak dekat dengan satu tangan disebut …', null, null, 'Lay-up', 'Lay-up adalah teknik menembak bola basket dengan melangkah dua kali lalu memasukkan bola ke ring.'],
            ['Isian Singkat', 'Aktivitas fisik ringan yang dilakukan setelah olahraga untuk menormalkan tubuh disebut …', null, null, 'Pendinginan (cooling down)', 'Pendinginan dilakukan setelah olahraga untuk menurunkan detak jantung dan mencegah nyeri otot.'],
            ['Esai Pendek', 'Sebutkan dan jelaskan minimal 4 komponen kebugaran jasmani yang penting bagi siswa SMP!', null, null, '1. Daya tahan kardiovaskular: kemampuan jantung-paru. 2. Kekuatan otot: menahan beban. 3. Kelenturan: fleksibilitas sendi. 4. Kecepatan: bergerak cepat. 5. Kelincahan: mengubah arah cepat.', 'Jawaban mencakup minimal 4 komponen dengan penjelasan fungsinya.'],
            ['Esai Pendek', 'Jelaskan teknik dasar passing bawah yang benar dalam permainan bola voli!', null, null, '1. Kaki selebar bahu, lutut ditekuk. 2. Tangan: jari digenggam, lengan lurus sejajar. 3. Kontak bola pada pergelangan tangan bawah. 4. Gerakkan lengan ke atas-depan untuk mengarahkan bola.', 'Jawaban memuat: posisi awal, cara memegang tangan, titik kontak bola, dan arah gerakan.'],
        ],

        'Prakarya' => [
            ['Pilihan Ganda', 'Bahan alam keras yang biasa digunakan untuk membuat patung dan ukiran adalah …', ['Bambu', 'Rotan', 'Kayu', 'Daun pandan'], 2, 'Kayu', 'Kayu adalah bahan alam keras yang populer untuk kerajinan ukiran, patung, dan perabotan.'],
            ['Pilihan Ganda', 'Proses mengolah bahan limbah menjadi produk baru yang bernilai guna disebut …', ['Reduce', 'Reuse', 'Recycle', 'Refuse'], 2, 'Recycle', 'Recycle (daur ulang) adalah proses mengolah limbah menjadi produk baru yang bermanfaat.'],
            ['Pilihan Ganda', 'Sistem bertanam menggunakan air bernutrisi tanpa media tanah disebut …', ['Tumpang sari', 'Hidroponik', 'Aeroponik', 'Vertikultur'], 1, 'Hidroponik', 'Hidroponik: teknik bertanam dengan air diperkaya nutrisi tanpa tanah, efisien dan dapat dilakukan di rumah.'],
            ['Pilihan Ganda', 'Kelompok pangan biji-bijian seperti beras, jagung, dan gandum disebut …', ['Hortikultura', 'Serealia', 'Umbi-umbian', 'Leguminosa'], 1, 'Serealia', 'Serealia adalah pangan nabati dari keluarga rumput-rumputan: padi, jagung, gandum, sorgum.'],
            ['Pilihan Ganda', 'Teknik menyambung dua helai kain menggunakan benang dan jarum disebut …', ['Menganyam', 'Menenun', 'Menjahit', 'Merenda'], 2, 'Menjahit', 'Menjahit adalah keterampilan dasar tekstil menggunakan jarum dan benang untuk menyatukan kain.'],
            ['Pilihan Ganda', 'Bahan limbah organik yang dapat dijadikan pupuk kompos adalah …', ['Plastik', 'Kaleng', 'Daun kering dan sisa makanan', 'Kaca'], 2, 'Daun kering dan sisa makanan', 'Limbah organik (daun, sisa makanan, kotoran hewan) dapat diurai menjadi pupuk kompos alami.'],
            ['Pilihan Ganda', 'Teknik pembuatan kerajinan dengan menganyam pita atau serat disebut …', ['Ukir', 'Anyam', 'Cetak', 'Tempa'], 1, 'Anyam', 'Teknik anyam adalah menyilangkan bahan serat (bambu, rotan, pandan) membentuk pola tertentu.'],
            ['Pilihan Ganda', 'Produk olahan susu yang dibuat melalui proses fermentasi menggunakan bakteri adalah …', ['Mentega', 'Keju', 'Susu UHT', 'Susu bubuk'], 1, 'Keju', 'Keju dibuat dari susu yang difermentasi oleh bakteri asam laktat, kemudian dipadatkan dan dimatangkan.'],
            ['Pilihan Ganda', 'Alat yang digunakan untuk mengukur panjang kain saat membuat pola adalah …', ['Gunting', 'Meteran pita', 'Jarum pentul', 'Rader'], 1, 'Meteran pita', 'Meteran pita (pita ukur) fleksibel digunakan untuk mengukur dimensi tubuh dan kain.'],
            ['Pilihan Ganda', 'Tanaman yang tumbuh di dalam air dan biasa dibudidayakan sebagai ikan hias adalah …', ['Kangkung', 'Eceng gondok', 'Teratai', 'Pakis'], 2, 'Teratai', 'Teratai (Nelumbo nucifera) adalah tanaman air yang populer sebagai tanaman hias kolam.'],
            ['Benar/Salah', 'Kerajinan dari bahan limbah anorganik dapat membantu mengurangi masalah pencemaran lingkungan.', null, null, 'Benar', 'Mengolah limbah anorganik (plastik, kaleng, kaca) menjadi kerajinan mengurangi volume sampah.'],
            ['Benar/Salah', 'Semua jenis tanaman sayuran harus ditanam langsung di tanah dan tidak bisa dalam pot.', null, null, 'Salah', 'Bayam, kangkung, tomat, cabai, dan banyak sayuran lain bisa ditanam dalam pot atau polybag.'],
            ['Benar/Salah', 'Tempe dibuat dari kedelai yang difermentasi menggunakan jamur Rhizopus oligosporus.', null, null, 'Benar', 'Tempe adalah produk fermentasi kedelai menggunakan jamur Rhizopus sp. (ragi tempe), khas Indonesia.'],
            ['Benar/Salah', 'Bahan limbah anorganik seperti plastik dan kaca tidak dapat terurai secara alami.', null, null, 'Benar', 'Limbah anorganik bersifat non-biodegradable — tidak dapat diurai oleh mikroorganisme secara alami.'],
            ['Benar/Salah', 'Teknik batik dapat diterapkan pada media selain kain, seperti kayu dan kertas.', null, null, 'Benar', 'Teknik batik (penggunaan malam/wax resist) dapat diterapkan pada berbagai media seperti kayu, kertas, dan keramik.'],
            ['Isian Singkat', 'Produk olahan singkong yang dibuat melalui fermentasi menggunakan ragi adalah …', null, null, 'Tape singkong', 'Tape singkong: singkong difermentasi dengan ragi (Saccharomyces cerevisiae), menghasilkan rasa manis sedikit asam.'],
            ['Isian Singkat', 'Pengolahan bahan pangan dengan cara memanaskannya di atas bara api atau oven disebut …', null, null, 'Memanggang', 'Memanggang adalah teknik memasak menggunakan panas kering (oven atau bara api) tanpa minyak atau air.'],
            ['Isian Singkat', 'Bahan alam yang fleksibel dan sering digunakan untuk membuat anyaman, kursi, dan keranjang adalah …', null, null, 'Rotan', 'Rotan adalah tanaman merambat yang batangnya kuat dan fleksibel, ideal untuk kerajinan anyaman.'],
            ['Isian Singkat', 'Prinsip pengelolaan sampah yang bertujuan mengurangi penggunaan barang adalah …', null, null, 'Reduce', 'Reduce = mengurangi pemakaian barang yang dapat menimbulkan sampah, contoh: membawa tas belanja sendiri.'],
            ['Isian Singkat', 'Teknik memasak dengan cara merendam bahan dalam minyak panas disebut …', null, null, 'Menggoreng', 'Menggoreng adalah teknik memasak menggunakan minyak panas sebagai media penghantar panas.'],
            ['Esai Pendek', 'Jelaskan kelebihan sistem tanam hidroponik dibandingkan tanam konvensional (di tanah)!', null, null, '1. Tidak butuh lahan luas. 2. Hemat air (efisiensi 90%). 3. Tanaman tumbuh lebih cepat. 4. Bebas hama tanah. 5. Dapat dilakukan sepanjang tahun di dalam ruangan.', 'Jawaban mencakup minimal 4 kelebihan dengan penjelasan logis.'],
            ['Esai Pendek', 'Jelaskan prinsip 3R (Reduce, Reuse, Recycle) dan berikan contoh penerapannya dalam kehidupan sehari-hari!', null, null, '1. Reduce: kurangi pemakaian. Contoh: bawa tas belanja sendiri. 2. Reuse: pakai ulang. Contoh: botol minum isi ulang. 3. Recycle: daur ulang. Contoh: koran bekas jadi tas kertas.', 'Jawaban memuat definisi dan contoh konkret masing-masing prinsip 3R.'],
        ],

        'TIK' => [
            ['Pilihan Ganda', 'Perangkat keras komputer yang berfungsi memproses data dan instruksi disebut …', ['RAM', 'Hard Disk', 'CPU (Processor)', 'Monitor'], 2, 'CPU (Processor)', 'CPU adalah "otak" komputer yang memproses semua instruksi dan data.'],
            ['Pilihan Ganda', 'Ekstensi file yang dibuat menggunakan Microsoft Word adalah …', ['.xlsx', '.pptx', '.docx', '.pdf'], 2, '.docx', 'Microsoft Word menyimpan dokumen dengan format .docx (Office 2007+) atau .doc (versi lama).'],
            ['Pilihan Ganda', 'Protokol internet yang digunakan untuk mengirim email adalah …', ['HTTP', 'FTP', 'SMTP', 'HTML'], 2, 'SMTP', 'SMTP (Simple Mail Transfer Protocol) adalah protokol standar untuk pengiriman email dari pengirim ke server.'],
            ['Pilihan Ganda', 'Informasi palsu yang disebarkan secara sengaja di media sosial disebut …', ['Hacking', 'Phishing', 'Hoaks', 'Spamming'], 2, 'Hoaks', 'Hoaks adalah berita/informasi palsu yang disebarkan untuk menyesatkan atau menimbulkan kepanikan.'],
            ['Pilihan Ganda', 'Jaringan komputer yang menghubungkan perangkat dalam area terbatas satu gedung disebut …', ['WAN', 'MAN', 'LAN', 'Internet'], 2, 'LAN', 'LAN (Local Area Network) menghubungkan perangkat dalam area kecil seperti gedung, kantor, atau sekolah.'],
            ['Pilihan Ganda', 'Shortcut keyboard untuk menyimpan dokumen di Microsoft Word adalah …', ['Ctrl+C', 'Ctrl+V', 'Ctrl+S', 'Ctrl+P'], 2, 'Ctrl+S', 'Ctrl+S (Save) untuk menyimpan. Ctrl+C=copy, Ctrl+V=paste, Ctrl+P=print.'],
            ['Pilihan Ganda', 'Fungsi utama RAM (Random Access Memory) pada komputer adalah …', ['Menyimpan data permanen', 'Memproses grafis', 'Menyimpan data sementara saat komputer aktif', 'Mengatur aliran listrik'], 2, 'Menyimpan data sementara saat komputer aktif', 'RAM adalah memori sementara yang menyimpan data program yang sedang berjalan — data hilang saat mati.'],
            ['Pilihan Ganda', 'Perangkat yang berfungsi menghubungkan komputer ke jaringan internet melalui kabel telepon adalah …', ['Router', 'Switch', 'Modem', 'Hub'], 2, 'Modem', 'Modem (modulator-demodulator) mengubah sinyal digital komputer menjadi sinyal analog untuk transmisi.'],
            ['Pilihan Ganda', 'Tindakan mencuri data pribadi dengan menyamar sebagai entitas terpercaya disebut …', ['Hacking', 'Phishing', 'Malware', 'Spyware'], 1, 'Phishing', 'Phishing adalah penipuan siber dengan menyamar sebagai entitas sah untuk mencuri data login/finansial.'],
            ['Pilihan Ganda', 'Bahasa pemrograman yang digunakan untuk membuat tampilan halaman web adalah …', ['Python', 'Java', 'HTML', 'C++'], 2, 'HTML', 'HTML (HyperText Markup Language) adalah bahasa markup standar untuk membuat struktur halaman web.'],
            ['Benar/Salah', 'Menggunakan kata sandi yang kuat dan berbeda untuk setiap akun meningkatkan keamanan data pribadi.', null, null, 'Benar', 'Password unik dan kuat mencegah peretasan massal jika salah satu akun berhasil diretas.'],
            ['Benar/Salah', 'Microsoft Excel digunakan untuk membuat presentasi (slide show).', null, null, 'Salah', 'Excel adalah aplikasi pengolah angka/spreadsheet. Untuk presentasi digunakan Microsoft PowerPoint.'],
            ['Benar/Salah', 'Internet dan World Wide Web (WWW) adalah hal yang sama persis.', null, null, 'Salah', 'Internet adalah jaringan fisik global. WWW adalah layanan berbasis internet menggunakan protokol HTTP untuk mengakses halaman web.'],
            ['Benar/Salah', 'File dengan ekstensi .exe adalah file yang dapat dijalankan (executable) di Windows.', null, null, 'Benar', 'File .exe adalah format executable Windows yang dapat langsung dijalankan sebagai program.'],
            ['Benar/Salah', 'Virus komputer dapat menyebar melalui lampiran email yang mencurigakan.', null, null, 'Benar', 'Salah satu cara penyebaran virus adalah melalui email attachment berbahaya yang dibuka pengguna.'],
            ['Isian Singkat', 'Shortcut keyboard untuk menyalin (copy) teks pada Windows adalah …', null, null, 'Ctrl + C', 'Shortcut dasar Windows: Ctrl+C (copy), Ctrl+V (paste), Ctrl+X (cut), Ctrl+Z (undo).'],
            ['Isian Singkat', 'Perangkat lunak yang berfungsi sebagai penghubung antara pengguna dan perangkat keras komputer disebut …', null, null, 'Sistem operasi', 'Sistem operasi (OS) seperti Windows, Linux, macOS adalah perangkat lunak dasar yang mengelola hardware dan software.'],
            ['Isian Singkat', 'Singkatan dari URL dalam dunia internet adalah …', null, null, 'Uniform Resource Locator', 'URL adalah alamat unik yang menunjukkan lokasi sumber daya di internet, contoh: https://www.google.com.'],
            ['Isian Singkat', 'Satuan kecepatan transfer data internet yang umum digunakan adalah …', null, null, 'Mbps (Megabit per second)', 'Mbps mengukur seberapa cepat data dapat ditransfer melalui jaringan internet.'],
            ['Isian Singkat', 'Program jahat yang dapat merusak atau mencuri data di komputer disebut …', null, null, 'Malware / virus', 'Malware (malicious software) mencakup virus, worm, trojan, spyware, dan ransomware.'],
            ['Esai Pendek', 'Jelaskan cara menjaga keamanan akun media sosial dari ancaman peretasan!', null, null, '1. Gunakan password kuat dan unik. 2. Aktifkan verifikasi dua langkah (2FA). 3. Jangan bagikan password. 4. Logout di perangkat umum. 5. Waspadai link phishing.', 'Jawaban mencakup minimal 4 langkah keamanan yang praktis dan dapat diterapkan.'],
            ['Esai Pendek', 'Apa dampak negatif penyebaran hoaks di media sosial dan bagaimana cara mencegahnya?', null, null, 'Dampak: perpecahan masyarakat, kepanikan publik, kerugian individu, merusak reputasi. Pencegahan: cek fakta sebelum share, gunakan sumber terpercaya (Kominfo, turnbackhoax.id), laporkan konten hoaks.', 'Jawaban memuat minimal 3 dampak negatif dan 3 cara pencegahan konkret.'],
        ],
    ];

    private string $apiKey;
    private string $model;

    public function __construct()
    {
        $this->apiKey = config('services.anthropic.key', '');
        $this->model = config('services.anthropic.model', 'claude-haiku-4-5-20251001');
    }

    // ── Public API ───────────────────────────────────────────────────────────

    public function generate(array $config): array
    {
        if (!empty($this->apiKey)) {
            return $this->generateWithAI($config);
        }

        Log::warning('SoalGeneratorService: ANTHROPIC_API_KEY belum diset — menggunakan template per mapel.');
        return $this->generateTemplate($config);
    }

    // ── Anthropic Claude AI ──────────────────────────────────────────────────

    private function generateWithAI(array $config): array
    {
        $attempt = 0;

        while ($attempt <= self::MAX_RETRY) {
            try {
                $text = $this->callApi($config);
                $parsed = $this->parseResponse($text, $config);

                if (!empty($parsed)) {
                    return $parsed;
                }

                Log::warning("SoalGeneratorService: parse gagal (attempt {$attempt}), retry…");
            } catch (\Throwable $e) {
                Log::error("SoalGeneratorService: API error (attempt {$attempt}): " . $e->getMessage());
            }

            $attempt++;
            if ($attempt <= self::MAX_RETRY)
                sleep(1);
        }

        Log::warning('SoalGeneratorService: semua retry gagal — fallback ke template per mapel.');
        return $this->generateTemplate($config);
    }

    private function callApi(array $config): string
    {
        $payload = [
            'model' => $this->model,
            'max_tokens' => self::MAX_TOKENS,
            'system' => $this->buildSystemPrompt(),
            'messages' => [['role' => 'user', 'content' => $this->buildUserPrompt($config)]],
        ];

        $ch = curl_init(self::API_URL);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => self::TIMEOUT,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'x-api-key: ' . $this->apiKey,
                'anthropic-version: ' . self::API_VER,
            ],
            CURLOPT_POSTFIELDS => json_encode($payload),
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlErr = curl_error($ch);
        curl_close($ch);

        if ($curlErr)
            throw new \RuntimeException("cURL error: {$curlErr}");
        if ($httpCode !== 200) {
            $errMsg = json_decode($response, true)['error']['message'] ?? $response;
            throw new \RuntimeException("Anthropic HTTP {$httpCode}: {$errMsg}");
        }

        return json_decode($response, true)['content'][0]['text'] ?? '';
    }

    // ── Prompt Engineering ───────────────────────────────────────────────────

    private function buildSystemPrompt(): string
    {
        return <<<SYSTEM
Kamu adalah generator soal ujian profesional untuk jenjang SMP di Indonesia.
Tugasmu HANYA menghasilkan soal dalam format JSON array yang valid.
JANGAN tambahkan teks pengantar, markdown, komentar, atau penjelasan apapun di luar JSON.
Balas dengan JSON array murni yang bisa langsung di-parse oleh json_decode().
SYSTEM;
    }

    private function buildUserPrompt(array $config): string
    {
        $mapel = $config['mapel'] ?? 'Pengetahuan Umum';
        $kelas = $config['kelas'] ?? 'VII (Tujuh)';
        $kurikulum = $config['kurikulum'] ?? 'Kurikulum Merdeka';
        $level = $config['level'] ?? 'Sedang';
        $jumlah = (int) ($config['jumlah'] ?? 10);
        $topik = trim($config['topik'] ?? '');
        $materi = trim($config['materi'] ?? '');
        $lang = ($config['lang'] ?? 'id') === 'en' ? 'English' : 'Bahasa Indonesia';
        $bloom = self::BLOOM[$level] ?? 'C3-C4';
        $jenisList = (array) ($config['jenis'] ?? ['Pilihan Ganda']);
        $distribusi = $this->buildDistribusiStr($jumlah, $jenisList);

        if ($materi) {
            $fokus = "Buat soal KHUSUS berdasarkan teks materi berikut. Jangan keluar dari isi teks:\n\"\"\"\n{$materi}\n\"\"\"";
        } elseif ($topik) {
            $fokus = "Buat soal yang SPESIFIK dan MENDALAM tentang topik: \"{$topik}\".\nSemua soal HARUS berkaitan langsung dengan \"{$topik}\" dalam {$mapel}.";
        } else {
            $fokus = "Buat soal representatif untuk mata pelajaran {$mapel} kelas {$kelas}.";
        }

        $formatContoh = $this->buildFormatContoh($jenisList[0] ?? 'Pilihan Ganda', $level);

        return <<<PROMPT
Buat tepat {$jumlah} soal ujian dalam {$lang}.

PARAMETER:
- Mata Pelajaran : {$mapel}
- Kelas          : {$kelas}
- Kurikulum      : {$kurikulum}
- Level Kognitif : {$bloom}
- Distribusi     : {$distribusi}

FOKUS:
{$fokus}

ATURAN WAJIB:
1. Soal HARUS spesifik dan faktual sesuai topik/mapel — JANGAN buat soal generik atau placeholder.
2. Pilihan Ganda: tulis teks opsi TANPA prefix "A.", "B.", "C.", "D.".
3. Satu jawaban benar, pengecoh harus masuk akal dan relevan.
4. Benar/Salah: pernyataan harus spesifik dan dapat diverifikasi kebenarannya.
5. Isian Singkat: kunci jawaban 1–5 kata yang presisi.
6. Esai Pendek: panduan jawaban berupa poin-poin utama yang jelas.
7. Penjelasan harus edukatif — jelaskan MENGAPA jawaban itu benar.
8. Tingkat kesulitan: {$bloom}.
9. HANYA buat soal dengan jenis: {$distribusi}. JANGAN buat jenis soal lain.

FORMAT — balas HANYA JSON array ini:
{$formatContoh}
PROMPT;
    }

    private function buildDistribusiStr(int $jumlah, array $jenisList): string
    {
        if (count($jenisList) === 1)
            return "{$jumlah} soal {$jenisList[0]}";
        $bagian = intdiv($jumlah, count($jenisList));
        $sisa = $jumlah % count($jenisList);
        $parts = [];
        foreach ($jenisList as $idx => $jenis) {
            $n = $bagian + ($idx < $sisa ? 1 : 0);
            $parts[] = "{$n} soal {$jenis}";
        }
        return implode(', ', $parts);
    }

    private function buildFormatContoh(string $jenis, string $level): string
    {
        return match ($jenis) {
            'Pilihan Ganda' => <<<JSON
[
  {
    "pertanyaan": "teks pertanyaan spesifik?",
    "jenis": "Pilihan Ganda",
    "level": "{$level}",
    "opsi": ["teks opsi pertama", "teks opsi kedua", "teks opsi ketiga", "teks opsi keempat"],
    "jawaban_idx": 0,
    "jawaban": "teks opsi yang benar",
    "penjelasan": "penjelasan mengapa jawaban ini benar"
  }
]
JSON,
            'Benar/Salah' => <<<JSON
[
  {
    "pertanyaan": "pernyataan spesifik dan faktual.",
    "jenis": "Benar/Salah",
    "level": "{$level}",
    "opsi": null,
    "jawaban_idx": null,
    "jawaban": "Benar",
    "penjelasan": "penjelasan mengapa pernyataan ini benar/salah"
  }
]
JSON,
            'Isian Singkat' => <<<JSON
[
  {
    "pertanyaan": "Sebutkan … yang dimaksud dengan …?",
    "jenis": "Isian Singkat",
    "level": "{$level}",
    "opsi": null,
    "jawaban_idx": null,
    "jawaban": "jawaban singkat 1-5 kata",
    "penjelasan": "penjelasan konsep yang ditanyakan"
  }
]
JSON,
            default => <<<JSON
[
  {
    "pertanyaan": "Jelaskan … dan berikan contohnya!",
    "jenis": "Esai Pendek",
    "level": "{$level}",
    "opsi": null,
    "jawaban_idx": null,
    "jawaban": "Poin 1: … Poin 2: … Poin 3: …",
    "penjelasan": "poin-poin yang harus ada dalam jawaban"
  }
]
JSON,
        };
    }

    // ── Parse Response ───────────────────────────────────────────────────────

    private function parseResponse(string $text, array $config): array
    {
        $text = preg_replace('/```json\s*/i', '', $text);
        $text = preg_replace('/```\s*/i', '', $text);
        $text = trim($text);
        $start = strpos($text, '[');
        $end = strrpos($text, ']');

        if ($start === false || $end === false || $end <= $start) {
            Log::warning('SoalGeneratorService: JSON array tidak ditemukan.', ['preview' => substr($text, 0, 300)]);
            return [];
        }

        $items = json_decode(substr($text, $start, $end - $start + 1), true);

        if (!is_array($items) || empty($items)) {
            Log::warning('SoalGeneratorService: JSON invalid.', ['error' => json_last_error_msg()]);
            return [];
        }

        return $this->normalizeItems($items, $config);
    }

    // ── Template Fallback ────────────────────────────────────────────────────

    private function generateTemplate(array $config): array
    {
        $mapel = $config['mapel'] ?? '';
        $topik = trim($config['topik'] ?? '');
        $jenisList = (array) ($config['jenis'] ?? ['Pilihan Ganda']);
        $jumlah = (int) ($config['jumlah'] ?? 10);
        $bank = self::TEMPLATE_BANK[$mapel] ?? null;

        if ($bank) {
            return $this->generateFromBank($bank, $jenisList, $jumlah, $config, $topik);
        }

        return $this->generateGeneric($config);
    }

    private function generateFromBank(array $bank, array $jenisList, int $jumlah, array $config, string $topik): array
    {
        // ── FIX: Filter KETAT hanya jenis yang dipilih ──────────────────────
        $filtered = array_values(array_filter($bank, fn($s) => in_array($s[0], $jenisList)));

        // Prioritaskan soal yang relevan dengan topik
        if ($topik) {
            $relevant = array_values(array_filter(
                $filtered,
                fn($s) =>
                stripos($s[1], $topik) !== false || stripos($s[5] ?? '', $topik) !== false
            ));
            if (count($relevant) >= 2) {
                $irrelevant = array_values(array_filter($filtered, fn($s) => !in_array($s, $relevant, true)));
                $filtered = array_merge($relevant, $irrelevant);
            }
        }

        shuffle($filtered);

        // ── FIX: Jika soal kurang dari jumlah yang diminta,
        //         ULANGI soal yang ada (cycle) — JANGAN tambah jenis lain ──
        if (empty($filtered)) {
            // Tidak ada soal jenis ini di bank → fallback ke generic dengan jenis yang sama
            return $this->generateGeneric($config);
        }

        $selected = [];
        $pool = $filtered;
        while (count($selected) < $jumlah) {
            if (empty($pool)) {
                shuffle($filtered);
                $pool = $filtered; // reshuffle dan ulangi
            }
            $selected[] = array_shift($pool);
        }
        $selected = array_slice($selected, 0, $jumlah);

        $items = array_map(fn($s) => [
            'jenis' => $s[0],
            'pertanyaan' => $s[1],
            'opsi' => $s[2],
            'jawaban_idx' => $s[3],
            'jawaban' => $s[4],
            'penjelasan' => $s[5],
            'level' => $config['level'] ?? 'Sedang',
        ], $selected);

        return $this->normalizeItems($items, $config);
    }

    private function generateGeneric(array $config): array
    {
        $mapel = $config['mapel'] ?? 'Mata Pelajaran';
        $topik = trim($config['topik'] ?? $mapel);
        $kelas = $config['kelas'] ?? 'VII';
        $kurikulum = $config['kurikulum'] ?? 'Kurikulum Merdeka';
        $jenisList = (array) ($config['jenis'] ?? ['Pilihan Ganda']);
        $jumlah = (int) ($config['jumlah'] ?? 10);
        $items = [];

        for ($i = 0; $i < $jumlah; $i++) {
            // FIX: distribusikan secara round-robin sesuai jenisList yang dipilih
            $jenis = $jenisList[$i % count($jenisList)];
            $item = ['jenis' => $jenis, 'level' => $config['level'] ?? 'Sedang'];

            switch ($jenis) {
                case 'Pilihan Ganda':
                    $item['pertanyaan'] = "Dalam mata pelajaran {$mapel} tentang \"{$topik}\" untuk kelas {$kelas}, pernyataan yang paling tepat adalah …";
                    $item['opsi'] = [
                        "{$topik} adalah konsep dasar dalam {$mapel}",
                        "{$topik} tidak berkaitan dengan {$mapel}",
                        "{$topik} merupakan konsep utama dalam {$mapel} sesuai {$kurikulum}",
                        "{$topik} hanya dipelajari di tingkat SMA ke atas",
                    ];
                    $item['jawaban_idx'] = 2;
                    $item['jawaban'] = $item['opsi'][2];
                    $item['penjelasan'] = "\"{$topik}\" merupakan konsep utama dalam {$mapel} kelas {$kelas} sesuai {$kurikulum}.";
                    break;

                case 'Benar/Salah':
                    $item['pertanyaan'] = "\"{$topik}\" merupakan materi yang dipelajari dalam {$mapel} kelas {$kelas} ({$kurikulum}).";
                    $item['jawaban'] = 'Benar';
                    $item['penjelasan'] = "Materi \"{$topik}\" termasuk dalam kurikulum {$mapel} kelas {$kelas}.";
                    $item['opsi'] = null;
                    $item['jawaban_idx'] = null;
                    break;

                case 'Isian Singkat':
                    $item['pertanyaan'] = "Istilah yang digunakan untuk konsep utama \"{$topik}\" dalam {$mapel} adalah …";
                    $item['jawaban'] = $topik;
                    $item['penjelasan'] = "\"{$topik}\" adalah konsep/istilah yang dipelajari dalam {$mapel} kelas {$kelas}.";
                    $item['opsi'] = null;
                    $item['jawaban_idx'] = null;
                    break;

                default: // Esai Pendek
                    $item['pertanyaan'] = "Jelaskan pengertian \"{$topik}\" dan berikan 2 contoh penerapannya dalam kehidupan sehari-hari!";
                    $item['jawaban'] = "1. Pengertian {$topik}: [definisi sesuai {$mapel}].\n2. Contoh 1: penerapan nyata pertama.\n3. Contoh 2: penerapan nyata kedua.";
                    $item['penjelasan'] = "Jawaban yang baik: definisi tepat, minimal 2 contoh konkret, keterkaitan dengan kehidupan sehari-hari.";
                    $item['opsi'] = null;
                    $item['jawaban_idx'] = null;
                    break;
            }

            $items[] = $item;
        }

        return $this->normalizeItems($items, $config);
    }

    // ── Normalize ────────────────────────────────────────────────────────────

    private function normalizeItems(array $items, array $config): array
    {
        $result = [];
        $jenisList = (array) ($config['jenis'] ?? []);
        $jumlah = (int) ($config['jumlah'] ?? count($items));
        $counter = 0;
        // FIX: gunakan base timestamp sekali + counter murni
        // sehingga SETIAP soal dijamin ID unik tanpa tabrakan
        $baseId = (int) (microtime(true) * 1000000);

        foreach ($items as $item) {
            if ($counter >= $jumlah)
                break;

            $jenis = $item['jenis'] ?? 'Pilihan Ganda';

            // Buang soal yang jenisnya tidak sesuai pilihan
            if (!empty($jenisList) && !in_array($jenis, $jenisList)) {
                continue;
            }

            $jawabanIdx = isset($item['jawaban_idx']) && $item['jawaban_idx'] !== null
                ? (int) $item['jawaban_idx']
                : null;

            // Strip prefix "A. / B. " dari opsi jika AI mengirimkannya
            $opsi = null;
            if (!empty($item['opsi']) && is_array($item['opsi'])) {
                $opsi = array_map(
                    fn($o) => preg_replace('/^[A-Da-d][.\)]\s*/u', '', trim((string) $o)),
                    array_slice($item['opsi'], 0, 4)
                );
            }

            // Normalisasi jawaban PG ke teks opsi
            $jawaban = $item['jawaban'] ?? '';
            if ($jenis === 'Pilihan Ganda' && $jawabanIdx !== null && !empty($opsi)) {
                $jawaban = $opsi[$jawabanIdx] ?? $jawaban;
            }

            $result[] = [
                // FIX: baseId + counter * 1000 — dijamin unik untuk semua soal dalam satu batch
                'id' => $baseId + ($counter * 1000),
                'pertanyaan' => trim($item['pertanyaan'] ?? ''),
                'jenis' => $jenis,
                'level' => $item['level'] ?? ($config['level'] ?? 'Sedang'),
                'opsi' => $opsi,
                'jawaban_idx' => $jawabanIdx,
                'jawaban' => $jawaban,
                'penjelasan' => trim($item['penjelasan'] ?? ''),
                'color' => self::COLOR_MAP[$jenis] ?? '#c8401a',
            ];

            $counter++;
        }

        return $result;
    }
}