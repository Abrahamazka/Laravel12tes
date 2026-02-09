<?php

namespace App\Http\Controllers;

use App\Models\etalase; 

use Illuminate\View\View;

use Illuminate\Http\Request;

use Illuminate\Http\RedirectResponse;

use Illuminate\Support\Facades\Storage;

class etalasescontroller extends Controller
{
    /**
     * index
     * 
     * @return void
     */
    
    public function index() : View
    {
      $etalases = etalase::latest()->paginate(10);

    return view('etalases.index', compact('etalases'));
    }

    /**
     * create
     * 
     * @return view
     */   
    public function create() : View
    {
      return view('etalases.create');
    }
    /**
     * store
     *
     * @param  mixed $request
     * @return RedirectResponse
     */
    public function store(Request $request) : RedirectResponse
    {
      $request->validate( [ 
            'image'         => 'required|image|mimes:jpeg,jpg,png|max:32768',
            'name'         => 'required|min:3',
            'description'   => 'required|min:10',
            'price'         => 'required|numeric',
            'stock'         => 'required|numeric'
            ]);

      $image = $request->file('image');
      $image->storeAs('etalases', $image->hashName());
    
     etalase::create([
      'image'      => $image->hashName(),
      'name'       => $request->name,
      'description'=> $request->description,
      'price'      => $request->price,
      'stock'      => $request->stock
     ]);
    
     return redirect()->route('etalases.index')->with('success','Wow, Data baru masuk nih!');
    
    }

    /**
     * show
     *
     * @param  mixed $id
     * @return View
     */
    public function show($id) : View
    {
      $etalase = etalase::findOrFail($id);

      return view('etalases.show', compact('etalase'));
    }
    /**
     * edit
     * 
     * @param  mixed $id
     * @return View
     *
     */
    public function edit($id) : View
    {
      $etalase = etalase::findOrFail($id);

      return view('etalases.edit', compact('etalase'));
    }

    /** 
     * 
     * update
     * 
     * @param  mixed $request
     * @param  mixed $id
     * @return RedirectResponse
     */

    public function update(Request $request, $id) : RedirectResponse 
    {
      $request->validate( [
            'name'         => 'required|min:3',
            'description'   => 'required|min:10',
            'price'         => 'required|numeric',
            'stock'         => 'required|numeric'
            ]);  
        
      $etalase = etalase::findOrFail($id);  

      if ($request->hasFile('image')) {
          Storage::delete('etalases/'.$etalase->image);

          $image = $request->file('image');
          $image->storeAs('etalases', $image->hashName());

          $etalase->update([
              'image'      => $image->hashName(),
              'name'       => $request->name,
              'description'=> $request->description,
              'price'      => $request->price,
              'stock'      => $request->stock
          ]);
      } else {
          $etalase->update([
              'name'       => $request->name,
              'description'=> $request->description,
              'price'      => $request->price,
              'stock'      => $request->stock
          ]);
      }
      return redirect()->route('etalases.index')->with('success','Yay, Data berhasil diupdate!');
    }
        /**
     * destroy
     *
     * @param  mixed $id
     * @return RedirectResponse
     */
    public function destroy($id): RedirectResponse
    {
        $etalase = etalase::findOrFail($id);

        Storage::delete('etalases/'. $etalase->image);

        $etalase->delete();

        return redirect()->route('etalases.index')->with(['success' => 'Data Berhasil Dihapus!']);
    }
}
