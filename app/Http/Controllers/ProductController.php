<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = [
            ['name' => 'Бутыль воды 19 л (одноразовая)', 'description' => 'Свежая питьевая вода для дома и офиса.', 'price' => 250, 'image' => 'images/product119l-removebg-preview.png'],
            ['name' => 'Бутыль 19 л ПЭТ/ПЭК', 'description' => 'Укреплённая бутылка для многократного использования.', 'price' => 300, 'image' => 'images/product19cooler-removebg-preview.png'],
            ['name' => 'Бутыль 19 л + пломба', 'description' => 'Многоразовая тара в идеальном состоянии.', 'price' => 350, 'image' => 'images/water5-removebg-preview.png'],
            ['name' => 'Вода 5 — 10 литров', 'description' => 'Удобный вариант для квартир и небольших офисов.', 'price' => '80–120', 'image' => 'images/water19multi-removebg-preview.png'],
            ['name' => 'Кулеры', 'description' => 'Настольные и напольные модели в наличии.', 'price' => 'от 3500', 'image' => 'images/cooler-removebg-preview.png'],
            ['name' => 'Помпы для воды', 'description' => 'Ручные и электрические помпы под 19 литров.', 'price' => 'от 300', 'image' => 'images/pump-removebg-preview.png'],
            ['name' => 'Аксессуары', 'description' => 'Стойки, держатели, крышки, диспенсеры.', 'price' => 'от 100', 'image' => 'images/accessories-removebg-preview.png'],
        ];

        return view('water', compact('products'));
    }
}
