<?php

namespace App\Http\Controllers;

use App\Models\DepartmentWarehouse;
use App\Models\Item;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StockCardController extends Controller
{
    public function index(Request $request): View
    {
        $request->merge([
            'item_code' => strtoupper(
                trim((string) $request->input('item_code'))
            ),
        ]);

        $process = $request->boolean('process');

        $filters = $request->validate([
            'process' => ['nullable', 'boolean'],

            'item_code' => [
                'nullable',
                'required_if:process,1',
                'string',
                'max:50',
                Rule::exists('items', 'code')->whereNull('deleted_at'),
            ],

            'month' => ['nullable', 'integer', 'between:1,12'],

            'year' => ['nullable', 'integer', 'between:2000,2100'],

            'warehouse_id' => [
                'nullable',
                'integer',
                Rule::exists('department_warehouses', 'id')
                    ->whereNull('deleted_at'),
            ],
        ]);

        $month = $filters['month'] ?? now()->month;
        $year = $filters['year'] ?? now()->year;
        $warehouseId = $filters['warehouse_id'] ?? null;

        $startDate = Carbon::create($year, $month, 1)->startOfMonth();
        $endDate = $startDate->copy()->endOfMonth();

        $item = null;
        $movements = collect();

        $totals = [
            'opening_balance' => 0,
            'total_in' => 0,
            'total_out' => 0,
            'closing_balance' => 0,
        ];

        if ($process && !empty($filters['item_code'])) {
            $item = Item::where('code', $filters['item_code'])
                ->firstOrFail();

            $baseQuery = StockMovement::query()
                ->where('item_id', $item->id);

            if ($warehouseId) {
                $baseQuery->where(
                    'department_warehouse_id',
                    $warehouseId
                );
            }

            // Saldo sebelum periode yang dipilih.
            $beforeQuery = (clone $baseQuery)
                ->where('transaction_date', '<', $startDate->toDateString());

            $openingBalance =
                (float) (clone $beforeQuery)->sum('quantity_in')
                -
                (float) (clone $beforeQuery)->sum('quantity_out');

            // Mutasi selama periode.
            $movements = (clone $baseQuery)
                ->whereBetween('transaction_date', [
                    $startDate->toDateString(),
                    $endDate->toDateString(),
                ])
                ->orderBy('transaction_date')
                ->orderBy('id')
                ->get();

            $totalIn = (float) $movements->sum('quantity_in');
            $totalOut = (float) $movements->sum('quantity_out');

            // Hitung saldo berjalan.
            $runningBalance = $openingBalance;

            foreach ($movements as $movement) {
                $runningBalance += (float) $movement->quantity_in;
                $runningBalance -= (float) $movement->quantity_out;

                $movement->running_balance = $runningBalance;
            }

            $totals = [
                'opening_balance' => $openingBalance,
                'total_in' => $totalIn,
                'total_out' => $totalOut,
                'closing_balance' => $runningBalance,
            ];
        }

        return view('stock-card.index', [
            'item' => $item,
            'movements' => $movements,
            'totals' => $totals,

            'items' => Item::select('code', 'name')
                ->orderBy('code')
                ->get(),

            'warehouses' => DepartmentWarehouse::orderBy('code')->get(),

            'filters' => [
                'item_code' => $filters['item_code'] ?? '',
                'month' => $month,
                'year' => $year,
                'warehouse_id' => $warehouseId,
            ],

            'processed' => $process,
        ]);
    }
}
