<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ItemCategory;
use App\Models\Item;
use App\Models\Purchase;
use App\Models\Stock;
use App\Models\Vendor;
use App\Http\Controllers\AuditLogController;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class InventoryController extends Controller
{
    private function checkAuth()
    {
        return session()->has('school_user_logged_in');
    }

    private function getBranchId()
    {
        $branchId = session('school_user_branch_id');
        if (!$branchId) {
            $branch = \App\Models\Branch::first();
            return $branch ? $branch->id : 1;
        }
        return $branchId;
    }

    // --- ITEM CATEGORIES CRUD ---
    public function categories()
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();
        $categories = ItemCategory::where('branch_id', $branchId)->latest()->get();

        return view('school.inventory.categories', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        if (!$this->checkAuth()) return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        try {
            $branchId = $this->getBranchId();
            $category = ItemCategory::create([
                'branch_id' => $branchId,
                'name' => $request->name,
                'description' => $request->description,
                'created_by' => session('school_user_id'),
            ]);

            AuditLogController::log('item_categories', 'create', 'Created item category: ' . $category->name);
            return response()->json(['success' => true, 'message' => 'Category created successfully.']);
        } catch (\Exception $e) {
            Log::error('Item Category Store Error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    public function updateCategory(Request $request, $id)
    {
        if (!$this->checkAuth()) return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        try {
            $category = ItemCategory::findOrFail($id);
            $category->update([
                'name' => $request->name,
                'description' => $request->description,
                'updated_by' => session('school_user_id'),
            ]);

            AuditLogController::log('item_categories', 'update', 'Updated item category: ' . $category->name);
            return response()->json(['success' => true, 'message' => 'Category updated successfully.']);
        } catch (\Exception $e) {
            Log::error('Item Category Update Error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    public function deleteCategory($id)
    {
        if (!$this->checkAuth()) return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);

        try {
            $category = ItemCategory::findOrFail($id);
            // Check if there are items in this category
            if ($category->items()->count() > 0) {
                return response()->json(['success' => false, 'message' => 'Cannot delete category because it contains items.']);
            }
            $category->delete();

            AuditLogController::log('item_categories', 'delete', 'Deleted item category: ' . $id);
            return response()->json(['success' => true, 'message' => 'Category deleted successfully.']);
        } catch (\Exception $e) {
            Log::error('Item Category Delete Error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    // --- ITEMS CRUD ---
    public function items()
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();
        $items = Item::with('category')->where('branch_id', $branchId)->latest()->get();
        $categories = ItemCategory::where('branch_id', $branchId)->orderBy('name')->get();

        return view('school.inventory.items', compact('items', 'categories'));
    }

    public function storeItem(Request $request)
    {
        if (!$this->checkAuth()) return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);

        $request->validate([
            'item_category_id' => 'required|exists:item_categories,id',
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:100',
            'description' => 'nullable|string',
        ]);

        try {
            $branchId = $this->getBranchId();
            $item = Item::create([
                'branch_id' => $branchId,
                'item_category_id' => $request->item_category_id,
                'name' => $request->name,
                'code' => $request->code,
                'description' => $request->description,
                'quantity' => 0, // starts at 0, updated via purchases or stock adjustments
                'created_by' => session('school_user_id'),
            ]);

            AuditLogController::log('items', 'create', 'Created item: ' . $item->name);
            return response()->json(['success' => true, 'message' => 'Item created successfully.']);
        } catch (\Exception $e) {
            Log::error('Item Store Error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    public function updateItem(Request $request, $id)
    {
        if (!$this->checkAuth()) return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);

        $request->validate([
            'item_category_id' => 'required|exists:item_categories,id',
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:100',
            'description' => 'nullable|string',
        ]);

        try {
            $item = Item::findOrFail($id);
            $item->update([
                'item_category_id' => $request->item_category_id,
                'name' => $request->name,
                'code' => $request->code,
                'description' => $request->description,
                'updated_by' => session('school_user_id'),
            ]);

            AuditLogController::log('items', 'update', 'Updated item: ' . $item->name);
            return response()->json(['success' => true, 'message' => 'Item updated successfully.']);
        } catch (\Exception $e) {
            Log::error('Item Update Error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    public function deleteItem($id)
    {
        if (!$this->checkAuth()) return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);

        try {
            $item = Item::findOrFail($id);
            // Check if there are associated transaction records
            if ($item->purchases()->count() > 0 || $item->stocks()->count() > 0) {
                return response()->json(['success' => false, 'message' => 'Cannot delete item because it has transaction history.']);
            }
            $item->delete();

            AuditLogController::log('items', 'delete', 'Deleted item: ' . $id);
            return response()->json(['success' => true, 'message' => 'Item deleted successfully.']);
        } catch (\Exception $e) {
            Log::error('Item Delete Error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    // --- VENDORS CRUD (Shared) ---
    public function vendors()
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();
        $vendors = Vendor::where('branch_id', $branchId)->latest()->get();

        return view('school.inventory.vendors', compact('vendors'));
    }

    public function storeVendor(Request $request)
    {
        if (!$this->checkAuth()) return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
        ]);

        try {
            $branchId = $this->getBranchId();
            $vendor = Vendor::create([
                'branch_id' => $branchId,
                'name' => $request->name,
                'phone' => $request->phone,
                'email' => $request->email,
                'address' => $request->address,
                'created_by' => session('school_user_id'),
            ]);

            AuditLogController::log('vendors', 'create', 'Created vendor from Inventory: ' . $vendor->name);
            return response()->json(['success' => true, 'message' => 'Vendor created successfully.']);
        } catch (\Exception $e) {
            Log::error('Vendor Store Error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    public function updateVendor(Request $request, $id)
    {
        if (!$this->checkAuth()) return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
        ]);

        try {
            $vendor = Vendor::findOrFail($id);
            $vendor->update([
                'name' => $request->name,
                'phone' => $request->phone,
                'email' => $request->email,
                'address' => $request->address,
                'updated_by' => session('school_user_id'),
            ]);

            AuditLogController::log('vendors', 'update', 'Updated vendor from Inventory: ' . $vendor->name);
            return response()->json(['success' => true, 'message' => 'Vendor updated successfully.']);
        } catch (\Exception $e) {
            Log::error('Vendor Update Error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    public function deleteVendor($id)
    {
        if (!$this->checkAuth()) return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);

        try {
            $vendor = Vendor::findOrFail($id);
            // Check if they have purchases or expenses
            if ($vendor->expenses()->count() > 0 || Purchase::where('vendor_id', $id)->count() > 0) {
                return response()->json(['success' => false, 'message' => 'Cannot delete vendor with transaction records.']);
            }
            $vendor->delete();

            AuditLogController::log('vendors', 'delete', 'Deleted vendor from Inventory: ' . $id);
            return response()->json(['success' => true, 'message' => 'Vendor deleted successfully.']);
        } catch (\Exception $e) {
            Log::error('Vendor Delete Error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    // --- PURCHASE ENTRIES CRUD ---
    public function purchases()
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();
        $purchases = Purchase::with(['item', 'vendor'])->where('branch_id', $branchId)->latest()->get();
        $items = Item::where('branch_id', $branchId)->orderBy('name')->get();
        $vendors = Vendor::where('branch_id', $branchId)->orderBy('name')->get();

        return view('school.inventory.purchases', compact('purchases', 'items', 'vendors'));
    }

    public function storePurchase(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'item_id' => 'required|exists:items,id',
            'vendor_id' => 'nullable|exists:vendors,id',
            'quantity' => 'required|integer|min:1',
            'unit_price' => 'required|numeric|min:0',
            'purchase_date' => 'required|date',
            'reference_no' => 'nullable|string|max:100',
            'note' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            $branchId = $this->getBranchId();
            $totalAmount = $request->quantity * $request->unit_price;

            $purchase = Purchase::create([
                'branch_id' => $branchId,
                'item_id' => $request->item_id,
                'vendor_id' => $request->vendor_id,
                'quantity' => $request->quantity,
                'unit_price' => $request->unit_price,
                'total_amount' => $totalAmount,
                'purchase_date' => $request->purchase_date,
                'reference_no' => $request->reference_no,
                'note' => $request->note,
                'created_by' => session('school_user_id'),
            ]);

            // Add Stock ledger record
            $stock = Stock::create([
                'branch_id' => $branchId,
                'item_id' => $request->item_id,
                'type' => 'in',
                'quantity' => $request->quantity,
                'date' => $request->purchase_date,
                'reference' => 'Purchase #' . $purchase->id,
                'description' => 'Supplier purchase log: ' . ($request->reference_no ? 'Ref ' . $request->reference_no : 'N/A'),
                'created_by' => session('school_user_id'),
            ]);

            // Increment item quantity
            $item = Item::findOrFail($request->item_id);
            $item->increment('quantity', $request->quantity);

            DB::commit();

            AuditLogController::log('purchases', 'create', 'Logged new purchase entry: Item ' . $item->name . ' x' . $request->quantity);
            return redirect()->route('school.inventory.purchases')->with('success', 'Purchase entry logged successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Purchase Store Error: ' . $e->getMessage());
            return back()->with('error', 'Error logging purchase: ' . $e->getMessage())->withInput();
        }
    }

    public function updatePurchase(Request $request, $id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'item_id' => 'required|exists:items,id',
            'vendor_id' => 'nullable|exists:vendors,id',
            'quantity' => 'required|integer|min:1',
            'unit_price' => 'required|numeric|min:0',
            'purchase_date' => 'required|date',
            'reference_no' => 'nullable|string|max:100',
            'note' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            $purchase = Purchase::findOrFail($id);
            $oldQuantity = $purchase->quantity;
            $oldItemId = $purchase->item_id;

            $totalAmount = $request->quantity * $request->unit_price;

            // Update purchase
            $purchase->update([
                'item_id' => $request->item_id,
                'vendor_id' => $request->vendor_id,
                'quantity' => $request->quantity,
                'unit_price' => $request->unit_price,
                'total_amount' => $totalAmount,
                'purchase_date' => $request->purchase_date,
                'reference_no' => $request->reference_no,
                'note' => $request->note,
                'updated_by' => session('school_user_id'),
            ]);

            // Update associated Stock ledger entry
            $stock = Stock::where('reference', 'Purchase #' . $purchase->id)->first();
            if ($stock) {
                $stock->update([
                    'item_id' => $request->item_id,
                    'quantity' => $request->quantity,
                    'date' => $request->purchase_date,
                    'description' => 'Supplier purchase log: ' . ($request->reference_no ? 'Ref ' . $request->reference_no : 'N/A'),
                    'updated_by' => session('school_user_id'),
                ]);
            }

            // Adjust stock counts
            if ($oldItemId == $request->item_id) {
                $item = Item::findOrFail($request->item_id);
                $diff = $request->quantity - $oldQuantity;
                if ($diff != 0) {
                    $item->increment('quantity', $diff);
                }
            } else {
                // Revert old item
                $oldItem = Item::findOrFail($oldItemId);
                $oldItem->decrement('quantity', $oldQuantity);

                // Update new item
                $newItem = Item::findOrFail($request->item_id);
                $newItem->increment('quantity', $request->quantity);
            }

            DB::commit();

            AuditLogController::log('purchases', 'update', 'Updated purchase entry #' . $purchase->id);
            return redirect()->route('school.inventory.purchases')->with('success', 'Purchase entry updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Purchase Update Error: ' . $e->getMessage());
            return back()->with('error', 'Error updating purchase: ' . $e->getMessage())->withInput();
        }
    }

    public function deletePurchase($id)
    {
        if (!$this->checkAuth()) return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);

        try {
            DB::beginTransaction();

            $purchase = Purchase::findOrFail($id);
            $item = Item::findOrFail($purchase->item_id);

            // Revert stock level
            $item->decrement('quantity', $purchase->quantity);

            // Delete associated Stock ledger entries
            Stock::where('reference', 'Purchase #' . $purchase->id)->delete();

            $purchase->delete();

            DB::commit();

            AuditLogController::log('purchases', 'delete', 'Deleted purchase entry #' . $id . ' (reverted quantity: ' . $purchase->quantity . ')');
            return response()->json(['success' => true, 'message' => 'Purchase entry deleted successfully.']);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Purchase Delete Error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    // --- STOCK IN CRUD (Manual) ---
    public function stockIn()
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();
        // Get stocks of type 'in' that are not purchase logs (reference doesn't start with 'Purchase #')
        $stocks = Stock::with('item')
            ->where('branch_id', $branchId)
            ->where('type', 'in')
            ->where(function($q) {
                $q->whereNull('reference')
                  ->orWhere('reference', 'not like', 'Purchase #%');
            })
            ->latest()
            ->get();

        $items = Item::where('branch_id', $branchId)->orderBy('name')->get();

        return view('school.inventory.stock_in', compact('stocks', 'items'));
    }

    public function storeStockIn(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'item_id' => 'required|exists:items,id',
            'quantity' => 'required|integer|min:1',
            'date' => 'required|date',
            'reference' => 'nullable|string|max:100',
            'description' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            $branchId = $this->getBranchId();
            $reference = $request->reference ?: 'Manual Entry';

            $stock = Stock::create([
                'branch_id' => $branchId,
                'item_id' => $request->item_id,
                'type' => 'in',
                'quantity' => $request->quantity,
                'date' => $request->date,
                'reference' => $reference,
                'description' => $request->description,
                'created_by' => session('school_user_id'),
            ]);

            // Increment item quantity
            $item = Item::findOrFail($request->item_id);
            $item->increment('quantity', $request->quantity);

            DB::commit();

            AuditLogController::log('stocks', 'create', 'Manual stock in: ' . $item->name . ' x' . $request->quantity);
            return redirect()->route('school.inventory.stock_in')->with('success', 'Stock entry logged successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Stock In Store Error: ' . $e->getMessage());
            return back()->with('error', 'Error logging stock: ' . $e->getMessage())->withInput();
        }
    }

    public function deleteStockIn($id)
    {
        if (!$this->checkAuth()) return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);

        try {
            DB::beginTransaction();

            $stock = Stock::findOrFail($id);
            if ($stock->type !== 'in' || (strpos($stock->reference, 'Purchase #') === 0)) {
                return response()->json(['success' => false, 'message' => 'Invalid deletion target.']);
            }

            $item = Item::findOrFail($stock->item_id);

            // Revert stock level (decrement)
            $item->decrement('quantity', $stock->quantity);
            $stock->delete();

            DB::commit();

            AuditLogController::log('stocks', 'delete', 'Deleted manual stock in #' . $id . ' (reverted quantity: ' . $stock->quantity . ')');
            return response()->json(['success' => true, 'message' => 'Stock entry deleted successfully.']);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Stock In Delete Error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    // --- STOCK OUT CRUD ---
    public function stockOut()
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();
        $stocks = Stock::with('item')
            ->where('branch_id', $branchId)
            ->where('type', 'out')
            ->latest()
            ->get();

        $items = Item::where('branch_id', $branchId)->orderBy('name')->get();

        return view('school.inventory.stock_out', compact('stocks', 'items'));
    }

    public function storeStockOut(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'item_id' => 'required|exists:items,id',
            'quantity' => 'required|integer|min:1',
            'date' => 'required|date',
            'reference' => 'nullable|string|max:100',
            'description' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            $item = Item::findOrFail($request->item_id);

            // Validate that we have enough stock available
            if ($item->quantity < $request->quantity) {
                return back()->with('error', 'Insufficient stock. Available: ' . $item->quantity)->withInput();
            }

            $branchId = $this->getBranchId();
            $reference = $request->reference ?: 'Manual Issue';

            $stock = Stock::create([
                'branch_id' => $branchId,
                'item_id' => $request->item_id,
                'type' => 'out',
                'quantity' => $request->quantity,
                'date' => $request->date,
                'reference' => $reference,
                'description' => $request->description,
                'created_by' => session('school_user_id'),
            ]);

            // Decrement item quantity
            $item->decrement('quantity', $request->quantity);

            DB::commit();

            AuditLogController::log('stocks', 'create', 'Manual stock out: ' . $item->name . ' x' . $request->quantity);
            return redirect()->route('school.inventory.stock_out')->with('success', 'Stock issue logged successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Stock Out Store Error: ' . $e->getMessage());
            return back()->with('error', 'Error logging stock issue: ' . $e->getMessage())->withInput();
        }
    }

    public function deleteStockOut($id)
    {
        if (!$this->checkAuth()) return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);

        try {
            DB::beginTransaction();

            $stock = Stock::findOrFail($id);
            if ($stock->type !== 'out') {
                return response()->json(['success' => false, 'message' => 'Invalid deletion target.']);
            }

            $item = Item::findOrFail($stock->item_id);

            // Revert stock level (increment back)
            $item->increment('quantity', $stock->quantity);
            $stock->delete();

            DB::commit();

            AuditLogController::log('stocks', 'delete', 'Deleted manual stock out #' . $id . ' (reverted quantity: ' . $stock->quantity . ')');
            return response()->json(['success' => true, 'message' => 'Stock issue reverted successfully.']);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Stock Out Delete Error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    // --- REPORTS ---
    public function reports(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();

        // 1. KPI Counts
        $totalItems = Item::where('branch_id', $branchId)->count();
        $totalCategories = ItemCategory::where('branch_id', $branchId)->count();
        $outOfStockCount = Item::where('branch_id', $branchId)->where('quantity', '<=', 0)->count();
        $totalPurchasesValue = Purchase::where('branch_id', $branchId)->sum('total_amount');

        // 2. Category stock breakdowns for Chart.js
        $categoryBreakdown = Item::where('items.branch_id', $branchId)
            ->join('item_categories', 'items.item_category_id', '=', 'item_categories.id')
            ->select('item_categories.name as category_name', DB::raw('SUM(items.quantity) as total_qty'))
            ->groupBy('item_categories.name')
            ->get();

        // 3. Stock Transaction Ledger with Filters
        $query = Stock::with('item')->where('branch_id', $branchId);

        if ($request->filled('item_id')) {
            $query->where('item_id', $request->item_id);
        }
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        if ($request->filled('start_date')) {
            $query->whereDate('date', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('date', '<=', $request->end_date);
        }

        $ledgerLogs = $query->latest('date')->latest('id')->get();
        $itemsList = Item::where('branch_id', $branchId)->orderBy('name')->get();

        return view('school.inventory.reports', compact(
            'totalItems',
            'totalCategories',
            'outOfStockCount',
            'totalPurchasesValue',
            'categoryBreakdown',
            'ledgerLogs',
            'itemsList'
        ));
    }
}
