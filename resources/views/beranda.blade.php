@extends('layouts.app')
@section('title', 'Beranda')

@section('content') 
    <div style="background: white; padding: 20px; border: 1px solid #cccccc;">
        {{-- Notifikasi --}}
        @if(session('success'))
            <div style="background: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                {{ session('success') }}
            </div>
        @endif
        
        @if(session('error'))
            <div style="background: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                {{ session('error') }}
            </div>
        @endif

        <h1>Selamat Datang di Portofolio Saya</h1>
        <p>Ini percobaan saya.</p>
        
        {{-- Info status login --}}
        @auth
            <div style="margin-top: 20px; padding: 15px; background: #e8f4fd; border-radius: 5px;">
                <p><strong>Status:</strong> Anda login sebagai Admin</p>
                <p>
                    <a href="{{ route('admin.dashboard') }}" style="color: #0d6efd; text-decoration: none;">📊 Ke Dashboard Admin</a> | 
                    <form action="{{ route('admin.logout') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" style="background: none; border: none; color: #dc3545; cursor: pointer; text-decoration: underline;">🚪 Logout</button>
                    </form>
                </p>
            </div>
        @else
            <div style="margin-top: 20px; padding: 15px; background: #f8f9fa; border-radius: 5px;">
                <p><strong>Admin?</strong> <a href="{{ route('admin.login') }}" style="color: #0d6efd; text-decoration: none;">🔐 Login di sini</a></p>
            </div>
        @endauth
    </div>
@endsection