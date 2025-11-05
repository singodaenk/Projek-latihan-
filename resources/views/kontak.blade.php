@extends('layouts.app')
@section('title', 'Kontak')

@section('content')
    <div style="background: white; padding: 20px; border: 1px solid #ccc;">
        <h1>Hubungi Saya</h1>
        
        <form id="contactForm">
            <p>
                <label for="nama">Nama:</label><br>
                <input type="text" id="nama" name="nama" value=""> </p>
            <p>
                <label for="email">Email:</label><br>
                <input type="email" id="email" name="email" value=""> </p>
            <p>
                <label for="wa">No. HP (WhatsApp):</label><br>
                <input type="text" id="wa" name="wa" value=""> </p>
            <p>
                <label for="pesan">Pesan:</label><br>
                <textarea id="pesan" name="pesan"></textarea> </p>
            
            <button type="button" onclick="kirimKeWhatsApp()" style="background-color: #25D366; color: white; padding: 10px 15px; border: none; border-radius: 5px; cursor: pointer;">
                Kirim ke WhatsApp
            </button>
        </form>

        <script>
            function kirimKeWhatsApp() {
                const nama = document.getElementById('nama').value;
                const email = document.getElementById('email').value;
                const wa = document.getElementById('wa').value;
                const pesan = document.getElementById('pesan').value;
                
                // Ganti dengan nomor WhatsApp Anda (dengan kode negara)
                const nomorWhatsappTujuan = "6285643647959"; 
                
                const textPesan = `Halo Rosyid, saya ${nama} (${email}). Saya ingin menghubungi Anda terkait ini:\n\n*Pesan:*\n${pesan}\n\n*Nomor WA Kontak:*\n${wa}`;
                
                // Mengkodekan pesan agar aman untuk URL
                const encodedText = encodeURIComponent(textPesan);
                
                // Membuat link WhatsApp
                const whatsappLink = `https://wa.me/${085643647959}?text=${encodedText}`;
                
                // Membuka link di tab baru
                window.open(whatsappLink, '_blank');
            }
        </script>
    </div>
@endsection