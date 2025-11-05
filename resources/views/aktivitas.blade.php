@extends('layouts.app')
@section('title', 'Aktivitas')

@section('content')
    <div style="background: white; padding: 20px; border: 1px solid #ccc; max-width: 800px; margin: 20px auto;">
        
        @if(session('success'))
            <div style="background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; padding: 10px; margin-bottom: 15px; border-radius: 5px;">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div style="background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; padding: 10px; margin-bottom: 15px; border-radius: 5px;">
                {{ session('error') }}
            </div>
        @endif

        <h1>Daftar Aktivitas</h1>
        
        <a href="{{ route('aktivitas.create') }}" 
           style="background-color: #2ecc71; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; display: inline-block; margin-bottom: 15px;">
           Tambah Aktivitas
        </a>
        
        <table border="1" style="width: 100%; border-collapse: collapse; text-align: center;">
            <thead>
                <tr>
                    <th style="padding: 8px; background-color: #f2f2f2;">Nama Aktivitas</th>
                    <th style="padding: 8px; background-color: #f2f2f2;">Deskripsi</th>
                    <th style="padding: 8px; background-color: #f2f2f2;">Tanggal</th>
                    <th style="padding: 8px; background-color: #f2f2f2;">Status</th>
                    <th style="padding: 8px; background-color: #f2f2f2;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($aktivitas as $item)
                    <tr>
                        <td style="padding: 8px;">{{ $item['nama'] }}</td>
                        <td style="padding: 8px;">{{ $item['deskripsi'] }}</td>
                        <td style="padding: 8px;">{{ $item['tanggal'] }}</td>
                        <td style="padding: 8px;">{{ $item['status'] }}</td>
                        <td style="padding: 8px;">
                            <a href="{{ route('aktivitas.edit', $item['id']) }}" 
                               style="color: #3498db; text-decoration: none; margin-right: 10px;">Edit</a>
                            
                            <form action="{{ route('aktivitas.destroy', $item['id']) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Yakin ingin menghapus aktivitas ini?')" style="color: #e74c3c; background: none; border: none; cursor: pointer; padding: 0;">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="padding: 8px;">Belum ada data aktivitas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection