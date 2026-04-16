<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Ecommerce extends Controller
{
       public function List_Cars()
    {
        $mycars=[
            [
                'id' => 1,
                'name' => 'Toyota Camry',
                'price' => 120000,
                'brand' => 'Toyota',
                'status' => 'New',
                'image' => asset('images/sliver-metallic-color-sport-car-driving-with-high-speed-road.jpg')
            ],
            [
                'id' => 2,
                'name' => 'BMW X5',
                'price' => 250000,
                'brand' => 'BMW',
                'status' => 'Used',
                'image' => asset('images/black-luxury-sport-car-driving-accross-forest.jpg')
            ],
            [
                'id' => 3,
                'name' => 'Mercedes S-Class',
                'price' => 400000,
                'brand' => 'Mercedes',
                'status' => 'New',
                'image' => asset('images/front-view-black-luxury-sedan-road.jpg')
            ]
        ];

        return view('cars', compact('mycars'));
    }
}

