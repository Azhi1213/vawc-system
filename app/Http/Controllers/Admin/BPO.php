<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BPO extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $bpos = BPO::all();
        return view('admin.bpo.index', compact('bpos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.bpo.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Example validation
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'details' => 'nullable|string',
        ]);

        BPO::create($validated);

        return redirect()->route('admin.bpo.index')->with('success', 'BPO record created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $bpo = BPO::findOrFail($id);
        return view('admin.bpo.show', compact('bpo'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $bpo = BPO::findOrFail($id);
        return view('admin.bpo.edit', compact('bpo'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $bpo = BPO::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'details' => 'nullable|string',
        ]);

        $bpo->update($validated);

        return redirect()->route('admin.bpo.index')->with('success', 'BPO record updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $bpo = BPO::findOrFail($id);
        $bpo->delete();

        return redirect()->route('admin.bpo.index')->with('success', 'BPO record deleted successfully.');
    }

    /**
     * Download BPO details (custom method).
     */
    public function download($id)
    {
        $bpo = BPO::findOrFail($id);
        // Logic for download here
        return response()->download(storage_path('app/public/bpo/' . $bpo->file));
    }

    /**
     * Print BPO details (custom method).
     */
    public function print($id)
    {
        $bpo = BPO::findOrFail($id);
        return view('admin.bpo.print', compact('bpo'));
    }

    /**
     * Update BPO status (custom method).
     */
    public function updateStatus(Request $request, $id)
    {
        $bpo = BPO::findOrFail($id);
        $bpo->status = $request->input('status');
        $bpo->save();

        return redirect()->route('admin.bpo.index')->with('success', 'Status updated successfully.');
    }
}
