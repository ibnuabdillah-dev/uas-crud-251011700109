<?php

namespace App\Http\Controllers;

use App\Models\Lapangan;
use App\Models\Profile;

class HomeController extends Controller
{
    public function index()
    {
        $lapangans = Lapangan::latest()->take(6)->get();
        $profile = Profile::first();

        return view('home', compact('lapangans', 'profile'));
    }

    public function lapangan()
    {
        $lapangans = Lapangan::latest()->paginate(9);
        $profile = Profile::first();

        return view('lapangan.index', compact('lapangans', 'profile'));
    }

    public function detail(Lapangan $lapangan)
    {
        $profile = Profile::first();

        return view('lapangan.detail', compact('lapangan', 'profile'));
    }
}