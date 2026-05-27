<nav
    class="w-full bg-white/70 dark:bg-zinc-900/70 backdrop-blur-xl border-b border-zinc-200 dark:border-zinc-700 fixed top-0 z-50"
    aria-label="Primary navigation">
    <div class="flex justify-center items-center h-16 px-10">

        {{-- Centered nav links --}}
        <div class="flex space-x-14 text-lg font-semibold tracking-wide">
            <a href="{{ route('home') }}" wire:navigate
                class="text-zinc-700/80 hover:text-black dark:text-zinc-300/80 dark:hover:text-white transition-colors">
                Home
            </a>
            <a href="{{ route('about') }}" wire:navigate
                class="text-zinc-700/80 hover:text-black dark:text-zinc-300/80 dark:hover:text-white transition-colors">
                About
            </a>
            <livewire:project-dropdown />
            <a href="{{ route('experience') }}" wire:navigate
                class="text-zinc-700/80 hover:text-black dark:text-zinc-300/80 dark:hover:text-white transition-colors">
                Experience
            </a>
            <a href="{{ route('contact') }}" wire:navigate
                class="text-zinc-700/80 hover:text-black dark:text-zinc-300/80 dark:hover:text-white transition-colors">
                Contact
            </a>
        </div>
    </div>
</nav>