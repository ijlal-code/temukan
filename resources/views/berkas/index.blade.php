<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Berkas</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-gray-50 min-h-screen p-6">
    <div class="max-w-5xl mx-auto">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-2xl font-bold text-gray-800">Daftar Berkas QR</h1>
            <a href="{{ route('scan') }}" class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition">🚀 Scan Berkas</a>
        </div>

        <div class="grid md:grid-cols-3 gap-6">
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 h-fit">
                <h2 class="font-semibold mb-4 text-gray-700">Tambah Berkas</h2>
                <form action="{{ route('store') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="text" name="nama_berkas" placeholder="Nama Berkas" class="w-full border rounded-lg p-2 outline-none focus:ring-2 focus:ring-indigo-500" required>
                    <input type="text" name="kode_unik" placeholder="Kode Unik (Contoh: DOK-01)" class="w-full border rounded-lg p-2 outline-none focus:ring-2 focus:ring-indigo-500" required>
                    <button class="w-full bg-gray-900 text-white py-2 rounded-lg hover:bg-black transition">Simpan</button>
                </form>
            </div>

            <div class="md:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <table class="w-full text-left">
                    <thead class="bg-gray-50 border-b border-gray-100">
                        <tr>
                            <th class="p-4 text-sm font-semibold text-gray-600">Info Berkas</th>
                            <th class="p-4 text-sm font-semibold text-gray-600 text-center">QR</th>
                            <th class="p-4 text-sm font-semibold text-gray-600 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($data_berkas as $item)
                        <tr>
                            <td class="p-4">
                                <p class="font-medium text-gray-800">{{ $item->nama_berkas }}</p>
                                <p class="text-xs text-indigo-500 font-mono">{{ $item->kode_unik }}</p>
                            </td>
                            <td class="p-4 text-center">
                                <div class="inline-block border p-1 rounded bg-white">
                                    {!! QrCode::size(50)->generate($item->kode_unik) !!}
                                </div>
                            </td>
                            <td class="p-4">
                                <div class="flex justify-center gap-3">
                                    <button onclick="editNama({{ $item->id }}, '{{ $item->nama_berkas }}')" class="text-blue-500 hover:scale-110 transition">✏️</button>
                                    <form action="{{ route('destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus berkas ini?')">
                                        @csrf @method('DELETE')
                                        <button class="text-red-500 hover:scale-110 transition">🗑️</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <form id="edit-form" method="POST" class="hidden">
        @csrf @method('PUT')
        <input type="hidden" name="nama_berkas" id="edit-input">
    </form>

    <script>
        function editNama(id, oldName) {
            const newName = prompt("Ubah nama berkas:", oldName);
            if (newName && newName !== oldName) {
                const form = document.getElementById('edit-form');
                form.action = `/berkas/${id}`;
                document.getElementById('edit-input').value = newName;
                form.submit();
            }
        }
    </script>
</body>
</html>