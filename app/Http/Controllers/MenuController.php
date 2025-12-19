<?php

namespace App\Http\Controllers;

use App\Models\Menu;

class MenuController extends Controller
{
    public function index()
    {
        return view('menu', [
            'nusantaraMenus'  => Menu::where('category', 'nusantara')->get(),
            'asiaMenus'       => Menu::where('category', 'asia')->get(),
            'westernMenus'    => Menu::where('category', 'western')->get(),
            'riceBowlMenus'   => Menu::where('category', 'ricebowl')->get(),
            'appetizerMenus'  => Menu::where('category', 'appetizer')->get(),
            'milkCoffeeMenus' => Menu::where('category', 'milkcoffee')->get(),
            'teaSeriesMenus'  => Menu::where('category', 'teaseries')->get(),
            'signatureMenus'  => Menu::where('category', 'signature')->get(),
        ]);
    }
}
