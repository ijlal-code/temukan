<!DOCTYPE html>
<html>
<head>
    <title>Scanner Validasi</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
    <style>
        body { font-family: sans-serif; text-align: center; background: #f4f4f4; }
        #reader { width: 100%; max-width: 500px; margin: 20px auto; border: 5px solid #fff; }
        #result { margin-top: 20px; font-size: 1.5rem; font-weight: bold; padding: 20px; }
        .success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    </style>
</head>
<body>

    <h1>SCANNER VALIDASI BERKAS</h1>
    <a href="{{ route('home') }}">Kembali ke Home</a>

    <div id="reader"></div>
    <div id="result">Menunggu Scan...</div>

    <audio id="alarmSound" src="{{ asset('audio/alarm.mp3') }}"></audio>

    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const alarm = document.getElementById('alarmSound');
        
        function onScanSuccess(decodedText, decodedResult) {
            // Matikan scanner sementara agar tidak spam request
            html5QrcodeScanner.pause();

            // Kirim data ke Backend Laravel via Fetch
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
                const resultDiv = document.getElementById('result');

                if(data.status === 'found') {
                    // JIKA DATA COCOK DI DATABASE
                    resultDiv.innerHTML = `✅ DITEMUKAN: ${data.data.nama_berkas} (${data.data.kode_unik})`;
                    resultDiv.className = 'success';
                    
                    // Mainkan Alarm
                    alarm.play();
                    
                    alert("ALARM: BERKAS VALID DITEMUKAN!");
                } else {
                    // JIKA TIDAK ADA DI DATABASE
                    resultDiv.innerHTML = `❌ TIDAK DIKENAL: ${decodedText}`;
                    resultDiv.className = 'error';
                }

                // Lanjutkan scanning setelah 2 detik
                setTimeout(() => {
                    html5QrcodeScanner.resume();
                    resultDiv.innerHTML = "Menunggu Scan...";
                    resultDiv.className = '';
                }, 3000);
            })
            .catch(error => {
                console.error('Error:', error);
                alert("Terjadi kesalahan koneksi");
                html5QrcodeScanner.resume();
            });
        }

        let html5QrcodeScanner = new Html5QrcodeScanner(
            "reader", { fps: 10, qrbox: 250 });
        html5QrcodeScanner.render(onScanSuccess);
    </script>
</body>
</html>