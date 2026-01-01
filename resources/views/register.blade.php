<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Si Kamba</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .text-telkom { color: #8a1b28; }
        .bg-telkom { background-color: #8a1b28; }
        .btn-telkom {
            background: linear-gradient(90deg, #8a1b28 0%, #bd2335 100%);
        }
        .btn-telkom:hover {
            background: linear-gradient(90deg, #6d141f 0%, #a31c2c 100%);
        }
        
        /* Style Toggle Role */
        input[type="radio"]:checked + label {
            background-color: #8a1b28;
            color: white;
            border-color: #8a1b28;
        }
        #field-prodi { transition: all 0.3s ease-in-out; }
    </style>
</head>
<body class="bg-gray-100 font-sans antialiased">

    <div class="min-h-screen flex flex-col justify-center items-center py-10 px-4">
        <div class="w-full sm:max-w-2xl bg-white shadow-xl rounded-[20px] overflow-hidden p-8 sm:p-10">
            
            <div class="text-center mb-8">
                <h2 class="text-3xl font-bold text-gray-900">Buat Akun Baru</h2>
                <p class="text-gray-500 mt-2 text-sm">Lengkapi data diri untuk bergabung di Si Kamba</p>
            </div>

            <form method="POST" action="{{ route('register') }}">
                @csrf
                
                <div class="mb-4">
                    <label class="block text-sm font-bold text-gray-700 mb-1">Nama Lengkap</label>
                    <input type="text" name="name" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-[#8a1b28] focus:border-[#8a1b28]" placeholder="Masukkan nama lengkap" required>
                </div>

                <div class="grid grid-cols-1 gap-4 mb-4" id="grid-container">
                    <div>
                        <label id="label-id" class="block text-sm font-bold text-gray-700 mb-1">NIM</label>
                        <input id="input-id" type="text" name="nomor_induk" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-[#8a1b28]" placeholder="Nomor Induk Mahasiswa" required>
                    </div>
                    
                    <div id="field-prodi">
                        <label class="block text-sm font-bold text-gray-700 mb-1">Program Studi</label>
                        <select name="prodi" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-[#8a1b28]">
                            <option value="" disabled selected>Pilih Prodi</option>
                            <option value="Informatika">S1 Informatika</option>
                            <option value="Sistem Informasi">S1 Sistem Informasi</option>
                            <option value="Elektro">S1 Teknik Elektro</option>
                            <option value="DKV">S1 Desain Komunikasi Visual</option>
                        </select>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-bold text-gray-700 mb-1">Email Kampus</label>
                    <input type="email" name="email" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-[#8a1b28]" placeholder="nama@kampus.ac.id" required>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-bold text-gray-700 mb-1">Password</label>
                    <div class="relative w-full">
                        <input type="password" id="password" name="password" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-[#8a1b28] pr-12" placeholder="Minimal 8 karakter" required>
                        
                        <button type="button" onclick="togglePassword('password', 'icon-pass-1')" class="absolute inset-y-0 right-0 flex items-center pr-4 z-50 focus:outline-none">
                            <svg id="icon-pass-1" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-400 hover:text-[#8a1b28]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-bold text-gray-700 mb-1">Konfirmasi Password</label>
                    <div class="relative w-full">
                        <input type="password" id="password_confirmation" name="password_confirmation" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-[#8a1b28] pr-12" placeholder="Ulangi password" required>
                        
                        <button type="button" onclick="togglePassword('password_confirmation', 'icon-pass-2')" class="absolute inset-y-0 right-0 flex items-center pr-4 z-50 focus:outline-none">
                            <svg id="icon-pass-2" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-400 hover:text-[#8a1b28]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-bold text-gray-700 mb-2">Daftar Sebagai</label>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <input type="radio" id="role_mhs" name="role" value="mahasiswa" class="hidden peer" checked onchange="toggleRole()">
                            <label for="role_mhs" class="block text-center px-4 py-3 rounded-lg border border-gray-300 cursor-pointer hover:bg-gray-50 peer-checked:bg-telkom peer-checked:text-white font-medium transition-colors duration-200">
                                Mahasiswa
                            </label>
                        </div>
                        <div>
                            <input type="radio" id="role_dosen" name="role" value="dosen" class="hidden peer" onchange="toggleRole()">
                            <label for="role_dosen" class="block text-center px-4 py-3 rounded-lg border border-gray-300 cursor-pointer hover:bg-gray-50 peer-checked:bg-telkom peer-checked:text-white font-medium transition-colors duration-200">
                                Dosen/Staff
                            </label>
                        </div>
                    </div>
                </div>

                <button type="submit" class="w-full py-3 px-4 rounded-lg shadow-lg text-white font-bold text-lg btn-telkom hover:shadow-xl transition duration-200">
                    Daftar Sekarang &rarr;
                </button>
            </form>

            <div class="mt-6 text-center text-sm">
                Sudah punya akun? <a href="{{ route('login') }}" class="font-bold text-telkom hover:underline">Masuk</a>
            </div>
        </div>
    </div>

    <script>
        // Fungsi 1: Toggle Mahasiswa/Dosen
        function toggleRole() {
            const isDosen = document.getElementById('role_dosen').checked;
            const labelId = document.getElementById('label-id');
            const inputId = document.getElementById('input-id');
            const fieldProdi = document.getElementById('field-prodi');
            const gridContainer = document.getElementById('grid-container');

            if (isDosen) {
                labelId.innerText = "NIP";
                inputId.placeholder = "Nomor Induk Pegawai";
                fieldProdi.style.display = "none";
                gridContainer.classList.remove('sm:grid-cols-2'); 
            } else {
                labelId.innerText = "NIM";
                inputId.placeholder = "Nomor Induk Mahasiswa"; 
                fieldProdi.style.display = "block";
                gridContainer.classList.add('sm:grid-cols-2');
            }
        }

        // Fungsi 2: Lihat Password (Dengan Ganti Icon)
        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);

            if (input.type === "password") {
                input.type = "text"; // Tampilkan password
                
                // Ubah Icon jadi Mata Dicoret (Hidden)
                icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />';
                icon.classList.add('text-[#8a1b28]'); // Warna Merah
            } else {
                input.type = "password"; // Sembunyikan password
                
                // Kembalikan Icon Mata Biasa
                icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />';
                icon.classList.remove('text-[#8a1b28]');
            }
        }

        document.addEventListener("DOMContentLoaded", function() {
            document.getElementById('grid-container').classList.add('sm:grid-cols-2');
        });
    </script>
</body>
</html>