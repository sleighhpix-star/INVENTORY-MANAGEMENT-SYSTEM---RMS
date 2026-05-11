<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\BorrowHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ItemController extends Controller
{
    private function applyFilters($query, Request $request)
    {
        if ($request->filled('office') && $request->office !== 'All') {
            $query->where('office', $request->office);
        }

        if ($request->filled('category') && $request->category !== '') {
            $cat = trim($request->category);
            $query->whereRaw('LOWER(TRIM(category)) = ?', [mb_strtolower($cat)]);
        }

        if ($request->filled('condition') && $request->condition !== 'All') {
            $query->where('condition', $request->condition);
        }

        if ($request->filled('q')) {
            $q = trim($request->q);
            $driver = DB::getDriverName();
            $op = $driver === 'pgsql' ? 'ILIKE' : 'like';

            $query->where(function($sub) use ($q, $op) {
                $sub->where('article', $op, "%{$q}%")
                    ->orWhere('description', $op, "%{$q}%")
                    ->orWhere('old_number', $op, "%{$q}%")
                    ->orWhere('new_number', $op, "%{$q}%")
                    ->orWhere('location', $op, "%{$q}%");
            });
        }

        return $query;
    }

    private function validationRules(): array
    {
        return [
            'article'            => 'required|string|max:255',
            'description'        => 'required|string|max:255',
            'category'           => 'nullable|string|max:150',
            'author'             => 'nullable|string|max:255',
            'serial_number'      => 'nullable|string|max:255',
            'model_number'       => 'nullable|string|max:255',
            'bar_code_number'    => 'nullable|string|max:255',
            'old_number'         => 'nullable|string|max:255',
            'new_number'         => 'nullable|string|max:255',
            'unit'               => 'nullable|string|max:50',
            'value'              => 'nullable|numeric|min:0',
            'card'               => 'nullable|integer|min:0',
            'physical'           => 'nullable|integer|min:0',
            'office'             => 'nullable|string|max:50',
            'location'           => 'nullable|string|max:255',
            'condition'          => 'nullable|string|max:50',
            'unit_conditions'    => 'nullable|array',
            'unit_conditions.*'  => 'nullable|string|max:50',
            'unit_locations'     => 'nullable|array',
            'unit_locations.*'   => 'nullable|string|max:255',
            'remarks'            => 'nullable|string',
            'history_note'       => 'nullable|string',
            'borrowed_at'        => 'nullable|date',
            'returned_at'        => 'nullable|date',
            'photo'              => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
        ];
    }

    /**
     * Derive the item-level condition from submitted unit_conditions.
     * Priority order (most severe first): Borrowed > Defective > Unserviceable > Serviceable > Good
     * Returns null when no unit conditions are present.
     */
    private function deriveConditionFromUnits(array $unitConditions): ?string
    {
        $filtered = array_values(array_filter($unitConditions));

        if (empty($filtered)) {
            return null;
        }

        $priority = ['Borrowed', 'Defective', 'Unserviceable', 'Serviceable', 'Good'];

        usort($filtered, function ($a, $b) use ($priority) {
            $posA = ($k = array_search($a, $priority)) !== false ? $k : 99;
            $posB = ($k = array_search($b, $priority)) !== false ? $k : 99;
            return $posA - $posB;
        });

        return $filtered[0];
    }

    public function index(Request $request)
    {
        $query = Item::with(['borrowHistories', 'units'])->where('archived', false);
        $query = $this->applyFilters($query, $request);
        $items = $query->latest()->get();

        return view('items.index', compact('items'));
    }

    public function archived(Request $request)
    {
        $query = Item::with(['borrowHistories', 'units'])->where('archived', true);
        $query = $this->applyFilters($query, $request);
        $items = $query->latest()->get();

        return view('items.index', compact('items'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->validationRules());

        $validated['archived'] = false;

        // ── Derive item-level condition from unit conditions ────────────────
        $derivedCondition = $this->deriveConditionFromUnits($request->unit_conditions ?? []);
        if ($derivedCondition !== null) {
            $validated['condition'] = $derivedCondition;
        }

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('items', 'public');
        }

        if (($validated['condition'] ?? null) === 'Borrowed' && empty($validated['borrowed_at'])) {
            $validated['borrowed_at'] = Carbon::today()->toDateString();
        }

        $item = Item::create($validated);

        if ($request->has('unit_conditions')) {
            foreach ($request->unit_conditions as $i => $cond) {
                if (!$cond) continue;
                $item->units()->create([
                    'unit_label' => 'Unit ' . ($i + 1),
                    'condition'  => $cond,
                    'office'     => $validated['office'] ?? null,
                    'location'   => $request->unit_locations[$i] ?? $validated['location'] ?? null,
                ]);
            }
        }

        if (!empty($item->borrowed_at)) {
            BorrowHistory::create([
                'item_id'     => $item->id,
                'borrowed_at' => $item->borrowed_at,
                'returned_at' => $item->returned_at ?? null,
                'notes'       => $validated['history_note'] ?? $item->remarks ?? null,
            ]);
        }

        return back()->with('success', 'Item added successfully!');
    }

    public function update(Request $request, $id)
    {
        $item = Item::findOrFail($id);

        try {
            $validated = $request->validate($this->validationRules());
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()
                ->withErrors($e->validator)
                ->withInput()
                ->with('edit', $id);
        }

        // ── Derive item-level condition from submitted unit conditions ───────
        // This keeps $item->condition in sync with whatever the units say,
        // and ensures borrow-history logic below sees the correct value.
        $derivedCondition = $this->deriveConditionFromUnits($request->unit_conditions ?? []);
        if ($derivedCondition !== null) {
            $validated['condition'] = $derivedCondition;
        }

        if ($request->hasFile('photo')) {
            if ($item->photo) {
                Storage::disk('public')->delete($item->photo);
            }
            $validated['photo'] = $request->file('photo')->store('items', 'public');
        } elseif ($request->boolean('remove_photo')) {
            if ($item->photo) {
                Storage::disk('public')->delete($item->photo);
            }
            $validated['photo'] = null;
        } else {
            unset($validated['photo']);
        }

        $previousCondition = $item->condition;

        // ── Check scalar field changes ──────────────────────────────────────
        $changed = false;
        $compareFields = [
            'article','description','category',
            'author','serial_number','model_number','bar_code_number',
            'old_number','new_number','unit','value','card','physical',
            'office','location','condition','remarks','borrowed_at','returned_at',
        ];

        foreach ($compareFields as $f) {
            $orig = $item->{$f} ?? null;
            $new  = $validated[$f] ?? null;

            if (in_array($f, ['borrowed_at','returned_at'])) {
                $orig = $orig ? (is_a($orig, \DateTimeInterface::class) ? $orig->format('Y-m-d') : (string)$orig) : null;
                $new  = $new  ? (string)$new : null;
            } else {
                $orig = $orig !== null ? (string)$orig : null;
                $new  = $new  !== null ? (string)$new  : null;
            }

            if ($orig !== $new) {
                $changed = true;
                break;
            }
        }

        // ── Check photo change ──────────────────────────────────────────────
        if (!$changed && ($request->hasFile('photo') || ($request->boolean('remove_photo') && $item->photo))) {
            $changed = true;
        }

        // ── Check borrow history note change ───────────────────────────────
        if (!$changed && array_key_exists('history_note', $validated)) {
            $latestHist = $item->borrowHistories()->latest('borrowed_at')->first();
            $origNote   = $latestHist->notes ?? null;
            $newNote    = $validated['history_note'] ?? null;
            if ((string)($origNote ?? '') !== (string)($newNote ?? '')) {
                $changed = true;
            }
        }

        // ── Check unit conditions / locations change ────────────────────────
        // Always check units — even when unit_conditions is absent from the
        // request (physical=0 or all dropdowns blank), that itself may be a
        // change vs existing units in the DB.
        if (!$changed) {
            $existingUnits = $item->units()->orderBy('id')->get();

            $submittedConditions = [];
            $submittedLocations  = [];
            foreach (($request->unit_conditions ?? []) as $i => $cond) {
                if ($cond === null || $cond === '') continue;
                $submittedConditions[] = (string)$cond;
                $submittedLocations[]  = (string)($request->unit_locations[$i] ?? '');
            }

            $existingConditions = $existingUnits->pluck('condition')
                ->map(fn($c) => (string)($c ?? ''))->values()->toArray();
            $existingLocations  = $existingUnits->pluck('location')
                ->map(fn($l) => (string)($l ?? ''))->values()->toArray();

            if ($submittedConditions !== $existingConditions) {
                $changed = true;
            }

            if (!$changed && $submittedLocations !== $existingLocations) {
                $changed = true;
            }
        }

        // ── Nothing changed — bail out ──────────────────────────────────────
        if (!$changed) {
            return back()->with('info', 'No changes detected — nothing to save.');
        }

        // ── Save scalar fields ──────────────────────────────────────────────
        $item->update($validated);
        $item->refresh();

        // ── Save unit conditions + locations ────────────────────────────────
        // Always sync units — don't gate on $request->has() because when
        // physical=0 or all conditions are blank the key may be absent,
        // but we still need to clear any previously saved units.
        $item->units()->delete();
        foreach (($request->unit_conditions ?? []) as $i => $cond) {
            if (!$cond) continue;
            $item->units()->create([
                'unit_label' => 'Unit ' . ($i + 1),
                'condition'  => $cond,
                'office'     => $validated['office'] ?? null,
                'location'   => ($request->unit_locations[$i] ?? null) ?: ($validated['location'] ?? null),
            ]);
        }

        // ── Borrow history ──────────────────────────────────────────────────
        // Use derived condition so the borrow-history logic is always based
        // on what the units actually say rather than a stale item-level value.
        $newCondition = $validated['condition'] ?? null;

        if ($newCondition === 'Borrowed') {
            $borrowedAt = $validated['borrowed_at'] ?? $item->borrowed_at ?? Carbon::today()->toDateString();
            $returnedAt = $validated['returned_at'] ?? $item->returned_at ?? null;

            if ($previousCondition !== 'Borrowed') {
                BorrowHistory::create([
                    'item_id'     => $item->id,
                    'borrowed_at' => $borrowedAt,
                    'returned_at' => $returnedAt,
                    'notes'       => $validated['history_note'] ?? $validated['remarks'] ?? null,
                ]);
            } else {
                $hist = $item->borrowHistories()->whereNull('returned_at')->latest('borrowed_at')->first();
                if ($hist) {
                    $hist->borrowed_at = $borrowedAt;
                    $hist->returned_at = $returnedAt;
                    $hist->notes       = $validated['history_note'] ?? $validated['remarks'] ?? $hist->notes;
                    $hist->save();
                } else {
                    BorrowHistory::create([
                        'item_id'     => $item->id,
                        'borrowed_at' => $borrowedAt,
                        'returned_at' => $returnedAt,
                        'notes'       => $validated['history_note'] ?? $validated['remarks'] ?? null,
                    ]);
                }
            }
        } else {
            if ($previousCondition === 'Borrowed') {
                $returnedAt = $validated['returned_at'] ?? $item->returned_at ?? Carbon::today()->toDateString();
                $hist = $item->borrowHistories()->whereNull('returned_at')->latest('borrowed_at')->first();
                if ($hist) {
                    $hist->returned_at = $returnedAt;
                    $hist->save();
                } else {
                    BorrowHistory::create([
                        'item_id'     => $item->id,
                        'borrowed_at' => $item->borrowed_at,
                        'returned_at' => $returnedAt,
                        'notes'       => $validated['history_note'] ?? $validated['remarks'] ?? null,
                    ]);
                }
            }
        }

        return back()->with('success', 'Item updated successfully!');
    }

    public function archive($id)
    {
        Item::findOrFail($id)->update(['archived' => true]);
        return back()->with('success', 'Item archived successfully!');
    }

    public function restore($id)
    {
        Item::findOrFail($id)->update(['archived' => false]);
        return back()->with('success', 'Item restored successfully!');
    }
}