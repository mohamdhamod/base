<?php

namespace App\Http\Controllers;

use App\Models\Specialty;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified'])->only(['']);
    }

    /**
     * Show the application dashboard.
     */
    public function index(Request $request)
    {
        try {
            // Stats for home page
            $stats = [
                'users_count' => User::count(),
                'specialties_count' => Specialty::count(),
            ];
            
            // Featured specialties
            $featuredSpecialties = Specialty::take(8)
                ->get();

            return view('home.index', compact('stats', 'featuredSpecialties'));
        } catch (\Exception $e) {
            Log::error('HomeController index error: ' . $e->getMessage());
            
            // Fallback with minimal data
            return view('home.index', [
                'stats' => ['users_count' => 0, 'specialties_count' => 0],
                'featuredSpecialties' => collect([]),
            ]);
        }
    }

    /**
     * Check user login status
     */
    public function checkLoginStatus(): JsonResponse
    {
        return response()->json([
            'authenticated' => auth()->check(),
            'login_url' => route('login'),
            'register_url' => route('register'),
        ]);
    }

}

