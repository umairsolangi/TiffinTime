<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Seller;
use Illuminate\Http\Request;



class AdminController extends Controller
{
    public function dashboard()
    {
        $pendingSellers = Seller::where('accountIsApproved', 0)->where('is_deleted', 0)->get();
        $approvedSellers = Seller::where('accountIsApproved', 1)->where('is_deleted', 0)->count();
        $rejectedSellers = Seller::where('is_deleted', 1)->count();

        return view('admin.dashboard', compact('pendingSellers', 'approvedSellers', 'rejectedSellers'));
    }
public function approveSeller($id)
    {
        $seller = Seller::find($id);
        $seller->accountIsApproved = 1;
        $seller->save();

        return redirect()->route('admin.sellers')->with('status', 'Seller approved successfully.');
    }

public function manageSellers()
    {
        $sellers = Seller::paginate(10);
        return view('admin.sellers', compact('sellers'));
    }
    public function rejectSeller($id)
    {
        $seller = Seller::find($id);
        $seller->is_deleted = 1;
        $seller->save();

        return redirect()->route('admin.sellers')->with('status', 'Seller rejected and deleted.');
    }
}
