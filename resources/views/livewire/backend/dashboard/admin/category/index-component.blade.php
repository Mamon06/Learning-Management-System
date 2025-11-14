{{--
    Category Management View

    This view displays and manages course categories with:
    - Dashboard statistics cards
    - Category grid with subcategories
    - Add/Edit modals with file uploads
    - Sorting and filtering options
--}}

<main class="flex-1 overflow-y-auto p-6 lg:p-10 lg:px-32 scrollbar-premium">

    {{-- ==================== Breadcrumbs Navigation ==================== --}}
    <flux:breadcrumbs class="mb-6">
        <flux:breadcrumbs.item href="#" icon="home" />
        <flux:breadcrumbs.item href="#">Dashboard</flux:breadcrumbs.item>
        <flux:breadcrumbs.item>All Categories</flux:breadcrumbs.item>
    </flux:breadcrumbs>

    {{-- ==================== Page Header with Actions ==================== --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 sm:gap-4 mb-4 sm:mb-8">
        {{-- Page Title and Description --}}
        <div>
            <h1 class="text-xl sm:text-2xl font-semibold text-gray-900">Categories</h1>
            <p class="text-xs sm:text-sm text-gray-500 mt-1">Manage your course categories</p>
        </div>

        {{-- Action Buttons --}}
        <div class="flex flex-wrap sm:flex-nowrap items-center gap-2 sm:gap-3">
            {{-- Add Category Button - Opens modal --}}
            <flux:modal.trigger name="add-category">
                <flux:button variant="primary" icon="plus">Add Category</flux:button>
            </flux:modal.trigger>

            {{-- Sort Dropdown using Alpine.js --}}
            <div x-data="{ open: false }" class="relative">
                {{-- Dropdown Toggle Button --}}
                <button @click="open = !open"
                    class="flex items-center gap-1 border border-gray-300 rounded px-3 py-2 text-sm bg-white hover:bg-gray-50">
                    Sort
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>

                {{-- Dropdown Menu --}}
                <div x-show="open" @click.away="open = false"
                    class="absolute mt-1 right-0 w-48 bg-white border border-gray-200 rounded shadow z-50">
                    <ul class="py-1 text-sm text-gray-700">
                        {{-- Sort by Date Option --}}
                        <li>
                            <button wire:click="sortBy('created_at')"
                                class="w-full flex items-center gap-2 text-left px-4 py-2 hover:bg-gray-100">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                Latest
                                {{-- Show sort direction indicator if this field is active --}}
                                @if ($sortField === 'created_at')
                                    {{ $sortDirection === 'asc' ? '↑' : '↓' }}
                                @endif
                            </button>
                        </li>

                        {{-- Sort by Name Option --}}
                        <li>
                            <button wire:click="sortBy('name')"
                                class="w-full flex items-center gap-2 text-left px-4 py-2 hover:bg-gray-100">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                                </svg>
                                Name
                                {{-- Show A-Z or Z-A indicator --}}
                                @if ($sortField === 'name')
                                    {{ $sortDirection === 'asc' ? 'A-Z ↑' : 'Z-A ↓' }}
                                @endif
                            </button>
                        </li>
                    </ul>
                </div>
            </div>

            {{-- Filter Button (Placeholder for future functionality) --}}
            <flux:button variant="outline" icon="funnel">Filter</flux:button>
        </div>
    </div>

    {{-- ==================== Dashboard Statistics Cards ==================== --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
        {{-- Total Categories Card --}}
        <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Total Categories</p>
                    <p class="text-2xl font-semibold text-gray-900 mt-1">{{ $totalCategories ?? 0 }}</p>
                </div>
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-folder text-blue-600"></i>
                </div>
            </div>
        </div>

        {{-- Active Categories Card --}}
        <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Active</p>
                    <p class="text-2xl font-semibold text-gray-900 mt-1">{{ $totalActive ?? 0 }}</p>
                </div>
                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-check-circle text-green-600"></i>
                </div>
            </div>
        </div>

        {{-- Inactive Categories Card --}}
        <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Total Inactive</p>
                    <p class="text-2xl font-semibold text-gray-900 mt-1">{{ $totalInactive ?? 0 }}</p>
                </div>
                <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-graduation-cap text-purple-600"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- ==================== Categories Grid ==================== --}}
    <div class="mt-6 grid grid-cols-1 gap-6 border-t border-gray-300 py-6 md:grid-cols-2 lg:grid-cols-4">

        {{-- Loop through each category --}}
        @foreach ($categories as $category)
            <div
                class="group relative rounded-xl bg-white shadow-sm transition-all duration-300 hover:shadow-xl hover:-translate-y-1 p-6">

                {{-- Category Header with Icon and Name --}}
                <div class="flex flex-col">
                    <div class="flex gap-2 mb-3">
                        {{-- Category Icon --}}
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mt-1 text-indigo-600" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" />
                        </svg>
                        {{-- Category Name --}}
                        <h2 class="text-lg font-semibold text-gray-900">{{ $category->name }}</h2>
                    </div>

                    {{-- Edit and Delete Action Buttons (Always visible in top-right) --}}
                    <div class="absolute right-4 flex gap-1">
                        {{-- Edit Button - Opens edit modal with category data --}}
                        <flux:modal.trigger name="edit-category">
                            <button wire:click="editCategory({{ $category->id }})" type="button"
                                class="w-8 h-8 rounded-lg bg-blue-50 hover:bg-blue-100 flex items-center justify-center transition-colors">
                                <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                    </path>
                                </svg>
                            </button>
                        </flux:modal.trigger>

                        {{-- Delete Button - Deletes category --}}
                        <button wire:click="deleteCategory({{ $category->id }})"
                            class="w-8 h-8 rounded-lg bg-red-50 hover:bg-red-100 flex items-center justify-center transition-colors">
                            <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                </path>
                            </svg>
                        </button>
                    </div>
                </div>

                {{-- Divider Line --}}
                <hr class="my-4 border-gray-200">

                {{-- Subcategories List (Scrollable) --}}
                <div class="max-h-60 overflow-y-auto space-y-2 pr-1 scrollbar-premium">
                    {{--
                        NOTE: These are hardcoded subcategories for demonstration
                        In production, you should loop through actual subcategories
                        Example: @foreach ($category->subcategories as $subcategory)
                    --}}

                    {{-- Subcategory Item: HTML --}}
                    <div
                        class="flex items-center justify-between rounded-md border border-gray-100 bg-gray-50 px-3 py-2 text-sm">
                        <div class="flex items-center gap-2">
                            {{-- Subcategory Icon --}}
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-500" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="m18 16 4-4-4-4"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="m6 8-4 4 4 4"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="m14.5 4-5 16"></path>
                            </svg>
                            {{-- Subcategory Name --}}
                            <span class="font-medium text-gray-700">HTML</span>
                        </div>
                        {{-- Subcategory Action Buttons --}}
                        <div class="flex gap-1">
                            {{-- Edit Subcategory --}}
                            <button
                                class="w-7 h-7 rounded-md bg-blue-50 hover:bg-blue-100 flex items-center justify-center transition-colors">
                                <svg class="w-3.5 h-3.5 text-blue-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                    </path>
                                </svg>
                            </button>
                            {{-- Delete Subcategory --}}
                            <button
                                class="w-7 h-7 rounded-md bg-red-50 hover:bg-red-100 flex items-center justify-center transition-colors">
                                <svg class="w-3.5 h-3.5 text-red-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                    </path>
                                </svg>
                            </button>
                        </div>
                    </div>

                    {{-- Additional hardcoded subcategories (CSS, JavaScript, React, etc.) --}}
                    {{-- In production, replace these with dynamic subcategory loop --}}
                    <div
                        class="flex items-center justify-between rounded-md border border-gray-100 bg-gray-50 px-3 py-2 text-sm">
                        <div class="flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-500" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10 20l4-16m4 4l4 4-4 4M6 12l-4-4 4-4"></path>
                            </svg>
                            <span class="font-medium text-gray-700">CSS</span>
                        </div>
                        <div class="flex gap-1">
                            <button
                                class="w-7 h-7 rounded-md bg-blue-50 hover:bg-blue-100 flex items-center justify-center transition-colors">
                                <svg class="w-3.5 h-3.5 text-blue-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                    </path>
                                </svg>
                            </button>
                            <button
                                class="w-7 h-7 rounded-md bg-red-50 hover:bg-red-100 flex items-center justify-center transition-colors">
                                <svg class="w-3.5 h-3.5 text-red-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                    </path>
                                </svg>
                            </button>
                        </div>
                    </div>

                    {{-- More subcategory items... --}}
                    {{-- (Remaining subcategory items follow the same pattern) --}}
                </div>

                {{-- Category Card Footer Actions --}}
                <div class="flex gap-2 mt-4 pt-4 border-t border-gray-100">
                    {{-- Sort Subcategories Button --}}
                    <button
                        class="flex-1 h-9 text-xs font-medium rounded-md border border-gray-200 bg-white hover:bg-gray-50 flex items-center justify-center gap-1 transition-all">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m3 16 4 4 4-4M7 20V4m14 4-4-4-4 4M17 4v16"></path>
                        </svg>
                        Sort
                    </button>

                    {{-- Create Subcategory Button --}}
                    <button
                        class="flex-1 h-9 text-xs font-medium rounded-md bg-gradient-to-r from-indigo-500 to-indigo-600 hover:from-indigo-600 hover:to-indigo-700 text-white shadow-md hover:shadow-lg transform hover:scale-105 transition-all duration-300 flex items-center justify-center gap-1">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 5v14M5 12h14"></path>
                        </svg>
                        Create
                    </button>
                </div>
            </div>
        @endforeach
    </div>

    {{-- ==================== Add Category Modal ==================== --}}
    <flux:modal name="add-category" class="max-w-2xl">
        {{-- Form with wire:submit calls the store() method in the component --}}
        <form wire:submit="store" class="space-y-6">
            {{-- Modal Header --}}
            <div>
                <flux:heading size="lg">Add Category</flux:heading>
                <flux:text class="mt-2">Fill in the details for the new category.</flux:text>
            </div>

            {{-- Category Name Input (auto-generates slug) --}}
            <flux:input label="Name" wire:model="name" placeholder="Category name" />

            {{-- Category Description Textarea --}}
            <flux:textarea label="Description" wire:model="description" placeholder="Optional description"
                rows="2" />

            {{-- File Upload Section --}}
            <div class="flex flex-wrap gap-4">
                {{-- Image Upload Area --}}
                <div class="flex-1 min-w-[200px]">
                    <label for="image" class="block mb-1 text-sm font-medium">Image</label>
                    {{-- Drag & Drop Zone with Alpine.js --}}
                    <div x-data="{ drag: false }" x-on:dragover.prevent="drag = true"
                        x-on:dragleave.prevent="drag = false" x-on:drop.prevent="drag = false"
                        @drop="handleDrop($event, 'image')"
                        :class="drag ? 'border-indigo-500 bg-indigo-50' : 'border-gray-300 bg-gray-50'"
                        class="border-2 border-dashed p-4 rounded cursor-pointer text-center">
                        {{-- Hidden file input --}}
                        <input type="file" wire:model="image" id="image" class="hidden" x-ref="imageInput">
                        {{-- Click to browse text --}}
                        <p class="text-sm text-gray-700" @click="$refs.imageInput.click()">Drop or browse</p>

                        {{-- File Preview --}}
                        @if ($image)
                            <div class="mt-2 flex justify-between items-center text-sm">
                                <span>{{ $image->getClientOriginalName() }}</span>
                                {{-- Remove file button --}}
                                <button type="button" wire:click="$set('image', null)"
                                    class="text-red-600">✕</button>
                            </div>
                        @endif
                    </div>
                    {{-- Validation Error Display --}}
                    @error('image')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Icon Upload Area (Similar structure to image upload) --}}
                <div class="flex-1 min-w-[200px]">
                    <label for="icon" class="block mb-1 text-sm font-medium">Icon</label>
                    <div x-data="{ drag: false }" x-on:dragover.prevent="drag = true"
                        x-on:dragleave.prevent="drag = false" x-on:drop.prevent="drag = false"
                        @drop="handleDrop($event, 'icon')"
                        :class="drag ? 'border-emerald-500 bg-emerald-50' : 'border-gray-300 bg-gray-50'"
                        class="border-2 border-dashed p-4 rounded cursor-pointer text-center">
                        <input type="file" wire:model="icon" id="icon" class="hidden" x-ref="iconInput">
                        <p class="text-sm text-gray-700" @click="$refs.iconInput.click()">Drop or browse</p>

                        @if ($icon)
                            <div class="mt-2 flex justify-between items-center text-sm">
                                <span>{{ $icon->getClientOriginalName() }}</span>
                                <button type="button" wire:click="$set('icon', null)"
                                    class="text-red-600">✕</button>
                            </div>
                        @endif
                    </div>
                    @error('icon')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Modal Footer with Submit Button --}}
            <div class="flex justify-end space-x-2">
                {{-- Save button (disabled during loading) --}}
                <flux:button type="submit" variant="primary" wire:loading.attr="disabled">Save</flux:button>
            </div>
        </form>
    </flux:modal>

    {{-- ==================== Edit Category Modal ==================== --}}
    <flux:modal name="edit-category" class="max-w-2xl">
        {{-- Form calls updateCategory() method --}}
        <form wire:submit.prevent="updateCategory" class="space-y-6">
            {{-- Modal Header --}}
            <div>
                <flux:heading size="lg">Edit Category</flux:heading>
                <flux:text class="mt-2">Update the details of the category.</flux:text>
            </div>

            {{-- Name Input --}}
            <flux:input label="Name" wire:model="name" placeholder="Category name" />

            {{-- Slug Input (editable in edit mode) --}}
            <flux:input label="Slug" wire:model="slug" placeholder="Category slug" />

            {{-- Description Textarea --}}
            <flux:textarea label="Description" wire:model="description" placeholder="Optional description"
                rows="2" />

            {{-- File Upload Section --}}
            <div class="flex flex-wrap gap-4">
                {{-- Image Upload with Preview --}}
                <div class="flex-1 min-w-[200px]">
                    <label class="block mb-1 text-sm font-medium">Image</label>
                    <div x-data="{ drag: false }" x-on:dragover.prevent="drag = true"
                        x-on:dragleave.prevent="drag = false" x-on:drop.prevent="drag = false"
                        :class="drag ? 'border-indigo-500 bg-indigo-50' : 'border-gray-300 bg-gray-50'"
                        class="border-2 border-dashed p-4 rounded cursor-pointer text-center">
                        <input type="file" wire:model="image" class="hidden" x-ref="imageInput">
                        <p class="text-sm text-gray-700" @click="$refs.imageInput.click()">Drop or browse</p>

                        {{-- Show new file if uploaded --}}
                        @if ($image)
                            <div class="mt-2 flex justify-between items-center text-sm">
                                <span>{{ $image->getClientOriginalName() }}</span>
                                <button type="button" wire:click="$set('image', null)"
                                    class="text-red-600">✕</button>
                            </div>
                            {{-- Show existing file preview --}}
                        @elseif($imagePreview)
                            <div class="mt-2 flex justify-between items-center text-sm">
                                <span>{{ basename($imagePreview) }}</span>
                            </div>
                        @endif
                    </div>
                    @error('image')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Icon Upload with Preview (Similar structure to image) --}}
                <div class="flex-1 min-w-[200px]">
                    <label class="block mb-1 text-sm font-medium">Icon</label>
                    <div x-data="{ drag: false }" x-on:dragover.prevent="drag = true"
                        x-on:dragleave.prevent="drag = false" x-on:drop.prevent="drag = false"
                        :class="drag ? 'border-emerald-500 bg-emerald-50' : 'border-gray-300 bg-gray-50'"
                        class="border-2 border-dashed p-4 rounded cursor-pointer text-center">
                        <input type="file" wire:model="icon" class="hidden" x-ref="iconInput">
                        <p class="text-sm text-gray-700" @click="$refs.iconInput.click()">Drop or browse</p>

                        @if ($icon)
                            <div class="mt-2 flex justify-between items-center text-sm">
                                <span>{{ $icon->getClientOriginalName() }}</span>
                                <button type="button" wire:click="$set('icon', null)"
                                    class="text-red-600">✕</button>
                            </div>
                        @elseif($iconPreview)
                            <div class="mt-2 flex justify-between items-center text-sm">
                                <span>{{ basename($iconPreview) }}</span>
                            </div>
                        @endif
                    </div>
                    @error('icon')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Modal Footer with Update Button --}}
            <div class="flex justify-end space-x-2">
                <flux:button type="submit" variant="primary" wire:loading.attr="disabled">Update</flux:button>
            </div>
        </form>
    </flux:modal>
</main>
