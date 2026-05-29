<!DOCTYPE html>
<html class="dark" lang="es">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Stación 79 - Iniciar Sesión</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-background text-on-surface min-h-screen flex items-center justify-center p-gutter relative overflow-hidden">
    
    <!-- Ambient Background -->
    <div class="absolute inset-0 z-0">
        <img alt="Interior de restobar atmosférico" class="w-full h-full object-cover opacity-20 grayscale brightness-[0.3]" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCfmNsHTyrvEuOWu1iajiq0mogh7aFI0dK5z5StJ9br5l3lprofOy5TXPL56RdTu5VqPDQf8Wis_kGmYLERSjPIj3dntnZS10xorQfQlZlgx1k5maGDmtdrXzZYi2ib0cLYwYQqKm55ju-pGAP7oYQJ7NLKHnwvdRkpy0tkLJxH_ZAMxKwv2iehFwmMJ9tHlffb1Qe9Cpj3K_0rWtM2aHLItIqtxyMuG6eqEX3-Hciuqs0O5z7euaQx7kplyoSbdb1BiPwHADACpY8"/>
        <div class="absolute inset-0 ambient-glow"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-background via-transparent to-background/80"></div>
    </div>

    <!-- Login Container -->
    <main class="relative z-10 w-full max-w-[480px]">
        <div class="crimson-glass rounded-xl p-margin-desktop flex flex-col items-center gap-8">
            
            <!-- Brand Logo -->
            <div class="w-full flex justify-center mb-2">
                <img alt="Station 79 Logo" class="h-16 md:h-20 w-auto object-contain" src="https://lh3.googleusercontent.com/aida-public/AB6AXuByo97RFqSbBzP6b0_azZwL8ZpyH-Zx6TA2EMKZkpz8y5zalMm7YAwW_tTT7ioCot982WGWD6wVVtldpBQnXZCiBhxLIY8qVbHbGp_GiidSygujWkaa_ACPR_oEmN1i-KPvbGGitYy6DxGo16CCSeXvrijb_DoyGYT-gkpTcmJzw3eRZz-VL4gzIr0lYaXxTMU8rCPf621xQ8d6RDCE_a9kQSqDksYHZ62jj_wb5OMd-nap4CwaOGv9VPj0J-HFUoNiIlhpo1dS2rA"/>
            </div>

            <!-- Laravel Session Status -->
            <x-auth-session-status class="mb-4 text-primary font-bold text-center w-full" :status="session('status')" />

            <!-- Login Form -->
            <form class="w-full space-y-6" method="POST" action="{{ route('login') }}">
                @csrf
                
                <!-- Email Input -->
                <div class="crimson-glow-focus space-y-2">
                    <label class="font-label-lg text-label-lg text-primary/70 ml-1 uppercase tracking-wider" for="email">Email</label>
                    <div class="relative">
                        <input class="w-full h-touch-target bg-surface-variant/50 border-b-2 border-primary/30 focus:border-primary outline-none px-4 font-body-md transition-all text-on-surface placeholder:text-on-surface/20 rounded-t-lg @error('email') border-red-500 @enderror" 
                               id="email" 
                               name="email" 
                               placeholder="ejemplo@correo.com" 
                               required 
                               autofocus
                               type="email"
                               value="{{ old('email') }}" />
                    </div>
                    @error('email')
                        <span class="text-sm text-red-500 ml-1 font-bold">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Password Input -->
                <div class="crimson-glow-focus space-y-2">
                    <label class="font-label-lg text-label-lg text-primary/70 ml-1 uppercase tracking-wider" for="password">Contraseña</label>
                    <div class="relative">
                        <input class="w-full h-touch-target bg-surface-variant/50 border-b-2 border-primary/30 focus:border-primary outline-none px-4 font-body-md transition-all text-on-surface placeholder:text-on-surface/20 rounded-t-lg @error('password') border-red-500 @enderror" 
                               id="password" 
                               name="password" 
                               placeholder="••••••••" 
                               required 
                               type="password"/>
                    </div>
                    @error('password')
                        <span class="text-sm text-red-500 ml-1 font-bold">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Remember Me Checkbox -->
                <div class="flex items-center justify-between">
                    <label class="inline-flex items-center cursor-pointer group">
                        <input class="rounded border-primary/30 text-primary focus:ring-primary focus:ring-offset-background bg-surface-variant/50 w-5 h-5 transition-colors" name="remember" type="checkbox"/>
                        <span class="ml-2 font-label-md text-label-md text-on-surface/60 group-hover:text-on-surface transition-colors uppercase tracking-wider">Recordarme</span>
                    </label>
                </div>

                <!-- Action Button -->
                <button class="w-full h-touch-target bg-primary text-on-primary font-headline-sm rounded-lg hover:brightness-125 active:scale-[0.98] transition-all flex items-center justify-center gap-2 shadow-lg shadow-primary/20" type="submit">
                    <span class="">Ingresar al Sistema</span>
                    <span class="material-symbols-outlined">login</span>
                </button>
            </form>

            <!-- Secondary Info -->
            <div class="flex flex-col items-center gap-2">
                <div class="h-[1px] w-12 bg-primary/20 my-2"></div>
                <p class="font-label-md text-label-md text-primary/40 uppercase tracking-widest text-center">Stación 79 • v1.0</p>
            </div>
        </div>
    </main>

    <!-- UI Interaction Script -->
    <script>
        // Parallax effect for the dark background
        document.addEventListener('mousemove', (e) => {
            const moveX = (e.clientX - window.innerWidth / 2) * 0.005;
            const moveY = (e.clientY - window.innerHeight / 2) * 0.005;
            const bgImg = document.querySelector('img');
            if (bgImg) {
                bgImg.style.transform = `scale(1.1) translate(${moveX}px, ${moveY}px)`;
            }
        });
    </script>
</body>
</html>
