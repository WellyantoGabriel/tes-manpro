<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB; // <-- Add this

class AnalyticController extends Controller
{
    /**
     * Display the analytics page with current segment counts.
     */
    public function index()
    {
        $topProducts = Product::withSum('saleDetails', 'qty')
            // The generated name will be 'sale_details_sum_qty'
            ->orderBy('sale_details_sum_qty', 'desc')
            ->take(5)
            ->get();

        // This query gets a COUNT of users in each segment.
        // It's much faster and what a dashboard should display.
        $segmentedCustomers = User::whereNotNull('segment')
            ->select('segment', DB::raw('count(*) as total'))
            ->groupBy('segment')
            ->orderBy('total', 'desc')
            ->get();

        // Pass BOTH variables to the view
        return view('admin.analitik', compact('topProducts', 'segmentedCustomers'));
    }

    /**
     * Run the segmentation process as a separate action.
     */
    public function segment()
    {
        $usersData = User::withCount('sales') // Generates 'sales_count'
            ->withSum('sales', 'sales_total') // Generates 'sales_sum_total'
            ->withMax('sales', 'created_at')  // Generates 'sales_max_created_at'
            ->get();

        $f_data = $usersData->pluck('sales_count')->sort()->values();
        $m_data = $usersData->pluck('sales_sum_total')->sort()->values();
        $count = $f_data->count();

        // !! FIX: Add check for empty data to avoid errors
        if ($count == 0) {
            return redirect()->back()->with('warning', 'No users with sales data to segment.');
        }

        // Frequency Quantiles
        $f_p25 = $f_data[floor($count * 0.25)];
        $f_p50 = $f_data[floor($count * 0.50)];
        $f_p75 = $f_data[floor($count * 0.75)];

        // Monetary Quantiles
        $m_p25 = $m_data[floor($count * 0.25)];
        $m_p50 = $m_data[floor($count * 0.50)];
        $m_p75 = $m_data[floor($count * 0.75)];

        // 3. Loop through each user, calculate scores, and assign a segment
        foreach ($usersData as $user) {
            // !! FIX: Use 'sales_max_created_at' (must match your query)
            $recencyInDays = $user->sales_max_created_at
                ? Carbon::parse($user->sales_max_created_at)->diffInDays(now())
                : 9999;

            $r_score = $this->getRecencyScore($recencyInDays);

            // !! FIX: Use 'sales_count' (must match your query)
            $f_score = $this->getScore($user->sales_count, $f_p25, $f_p50, $f_p75);

            // !! FIX: Use 'sales_sum_total' (must match your query)
            $m_score = $this->getScore($user->sales_sum_total, $m_p25, $m_p50, $m_p75);

            // Assign segment based on rules
            $user->segment = $this->getSegmentName($r_score, $f_score, $m_score);
            $user->save();
        }

        return redirect()->back()->with('success', 'Customer segmentation completed successfully.');
    }

    // --- Helper functions (no changes needed) ---

    private function getScore($value, $p25, $p50, $p75): int
    {
        if ($value <= $p25) {
            return 1; // Low
        } elseif ($value <= $p50) {
            return 2;
        } elseif ($value <= $p75) {
            return 3;
        } else {
            return 4; // High
        }
    }

    private function getRecencyScore($days): int
    {
        if ($days <= 30) {
            return 4; // Very Recent
        } elseif ($days <= 90) {
            return 3;
        } elseif ($days <= 180) {
            return 2;
        } else {
            return 1; // Not recent
        }
    }

    private function getSegmentName($r, $f, $m): string
    {
        if ($f >= 3 && $m >= 3) {
            return ($r >= 3) ? 'Loyal (Active)' : 'Loyal (At Risk)';
        }
        if ($f <= 2 && $m >= 3) {
            return 'Promising';
        }
        if ($r == 4 && $f == 1) {
            return 'New Customer';
        }
        if ($r <= 2 && $f <= 2 && $m <= 2) {
            return 'At Risk';
        }
        if ($r >= 3 && $f >= 3) {
            return 'Potential Loyalist';
        }
        return 'General';
    }
}
