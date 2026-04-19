<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Image;
use App\Models\Resort;
use Illuminate\Support\Facades\Validator;

class ImageController extends Controller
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
    public function create($resort_id) 
    {
        return view('images/create')->with('resort_id', $resort_id);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, $resort_id) 
    {
        $request->validate(['image' => 'required|image'], [
            'image.required' => 'Необхідно обрати зображення',
            'image.image' => 'Файл має бути картинкою'
        ]);

        $file = $request->file('image');
        $filename = Str::random(8) . '.' . $file->getClientOriginalExtension();
        $file->move('assets/images/', $filename);

        $image = new Image();
        $image->resort_id = $resort_id; // Прив'язка до курорту [cite: 364]
        $image->description = $request->get('description');
        $image->image = $filename;
        $image->save();

        return redirect()->route('resorts.show', $resort_id);
    }

    /**
 * Переміщення зображення до іншого альбому (курорту)
 */
public function move(Request $request, $id)
{
    $rules = [
        'new_album' => 'required|numeric|exists:resorts,id'
    ];
    
    $validator = Validator::make($request->all(), $rules);
    
    if ($validator->fails()) {
        return back();
    }

    $image = Image::find($id);

    $image->resort_id = $request->get('new_album');

    $image->save();

    return redirect()->route('resorts.show', $image->resort_id);
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $image = Image::find($id);

        $resort_id = $image->resort_id;

        $image->delete();

        return redirect()->route('resorts.show', $resort_id)
                        ->with('success', 'Фото успішно видалено');
}
}
