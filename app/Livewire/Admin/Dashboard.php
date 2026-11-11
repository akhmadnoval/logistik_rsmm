<?php

namespace App\Livewire\Admin;

use App\Models\Item;
use App\Models\ItemCategory;
use App\Models\Request as RequestModel;
use App\Models\StockMovement;
use App\Models\Unit;
use Livewire\Component;

class Dashboard extends Component
{
    public function render()
    {
        $today = now()->toDateString();
        $startOfMonth = now()->startOfMonth();

        $activeQueueCount = RequestModel::whereIn('status', ['diajukan', 'diproses', 'siap_diambil'])->count();
        $activeCitoCount = RequestModel::whereIn('status', ['diajukan', 'diproses', 'siap_diambil'])
            ->where('is_cito', true)
            ->count();

        $stats = [
            'today_requests' => RequestModel::whereDate('created_at', $today)->count(),
            'pending_requests' => RequestModel::where('status', 'diajukan')->count(),
            'processing_requests' => RequestModel::where('status', 'diproses')->count(),
            'ready_requests' => RequestModel::where('status', 'siap_diambil')->count(),
            'completed_today' => RequestModel::where('status', 'selesai')->whereDate('updated_at', $today)->count(),
            'critical_stock' => Item::whereRaw('stock <= min_stock')->where('is_active', true)->count(),
            'total_units' => Unit::where('is_active', true)->count(),
            'total_items' => Item::where('is_active', true)->count(),
            'active_queue' => $activeQueueCount,
            'active_cito' => $activeCitoCount,
            'monthly_in' => StockMovement::where('type', 'in')->where('created_at', '>=', $startOfMonth)->sum('qty'),
            'monthly_out' => StockMovement::whereIn('type', ['out', 'walk_in'])->where('created_at', '>=', $startOfMonth)->sum('qty'),
        ];

        // Low stock items that need restock
        $lowStockItems = Item::with('category')
            ->whereRaw('stock <= min_stock')
            ->where('is_active', true)
            ->orderBy('stock')
            ->take(6)
            ->get();

        // Top active units requesting logistics
        $topUnits = Unit::withCount('requests')
            ->where('is_active', true)
            ->orderByDesc('requests_count')
            ->take(5)
            ->get();

        // Categories summary
        $categories = ItemCategory::withCount('items')
            ->orderByDesc('items_count')
            ->take(5)
            ->get();

        // Recent stock movements (10 latest entries)
        $recentMovements = StockMovement::with(['item', 'unit', 'createdBy'])
            ->latest('id')
            ->take(10)
            ->get();

        // Keep recent requests for backward compatibility if needed
        $recentRequests = RequestModel::with(['unit', 'items.item'])
            ->latest()
            ->take(6)
            ->get();

        return view('livewire.admin.dashboard', [
            'stats' => $stats,
            'lowStockItems' => $lowStockItems,
            'topUnits' => $topUnits,
            'categories' => $categories,
            'recentRequests' => $recentRequests,
            'recentMovements' => $recentMovements,
        ])->layout('layouts.app', ['title' => 'Dashboard Logistik']);
    }
}
