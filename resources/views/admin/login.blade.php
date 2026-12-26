<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login — {{ $settings['brand_name'] ?? 'Brand Value' }}</title>
    @if(!empty($settings['site_favicon']))
        <link rel="icon" href="{{ route('media.show', $settings['site_favicon']) }}">
    @endif
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#061124] min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-2xl p-8">
        <div class="text-center mb-6">
            @if(!empty($settings['site_logo']))
                <img src="{{ route('media.show', $settings['site_logo']) }}" alt="{{ $settings['brand_name'] ?? 'Logo' }}" class="h-12 w-auto mx-auto mb-3 rounded-xl">
            @else
                <div class="w-12 h-12 rounded-xl bg-amber-400 text-[#0b1d3a] font-extrabold text-xl flex items-center justify-center mx-auto mb-3">{{ $settings['logo_initials'] ?? 'BV' }}</div>
            @endif
            <h1 class="text-2xl font-extrabold text-slate-900">Admin Sign In</h1>
            <p class="text-sm text-slate-500 mt-1">{{ $settings['brand_name'] ?? 'Brand Value' }} Management Console</p>
        </div>

        @if(session('error'))
            <div class="mb-4 p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-sm">{{ session('error') }}</div>
        @endif
        @if(session('success'))
            <div class="mb-4 p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="mb-4 p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-sm font-semibold text-slate-700 mb-1">Email</label>
                <input id="email" name="email" type="email" required value="{{ old('email') }}"
                       class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:border-[#0b1d3a] outline-none text-sm"
                       placeholder="admin@brandvalue.com">
            </div>
            <div>
                <label for="password" class="block text-sm font-semibold text-slate-700 mb-1">Password</label>
                <input id="password" name="password" type="password" required
                       class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:border-[#0b1d3a] outline-none text-sm"
                       placeholder="••••••••">
            </div>
            <div class="flex items-center justify-between text-sm">
                <label class="inline-flex items-center gap-2 text-slate-600">
                    <input type="checkbox" name="remember" class="rounded border-slate-300">
                    <span>Remember me</span>
                </label>
                <a href="{{ route('home') }}" class="text-[#0b1d3a] font-semibold hover:underline">Back to Site</a>
            </div>
            <button type="submit" class="w-full py-3 rounded-xl bg-[#0b1d3a] hover:bg-[#102a4e] text-white font-bold text-sm transition-colors">
                Sign In
            </button>
        </form>
    </div>
</body>
</html>
