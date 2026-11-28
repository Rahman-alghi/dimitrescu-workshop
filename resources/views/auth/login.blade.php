<!DOCTYPE html>
<html class="light" lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login | DIMITRESCU SPAREPART</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Inter:wght@400;600;700&family=Courier+Prime&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
<script>
    tailwind.config = {
        darkMode: "class",
        theme: {
            extend: {
                "colors": {
                    "secondary": "#775a19",
                    "primary-fixed": "#fbddca",
                    "on-primary-container": "#ac9181",
                    "on-error": "#ffffff",
                    "on-secondary-fixed": "#261900",
                    "on-error-container": "#93000a",
                    "error": "#ba1a1a",
                    "inverse-surface": "#30312e",
                    "on-background": "#1b1c19",
                    "surface-container-low": "#f5f3ee",
                    "on-primary-fixed": "#28180d",
                    "tertiary": "#1a1a1a",
                    "surface-variant": "#e4e2dd",
                    "error-container": "#ffdad6",
                    "tertiary-container": "#2f2f2f",
                    "primary": "#26170c",
                    "on-secondary-fixed-variant": "#5d4201",
                    "primary-fixed-dim": "#dec1af",
                    "outline-variant": "#d2c4bc",
                    "background": "#fbf9f4",
                    "on-surface-variant": "#4f453f",
                    "tertiary-fixed": "#e4e2e1",
                    "surface-container-highest": "#e4e2dd",
                    "outline": "#81756e",
                    "on-tertiary-fixed": "#1b1c1c",
                    "on-tertiary-container": "#989696",
                    "secondary-container": "#fed488",
                    "tertiary-fixed-dim": "#c8c6c5",
                    "surface": "#fbf9f4",
                    "on-tertiary-fixed-variant": "#474747",
                    "surface-dim": "#dbdad5",
                    "inverse-primary": "#dec1af",
                    "on-surface": "#1b1c19",
                    "on-primary-fixed-variant": "#574335",
                    "primary-container": "#3d2b1f",
                    "surface-container-lowest": "#ffffff",
                    "surface-bright": "#fbf9f4",
                    "on-tertiary": "#ffffff",
                    "surface-tint": "#705a4c",
                    "secondary-fixed-dim": "#e9c176",
                    "secondary-fixed": "#ffdea5",
                    "on-primary": "#ffffff",
                    "surface-container": "#f0eee9",
                    "inverse-on-surface": "#f2f1ec",
                    "on-secondary-container": "#785a1a",
                    "surface-container-high": "#eae8e3",
                    "on-secondary": "#ffffff"
                },
                "borderRadius": {
                    "DEFAULT": "0.125rem",
                    "lg": "0.25rem",
                    "xl": "0.5rem",
                    "full": "0.75rem"
                },
                "spacing": {
                    "stack-sm": "12px",
                    "margin-mobile": "16px",
                    "container-max": "1280px",
                    "gutter": "24px",
                    "margin-desktop": "40px",
                    "stack-md": "24px",
                    "base": "8px",
                    "stack-lg": "48px"
                },
                "fontFamily": {
                    "display-lg-mobile": ["Playfair Display", "serif"],
                    "technical-mono": ["Courier Prime", "monospace"],
                    "headline-sm": ["Playfair Display", "serif"],
                    "label-caps": ["Inter", "sans-serif"],
                    "headline-md": ["Playfair Display", "serif"],
                    "display-lg": ["Playfair Display", "serif"],
                    "body-md": ["Inter", "sans-serif"],
                    "body-lg": ["Inter", "sans-serif"]
                },
                "fontSize": {
                    "display-lg-mobile": ["32px", {"lineHeight": "1.2", "fontWeight": "700"}],
                    "technical-mono": ["13px", {"lineHeight": "1.2", "fontWeight": "400"}],
                    "headline-sm": ["24px", {"lineHeight": "1.4", "fontWeight": "600"}],
                    "label-caps": ["12px", {"lineHeight": "1", "letterSpacing": "0.1em", "fontWeight": "700"}],
                    "headline-md": ["32px", {"lineHeight": "1.3", "fontWeight": "600"}],
                    "display-lg": ["48px", {"lineHeight": "1.1", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                    "body-md": ["16px", {"lineHeight": "1.5", "fontWeight": "400"}],
                    "body-lg": ["18px", {"lineHeight": "1.6", "fontWeight": "400"}]
                }
            },
        },
    }
</script>
<style>
    .material-symbols-outlined {
        font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
    }
    .login-card-backdrop {
        backdrop-filter: blur(8px);
        background-color: rgba(251, 249, 244, 0.92);
    }
    input:focus + label,
    input:not(:placeholder-shown) + label {
        transform: translateY(-24px) scale(0.9);
        color: #775a19;
    }
    .custom-underline::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 2px;
        background-color: #775a19;
        transform: scaleX(0);
        transition: transform 0.3s ease;
        transform-origin: right;
    }
    .custom-underline:hover::after {
        transform: scaleX(1);
        transform-origin: left;
    }
</style>
</head>
<body class="bg-background text-on-background font-body-md min-h-screen flex items-center justify-center relative overflow-hidden">
<div class="fixed inset-0 z-0">
    <div class="w-full h-full bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1487754180451-c456f719a1fc?w=1200&q=80');"></div>
</div>
<div class="absolute inset-0 bg-primary/40"></div>

<main class="relative z-10 w-full max-w-md px-margin-mobile md:px-0">
    <div class="login-card-backdrop p-stack-lg rounded-lg border border-outline-variant/20 shadow-2xl">
        <div class="flex flex-col items-center mb-stack-lg">
            <div class="mb-stack-sm">
                <span class="material-symbols-outlined text-secondary text-4xl" style="font-variation-settings: 'FILL' 1;">shield_with_heart</span>
            </div>
            <h1 class="font-headline-md text-headline-md text-primary tracking-tighter text-center">
                DIMITRESCU SPAREPART
            </h1>
            <p class="font-label-caps text-label-caps text-on-surface-variant mt-2 tracking-widest">
                AKSES TERAUTHENTIKASI
            </p>
        </div>

        <form class="space-y-stack-md" method="POST" action="{{ route('login') }}">
            @csrf

            @if ($errors->any())
                <div class="bg-error-container/30 border border-error/20 text-on-error-container px-4 py-3 rounded-lg text-sm">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="relative group">
                <input class="peer w-full bg-transparent border-0 border-b-2 border-outline-variant/50 py-3 focus:ring-0 focus:border-secondary transition-colors font-body-md text-on-surface @error('email') border-error @enderror"
                    id="email" name="email" type="email" value="{{ old('email') }}" placeholder=" ">
                <label class="absolute left-0 top-3 text-on-surface-variant pointer-events-none transition-all duration-300 font-label-caps text-label-caps uppercase" for="email">
                    Email Address
                </label>
            </div>

            <div class="relative group">
                <input class="peer w-full bg-transparent border-0 border-b-2 border-outline-variant/50 py-3 focus:ring-0 focus:border-secondary transition-colors font-body-md text-on-surface @error('password') border-error @enderror"
                    id="password" name="password" type="password" placeholder=" ">
                <label class="absolute left-0 top-3 text-on-surface-variant pointer-events-none transition-all duration-300 font-label-caps text-label-caps uppercase" for="password">
                    Kata Sandi
                </label>
                <button class="absolute right-0 top-3 text-on-surface-variant hover:text-secondary transition-colors" onclick="togglePassword()" type="button">
                    <span class="material-symbols-outlined text-xl" id="password-toggle-icon">visibility</span>
                </button>
            </div>

            <div class="flex items-center justify-between pt-base">
                <label class="flex items-center space-x-2 cursor-pointer group">
                    <input class="w-4 h-4 rounded-none border-outline-variant text-primary focus:ring-0" type="checkbox" name="remember">
                    <span class="font-label-caps text-label-caps text-on-surface-variant group-hover:text-primary transition-colors">Ingat saya</span>
                </label>
            </div>

            <button type="submit" class="w-full bg-primary-container text-on-primary py-4 mt-stack-md font-label-caps text-label-caps tracking-[0.2em] uppercase hover:bg-primary transition-all active:scale-[0.98] flex items-center justify-center gap-2 group">
                Masuk Dashboard
                <span class="material-symbols-outlined text-lg group-hover:translate-x-1 transition-transform">arrow_forward</span>
            </button>

            <div class="text-center pt-stack-md border-t border-outline-variant/20 mt-stack-md">
                <p class="font-body-md text-on-surface-variant mb-2">
                    Belum punya akun?
                </p>
                <a class="font-headline-sm text-headline-sm text-primary hover:text-secondary transition-colors" href="{{ route('register') }}">
                    Buat Akun Baru
                </a>
            </div>
        </form>
    </div>

    <div class="mt-stack-md flex justify-center gap-gutter">
        <div class="flex items-center gap-2">
            <span class="material-symbols-outlined text-secondary text-sm" style="font-variation-settings: 'FILL' 1;">verified_user</span>
            <span class="font-technical-mono text-technical-mono text-on-primary-fixed-variant/60 uppercase">Sparepart Original</span>
        </div>
        <div class="flex items-center gap-2">
            <span class="material-symbols-outlined text-secondary text-sm" style="font-variation-settings: 'FILL' 1;">location_on</span>
            <span class="font-technical-mono text-technical-mono text-on-primary-fixed-variant/60 uppercase">Pekanbaru</span>
        </div>
    </div>
</main>

<footer class="fixed bottom-margin-desktop w-full text-center z-10 px-margin-mobile">
    <p class="font-technical-mono text-technical-mono text-on-primary-fixed-variant/40 tracking-widest uppercase">
        &copy; {{ date('Y') }} DIMITRESCU SPAREPART. KUALITAS TERJAMIN, ORIGINALITAS TERPECAYA.
    </p>
</footer>

<script>
    function togglePassword() {
        const pwd = document.getElementById('password');
        const icon = document.getElementById('password-toggle-icon');
        if (pwd.type === 'password') {
            pwd.type = 'text';
            icon.innerText = 'visibility_off';
        } else {
            pwd.type = 'password';
            icon.innerText = 'visibility';
        }
    }

    const card = document.querySelector('.login-card-backdrop');
    document.addEventListener('mousemove', (e) => {
        const xAxis = (window.innerWidth / 2 - e.pageX) / 45;
        const yAxis = (window.innerHeight / 2 - e.pageY) / 45;
        card.style.transform = `rotateY(${xAxis}deg) rotateX(${yAxis}deg)`;
    });

    document.addEventListener('mouseleave', () => {
        card.style.transform = `rotateY(0deg) rotateX(0deg)`;
        card.style.transition = 'transform 0.5s ease';
    });

    document.addEventListener('mouseenter', () => {
        card.style.transition = 'none';
    });
</script>
</body>
</html>
