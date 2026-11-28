<!DOCTYPE html>
<html class="light" lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register | DIMITRESCU SPAREPART</title>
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
        font-variation-settings: 'FILL' 0, 'wght' 300, 'GRAD' 0, 'opsz' 24;
    }
    .gold-border {
        border: 1px solid rgba(119, 90, 25, 0.2);
    }
    .gold-border:hover {
        border-color: rgba(119, 90, 25, 0.6);
    }
    .input-underline {
        border: none;
        border-bottom: 1px solid #81756e;
        background: transparent;
        border-radius: 0;
        padding-left: 0;
        padding-right: 0;
    }
    .input-underline:focus {
        outline: none;
        box-shadow: none;
        border-bottom-color: #775a19;
    }
    .connoisseur-badge {
        clip-path: polygon(50% 0%, 90% 20%, 100% 60%, 75% 100%, 25% 100%, 0% 60%, 10% 20%);
    }
</style>
</head>
<body class="bg-background text-on-background font-body-md selection:bg-secondary-container selection:text-on-secondary-container">
<main class="min-h-screen flex flex-col md:flex-row">
    <section class="relative w-full md:w-1/2 flex flex-col justify-between p-margin-mobile md:p-margin-desktop bg-primary text-on-primary overflow-hidden">
        <div class="absolute inset-0 opacity-20 mix-blend-overlay" style="background-image: url('https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?w=800&q=80');"></div>
        <div class="relative z-10">
            <a class="inline-block mb-stack-lg" href="{{ route('shop') }}">
                <span class="font-headline-md text-headline-md tracking-tighter text-primary-fixed">DIMITRESCU SPAREPART</span>
            </a>
            <div class="max-w-md space-y-stack-md mt-stack-lg">
                <h1 class="font-display-lg text-display-lg-mobile md:text-display-lg leading-tight">Sparepart Original, Kualitas Terjamin.</h1>
                <p class="font-body-lg text-body-lg opacity-80">Akses marketplace sparepart terpercaya dengan jutaan produk original. Bergabung dengan jaringan bengkel dan mekanik profesional di seluruh Indonesia.</p>
            </div>
        </div>
        <div class="relative z-10 mt-stack-lg">
            <div class="flex items-center gap-stack-sm">
                <div class="w-20 h-24 connoisseur-badge bg-secondary flex items-center justify-center p-1">
                    <div class="w-full h-full connoisseur-badge bg-primary flex flex-col items-center justify-center border border-secondary/40 text-center px-1">
                        <span class="font-technical-mono text-[10px] text-secondary uppercase tracking-widest mb-1">Status</span>
                        <span class="material-symbols-outlined text-secondary text-2xl" style="font-variation-settings: 'FILL' 1;">verified_user</span>
                        <span class="font-technical-mono text-[9px] text-secondary-fixed mt-1">MEMBER</span>
                    </div>
                </div>
                <div>
                    <p class="font-label-caps text-label-caps text-secondary-fixed uppercase mb-1">Keanggotaan</p>
                    <p class="font-headline-sm text-headline-sm text-primary-fixed">Member Terverifikasi</p>
                    <p class="font-technical-mono text-technical-mono text-on-primary-container">ID: DSP-{{ date('Y') }}-{{ strtoupper(\Illuminate\Support\Str::random(4)) }}</p>
                </div>
            </div>
        </div>
        <div class="absolute bottom-margin-desktop right-margin-desktop opacity-10 pointer-events-none hidden md:block">
            <span class="material-symbols-outlined text-[240px]">settings</span>
        </div>
    </section>

    <section class="w-full md:w-1/2 bg-surface flex flex-col justify-center items-center p-margin-mobile md:p-margin-desktop">
        <div class="w-full max-w-md bg-surface-container-low p-stack-lg gold-border shadow-sm">
            <header class="mb-stack-lg">
                <h2 class="font-headline-md text-headline-md text-primary mb-2">Buat Akun Baru</h2>
                <p class="text-on-surface-variant font-body-md">Isi data diri untuk mendaftar sebagai member.</p>
            </header>

            <form method="POST" action="{{ route('register') }}" class="space-y-stack-md">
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

                <div class="flex flex-col">
                    <label class="font-label-caps text-label-caps text-on-surface-variant mb-2" for="name">NAMA LENGKAP</label>
                    <input class="input-underline font-body-md text-on-surface placeholder:text-outline-variant/50 @error('name') border-b-error @enderror"
                        id="name" name="name" type="text" value="{{ old('name') }}" placeholder="John Doe" required>
                </div>

                <div class="flex flex-col">
                    <label class="font-label-caps text-label-caps text-on-surface-variant mb-2" for="email">EMAIL</label>
                    <input class="input-underline font-body-md text-on-surface placeholder:text-outline-variant/50 @error('email') border-b-error @enderror"
                        id="email" name="email" type="email" value="{{ old('email') }}" placeholder="member@dimitrescu.com" required>
                </div>

                <div class="flex flex-col">
                    <label class="font-label-caps text-label-caps text-on-surface-variant mb-2" for="phone">NO. TELEPON</label>
                    <input class="input-underline font-body-md text-on-surface placeholder:text-outline-variant/50"
                        id="phone" name="phone" type="tel" value="{{ old('phone') }}" placeholder="0812-3456-7890">
                </div>

                <div class="flex flex-col">
                    <label class="font-label-caps text-label-caps text-on-surface-variant mb-2" for="address">ALAMAT</label>
                    <textarea class="input-underline font-body-md text-on-surface placeholder:text-outline-variant/50 resize-none"
                        id="address" name="address" placeholder="Jl. Contoh No. 123, Kota" rows="2">{{ old('address') }}</textarea>
                </div>

                <div class="flex flex-col relative">
                    <label class="font-label-caps text-label-caps text-on-surface-variant mb-2" for="password">PASSWORD</label>
                    <input class="input-underline font-body-md text-on-surface placeholder:text-outline-variant/50 @error('password') border-b-error @enderror"
                        id="password" name="password" type="password" placeholder="Min. 8 karakter" required>
                    <button class="absolute right-0 bottom-2 text-outline hover:text-secondary transition-colors" onclick="togglePassword('password', 'pwd-icon')" type="button">
                        <span class="material-symbols-outlined text-xl" id="pwd-icon">visibility</span>
                    </button>
                </div>

                <div class="flex flex-col relative">
                    <label class="font-label-caps text-label-caps text-on-surface-variant mb-2" for="password_confirmation">KONFIRMASI PASSWORD</label>
                    <input class="input-underline font-body-md text-on-surface placeholder:text-outline-variant/50"
                        id="password_confirmation" name="password_confirmation" type="password" placeholder="Ulangi password" required>
                    <button class="absolute right-0 bottom-2 text-outline hover:text-secondary transition-colors" onclick="togglePassword('password_confirmation', 'pwd-confirm-icon')" type="button">
                        <span class="material-symbols-outlined text-xl" id="pwd-confirm-icon">visibility</span>
                    </button>
                </div>

                <div class="space-y-4 pt-stack-sm">
                    <div class="flex items-start gap-3 group cursor-pointer">
                        <div class="relative flex items-center">
                            <input class="peer h-5 w-5 cursor-pointer appearance-none border border-outline bg-background checked:bg-primary checked:border-primary transition-all rounded-sm" id="tos" type="checkbox" required>
                            <span class="material-symbols-outlined absolute text-white opacity-0 peer-checked:opacity-100 left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 text-sm pointer-events-none">check</span>
                        </div>
                        <label class="text-on-surface-variant font-body-md cursor-pointer select-none" for="tos">
                            Saya setuju dengan <a class="text-secondary font-bold underline decoration-secondary/30 hover:decoration-secondary" href="#">Syarat & Ketentuan</a> dan <a class="text-secondary font-bold underline decoration-secondary/30 hover:decoration-secondary" href="#">Kebijakan Privasi</a>.
                        </label>
                    </div>
                </div>

                <div class="pt-stack-md">
                    <button type="submit" class="w-full py-4 bg-primary text-on-primary font-label-caps text-label-caps tracking-widest hover:bg-primary-container active:scale-95 transition-all shadow-lg">
                        DAFTAR SEKARANG
                    </button>
                </div>
            </form>

            <footer class="mt-stack-lg pt-stack-md border-t border-outline-variant/20 text-center">
                <p class="font-body-md text-on-surface-variant">
                    Sudah punya akun?
                    <a class="text-primary font-bold ml-1 hover:text-secondary transition-colors underline underline-offset-4 decoration-primary/20" href="{{ route('login') }}">Login</a>
                </p>
            </footer>
        </div>

        <div class="mt-stack-lg flex flex-col items-center gap-2">
            <span class="font-technical-mono text-[11px] text-outline uppercase tracking-widest">&copy; {{ date('Y') }} DIMITRESCU SPAREPART</span>
            <div class="flex gap-4 font-technical-mono text-[10px] text-outline-variant uppercase">
                <span>Sparepart Original</span>
                <span>&bull;</span>
                <span>Koneksi Aman</span>
            </div>
        </div>
    </section>
</main>

<script>
    function togglePassword(inputId, iconId) {
        const pwdInput = document.getElementById(inputId);
        const pwdIcon = document.getElementById(iconId);
        if (pwdInput.type === 'password') {
            pwdInput.type = 'text';
            pwdIcon.innerText = 'visibility_off';
        } else {
            pwdInput.type = 'password';
            pwdIcon.innerText = 'visibility';
        }
    }

    document.querySelectorAll('input, textarea').forEach(input => {
        input.addEventListener('focus', () => {
            const label = input.previousElementSibling;
            if (label && label.tagName === 'LABEL') {
                label.classList.add('text-secondary');
            }
        });
        input.addEventListener('blur', () => {
            const label = input.previousElementSibling;
            if (label && label.tagName === 'LABEL') {
                label.classList.remove('text-secondary');
            }
        });
    });
</script>
</body>
</html>
