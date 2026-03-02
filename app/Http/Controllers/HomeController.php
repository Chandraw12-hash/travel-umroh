<?php

namespace App\Http\Controllers;

use App\Models\Package;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Ambil package terbaru (urutan terbaru di atas)
        $packages = Package::latest()->get();

        // Testimonial dummy untuk landing page
        $testis = [
            [
                'text' => 'Pelayanan sangat memuaskan dan tripnya luar biasa!',
                'name' => 'Andi Pratama',
                'job'  => 'Entrepreneur'
            ],
            [
                'text' => 'Tour guide ramah dan hotelnya nyaman banget.',
                'name' => 'Siti Rahma',
                'job'  => 'Content Creator'
            ],
            [
                'text' => 'Best travel experience yang pernah saya rasakan.',
                'name' => 'Rizky Maulana',
                'job'  => 'Software Engineer'
            ],
        ];

        return view('pages.home', [
            'packages' => $packages,
            'testis'   => $testis,
        ]);
    }


    public function show($slug)
    {
        // Ambil detail package berdasarkan slug
        $package = Package::where('slug', $slug)->firstOrFail();

        return view('pages.detail', [
            'package' => $package
        ]);
    }
}
