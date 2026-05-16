<?php

namespace App\Http\Controllers;

use App\Models\BarangayOfficial; // Correct namespace
use Illuminate\Http\Request;

class OfficialController extends Controller
{
    public function index()
    {
        // Correct usage
        $officials = BarangayOfficial::all();
        
        return view('officials.index', compact('officials'));
    }

    public function show(BarangayOfficial $official) // Dependency injection
    {
        return view('officials.show', compact('official'));
    }

    public function create()
    {
        return view('officials.create');
    }

    public function store(Request $request)
    {
        // Correct usage
        $official = BarangayOfficial::create($request->all());
        
        return redirect()->route('officials.index');
    }
}