<?php

namespace App\Http\Controllers;

class SiteController extends Controller
{
    public function index()
    {

        $name ="Pedro";
        $habits = [
            'Drink water',
            'Go to the gym',
            'Read a book',
        ];
        return view('home', [
            'name' => $name,
            'habits' => $habits,
        ]);
    }
}
