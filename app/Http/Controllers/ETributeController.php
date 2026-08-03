<?php

namespace App\Http\Controllers;

use App\Models\Tribute;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class ETributeController extends Controller
{
    /**
     * Display the E-Tribute landing page
     */
    public function index()
    {
        // Total Tributes
        $totalTributes = Tribute::count();

        // Display Count
        $displayCount = ($totalTributes > 0) ? $totalTributes : 1245678;

        // Colors
        $colors = [
            'bg-amber-700',
            'bg-red-700',
            'bg-green-700',
            'bg-blue-700',
            'bg-purple-700',
            'bg-teal-700'
        ];

        // Latest Live Tributes
        $liveTributes = Tribute::latest()
            ->take(10)
            ->get()
            ->map(function ($tribute, $index) use ($colors) {

                // Default Time
                $time = 'अभी-अभी';

                if (!empty($tribute->created_at)) {

                    $seconds = $tribute->created_at->diffInSeconds(now());

                    if ($seconds < 60) {

                        $time = 'अभी-अभी';

                    } else {

                        $time = $tribute->created_at->diffForHumans();

                        // Replace words
                        $time = str_replace(
                            [
                                ' minute ago',
                                ' minutes ago',
                                ' hour ago',
                                ' hours ago',
                                ' day ago',
                                ' days ago',
                                ' week ago',
                                ' weeks ago',
                                ' month ago',
                                ' months ago',
                                ' year ago',
                                ' years ago'
                            ],
                            [
                                ' min ago',
                                ' mins ago',
                                ' hour ago',
                                ' hours ago',
                                ' day ago',
                                ' days ago',
                                ' week ago',
                                ' weeks ago',
                                ' month ago',
                                ' months ago',
                                ' year ago',
                                ' years ago'
                            ],
                            $time
                        );
                    }
                }

                return [
                    'name' => $tribute->name,
                    'location' => $tribute->location,
                    'time' => $time,
                    'color' => $colors[$index % count($colors)],
                ];
            });

        return view('etribute.landing', [
            'totalTributes' => $displayCount,
            'liveTributes'  => $liveTributes
        ]);
    }

    /**
     * Get live tributes for AJAX updates
     */
    public function getLiveTributes()
    {
        $tributes = Tribute::latest()->take(6)->get()->map(function ($tribute) {
            $colors = ['bg-amber-700', 'bg-red-700', 'bg-green-700', 'bg-blue-700', 'bg-purple-700', 'bg-teal-700'];
            
            return [
                'id' => $tribute->id,
                'name' => $tribute->name,
                'location' => $tribute->location,
                'time' => $tribute->created_at ? $tribute->created_at->diffForHumans() : 'Just Now',
                'color' => $colors[array_rand($colors)],
                'is_live' => $tribute->created_at ? $tribute->created_at->gt(Carbon::now()->subMinutes(5)) : true,
            ];
        });

        return response()->json([
            'success' => true,
            'tributes' => $tributes,
            'total' => Tribute::count()
        ]);
    }

    /**
     * Display certificate page
     */
    public function download($id)
    {
        $tribute = Tribute::findOrFail($id);

        $pdf = Pdf::loadView('certificate.certificate', compact('tribute'))
                  ->setPaper('a4', 'landscape');

        return $pdf->download('Shradhanjali-Certificate.pdf');
    }

    public function submit(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'mobile' => 'required',
            'location' => 'required',
            'message' => 'nullable'
        ]);

        $tribute = Tribute::create([
            'name' => $request->name,
            'mobile' => $request->mobile,
            'location' => $request->location,
            'message' => $request->message,
        ]);

        // Total Count
        $totalTributes = Tribute::count();

        $colors = [
            'bg-amber-700',
            'bg-red-700',
            'bg-green-700',
            'bg-blue-700',
            'bg-purple-700',
            'bg-teal-700'
        ];

        $liveTributes = Tribute::latest()
            ->take(10)
            ->get()
            ->map(function($tribute, $index) use ($colors){

                return [
                    'name' => $tribute->name,
                    'location' => $tribute->location,
                    'time' => 'अभी-अभी',
                    'color' => $colors[$index % count($colors)]
                ];

            });

        return response()->json([
            'success' => true,
            'message' => 'Tribute submitted successfully',

            'tribute' => [
                'id' => $tribute->id,
                'name' => $tribute->name,
                'location' => $tribute->location
            ],

            'totalTributes' => $totalTributes,
            'liveTributes' => $liveTributes
        ]);
    }

    public function message()
    {
        return view('etribute.cm-message');
    }

    public function biography()
    {
        return view('etribute.biography');
    }

    public function about()
    {
        return view('etribute.about');
    }

    public function gallery()
    {
        return view('etribute.gallery');
    }

    public function contact()
    {
        return view('etribute.contact');
    }
}
