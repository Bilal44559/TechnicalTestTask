<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            $vendorCount = User::where('role', 'vendor')->count();
            $totalProductCount = Product::count();
            $pendingCount = Product::where('status', 'pending')->count();
            $approvedCount = Product::where('status', 'approved')->count();
            $rejectedCount = Product::where('status', 'rejected')->count();

            return view('dashboard', [
                'vendorCount' => $vendorCount,
                'totalProductCount' => $totalProductCount,
                'pendingCount' => $pendingCount,
                'approvedCount' => $approvedCount,
                'rejectedCount' => $rejectedCount,
            ]);
        } 
        elseif ($user->role === 'vendor') {
            $myProductCount = Product::where('user_id', $user->id)->count(); 
            return view('dashboard', ['myProductCount' => $myProductCount]);
        }

        return view('dashboard');
    }
}