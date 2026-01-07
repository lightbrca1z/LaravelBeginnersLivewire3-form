<div class="bg-white rounded-xl shadow-lg border border-zinc-200 p-6 md:p-8 max-w-2xl mx-auto">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-zinc-900 mb-2">Livewire Component</h2>
    </div>

    <div class="mb-6 bg-zinc-50 rounded-lg p-4 border border-zinc-200 w-fit mx-auto">
    <ul class="">
        <li class="flex items-center gap-2">
            <span class="text-zinc-500 font-medium min-w-[80px]">Message:</span>
            <span class="text-zinc-900 font-semibold">{{ $message }}</span>
        </li>
        <li class="flex items-center gap-2">
            <span class="text-zinc-500 font-medium min-w-[80px]">Count:</span>
            <span class="text-zinc-900 font-semibold">{{ $count }}</span>
        </li>
    </ul>
</div>

    <form wire:submit="updateMessage" class="space-y-4">
        <div>
            <label for="message-input" class="block text-sm font-medium text-zinc-700 mb-2">
                メッセージを入力
            </label>
            <input 
                type="text" 
                id="message-input"
                wire:model="message"
                class="w-fit px-4 py-2.5 border border-zinc-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all text-zinc-900 placeholder-zinc-400"
                placeholder="メッセージを入力してください"
            >
        </div>
        <div class="mt-6">
        <button 
            type="submit"
            class="w-fit px-5 py-2 bg-[#2563eb] text-white rounded-md font-medium hover:bg-[#1d4ed8] active:bg-[#1e40af] transition-colors duration-200 cursor-pointer focus:outline-none focus:ring-2 focus:ring-[#2563eb] focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed"
            style="background-color: #2563eb;"
        >
            Update
        </button>
    </div>
    </form>
</div>
