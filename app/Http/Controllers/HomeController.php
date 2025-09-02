<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Classroom;
use App\Models\Game;

class HomeController extends Controller
{
    public function index()
    {
        $classrooms = Classroom::all();
        $publishedGames = Game::where('status', 'published')
            ->with(['classroom'])
            ->take(6)
            ->get();
            
        return view('home', compact('classrooms', 'publishedGames'));
    }

    public function about()
    {
        return view('about');
    }

    public function contact()
    {
        return view('contact');
    }
}
