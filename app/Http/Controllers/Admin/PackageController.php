<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PackageController extends Controller
{
    public function index()
    {
        $packages = Package::latest()->get();
        return view('admin.packages.index', compact('packages'));
    }

    public function create()
    {
        return view('admin.packages.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'location' => 'required',
            'price' => 'required|numeric',
            'image' => 'required',
            'description' => 'required',
        ]);

        Package::create([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'location' => $request->location,
            'price' => $request->price,
            'image' => $request->image,
            'description' => $request->description,
        ]);

        return redirect()->route('admin.packages.index')->with('success', 'Paket berhasil ditambah!');
    }

    // Fungsi edit, update, destroy bisa kita lanjut nanti setelah ini jalan
}
