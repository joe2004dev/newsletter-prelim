<div class="max-w-md mx-auto">
    @if($successMessage)
        <div class="bg-green-500 text-white p-3 rounded-md shadow-sm mb-4 flex items-center justify-between" id="success-message">
            <span>{{ $successMessage }}</span>
            <button onclick="document.getElementById('success-message').remove()" class="ml-2 text-white font-bold hover:text-gray-200">
                ✕
            </button>
        </div>
    @endif

    <form wire:submit.prevent="subscribe" class="space-y-4">
        <div>
            <input type="text" 
                   wire:model.live.debounce.1000ms="name" 
                   class="w-full p-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" 
                   autocomplete="name" 
                   placeholder="Full Name">
            @error('name')
                <span class="text-red-500 text-xs">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <input type="email" 
                   wire:model.live.debounce.1000ms="email" 
                   class="w-full p-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" 
                   placeholder="Email address">
            @error('email')
                <span class="text-red-500 text-xs">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit" 
                class="w-full bg-blue-600 text-white font-semibold px-4 py-3 rounded-md hover:bg-blue-700 transition">
            Subscribe
        </button>
    </form>
</div>

<script>
    window.addEventListener('clear-message', () => {
        setTimeout(() => {
            document.getElementById('success-message')?.remove();
        }, 5000)
    })
</script>