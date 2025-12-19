<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;   // <-- wajib ditambah
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    public function menu(Request $request)
    {
        $search = strtolower($request->search);

        // =============================
        // MAIN COURSE NUSANTARA
        // =============================
        $nusantaraMenus = [
            ['name' => 'Gangan Asam Patin', 'price' => 35000, 'desc'=>'Sour Eggplant, Sweet Potato & Head of Patin', 'img' => null],
            ['name' => 'Ayam Kampung Jahe', 'price' => 40000, 'desc'=>'Kampong Chicken Stewed with Ginger Soup', 'img' => null],
            ['name' => 'Sup Singkong Ceker', 'price' => 25000, 'desc'=>'Soun, Cassava, Chicken Feet & Soup', 'img' => null],
            ['name' => 'Ayam Goreng Sambal Kemangi','price'=>35000, 'desc'=>'Spiced Fried Chicken with Basil Sauce', 'img' => null],
            ['name' => 'Mie Goreng Seraung', 'price' => 25000, 'desc'=>'Noodles, Special Spices, Crackers, Egg & Vegetables', 'img' => null],
            ['name' => 'Nasi Goreng Merah', 'price' => 25000, 'desc'=>'Rice, Special Seasonings, Egg & Crackers', 'img' => null],
            ['name' => 'Nasi Goreng Seraung', 'price' => 25000, 'desc'=>'Rice, Special Seasonings, Egg & Crackers', 'img' => null],
            ['name' => 'Nasi Goreng Teriyaki', 'price' => 35000, 'desc'=>'Rice, Chicken Teriyaki, Seasonings & Vegetables', 'img' => null],
        ];

        // =============================
        // MAIN COURSE ASIA
        // =============================
        $asiaMenus = [
            ['name' => 'Mongolian Beef', 'price' => 45000, 'desc'=>'Tenderloin Beef, Mongolian Sauce & Broccoli', 'img' => null],
            ['name' => 'Ramyeon Beef Belly / Seafood', 'price' => 35000, 'desc'=>'White Mustard, Tofu, Crab Stick & Fish Ball / Belly Beef', 'img' => null],
            ['name' => 'Chicken Katsu Moza', 'price' => 35000, 'desc'=>'Chicken Katsu, Butter Rice, Spicy Mayo & Mozzarella Cheese', 'img' => null],
            ['name' => 'Chicken Teriyaki', 'price' => 45000, 'desc'=>'Rice, Mix Sautéed Veggie, White Chicken Meat', 'img' => null],
            ['name' => 'Beef Mentai', 'price' => 55000, 'desc'=>'Butter Rice, Nori, Spicy Mayo, Mozzarella', 'img' => null],
        ];

        // =============================
        // MAIN COURSE WESTERN
        // =============================
        $westernMenus = [
            ['name' => 'Chicken Cordon Blue', 'price' => 55000, 'desc'=>'Stuffed Chicken, Cheese, Fries & Veggies', 'img'=>null],
            ['name' => 'Blackpepper Beef', 'price' => 55000, 'desc'=>'Tender Beef, Blackpepper Sauce & Veggies', 'img'=>null],
            ['name' => 'Chicken Steak', 'price' => 50000, 'desc'=>'Grilled Chicken, Brown Sauce & Fries', 'img'=>null],
            ['name' => 'Fish and Chips', 'price' => 45000, 'desc'=>'Crispy Fish Fillet, Tartar Sauce & Fries', 'img'=>null],
        ];

        // =============================
        // RICE BOWL
        // =============================
        $riceBowlMenus = [
            ['name' => 'Chicken Teriyaki Bowl', 'price'=>30000, 'desc'=>'Teriyaki Chicken, Rice, Veggies', 'img'=>null],
            ['name' => 'Beef Bowl', 'price'=>35000, 'desc'=>'Sauteed Beef, Onion, Rice', 'img'=>null],
            ['name' => 'Chicken Katsu Bowl', 'price'=>32000, 'desc'=>'Crispy Chicken Katsu, Rice & Sauce', 'img'=>null],
            ['name' => 'Spicy Chicken Bowl', 'price'=>32000, 'desc'=>'Spicy Sauce Chicken, Rice, Veggies', 'img'=>null],
        ];

        // =============================
        // APPETIZER
        // =============================
        $appetizerMenus = [
            ['name' => 'Snack Platter', 'price' => 40000, 'img' => null],
            ['name' => 'Fish & Chips', 'price' => 35000, 'img' => null],
            ['name' => 'Singkong Goreng', 'price' => 20000, 'img' => null],
            ['name' => 'Roti Bakar', 'price' => 18000, 'img' => null],
            ['name' => 'Tempe Mendoan', 'price' => 20000, 'img' => null],
            ['name' => 'French Fries', 'price' => 20000, 'img' => null],
            ['name' => 'Tahu Cabe Garam', 'price' => 20000, 'img' => null],
            ['name' => 'Pempek', 'price' => 25000, 'img' => null],
            ['name' => 'Tahu Bakso Goreng', 'price' => 25000, 'img' => null],
            ['name' => 'Mantau Goreng', 'price' => 20000, 'img' => null],
            ['name' => 'Siomay Goreng', 'price' => 25000, 'img' => null],
        ];

        // =============================
        // MILK COFFEE
        // =============================
        $milkCoffeeMenus = [
            ['name' => 'Caffe Latte (Hot)', 'price' => 25000, 'img' => null],
            ['name' => 'Cappucino (Hot)', 'price' => 25000, 'img' => null],
            ['name' => 'Mocha (Hot)', 'price' => 28000, 'img' => null],
            ['name' => 'Piccolo (Hot)', 'price' => 20000, 'img' => null],
            ['name' => 'Caramel Macchiato (Ice)', 'price' => 30000, 'img' => null],
            ['name' => 'Caramel Coffee (Ice)', 'price' => 25000, 'img' => null],
            ['name' => 'Pandan Coffee (Ice)', 'price' => 28000, 'img' => null],
            ['name' => 'Hazelnut Coffee (Ice)', 'price' => 25000, 'img' => null],
            ['name' => 'Vanilla Coffee (Ice)', 'price' => 25000, 'img' => null],
        ];

        // =============================
        // TEA SERIES
        // =============================
        $teaSeriesMenus = [
            ['name' => 'Seraung Tea (Hot/Ice)', 'price' => 15000, 'img' => null],
            ['name' => 'Lemon Tea (Hot/Ice)', 'price' => 22000, 'img' => null],
            ['name' => 'Lychee Tea (Hot/Ice)', 'price' => 22000, 'img' => null],
            ['name' => 'Peach Tea (Hot/Ice)', 'price' => 22000, 'img' => null],
            ['name' => 'Mango Tea (Hot/Ice)', 'price' => 22000, 'img' => null],
            ['name' => 'Orange Tea (Hot/Ice)', 'price' => 22000, 'img' => null],
            ['name' => 'Caramel Milk Tea (Hot/Ice)', 'price' => 25000, 'img' => null],
        ];

        // =============================
        // SIGNATURE DRINKS
        // =============================
        $signatureMenus = [
            ['name' => 'Seraung Coffee Brulee', 'price' => 28000, 'img' => null],
            ['name' => 'Espresso Peach Coffee', 'price' => 25000, 'img' => null],
            ['name' => 'Virgin Margarita', 'price' => 25000, 'img' => null],
            ['name' => 'Black Bee Coffee', 'price' => 25000, 'img' => null],
            ['name' => 'Milk Creamy Crumb', 'price' => 28000, 'img' => null],
            ['name' => 'Saca Reto', 'price' => 28000, 'img' => null],
            ['name' => 'Rainy Manggo', 'price' => 28000, 'img' => null],
            ['name' => 'Avatar', 'price' => 28000, 'img' => null],
            ['name' => 'Spanish Latte', 'price' => 28000, 'img' => null],
            ['name' => 'Butterscotch', 'price' => 28000, 'img' => null],
        ];

        // ==================================================
        //  FILTER SEARCH (cari nama menu)
        // ==================================================
        if ($search) {
            $filter = fn($item) =>
                strpos(strtolower($item["name"]), $search) !== false;

            $nusantaraMenus = array_filter($nusantaraMenus, $filter);
            $asiaMenus = array_filter($asiaMenus, $filter);
            $westernMenus = array_filter($westernMenus, $filter);
            $riceBowlMenus = array_filter($riceBowlMenus, $filter);
            $appetizerMenus = array_filter($appetizerMenus, $filter);
            $milkCoffeeMenus = array_filter($milkCoffeeMenus, $filter);
            $teaSeriesMenus = array_filter($teaSeriesMenus, $filter);
            $signatureMenus = array_filter($signatureMenus, $filter);
        }

        return view('menu', compact(
            'nusantaraMenus',
            'asiaMenus',
            'westernMenus',
            'riceBowlMenus',
            'appetizerMenus',
            'milkCoffeeMenus',
            'teaSeriesMenus',
            'signatureMenus'
        ));
    }
}
