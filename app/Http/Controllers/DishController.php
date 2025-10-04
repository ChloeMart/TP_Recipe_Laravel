<?php

namespace App\Http\Controllers;

use App\Models\Dish;
use App\Http\Requests\UpdateDishRequest;
use App\Models\User;
use App\Notifications\CreateDishesNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class DishController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) : RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required',
            'description' => 'required|max:2048',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'likes' => 'required',
            'liked' => 'required',
        ]);
        return redirect('/home');
    }

    /**
     * Display the specified resource.
     */
    public function show(Dish $dish)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Dish $dish)
    {

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateDishRequest $request, Dish $dish)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Dish $dish)
    {
        //
    }

    public function liked(int $id)
    {
        $dish = Dish::find($id);
        $dish->liked = !$dish->liked;
        if ($dish->liked)
        {
            $dish->likes++;
        } else
        {
            $dish->likes--;
        }
        $dish->save();
        return redirect('home');
    }

    public function createDish(Request $request)
    {
        $user = User::find(Auth::user()->id);
        $dish = new Dish([
            'title' => $request->input('title'),
            'recipe' => $request->input('recipe'),
            'likes' => 0,
            'image' => null,
            'liked' => false,
        ]);
        $user->dishes()->create([
            'title' => $dish->title,
            'recipe' => $dish->recipe,
            'likes' => $dish->likes,
            'image' => $dish->image,
            'liked' => $dish->liked,
        ]);
        $user->notify(new CreateDishesNotification($dish));
        return redirect('home');
    }

    public function seeDish(int $id)
    {
        $dish = Dish::find($id);
        return view('formDish', compact('dish'));
    }
}
