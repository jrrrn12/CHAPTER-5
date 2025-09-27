<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'My Laravel App')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-900">

    {{-- NAVBAR --}}
    <nav class="bg-black shadow">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between">
                <div class="flex items-center space-x-6">
                    <a href="/" class="text-white font-semibold hover:text-red-500">Home</a>
                    <a href="/jobs" class="text-white font-semibold hover:text-red-500">Jobs</a>
                </div>
            </div>
        </div>
    </nav>

    {{-- HEADER --}}
    <header class="bg-red-600 shadow">
        <div class="mx-auto max-w-7xl py-6 px-4 sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold text-white">
                @yield('heading', 'Default Heading')
            </h1>
        </div>
    </header>

    {{-- MAIN CONTENT --}}
    <main class="mx-auto max-w-7xl py-6 px-4 sm:px-6 lg:px-8">
        @yield('content')
    </main>

    {{-- FOOTER --}}
    <footer class="bg-gray-900 text-gray-400 py-6 mt-10">
        <div class="max-w-7xl mx-auto px-4 text-center space-y-2">
            <div>
                <p class="font-semibold text-white">Contact Us</p>
                <p>📘 Facebook: <a href="https://facebook.com/JaweenjobseekPH" class="text-blue-400 hover:underline" target="_blank">JaweenjobseekPH</a></p>
                <p>📧 Email: <a href="mailto:jaweenjobseekph@gmail.com" class="text-blue-400 hover:underline">jaweenjobseekph@gmail.com</a></p>
                <p>📱 Contact: 0912-345-678</p>
            </div>
            <p>&copy; {{ date('Y') }} JAWEEN JOBSEEK. All rights reserved.</p>
        </div>
    </footer>

</body>
</html>
