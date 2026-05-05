<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Resort;
use App\Models\Image; 
use App\Models\SpecialOffer; // Додав імпорт моделі оферів
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;

class ToursController extends Controller
{
    /**
     * Головна сторінка з пошуком та спецпропозиціями
     */
    public function index(Request $request)
    {
        $query = Resort::query();

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $resorts = $query->get();
        $specialOffers = SpecialOffer::all(); 

        return view('tours', [
            'resorts' => $resorts,
            'specialOffers' => $specialOffers,
            'pageTitle' => 'Популярні напрямки'
        ]);
    }

    /**
     * Чиста сторінка "Всі тури" без зайвих блоків
     */
    public function allTours()
    {
        $resorts = Resort::all();
        
        return view('all_tours', [
            'resorts' => $resorts,
            'pageTitle' => 'Всі тури'
        ]);
    }

    public function create()
    {
        return view('resorts.create');
    }

    /**
     * Збереження (Додано нові поля круїзу)
     */
    public function store(Request $request) 
    {
        $rules = [
            'name' => 'required|min:3',
            'description' => 'required',
            'price' => 'required|numeric',
            'image' => 'required|image',
            'long_description' => 'required',
            // Валідація нових полів
            'ship_name' => 'nullable|string',
            'ship_class' => 'nullable|string',
            'itinerary' => 'nullable|string'
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return redirect()->route('resorts.create')
                ->withErrors($validator)
                ->withInput();
        }

        $resort = new Resort();
        $resort->name = $request->name;
        $resort->description = $request->description;
        $resort->price = $request->price;
        $resort->long_description = $request->long_description;
        
        // Збереження нових полів
        $resort->ship_name = $request->ship_name;
        $resort->ship_class = $request->ship_class;
        $resort->itinerary = $request->itinerary;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = Str::random(8) . '.' . $file->getClientOriginalExtension();
            $file->move('assets/resorts/', $filename);
            $resort->image = $filename;
        }

        $resort->save();
        return redirect('/tours');
    }

    public function show($id)
    {
        $resort = Resort::with(['images', 'reviews'])->find($id); // Додав завантаження відгуків
        $allResorts = Resort::all(); 
        
        return view('resorts/show', [
            'resort' => $resort,
            'resorts' => $allResorts 
        ]);
    }

    public function edit($id)
    {
        $resort = Resort::find($id);
        return view('resorts/edit', compact('resort'));
    }

    /**
     * Оновлення (Додано нові поля круїзу)
     */
    public function update(Request $request, $id)
    {
        $rules = [
            'name' => 'required|min:3',
            'description' => 'required',
            'price' => 'required|numeric',
            'image' => 'nullable|image',
            'long_description' => 'required',
            'ship_name' => 'nullable|string',
            'ship_class' => 'nullable|string',
            'itinerary' => 'nullable|string'
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return redirect()->route('resorts.edit', $id)
                ->withErrors($validator)
                ->withInput();
        }

        $resort = Resort::find($id);
        $resort->name = $request->name;
        $resort->description = $request->description;
        $resort->price = $request->price;
        $resort->long_description = $request->long_description;
        
        // Оновлення нових полів
        $resort->ship_name = $request->ship_name;
        $resort->ship_class = $request->ship_class;
        $resort->itinerary = $request->itinerary;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = Str::random(8) . '.' . $file->getClientOriginalExtension();
            $file->move('assets/resorts/', $filename);
            $resort->image = $filename;
        }

        $resort->save();
        return redirect('/tours');
    }

    public function destroy($id)
    {
        $resort = Resort::find($id);
        $resort->delete();
        return redirect('/tours');
    }

    public function bookingForm($id)
    {
        $resort = Resort::find($id);
        return view('resorts/booking', compact('resort'));
    }

    public function storeBooking(Request $request)
    {
        return view('resorts/success');
    }
}