<?php

namespace App\Http\Controllers;

use App\Models\DepartmentWarehouse;
use App\Models\Item;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class BarcodeController extends Controller
{
    private function templates(): array
    {
        return [
            'rol_106x28mm' => 'ROL_106x28mm',
            'rol_96x18mm' => 'ROL_96x18mm',
            'tj_107_ok' => 'TJ-107-OK',
        ];
    }

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'keyword_1' => ['nullable', 'string', 'max:100'],
            'keyword_2' => ['nullable', 'string', 'max:100'],
            'keyword_3' => ['nullable', 'string', 'max:150'],
            'brand' => ['nullable', 'string', 'max:100'],
            'warehouse' => ['nullable', 'string', 'max:100'],

            'sort_by' => [
                'nullable',
                Rule::in(['code', 'name', 'barcode', 'selling_price']),
            ],

            'sort_direction' => [
                'nullable',
                Rule::in(['asc', 'desc']),
            ],

            'mode' => [
                'nullable',
                Rule::in(['single', 'all', 'selected', 'shelf']),
            ],

            'item_ids' => ['nullable', 'array', 'max:500'],

            'item_ids.*' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('items', 'id')->whereNull('deleted_at'),
            ],

            'source_column' => [
                'nullable',
                Rule::in(['code', 'barcode']),
            ],

            'quantity' => [
                'nullable',
                'integer',
                'min:1',
                'max:200',
            ],

            'template' => [
                'nullable',
                Rule::in(array_keys($this->templates())),
            ],
        ]);

        $filters = array_merge([
            'keyword_1' => '',
            'keyword_2' => '',
            'keyword_3' => '',
            'brand' => '',
            'warehouse' => '',
            'sort_by' => 'code',
            'sort_direction' => 'asc',
            'mode' => 'single',
            'item_ids' => [],
            'source_column' => 'code',
            'quantity' => 1,
            'template' => 'rol_106x28mm',
        ], $filters);

        $query = Item::query()
            ->with(['categoryMaster', 'unitMaster'])
            ->addSelect([
                'stock_balance' => StockMovement::query()
                    ->selectRaw(
                        'COALESCE(SUM(quantity_in - quantity_out), 0)'
                    )
                    ->whereColumn('stock_movements.item_id', 'items.id'),
            ]);

        // Kata Kunci 1: kode item, barcode, atau nama.
        if ($filters['keyword_1'] !== '') {
            $keyword = $filters['keyword_1'];

            $query->where(function ($builder) use ($keyword) {
                $builder->where('code', 'like', "%{$keyword}%")
                    ->orWhere('barcode', 'like', "%{$keyword}%")
                    ->orWhere('name', 'like', "%{$keyword}%");
            });
        }

        // Kata Kunci 2: jenis, satuan, atau rak.
        if ($filters['keyword_2'] !== '') {
            $keyword = $filters['keyword_2'];

            $query->where(function ($builder) use ($keyword) {
                $builder->where('rack', 'like', "%{$keyword}%")
                    ->orWhereHas('categoryMaster', function ($category) use ($keyword) {
                        $category->where('code', 'like', "%{$keyword}%")
                            ->orWhere('name', 'like', "%{$keyword}%");
                    })
                    ->orWhereHas('unitMaster', function ($unit) use ($keyword) {
                        $unit->where('code', 'like', "%{$keyword}%")
                            ->orWhere('name', 'like', "%{$keyword}%");
                    });
            });
        }

        // Kata Kunci 3: keterangan.
        if ($filters['keyword_3'] !== '') {
            $query->where(
                'description',
                'like',
                '%' . $filters['keyword_3'] . '%'
            );
        }

        // Filter merek.
        if ($filters['brand'] !== '') {
            $query->where('brand', $filters['brand']);
        }

        // Filter kantor/gudang.
        // Kolom warehouse pada tabel items masih berupa teks.
        if ($filters['warehouse'] !== '') {
            $query->where('warehouse', $filters['warehouse']);
        }

        $items = $query
            ->orderBy($filters['sort_by'], $filters['sort_direction'])
            ->limit(500)
            ->get();

        $selectedItems = collect();
        $labels = collect();
        $processed = $request->boolean('preview');

        if ($processed) {
            $mode = $filters['mode'];
            $selectedIds = array_map(
                'intval',
                $filters['item_ids']
            );

            if ($mode === 'all') {
                $selectedItems = Item::with(['unitMaster', 'categoryMaster'])
                    ->where('is_for_sale', true)
                    ->orderBy('code')
                    ->limit(500)
                    ->get();
            } else {
                if ($mode === 'single' && count($selectedIds) !== 1) {
                    throw ValidationException::withMessages([
                        'item_ids' => 'Pilih tepat satu item untuk opsi cetak satu item.',
                    ]);
                }

                if (
                    in_array($mode, ['selected', 'shelf'], true)
                    && count($selectedIds) < 1
                ) {
                    throw ValidationException::withMessages([
                        'item_ids' => 'Pilih minimal satu item terlebih dahulu.',
                    ]);
                }

                $selectedItems = Item::with(['unitMaster', 'categoryMaster'])
                    ->whereIn('id', $selectedIds)
                    ->orderBy('code')
                    ->get();
            }

            if ($selectedItems->isEmpty()) {
                throw ValidationException::withMessages([
                    'item_ids' => 'Tidak ada item yang dapat dicetak.',
                ]);
            }

            if ($filters['source_column'] === 'barcode') {
                $missingBarcode = $selectedItems->contains(
                    fn(Item $item) => blank($item->barcode)
                );

                if ($missingBarcode) {
                    throw ValidationException::withMessages([
                        'source_column' =>
                        'Ada item yang belum memiliki barcode. Lengkapi data barcode terlebih dahulu.',
                    ]);
                }
            }

            foreach ($selectedItems as $item) {
                $repeat = $mode === 'single'
                    ? (int) $filters['quantity']
                    : 1;

                $value = $filters['source_column'] === 'barcode'
                    ? $item->barcode
                    : $item->code;

                for ($i = 0; $i < $repeat; $i++) {
                    $labels->push([
                        'item' => $item,
                        'value' => $value,
                    ]);
                }
            }

            if ($labels->count() > 500) {
                throw ValidationException::withMessages([
                    'quantity' => 'Maksimal 500 label untuk satu proses cetak.',
                ]);
            }
        }

        return view('barcode.index', [
            'items' => $items,
            'selectedItems' => $selectedItems,
            'labels' => $labels,
            'filters' => $filters,
            'templates' => $this->templates(),
            'processed' => $processed,
            'brands' => Item::whereNotNull('brand')
                ->where('brand', '<>', '')
                ->distinct()
                ->orderBy('brand')
                ->pluck('brand'),
            'warehouses' => DepartmentWarehouse::orderBy('code')->get(),
            'supplierFilterAvailable' => false,
        ]);
    }
}
