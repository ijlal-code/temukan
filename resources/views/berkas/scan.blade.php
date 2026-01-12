<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Realtime Scanner</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/html5-qrcode"></script>
    <style>#reader { border: none !important; }</style>
</head>
<body class="bg-gray-900 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <div class="bg-white rounded-3xl p-6 shadow-2xl overflow-hidden text-center">
            <h2 class="text-xl font-bold mb-4">Scanner Berkas</h2>
            
            <div id="reader" class="rounded-2xl overflow-hidden bg-gray-100"></div>

            <div id="result-box" class="mt-4 p-4 rounded-xl font-medium bg-gray-50 text-gray-500 border">
                Arahkan kamera ke QR Code
            </div>

            <button id="btn-stop" onclick="stopAlarm()" class="hidden w-full mt-4 py-4 bg-red-600 text-white font-bold rounded-xl animate-pulse">
                🛑 MATIKAN ALARM & SCAN LAGI
            </button>

            <a href="{{ route('home') }}" class="block mt-6 text-sm text-gray-400 hover:text-indigo-600 transition">Kembali ke Dashboard</a>
        </div>
    </div>

    <audio id="alarmSound" src="{{ asset('audio/alarm.mp3') }}" loop></audio>

    <script>
        const alarm = document.getElementById('alarmSound');
        const btnStop = document.getElementById('btn-stop');
        const resultBox = document.getElementById('result-box');
        let isProcessing = false;

        function onScanSuccess(decodedText) {
            if (isProcessing) return;
            isProcessing = true; // Mengunci scanner agar tidak memproses berulang

            fetch("{{ route('check.qr') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ kode: decodedText })
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'found') {
                    resultBox.innerHTML = `✅ DITEMUKAN:<br><span class="text-xl">${data.data.nama_berkas}</span>`;
                    resultBox.className = 'mt-4 p-4 rounded-xl font-bold bg-green-600 text-white';
                    
                    // Bunyikan alarm terus-menerus
                    alarm.play();
                    btnStop.classList.remove('hidden');
                } else {
                    resultBox.innerHTML = `❌ TIDAK TERDAFTAR:<br>${decodedText}`;
                    resultBox.className = 'mt-4 p-4 rounded-xl font-bold bg-red-600 text-white';
                    
                    // Buka kunci setelah 2 detik untuk scan ulang jika tidak ditemukan
                    setTimeout(() => {
                        isProcessing = false;
                        resetUI();
                    }, 2000);
                }
            })
            .catch(() => {
                isProcessing = false;
                alert("Error koneksi");
            });
        }

        function stopAlarm() {
            alarm.pause();
            alarm.currentTime = 0;
            btnStop.classList.add('hidden');
            isProcessing = false; // Membuka kunci scanner untuk pemindaian berikutnya
            resetUI();
        }

        function resetUI() {
            resultBox.innerText = "Arahkan kamera ke QR Code";
            resultBox.className = 'mt-4 p-4 rounded-xl font-medium bg-gray-50 text-gray-500 border';
        }

        let scanner = new Html5QrcodeScanner("reader", { fps: 10, qrbox: 250 });
        scanner.render(onScanSuccess);
    </script>
</body>
</html>