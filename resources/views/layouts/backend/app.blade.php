<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Dashboard' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100" x-data="{ sidebarOpen: false }">

    <div class="flex h-screen">

        {{-- Sidebar --}}
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
            class="fixed inset-y-0 left-0 z-50 w-64 bg-white shadow-sm border-gray-200 transform lg:translate-x-0 lg:static lg:z-auto transition-transform duration-300 ease-in-out overflow-y-auto flex flex-col">

            {{-- Logo Header --}}
            <div class="sticky top-0 z-10 bg-white shadow-sm border-gray-100 px-5 py-4">
                <div class="flex items-center gap-3">
                    <div
                        class="w-9 h-9 rounded-lg bg-gradient-to-br from-blue-600 to-indigo-600 flex items-center justify-center shadow-sm">
                        <i class="fas fa-graduation-cap text-white text-base"></i>
                    </div>
                    <div>
                        <h1 class="text-base font-bold text-gray-900">LMS Platform</h1>
                        <p class="text-xs text-gray-500">Admin Panel</p>
                    </div>
                </div>
            </div>

            {{-- Navigation --}}
            <div class="flex-1 border-r border-gray-100 overflow-y-auto px-3 py-4">
                <nav class="space-y-1">
                    {{-- Dashboard --}}
                    <flux:button href="#" variant="ghost"
                        class="w-full !justify-start !text-gray-700 hover:!bg-gray-50">
                        <flux:icon.home class="size-5" />
                        <span class="ml-3">Dashboard</span>
                    </flux:button>

                    {{-- Categories --}}
                    <flux:button wire:navigate href="{{ route('category.index') }}" variant="ghost"
                        class="w-full !justify-start !text-gray-700 hover:!bg-gray-50">
                        <flux:icon.list-bullet class="size-5" />
                        <span class="ml-3">Categories</span>
                    </flux:button>

                    {{-- Courses --}}
                    <div x-data="{ open: false }">
                        <flux:button @click="open = !open" variant="ghost"
                            class="w-full !justify-between !text-gray-700 hover:!bg-gray-50">
                            <div class="flex items-center">
                                <flux:icon.academic-cap class="size-5" />
                                <span class="ml-3">Courses</span>
                            </div>
                            <flux:icon.chevron-down class="size-4" x-bind:class="open && 'rotate-180'" />
                        </flux:button>
                        <div x-show="open" x-cloak x-transition
                            class="ml-8 mt-1 space-y-1 pl-4 border-l-2 border-gray-100">
                            <flux:button wire:navigate href="{{ route('course.index') }}" variant="ghost"
                                class="w-full !justify-start !text-sm !text-gray-600 hover:!text-gray-900 hover:!bg-gray-50">
                                All Courses
                            </flux:button>
                            <flux:button href="#" variant="ghost"
                                class="w-full !justify-start !text-sm !text-gray-600 hover:!text-gray-900 hover:!bg-gray-50">
                                Add New Course
                            </flux:button>
                            <flux:button href="#" variant="ghost"
                                class="w-full !justify-start !text-sm !text-gray-600 hover:!text-gray-900 hover:!bg-gray-50">
                                Manage Courses
                            </flux:button>
                        </div>
                    </div>

                    {{-- Settings --}}
                    <div x-data="{ open: false }">
                        <flux:button @click="open = !open" variant="ghost"
                            class="w-full !justify-between !text-gray-700 hover:!bg-gray-50">
                            <div class="flex items-center">
                                <flux:icon.cog-6-tooth class="size-5" />
                                <span class="ml-3">Settings</span>
                            </div>
                            <flux:icon.chevron-down class="size-4" x-bind:class="open && 'rotate-180'" />
                        </flux:button>
                        <div x-show="open" x-cloak x-transition
                            class="ml-8 mt-1 space-y-1 pl-4 border-l-2 border-gray-100">
                            <flux:button href="#" variant="ghost"
                                class="w-full !justify-start !text-sm !text-gray-600 hover:!text-gray-900 hover:!bg-gray-50">
                                General
                            </flux:button>
                            <flux:button href="#" variant="ghost"
                                class="w-full !justify-start !text-sm !text-gray-600 hover:!text-gray-900 hover:!bg-gray-50">
                                Notifications
                            </flux:button>
                        </div>
                    </div>
                </nav>
            </div>

            {{-- User Profile Footer --}}
            <div class="mt-auto border-t border-gray-100 p-3">
                <flux:button variant="ghost" class="w-full !justify-start !px-3">
                    <div
                        class="w-9 h-9 rounded-lg bg-gradient-to-br from-gray-700 to-gray-900 flex items-center justify-center text-white font-bold text-sm flex-shrink-0">
                        AU
                    </div>
                    <div class="flex-1 text-left ml-3 min-w-0">
                        <div class="text-sm font-semibold text-gray-900 truncate">Admin User</div>
                        <div class="text-xs text-gray-500 truncate">admin@example.com</div>
                    </div>
                    <flux:icon.chevron-up-down variant="micro" class="text-gray-400 ml-2" />
                </flux:button>
            </div>

        </aside>

        {{-- Main Section --}}
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Overlay -->
            <div @click="sidebarOpen = false" x-show="sidebarOpen" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0" class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm z-40 lg:hidden">
            </div>

            <!-- Header -->
            <header class="bg-white shadow-md border-b border-gray-200 px-4 sm:px-6 lg:px-8 py-4">
                <div class="flex items-center justify-between w-full">
                    <!-- Mobile Menu -->
                    <flux:button @click="sidebarOpen = !sidebarOpen" variant="ghost" square class="lg:hidden">
                        <flux:icon.bars-3 class="size-6" />
                    </flux:button>

                    <!-- Right Actions -->
                    <div class="flex items-center gap-2 ml-auto">
                        <flux:button variant="ghost" square class="relative">
                            <flux:icon.chat-bubble-left class="size-5" />
                            <span
                                class="absolute top-1.5 right-1.5 w-2 h-2 bg-red-500 rounded-full border-2 border-white"></span>
                        </flux:button>

                        <flux:button variant="ghost" square class="relative">
                            <flux:icon.bell class="size-5" />
                            <span
                                class="absolute top-1.5 right-1.5 w-2 h-2 bg-red-500 rounded-full border-2 border-white"></span>
                        </flux:button>

                        <flux:button variant="ghost" square>
                            <flux:icon.language class="size-5" />
                        </flux:button>

                        <flux:separator vertical class="hidden sm:block h-8 mx-2" />

                        <flux:button variant="ghost" class="hidden sm:flex !px-2">
                            <div
                                class="w-9 h-9 rounded-lg bg-gradient-to-br from-blue-600 to-indigo-600 flex items-center justify-center text-white font-semibold text-sm">
                                JD
                            </div>
                            <div class="hidden md:block text-left ml-2">
                                <div class="text-sm font-semibold text-gray-900">John Doe</div>
                                <div class="text-xs text-gray-500">Admin</div>
                            </div>
                        </flux:button>
                    </div>
                </div>
            </header>

            <!-- Main Content -->
            <main class="flex-1 overflow-y-auto p-6">
                {{ $slot }}
            </main>

            <!-- Floating Buttons -->
            <div
                class="fixed bottom-6 right-6 flex flex-col gap-2 bg-white rounded-xl p-2 border border-gray-200 shadow-xl lg:hidden">
                <flux:button size="sm" variant="ghost" square>
                    <flux:icon.paper-airplane class="size-5" />
                </flux:button>
                <flux:button size="sm" variant="ghost" square>
                    <flux:icon.globe-alt class="size-5" />
                </flux:button>
                <flux:button size="sm" variant="ghost" square>
                    <flux:icon.calendar class="size-5" />
                </flux:button>
                <flux:separator class="my-1" />
                <flux:button size="sm" variant="primary" square
                    class="!bg-gradient-to-br !from-purple-600 !to-indigo-600">
                    <flux:icon.sparkles class="size-5" />
                </flux:button>
            </div>
        </div>
    </div>
    @fluxScripts

    @livewireScripts

</body>

</html>
