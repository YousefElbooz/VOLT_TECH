@extends('layouts.app')

@section('title', 'VOLT_TECH - Login & Sign Up')

@section('content')
<!-- Main Content -->
<main class="flex-grow relative w-full overflow-hidden flex flex-col md:flex-row min-h-[70vh] border-b-border-width border-on-background">
    <!-- Sliding Panel Overlay (Only on desktop) -->
    <div id="sliding-panel" class="hidden md:flex absolute top-0 left-0 w-1/2 h-full bg-primary-fixed z-20 transition-transform duration-500 ease-in-out translate-x-full items-center justify-center border-on-background flex-col text-center p-8 shadow-[12px_0_24px_rgba(0,0,0,0.2)]">
        <h2 id="panel-title" class="font-display-lg text-headline-lg mb-4 text-on-background uppercase italic">New Here?</h2>
        <p id="panel-desc" class="font-body-md text-body-md mb-8 text-on-background max-w-sm">Sign up and discover a great amount of new opportunities!</p>
        <button id="panel-btn" class="bg-surface border-border-width border-on-background text-on-background py-4 px-8 brutal-shadow brutal-shadow-active font-button text-button uppercase transition-all">Sign Up</button>
        
        <!-- Left border when panel is on the right, right border when panel is on the left -->
        <div id="panel-border-left" class="absolute top-0 left-0 w-1 h-full bg-on-background block"></div>
        <div id="panel-border-right" class="absolute top-0 right-0 w-1 h-full bg-on-background hidden"></div>
    </div>

    <!-- Login Section -->
    <section id="login-section" class="w-full md:w-1/2 p-grid-margin bg-surface flex flex-col justify-center min-h-[70vh] border-b-border-width md:border-b-0 border-on-background z-10 md:border-r-border-width">
        <div class="max-w-md w-full mx-auto">
            <h1 class="font-display-lg-mobile md:font-display-lg text-display-lg-mobile md:text-display-lg mb-stack-lg uppercase">Login</h1>
            <form action="{{ route('login') }}" method="POST" class="space-y-stack-md flex flex-col">
                @csrf
                @if(session('success'))
                    <div class="bg-secondary-fixed text-on-secondary-fixed p-4 font-button uppercase border-border-width border-on-background mb-4 brutal-shadow">
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="bg-[#ff4d4d] text-white p-4 font-button uppercase border-border-width border-on-background mb-4 brutal-shadow">
                        {{ session('error') }}
                    </div>
                @endif
                @if($errors->any())
                    <div class="bg-[#ff4d4d] text-white p-4 font-body-md text-body-md border-border-width border-on-background mb-4 brutal-shadow">
                        <ul class="list-disc pl-5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <div class="flex flex-col gap-stack-sm">
                    <label class="font-label-bold text-label-bold uppercase" for="login-email">Email Address</label>
                    <input class="w-full bg-surface-container-lowest border-border-width border-on-background p-4 font-body-md text-body-md focus:outline-none focus:border-[6px] text-on-background placeholder:text-outline focus:bg-secondary-container transition-colors" id="login-email" name="email" value="{{ old('email') }}" placeholder="USER@EXAMPLE.COM" required="" type="email"/>
                </div>
                <div class="flex flex-col gap-stack-sm">
                    <label class="font-label-bold text-label-bold uppercase" for="login-password">Password</label>
                    <input class="w-full bg-surface-container-lowest border-border-width border-on-background p-4 font-body-md text-body-md focus:outline-none focus:border-[6px] text-on-background placeholder:text-outline focus:bg-secondary-container transition-colors" id="login-password" name="password" placeholder="••••••••" required="" type="password"/>
                </div>
                <div class="flex justify-between items-center py-2">
                    <label class="flex items-center gap-2 cursor-pointer group">
                        <input class="w-6 h-6 border-border-width border-on-background bg-surface-container-lowest text-on-background focus:ring-0 rounded-none cursor-pointer appearance-none checked:bg-primary-container relative checked:after:content-[''] checked:after:absolute checked:after:left-[5px] checked:after:top-[1px] checked:after:w-[6px] checked:after:h-[12px] checked:after:border-solid checked:after:border-on-background checked:after:border-b-[4px] checked:after:border-r-[4px] checked:after:rotate-45" name="remember" type="checkbox"/>
                        <span class="font-body-md text-body-md group-hover:underline decoration-border-width underline-offset-4">Remember Me</span>
                    </label>
                    <button type="button" class="font-body-md text-body-md underline decoration-border-width underline-offset-4 hover:bg-primary-container transition-colors px-2 py-1 cursor-pointer" onclick="toggleForgotPasswordModal()">Forgot Password?</button>
                </div>
                <button class="w-full bg-primary-fixed border-border-width border-on-background text-on-background py-4 px-8 mt-stack-md brutal-shadow brutal-shadow-active font-button text-button uppercase transition-all flex items-center justify-center gap-2" type="submit">
                    Enter System <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">login</span>
                </button>
                <p class="md:hidden font-body-md text-body-md text-center mt-4 pt-4 border-t-border-width border-on-background border-dashed">
                    Don't have an account? <a class="underline decoration-border-width underline-offset-4 font-bold hover:bg-primary-container transition-colors" href="#signup-section">Sign Up</a>
                </p>
            </form>
        </div>
    </section>

    <!-- Sign Up Section -->
    <section id="signup-section" class="w-full md:w-1/2 p-grid-margin bg-surface-container-low flex flex-col justify-center min-h-[70vh] z-10">
        <div class="max-w-md w-full mx-auto">
            <h2 class="font-display-lg-mobile md:font-display-lg text-display-lg-mobile md:text-display-lg mb-stack-lg text-on-background uppercase">Sign Up</h2>
            <form action="{{ route('register') }}" method="POST" class="space-y-stack-md flex flex-col">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-stack-md">
                    <div class="flex flex-col gap-stack-sm">
                        <label class="font-label-bold text-label-bold uppercase" for="signup-first">First Name</label>
                        <input class="w-full bg-surface-container-lowest border-border-width border-on-background p-4 font-body-md text-body-md focus:outline-none focus:border-[6px] text-on-background placeholder:text-outline focus:bg-tertiary-container transition-colors" id="signup-first" name="first_name" value="{{ old('first_name') }}" placeholder="JANE" required="" type="text"/>
                    </div>
                    <div class="flex flex-col gap-stack-sm">
                        <label class="font-label-bold text-label-bold uppercase" for="signup-last">Last Name</label>
                        <input class="w-full bg-surface-container-lowest border-border-width border-on-background p-4 font-body-md text-body-md focus:outline-none focus:border-[6px] text-on-background placeholder:text-outline focus:bg-tertiary-container transition-colors" id="signup-last" name="last_name" value="{{ old('last_name') }}" placeholder="DOE" required="" type="text"/>
                    </div>
                </div>
                <div class="flex flex-col gap-stack-sm">
                    <label class="font-label-bold text-label-bold uppercase" for="signup-email">Email Address</label>
                    <input class="w-full bg-surface-container-lowest border-border-width border-on-background p-4 font-body-md text-body-md focus:outline-none focus:border-[6px] text-on-background placeholder:text-outline focus:bg-tertiary-container transition-colors" id="signup-email" name="email" value="{{ old('email') }}" placeholder="NEWUSER@EXAMPLE.COM" required="" type="email"/>
                </div>
                <div class="flex flex-col gap-stack-sm">
                    <label class="font-label-bold text-label-bold uppercase" for="signup-password">Create Password</label>
                    <input class="w-full bg-surface-container-lowest border-border-width border-on-background p-4 font-body-md text-body-md focus:outline-none focus:border-[6px] text-on-background placeholder:text-outline focus:bg-tertiary-container transition-colors" id="signup-password" name="password" placeholder="••••••••" required="" type="password"/>
                </div>
                <button class="w-full bg-tertiary text-on-tertiary border-border-width border-on-background py-4 px-8 mt-stack-md brutal-shadow brutal-shadow-active font-button text-button uppercase transition-all flex items-center justify-center gap-2" type="submit">
                    Initialize Account <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">person_add</span>
                </button>
                <p class="font-body-md text-body-md text-center mt-stack-sm pt-4 border-t-border-width border-on-background border-dashed">
                    By signing up, you agree to the <a class="underline decoration-border-width underline-offset-4 font-bold hover:bg-tertiary-container transition-colors" href="#">Terms</a>. No Regrets.
                </p>
                <p class="md:hidden font-body-md text-body-md text-center mt-4">
                    Already have an account? <a class="underline decoration-border-width underline-offset-4 font-bold hover:bg-primary-container transition-colors" href="#login-section">Login</a>
                </p>
            </form>
        </div>
    </section>
