<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use App\Models\Sale;
use App\Models\User;
use App\Models\Voucher;
use Carbon\Carbon;
use Illuminate\Http\Request;

class Dashboard extends Controller
{
    public function index()
    {
        $todaySalesCount = Sale::whereDate("created_at", Carbon::today()->toDateString())->count();
        $feedbacksCount = Feedback::count();
        $customersCount = User::where("is_admin", false)->count();
        $promosCount = Voucher::where("voucher_end", '>=', Carbon::today()->toDateString())->count();
        $sales = Sale::withSum('saleDetails', 'total_price')->where("created_at", '>=', Carbon::today()->subDays(6))
                  ->orderBy('created_at', 'desc')
                  ->take(7)
                  ->get();

        return view('admin.dashboard', compact('todaySalesCount', 'feedbacksCount', 'customersCount', 'promosCount', 'sales'));
    }
}
