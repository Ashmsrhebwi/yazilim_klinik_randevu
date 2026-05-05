<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>ClinicPro - Online Clinic Appointment System</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="{{ asset('assets/css/clinic-system.css') }}">
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        colors: {
                            primary: '#2563eb',
                            'primary-dark': '#1d4ed8',
                            'primary-light': '#eff6ff',
                            background: '#f8fafc',
                            border: '#e2e8f0',
                            text: '#0f172a',
                            'text-muted': '#64748b',
                        }
                    }
                }
            }
        </script>
        <style>
            body { font-family: 'Inter', sans-serif; background-color: var(--background); color: var(--text); }
            .hero-gradient { background: radial-gradient(circle at top right, #eff6ff 0%, transparent 50%), radial-gradient(circle at bottom left, #f1f5f9 0%, transparent 50%); }
        </style>
    </head>
    <body class="antialiased selection:bg-primary selection:text-white">
        <nav class="bg-white/80 backdrop-blur-md border-b border-border sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-20 items-center">
                    <div class="flex-shrink-0 flex items-center">
                        <span class="text-2xl font-black text-primary tracking-tight">🏥 ClinicPro</span>
                    </div>
                    <div class="hidden md:flex space-x-10">
                        <a href="{{ url('/') }}" class="text-sm font-bold text-text hover:text-primary transition">Home</a>
                        <a href="{{ url('/available-slots') }}" class="text-sm font-bold text-text hover:text-primary transition">Available Slots</a>
                        <a href="{{ url('/appointments') }}" class="text-sm font-bold text-text hover:text-primary transition">My Appointments</a>
                    </div>
                    <div class="flex items-center gap-4">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="btn btn-primary btn-sm">Dashboard</a>
                            <form method="POST" action="{{ route('logout') }}" class="inline">
                                @csrf
                                <button type="submit" class="text-sm font-bold text-danger hover:underline">Logout</button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="text-sm font-bold text-text hover:text-primary transition">Login</a>
                            <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Join Now</a>
                        @endauth
                    </div>
                </div>
            </div>
        </nav>

        <header class="relative overflow-hidden hero-gradient pt-20 pb-32">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-primary-light text-primary text-xs font-bold mb-8 animate-bounce">
                    <span>✨</span> Trusted by 10,000+ patients
                </div>
                <h1 class="text-5xl md:text-7xl font-black text-slate-900 mb-8 tracking-tight">
                    Your Health, <span class="text-primary">Simplified.</span>
                </h1>
                <p class="text-xl text-text-muted mb-12 max-w-2xl mx-auto font-medium leading-relaxed">
                    Book appointments with expert doctors online. Instant confirmation, real-time availability, and secure management of your visits.
                </p>
                <div class="flex flex-col sm:flex-row justify-center gap-6">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn btn-primary px-10 py-5 text-lg shadow-2xl shadow-primary/20">
                            Go to Dashboard
                        </a>
                        <a href="{{ url('/appointments') }}" class="btn btn-secondary px-10 py-5 text-lg">
                            View Appointments
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary px-10 py-5 text-lg shadow-2xl shadow-primary/20">
                            Book Appointment
                        </a>
                        <a href="{{ route('register') }}" class="btn btn-secondary px-10 py-5 text-lg">
                            Create Account
                        </a>
                    @endauth
                </div>
            </div>
            
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full h-full pointer-events-none opacity-20">
                <div class="absolute top-10 right-10 w-64 h-64 bg-primary blur-3xl rounded-full"></div>
                <div class="absolute bottom-10 left-10 w-96 h-96 bg-blue-400 blur-3xl rounded-full"></div>
            </div>
        </header>

        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-16 relative z-20 pb-24">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-24">
                <div class="card card-hover p-10 group">
                    <div class="h-16 w-16 bg-primary-light rounded-2xl flex items-center justify-center text-3xl mb-8 group-hover:scale-110 transition duration-300">📅</div>
                    <h3 class="text-xl font-bold mb-4">Easy Booking</h3>
                    <p class="text-text-muted font-medium leading-relaxed">Select your preferred doctor and time slot in just a few clicks with our intuitive interface.</p>
                </div>
                <div class="card card-hover p-10 group">
                    <div class="h-16 w-16 bg-emerald-50 rounded-2xl flex items-center justify-center text-3xl mb-8 group-hover:scale-110 transition duration-300">🔒</div>
                    <h3 class="text-xl font-bold mb-4">Secure & Private</h3>
                    <p class="text-text-muted font-medium leading-relaxed">Your health data is protected with state-of-the-art encryption and follows global privacy standards.</p>
                </div>
                <div class="card card-hover p-10 group">
                    <div class="h-16 w-16 bg-amber-50 rounded-2xl flex items-center justify-center text-3xl mb-8 group-hover:scale-110 transition duration-300">🚀</div>
                    <h3 class="text-xl font-bold mb-4">Fast Access</h3>
                    <p class="text-text-muted font-medium leading-relaxed">No more waiting on hold. Real-time slot availability at your fingertips, anytime, anywhere.</p>
                </div>
            </div>

            <div class="bg-slate-900 rounded-[3rem] p-12 md:p-20 text-white overflow-hidden relative shadow-2xl">
                <div class="relative z-10">
                    <div class="max-w-2xl">
                        <h2 class="text-4xl md:text-5xl font-black mb-8 leading-tight">Direct Platform Access</h2>
                        <p class="text-slate-400 text-lg mb-12 font-medium">Quick links for developers and frequent users to access the API and internal dashboards directly.</p>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <a href="{{ url('/available-slots') }}" class="group p-6 rounded-3xl bg-white/5 border border-white/10 hover:bg-white/10 transition">
                                <span class="block font-bold text-lg mb-1 group-hover:text-primary transition">API: Available Slots</span>
                                <span class="text-sm text-slate-400">Check real-time availability JSON</span>
                            </a>
                            <a href="{{ url('/appointments') }}" class="group p-6 rounded-3xl bg-white/5 border border-white/10 hover:bg-white/10 transition">
                                <span class="block font-bold text-lg mb-1 group-hover:text-primary transition">Manage Visits</span>
                                <span class="text-sm text-slate-400">View or cancel your appointments</span>
                            </a>
                        </div>
                        
                        @auth
                            <div class="mt-8 pt-8 border-t border-white/10">
                                @if(auth()->user()->role === 'admin')
                                    <a href="{{ url('/admin/dashboard') }}" class="btn btn-primary w-full sm:w-auto px-10 py-4 text-center">Open Admin Dashboard</a>
                                @elseif(auth()->user()->role === 'provider')
                                    <a href="{{ url('/provider/dashboard') }}" class="btn btn-primary w-full sm:w-auto px-10 py-4 text-center">Open Provider Dashboard</a>
                                @else
                                    <a href="{{ url('/patient/dashboard') }}" class="btn btn-primary w-full sm:w-auto px-10 py-4 text-center">Open Patient Dashboard</a>
                                @endif
                            </div>
                        @endauth
                    </div>
                </div>
                <div class="absolute right-0 bottom-0 opacity-10 pointer-events-none transform translate-x-1/4 translate-y-1/4">
                    <span class="text-[300px]">🏥</span>
                </div>
            </div>
        </main>

        <footer class="bg-white border-t border-border py-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row justify-between items-center gap-10">
                    <div class="text-2xl font-black text-primary">🏥 ClinicPro</div>
                    <div class="flex flex-wrap justify-center gap-10 text-sm font-bold text-text-muted">
                        <a href="{{ url('/privacy-policy') }}" class="hover:text-primary transition">Privacy Policy</a>
                        <a href="#" class="hover:text-primary transition">Terms of Service</a>
                        <a href="#" class="hover:text-primary transition">Contact Support</a>
                    </div>
                </div>
                <div class="mt-16 pt-8 border-t border-border text-center text-sm font-medium text-text-muted">
                    &copy; {{ date('Y') }} ClinicPro - Online Clinic Appointment System. Modern Health Solutions.
                </div>
            </div>
        </footer>
    </body>
</html>
