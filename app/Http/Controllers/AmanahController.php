<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Claim;
use App\Models\Item;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AmanahController extends Controller
{
    private function ensureDefaultCategories()
    {
        $defaults = [
            ['name' => 'IDs & Cards', 'slug' => 'ids-cards'],
            ['name' => 'Documents', 'slug' => 'documents'],
            ['name' => 'Wallets & Keys', 'slug' => 'wallets-keys'],
            ['name' => 'Electronics', 'slug' => 'electronics'],
            ['name' => 'Bags', 'slug' => 'bags'],
            ['name' => 'Other', 'slug' => 'other'],
        ];

        foreach ($defaults as $cat) {
            Category::firstOrCreate(['slug' => $cat['slug']], $cat);
        }

        return Category::orderBy('id')->get();
    }

    public function index(Request $request): View
    {
        $this->ensureDefaultCategories();
        $categories = ['IDs & Cards', 'Documents', 'Wallets & Keys', 'Electronics', 'Bags', 'Other'];
        $selectedCategory = $request->query('category');
        $query = trim((string) $request->query('q', ''));
        $hasSubmittedSearch = $request->has('q') || $request->has('category');
        $hasDraftInput = ($query !== '') || (!empty($selectedCategory));

        $matches = collect();

        if ($hasSubmittedSearch) {
            $matches = Item::query()
                ->when(!empty($selectedCategory), function ($q) use ($selectedCategory) {
                    $q->where('category', $selectedCategory);
                })
                ->when($query !== '', function ($q) use ($query) {
                    $q->where(function ($sub) use ($query) {
                        $sub->where('title', 'like', "%{$query}%")
                            ->orWhere('reference_code', 'like', "%{$query}%")
                            ->orWhere('location', 'like', "%{$query}%")
                            ->orWhere('description', 'like', "%{$query}%");
                    });
                })
                ->latest()
                ->get();
        }

        return view('items.index', compact(
            'categories',
            'selectedCategory',
            'query',
            'hasSubmittedSearch',
            'hasDraftInput',
            'matches'
        ));
    }

    public function create(): View
    {
        $this->ensureDefaultCategories();

        return view('items.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'reference_id' => ['nullable', 'string', 'max:100'],
            'description' => ['required', 'string'],
            'location' => ['required', 'string', 'max:255'],
            'found_date' => ['required', 'date'],
            'contact_name' => ['required', 'string', 'max:255'],
            'contact_info' => ['required', 'string', 'max:255'],
        ]);

        $this->ensureDefaultCategories();
        $categoryModel = Category::where('name', $validated['category'])->first();

        do {
            $refCode = 'AMN-' . random_int(1000, 9999);
        } while (Item::where('reference_code', $refCode)->exists());

        Item::create([
            'user_id' => auth()->id(),
            'category_id' => $categoryModel?->id,
            'reference_code' => $refCode,
            'title' => $validated['title'],
            'category' => $validated['category'],
            'partial_id' => $validated['reference_id'] ?? null,
            'description' => $validated['description'],
            'location' => $validated['location'],
            'found_date' => $validated['found_date'],
            'contact_name' => $validated['contact_name'],
            'contact_info' => $validated['contact_info'],
            'status' => 'Available',
        ]);

        return redirect('/my-items')->with('status', "Item reported successfully ({$refCode}).");
    }

    public function show(int $id): View
    {
        $item = Item::findOrFail($id);

        return view('items.show', compact('item'));
    }

    public function edit(int $id): View
    {
        $item = Item::findOrFail($id);
        $categories = $this->ensureDefaultCategories();

        return view('items.edit', compact('item', 'categories'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $item = Item::findOrFail($id);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'reference_id' => ['nullable', 'string', 'max:100'],
            'description' => ['required', 'string'],
            'location' => ['required', 'string', 'max:255'],
            'found_date' => ['required', 'date'],
            'contact_name' => ['required', 'string', 'max:255'],
            'contact_info' => ['required', 'string', 'max:255'],
            'status' => ['nullable', 'in:Available,Pending Claim,Claimed'],
        ]);

        $this->ensureDefaultCategories();
        $categoryModel = Category::where('name', $validated['category'])->first();

        $item->update([
            'category_id' => $categoryModel?->id,
            'title' => $validated['title'],
            'category' => $validated['category'],
            'partial_id' => $validated['reference_id'] ?? null,
            'description' => $validated['description'],
            'location' => $validated['location'],
            'found_date' => $validated['found_date'],
            'contact_name' => $validated['contact_name'],
            'contact_info' => $validated['contact_info'],
            'status' => $validated['status'] ?? $item->status,
        ]);

        return redirect('/my-items')->with('status', "Item ({$item->reference_code}) updated successfully.");
    }

    public function submitClaim(Request $request, int $id): RedirectResponse
    {
        $item = Item::findOrFail($id);

        $validated = $request->validate([
            'claimer_name' => ['required', 'string', 'max:255'],
            'claimer_contact' => ['required', 'string', 'max:255'],
            'verification_detail' => ['required', 'string'],
        ]);

        Claim::create([
            'item_id' => $item->id,
            'user_id' => auth()->id(),
            'claimer_name' => $validated['claimer_name'],
            'claimer_contact' => $validated['claimer_contact'],
            'verification_detail' => $validated['verification_detail'],
            'status' => 'Pending',
        ]);

        if ($item->status === 'Available') {
            $item->update(['status' => 'Pending Claim']);
        }

        return back()->with('status', 'Claim request submitted for review.');
    }

    public function manage(Request $request): View
    {
        $statusFilter = $request->query('status', 'all');

        $allItemsQuery = Item::query()->where('user_id', auth()->id());

        $reportedItems = (clone $allItemsQuery)
            ->when($statusFilter !== 'all', function ($q) use ($statusFilter) {
                $q->whereRaw('LOWER(status) = ?', [strtolower(str_replace('-', ' ', $statusFilter))]);
            })
            ->latest()
            ->get();

        $totalReported = (clone $allItemsQuery)->count();
        $totalClaimed = (clone $allItemsQuery)->where('status', 'Claimed')->count();

        $itemIds = (clone $allItemsQuery)->pluck('id');
        $claimRequests = Claim::with('item')
            ->whereIn('item_id', $itemIds)
            ->where('status', 'Pending')
            ->latest()
            ->get();

        $pendingClaimsCount = $claimRequests->count();

        $mySubmittedClaims = Claim::with('item')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('items.manage', compact(
            'reportedItems',
            'claimRequests',
            'mySubmittedClaims',
            'statusFilter',
            'totalReported',
            'pendingClaimsCount',
            'totalClaimed'
        ));
    }

    public function updateStatus(Request $request, int $id): RedirectResponse
    {
        $item = Item::findOrFail($id);

        if ($item->status === 'Claimed') {
            return back()->with('status', 'This item is already marked as Claimed and its status cannot be changed.');
        }

        $validated = $request->validate([
            'status' => ['required', 'in:Available,Pending Claim,Claimed'],
        ]);

        $item->update(['status' => $validated['status']]);

        return back()->with('status', 'Item status updated.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $item = Item::findOrFail($id);
        $item->delete();

        return back()->with('status', 'Item deleted.');
    }

    public function approveClaim(int $claimId): RedirectResponse
    {
        $claim = Claim::with('item')->findOrFail($claimId);
        $claim->update(['status' => 'Approved']);

        if ($claim->item) {
            $claim->item->update(['status' => 'Claimed']);
        }

        Claim::where('item_id', $claim->item_id)
            ->where('id', '!=', $claim->id)
            ->where('status', 'Pending')
            ->update(['status' => 'Rejected']);

        return back()->with('status', 'Claim approved.');
    }

    public function rejectClaim(int $claimId): RedirectResponse
    {
        $claim = Claim::with('item')->findOrFail($claimId);
        $claim->update(['status' => 'Rejected']);

        if ($claim->item && $claim->item->status === 'Pending Claim') {
            $hasOtherPending = Claim::where('item_id', $claim->item_id)
                ->where('status', 'Pending')
                ->exists();

            if (! $hasOtherPending) {
                $claim->item->update(['status' => 'Available']);
            }
        }

        return back()->with('status', 'Claim rejected.');
    }
}