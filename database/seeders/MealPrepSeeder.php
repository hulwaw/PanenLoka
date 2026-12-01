<?php

namespace Database\Seeders;

use App\Models\DetailPesanan;
use App\Models\PaketMenu;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\Resep;
use App\Models\User;
use Illuminate\Database\Seeder;

class MealPrepSeeder extends Seeder
{
    public function run(): void
    {
        // ------------------------------------------------------------------
        // 1. USERS  (login admin: admin@mealprep.test / password)
        // ------------------------------------------------------------------
        User::create([
            'nama' => 'Administrator',
            'email' => 'admin@mealprep.test',
            'password' => 'password',
            'no_hp' => '081200000001',
            'alamat' => 'Jl. Jenderal Sudirman No. 10, Purwokerto',
            'role' => 'admin',
        ]);

        $customers = [
            ['Dewi Lestari', 'dewi@example.com', '081234567801', 'Jl. Gatot Subroto No. 21, Purwokerto Timur'],
            ['Rizky Pratama', 'rizky@example.com', '081234567802', 'Perum Griya Satria Blok C5, Purwokerto Utara'],
            ['Anisa Putri', 'anisa@example.com', '081234567803', 'Jl. Karangkobar No. 7, Purwokerto Selatan'],
            ['Bagas Setiawan', 'bagas@example.com', '081234567804', 'Jl. Dr. Soeparno No. 45, Purwokerto Barat'],
        ];

        $users = [];
        foreach ($customers as [$nama, $email, $hp, $alamat]) {
            $users[] = User::create([
                'nama' => $nama,
                'email' => $email,
                'password' => 'password',
                'no_hp' => $hp,
                'alamat' => $alamat,
                'role' => 'customer',
            ]);
        }

        User::create([
            'nama' => 'Chef Arief Wibowo',
            'email' => 'chef@mealprep.test',
            'password' => 'password',
            'no_hp' => '081200000002',
            'alamat' => 'Dapur Pusat MealPrep, Purwokerto',
            'role' => 'chef',
        ]);

        User::create([
            'nama' => 'Joko Kurniawan',
            'email' => 'kurir@mealprep.test',
            'password' => 'password',
            'no_hp' => '081200000003',
            'alamat' => 'Jl. Overste Isdiman No. 3, Purwokerto',
            'role' => 'kurir',
        ]);

        // ------------------------------------------------------------------
        // 2. PAKET MENU + 3. RESEP (One-to-One)
        // ------------------------------------------------------------------
        $paketData = [
            [
                'nama_paket' => 'Clean Chicken Bowl',
                'jenis' => 'Diet',
                'deskripsi_isi' => 'Dada ayam panggang bumbu lemon, brokoli kukus, wortel, dan quinoa. Sekitar 420 kkal dengan 38 g protein.',
                'harga_per_porsi' => 38000,
                'stok_porsi' => 50,
                'resep' => [
                    'judul_resep' => 'Dada Ayam Panggang Lemon & Quinoa',
                    'estimasi_waktu' => '35 menit',
                    'langkah_masak' => "1. Marinasi dada ayam dengan perasan lemon, bawang putih, garam, dan lada selama 15 menit.\n2. Panggang ayam di teflon antilengket 6 menit tiap sisi hingga matang.\n3. Rebus quinoa 15 menit hingga mekar, tiriskan.\n4. Kukus brokoli dan wortel 5 menit.\n5. Susun dalam wadah: quinoa, ayam iris, sayur kukus.",
                    'durasi_timer_detik' => 2100,
                ],
            ],
            [
                'nama_paket' => 'Salmon Teriyaki Light',
                'jenis' => 'Diet',
                'deskripsi_isi' => 'Salmon panggang saus teriyaki rendah gula, nasi merah 100 g, edamame, dan salad timun. Sekitar 480 kkal.',
                'harga_per_porsi' => 55000,
                'stok_porsi' => 30,
                'resep' => [
                    'judul_resep' => 'Salmon Teriyaki Rendah Gula',
                    'estimasi_waktu' => '30 menit',
                    'langkah_masak' => "1. Campur kecap asin, madu sedikit, jahe parut, dan bawang putih untuk saus teriyaki.\n2. Lumuri fillet salmon dengan saus, diamkan 10 menit.\n3. Panggang salmon di oven 200°C selama 12 menit.\n4. Rebus edamame 5 menit.\n5. Sajikan dengan nasi merah dan salad timun.",
                    'durasi_timer_detik' => 720,
                ],
            ],
            [
                'nama_paket' => 'Beef Power Rice',
                'jenis' => 'Bulking',
                'deskripsi_isi' => 'Daging sapi lada hitam, nasi putih 250 g, telur dadar, dan tumis buncis. Sekitar 850 kkal dengan 55 g protein.',
                'harga_per_porsi' => 52000,
                'stok_porsi' => 40,
                'resep' => [
                    'judul_resep' => 'Sapi Lada Hitam Porsi Besar',
                    'estimasi_waktu' => '40 menit',
                    'langkah_masak' => "1. Iris tipis daging sapi, marinasi dengan kecap, lada hitam, dan bawang bombay.\n2. Tumis bawang putih hingga harum, masukkan daging, masak 8 menit api besar.\n3. Masak nasi 250 g per porsi.\n4. Buat telur dadar tebal 2 butir.\n5. Tumis buncis dengan sedikit minyak zaitun, lalu susun semua dalam wadah.",
                    'durasi_timer_detik' => 1500,
                ],
            ],
            [
                'nama_paket' => 'Chicken Mass Gainer',
                'jenis' => 'Bulking',
                'deskripsi_isi' => 'Paha ayam panggang madu, kentang manis, nasi 200 g, dan tumis kangkung. Sekitar 800 kkal.',
                'harga_per_porsi' => 45000,
                'stok_porsi' => 45,
                'resep' => [
                    'judul_resep' => 'Paha Ayam Madu & Ubi',
                    'estimasi_waktu' => '50 menit',
                    'langkah_masak' => "1. Lumuri paha ayam dengan madu, bawang putih, kecap, dan paprika bubuk.\n2. Panggang di oven 190°C selama 35 menit, balik di tengah waktu.\n3. Kukus ubi 20 menit.\n4. Tumis kangkung dengan bawang putih.\n5. Sajikan bersama nasi 200 g.",
                    'durasi_timer_detik' => 2100,
                ],
            ],
            [
                'nama_paket' => 'Salmon Avocado Plate',
                'jenis' => 'Keto',
                'deskripsi_isi' => 'Salmon panggang mentega, alpukat, telur rebus, dan bayam tumis. Di bawah 8 g karbohidrat per porsi.',
                'harga_per_porsi' => 68000,
                'stok_porsi' => 25,
                'resep' => [
                    'judul_resep' => 'Salmon Mentega dengan Alpukat',
                    'estimasi_waktu' => '25 menit',
                    'langkah_masak' => "1. Bumbui salmon dengan garam dan lada.\n2. Panggang salmon di wajan dengan mentega 4 menit tiap sisi.\n3. Rebus telur 8 menit, kupas dan belah.\n4. Tumis bayam dengan bawang putih.\n5. Susun dengan alpukat iris.",
                    'durasi_timer_detik' => 480,
                ],
            ],
            [
                'nama_paket' => 'Beef Cauliflower Rice',
                'jenis' => 'Keto',
                'deskripsi_isi' => 'Daging sapi cincang saus krim, nasi kembang kol, dan zucchini panggang. Rendah karbohidrat, tinggi lemak sehat.',
                'harga_per_porsi' => 60000,
                'stok_porsi' => 25,
                'resep' => [
                    'judul_resep' => 'Sapi Saus Krim & Nasi Kembang Kol',
                    'estimasi_waktu' => '35 menit',
                    'langkah_masak' => "1. Cincang kembang kol hingga seukuran butir nasi.\n2. Tumis kembang kol 5 menit dengan mentega, sisihkan.\n3. Tumis daging cincang dengan bawang bombay hingga berubah warna.\n4. Tuang heavy cream, masak 8 menit sampai mengental.\n5. Panggang irisan zucchini 10 menit lalu sajikan bersama.",
                    'durasi_timer_detik' => 1200,
                ],
            ],
            [
                'nama_paket' => 'Nasi Ayam Bakar Sambal Matah',
                'jenis' => 'Harian',
                'deskripsi_isi' => 'Ayam bakar bumbu kuning, nasi putih, lalapan, dan sambal matah segar. Menu favorit harian.',
                'harga_per_porsi' => 30000,
                'stok_porsi' => 80,
                'resep' => [
                    'judul_resep' => 'Ayam Bakar Bumbu Kuning',
                    'estimasi_waktu' => '60 menit',
                    'langkah_masak' => "1. Haluskan kunyit, bawang putih, bawang merah, ketumbar, dan jahe.\n2. Ungkep ayam dengan bumbu halus dan air 30 menit.\n3. Bakar ayam sambil dioles sisa bumbu hingga kecokelatan.\n4. Iris serai, bawang merah, cabai, lalu siram minyak panas untuk sambal matah.\n5. Sajikan dengan nasi dan lalapan.",
                    'durasi_timer_detik' => 3600,
                ],
            ],
            [
                'nama_paket' => 'Pepes Ikan Nasi Merah',
                'jenis' => 'Harian',
                'deskripsi_isi' => 'Pepes ikan kembung bumbu kemangi, nasi merah, tumis labu siam, dan tempe goreng.',
                'harga_per_porsi' => 32000,
                'stok_porsi' => 60,
                'resep' => [
                    'judul_resep' => 'Pepes Ikan Kembung Kemangi',
                    'estimasi_waktu' => '55 menit',
                    'langkah_masak' => "1. Haluskan bawang merah, bawang putih, kemiri, kunyit, dan cabai.\n2. Campur bumbu dengan ikan, kemangi, tomat, dan daun jeruk.\n3. Bungkus dengan daun pisang, semat dengan lidi.\n4. Kukus 30 menit, lalu bakar sebentar di teflon.\n5. Sajikan dengan nasi merah, tumis labu siam, dan tempe goreng.",
                    'durasi_timer_detik' => 1800,
                ],
            ],
        ];

        $paket = [];
        foreach ($paketData as $data) {
            $resep = $data['resep'];
            unset($data['resep']);

            $model = PaketMenu::create($data);
            Resep::create(['id_paket' => $model->id_paket] + $resep);

            $paket[$data['nama_paket']] = $model;
        }

        // ------------------------------------------------------------------
        // 4. PESANAN + 6. DETAIL PESANAN + 5. PEMBAYARAN
        //    (subtotal & total_harga dihitung otomatis oleh model DetailPesanan)
        // ------------------------------------------------------------------
        $pesananData = [
            [
                'user' => $users[0],
                'hari_lalu' => 12,
                'status' => 'Selesai',
                'items' => [['Clean Chicken Bowl', 10], ['Salmon Teriyaki Light', 4]],
                'bayar' => ['Transfer BCA', 'Terverifikasi'],
            ],
            [
                'user' => $users[1],
                'hari_lalu' => 8,
                'status' => 'Dikirim',
                'items' => [['Beef Power Rice', 14]],
                'bayar' => ['Transfer Mandiri', 'Terverifikasi'],
            ],
            [
                'user' => $users[2],
                'hari_lalu' => 4,
                'status' => 'Diproses',
                'items' => [['Salmon Avocado Plate', 5], ['Beef Cauliflower Rice', 5]],
                'bayar' => ['QRIS', 'Terverifikasi'],
            ],
            [
                'user' => $users[3],
                'hari_lalu' => 2,
                'status' => 'Menunggu Verifikasi',
                'items' => [['Chicken Mass Gainer', 7], ['Nasi Ayam Bakar Sambal Matah', 7]],
                'bayar' => ['Transfer BRI', 'Menunggu Verifikasi'],
            ],
            [
                'user' => $users[0],
                'hari_lalu' => 1,
                'status' => 'Menunggu Pembayaran',
                'items' => [['Pepes Ikan Nasi Merah', 6]],
                'bayar' => null,
            ],
            [
                'user' => $users[1],
                'hari_lalu' => 15,
                'status' => 'Dibatalkan',
                'items' => [['Nasi Ayam Bakar Sambal Matah', 3]],
                'bayar' => ['Transfer BCA', 'Ditolak'],
            ],
        ];

        foreach ($pesananData as $row) {
            $tanggal = now()->subDays($row['hari_lalu']);

            $pesanan = Pesanan::create([
                'id_user' => $row['user']->id_user,
                'tanggal_pesan' => $tanggal->toDateString(),
                'alamat_kirim' => $row['user']->alamat,
                'total_harga' => 0,
                'status_pesanan' => $row['status'],
            ]);

            foreach ($row['items'] as [$namaPaket, $jumlah]) {
                DetailPesanan::create([
                    'id_pesanan' => $pesanan->id_pesanan,
                    'id_paket' => $paket[$namaPaket]->id_paket,
                    'jumlah_porsi' => $jumlah,
                    'subtotal' => 0, // dihitung ulang otomatis oleh model
                ]);
            }

            if ($row['bayar']) {
                [$metode, $statusBayar] = $row['bayar'];

                Pembayaran::create([
                    'id_pesanan' => $pesanan->id_pesanan,
                    'metode_bayar' => $metode,
                    'bukti_transfer' => null,
                    'status_bayar' => $statusBayar,
                    'waktu_bayar' => $tanggal->copy()->setTime(14, 30),
                ]);
            }
        }
    }
}
