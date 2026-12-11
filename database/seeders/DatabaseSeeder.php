<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Operator;
use App\Models\Category;
use App\Models\Product;
use App\Models\Promo;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed exactly 7 active operators, each having:
     * - 4 Harian Internet Packages (1, 3, 7, 14 Hari)
     * - 4 Bulanan Internet Packages (combination of 28 & 30 Hari)
     * Total internet packages = 56 active packages (7 x 8).
     */
    public function run(): void
    {
        // 1. Core Users (Admin & Customer)
        User::updateOrCreate(
            ['email' => 'admin@serverone.com'],
            [
                'name' => 'Administrator SERVER ONE',
                'phone' => '081234567890',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'status' => 'active',
            ]
        );

        User::updateOrCreate(
            ['email' => 'user@serverone.com'],
            [
                'name' => 'Pelanggan Setia',
                'phone' => '081298765432',
                'password' => Hash::make('password123'),
                'role' => 'user',
                'status' => 'active',
            ]
        );

        // 2. Exactly 7 Telecommunication Providers (Live.On set to inactive)
        $operatorsData = [
            [
                'operator_name' => 'Telkomsel',
                'logo' => 'telkomsel.png',
                'description' => 'Jaringan terluas dan tercepat di seluruh pelosok Indonesia.',
                'status' => 'active',
            ],
            [
                'operator_name' => 'IM3 Indosat',
                'logo' => 'im3.png',
                'description' => 'Paket Freedom Internet simpel dan kuota utama 24 jam.',
                'status' => 'active',
            ],
            [
                'operator_name' => 'XL',
                'logo' => 'xl.png',
                'description' => 'Paket Akrab dan Xtra Combo Flex untuk gaya hidup digital.',
                'status' => 'active',
            ],
            [
                'operator_name' => 'AXIS',
                'logo' => 'axis.png',
                'description' => 'Paket Bronet kuota irit tanpa syarat untuk anak muda.',
                'status' => 'active',
            ],
            [
                'operator_name' => 'Tri',
                'logo' => 'tri.png',
                'description' => 'Paket AlwaysOn (AON) kuota hemat untuk generasi aktif.',
                'status' => 'active',
            ],
            [
                'operator_name' => 'Smartfren',
                'logo' => 'smartfren.png',
                'description' => '100% 4G dengan paket Unlimited Nonstop bebas FUP.',
                'status' => 'active',
            ],
            [
                'operator_name' => 'by.U',
                'logo' => 'byu.png',
                'description' => 'Provider serba digital pertama di Indonesia dari Telkomsel.',
                'status' => 'active',
            ],
        ];

        // Safely set Live.On to inactive
        $liveOn = Operator::where('operator_name', 'Live.On')->first();
        if ($liveOn) {
            $liveOn->update(['status' => 'inactive']);
            Product::where('operator_id', $liveOn->id)->update(['status' => 'inactive']);
        }

        $operatorModels = [];
        foreach ($operatorsData as $op) {
            $operatorModels[$op['operator_name']] = Operator::updateOrCreate(
                ['operator_name' => $op['operator_name']],
                $op
            );
        }

        // 3. Categories
        $catPulsa = Category::updateOrCreate(
            ['category_name' => 'Pulsa'],
            [
                'description' => 'Pengisian pulsa reguler semua operator 24 jam nonstop.',
                'status' => 'active',
            ]
        );

        $catData = Category::updateOrCreate(
            ['category_name' => 'Paket Internet'],
            [
                'description' => 'Paket data kuota utama harian dan bulanan dengan kecepatan maksimal.',
                'status' => 'active',
            ]
        );

        // 4. Products: Pulsa Packages (14 standard denominations from Rp5.000 to Rp500.000)
        $pulsaItems = [
            ['name' => 'Pulsa 5.000', 'nominal' => '5.000', 'price' => 6000, 'cost' => 5200, 'validity' => '7 Hari', 'days' => 7],
            ['name' => 'Pulsa 10.000', 'nominal' => '10.000', 'price' => 11000, 'cost' => 10200, 'validity' => '15 Hari', 'days' => 15],
            ['name' => 'Pulsa 15.000', 'nominal' => '15.000', 'price' => 16000, 'cost' => 15100, 'validity' => '20 Hari', 'days' => 20],
            ['name' => 'Pulsa 20.000', 'nominal' => '20.000', 'price' => 21000, 'cost' => 20100, 'validity' => '30 Hari', 'days' => 30],
            ['name' => 'Pulsa 25.000', 'nominal' => '25.000', 'price' => 26000, 'cost' => 25100, 'validity' => '30 Hari', 'days' => 30],
            ['name' => 'Pulsa 30.000', 'nominal' => '30.000', 'price' => 31000, 'cost' => 30100, 'validity' => '30 Hari', 'days' => 30],
            ['name' => 'Pulsa 40.000', 'nominal' => '40.000', 'price' => 41000, 'cost' => 40100, 'validity' => '30 Hari', 'days' => 30],
            ['name' => 'Pulsa 50.000', 'nominal' => '50.000', 'price' => 50500, 'cost' => 49500, 'validity' => '45 Hari', 'days' => 45],
            ['name' => 'Pulsa 75.000', 'nominal' => '75.000', 'price' => 75500, 'cost' => 74500, 'validity' => '45 Hari', 'days' => 45],
            ['name' => 'Pulsa 100.000', 'nominal' => '100.000', 'price' => 99500, 'cost' => 98500, 'validity' => '60 Hari', 'days' => 60],
            ['name' => 'Pulsa 150.000', 'nominal' => '150.000', 'price' => 149000, 'cost' => 147500, 'validity' => '90 Hari', 'days' => 90],
            ['name' => 'Pulsa 200.000', 'nominal' => '200.000', 'price' => 198500, 'cost' => 196500, 'validity' => '120 Hari', 'days' => 120],
            ['name' => 'Pulsa 300.000', 'nominal' => '300.000', 'price' => 297500, 'cost' => 295000, 'validity' => '180 Hari', 'days' => 180],
            ['name' => 'Pulsa 500.000', 'nominal' => '500.000', 'price' => 495000, 'cost' => 490000, 'validity' => '360 Hari', 'days' => 360],
        ];

        foreach ($operatorModels as $opName => $opModel) {
            foreach ($pulsaItems as $item) {
                Product::updateOrCreate(
                    [
                        'operator_id' => $opModel->id,
                        'category_id' => $catPulsa->id,
                        'product_name' => "{$opName} {$item['name']}",
                    ],
                    [
                        'description' => "Pulsa reguler {$opName} nominal Rp {$item['nominal']}, masa aktif {$item['validity']}.",
                        'quota' => $item['nominal'],
                        'validity_period' => $item['validity'],
                        'validity_days' => $item['days'],
                        'price' => $item['price'],
                        'cost_price' => $item['cost'],
                        'status' => 'active',
                    ]
                );
            }
        }

        // 5. Products: Exactly 8 Internet Packages per Operator
        // - 4 Paket Harian: masa aktif 1, 3, 7, 14 Hari (max 14 Hari)
        // - 4 Paket Bulanan: kombinasi 28 Hari dan 30 Hari
        $internetPacks = [
            'Telkomsel' => [
                // 4 Harian
                ['name' => 'Internet Kilat 1.5 GB', 'quota' => '1.5 GB', 'validity' => '1 Hari', 'days' => 1, 'price' => 9000, 'cost' => 8000, 'desc' => 'Kuota harian hemat 1.5 GB 24 jam di semua jaringan.'],
                ['name' => 'Internet Harian 3 GB', 'quota' => '3 GB', 'validity' => '3 Hari', 'days' => 3, 'price' => 16000, 'cost' => 14000, 'desc' => 'Kuota utama 3 GB aktif 3 hari bebas batas kecepatan.'],
                ['name' => 'Internet Seminggu 7 GB', 'quota' => '7 GB', 'validity' => '7 Hari', 'days' => 7, 'price' => 28000, 'cost' => 25000, 'desc' => 'Kuota internet 7 GB untuk streaming dan browsing.'],
                ['name' => 'Internet Biweekly 14 GB', 'quota' => '14 GB', 'validity' => '14 Hari', 'days' => 14, 'price' => 42000, 'cost' => 38000, 'desc' => 'Kuota 14 GB aktif 14 hari tanpa pembagian waktu.'],
                // 4 Bulanan (28 & 30 Hari)
                ['name' => 'InternetMAX Flex 18 GB', 'quota' => '18 GB', 'validity' => '28 Hari', 'days' => 28, 'price' => 52000, 'cost' => 47000, 'desc' => 'Kuota Utama 18 GB masa aktif 28 hari super stabil.'],
                ['name' => 'Combo SAKTI 28 GB', 'quota' => '28 GB', 'validity' => '28 Hari', 'days' => 28, 'price' => 72000, 'cost' => 66000, 'desc' => 'Kuota Utama 28 GB + 100 menit nelpon & 200 SMS.'],
                ['name' => 'InternetMAX Bulanan 35 GB', 'quota' => '35 GB', 'validity' => '30 Hari', 'days' => 30, 'price' => 85000, 'cost' => 79000, 'desc' => 'Kuota Utama 35 GB full 24 jam masa aktif 30 hari penuh.'],
                ['name' => 'Combo SAKTI Ultra 50 GB', 'quota' => '50 GB', 'validity' => '30 Hari', 'days' => 30, 'price' => 110000, 'cost' => 102000, 'desc' => 'Super kuota 50 GB + nelpon & SMS sepuasnya 30 hari.'],
            ],
            'IM3 Indosat' => [
                // 4 Harian
                ['name' => 'Freedom Harian 1 GB', 'quota' => '1 GB', 'validity' => '1 Hari', 'days' => 1, 'price' => 8000, 'cost' => 7000, 'desc' => 'Kuota kilat 1 GB 24 jam bebas khawatir.'],
                ['name' => 'Freedom Harian 2.5 GB', 'quota' => '2.5 GB', 'validity' => '3 Hari', 'days' => 3, 'price' => 14000, 'cost' => 12500, 'desc' => '100% Kuota Utama 2.5 GB dengan fitur Pulsa Safe.'],
                ['name' => 'Freedom Seminggu 7 GB', 'quota' => '7 GB', 'validity' => '7 Hari', 'days' => 7, 'price' => 26000, 'cost' => 23000, 'desc' => 'Kuota 7 GB hemat untuk media sosial dan meeting.'],
                ['name' => 'Freedom Biweekly 14 GB', 'quota' => '14 GB', 'validity' => '14 Hari', 'days' => 14, 'price' => 40000, 'cost' => 36000, 'desc' => 'Kuota 14 GB aktif 14 hari tanpa batas waktu.'],
                // 4 Bulanan (28 & 30 Hari)
                ['name' => 'Freedom Internet 18 GB', 'quota' => '18 GB', 'validity' => '28 Hari', 'days' => 28, 'price' => 50000, 'cost' => 45000, 'desc' => '100% Kuota Utama 18 GB masa aktif 28 hari.'],
                ['name' => 'Freedom Internet 28 GB', 'quota' => '28 GB', 'validity' => '28 Hari', 'days' => 28, 'price' => 68000, 'cost' => 62000, 'desc' => 'Kuota Utama 28 GB bebas khawatir pulsa kesedot.'],
                ['name' => 'Freedom Internet 35 GB', 'quota' => '35 GB', 'validity' => '30 Hari', 'days' => 30, 'price' => 80000, 'cost' => 73000, 'desc' => 'Kuota Utama 35 GB super lega 30 hari penuh.'],
                ['name' => 'Freedom Internet 50 GB', 'quota' => '50 GB', 'validity' => '30 Hari', 'days' => 30, 'price' => 105000, 'cost' => 97000, 'desc' => 'Super Kuota 50 GB 30 hari di seluruh Indonesia.'],
            ],
            'XL' => [
                // 4 Harian
                ['name' => 'Xtra Harian 1.5 GB', 'quota' => '1.5 GB', 'validity' => '1 Hari', 'days' => 1, 'price' => 8500, 'cost' => 7500, 'desc' => 'Kuota harian 1.5 GB di jaringan cepat XL.'],
                ['name' => 'Xtra Harian 3 GB', 'quota' => '3 GB', 'validity' => '3 Hari', 'days' => 3, 'price' => 15000, 'cost' => 13500, 'desc' => 'Kuota cepat 3 GB full 24 jam tanpa syarat.'],
                ['name' => 'Xtra Seminggu 8 GB', 'quota' => '8 GB', 'validity' => '7 Hari', 'days' => 7, 'price' => 29000, 'cost' => 26000, 'desc' => 'Kuota 8 GB seminggu penuh bebas akses aplikasi.'],
                ['name' => 'Xtra Biweekly 14 GB', 'quota' => '14 GB', 'validity' => '14 Hari', 'days' => 14, 'price' => 42000, 'cost' => 38000, 'desc' => 'Kuota 14 GB aktif 14 hari dengan kuota YouTube.'],
                // 4 Bulanan (28 & 30 Hari)
                ['name' => 'Xtra Combo Flex 20 GB', 'quota' => '20 GB', 'validity' => '28 Hari', 'days' => 28, 'price' => 55000, 'cost' => 49500, 'desc' => 'Kuota Utama 20 GB + Bonus Flex masa aktif 28 hari.'],
                ['name' => 'Xtra Combo Flex 30 GB', 'quota' => '30 GB', 'validity' => '28 Hari', 'days' => 28, 'price' => 75000, 'cost' => 68000, 'desc' => 'Kuota Utama 30 GB + Unlimited WA masa aktif 28 hari.'],
                ['name' => 'Xtra Combo VIP 40 GB', 'quota' => '40 GB', 'validity' => '30 Hari', 'days' => 30, 'price' => 92000, 'cost' => 85000, 'desc' => 'Akses prioritas jaringan VIP 40 GB selama 30 hari.'],
                ['name' => 'Xtra Combo VIP Plus 55 GB', 'quota' => '55 GB', 'validity' => '30 Hari', 'days' => 30, 'price' => 115000, 'cost' => 106000, 'desc' => 'Akses VIP super cepat 55 GB 30 hari penuh.'],
            ],
            'AXIS' => [
                // 4 Harian
                ['name' => 'Bronet Harian 1 GB', 'quota' => '1 GB', 'validity' => '1 Hari', 'days' => 1, 'price' => 7000, 'cost' => 6000, 'desc' => 'Kuota 24 jam tanpa pembagian waktu.'],
                ['name' => 'Bronet Harian 2 GB', 'quota' => '2 GB', 'validity' => '3 Hari', 'days' => 3, 'price' => 12000, 'cost' => 10500, 'desc' => 'Kuota irit 2 GB aktif 3 hari bebas chatting.'],
                ['name' => 'Bronet Seminggu 6 GB', 'quota' => '6 GB', 'validity' => '7 Hari', 'days' => 7, 'price' => 25000, 'cost' => 22000, 'desc' => 'Kuota 6 GB bersahabat untuk streaming dan browsing.'],
                ['name' => 'Bronet Biweekly 12 GB', 'quota' => '12 GB', 'validity' => '14 Hari', 'days' => 14, 'price' => 38000, 'cost' => 34000, 'desc' => 'Kuota irit 12 GB masa aktif 14 hari penuh.'],
                // 4 Bulanan (28 & 30 Hari)
                ['name' => 'Bronet Bulanan 18 GB', 'quota' => '18 GB', 'validity' => '28 Hari', 'days' => 28, 'price' => 48000, 'cost' => 43000, 'desc' => '18 GB kuota 24 jam masa aktif 28 hari tanpa FUP.'],
                ['name' => 'Bronet Bulanan 28 GB', 'quota' => '28 GB', 'validity' => '28 Hari', 'days' => 28, 'price' => 65000, 'cost' => 59000, 'desc' => '28 GB kuota murni aktif 28 hari penuh.'],
                ['name' => 'Bronet Bulanan 38 GB', 'quota' => '38 GB', 'validity' => '30 Hari', 'days' => 30, 'price' => 80000, 'cost' => 73000, 'desc' => 'Kuota jumbo 38 GB super hemat 30 hari penuh.'],
                ['name' => 'Bronet Bulanan 50 GB', 'quota' => '50 GB', 'validity' => '30 Hari', 'days' => 30, 'price' => 99000, 'cost' => 91000, 'desc' => 'Super kuota 50 GB untuk streaming dan gaming.'],
            ],
            'Tri' => [
                // 4 Harian
                ['name' => 'Happy Harian 1.5 GB', 'quota' => '1.5 GB', 'validity' => '1 Hari', 'days' => 1, 'price' => 7500, 'cost' => 6500, 'desc' => 'Kuota Happy 1.5 GB 24 jam bebas pulsa safe.'],
                ['name' => 'Happy Harian 3 GB', 'quota' => '3 GB', 'validity' => '3 Hari', 'days' => 3, 'price' => 13000, 'cost' => 11500, 'desc' => '100% Kuota Reguler 3 GB aktif 3 hari.'],
                ['name' => 'Happy Seminggu 7 GB', 'quota' => '7 GB', 'validity' => '7 Hari', 'days' => 7, 'price' => 26000, 'cost' => 23000, 'desc' => 'Kuota 7 GB seminggu penuh tanpa batas jam.'],
                ['name' => 'Happy Biweekly 14 GB', 'quota' => '14 GB', 'validity' => '14 Hari', 'days' => 14, 'price' => 40000, 'cost' => 36000, 'desc' => 'Kuota 14 GB aktif 14 hari bebas kuota malam.'],
                // 4 Bulanan (28 & 30 Hari)
                ['name' => 'AlwaysOn Bulanan 20 GB', 'quota' => '20 GB', 'validity' => '28 Hari', 'days' => 28, 'price' => 54000, 'cost' => 48500, 'desc' => 'Kuota AON 20 GB masa aktif 28 hari super stabil.'],
                ['name' => 'AlwaysOn Bulanan 30 GB', 'quota' => '30 GB', 'validity' => '28 Hari', 'days' => 28, 'price' => 70000, 'cost' => 64000, 'desc' => 'Kuota AON 30 GB aktif 28 hari tanpa batas zona.'],
                ['name' => 'Happy Bulanan 40 GB', 'quota' => '40 GB', 'validity' => '30 Hari', 'days' => 30, 'price' => 82000, 'cost' => 75000, 'desc' => '100% Kuota Reguler 40 GB aktif 30 hari di semua jaringan.'],
                ['name' => 'Happy Bulanan 55 GB', 'quota' => '55 GB', 'validity' => '30 Hari', 'days' => 30, 'price' => 102000, 'cost' => 94000, 'desc' => 'Super Kuota 55 GB 30 hari bebas kuota malam.'],
            ],
            'Smartfren' => [
                // 4 Harian
                ['name' => 'Nonstop Harian 1.5 GB', 'quota' => '1.5 GB', 'validity' => '1 Hari', 'days' => 1, 'price' => 8000, 'cost' => 7000, 'desc' => '100% 4G dengan akses tetap lancar.'],
                ['name' => 'Nonstop Harian 3 GB', 'quota' => '3 GB', 'validity' => '3 Hari', 'days' => 3, 'price' => 13500, 'cost' => 12000, 'desc' => 'Internet 3 GB tanpa syarat tanpa batas waktu.'],
                ['name' => 'Nonstop Seminggu 7 GB', 'quota' => '7 GB', 'validity' => '7 Hari', 'days' => 7, 'price' => 27000, 'cost' => 24000, 'desc' => 'Kuota nonstop 7 GB untuk kebutuhan sepekan.'],
                ['name' => 'Nonstop Biweekly 14 GB', 'quota' => '14 GB', 'validity' => '14 Hari', 'days' => 14, 'price' => 42000, 'cost' => 37500, 'desc' => 'Kuota 14 GB aktif 14 hari bebas khawatir.'],
                // 4 Bulanan (28 & 30 Hari)
                ['name' => 'Unlimited Nonstop 20 GB', 'quota' => '20 GB', 'validity' => '28 Hari', 'days' => 28, 'price' => 55000, 'cost' => 49500, 'desc' => 'Akses tetap lancar saat kuota habis masa aktif 28 hari.'],
                ['name' => 'Unlimited Nonstop 30 GB', 'quota' => '30 GB', 'validity' => '28 Hari', 'days' => 28, 'price' => 72000, 'cost' => 65500, 'desc' => 'Kuota besar 30 GB + Unlimited aplikasi masa aktif 28 hari.'],
                ['name' => 'Unlimited Nonstop 40 GB', 'quota' => '40 GB', 'validity' => '30 Hari', 'days' => 30, 'price' => 88000, 'cost' => 81000, 'desc' => 'Kuota jumbo 40 GB + Unlimited aplikasi 30 hari penuh.'],
                ['name' => 'Unlimited Nonstop 60 GB', 'quota' => '60 GB', 'validity' => '30 Hari', 'days' => 30, 'price' => 115000, 'cost' => 106000, 'desc' => 'Akses unlimited 60 GB 30 hari tanpa potong pulsa.'],
            ],
            'by.U' => [
                // 4 Harian
                ['name' => 'Yang Bikin Asik 1.5 GB', 'quota' => '1.5 GB', 'validity' => '1 Hari', 'days' => 1, 'price' => 7500, 'cost' => 6500, 'desc' => 'Kuota 1.5 GB bebas FUP di jaringan Telkomsel.'],
                ['name' => 'Yang Bikin Asik 3 GB', 'quota' => '3 GB', 'validity' => '3 Hari', 'days' => 3, 'price' => 13000, 'cost' => 11500, 'desc' => 'Kuota Utama 3 GB full 24 jam tanpa sekat zona.'],
                ['name' => 'Yang Bikin Semangat 7 GB', 'quota' => '7 GB', 'validity' => '7 Hari', 'days' => 7, 'price' => 26000, 'cost' => 23000, 'desc' => '7 GB kuota utama untuk streaming dan gaming.'],
                ['name' => 'Yang Bikin Betah 14 GB', 'quota' => '14 GB', 'validity' => '14 Hari', 'days' => 14, 'price' => 40000, 'cost' => 36000, 'desc' => 'Kuota 14 GB aktif 14 hari di jaringan 4G/5G.'],
                // 4 Bulanan (28 & 30 Hari)
                ['name' => 'Yang Bikin Kumat 18 GB', 'quota' => '18 GB', 'validity' => '28 Hari', 'days' => 28, 'price' => 48000, 'cost' => 43000, 'desc' => '18 GB kuota utama masa aktif 28 hari.'],
                ['name' => 'Yang Bikin Nempel 28 GB', 'quota' => '28 GB', 'validity' => '28 Hari', 'days' => 28, 'price' => 65000, 'cost' => 59000, 'desc' => '28 GB kuota murni aktif 28 hari bebas zona.'],
                ['name' => 'Yang Bikin Tenang 35 GB', 'quota' => '35 GB', 'validity' => '30 Hari', 'days' => 30, 'price' => 78000, 'cost' => 71000, 'desc' => 'Super kuota 35 GB 24 jam masa aktif 30 hari penuh.'],
                ['name' => 'Yang Bikin Puas 50 GB', 'quota' => '50 GB', 'validity' => '30 Hari', 'days' => 30, 'price' => 99000, 'cost' => 91000, 'desc' => 'Super kuota 50 GB bebas batas kecepatan 30 hari.'],
            ],
        ];

        // Deactivate all internet products first
        Product::where('category_id', $catData->id)->update(['status' => 'inactive']);

        // Insert / Update the 8 specific internet packages per provider (total 56 packages)
        $validActiveProductIds = [];
        foreach ($internetPacks as $opName => $packs) {
            $opModel = $operatorModels[$opName];
            foreach ($packs as $p) {
                $prod = Product::updateOrCreate(
                    [
                        'operator_id' => $opModel->id,
                        'category_id' => $catData->id,
                        'product_name' => "{$opName} {$p['name']}",
                    ],
                    [
                        'description' => $p['desc'],
                        'quota' => $p['quota'],
                        'validity_period' => $p['validity'],
                        'validity_days' => $p['days'],
                        'price' => $p['price'],
                        'cost_price' => $p['cost'],
                        'status' => 'active',
                    ]
                );
                $validActiveProductIds[] = $prod->id;
            }
        }

        // Clean up unreferenced inactive data products
        Product::where('category_id', $catData->id)
            ->whereNotIn('id', $validActiveProductIds)
            ->doesntHave('transactionDetails')
            ->delete();

        // 6. Promos
        Promo::updateOrCreate(
            ['promo_code' => 'HEMAT5K'],
            [
                'promo_name' => 'Diskon Kilat Rp 5.000',
                'description' => 'Potongan langsung Rp 5.000 untuk semua transaksi pulsa dan data.',
                'discount_type' => 'fixed',
                'discount_value' => 5000,
                'start_date' => now()->subDays(5),
                'end_date' => now()->addDays(25),
                'status' => 'active',
            ]
        );

        Promo::updateOrCreate(
            ['promo_code' => 'SERVERONE10'],
            [
                'promo_name' => 'Diskon Pelanggan Baru 10%',
                'description' => 'Dapatkan diskon 10% untuk transaksi perdana paket internet.',
                'discount_type' => 'percentage',
                'discount_value' => 10,
                'start_date' => now()->subDays(10),
                'end_date' => now()->addDays(20),
                'status' => 'active',
            ]
        );
    }
}
