<?php

namespace App\Http\Controllers;

use App\Models\Sandi;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SandiController extends Controller
{
    public function index(): View
    {
        return view('sandis.index', [
            'records' => Sandi::orderBy('angka')->get(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $record = Sandi::findOrFail($id);

        $request->merge([
            'huruf' => strtoupper(trim((string) $request->input('huruf'))),
        ]);

        $data = $request->validate([
            'huruf' => ['nullable', 'string', 'alpha', 'size:1'],
        ]);

        $record->update($data);

        return redirect()
            ->route('sandis.index')
            ->with('success', 'Pasangan huruf berhasil diperbarui.');
    }
}
