<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Resort;
use App\Models\Image; // Додано для Лаби 6
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;

class ToursController extends Controller
{
    /**
     * Головна сторінка: список усіх курортів
     */
    public function index() 
    {
        $resorts = Resort::all(); 
        return view('tours', [
            'resorts' => $resorts,
            'pageTitle' => 'Популярні напрямки'
        ]);
    }

    /**
     * Сторінка створення нового курорту
     */
    public function create()
    {
        return view('resorts.create');
    }

    /**
     * Збереження нового курорту (Лаба 5: Валідація)
     */
    public function store(Request $request) 
    {
        $rules = [
            'name' => 'required|min:3',
            'description' => 'required',
            'price' => 'required|numeric',
            'image' => 'required|image',
            'long_description' => 'required'
        ];

        $messages = [
            'name.required' => 'Назва туру не може бути пустою.',
            'name.min' => 'Назва має містити хоча б 3 символи.',
            'price.numeric' => 'Ціна повинна бути числом.',
            'image.image' => 'Обраний файл повинен бути зображенням.'
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return redirect('resorts.create')
                ->withErrors($validator)
                ->withInput();
        }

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

    /**
     * Сторінка одного курорту (Лаба 6: вивід галереї фото)
     */
    public function show($id)
    {
        $resort = Resort::with('images')->find($id); // Завантажуємо разом із фото
        $allResorts = Resort::all(); // Потрібно для списку переміщення фото
        
        return view('resorts/show', [
            'resort' => $resort,
            'resorts' => $allResorts 
        ]);
    }

    /**
     * Сторінка редагування
     */
    public function edit($id)
    {
        $resort = Resort::find($id);
        return view('resorts/edit', compact('resort'));
    }

    /**
     * Оновлення даних (Лаба 5: Валідація)
     */
    public function update(Request $request, $id)
    {
        $rules = [
            'name' => 'required|min:3',
            'description' => 'required',
            'price' => 'required|numeric',
            'image' => 'nullable|image',
            'long_description' => 'required'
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

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = Str::random(8) . '.' . $file->getClientOriginalExtension();
            $file->move('assets/resorts/', $filename);
            $resort->image = $filename;
        }

        $resort->save();
        return redirect('/tours');
    }

    /**
     * Видалення курорту
     */
    public function destroy($id)
    {
        $resort = Resort::find($id);
        $resort->delete();
        return redirect('/tours');
    }

    /**
     * Форма бронювання
     */
    public function bookingForm($id)
    {
        $resort = Resort::find($id);
        return view('resorts/booking', compact('resort'));
    }

    /**
     * Обробка бронювання
     */
    public function storeBooking(Request $request)
    {
        // Тут може бути логіка збереження в базу або відправки на пошту
        return view('resorts/success');
    }
}