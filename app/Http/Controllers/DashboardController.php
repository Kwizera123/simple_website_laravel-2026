<?php

namespace App\Http\Controllers;


use App\Models\Dashboard;
use Illuminate\Http\Request;
use App\Models\Title;
use App\Models\Post;
use App\Models\Hero;
use App\Models\About;
use App\Models\Contact;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $totalPosts = Post::count();
        $totalStudent = Post::count();
        $totalHero = Hero::count();
        $totalAbout = About::count();
        $totalContact = Contact::count();
        //

        return view("dashboard.index", compact('totalPosts', 'totalStudent', 'totalHero', 'totalAbout', 'totalContact'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Dashboard $dashboard)
    {
         return view('dashboard.edit', compact('title'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Dashboard $dashboard)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Dashboard $dashboard)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Dashboard $dashboard)
    {
        //
    }
}
