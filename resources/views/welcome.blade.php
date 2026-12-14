<!DOCTYPE html>
<html lang="id" class="h-full bg-zinc-950">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Snip | URL Shortener</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="h-full font-sans text-zinc-100 antialiased flex flex-col selection:bg-rose-500/30 selection:text-rose-200">

    <!-- Navbar -->
    <nav class="w-full max-w-4xl mx-auto px-6 py-6 flex items-center justify-between border-b border-zinc-800/50">
        <div class="text-xl font-bold tracking-tight flex items-center gap-1.5">
            Snip<span class="w-2 h-2 rounded-full bg-rose-600 block"></span>
        </div>
        <div class="flex items-center gap-6 text-sm font-medium text-zinc-400">
            <a href="#" class="hover:text-zinc-100 transition-colors">Login</a>
            <a href="#" class="hover:text-zinc-100 transition-colors">Sign Up</a>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-1 w-full max-w-4xl mx-auto px-6 flex flex-col justify-center py-16 md:py-24">
        
        <!-- Hero Section -->
        <div class="text-center mb-12">
            <h1 class="text-4xl md:text-5xl font-bold tracking-tight text-zinc-100 mb-4 leading-tight">
                Pendekkan URL.<br>
                <span class="text-zinc-500">Perluas Jangkauan.</span>
            </h1>
            <p class="text-zinc-400 text-base max-w-lg mx-auto">
                Alat pemendek URL yang cepat, aman, dan tanpa iklan. Dilengkapi dengan analitik untuk melacak klik Anda.
            </p>
        </div>

        <!-- Form Section -->
        <div class="max-w-2xl mx-auto w-full">
            <!-- Form Container (PERBAIKAN 1: Tambah id="shorten-form") -->
            <form id="shorten-form" class="flex flex-col sm:flex-row gap-2 bg-zinc-900/80 p-2 rounded-xl border border-zinc-800 focus-within:border-rose-600/50 focus-within:ring-1 focus-within:ring-rose-600/50 transition-all duration-200 shadow-sm">
                <input type="url" placeholder="Tempel tautan panjang Anda di sini..." autocomplete="off" id="original_url" name="original_url" required class="flex-1 bg-transparent border-none outline-none text-zinc-100 text-[15px] px-4 py-3 placeholder:text-zinc-600">
                <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white text-[15px] font-medium px-6 py-3 rounded-lg transition-colors focus:outline-none focus:ring-2 focus:ring-rose-500 focus:ring-offset-2 focus:ring-offset-zinc-950">
                    Pendekkan
                </button>
            </form>

            <!-- Result Card (PERBAIKAN 2: Tambah id="result" dan style="display: none;") -->
            <div id="result" style="display: none;" class="mt-4 bg-zinc-900 border border-zinc-800 rounded-xl p-5 flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                <div class="flex flex-col gap-1 overflow-hidden w-full">
                    <span class="text-xs text-zinc-500 truncate block" id="original_url_display">
                        <!-- URL asli akan muncul di sini -->
                    </span>
                    <span class="text-base font-medium text-zinc-200">
                        <a href="#" target="_blank" id="short_url" class="hover:text-rose-400 transition-colors"></a>
                    </span>
                </div>
                <!-- Tambahkan onclick untuk copy -->
                <button onclick="copyToClipboard()" class="shrink-0 flex items-center gap-2 bg-transparent hover:bg-zinc-800/80 text-zinc-300 border border-zinc-700 hover:border-zinc-600 text-sm font-medium px-4 py-2 rounded-lg transition-all focus:outline-none focus:ring-2 focus:ring-zinc-700">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg>
                    Copy
                </button>
            </div>
        </div>

        <!-- Features Section -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-8 mt-20 pt-10 border-t border-zinc-800/50">
            <div>
                <h3 class="text-sm font-semibold text-zinc-200 mb-2">Kecepatan Tinggi</h3>
                <p class="text-[13px] text-zinc-500 leading-relaxed">Redirect instan tanpa delay. Pengguna Anda tidak akan menunggu.</p>
            </div>
            <div>
                <h3 class="text-sm font-semibold text-zinc-200 mb-2">Analitik Real-time</h3>
                <p class="text-[13px] text-zinc-500 leading-relaxed">Pantau berapa banyak orang yang mengklik tautan Anda secara langsung.</p>
            </div>
            <div>
                <h3 class="text-sm font-semibold text-zinc-200 mb-2">Kustom Link</h3>
                <p class="text-[13px] text-zinc-500 leading-relaxed">Buat tautan yang mudah diingat dan sesuai dengan brand Anda.</p>
            </div>
        </div>

    </main>

    <script>
        document.getElementById('shorten-form').addEventListener('submit', function(event) {
            event.preventDefault();
        
            const originalURL = document.getElementById('original_url').value;

            fetch("{{ route('url.short') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ original_url: originalURL })
            })

                .then(response => response.json())
                .then(data => {
                    const shortUrlElement = document.getElementById('short_url');
                    shortUrlElement.href = data.short_url;
                    shortUrlElement.textContent = data.short_url;
                    document.getElementById('original_url_display').textContent = originalURL;
                    document.getElementById('result').style.display = 'flex';
                })

                .catch(error => console.error('Error', error));
        });

        function copyToClipboard() {
            const shortUrlText = document.getElementById('short_url').textContent;
            navigator.clipboard.writeText(shortUrlText);
            alert('URL berhasil di-copy!');
        }
    </script>
</body>
</html>