<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Admin Dashboard - Johnson Rafael Mwacha</title>
    <meta name="description" content="Portfolio admin dashboard" />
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
<body class="bg-slate-50 text-slate-950">
    <header class="bg-white border-b border-slate-200">
        <div class="max-w-6xl mx-auto px-6 py-4 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-brand">Admin Dashboard</h1>
                <p class="text-sm text-slate-600">Welcome, {{ auth()->user()->name }}</p>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="px-4 py-2 text-sm font-semibold text-white bg-brand rounded-lg hover:bg-brand-dark transition">
                    Logout
                </button>
            </form>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-6 py-12">
        @if (session('success'))
            <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg text-green-800">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid gap-8 lg:grid-cols-2">
            <!-- Quick Stats -->
            <div class="bg-white border border-slate-200 rounded-lg p-6">
                <h2 class="text-xl font-semibold text-brand mb-4">Portfolio Status</h2>
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-slate-600">Public Portfolio</span>
                        <span class="font-semibold text-slate-950">Active</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-600">Admin Access</span>
                        <span class="font-semibold text-slate-950">Enabled</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-600">Last Login</span>
                        <span class="font-semibold text-slate-950">Today</span>
                    </div>
                </div>
            </div>

            <!-- Account Info -->
            <div class="bg-white border border-slate-200 rounded-lg p-6">
                <h2 class="text-xl font-semibold text-brand mb-4">Account Information</h2>
                <div class="space-y-3">
                    <div>
                        <p class="text-sm text-slate-600">Name</p>
                        <p class="font-semibold text-slate-950">{{ auth()->user()->name }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-slate-600">Email</p>
                        <p class="font-semibold text-slate-950">{{ auth()->user()->email }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-slate-600">Member Since</p>
                        <p class="font-semibold text-slate-950">{{ auth()->user()->created_at->format('M d, Y') }}</p>
                    </div>
                </div>
            </div>

            <!-- Portfolio Management -->
            <div class="bg-white border border-slate-200 rounded-lg p-6">
                <h2 class="text-xl font-semibold text-brand mb-4">Portfolio Management</h2>
                <p class="text-slate-600 mb-4">View and edit your portfolio content.</p>
                <a href="{{ route('welcome') }}" class="inline-flex items-center justify-center px-4 py-2 text-sm font-semibold text-white bg-brand rounded-lg hover:bg-brand-dark transition">
                    View Public Portfolio
                </a>
            </div>

            <!-- Security -->
            <div class="bg-white border border-slate-200 rounded-lg p-6">
                <h2 class="text-xl font-semibold text-brand mb-4">Security</h2>
                <p class="text-slate-600 mb-4">Manage your account security and login sessions.</p>
                <div class="space-y-2">
                    <p class="text-sm text-slate-600">✓ Secure Session Active</p>
                    <p class="text-sm text-slate-600">✓ Password Protected Account</p>
                </div>
            </div>
        </div>

        <!-- Features Overview -->
        <div class="mt-12 bg-white border border-slate-200 rounded-lg p-8">
            <h2 class="text-2xl font-semibold text-brand mb-6">Admin Features</h2>
            <div class="grid gap-6 lg:grid-cols-3">
                <div>
                    <div class="text-3xl text-brand mb-2">📊</div>
                    <h3 class="font-semibold text-slate-950 mb-2">Analytics</h3>
                    <p class="text-sm text-slate-600">Track portfolio views and visitor engagement.</p>
                </div>
                <div>
                    <div class="text-3xl text-brand mb-2">📝</div>
                    <h3 class="font-semibold text-slate-950 mb-2">Content Management</h3>
                    <p class="text-sm text-slate-600">Update your projects, skills, and portfolio information.</p>
                </div>
                <div>
                    <div class="text-3xl text-brand mb-2">🔒</div>
                    <h3 class="font-semibold text-slate-950 mb-2">Secure Access</h3>
                    <p class="text-sm text-slate-600">Only you can log in and manage this portfolio.</p>
                </div>
            </div>
        </div>

        <!-- Quick Links -->
        <div class="mt-8 text-center">
            <a href="{{ route('welcome') }}" class="text-brand hover:underline">← Return to Portfolio</a>
        </div>
    </main>
</body>
</html>
