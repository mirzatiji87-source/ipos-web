@extends('layouts.app')

@section('title', 'Sandi | iPos Web')
@section('breadcrumb', 'Master Data / Sandi')
@section('page_heading', 'Pengaturan Sandi')

@section('content')

@include('partials.master-styles')

<div class="mst-page">

    @if(session('success'))
    <div class="mst-alert mst-success">
        {{ session('success') }}
    </div>
    @endif

    @if($errors->any())
    <div class="mst-form-alert">
        @foreach($errors->all() as $error)
        <div>{{ $error }}</div>
        @endforeach
    </div>
    @endif

    <div class="mst-panel">

        <div class="mst-toolbar">
            <p>Pengaturan pasangan angka dan huruf.</p>
        </div>

        <div class="mst-table-wrap">
            <table class="mst-table">

                <thead>
                    <tr>
                        <th>ANGKA</th>
                        <th>HURUF</th>
                        <th>AKSI</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($records as $record)
                    <tr>
                        <td class="mst-code">
                            {{ $record->angka }}
                        </td>

                        <td>
                            <form
                                id="sandi-form-{{ $record->id }}"
                                method="POST"
                                action="{{ route('sandis.update', $record->id) }}">
                                @csrf
                                @method('PUT')

                                <input
                                    type="text"
                                    name="huruf"
                                    maxlength="1"
                                    value="{{ old('huruf', $record->huruf) }}"
                                    placeholder="Huruf"
                                    aria-label="Huruf untuk angka {{ $record->angka }}"
                                    style="width: 100%; max-width: 120px; padding: 9px 10px; border: 1px solid #d1d5db; border-radius: 6px;">
                            </form>
                        </td>

                        <td>
                            <button
                                type="submit"
                                form="sandi-form-{{ $record->id }}"
                                class="mst-btn mst-primary">
                                Simpan
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>

            </table>
        </div>

        <div style="padding: 14px 16px; font-size: 12px; color: #64748b;">
            Total {{ $records->count() }} pasangan angka.
        </div>

    </div>
</div>

@endsection