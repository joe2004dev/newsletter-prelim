<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Newsletter Subscription</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @livewireStyles
</head>
<body class="bg-gray-100 min-h-screen flex flex-col items-center justify-center">
    
    {{-- Facebook-like header --}}
    <div class="text-center mb-6">
        <h1 class="text-5xl font-bold text-blue-600">Newsletter</h1>
        <p class="text-gray-600 mt-2 text-sm">Stay connected. Get the latest updates in your inbox.</p>
    </div>

    {{-- Card container --}}
    <div class="w-full max-w-md bg-white rounded-lg shadow-md p-6">
        <livewire:newsletter-form />
    </div>

    @livewireScripts
</body>
</html>