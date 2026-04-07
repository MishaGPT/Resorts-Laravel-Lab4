<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Resort;
use Illuminate\Support\Str;

class ToursController extends Controller
{
    public function index() {
        $resorts = Resort::all();
        return view('tours', [
            'resorts' => $resorts,
            'pageTitle' => 'Наші найкращі курорти'
        ]);
    }

    public function create() {
        return view('resorts/create');
    }

    public function store(Request $request) {
        $resort = new Resort();
        $resort->name = $request->name;
        $resort->description = $request->description;
        $resort->price = $request->price;
        $resort->long_description = $request->long_description; 

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = Str::random(8) . '.' . $file->getClientOriginalExtension();
            $file->move('assets/resorts/', $filename);
            $resort->image = $filename;
        }

        $resort->save();
        return redirect('/tours');
    }

    public function bookingForm($id) {
        $resort = Resort::find($id);
        return view('resorts/booking', compact('resort'));
    }

    public function storeBooking(Request $request) {
        return view('resorts/success');
    }
}