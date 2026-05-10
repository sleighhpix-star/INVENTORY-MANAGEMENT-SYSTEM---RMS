<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\ItemUnit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $office   = $request->query('office', 'All');
        $category = $request->query('category', '');

        // ── Base unit query ─────────────────────────────────────────────────
        $baseQuery = ItemUnit::whereHas('item', function ($q) {
            $q->where('archived', false);
        });

        if ($office && $office !== 'All') {
            $baseQuery->where('office', $office);
        }

        if ($category !== '') {
            $cat = trim($category);
            $baseQuery->whereHas('item', function ($q) use ($cat) {
                $q->whereRaw('LOWER(TRIM(category)) = ?', [mb_strtolower($cat)]);
            });
        }

        // ── KPI counts ───────────────────────────────────────────────────────
        $total         = (clone $baseQuery)->count();
        $good          = (clone $baseQuery)->where('condition', 'Good')->count();
        $serviceable   = (clone $baseQuery)->where('condition', 'Serviceable')->count();
        $defective     = (clone $baseQuery)->where('condition', 'Defective')->count();
        $unserviceable = (clone $baseQuery)->where('condition', 'Unserviceable')->count();
        $borrowed      = (clone $baseQuery)->where('condition', 'Borrowed')->count();

        // ── Recent items ─────────────────────────────────────────────────────
        // updated_at is null on both tables (timestamps not in migration).
        // Use item_units.id DESC — higher ID = most recently created/edited unit
        // because ItemController always deletes + recreates units on every edit.
        $recentUnitItemIds = (clone $baseQuery)
            ->orderByDesc('id')
            ->limit(6)           // large pool to get enough unique item_ids
            ->pluck('item_id')
            ->toArray();

        $uniqueIds = array_values(array_unique($recentUnitItemIds));
        $recentIds = array_slice($uniqueIds, 0, 20); // show up to 20 items

        $recentItems = Item::with(['units'])
            ->whereIn('id', $recentIds)
            ->get()
            ->keyBy('id');

        // Preserve recency order
        $recent = collect($recentIds)
            ->map(fn($id) => $recentItems->get($id))
            ->filter();

        return view('dashboard', compact(
            'total', 'good', 'serviceable', 'defective', 'unserviceable', 'borrowed',
            'recent', 'office'
        ));
    }
}