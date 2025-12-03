<?php

namespace Database\Seeders;

use App\Models\anavicatrip;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;



class anavicaSeeders extends Seeder
{    public function run(): void
    {
            DB::table('anavicatrips')->insert([
        [
            'trip_id' => 1,
            'tujuan_trip' => 'GunungBromo',
            'jadwal_trip' => '2000-05-15',
            'harga_trip' => 1000000,
            'stock_trip' => 30,
            'desc_trip' => 'Bromo-Paket-1',
            'image' => 'image/bromo1.jpeg',
            'nama_trip' => 'GunungBromo',
            'fasilitas' => '1. Transportasi AC PP (sesuai dengan jumlah peserta)

                            2. BBM + Driver + E-toll

                            3. Parkir + Retribusi

                            4. Tempat Transit

                            5. Makan 1x

                            6. Air Mineral

                            7. Welcome Snack

                            8. Jeep Tour Bromo

                            9. Tiket Semua Destinasi Wisata

                            10. Pemandu Wisata / Tour Leader

                            11. P3K Standar

                            12. Bonus Dokumentasi Foto (Softfile editing share to google drive',

            'barangBawaan' => '1. Jaket tebal atau windbreaker — Udara Bromo sangat dingin, terutama saat subuh (bisa 5–10°C).

                            2. Syal atau buff & kupluk/topi hangat — Melindungi leher, kepala, dan telinga dari dingin dan angin kencang.

                            3. Sarung tangan — Supaya tangan tetap hangat saat menunggu sunrise.

                            4. Sepatu tertutup & nyaman — Lebih aman di pasir, tangga, atau jalur bebatuan (hindari sandal).

                            5. Masker atau buff — Untuk mengurangi debu pasir Bromo.

                            6. Kacamata hitam — Melindungi mata dari debu dan cahaya matahari yang silau.

                            7. Obat pribadi — Jika ada kondisi kesehatan khusus.

                            8. Kamera atau HP dengan baterai penuh — Banyak spot foto keren!.

                            9. Air minum & snack ringan — Menjaga energi selama trekking atau menunggu sunrise.

                            10. Daypack (tas kecil) — Untuk membawa barang penting agar lebih praktis.',

            'destinasi' => '1. Panoramic Sunrise Bromo

                            2. Bukit Widodaren

                            3. Savana Bromo

                            4. Bukit Teletubies

                            5. Pasir Berbisik

                            6. Pusat Oleh - Oleh',

            'rundown' => 'Hari Pertama

                            15.00 Persiapan keberangkatan menuju Bromo
                            
                            16.00 Memulai perjalanan menuju Bromo

                            Hari Kedua

                            02.00 Sampai di tempat transit

                            03.00 Perjalanan menuju Panoromic Sunrise Bromo

                            04.00 Tiba dan menikmati Panoromic Sunrise Bromo

                            06.00 Sarapan pagi (include)

                            06.30 Menuju Bukit Widodaren dan Savana Bromo

                            07.00 Wisata di Bukit Widodaren dan Savana Bromo

                            08.00 Wisata di Pasir Berbisik dan Bukit Teletubies

                            10.30 Menuju basecamp Bromo kembali

                            11.30 Bersih diri dan makan siang

                            12.00 Makan siang (exclude)

                            13.00 Menuju pusat oleh-oleh

                            14.00 Persiapan pulang menuju Yogyakarta

                            21.00 Diperkirakan sampai di Yogyakarta',

            'aturan' => 'Aturan Saat Mendaki Gunung

                        1. *Ikuti instruksi guide/petugas* dan jangan memisahkan diri dari rombongan.

                        2. *Gunakan perlengkapan yang sesuai* seperti sepatu tracking, jaket tebal, headlamp, jas hujan, dan air minum cukup.

                        3. *Pendaki wajib dalam kondisi sehat*; segera lapor jika merasa pusing, mual, atau cedera.

                        4. *Jaga kebersihan lingkungan* dengan membawa turun seluruh sampah pribadi.

                        5. *Tidak merusak alam*: jangan memetik tanaman, mematahkan ranting, atau mengganggu satwa.

                        6. *Selalu gunakan jalur resmi*, hindari membuat atau memotong jalur baru.

                        7. *Jaga etika pendakian*: tidak berisik, tidak berkata kasar, dan menghormati pendaki lain terutama di area camp.

                        8. *Utamakan keselamatan* saat melewati jalur licin atau terjal, dan bantu teman pendakian bila diperlukan.

                        9. *Barang berharga disimpan aman*, tidak membawa minuman keras, narkoba, atau barang terlarang lainnya.

                        10. *Pasang tenda di area yang ditentukan*, jaga kebersihan sekitar camp, dan matikan kompor setelah dipakai.

                        11. *Hargai aturan dokumentasi*; tidak mengambil gambar di area terlarang dan drone hanya jika diizinkan.

                        12. *Patuh pada jadwal naik & turun* sesuai waktu operasional gunung dan arahan pemandu.',

            'mepo' => 'Terminal Kampung Rambutan',

            'ulasan' => 'Sangat Bagus',
        ]
        ]);
            DB::table('anavicatrips')->insert([
        [
            'trip_id' => 2,
            'tujuan_trip' => 'GunungCikuray',
            'jadwal_trip' => '2000-05-15',
            'harga_trip' => 400000,
            'stock_trip' => 30,
            'desc_trip' => 'Cikuray-Paket-1',
            'image' => 'image/cikuray1.jpeg',
            'nama_trip' => 'GunungCikuray',
            'fasilitas' => '1. Transportasi PP titik kumpul – Basecamp Cikurai
                            
                            2. Tiket masuk & perizinan pendakian

                            3. Guide lokal berpengalaman

                            4. Porter logistik

                            5. Tenda dome + matras

                            6. Sleeping bag

                            7. Kompor + nesting + peralatan makan

                            8. Makan 3x (malam – pagi – siang)

                            9. Snack, teh/kopi hangat

                            10. Air minum

                            11. Dokumentasi foto/video

                            12. P3K standar

                            13. Briefing pendakian sebelum start',

            'barangBawaan' => '1. Daypack 25–35L

                            2. Jaket gunung / windproof

                            3. Celana tracking (nyaman & cepat kering)

                            4. Sepatu gunung/sol kuat

                            5. Headlamp

                            6. Jas hujan

                            7. Kaos cadangan 1–2

                            8. Sarung tangan & buff

                            9. Kaos kaki cadangan

                            10. Botol minum minimal 1 liter

                            11. Obat pribadi

                            12. Powerbank

                            13. Kartu identitas (KTP/Kartu pelajar)

                            14. Trekking pole

                            15. Kamera

                            16. Beanie/tutup kepala

                            17. Sandal gunung

                            18. Snack energi (coklat, roti, energen)',

            'destinasi' => '1. Puncak Cikuray',

            'rundown' => 'Hari 1

                        06.00 – Titik kumpul, briefing & absensi peserta

                        07.00 – Perjalanan menuju Basecamp Cibodas

                        09.00 – Registrasi, cek barang & persiapan

                        10.00 – Pendakian dimulai

                        13.00 – Istirahat makan siang ringan

                        15.30 – Sampai Kandang Badak (camp area)

                        16.00 – Pasang tenda & istirahat

                        17.30 – Aktivitas bebas / foto-foto / persiapan summit

                        19.00 – Makan malam

                        20.00 – Sharing, pemanasan, briefing summit

                        22.00 – Tidur
                        
                        Hari 2

                        03.00 – Summit attack menuju Puncak Cikuray

                        05.30 – Sunrise di puncak (salah satu yang terbaik di Jawa Barat)

                        07.00 – Turun kembali ke camp

                        09.00 – Sarapan & beres-beres tenda

                        10.00*m – Turun menuju basecamp

                        13.00 – Tiba basecamp & bersih diri

                        14.00 – Perjalanan kembali

                        17.00 – Trip selesai
',

            'aturan' => 'Aturan Saat Mendaki Gunung

                        1. *Ikuti instruksi guide/petugas* dan jangan memisahkan diri dari rombongan.

                        2. *Gunakan perlengkapan yang sesuai* seperti sepatu tracking, jaket tebal, headlamp, jas hujan, dan air minum cukup.

                        3. *Pendaki wajib dalam kondisi sehat*; segera lapor jika merasa pusing, mual, atau cedera.

                        4. *Jaga kebersihan lingkungan* dengan membawa turun seluruh sampah pribadi.

                        5. *Tidak merusak alam*: jangan memetik tanaman, mematahkan ranting, atau mengganggu satwa.

                        6. *Selalu gunakan jalur resmi*, hindari membuat atau memotong jalur baru.

                        7. *Jaga etika pendakian*: tidak berisik, tidak berkata kasar, dan menghormati pendaki lain terutama di area camp.

                        8. *Utamakan keselamatan* saat melewati jalur licin atau terjal, dan bantu teman pendakian bila diperlukan.

                        9. *Barang berharga disimpan aman*, tidak membawa minuman keras, narkoba, atau barang terlarang lainnya.

                        10. *Pasang tenda di area yang ditentukan*, jaga kebersihan sekitar camp, dan matikan kompor setelah dipakai.

                        11. *Hargai aturan dokumentasi*; tidak mengambil gambar di area terlarang dan drone hanya jika diizinkan.

                        12. *Patuh pada jadwal naik & turun* sesuai waktu operasional gunung dan arahan pemandu.',

            'mepo' => 'Terminal Kampung Rambutan',

            'ulasan' => 'Sangat Bagus',
        ]
        ]);
            DB::table('anavicatrips')->insert([
        [
            'trip_id' => 3,
            'tujuan_trip' => 'GunungCiremai',
            'jadwal_trip' => '2000-05-15',
            'harga_trip' => 900000,
            'stock_trip' => 30,
            'desc_trip' => 'Ciremai-Paket-1',
            'image' => 'image/ciremai1.jpeg',
            'nama_trip' => 'GunungCiremai',
            'fasilitas' => '1. Transportasi PP titik kumpul – Basecamp Ciremai
                            
                            2. Tiket masuk & perizinan pendakian

                            3. Guide lokal berpengalaman

                            4. Porter logistik

                            5. Tenda dome + matras

                            6. Sleeping bag

                            7. Kompor + nesting + peralatan makan

                            8. Makan 3x (malam – pagi – siang)

                            9. Snack, teh/kopi hangat

                            10. Air minum

                            11. Dokumentasi foto/video

                            12. P3K standar

                            13. Briefing pendakian sebelum start',

            'barangBawaan' => '1. Daypack 25–35L

                            2. Jaket gunung / windproof

                            3. Celana tracking (nyaman & cepat kering)

                            4. Sepatu gunung/sol kuat

                            5. Headlamp

                            6. Jas hujan

                            7. Kaos cadangan 1–2

                            8. Sarung tangan & buff

                            9. Kaos kaki cadangan

                            10. Botol minum minimal 1 liter

                            11. Obat pribadi

                            12. Powerbank

                            13. Kartu identitas (KTP/Kartu pelajar)

                            14. Trekking pole

                            15. Kamera

                            16. Beanie/tutup kepala

                            17. Sandal gunung

                            18. Snack energi (coklat, roti, energen)',

            'destinasi' => '1. Puncak Ciremai',

            'rundown' => 'Hari 1

                        06.00 – Titik kumpul, briefing & absensi peserta

                        07.00 – Perjalanan menuju Basecamp Cibodas

                        09.00 – Registrasi, cek barang & persiapan

                        10.00 – Pendakian dimulai

                        13.00 – Istirahat makan siang ringan

                        15.30 – Sampai Kandang Badak (camp area)

                        16.00 – Pasang tenda & istirahat

                        17.30 – Aktivitas bebas / foto-foto / persiapan summit

                        19.00 – Makan malam

                        20.00 – Sharing, pemanasan, briefing summit

                        22.00 – Tidur
                        
                        Hari 2

                        02.00–03.00 – Summit attack (tergantung jalur)

                        05.00 – Sunrise di Puncak Ciremai 3.078 mdpl

                        07.00 – Turun kembali ke camp

                        09.00 – Sarapan & beres-beres tenda

                        10.00 – Mulai turun ke basecamp

                        14.00 – Tiba basecamp & bersih diri

                        15.00 – Perjalanan kembali

                        18.00 – Trip selesai',

            'aturan' => 'Aturan Saat Mendaki Gunung

                        1. *Ikuti instruksi guide/petugas* dan jangan memisahkan diri dari rombongan.

                        2. *Gunakan perlengkapan yang sesuai* seperti sepatu tracking, jaket tebal, headlamp, jas hujan, dan air minum cukup.

                        3. *Pendaki wajib dalam kondisi sehat*; segera lapor jika merasa pusing, mual, atau cedera.

                        4. *Jaga kebersihan lingkungan* dengan membawa turun seluruh sampah pribadi.

                        5. *Tidak merusak alam*: jangan memetik tanaman, mematahkan ranting, atau mengganggu satwa.

                        6. *Selalu gunakan jalur resmi*, hindari membuat atau memotong jalur baru.

                        7. *Jaga etika pendakian*: tidak berisik, tidak berkata kasar, dan menghormati pendaki lain terutama di area camp.

                        8. *Utamakan keselamatan* saat melewati jalur licin atau terjal, dan bantu teman pendakian bila diperlukan.

                        9. *Barang berharga disimpan aman*, tidak membawa minuman keras, narkoba, atau barang terlarang lainnya.

                        10. *Pasang tenda di area yang ditentukan*, jaga kebersihan sekitar camp, dan matikan kompor setelah dipakai.

                        11. *Hargai aturan dokumentasi*; tidak mengambil gambar di area terlarang dan drone hanya jika diizinkan.

                        12. *Patuh pada jadwal naik & turun* sesuai waktu operasional gunung dan arahan pemandu.',

            'mepo' => 'Terminal Kampung Rambutan',

            'ulasan' => 'Sangat Bagus',
        ]
        ]);
            DB::table('anavicatrips')->insert([
        [
            'trip_id' => 4,
            'tujuan_trip' => 'GunungGede',
            'jadwal_trip' => '2000-05-15',
            'harga_trip' => 500000,
            'stock_trip' => 30,
            'desc_trip' => 'Gede-Paket-1',
            'image' => 'image/gede1.jpeg',
            'nama_trip' => 'GunungGede',
            'fasilitas' => '1. Transportasi PP titik kumpul – Basecamp Gede
                            
                            2. Tiket masuk & perizinan pendakian

                            3. Guide lokal berpengalaman

                            4. Porter logistik

                            5. Tenda dome + matras

                            6. Sleeping bag

                            7. Kompor + nesting + peralatan makan

                            8. Makan 3x (malam – pagi – siang)

                            9. Snack, teh/kopi hangat

                            10. Air minum

                            11. Dokumentasi foto/video

                            12. P3K standar

                            13. Briefing pendakian sebelum start',

            'barangBawaan' => '1. Daypack 25–35L

                            2. Jaket gunung / windproof

                            3. Celana tracking (nyaman & cepat kering)

                            4. Sepatu gunung/sol kuat

                            5. Headlamp

                            6. Jas hujan

                            7. Kaos cadangan 1–2

                            8. Sarung tangan & buff

                            9. Kaos kaki cadangan

                            10. Botol minum minimal 1 liter

                            11. Obat pribadi

                            12. Powerbank

                            13. Kartu identitas (KTP/Kartu pelajar)

                            14. Trekking pole

                            15. Kamera

                            16. Beanie/tutup kepala

                            17. Sandal gunung

                            18. Snack energi (coklat, roti, energen)',

            'destinasi' => '1. Puncak Gede',

            'rundown' => 'Hari 1

                        06.00 – Titik kumpul, briefing & absensi peserta

                        07.00 – Perjalanan menuju Basecamp Cibodas

                        09.00 – Registrasi, cek barang & persiapan

                        10.00 – Pendakian dimulai

                        13.00 – Istirahat makan siang ringan

                        15.30 – Sampai Kandang Badak (camp area)

                        16.00 – Pasang tenda & istirahat

                        17.30 – Aktivitas bebas / foto-foto / persiapan summit

                        19.00 – Makan malam

                        20.00 – Sharing, pemanasan, briefing summit

                        22.00 – Tidur

                        Hari 2


                        03.00 – Start summit attack ke Puncak Gede

                        05.30 – Sunrise di puncak + foto-foto

                        07.00 – Turun kembali ke camp

                        09.00 – Sarapan & bersih-bersih camp

                        10.30 – Turun menuju basecamp

                        14.00 – Bersih diri & istirahat

                        15.00 – Perjalanan kembali ke titik kumpul

                        18.00 – Trip selesai',

            'aturan' => 'Aturan Saat Mendaki Gunung

                        1. *Ikuti instruksi guide/petugas* dan jangan memisahkan diri dari rombongan.

                        2. *Gunakan perlengkapan yang sesuai* seperti sepatu tracking, jaket tebal, headlamp, jas hujan, dan air minum cukup.

                        3. *Pendaki wajib dalam kondisi sehat*; segera lapor jika merasa pusing, mual, atau cedera.

                        4. *Jaga kebersihan lingkungan* dengan membawa turun seluruh sampah pribadi.

                        5. *Tidak merusak alam*: jangan memetik tanaman, mematahkan ranting, atau mengganggu satwa.

                        6. *Selalu gunakan jalur resmi*, hindari membuat atau memotong jalur baru.

                        7. *Jaga etika pendakian*: tidak berisik, tidak berkata kasar, dan menghormati pendaki lain terutama di area camp.

                        8. *Utamakan keselamatan* saat melewati jalur licin atau terjal, dan bantu teman pendakian bila diperlukan.

                        9. *Barang berharga disimpan aman*, tidak membawa minuman keras, narkoba, atau barang terlarang lainnya.

                        10. *Pasang tenda di area yang ditentukan*, jaga kebersihan sekitar camp, dan matikan kompor setelah dipakai.

                        11. *Hargai aturan dokumentasi*; tidak mengambil gambar di area terlarang dan drone hanya jika diizinkan.

                        12. *Patuh pada jadwal naik & turun* sesuai waktu operasional gunung dan arahan pemandu.',

            'mepo' => 'Terminal Kampung Rambutan',

            'ulasan' => 'Sangat Bagus',
        ]
        ]);
            DB::table('anavicatrips')->insert([
        [
            'trip_id' => 5,
            'tujuan_trip' => 'GunungPangrango',
            'jadwal_trip' => '2000-05-15',
            'harga_trip' => 500000,
            'stock_trip' => 30,
            'desc_trip' => 'Pangrango-Paket-1',
            'image' => 'image/pangrango1.jpeg',
            'nama_trip' => 'GunungPangrango',
            'fasilitas' => '1. Transportasi PP titik kumpul – Basecamp Pangrango
                            
                            2. Tiket masuk & perizinan pendakian

                            3. Guide lokal berpengalaman

                            4. Porter logistik

                            5. Tenda dome + matras

                            6. Sleeping bag

                            7. Kompor + nesting + peralatan makan

                            8. Makan 3x (malam – pagi – siang)

                            9. Snack, teh/kopi hangat

                            10. Air minum

                            11. Dokumentasi foto/video

                            12. P3K standar

                            13. Briefing pendakian sebelum start',

            'barangBawaan' => '1. Daypack 25–35L

                            2. Jaket gunung / windproof

                            3. Celana tracking (nyaman & cepat kering)

                            4. Sepatu gunung/sol kuat

                            5. Headlamp

                            6. Jas hujan

                            7. Kaos cadangan 1–2

                            8. Sarung tangan & buff

                            9. Kaos kaki cadangan

                            10. Botol minum minimal 1 liter

                            11. Obat pribadi

                            12. Powerbank

                            13. Kartu identitas (KTP/Kartu pelajar)

                            14. Trekking pole

                            15. Kamera

                            16. Beanie/tutup kepala

                            17. Sandal gunung

                            18. Snack energi (coklat, roti, energen)',

            'destinasi' => '1. Puncak Pangrango',

            'rundown' => 'Hari 1

                        06.00 – Titik kumpul, briefing & absensi peserta

                        07.00 – Perjalanan menuju Basecamp Cibodas

                        09.00 – Registrasi, cek barang & persiapan

                        10.00 – Pendakian dimulai

                        13.00 – Istirahat makan siang ringan

                        15.30 – Sampai Kandang Badak (camp area)

                        16.00 – Pasang tenda & istirahat

                        17.30 – Aktivitas bebas / foto-foto / persiapan summit

                        19.00 – Makan malam

                        20.00 – Sharing, pemanasan, briefing summit

                        22.00 – Tidur

                        Hari 2


                        03.00 – Summit attack menuju Puncak Pangrango

                        06.00 – Sunrise & menikmati suasana Lembah Mandalawangi

                        07.30 – Turun kembali ke camp Kandang Badak

                        09.00 – Sarapan & beres-beres tenda

                        10.30 – Mulai turun ke basecamp

                        14.00 – Bersih diri & istirahat

                        15.00 – Perjalanan kembali ke titik kumpul

                        18.00 – Trip selesai',

            'aturan' => 'Aturan Saat Mendaki Gunung

                        1. *Ikuti instruksi guide/petugas* dan jangan memisahkan diri dari rombongan.

                        2. *Gunakan perlengkapan yang sesuai* seperti sepatu tracking, jaket tebal, headlamp, jas hujan, dan air minum cukup.

                        3. *Pendaki wajib dalam kondisi sehat*; segera lapor jika merasa pusing, mual, atau cedera.

                        4. *Jaga kebersihan lingkungan* dengan membawa turun seluruh sampah pribadi.

                        5. *Tidak merusak alam*: jangan memetik tanaman, mematahkan ranting, atau mengganggu satwa.

                        6. *Selalu gunakan jalur resmi*, hindari membuat atau memotong jalur baru.

                        7. *Jaga etika pendakian*: tidak berisik, tidak berkata kasar, dan menghormati pendaki lain terutama di area camp.

                        8. *Utamakan keselamatan* saat melewati jalur licin atau terjal, dan bantu teman pendakian bila diperlukan.

                        9. *Barang berharga disimpan aman*, tidak membawa minuman keras, narkoba, atau barang terlarang lainnya.

                        10. *Pasang tenda di area yang ditentukan*, jaga kebersihan sekitar camp, dan matikan kompor setelah dipakai.

                        11. *Hargai aturan dokumentasi*; tidak mengambil gambar di area terlarang dan drone hanya jika diizinkan.

                        12. *Patuh pada jadwal naik & turun* sesuai waktu operasional gunung dan arahan pemandu.',

            'mepo' => 'Terminal Kampung Rambutan',

            'ulasan' => 'Sangat Bagus',
        ]
        ]);
            DB::table('anavicatrips')->insert([
        [
            'trip_id' => 6,
            'tujuan_trip' => 'GunungPatuha',
            'jadwal_trip' => '2000-05-15',
            'harga_trip' => 600000,
            'stock_trip' => 30,
            'desc_trip' => 'Patuha-Paket-1',
            'image' => 'image/patuha1.jpeg',
            'nama_trip' => 'GunungPatuha',
            'fasilitas' => '1. Transportasi PP titik kumpul – Basecamp Patuha
                            
                            2. Tiket masuk & perizinan pendakian

                            3. Guide lokal berpengalaman

                            4. Porter logistik

                            5. Tenda dome + matras

                            6. Sleeping bag

                            7. Kompor + nesting + peralatan makan

                            8. Makan 3x (malam – pagi – siang)

                            9. Snack, teh/kopi hangat

                            10. Air minum

                            11. Dokumentasi foto/video

                            12. P3K standar

                            13. Briefing pendakian sebelum start',

            'barangBawaan' => '1. Daypack 25–35L

                            2. Jaket gunung / windproof

                            3. Celana tracking (nyaman & cepat kering)

                            4. Sepatu gunung/sol kuat

                            5. Headlamp

                            6. Jas hujan

                            7. Kaos cadangan 1–2

                            8. Sarung tangan & buff

                            9. Kaos kaki cadangan

                            10. Botol minum minimal 1 liter

                            11. Obat pribadi

                            12. Powerbank

                            13. Kartu identitas (KTP/Kartu pelajar)

                            14. Trekking pole

                            15. Kamera

                            16. Beanie/tutup kepala

                            17. Sandal gunung

                            18. Snack energi (coklat, roti, energen)',

            'destinasi' => '1. Puncak Patuha',

            'rundown' => 'Hari 1

                        06.00 – Titik kumpul, briefing & absensi peserta

                        07.00 – Perjalanan menuju Basecamp Cibodas

                        09.00 – Registrasi, cek barang & persiapan

                        10.00 – Pendakian dimulai

                        13.00 – Istirahat makan siang ringan

                        15.30 – Sampai Kandang Badak (camp area)

                        16.00 – Pasang tenda & istirahat

                        17.30 – Aktivitas bebas / foto-foto / persiapan summit

                        19.00 – Makan malam

                        20.00 – Sharing, pemanasan, briefing summit

                        22.00 – Tidur
                        
                        Hari 2

                        03.00 – Summit attack menuju Puncak Patuha

                        05.30 – Sunrise + foto-foto

                        07.00 – Turun kembali ke camp

                        09.00 – Sarapan, bersih-bersih

                        10.00 – Turun ke basecamp

                        13.00 – Sampai basecamp, bersih diri

                        14.00 – Perjalanan pulang

                        16.30 – Tiba di titik kumpul & trip selesai',

            'aturan' => 'Aturan Saat Mendaki Gunung

                        1. *Ikuti instruksi guide/petugas* dan jangan memisahkan diri dari rombongan.

                        2. *Gunakan perlengkapan yang sesuai* seperti sepatu tracking, jaket tebal, headlamp, jas hujan, dan air minum cukup.

                        3. *Pendaki wajib dalam kondisi sehat*; segera lapor jika merasa pusing, mual, atau cedera.

                        4. *Jaga kebersihan lingkungan* dengan membawa turun seluruh sampah pribadi.

                        5. *Tidak merusak alam*: jangan memetik tanaman, mematahkan ranting, atau mengganggu satwa.

                        6. *Selalu gunakan jalur resmi*, hindari membuat atau memotong jalur baru.

                        7. *Jaga etika pendakian*: tidak berisik, tidak berkata kasar, dan menghormati pendaki lain terutama di area camp.

                        8. *Utamakan keselamatan* saat melewati jalur licin atau terjal, dan bantu teman pendakian bila diperlukan.

                        9. *Barang berharga disimpan aman*, tidak membawa minuman keras, narkoba, atau barang terlarang lainnya.

                        10. *Pasang tenda di area yang ditentukan*, jaga kebersihan sekitar camp, dan matikan kompor setelah dipakai.

                        11. *Hargai aturan dokumentasi*; tidak mengambil gambar di area terlarang dan drone hanya jika diizinkan.

                        12. *Patuh pada jadwal naik & turun* sesuai waktu operasional gunung dan arahan pemandu.',

            'mepo' => 'Terminal Kampung Rambutan',

            'ulasan' => 'Sangat Bagus',
        ]
        ]);
            DB::table('anavicatrips')->insert([
        [
            'trip_id' => 7,
            'tujuan_trip' => 'GunungSalak',
            'jadwal_trip' => '2000-05-15',
            'harga_trip' => 650000,
            'stock_trip' => 30,
            'desc_trip' => 'Salak-Paket-1',
            'image' => 'image/salak1.jpeg',
            'nama_trip' => 'GunungSalak',
            'fasilitas' => '1. Transportasi PP titik kumpul – Basecamp Salak
                            
                            2. Tiket masuk & perizinan pendakian

                            3. Guide lokal berpengalaman

                            4. Porter logistik

                            5. Tenda dome + matras

                            6. Sleeping bag

                            7. Kompor + nesting + peralatan makan

                            8. Makan 3x (malam – pagi – siang)

                            9. Snack, teh/kopi hangat

                            10. Air minum

                            11. Dokumentasi foto/video

                            12. P3K standar

                            13. Briefing pendakian sebelum start',

            'barangBawaan' => '1. Daypack 25–35L

                            2. Jaket gunung / windproof

                            3. Celana tracking (nyaman & cepat kering)

                            4. Sepatu gunung/sol kuat

                            5. Headlamp

                            6. Jas hujan

                            7. Kaos cadangan 1–2

                            8. Sarung tangan & buff

                            9. Kaos kaki cadangan

                            10. Botol minum minimal 1 liter

                            11. Obat pribadi

                            12. Powerbank

                            13. Kartu identitas (KTP/Kartu pelajar)

                            14. Trekking pole

                            15. Kamera

                            16. Beanie/tutup kepala

                            17. Sandal gunung

                            18. Snack energi (coklat, roti, energen)',

            'destinasi' => '1. Puncak Patuha',

            'rundown' => 'Hari 1
                        
                        06.00 – Titik kumpul & briefing peserta

                        07.00 – Berangkat menuju Basecamp Pasir Reungit

                        09.00 – Registrasi & cek peralatan

                        10.00 – Mulai pendakian

                        13.00 – Istirahat makan siang ringan

                        15.30 – Tiba area camp (sekitar Kawah Ratu luar jalur aman)

                        16.00 – Mendirikan tenda & istirahat

                        17.30 – Sunset view / foto-foto

                        19.00 – Makan malam

                        20.00 – Sharing – briefing summit

                        22.00 – Istirahat
                        
                        Hari 2

                        03.00 – Pendakian summit menuju Puncak Salak 1 (atau Salak 2, sesuai cuaca/jalur)

                        05.30 – Sunrise di puncak & foto-foto

                        07.00 – Turun kembali ke camp

                        09.00 – Sarapan & bersih-bersih

                        10.00 – Turun menuju basecamp

                        13.00 – Sampai basecamp, bersih diri

                        14.00 – Perjalanan kembali ke titik kumpul

                        16.30 – Trip selesai',

            'aturan' => 'Aturan Saat Mendaki Gunung

                        1. *Ikuti instruksi guide/petugas* dan jangan memisahkan diri dari rombongan.

                        2. *Gunakan perlengkapan yang sesuai* seperti sepatu tracking, jaket tebal, headlamp, jas hujan, dan air minum cukup.

                        3. *Pendaki wajib dalam kondisi sehat*; segera lapor jika merasa pusing, mual, atau cedera.

                        4. *Jaga kebersihan lingkungan* dengan membawa turun seluruh sampah pribadi.

                        5. *Tidak merusak alam*: jangan memetik tanaman, mematahkan ranting, atau mengganggu satwa.

                        6. *Selalu gunakan jalur resmi*, hindari membuat atau memotong jalur baru.

                        7. *Jaga etika pendakian*: tidak berisik, tidak berkata kasar, dan menghormati pendaki lain terutama di area camp.

                        8. *Utamakan keselamatan* saat melewati jalur licin atau terjal, dan bantu teman pendakian bila diperlukan.

                        9. *Barang berharga disimpan aman*, tidak membawa minuman keras, narkoba, atau barang terlarang lainnya.

                        10. *Pasang tenda di area yang ditentukan*, jaga kebersihan sekitar camp, dan matikan kompor setelah dipakai.

                        11. *Hargai aturan dokumentasi*; tidak mengambil gambar di area terlarang dan drone hanya jika diizinkan.

                        12. *Patuh pada jadwal naik & turun* sesuai waktu operasional gunung dan arahan pemandu.',

            'mepo' => 'Terminal Kampung Rambutan',

            'ulasan' => 'Sangat Bagus',
        ]
        ]);
            DB::table('anavicatrips')->insert([
        [
            'trip_id' => 8,
            'tujuan_trip' => 'PantaiAncol',
            'jadwal_trip' => '2000-05-15',
            'harga_trip' => 300000,
            'stock_trip' => 30,
            'desc_trip' => 'Ancol-Paket-1',
            'image' => 'image/ancol1.jpeg',
            'nama_trip' => 'PantaiAncol',
            'fasilitas' => '1. Transportasi PP AC
                            
                            2. Akomodasi Homestay 1 Malam

                            3. Makan Utama 4x

                            4. Tiket Masuk Semua Destinasi

                            5. Tour Leader & Local Guide

                            6. Air Mineral & Dokumentasi',

            'barangBawaan' => '1. Pakaian Ganti (Min. 2 hari)

                            2. Peralatan Mandi

                            3. Sunscreen & Topi

                            4. Sandal/Sepatu yang Nyaman

                            5. Obat-obatan Pribadi

                            6. Uang Tunai & Kartu Identitas',

            'destinasi' => '1. Pantai Ancol',

            'rundown' => 'Hari 1
                        
                        09.00,Meeting Point & Keberangkatan

                        10.00,"Tiba di Ancol, Check-in Tiket"

                        11.00,Sea World Ancol / Ocean Dream Samudra (Pilih Salah Satu)

                        13.00,Makan Siang

                        14.30,Pantai Lagoon & Pantai Indah (Aktivitas Pantai)


                        17.30,Menikmati Sunset Pantai Ancol

                        19.30,Makan Malam

                        20.30,Check-in Akomodasi (Jika menginap di area Ancol) & Free Time

                        Hari kedua

                        07.30,Sarapan Pagi

                        09.00,Dunia Fantasi (Dufan) (Eksplorasi Wahana Utama)

                        12.30,Makan Siang

                        14.00,Pasar Seni Ancol / Ekowisata Mangrove

                        15.30,Check-out

                        16.30,Perjalanan Kembali

                        18.00,Tiba di Meeting Point & Tour Selesai',

            'aturan' => 'Aturan Saat Mengikuti trip
                        
                        1. Keselamatan dan Kesehatan (Safety & Health)

                        2. Prioritaskan Keselamatan: Selalu ikuti instruksi dari pemandu (tour leader atau guide) dan jangan melakukan tindakan ceroboh yang dapat membahayakan diri sendiri atau orang lain.

                        3. Perhatikan Kondisi Tubuh: Beri tahu pemandu jika Anda memiliki riwayat penyakit, alergi, atau merasa kurang sehat. Bawa obat-obatan pribadi yang diperlukan.

                        4. Waspada Lingkungan: Selalu perhatikan kondisi sekitar Anda, terutama di tempat yang ramai atau asing. Jaga barang bawaan pribadi Anda.

                        5.Peralatan Keamanan: Gunakan peralatan keselamatan (seperti helm, pelampung, atau sabuk pengaman) jika diwajibkan oleh kegiatan atau lokasi.

                        6. Disiplin Waktu dan Jadwal (Time Management)

                        7. Tepat Waktu: Selalu siap dan berada di lokasi pertemuan tepat waktu sesuai jadwal yang ditentukan. Keterlambatan dapat mengganggu seluruh jadwal rombongan.

                        8. Patuhi Rencana Perjalanan: Ikuti rencana perjalanan yang sudah ditetapkan. Jika ada perubahan, itu akan dikomunikasikan oleh pemandu.

                        9. Batasan Waktu di Objek Wisata: Pahami dan patuhi batas waktu kunjungan di setiap destinasi.

                        10. Etika dan Perilaku (Etiquette & Behavior)

                        11. Hormati Pemandu dan Pengemudi: Dengarkan instruksi, bersikap sopan, dan tunjukkan apresiasi atas kerja keras mereka.

                        12. Hormati Anggota Rombongan Lain: Jaga sikap, hindari perilaku yang mengganggu kenyamanan orang lain (misalnya, membuat kebisingan berlebihan), dan bersedia berbagi.

                        13. Hormati Budaya dan Adat Lokal: Pahami dan patuhi norma, adat, atau aturan berpakaian setempat, terutama saat mengunjungi tempat ibadah atau situs bersejarah.

                        14. Jaga Kebersihan: Jangan membuang sampah sembarangan. Bawa kembali sampah Anda jika tidak ada tempat sampah yang tersedia.

                        15. Perlindungan Lingkungan (Environmental Responsibility)

                        16. Jangan Merusak: Jangan mengambil atau merusak flora, fauna, atau artefak di tempat yang dikunjungi.

                        17. Jalur yang Ditentukan: Tetaplah berjalan di jalur yang sudah ditentukan, terutama saat mendaki atau mengunjungi area konservasi.

                        18. Minimalisir Jejak: Terapkan prinsip Leave No Trace (tidak meninggalkan jejak buruk).

                        19. Komunikasi dan Administrasi (Communication & Administration)

                        20. Identitas Diri: Selalu bawa kartu identitas (KTP/Paspor) dan dokumen perjalanan penting lainnya.

                        21. Kontak Darurat: Catat nomor kontak pemandu, penginapan, dan kontak darurat pribadi Anda.

                        22. Laporkan Masalah: Segera laporkan kepada pemandu jika ada masalah, kendala, atau hal-hal yang tidak terduga.',
            
            'mepo' => 'Terminal Kampung Rambutan',

            'ulasan' => 'Sangat Bagus',
        ]
        ]);
            DB::table('anavicatrips')->insert([
        [
            'trip_id' => 9,
            'tujuan_trip' => 'PantaiAnyer',
            'jadwal_trip' => '2000-05-15',
            'harga_trip' => 600000,
            'stock_trip' => 30,
            'desc_trip' => 'Anyer-Paket-1',
            'image' => 'image/anyer1.jpeg',
            'nama_trip' => 'PantaiAnyer',
            'fasilitas' => '1. Transportasi PP AC
                            
                            2. Akomodasi Homestay 1 Malam

                            3. Makan Utama 4x

                            4. Tiket Masuk Semua Destinasi

                            5. Tour Leader & Local Guide

                            6. Air Mineral & Dokumentasi',

            'barangBawaan' => '1. Pakaian Ganti (Min. 2 hari)

                            2. Peralatan Mandi

                            3. Sunscreen & Topi

                            4. Sandal/Sepatu yang Nyaman

                            5. Obat-obatan Pribadi

                            6. Uang Tunai & Kartu Identitas',

            'destinasi' => '1. Mercusuar Cikoneng
                            
                            2. Pantai Karang Bolong

                            3. Pantai Sambolo / Pasir Putih

                            4. Pusat Oleh-Oleh Khas Banten',

            'rundown' => 'Hari 1
                        
                        07.00,Meeting Point & Keberangkatan

                        10.00,Kunjungan Mercusuar Cikoneng

                        11.30,Check-in Resort/Homestay

                        12.30,Makan Siang

                        14.00,Pantai Karang Bolong / Sambolo (Aktivitas Pantai)

                        17.30,Menikmati Sunset

                        19.30,Makan Malam & Free Time

                        Hari kedua

                        07.00,Sarapan Pagi

                        08.00,Berburu Pusat Oleh-Oleh Khas Banten

                        09.30,Kawasan Pantai Marina / Pasir Putih

                        11.00,Check-out

                        12.00,Makan Siang

                        13.00,Perjalanan Kembali

                        17.00,Tiba di Meeting Point & Tour Selesai',

            'aturan' => 'Aturan Saat Mengikuti trip
                        
                        1. Keselamatan dan Kesehatan (Safety & Health)

                        2. Prioritaskan Keselamatan: Selalu ikuti instruksi dari pemandu (tour leader atau guide) dan jangan melakukan tindakan ceroboh yang dapat membahayakan diri sendiri atau orang lain.

                        3. Perhatikan Kondisi Tubuh: Beri tahu pemandu jika Anda memiliki riwayat penyakit, alergi, atau merasa kurang sehat. Bawa obat-obatan pribadi yang diperlukan.

                        4. Waspada Lingkungan: Selalu perhatikan kondisi sekitar Anda, terutama di tempat yang ramai atau asing. Jaga barang bawaan pribadi Anda.

                        5.Peralatan Keamanan: Gunakan peralatan keselamatan (seperti helm, pelampung, atau sabuk pengaman) jika diwajibkan oleh kegiatan atau lokasi.

                        6. Disiplin Waktu dan Jadwal (Time Management)

                        7. Tepat Waktu: Selalu siap dan berada di lokasi pertemuan tepat waktu sesuai jadwal yang ditentukan. Keterlambatan dapat mengganggu seluruh jadwal rombongan.

                        8. Patuhi Rencana Perjalanan: Ikuti rencana perjalanan yang sudah ditetapkan. Jika ada perubahan, itu akan dikomunikasikan oleh pemandu.

                        9. Batasan Waktu di Objek Wisata: Pahami dan patuhi batas waktu kunjungan di setiap destinasi.

                        10. Etika dan Perilaku (Etiquette & Behavior)

                        11. Hormati Pemandu dan Pengemudi: Dengarkan instruksi, bersikap sopan, dan tunjukkan apresiasi atas kerja keras mereka.

                        12. Hormati Anggota Rombongan Lain: Jaga sikap, hindari perilaku yang mengganggu kenyamanan orang lain (misalnya, membuat kebisingan berlebihan), dan bersedia berbagi.

                        13. Hormati Budaya dan Adat Lokal: Pahami dan patuhi norma, adat, atau aturan berpakaian setempat, terutama saat mengunjungi tempat ibadah atau situs bersejarah.

                        14. Jaga Kebersihan: Jangan membuang sampah sembarangan. Bawa kembali sampah Anda jika tidak ada tempat sampah yang tersedia.

                        15. Perlindungan Lingkungan (Environmental Responsibility)

                        16. Jangan Merusak: Jangan mengambil atau merusak flora, fauna, atau artefak di tempat yang dikunjungi.

                        17. Jalur yang Ditentukan: Tetaplah berjalan di jalur yang sudah ditentukan, terutama saat mendaki atau mengunjungi area konservasi.

                        18. Minimalisir Jejak: Terapkan prinsip Leave No Trace (tidak meninggalkan jejak buruk).

                        19. Komunikasi dan Administrasi (Communication & Administration)

                        20. Identitas Diri: Selalu bawa kartu identitas (KTP/Paspor) dan dokumen perjalanan penting lainnya.

                        21. Kontak Darurat: Catat nomor kontak pemandu, penginapan, dan kontak darurat pribadi Anda.

                        22. Laporkan Masalah: Segera laporkan kepada pemandu jika ada masalah, kendala, atau hal-hal yang tidak terduga.',
            
            'mepo' => 'Terminal Kampung Rambutan',

            'ulasan' => 'Sangat Bagus',
        ]
        ]);
            DB::table('anavicatrips')->insert([
        [
            'trip_id' => 10,
            'tujuan_trip' => 'PantaiKarangbolong',
            'jadwal_trip' => '2000-05-15',
            'harga_trip' => 700000,
            'stock_trip' => 30,
            'desc_trip' => 'Karangbolong-Paket-1',
            'image' => 'image/karangbolong1.jpeg',
            'nama_trip' => 'PantaiKarangbolong',
            'fasilitas' => '1. Transportasi PP AC
                            
                            2. Akomodasi Homestay 1 Malam

                            3. Makan Utama 4x

                            4. Tiket Masuk Semua Destinasi

                            5. Tour Leader & Local Guide

                            6. Air Mineral & Dokumentasi',

            'barangBawaan' => '1. Pakaian Ganti (Min. 2 hari)

                            2. Peralatan Mandi

                            3. Sunscreen & Topi

                            4. Sandal/Sepatu yang Nyaman

                            5. Obat-obatan Pribadi

                            6. Uang Tunai & Kartu Identitas',

            'destinasi' => '1. Mercusuar Cikoneng
                            
                            2. Pantai Karang Bolong

                            3. Pantai Sambolo / Pasir Putih

                            4. Pusat Oleh-Oleh Khas Banten',

            'rundown' => 'Hari 1
                        
                        07.00,Meeting Point & Keberangkatan

                        10.00,Kunjungan Mercusuar Cikoneng

                        11.30,Check-in Resort/Homestay

                        12.30,Makan Siang

                        14.00,Pantai Karang Bolong / Sambolo (Aktivitas Pantai)

                        17.30,Menikmati Sunset

                        19.30,Makan Malam & Free Time

                        Hari kedua

                        07.00,Sarapan Pagi

                        08.00,Berburu Pusat Oleh-Oleh Khas Banten

                        09.30,Kawasan Pantai Marina / Pasir Putih

                        11.00,Check-out

                        12.00,Makan Siang

                        13.00,Perjalanan Kembali

                        17.00,Tiba di Meeting Point & Tour Selesai',

            'aturan' => 'Aturan Saat Mengikuti trip
                        
                        1. Keselamatan dan Kesehatan (Safety & Health)

                        2. Prioritaskan Keselamatan: Selalu ikuti instruksi dari pemandu (tour leader atau guide) dan jangan melakukan tindakan ceroboh yang dapat membahayakan diri sendiri atau orang lain.

                        3. Perhatikan Kondisi Tubuh: Beri tahu pemandu jika Anda memiliki riwayat penyakit, alergi, atau merasa kurang sehat. Bawa obat-obatan pribadi yang diperlukan.

                        4. Waspada Lingkungan: Selalu perhatikan kondisi sekitar Anda, terutama di tempat yang ramai atau asing. Jaga barang bawaan pribadi Anda.

                        5.Peralatan Keamanan: Gunakan peralatan keselamatan (seperti helm, pelampung, atau sabuk pengaman) jika diwajibkan oleh kegiatan atau lokasi.

                        6. Disiplin Waktu dan Jadwal (Time Management)

                        7. Tepat Waktu: Selalu siap dan berada di lokasi pertemuan tepat waktu sesuai jadwal yang ditentukan. Keterlambatan dapat mengganggu seluruh jadwal rombongan.

                        8. Patuhi Rencana Perjalanan: Ikuti rencana perjalanan yang sudah ditetapkan. Jika ada perubahan, itu akan dikomunikasikan oleh pemandu.

                        9. Batasan Waktu di Objek Wisata: Pahami dan patuhi batas waktu kunjungan di setiap destinasi.

                        10. Etika dan Perilaku (Etiquette & Behavior)

                        11. Hormati Pemandu dan Pengemudi: Dengarkan instruksi, bersikap sopan, dan tunjukkan apresiasi atas kerja keras mereka.

                        12. Hormati Anggota Rombongan Lain: Jaga sikap, hindari perilaku yang mengganggu kenyamanan orang lain (misalnya, membuat kebisingan berlebihan), dan bersedia berbagi.

                        13. Hormati Budaya dan Adat Lokal: Pahami dan patuhi norma, adat, atau aturan berpakaian setempat, terutama saat mengunjungi tempat ibadah atau situs bersejarah.

                        14. Jaga Kebersihan: Jangan membuang sampah sembarangan. Bawa kembali sampah Anda jika tidak ada tempat sampah yang tersedia.

                        15. Perlindungan Lingkungan (Environmental Responsibility)

                        16. Jangan Merusak: Jangan mengambil atau merusak flora, fauna, atau artefak di tempat yang dikunjungi.

                        17. Jalur yang Ditentukan: Tetaplah berjalan di jalur yang sudah ditentukan, terutama saat mendaki atau mengunjungi area konservasi.

                        18. Minimalisir Jejak: Terapkan prinsip Leave No Trace (tidak meninggalkan jejak buruk).

                        19. Komunikasi dan Administrasi (Communication & Administration)

                        20. Identitas Diri: Selalu bawa kartu identitas (KTP/Paspor) dan dokumen perjalanan penting lainnya.

                        21. Kontak Darurat: Catat nomor kontak pemandu, penginapan, dan kontak darurat pribadi Anda.

                        22. Laporkan Masalah: Segera laporkan kepada pemandu jika ada masalah, kendala, atau hal-hal yang tidak terduga.',
            
            'mepo' => 'Terminal Kampung Rambutan',

            'ulasan' => 'Sangat Bagus',
        ]
        ]);
            DB::table('anavicatrips')->insert([
        [
            'trip_id' => 11,
            'tujuan_trip' => 'PantaiCarita',
            'jadwal_trip' => '2000-05-15',
            'harga_trip' => 500000,
            'stock_trip' => 30,
            'desc_trip' => 'Carita-Paket-1',
            'image' => 'image/carita1.jpeg',
            'nama_trip' => 'PantaiCarita',
            'fasilitas' => '1. Transportasi PP AC
                            
                            2. Akomodasi Homestay 1 Malam

                            3. Makan Utama 4x

                            4. Tiket Masuk Semua Destinasi

                            5. Tour Leader & Local Guide

                            6. Air Mineral & Dokumentasi',

            'barangBawaan' => '1. Pakaian Ganti (Min. 2 hari)

                            2. Peralatan Mandi

                            3. Sunscreen & Topi

                            4. Sandal/Sepatu yang Nyaman

                            5. Obat-obatan Pribadi

                            6. Uang Tunai & Kartu Identitas',

            'destinasi' => '1. Pantai Karangbolong
                            
                            2. Pantai Carita

                            3. Pusat Oleh-Oleh Khas Banten',

            'rundown' => 'Hari 1
                        
                        07.00,Meeting Point & Keberangkatan

                        11.30,Tiba di Carita & Makan Siang

                        13.00,Check-in Resort/Homestay

                        14.30,Pantai Carita (Aktivitas Air / Watersport)

                        17.30,Menikmati Sunset Pantai

                        19.30,Makan Malam & Free Time

                        Hari kedua

                        07.00,Sarapan Pagi

                        08.00,Kunjungan Pantai Karang Bolong

                        10.00,Pusat Oleh-Oleh Khas Banten

                        11.30,Check-out

                        12.30,Makan Siang

                        13.30,Perjalanan Kembali

                        ~18.00,Tiba di Meeting Point & Tour Selesai',

            'aturan' => 'Aturan Saat Mengikuti trip
                        
                        1. Keselamatan dan Kesehatan (Safety & Health)

                        2. Prioritaskan Keselamatan: Selalu ikuti instruksi dari pemandu (tour leader atau guide) dan jangan melakukan tindakan ceroboh yang dapat membahayakan diri sendiri atau orang lain.

                        3. Perhatikan Kondisi Tubuh: Beri tahu pemandu jika Anda memiliki riwayat penyakit, alergi, atau merasa kurang sehat. Bawa obat-obatan pribadi yang diperlukan.

                        4. Waspada Lingkungan: Selalu perhatikan kondisi sekitar Anda, terutama di tempat yang ramai atau asing. Jaga barang bawaan pribadi Anda.

                        5.Peralatan Keamanan: Gunakan peralatan keselamatan (seperti helm, pelampung, atau sabuk pengaman) jika diwajibkan oleh kegiatan atau lokasi.

                        6. Disiplin Waktu dan Jadwal (Time Management)

                        7. Tepat Waktu: Selalu siap dan berada di lokasi pertemuan tepat waktu sesuai jadwal yang ditentukan. Keterlambatan dapat mengganggu seluruh jadwal rombongan.

                        8. Patuhi Rencana Perjalanan: Ikuti rencana perjalanan yang sudah ditetapkan. Jika ada perubahan, itu akan dikomunikasikan oleh pemandu.

                        9. Batasan Waktu di Objek Wisata: Pahami dan patuhi batas waktu kunjungan di setiap destinasi.

                        10. Etika dan Perilaku (Etiquette & Behavior)

                        11. Hormati Pemandu dan Pengemudi: Dengarkan instruksi, bersikap sopan, dan tunjukkan apresiasi atas kerja keras mereka.

                        12. Hormati Anggota Rombongan Lain: Jaga sikap, hindari perilaku yang mengganggu kenyamanan orang lain (misalnya, membuat kebisingan berlebihan), dan bersedia berbagi.

                        13. Hormati Budaya dan Adat Lokal: Pahami dan patuhi norma, adat, atau aturan berpakaian setempat, terutama saat mengunjungi tempat ibadah atau situs bersejarah.

                        14. Jaga Kebersihan: Jangan membuang sampah sembarangan. Bawa kembali sampah Anda jika tidak ada tempat sampah yang tersedia.

                        15. Perlindungan Lingkungan (Environmental Responsibility)

                        16. Jangan Merusak: Jangan mengambil atau merusak flora, fauna, atau artefak di tempat yang dikunjungi.

                        17. Jalur yang Ditentukan: Tetaplah berjalan di jalur yang sudah ditentukan, terutama saat mendaki atau mengunjungi area konservasi.

                        18. Minimalisir Jejak: Terapkan prinsip Leave No Trace (tidak meninggalkan jejak buruk).

                        19. Komunikasi dan Administrasi (Communication & Administration)

                        20. Identitas Diri: Selalu bawa kartu identitas (KTP/Paspor) dan dokumen perjalanan penting lainnya.

                        21. Kontak Darurat: Catat nomor kontak pemandu, penginapan, dan kontak darurat pribadi Anda.

                        22. Laporkan Masalah: Segera laporkan kepada pemandu jika ada masalah, kendala, atau hal-hal yang tidak terduga.',
            
            'mepo' => 'Terminal Kampung Rambutan',

            'ulasan' => 'Sangat Bagus',
        ]
        ]);
            DB::table('anavicatrips')->insert([
        [
            'trip_id' => 12,
            'tujuan_trip' => 'PantaiPangandaran',
            'jadwal_trip' => '2000-05-15',
            'harga_trip' => 900000,
            'stock_trip' => 30,
            'desc_trip' => 'Pangandaran-Paket-1',
            'image' => 'image/pangandaran1.jpeg',
            'nama_trip' => 'PantaiPangandaran',
            'fasilitas' => '1. Transportasi PP AC
                            
                            2. Akomodasi Homestay 1 Malam

                            3. Makan Utama 4x

                            4. Tiket Masuk Semua Destinasi

                            5. Tour Leader & Local Guide

                            6. Air Mineral & Dokumentasi',

            'barangBawaan' => '1. Pakaian Ganti (Min. 2 hari)

                            2. Peralatan Mandi

                            3. Sunscreen & Topi

                            4. Sandal/Sepatu yang Nyaman

                            5. Obat-obatan Pribadi

                            6. Uang Tunai & Kartu Identitas',

            'destinasi' => '1. Pantai Barat Pangandaran
                            
                            2. Pantai Timur Pangandaran

                            3. Green Canyon (Cukang Taneuh)

                            4. Cagar Alam Pangandaran

                            5. Pusat Oleh-Oleh',

            'rundown' => 'Hari 1
                        
                        05.00,Meeting Point & Keberangkatan

                        13.00,Tiba di Pangandaran & Makan Siang

                        14.30,Check-in Akomodasi

                        16.00,Eksplorasi Pantai Barat Pangandaran

                        17.30,Menikmati Sunset

                        19.30,Makan Malam & Free Time

                        Hari kedua

                        05.00,Pantai Timur Pangandaran (Sunrise)

                        07.30,Sarapan Pagi

                        08.30,Green Canyon / Cagar Alam Pangandaran

                        12.30,Check-out & Makan Siang

                        14.00,Pusat Oleh-Oleh

                        15.00,Perjalanan Kembali

                        22.00,Tiba di Meeting Point & Tour Selesai
',

            'aturan' => 'Aturan Saat Mengikuti trip
                        
                        1. Keselamatan dan Kesehatan (Safety & Health)

                        2. Prioritaskan Keselamatan: Selalu ikuti instruksi dari pemandu (tour leader atau guide) dan jangan melakukan tindakan ceroboh yang dapat membahayakan diri sendiri atau orang lain.

                        3. Perhatikan Kondisi Tubuh: Beri tahu pemandu jika Anda memiliki riwayat penyakit, alergi, atau merasa kurang sehat. Bawa obat-obatan pribadi yang diperlukan.

                        4. Waspada Lingkungan: Selalu perhatikan kondisi sekitar Anda, terutama di tempat yang ramai atau asing. Jaga barang bawaan pribadi Anda.

                        5.Peralatan Keamanan: Gunakan peralatan keselamatan (seperti helm, pelampung, atau sabuk pengaman) jika diwajibkan oleh kegiatan atau lokasi.

                        6. Disiplin Waktu dan Jadwal (Time Management)

                        7. Tepat Waktu: Selalu siap dan berada di lokasi pertemuan tepat waktu sesuai jadwal yang ditentukan. Keterlambatan dapat mengganggu seluruh jadwal rombongan.

                        8. Patuhi Rencana Perjalanan: Ikuti rencana perjalanan yang sudah ditetapkan. Jika ada perubahan, itu akan dikomunikasikan oleh pemandu.

                        9. Batasan Waktu di Objek Wisata: Pahami dan patuhi batas waktu kunjungan di setiap destinasi.

                        10. Etika dan Perilaku (Etiquette & Behavior)

                        11. Hormati Pemandu dan Pengemudi: Dengarkan instruksi, bersikap sopan, dan tunjukkan apresiasi atas kerja keras mereka.

                        12. Hormati Anggota Rombongan Lain: Jaga sikap, hindari perilaku yang mengganggu kenyamanan orang lain (misalnya, membuat kebisingan berlebihan), dan bersedia berbagi.

                        13. Hormati Budaya dan Adat Lokal: Pahami dan patuhi norma, adat, atau aturan berpakaian setempat, terutama saat mengunjungi tempat ibadah atau situs bersejarah.

                        14. Jaga Kebersihan: Jangan membuang sampah sembarangan. Bawa kembali sampah Anda jika tidak ada tempat sampah yang tersedia.

                        15. Perlindungan Lingkungan (Environmental Responsibility)

                        16. Jangan Merusak: Jangan mengambil atau merusak flora, fauna, atau artefak di tempat yang dikunjungi.

                        17. Jalur yang Ditentukan: Tetaplah berjalan di jalur yang sudah ditentukan, terutama saat mendaki atau mengunjungi area konservasi.

                        18. Minimalisir Jejak: Terapkan prinsip Leave No Trace (tidak meninggalkan jejak buruk).

                        19. Komunikasi dan Administrasi (Communication & Administration)

                        20. Identitas Diri: Selalu bawa kartu identitas (KTP/Paspor) dan dokumen perjalanan penting lainnya.

                        21. Kontak Darurat: Catat nomor kontak pemandu, penginapan, dan kontak darurat pribadi Anda.

                        22. Laporkan Masalah: Segera laporkan kepada pemandu jika ada masalah, kendala, atau hal-hal yang tidak terduga.',
            
            'mepo' => 'Terminal Kampung Rambutan',

            'ulasan' => 'Sangat Bagus',
        ]
        ]);
            DB::table('anavicatrips')->insert([
        [
            'trip_id' => 13,
            'tujuan_trip' => 'PantaiSawarna',
            'jadwal_trip' => '2000-05-15',
            'harga_trip' => 750000,
            'stock_trip' => 30,
            'desc_trip' => 'Sawarna-Paket-1',
            'image' => 'image/sawarna1.jpeg',
            'nama_trip' => 'PantaiSawarna',
            'fasilitas' => '1. Transportasi PP AC
                            
                            2. Akomodasi Homestay 1 Malam

                            3. Makan Utama 4x

                            4. Tiket Masuk Semua Destinasi

                            5. Tour Leader & Local Guide

                            6. Air Mineral & Dokumentasi',

            'barangBawaan' => '1. Pakaian Ganti (Min. 2 hari)

                            2. Peralatan Mandi

                            3. Sunscreen & Topi

                            4. Sandal/Sepatu yang Nyaman

                            5. Obat-obatan Pribadi

                            6. Uang Tunai & Kartu Identitas',

            'destinasi' => '1. Pantai Tanjung Layar (Ikon Utama, Sunset)
                            
                            2. Pantai Ciantir (Pasir Putih)

                            3. Karang Taraje (Sunrise)

                            4. Goa Langir / Goa Lalay

                            5. Karang Bokor / Pantai Legon Pari ',

            'rundown' => 'Hari 1
                        
                        00.00,Meeting Point & Keberangkatan

                        08.00,Tiba di Sawarna & Check-in Homestay

                        10.00,Kunjungan Goa Langir / Goa Lalay

                        12.30,Makan Siang

                        14.00,Eksplorasi Pantai Ciantir

                        16.00,Tanjung Layar (Menikmati Sunset)

                        19.00,Makan Malam & Free Time

                        Hari kedua

                        05.00,Karang Taraje (Menikmati Sunrise)

                        07.30,Sarapan Pagi

                        09.00,Eksplorasi Karang Bokor / Legon Pari

                        11.00,Check-out & Makan Siang

                        13.00,Perjalanan Kembali

                        20.00,Tiba di Meeting Point & Tour Selesai',

            'aturan' => 'Aturan Saat Mengikuti trip
                        
                        1. Keselamatan dan Kesehatan (Safety & Health)

                        2. Prioritaskan Keselamatan: Selalu ikuti instruksi dari pemandu (tour leader atau guide) dan jangan melakukan tindakan ceroboh yang dapat membahayakan diri sendiri atau orang lain.

                        3. Perhatikan Kondisi Tubuh: Beri tahu pemandu jika Anda memiliki riwayat penyakit, alergi, atau merasa kurang sehat. Bawa obat-obatan pribadi yang diperlukan.

                        4. Waspada Lingkungan: Selalu perhatikan kondisi sekitar Anda, terutama di tempat yang ramai atau asing. Jaga barang bawaan pribadi Anda.

                        5.Peralatan Keamanan: Gunakan peralatan keselamatan (seperti helm, pelampung, atau sabuk pengaman) jika diwajibkan oleh kegiatan atau lokasi.

                        6. Disiplin Waktu dan Jadwal (Time Management)

                        7. Tepat Waktu: Selalu siap dan berada di lokasi pertemuan tepat waktu sesuai jadwal yang ditentukan. Keterlambatan dapat mengganggu seluruh jadwal rombongan.

                        8. Patuhi Rencana Perjalanan: Ikuti rencana perjalanan yang sudah ditetapkan. Jika ada perubahan, itu akan dikomunikasikan oleh pemandu.

                        9. Batasan Waktu di Objek Wisata: Pahami dan patuhi batas waktu kunjungan di setiap destinasi.

                        10. Etika dan Perilaku (Etiquette & Behavior)

                        11. Hormati Pemandu dan Pengemudi: Dengarkan instruksi, bersikap sopan, dan tunjukkan apresiasi atas kerja keras mereka.

                        12. Hormati Anggota Rombongan Lain: Jaga sikap, hindari perilaku yang mengganggu kenyamanan orang lain (misalnya, membuat kebisingan berlebihan), dan bersedia berbagi.

                        13. Hormati Budaya dan Adat Lokal: Pahami dan patuhi norma, adat, atau aturan berpakaian setempat, terutama saat mengunjungi tempat ibadah atau situs bersejarah.

                        14. Jaga Kebersihan: Jangan membuang sampah sembarangan. Bawa kembali sampah Anda jika tidak ada tempat sampah yang tersedia.

                        15. Perlindungan Lingkungan (Environmental Responsibility)

                        16. Jangan Merusak: Jangan mengambil atau merusak flora, fauna, atau artefak di tempat yang dikunjungi.

                        17. Jalur yang Ditentukan: Tetaplah berjalan di jalur yang sudah ditentukan, terutama saat mendaki atau mengunjungi area konservasi.

                        18. Minimalisir Jejak: Terapkan prinsip Leave No Trace (tidak meninggalkan jejak buruk).

                        19. Komunikasi dan Administrasi (Communication & Administration)

                        20. Identitas Diri: Selalu bawa kartu identitas (KTP/Paspor) dan dokumen perjalanan penting lainnya.

                        21. Kontak Darurat: Catat nomor kontak pemandu, penginapan, dan kontak darurat pribadi Anda.

                        22. Laporkan Masalah: Segera laporkan kepada pemandu jika ada masalah, kendala, atau hal-hal yang tidak terduga.',
            
            'mepo' => 'Terminal Kampung Rambutan',

            'ulasan' => 'Sangat Bagus',
        ]
        ]);
            DB::table('anavicatrips')->insert([
        [
            'trip_id' => 14,
            'tujuan_trip' => 'PantaiUjunggenteng',
            'jadwal_trip' => '2000-05-15',
            'harga_trip' => 800000,
            'stock_trip' => 30,
            'desc_trip' => 'Ujunggenteng-Paket-1',
            'image' => 'image/ujunggenteng1.jpeg',
            'nama_trip' => 'PantaiUjunggenteng',
            'fasilitas' => '1. Transportasi PP AC
                            
                            2. Akomodasi Homestay 1 Malam

                            3. Makan Utama 4x

                            4. Tiket Masuk Semua Destinasi

                            5. Tour Leader & Local Guide

                            6. Air Mineral & Dokumentasi',

            'barangBawaan' => '1. Pakaian Ganti (Min. 2 hari)

                            2. Peralatan Mandi

                            3. Sunscreen & Topi

                            4. Sandal/Sepatu yang Nyaman

                            5. Obat-obatan Pribadi

                            6. Uang Tunai & Kartu Identitas',

            'destinasi' => '1. Pantai Pangumbahan (Penangkaran Penyu)
                            
                            2. Pantai Cibuaya

                            3. Pantai Cipanarikan (Sunrise)

                            4. Curug Cikaso (Air Terjun)',

            'rundown' => 'Hari 1
                        
                        05.00,Meeting Point & Keberangkatan

                        12.00,Tiba di Ujung Genteng & Makan Siang

                        13.30,Check-in Homestay

                        14.30,Pantai Cibuaya & Pantai Pangumbahan

                        17.00,Menikmati Sunset

                        19.00,Makan Malam

                        20.30,Penangkaran Penyu (Menyaksikan penyu bertelur - Opsional)

                        Hari kedua

                        05.00,Menikmati Sunrise di Pantai Cipanarikan

                        07.30,Sarapan Pagi

                        09.00,Eksplorasi Curug Cikaso (Air Terjun)

                        11.30,Check-out & Makan Siang

                        13.00,Perjalanan Kembali

                        21.00,Tiba di Meeting Point & Tour Selesai',

            'aturan' => 'Aturan Saat Mengikuti trip
                        
                        1. Keselamatan dan Kesehatan (Safety & Health)

                        2. Prioritaskan Keselamatan: Selalu ikuti instruksi dari pemandu (tour leader atau guide) dan jangan melakukan tindakan ceroboh yang dapat membahayakan diri sendiri atau orang lain.

                        3. Perhatikan Kondisi Tubuh: Beri tahu pemandu jika Anda memiliki riwayat penyakit, alergi, atau merasa kurang sehat. Bawa obat-obatan pribadi yang diperlukan.

                        4. Waspada Lingkungan: Selalu perhatikan kondisi sekitar Anda, terutama di tempat yang ramai atau asing. Jaga barang bawaan pribadi Anda.

                        5.Peralatan Keamanan: Gunakan peralatan keselamatan (seperti helm, pelampung, atau sabuk pengaman) jika diwajibkan oleh kegiatan atau lokasi.

                        6. Disiplin Waktu dan Jadwal (Time Management)

                        7. Tepat Waktu: Selalu siap dan berada di lokasi pertemuan tepat waktu sesuai jadwal yang ditentukan. Keterlambatan dapat mengganggu seluruh jadwal rombongan.

                        8. Patuhi Rencana Perjalanan: Ikuti rencana perjalanan yang sudah ditetapkan. Jika ada perubahan, itu akan dikomunikasikan oleh pemandu.

                        9. Batasan Waktu di Objek Wisata: Pahami dan patuhi batas waktu kunjungan di setiap destinasi.

                        10. Etika dan Perilaku (Etiquette & Behavior)

                        11. Hormati Pemandu dan Pengemudi: Dengarkan instruksi, bersikap sopan, dan tunjukkan apresiasi atas kerja keras mereka.

                        12. Hormati Anggota Rombongan Lain: Jaga sikap, hindari perilaku yang mengganggu kenyamanan orang lain (misalnya, membuat kebisingan berlebihan), dan bersedia berbagi.

                        13. Hormati Budaya dan Adat Lokal: Pahami dan patuhi norma, adat, atau aturan berpakaian setempat, terutama saat mengunjungi tempat ibadah atau situs bersejarah.

                        14. Jaga Kebersihan: Jangan membuang sampah sembarangan. Bawa kembali sampah Anda jika tidak ada tempat sampah yang tersedia.

                        15. Perlindungan Lingkungan (Environmental Responsibility)

                        16. Jangan Merusak: Jangan mengambil atau merusak flora, fauna, atau artefak di tempat yang dikunjungi.

                        17. Jalur yang Ditentukan: Tetaplah berjalan di jalur yang sudah ditentukan, terutama saat mendaki atau mengunjungi area konservasi.

                        18. Minimalisir Jejak: Terapkan prinsip Leave No Trace (tidak meninggalkan jejak buruk).

                        19. Komunikasi dan Administrasi (Communication & Administration)

                        20. Identitas Diri: Selalu bawa kartu identitas (KTP/Paspor) dan dokumen perjalanan penting lainnya.

                        21. Kontak Darurat: Catat nomor kontak pemandu, penginapan, dan kontak darurat pribadi Anda.

                        22. Laporkan Masalah: Segera laporkan kepada pemandu jika ada masalah, kendala, atau hal-hal yang tidak terduga.',
            
            'mepo' => 'Terminal Kampung Rambutan',

            'ulasan' => 'Sangat Bagus',
        ]
        ]);


    }
}