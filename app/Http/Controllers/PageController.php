<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\About;
use App\Models\Contact;

class PageController extends Controller
{
    //
    public function home()
    {
        $students = Student::all();

        $name = "Sinapy Kwizera";
        $email = "sinapy@example.com";
        $age = 30;
        return view("home", compact("name", "email", "age","students"));
    }

    public function about()
    {
        $abouts = About::latest()->get();

        return view("about", compact("abouts"));
    }

    public function contact()
    {
        return view("contact");
    }
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|min:3|max:255',
            'email' => 'required|email',
            'subject' => 'required|min:3|max:255',
            'message' => 'required|min:10',
        ],
        [
            'name.required' => 'The name field is required.',
            'email.required' => 'The email field is required.',
            'subject.required' => 'The subject field is required.',
            'message.required' => 'The message field is required.',
        ]);

        Contact::create($request->only([
            'name',
            'email',
            'subject',
            'message'
        ]));

        return view('contact')
        ->with('success', 'Message Sent Successfully.');
    }   
}
