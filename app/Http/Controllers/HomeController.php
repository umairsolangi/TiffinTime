<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Seller;
use Illuminate\Support\Facades\Log;


class HomeController extends Controller
{
    public function showHomePage()
    {
        $sellers = Seller::where('is_deleted', false)->where('accountIsApproved', 1)->get();
        return view('home', compact('sellers'));
    }

    
    public function index()
    {   
        // PHP error log method
        Log::info('Session data:', session()->all());
        $sellers = Seller::where('is_deleted', false)->where('accountIsApproved', 1)->get(); 
        return view('home', compact('sellers'));
    }
}
