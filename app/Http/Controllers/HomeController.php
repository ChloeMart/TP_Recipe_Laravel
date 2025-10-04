<?php

namespace App\Http\Controllers;

use App\Models\Dish;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $dishes = Dish::paginate(6);
        return view('home', compact('dishes'));
    }
}
