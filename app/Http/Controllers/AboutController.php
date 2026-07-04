<?php

namespace App\Http\Controllers;

use App\Models\About;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $abouts = About::latest()->get();
        return view('backend.abouts.index', compact('abouts'));
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.abouts.create');
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {   
         $request->validate([
            'title' => 'required|min:3|max:255',
            'content' => 'required|min:10',
        ],
        [
            'title.required' => 'The title field is required.',
            'content.required' => 'The content can not be empty.',
        ]);

        About::create($request->only([
            'title',
            'content'
        ]));

        return redirect()->route('abouts.index')
        ->with('success', 'About Created Successfully.');
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(About $about)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(About $about)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, About $about)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(About $about)
    {
        //
    }
}
