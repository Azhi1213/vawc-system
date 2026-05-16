<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bpo;
use Illuminate\Http\Request;

class BPOController extends Controller
{
    public function index()
    {
        $bpos = Bpo::all();
        return view('admin.bpo.index', compact('bpos'));
    }

    public function show($id)
    {
        $bpo = Bpo::findOrFail($id);
        return view('admin.bpo.show', compact('bpo'));
    }
}
