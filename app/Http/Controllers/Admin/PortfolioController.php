<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Portfolio;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $portfolios = Portfolio::all();

        return view('admin.portfolios.index', compact('portfolios'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.portfolios.create');
    }

    /**
     * Store a newly created resource in storage.
     */
  public function store(Request $request)
{
    $request->validate([
        'titre' => 'required|max:255',
        'categorie' => 'required|max:255',
        'description' => 'required',
        'image' => 'required|max:255',
    ]);

    Portfolio::create([
        'titre' => $request->titre,
        'categorie' => $request->categorie,
        'description' => $request->description,
        'image' => $request->image,
    ]);

    return redirect()->route('portfolios.index')
                     ->with('success', 'Portfolio ajouté avec succès.');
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
        $portfolio = Portfolio::findOrFail($id);

    return view('admin.portfolios.edit', compact('portfolio'));
    }

    /**
     * Update the specified resource.
     */
    public function update(Request $request, string $id)
    {
         $request->validate([
        'titre' => 'required|max:255',
        'categorie' => 'required|max:255',
        'image' => 'required|max:255',
    ]);

    $portfolio = Portfolio::findOrFail($id);

    $portfolio->update([
        'titre' => $request->titre,
        'categorie' => $request->categorie,
        'image' => $request->image,
    ]);

    return redirect()->route('portfolios.index')
        ->with('success', 'Portfolio modifié avec succès.');
    }

    /**
     * Remove the specified resource.
     */
    public function destroy(string $id)
    {
        $portfolio = Portfolio::findOrFail($id);

    $portfolio->delete();

    return redirect()->route('portfolios.index')
        ->with('success', 'Portfolio supprimé avec succès.');
    }
}