<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, $resort_id)
{
    $request->validate([
        'user_name' => 'required|min:2',
        'comment' => 'required',
        'rating' => 'required|integer|between:1,5'
    ]);

    \App\Models\Review::create([
        'resort_id' => $resort_id,
        'user_name' => $request->user_name,
        'comment' => $request->comment,
        'rating' => $request->rating
    ]);

    return back()->with('success', 'Дякуємо за ваш відгук!');
}
}
