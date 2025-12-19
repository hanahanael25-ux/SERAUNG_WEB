<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Menu;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        // === KATEGORI NUSANTARA ===
        $nusantaraMenus = [
            ['name' => 'Gangan Asam Patin', 'price' => 35000, 'image' => 'gangan_asam_patin.jpg'],
            ['name' => 'Ayam Kampung Jahe', 'price' => 40000, 'image' => 'ayam_kampung_jahe.jpg'],
            ['name' => 'Sup Singkong Ceker', 'price' => 25000, 'image' => 'sup_singkong_ceker.jpg'],
            ['name' => 'Ayam Goreng Sambal Kemangi','price'=>35000, 'image' => 'ayam_goreng_sambal_kemangi.jpg'],
            ['name' => 'Mie Goreng Seraung', 'price' => 25000, 'image' => 'mie_goreng_seraung.jpg'],
            ['name' => 'Nasi Goreng Merah', 'price' => 25000, 'image' => 'nasi_goreng_merah.jpg'],
            ['name' => 'Nasi Goreng Seraung', 'price' => 25000, 'image' => 'nasi_goreng_seraung.jpg'],
            ['name' => 'Nasi Goreng Teriyaki', 'price' => 35000, 'image' => 'nasi_goreng_teriyaki.jpg'],
        ];

        // === ASIAN FOOD ===
        $asiaMenus = [
            ['name' => 'Mongolian Beef', 'price' => 45000, 'image' => 'mongolian_beef.jpg'],
            ['name' => 'Ramyeon Beef Belly / Seafood', 'price' => 35000, 'image' => 'ramyeon.jpg'],
            ['name' => 'Chicken Katsu Moza', 'price' => 35000, 'image' => 'chicken_katsu_moza.jpg'],
            ['name' => 'Chicken Teriyaki', 'price' => 45000, 'image' => 'chicken_teriyaki.jpg'],
            ['name' => 'Beef Mentai', 'price' => 55000, 'image' => 'beef_mentai.jpg'],
        ];

        // === WESTERN FOOD ===
        $westernMenus = [
            ['name' => 'Chicken Cordon Blue', 'price' => 55000, 'image' => 'chicken_cordon_blue.jpg'],
            ['name' => 'Blackpepper Beef', 'price' => 55000, 'image' => 'blackpepper_beef.jpg'],
            ['name' => 'Chicken Steak', 'price' => 50000, 'image' => 'chicken_steak.jpg'],
            ['name' => 'Fish and Chips', 'price' => 45000, 'image' => 'fish_and_chips.jpg'],
        ];

        // === RICE BOWL ===
        $riceBowlMenus = [
            ['name' => 'Chicken Teriyaki Bowl', 'price'=>30000, 'image' => 'teriyaki_bowl.jpg'],
            ['name' => 'Beef Bowl', 'price'=>35000, 'image' => 'beef_bowl.jpg'],
            ['name' => 'Chicken Katsu Bowl', 'price'=>32000, 'image' => 'katsu_bowl.jpg'],
            ['name' => 'Spicy Chicken Bowl', 'price'=>32000, 'image' => 'spicy_chicken_bowl.jpg'],
        ];

        // === APPETIZER ===
        $appetizerMenus = [
            ['name' => 'Snack Platter', 'price' => 40000, 'image' => 'snack_platter.jpg'],
            ['name' => 'Fish & Chips', 'price' => 35000, 'image' => 'fish_and_chips.jpg'],
            ['name' => 'Singkong Goreng', 'price' => 20000, 'image' => 'singkong_goreng.jpg'],
            ['name' => 'Roti Bakar', 'price' => 18000, 'image' => 'roti_bakar.jpg'],
            ['name' => 'Tempe Mendoan', 'price' => 20000, 'image' => 'tempe_mendoan.jpg'],
            ['name' => 'French Fries', 'price' => 20000, 'image' => 'french_fries.jpg'],
            ['name' => 'Tahu Cabe Garam', 'price' => 20000, 'image' => 'tahu_cabe_garam.jpg'],
            ['name' => 'Pempek', 'price' => 25000, 'image' => 'pempek.jpg'],
            ['name' => 'Tahu Bakso Goreng', 'price' => 25000, 'image' => 'tahu_bakso_goreng.jpg'],
            ['name' => 'Mantau Goreng', 'price' => 20000, 'image' => 'mantau_goreng.jpg'],
            ['name' => 'Siomay Goreng', 'price' => 25000, 'image' => 'siomay_goreng.jpg'],
        ];

        // === MILK & COFFEE ===
        $milkCoffeeMenus = [
            ['name' => 'Caffe Latte (Hot)', 'price' => 25000, 'image' => 'caffe_latte_hot.jpg'],
            ['name' => 'Cappucino (Hot)', 'price' => 25000, 'image' => 'cappucino_hot.jpg'],
            ['name' => 'Mocha (Hot)', 'price' => 28000, 'image' => 'mocha_hot.jpg'],
            ['name' => 'Piccolo (Hot)', 'price' => 20000, 'image' => 'piccolo_hot.jpg'],
            ['name' => 'Caramel Macchiato (Ice)', 'price' => 30000, 'image' => 'caramel_macchiato_ice.jpg'],
            ['name' => 'Caramel Coffee (Ice)', 'price' => 25000, 'image' => 'caramel_coffee_ice.jpg'],
            ['name' => 'Pandan Coffee (Ice)', 'price' => 28000, 'image' => 'pandan_coffee_ice.jpg'],
            ['name' => 'Hazelnut Coffee (Ice)', 'price' => 25000, 'image' => 'hazelnut_coffee_ice.jpg'],
            ['name' => 'Vanilla Coffee (Ice)', 'price' => 25000, 'image' => 'vanilla_coffee_ice.jpg'],
        ];

        // === TEA SERIES ===
        $teaSeriesMenus = [
            ['name' => 'Seraung Tea (Hot/Ice)', 'price' => 15000, 'image' => 'seraung_tea.jpg'],
            ['name' => 'Lemon Tea (Hot/Ice)', 'price' => 22000, 'image' => 'lemon_tea.jpg'],
            ['name' => 'Lychee Tea (Hot/Ice)', 'price' => 22000, 'image' => 'lychee_tea.jpg'],
            ['name' => 'Peach Tea (Hot/Ice)', 'price' => 22000, 'image' => 'peach_tea.jpg'],
            ['name' => 'Mango Tea (Hot/Ice)', 'price' => 22000, 'image' => 'mango_tea.jpg'],
            ['name' => 'Orange Tea (Hot/Ice)', 'price' => 22000, 'image' => 'orange_tea.jpg'],
            ['name' => 'Caramel Milk Tea (Hot/Ice)', 'price' => 25000, 'image' => 'caramel_milk_tea.jpg'],
        ];

        // === SIGNATURE ===
        $signatureMenus = [
            ['name' => 'Seraung Coffee Brulee', 'price' => 28000, 'image' => 'seraung_coffee_brulee.jpg'],
            ['name' => 'Espresso Peach Coffee', 'price' => 25000, 'image' => 'espresso_peach_coffee.jpg'],
            ['name' => 'Virgin Margarita', 'price' => 25000, 'image' => 'virgin_margarita.jpg'],
            ['name' => 'Black Bee Coffee', 'price' => 25000, 'image' => 'black_bee_coffee.jpg'],
            ['name' => 'Milk Creamy Crumb', 'price' => 28000, 'image' => 'milk_creamy_crumb.jpg'],
            ['name' => 'Saca Reto', 'price' => 28000, 'image' => 'saca_reto.jpg'],
            ['name' => 'Rainy Manggo', 'price' => 28000, 'image' => 'rainy_manggo.jpg'],
            ['name' => 'Avatar', 'price' => 28000, 'image' => 'avatar.jpg'],
            ['name' => 'Spanish Latte', 'price' => 28000, 'image' => 'spanish_latte.jpg'],
            ['name' => 'Butterscotch', 'price' => 28000, 'image' => 'butterscotch.jpg'],
        ];

        // SIMPAN SEMUA
        $this->insertMenus($nusantaraMenus, 'nusantara');
        $this->insertMenus($asiaMenus, 'asia');
        $this->insertMenus($westernMenus, 'western');
        $this->insertMenus($riceBowlMenus, 'ricebowl');
        $this->insertMenus($appetizerMenus, 'appetizer');
        $this->insertMenus($milkCoffeeMenus, 'milkcoffee');
        $this->insertMenus($teaSeriesMenus, 'teaseries');
        $this->insertMenus($signatureMenus, 'signature');
    }

    private function insertMenus($menus, $category)
    {
        foreach ($menus as $menu) {
            Menu::create([
                'name'   => $menu['name'],
                'price'  => $menu['price'],
                'category' => $category,
                'image'  => $menu['image'],
            ]);
        }
    }
}
