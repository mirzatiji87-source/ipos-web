<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

abstract class SimpleMasterController extends Controller
{
    /**
     * Nama class model, contoh: Category::class.
     *
     * @return class-string<Model>
     */
    abstract protected function modelClass(): string;

    /**
     * Pengaturan tampilan dan routing.
     */
    abstract protected function config(): array;

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $query = $this->modelClass()::query();

        if (!empty($filters['search'])) {
            $search = $filters['search'];

            $query->where(function ($builder) use ($search) {
                $builder->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%");
            });
        }

        return view('simple-master.index', [
            'records' => $query->orderBy('code')
                ->paginate(10)
                ->withQueryString(),

            'filters' => $filters,
            'config' => $this->config(),
        ]);
    }

    public function create(): View
    {
        $modelClass = $this->modelClass();

        return view('simple-master.form', [
            'record' => new $modelClass(),
            'config' => $this->config(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->normalizeInput($request);

        $data = $request->validate($this->rules());

        $this->modelClass()::create($data);

        return redirect()
            ->route($this->config()['route'] . '.index')
            ->with('success', $this->config()['title'] . ' berhasil ditambahkan.');
    }

    public function edit(int $id): View
    {
        return view('simple-master.form', [
            'record' => $this->modelClass()::findOrFail($id),
            'config' => $this->config(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $record = $this->modelClass()::findOrFail($id);

        $this->normalizeInput($request);

        $data = $request->validate($this->rules($record->id));

        $record->update($data);

        return redirect()
            ->route($this->config()['route'] . '.index')
            ->with('success', $this->config()['title'] . ' berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $record = $this->modelClass()::findOrFail($id);

        $foreignKey = $this->config()['item_foreign_key'] ?? null;

        // Cek apakah master masih digunakan oleh barang,
        // termasuk barang yang sudah di-soft-delete.
        if (
            $foreignKey &&
            Item::withTrashed()
                ->where($foreignKey, $record->getKey())
                ->exists()
        ) {
            return redirect()
                ->route($this->config()['route'] . '.index')
                ->with(
                    'error',
                    $this->config()['title'] .
                    ' tidak bisa dihapus karena masih digunakan oleh data barang.'
                );
        }

        $record->delete();

        return redirect()
            ->route($this->config()['route'] . '.index')
            ->with('success', $this->config()['title'] . ' berhasil dihapus.');
    }

    private function rules(?int $ignoreId = null): array
    {
        $codeUnique = Rule::unique($this->config()['table'], 'code');

        if ($ignoreId !== null) {
            $codeUnique->ignore($ignoreId);
        }

        return [
            'code' => ['required', 'string', 'max:30', $codeUnique],
            'name' => ['required', 'string', 'max:100'],
        ];
    }

    private function normalizeInput(Request $request): void
    {
        $request->merge([
            'code' => strtoupper(trim((string) $request->input('code'))),
            'name' => trim((string) $request->input('name')),
        ]);
    }
}
