@extends('layouts.app')
@section('title', $action . ' Aktivitas')

@section('content')
    <div style="background: white; padding: 20px; border: 1px solid #ccc; max-width: 600px; margin: 20px auto;">
        <h1>{{ $action }} Aktivitas</h1>
        
        <form method="POST" action="{{ isset($item) ? route('aktivitas.update', $item['id']) : route('aktivitas.store') }}">
            @csrf
            
            @if(isset($item))
                @method('PUT') 
            @endif

            <p>
                <label for="nama">Nama Aktivitas:</label><br>
                <input type="text" id="nama" name="nama" value="{{ $item['nama'] ?? '' }}" required style="width: 100%; padding: 8px; box-sizing: border-box;">
            </p>
            <p>
                <label for="deskripsi">Deskripsi:</label><br>
                <textarea id="deskripsi" name="deskripsi" required style="width: 100%; padding: 8px; box-sizing: border-box;">{{ $item['deskripsi'] ?? '' }}</textarea>
            </p>
            <p>
                <label for="tanggal">Tanggal:</label><br>
                <input type="date" id="tanggal" name="tanggal" value="{{ $item['tanggal'] ?? '' }}" required style="width: 100%; padding: 8px; box-sizing: border-box;">
            </p>
            <p>
                <label for="status">Status:</label><br>
                <select id="status" name="status" required style="padding: 8px;">
                    <option value="Berjalan" {{ (isset($item) && $item['status'] == 'Berjalan') ? 'selected' : '' }}>Berjalan</option>
                    <option value="Selesai" {{ (isset($item) && $item['status'] == 'Selesai') ? 'selected' : '' }}>Selesai</option>
                </select>
            </p>
            
            <button type="submit" style="background-color: #008CBA; color: white; padding: 10px 15px; border: none; border-radius: 5px; cursor: pointer;">
                Simpan
            </button>
            <a href="{{ route('aktivitas') }}" style="margin-left: 10px;">Batal</a>
        </form>
    </div>
@endsection