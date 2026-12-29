<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function admin(): View
    {
        $stats = $this->salesStats();

        return view('admin.dashboard', array_merge($stats, [
            'totalUsers' => User::count(),
            'roleCounts' => [
                'admin' => User::where('role', 'admin')->count(),
                'user' => User::where('role', 'user')->count(),
            ],
        ]));
    }

    public function user(): View
    {
        return view('user.dashboard', $this->salesStats());
    }

    /**
     * @return array<string, mixed>
     */
    private function salesStats(): array
    {
        $year = (int) now()->format('Y');
        $sales = Sale::whereYear('sold_at', $year)->get();

        $monthLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $monthlyRevenue = array_fill(0, 12, 0);
        $categoryRevenue = [];
        $totalRevenue = 0;

        foreach ($sales as $sale) {
            $revenue = $sale->revenue();
            $totalRevenue += $revenue;
            $monthlyRevenue[(int) $sale->sold_at->format('n') - 1] += $revenue;
            $categoryRevenue[$sale->category] = ($categoryRevenue[$sale->category] ?? 0) + $revenue;
        }

        arsort($categoryRevenue);

        return [
            'year' => $year,
            'monthLabels' => $monthLabels,
            'monthlyRevenue' => $monthlyRevenue,
            'categoryLabels' => array_keys($categoryRevenue),
            'categoryRevenue' => array_values($categoryRevenue),
            'totalTransactions' => $sales->count(),
            'totalRevenue' => $totalRevenue,
            'currentMonthRevenue' => $monthlyRevenue[(int) now()->format('n') - 1],
            'topCategory' => array_key_first($categoryRevenue) ?? '-',
        ];
    }
}