</main>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const panel = document.getElementById('sliding-panel');
        const panelBtn = document.getElementById('panel-btn');
        const panelTitle = document.getElementById('panel-title');
        const panelDesc = document.getElementById('panel-desc');
        const borderLeft = document.getElementById('panel-border-left');
        const borderRight = document.getElementById('panel-border-right');

        let isLoginVisible = true;

        panelBtn.addEventListener('click', () => {
            if (isLoginVisible) {
                // Sliding panel to the left (Sign Up mode)
                panel.classList.remove('translate-x-full');
                panel.classList.add('translate-x-0');
                
                // Switch border sides for consistent styling
                borderLeft.classList.add('hidden');
                borderLeft.classList.remove('block');
                borderRight.classList.remove('hidden');
                borderRight.classList.add('block');
                
                setTimeout(() => {
                    panelTitle.textContent = "Welcome Back!";
                    panelDesc.textContent = "To keep connected with us please login with your personal info.";
                    panelBtn.textContent = "Login";
                }, 250);

                isLoginVisible = false;
            } else {
                // Sliding panel to the right (Login mode)
                panel.classList.remove('translate-x-0');
                panel.classList.add('translate-x-full');

                // Switch border sides for consistent styling
                borderRight.classList.add('hidden');
                borderRight.classList.remove('block');
                borderLeft.classList.remove('hidden');
                borderLeft.classList.add('block');

                setTimeout(() => {
                    panelTitle.textContent = "New Here?";
                    panelDesc.textContent = "Sign up and discover a great amount of new opportunities!";
                    panelBtn.textContent = "Sign Up";
                }, 250);

                isLoginVisible = true;
            }
        });
    });

    function toggleForgotPasswordModal() {
        const modal = document.getElementById('forgot-password-modal');
        if (modal) {
            modal.classList.toggle('hidden');
        }
    }
