<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;



class ServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $services = Service::all();

    return view('admin.services.index', compact('services'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         return view('admin.services.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
          $request->validate([
        'titre' => 'required|max:255',
        'description' => 'required',
        'icone' => 'nullable|max:255',
    ]);

    Service::create([
        'titre' => $request->titre,
        'description' => $request->description,
        'icone' => $request->icone,
    ]);

   return redirect()->route('services.index')
    ->with('success', 'Service ajouté avec succès.');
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
            $service = Service::findOrFail($id);

    return view('admin.services.edit', compact('service'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
          $request->validate([
        'titre' => 'required|max:255',
        'description' => 'required',
        'icone' => 'nullable|max:255',
    ]);

    $service = Service::findOrFail($id);

    $service->update([
        'titre' => $request->titre,
        'description' => $request->description,
        'icone' => $request->icone,
    ]);

    return redirect()->route('services.index')
        ->with('success', 'Service modifié avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         $service = Service::findOrFail($id);

    $service->delete();

    return redirect()->route('services.index')
        ->with('success', 'Service supprimé avec succès.');
    }
}
