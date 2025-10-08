<?php

namespace App\Http\Controllers;

use App\Model\Kit;
use Illuminate\Http\Request;

class KidController extends Controller
{
    public function index()
    {
        $kids = Kit::all();
        return view('kids.index', compact('kids'));
    }

    public function create()
    {
        return view('kids.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'parent_name' => 'required|string|max:255',
            'age' => 'required|integer|min:0'
        ]);

        Kit::create($request->all());

        return redirect()->route('kids.index')
            ->with('success', 'Kid created successfully.');
    }
}