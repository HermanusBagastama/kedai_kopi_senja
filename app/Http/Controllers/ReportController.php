<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        // Query dasar sesuai filter tanggal.
        $baseQuery = Order::query();

        if (!empty($validated['start_date'])) {
            $baseQuery->whereDate('created_at', '>=', $validated['start_date']);
        }

        if (!empty($validated['end_date'])) {
            $baseQuery->whereDate('created_at', '<=', $validated['end_date']);
        }

        // Ringkasan laporan.
        $totalOrders = (clone $baseQuery)->count();

        $completedOrders = (clone $baseQuery)
            ->where('status', 'Selesai');

        $totalRevenue = (clone $completedOrders)->sum('total_amount');
        $totalCompleted = (clone $completedOrders)->count();

        $totalCancelled = (clone $baseQuery)
            ->where('status', 'Dibatalkan')
            ->count();

        // Riwayat transaksi.
        $orders = (clone $baseQuery)
            ->with('user')
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('manajer.reports.index', [
            'orders' => $orders,
            'totalOrders' => $totalOrders,
            'totalCompleted' => $totalCompleted,
            'totalCancelled' => $totalCancelled,
            'totalRevenue' => $totalRevenue,
            'startDate' => $validated['start_date'] ?? '',
            'endDate' => $validated['end_date'] ?? '',
        ]);
    }
}