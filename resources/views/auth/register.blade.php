<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Admin Registration - Johnson Rafael Mwacha</title>
    <meta name="description" content="Admin registration for portfolio management" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
      body {
        font-family: 'Inter', system-ui, sans-serif;
      }
      :root {
        --brand-primary: #0b3d91;
        --brand-primary-dark: #06206a;
        --brand-light: #60a5fa;
        --brand-white: #ffffff;
      }
      .text-brand { color: var(--brand-primary); }
      .bg-brand { background-color: var(--brand-primary); }
      .border-brand { border-color: var(--brand-primary); }
      .hover\:bg-brand-dark:hover { background-color: var(--brand-primary-dark); }
    </style>
</head>
<body class="bg-white text-slate-950">
    <div class="min-h-screen flex flex-col items-center justify-center px-4">
        <div class="w-full max-w-md">
            <div class="text-center mb-10">
                <h1 class="text-4xl font-semibold text-brand mb-2">Create Admin Account</h1>
                <p class="text-slate-600">Portfolio Management Setup</p>
            </div>

            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
                    @foreach ($errors->all() as $error)
                        <p class="text-red-600 text-sm">{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('register.store') }}" class="space-y-6">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-medium text-slate-700 mb-2">Full Name</label>
                    <input 
                        type="text" 
                        id="name" 
                        name="name" 
                        value="{{ old('name') }}"
                        required 
                        class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:border-brand focus:ring-1 focus:ring-brand"
                        placeholder="Johnson Rafael Mwacha"
                    />
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700 mb-2">Email Address</label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        value="{{ old('email') }}"
                        required 
                        class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:border-brand focus:ring-1 focus:ring-brand"
                        placeholder="your@email.com"
                    />
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700 mb-2">Password</label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        required 
                        class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:border-brand focus:ring-1 focus:ring-brand"
                        placeholder="••••••••"
                    />
                    <p class="text-xs text-slate-500 mt-1">At least 8 characters</p>
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-2">Confirm Password</label>
                    <input 
                        type="password" 
                        id="password_confirmation" 
                        name="password_confirmation" 
                        required 
                        class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:border-brand focus:ring-1 focus:ring-brand"
                        placeholder="••••••••"
                    />
                </div>

                <button 
                    type="submit" 
                    class="w-full bg-brand text-white py-2 rounded-lg font-semibold transition hover:bg-brand-dark"
                >
                    Create Admin Account
                </button>
            </form>

            <div class="mt-6 text-center">
                <p class="text-slate-600 text-sm">
                    Already have an account? 
                    <a href="{{ route('login') }}" class="text-brand font-semibold hover:underline">Sign in</a>
                </p>
            </div>

            <div class="mt-8 text-center">
                <a href="{{ route('welcome') }}" class="text-slate-600 text-sm hover:text-brand">← Back to Portfolio</a>
            </div>
        </div>
    </div>
</body>
</html>
