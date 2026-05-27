{{-- Close when mouse leaves the entire wrapper AND is not over button or panel --}}
<div class="project-dropdown relative"
     x-data="{ open: @entangle('open') }"
     @mouseleave="
         if (!($el.contains($event.relatedTarget))) {
             open = false;
         }
     ">
    <div class="group"
         @mouseenter="open = true"
         @mouseleave="
             if (!($el.contains($event.relatedTarget))) {
                 open = false;
             }
         ">
        {{-- Trigger button --}}
        <button
            class="text-zinc-700 hover:text-black dark:text-zinc-300 dark:hover:text-white transition-all duration-300 flex items-center">
            Projects
            <svg class="ml-1 w-4 h-4 transition-transform duration-300" :class="{ 'rotate-180': open }" fill="none"
                 stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M19 9l-7 7-7-7"></path>
            </svg>
        </button>

        {{-- Dropdown panel --}}
        <div x-show="open"
             x-cloak
             x-transition:enter="transition ease-out duration-200 origin-top"
             x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150 origin-top"
             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
             x-transition:leave-end="opacity-0 scale-95 -translate-y-1"
             class="absolute top-full left-1/2 transform -translate-x-1/2 mt-12 w-[48rem] bg-zinc-900/95 backdrop-blur-md border border-zinc-700 rounded-2xl shadow-2xl z-50">
            <div class="p-12 grid grid-cols-3 gap-10">
                <a href="{{ route('projects') }}?category=web"
                   class="block px-5 py-4 text-zinc-300 hover:text-white hover:bg-zinc-800 rounded-lg transition-colors">
                    <div class="font-medium">Web Development</div>
                    <div class="text-xs text-zinc-500">Laravel, Vue, React, APIs</div>
                </a>
                <a href="{{ route('projects') }}?category=3d"
                   class="block px-5 py-4 text-zinc-300 hover:text-white hover:bg-zinc-800 rounded-lg transition-colors">
                    <div class="font-medium">3D Modeling</div>
                    <div class="text-xs text-zinc-500">Blender, Three.js, Animation</div>
                </a>
                <a href="{{ route('projects') }}?category=robotics"
                   class="block px-5 py-4 text-zinc-300 hover:text-white hover:bg-zinc-800 rounded-lg transition-colors">
                    <div class="font-medium">Robotics</div>
                    <div class="text-xs text-zinc-500">Arduino, Sensors, Automation</div>
                </a>
                <a href="{{ route('projects') }}?category=uiux"
                   class="block px-5 py-4 text-zinc-300 hover:text-white hover:bg-zinc-800 rounded-lg transition-colors">
                    <div class="font-medium">UI/UX Design</div>
                    <div class="text-xs text-zinc-500">Wireframes, Prototypes, User Testing</div>
                </a>
                <a href="{{ route('projects') }}?category=ai"
                   class="block px-5 py-4 text-zinc-300 hover:text-white hover:bg-zinc-800 rounded-lg transition-colors">
                    <div class="font-medium">AI Experiments</div>
                    <div class="text-xs text-zinc-500">Machine Learning, Neural Nets</div>
                </a>
                <a href="{{ route('projects') }}?category=creative"
                   class="block px-5 py-4 text-zinc-300 hover:text-white hover:bg-zinc-800 rounded-lg transition-colors">
                    <div class="font-medium">Creative Coding</div>
                    <div class="text-xs text-zinc-500">Generative Art, Interactive Installations</div>
                </a>
                <a href="{{ route('projects') }}?category=mobile"
                   class="block px-5 py-4 text-zinc-300 hover:text-white hover:bg-zinc-800 rounded-lg transition-colors">
                    <div class="font-medium">Mobile Apps</div>
                    <div class="text-xs text-zinc-500">iOS, Android, Cross-platform</div>
                </a>
                <a href="{{ route('projects') }}?category=games"
                   class="block px-5 py-4 text-zinc-300 hover:text-white hover:bg-zinc-800 rounded-lg transition-colors">
                    <div class="font-medium">Game Development</div>
                    <div class="text-xs text-zinc-500">Unity, Unreal, WebGL</div>
                </a>
                <a href="{{ route('projects') }}?category=cloud"
                   class="block px-5 py-4 text-zinc-300 hover:text-white hover:bg-zinc-800 rounded-lg transition-colors">
                    <div class="font-medium">Cloud Solutions</div>
                    <div class="text-xs text-zinc-500">AWS, Azure, DevOps</div>
                </a>
            </div>
        </div>
    </div>
</div>
