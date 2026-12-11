<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Atmosphere Reflexiology &amp; Spa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="min-h-screen w-full bg-[#F8FAFC] relative flex items-center justify-center overflow-x-hidden">

    <!-- Latar Belakang Dekoratif (Gelombang & Lengkung Biru Muda Responsif) -->
    <div class="fixed inset-0 z-0 pointer-events-none overflow-hidden">
        <!-- Jika menggunakan aset gambar background, aktifkan baris di bawah ini -->
        <div class="absolute inset-0 bg-[url('{{ asset('assets/images/image.png') }}')] bg-cover bg-center bg-no-repeat"></div>
        
        <!-- Fallback / Overlay Vektor Lengkung Halus Sesuai Mockup Referensi -->
        <svg class="absolute inset-0 w-full h-full object-cover opacity-90" viewBox="0 0 1536 1024" fill="none" preserveAspectRatio="xMidYMid slice">
            <circle cx="1180" cy="480" r="560" fill="url(#softBlueGrad)" fill-opacity="0.45"/>
            <path d="M-120 780C180 690 480 860 860 760C1240 660 1450 740 1650 820V1080H-120V780Z" fill="url(#waveGrad)" fill-opacity="0.5"/>
            <defs>
                <radialGradient id="softBlueGrad" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(1180 480) rotate(90) scale(560)">
                    <stop stop-color="#DBEAFE"/>
                    <stop offset="1" stop-color="#F8FAFC" stop-opacity="0"/>
                </radialGradient>
                <linearGradient id="waveGrad" x1="0" y1="700" x2="1536" y2="1024" gradientUnits="userSpaceOnUse">
                    <stop stop-color="#E0F2FE"/>
                    <stop offset="1" stop-color="#F1F5F9"/>
                </linearGradient>
            </defs>
        </svg>
    </div>

    <!-- Container Utama Split-Screen Responsif -->
    <div class="relative z-10 w-full max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-20 xl:px-28 py-8 flex flex-col lg:flex-row items-center justify-between gap-10 lg:gap-16">

        <!-- BAGIAN KIRI: Logo ATM & Tagline (Tampil di Desktop) -->
        <div class="hidden lg:flex flex-col items-start justify-center w-full lg:w-[46%]">
            <!-- Logo ATM -->
            <div class="mb-7">
                <img src="{{ asset('assets/images/logo_atm.png') }}" alt="ATM Logo" class="h-[250px] xl:h-[250px] w-auto object-contain"
                     onerror="this.style.display='none'; document.getElementById('svg-logo-desktop').classList.remove('hidden');">
                
                <!-- Fallback SVG Logo ATM jika file gambar belum terbaca -->
                <div id="svg-logo-desktop" class="hidden flex items-center gap-3">
                    <div class="w-16 h-16 rounded-2xl bg-[#0D6EFD] flex items-center justify-center text-white font-bold text-2xl shadow-md">ATM</div>
                    <span class="text-2xl font-bold tracking-wider text-[#0F172A]">ATMOSPHERE</span>
                </div>
            </div>

            <!-- Tagline -->
            <h2 class="text-[#64748B] text-[26px] xl:text-[30px] font-normal leading-[1.38] tracking-[-0.01em]">
                Relax Your Mind,<br>
                Refresh Your Body
            </h2>

            <!-- Garis Aksen Biru -->
            <div class="w-[52px] h-[2px] bg-[#60A5FA] mt-6 rounded-full"></div>
        </div>

        <!-- BAGIAN KANAN: Kartu Form Login -->
        <div class="w-full lg:w-[54%] flex justify-center lg:justify-end">
            <div class="w-full max-w-[540px] bg-white rounded-[24px] border border-[#F1F5F9] shadow-[0_20px_50px_-12px_rgba(15,23,42,0.08)] px-6 sm:px-12 py-10 sm:py-12 flex flex-col justify-between min-h-[560px] sm:min-h-[600px]">
                
                <!-- Header Kartu -->
                <div>
                    <!-- Logo Versi Mobile/Tablet -->
                    <div class="flex justify-center lg:hidden mb-6">
                        <img src="{{ asset('assets/images/logo_atm.png') }}" alt="ATM Logo" class="h-[58px] w-auto object-contain">
                    </div>

                    <!-- Judul & Subjudul -->
                    <div class="mt-2 sm:mt-6 text-center">
                        <h1 class="text-[#0F172A] text-[26px] sm:text-[28px] font-bold tracking-tight">
                            Selamat Datang
                        </h1>
                        <p class="mt-2 text-[#64748B] text-[14px] sm:text-[15px] font-normal">
                            Silakan login untuk melanjutkan ke sistem.
                        </p>
                    </div>

                    <!-- Pesan Error Validasi Laravel -->
                    @if ($errors->any())
                        <div class="mt-5 p-3 rounded-[12px] bg-red-50 border border-red-200 text-red-600 text-[13px] font-medium text-center">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <!-- Form Login -->
                    <form action="{{ route('login.post') }}" method="POST" class="mt-8 space-y-[18px]">
                        @csrf

                        <!-- Input Username -->
                        <div class="relative w-full h-[54px] rounded-[12px] bg-white border-[1.5px] border-[#CBD5E1] focus-within:border-[#0D6EFD] focus-within:ring-4 focus-within:ring-blue-500/10 transition flex items-center">
                            <span class="pl-[20px] pr-[12px] text-[#475569] flex items-center pointer-events-none">
                                <svg class="w-[20px] h-[20px]" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/>
                                </svg>
                            </span>
                            <input type="text" name="username" value="{{ old('username') }}" required autofocus
                                   placeholder="Username"
                                   class="w-full h-full pr-4 bg-transparent outline-none border-none text-[#0F172A] text-[15px] placeholder-[#64748B] rounded-r-[12px]">
                        </div>

                        <!-- Input Password -->
                        <div class="relative w-full h-[54px] rounded-[12px] bg-white border-[1.5px] border-[#CBD5E1] focus-within:border-[#0D6EFD] focus-within:ring-4 focus-within:ring-blue-500/10 transition flex items-center">
                            <span class="pl-[20px] pr-[12px] text-[#475569] flex items-center pointer-events-none">
                                <svg class="w-[20px] h-[20px]" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1 1.71 0 3.1 1.39 3.1 3.1v2z"/>
                                </svg>
                            </span>
                            <input type="password" id="passwordInput" name="password" required
                                   placeholder="Password"
                                   class="w-full h-full pr-12 bg-transparent outline-none border-none text-[#0F172A] text-[15px] placeholder-[#64748B]">
                            
                            <!-- Tombol Show/Hide Password -->
                            <button type="button" onclick="togglePassword()" aria-label="Tampilkan Password"
                                    class="absolute right-[18px] text-[#64748B] hover:text-[#0F172A] focus:outline-none cursor-pointer flex items-center">
                                <svg id="eyeOpen" class="w-[20px] h-[20px]" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/>
                                </svg>
                                <svg id="eyeClosed" class="w-[20px] h-[20px] hidden" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 7c2.76 0 5 2.24 5 5 0 .65-.13 1.26-.36 1.83l2.92 2.92c1.51-1.26 2.7-2.89 3.43-4.75-1.73-4.39-6-7.5-11-7.5-1.4 0-2.74.25-3.98.7l2.16 2.16C10.74 7.13 11.35 7 12 7zM2 4.27l2.28 2.28.46.46C3.08 8.3 1.78 10.02 1 12c1.73 4.39 6 7.5 11 7.5 1.55 0 3.03-.3 4.38-.84l.42.42L19.73 22 21 20.73 3.27 3 2 4.27zM7.53 9.8l1.55 1.55c-.05.21-.08.43-.08.65 0 1.66 1.34 3 3 3 .22 0 .44-.03.65-.08l1.55 1.55c-.67.33-1.41.53-2.2.53-2.76 0-5-2.24-5-5 0-.79.2-1.53.53-2.2zm4.31-.78l3.15 3.15.02-.16c0-1.66-1.34-3-3-3l-.17.01z"/>
                                </svg>
                            </button>
                        </div>

                        <!-- Tombol Login -->
                        <div class="pt-3">
                            <button type="submit"
                                    class="w-full h-[54px] rounded-[12px] bg-[#0D6EFD] hover:bg-[#0B5ED7] active:scale-[0.99] shadow-[0_8px_20px_0_rgba(13,110,253,0.28)] text-white text-[16px] font-bold transition flex items-center justify-center gap-2.5 cursor-pointer">
                                <span>Login</span>
                                <span aria-hidden="true">→</span>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Footer Copyright -->
                <div class="mt-10 pt-4 text-center">
                    <p class="text-[#94A3B8] text-[13px] font-normal">
                        © 2025 Atmosphere Reflexiology &amp; Spa
                    </p>
                </div>

            </div>
        </div>

    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('passwordInput');
            const eyeOpen = document.getElementById('eyeOpen');
            const eyeClosed = document.getElementById('eyeClosed');

            if (input.type === 'password') {
                input.type = 'text';
                eyeOpen.classList.add('hidden');
                eyeClosed.classList.remove('hidden');
            } else {
                input.type = 'password';
                eyeOpen.classList.remove('hidden');
                eyeClosed.classList.add('hidden');
            }
        }
    </script>
</body>
</html>