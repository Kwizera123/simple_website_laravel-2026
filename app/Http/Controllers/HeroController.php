<?php

namespace App\Http\Controllers;

use App\Models\Hero;
use Illuminate\Http\Request;

class HeroController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $heroes = Hero::latest()->get();
        return view('backend.heroes.index', compact('heroes'));
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.heroes.create');
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|min:3|max:255',
            'link' => 'required|min:3|max:100',
            'content' => 'required|min:10',
        ],
        [
            'title.required' => 'The title field is required.',
            'link.required' => 'The link field is required.',
            'content.required' => 'The content can not be empty.',
        ]);
        Hero::create($request->only([
            'title',
            'link',
            'content'
        ]));

        return redirect()->route('heroes.index')
        ->with('success', 'Hero Created Successfully.');
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Hero $hero)
    {
        return view('backend.heroes.show', compact('hero'));
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Hero $hero)
    {
        return view('backend.heroes.edit', compact('hero'));
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Hero $hero)
    {       
        $request->validate([
            'title' => 'required|min:3|max:255',
            'link' => 'required|min:3|max:100',
            'content' => 'required|min:10',
        ],
        [
            'title.required' => 'The title field is required.',
            'link.required' => 'The link field is required.',
            'content.required' => 'The content can not be empty.',
        ]);
        $hero->update($request->only([
            'title',
            'link',
            'content'
        ]));
        return redirect()->route('heroes.index')
        ->with('success', 'Hero Updated Successfully.');
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Hero $hero)
    {
        $hero->delete();
        return redirect()->route('heroes.index')
        ->with('success', 'Hero Deleted Successfully.');
        //
    }
}
