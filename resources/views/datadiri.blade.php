@extends('layouts.app')
@section('title', 'Data Diri') 

@section('content') 
    <div style="background: white; padding: 20px; border: 1px solid #ccc;">
        <h1>Data Diri</h1>
        <img src="{{ asset('images/profil.jpg') }}" alt="Foto Profil" width="200" style="display: block; margin-bottom: 15px;"> 
        <p><strong>Nama:</strong> Rosyid Maulana</p> <p><strong>Pekerjaan:</strong> Mahasiswa / Programmer</p> 
        <p><strong>Alamat:</strong> Babadan, Banjarnegara</p> </div>
@endsection