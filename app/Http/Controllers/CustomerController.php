<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Voucher;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $customers = User::where('is_admin', '0')->paginate(10);
            return view('admin.pelanggan', compact('customers'));

        } catch (\Exception $e) {
            // Handle exception if needed
            dd($e->getMessage());
        }
    }

    public function userIndex()
    {
        $feedbacks = Auth::user()->feedbacks()->orderBy('created_at', 'desc')->paginate(10);
        $purchases = Auth::user()->sales()->orderBy('created_at', 'desc')->paginate(10);
        $vouchers = Voucher::all();
        $claimedIds = Auth::user()->claimedPromos->pluck('id')->toArray();

        return view('customer.dashboard', compact('feedbacks', 'purchases','vouchers','claimedIds'));
    }


    public function showDetails(User $customer){
        $transactions = $customer->sales()->orderBy('created_at', 'desc')->paginate(15);
        $avgSales = $customer->sales()->avg('sales_total');
        $oldestSale = Carbon::parse($customer->sales()->min('created_at'));
        $latestSale = Carbon::parse($customer->sales()->max('created_at')) ;
        $clv = $oldestSale->diffInYears($latestSale) * $avgSales;
        return view('admin.pelanggan_detail', compact('customer', 'transactions', 'clv'));
    }




    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
