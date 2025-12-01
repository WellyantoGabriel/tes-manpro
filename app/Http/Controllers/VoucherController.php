<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\UsedVoucher;
use App\Models\User;
use App\Models\Voucher;
use Exception;
use Illuminate\Http\Request;

class VoucherController extends Controller
{
    public function index()
    {
        $vouchers = Voucher::orderBy("created_at","desc")->paginate(10);
        $products = Product::all();
        return view("admin.promo", ["vouchers" => $vouchers, 'products' => $products]);
    }
    public function addVoucher(Request $request)
    {
        $request->validate([
            'nama_promo' => 'required|string|max:255',
            'tipe' => 'required|in:discount,free,cashback',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'qty' => 'required|integer'
        ]);

        if($request->tipe === "discount"){
            $request->validate([
                'persentase_promo' => 'required|numeric|min:1|max:100',
                'discounted_product' => 'required|exists:products,id',
            ]);
            try {
            $voucher = Voucher::create([
                'voucher_name' => $request->nama_promo,
                'voucher_type' => $request->tipe,
                'voucher_start' => $request->tanggal_mulai,
                'voucher_end' => $request->tanggal_selesai,
                'voucher_discount' => $request->persentase_promo,
                'voucher_discounted_product_id' => $request->discounted_product,
                'voucher_quantity' => $request->qty
            ]);
            return redirect()->back()->with('success', 'Voucher created successfully.');
            } catch (\Exception $e) {
                return redirect()->back()->with('error', 'Failed to create voucher: ' . $e->getMessage());
            }
        }elseif($request->tipe === "cashback"){
            $request->validate([
                'cashback' => 'required|numeric|min:1|lt:minimum_spend',
                'minimum_spend' => 'required|numeric|min:0|gt:cashback',
            ]);

            try {
            $voucher = Voucher::create([
                'voucher_name' => $request->nama_promo,
                'voucher_type' => $request->tipe,
                'voucher_start' => $request->tanggal_mulai,
                'voucher_end' => $request->tanggal_selesai,
                'voucher_minimum_spend' => $request->minimum_spend ?? 0,
                'voucher_cashback' => $request->cashback,
                'voucher_quantity' => $request->qty
            ]);
            return redirect()->back()->with('success', 'Voucher created successfully.');
            } catch (\Exception $e) {
                return redirect()->back()->with('error', 'Failed to create voucher: ' . $e->getMessage());
            }
        }elseif($request->tipe === "free"){
            $request->validate([
                'product' => 'required|exists:products,id',
                'required_points' => 'required|numeric|min:0',
            ]);
            try {
            $voucher = Voucher::create([
                'voucher_name' => $request->nama_promo,
                'voucher_type' => $request->tipe,
                'voucher_start' => $request->tanggal_mulai,
                'voucher_end' => $request->tanggal_selesai,
                'voucher_required_points' => $request->required_points ?? 0,
                'voucher_free_product_id' => $request->product,
                'voucher_quantity' => $request->qty
            ]);
            return redirect()->back()->with('success', 'Voucher created successfully.');
            } catch (\Exception $e) {
                return redirect()->back()->with('error', 'Failed to create voucher: ' . $e->getMessage());
            }
        }



    }
    public function editVoucher(Request $request, Voucher $voucher)
    {
        try{
            $request->validate([
                'nama_promo' => 'required|string|max:255',
                'tipe' => 'required|in:discount,free,cashback',
                'tanggal_mulai' => 'required|date',
                'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
                'qty' => 'required|integer'
            ]);

        } catch (\Exception $e){
            return redirect()->back()->with('error', 'Validation failed: ' . $e->getMessage());
        }

        if($request->tipe === "discount"){
            $request->validate([
                'persentase_promo' => 'required|numeric|min:1|max:100',
                'product' => 'required|exists:products,id',
            ]);
            try {
            $voucher->update([
                'voucher_name' => $request->nama_promo,
                'voucher_type' => $request->tipe,
                'voucher_start' => $request->tanggal_mulai,
                'voucher_end' => $request->tanggal_selesai,
                'voucher_discount' => $request->persentase_promo,
                'voucher_discounted_product_id' => $request->product,
                'voucher_quantity' => $request->qty
            ]);
            return redirect()->back()->with('success', 'Voucher updated successfully.');
            } catch (\Exception $e) {
                return redirect()->back()->with('error', 'Failed to update voucher: ' . $e->getMessage());
            }
        }elseif($request->tipe === "cashback"){
            // dd($request->param());
            $request->validate([
                'cashback' => 'required|numeric|min:1',
                'minimum_spend' => 'required|numeric|min:0',
            ]);
            try {
            $voucher->update([
                'voucher_name' => $request->nama_promo,
                'voucher_type' => $request->tipe,
                'voucher_start' => $request->tanggal_mulai,
                'voucher_end' => $request->tanggal_selesai,
                'voucher_minimum_spend' => $request->minimum_spend ?? 0,
                'voucher_cashback' => $request->cashback,
                'voucher_quantity' => $request->qty
            ]);
            return redirect()->back()->with('success', 'Voucher updated successfully.');
            } catch (\Exception $e) {
                return redirect()->back()->with('error', 'Failed to update voucher: ' . $e->getMessage());
            }
        }elseif($request->tipe === "free"){
            // dd($request->param());
            $request->validate([
                'product' => 'required|exists:products,id',
                'required_points' => 'required|numeric|min:0',
            ]);
            try {
            $voucher->update([
                'voucher_name' => $request->nama_promo,
                'voucher_type' => $request->tipe,
                'voucher_start' => $request->tanggal_mulai,
                'voucher_end' => $request->tanggal_selesai,
                'voucher_required_points' => $request->required_points ?? 0,
                'voucher_free_product_id' => $request->product,
                'voucher_quantity' => $request->qty
            ]);
            return redirect()->back()->with('success', 'Voucher updated successfully.');
            } catch (\Exception $e) {
                return redirect()->back()->with('error', 'Failed to update voucher: ' . $e->getMessage());
            }
        }

    }
    public function deleteVoucher(Request $request)
    {
        $request->validate([
            'voucher_id' => 'required|exists:vouchers,id',
        ]);

        Voucher::destroy($request->voucher_id);

        return redirect()->back()->with('success', 'Voucher deleted successfully.');
    }

    public function claimVoucher(Request $request){

        $request->validate([
            'voucher_id' => 'required|exists:vouchers,id',
        ]);

        $voucher = Voucher::findOrFail($request->voucher_id);

        if($voucher->voucher_type == "free"){
            if (auth()->user()->point < $voucher->voucher_required_points) {
                return redirect()->back()->with('error', 'Not enough points');
            }else{
                $user = User::findOrFail(auth()->user()->id);
                $user->decrement('point',$voucher->voucher_required_points);
            }
        }

        try {
            $voucher->decrement('voucher_quantity');
            auth()->user()->claimedPromos()->attach($request->voucher_id);

            return redirect()->back()->with('success', 'Voucher claimed successfully.');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Failed to claim voucher: ' . $e->getMessage());
        }
    }

}
