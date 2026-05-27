<div>
    {{-- FAB toggle button --}}
    <button
        @click="$wire.toggle()"
        class="fixed bottom-6 right-6 z-50 flex items-center justify-center w-14 h-14 rounded-full
               bg-zinc-800 hover:bg-zinc-700 text-white shadow-xl shadow-black/30
               border border-zinc-600 transition-all duration-300 ease-in-out
               transform hover:scale-110 focus:outline-none focus:ring-2 focus:ring-zinc-400 focus:ring-offset-2 focus:ring-offset-zinc-900"
        aria-label="Toggle chat">
        <svg x-show="!$wire.isOpen" x-cloak xmlns="http://www.w3.org/2000/svg" width="26" height="26"
             viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
             stroke-linecap="round" stroke-linejoin="round">
            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
        </svg>
        <svg x-show="$wire.isOpen" x-cloak xmlns="http://www.w3.org/2000/svg" width="24" height="24"
             viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
             stroke-linecap="round" stroke-linejoin="round">
            <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
        </svg>
    </button>

    {{-- Chat window --}}
    <div
        x-show="$wire.isOpen"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-4 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 translate-y-4 scale-95"
        x-cloak
        class="fixed bottom-24 right-6 z-50 w-[520px] max-w-[calc(100vw-3rem)] flex flex-col
               bg-zinc-800 border border-zinc-600 rounded-2xl shadow-2xl shadow-black/40
               overflow-hidden"
        style="height: 620px">

        {{-- Header --}}
        <div class="flex items-center justify-between px-5 py-4 bg-zinc-900/80 border-b border-zinc-700">
            <div class="flex items-center gap-3">
                <div class="relative">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-zinc-500 to-zinc-700 flex items-center justify-center text-white font-bold text-base">YJ</div>
                    <span class="absolute -bottom-0.5 -right-0.5 w-3 h-3 bg-emerald-500 border-2 border-zinc-900 rounded-full"></span>
                </div>
                <div>
                    <p class="text-white text-base font-semibold leading-tight">Yora Ji-hun</p>
                    <p class="text-zinc-400 text-sm">Portfolio Assistant</p>
                </div>
            </div>
        </div>

        {{-- Messages area --}}
        <div class="flex-1 overflow-y-auto px-5 py-5 space-y-3"
             style="background: linear-gradient(180deg, #27272a 0%, #18181b 100%);">

            {{-- Empty state -- shown only when there are no messages --}}
            @if ($messages === [])
                <div class="flex flex-col items-center justify-center h-full text-center px-4">
                    <div class="w-12 h-12 rounded-full bg-zinc-700/60 flex items-center justify-center mb-3">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24"
                             fill="none" stroke="#a1a1aa" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                        </svg>
                    </div>
                    <p class="text-zinc-400 text-sm">Start a conversation — try saying
                        <span class="text-zinc-200 font-medium">"hi"</span>
                        or
                        <span class="text-zinc-200 font-medium">"hello"</span>!
                    </p>
                </div>
            @endif

            {{-- Message list -- Blade @foreach renders fresh HTML on every Livewire re-render --}}
            @foreach ($messages as $msg)
                <div class="flex {{ $msg['sender'] === 'user' ? 'justify-end' : 'justify-start' }}">
                    <div class="max-w-[85%]">
                        <div class="px-5 py-3 text-base leading-relaxed
                                    {{ $msg['sender'] === 'user'
                                        ? 'bg-zinc-700 text-white rounded-2xl rounded-br-md'
                                        : 'bg-zinc-700/80 text-zinc-100 rounded-2xl rounded-bl-md' }}">
                            <span>{{ $msg['text'] }}</span>
                        </div>
                        <p class="text-xs text-zinc-500 mt-1 {{ $msg['sender'] === 'user' ? 'text-right mr-1' : 'text-left ml-1' }}">
                            {{ $msg['time'] }}
                        </p>
                    </div>
                </div>
            @endforeach

            {{-- Typing indicator --}}
            @if ($isTyping)
                <div class="flex justify-start">
                    <div class="bg-zinc-700/80 rounded-2xl rounded-bl-md px-4 py-3">
                        <div class="flex items-center gap-1">
                            <span class="w-2 h-2 bg-zinc-400 rounded-full animate-bounce [animation-delay:-0.3s]"></span>
                            <span class="w-2 h-2 bg-zinc-400 rounded-full animate-bounce [animation-delay:-0.15s]"></span>
                            <span class="w-2 h-2 bg-zinc-400 rounded-full animate-bounce"></span>
                        </div>
                    </div>
                </div>
            @endif
        </div>

                {{-- Input area --}}
        <div class="px-5 py-4 bg-zinc-900/80 border-t border-zinc-700">
            <form wire:submit.prevent="sendMessage" class="flex items-center gap-3">
                <input
                    type="text"
                    placeholder="Type a message..."
                    wire:model="message"
                    class="flex-1 bg-zinc-700/60 text-white text-base placeholder-zinc-400 px-5 py-3.5
                           rounded-xl border border-zinc-600 focus:border-zinc-400 focus:outline-none
                           focus:ring-1 focus:ring-zinc-400 transition-colors"
                    x-on:keydown.enter="$el.form.dispatchEvent(new Event('submit'))"
                />
                <button
                    type="submit"
                    :disabled="!$wire.message.trim()"
                    class="flex items-center justify-center w-11 h-11 rounded-xl
                           bg-zinc-600 hover:bg-zinc-500 disabled:opacity-40 disabled:cursor-not-allowed
                           text-white transition-colors"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                         viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="22" y1="2" x2="11" y2="13"/>
                        <polygon points="22 2 15 22 11 13 2 9 22 2"/>
                    </svg>
                </button>
            </form>
        </div>
    </div>
</div>