</script>

<!-- Forgot Password Modal -->
<div id="forgot-password-modal" class="hidden fixed inset-0 z-50 bg-black/70 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-surface border-4 border-on-background brutal-shadow p-stack-lg max-w-md w-full relative">
        <button type="button" onclick="toggleForgotPasswordModal()" class="absolute top-4 right-4 text-on-background font-bold text-xl hover:text-error cursor-pointer">✕</button>
        <h2 class="font-display-lg text-headline-md uppercase mb-2">Reset Password</h2>
        <p class="font-body-md text-sm text-on-surface-variant mb-6 uppercase">Enter your registered email address and your new password to reset.</p>

        <form action="{{ route('password.email') }}" method="POST" class="space-y-stack-sm flex flex-col gap-4">
            @csrf
            <div class="flex flex-col gap-1">
                <label class="font-label-bold uppercase text-xs">Email Address</label>
                <input type="email" name="email" placeholder="USER@EXAMPLE.COM" class="w-full bg-surface-container-lowest border-2 border-on-background p-3 font-body-md text-sm focus:outline-none focus:bg-primary-container" required />
            </div>
            <div class="flex flex-col gap-1">
                <label class="font-label-bold uppercase text-xs">New Password</label>
                <input type="password" name="new_password" placeholder="NEW PASSWORD (MIN 6 CHARS)" class="w-full bg-surface-container-lowest border-2 border-on-background p-3 font-body-md text-sm focus:outline-none focus:bg-primary-container" required />
            </div>
            <button type="submit" class="w-full bg-primary-fixed border-2 border-on-background text-on-background py-3 font-button uppercase brutal-shadow brutal-shadow-active transition-all mt-2 cursor-pointer">
                Update Password
            </button>
        </form>
    </div>
</div>
@endsection
