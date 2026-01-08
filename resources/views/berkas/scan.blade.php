<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scanner Realtime</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
    <style>
        body { font-family: sans-serif; text-align: center; background: #f4f4f4; padding: 20px; }
        
        #reader { 
            width: 100%; 
            max-width: 500px; 
            margin: 0 auto; 
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        /* Kotak Hasil */
        #result-box { 
            margin-top: 20px; 
            padding: 20px; 
            border-radius: 8px; 
            font-size: 1.2rem; 
            font-weight: bold; 
            min-height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            background: #fff;
            color: #555;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        /* Warna Status */
        .status-idle { background: #fff; border: 2px solid #ddd; }
        .status-found { background-color: #28a745; color: white; border: 2px solid #1e7e34; transform: scale(1.02); }
        .status-notfound { background-color: #dc3545; color: white; border: 2px solid #bd2130; }
        
        .btn-back { margin-bottom: 20px; display: inline-block; text-decoration: none; color: #333; }
    </style>
</head>
<body>

    <a href="{{ route('home') }}" class="btn-back">← Kembali ke Dashboard</a>
    <h2>SCANNER REALTIME</h2>

    <div id="reader"></div>

    <div id="result-box" class="status-idle">
        Arahkan kamera ke QR Code...
    </div>

    <audio id="alarmSound" src="{{ asset('audio/alarm.mp3') }}"></audio>

    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const alarm = document.getElementById('alarmSound');
        const resultBox = document.getElementById('result-box');
        
        // VARIABLE PENTING: Untuk mencegah spam scan
        let isProcessing = false; 

        function onScanSuccess(decodedText, decodedResult) {
            // 1. Jika sedang memproses scan sebelumnya, abaikan scan baru ini
            if (isProcessing) return;

            // 2. Kunci proses agar tidak scan berulang-ulang secepat kilat
            isProcessing = true;

            // Tampilkan status "Memeriksa..." (Opsional, agar terlihat responsif)
            // resultBox.innerText = "Memeriksa..."; 

            // 3. Kirim ke Server
            fetch("{{ route('check.qr') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": csrfToken
                },
                body: JSON.stringify({ kode: decodedText })
            })
            .then(response => response.json())
            .then(data => {
                if(data.status === 'found') {
                    // --- JIKA COCOK ---
                    
                    // A. Update Tampilan Body
                    resultBox.innerHTML = `✅ DITEMUKAN: <br>${data.data.nama_berkas}`;
                    resultBox.className = 'status-found'; // Ubah warna jadi hijau
                    
                    // B. Bunyikan Alarm Langsung
                    // Reset audio ke awal biar kalau scan cepat bunyinya tidak terpotong
                    alarm.currentTime = 0; 
                    alarm.play().catch(e => console.log("Audio error:", e));

                } else {
                    // --- JIKA TIDAK DIKENAL ---
                    resultBox.innerHTML = `❌ TIDAK TERDAFTAR: <br>${decodedText}`;
                    resultBox.className = 'status-notfound'; // Ubah warna jadi merah
                }
            })
            .catch(error => {
                console.error('Error:', error);
                resultBox.innerText = "Error Koneksi";
            })
            .finally(() => {
                // 4. BUKA KUNCI (COOLDOWN)
                // Beri jeda 2 detik (2000ms) sebelum boleh scan lagi.
                // Ini mencegah alarm bunyi 'tet-tet-tet' terlalu cepat.
                setTimeout(() => {
                    isProcessing = false;
                    
                    // Opsional: Kembalikan tampilan ke "Siap Scan" setelah 3 detik
                    // resultBox.className = 'status-idle';
                    // resultBox.innerText = "Siap Scan...";
                }, 2000); 
            });
        }

        // Konfigurasi Scanner
        let html5QrcodeScanner = new Html5QrcodeScanner(
            "reader", 
            { 
                fps: 10, // Frame per second (kecepatan scan)
                qrbox: { width: 250, height: 250 },
                aspectRatio: 1.0
            },
            /* verbose= */ false
        );
        
        html5QrcodeScanner.render(onScanSuccess);
    </script>
</body>
</html>