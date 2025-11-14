<?php

namespace App\Livewire\Backend\Dashboard\Admin\Category;

use App\Models\Category;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithFileUploads;

/**
 * Category Management Component
 *
 * This component handles CRUD operations for categories including:
 * - Creating new categories with image/icon uploads
 * - Listing all categories with sorting
 * - Editing existing categories
 * - Deleting categories
 * - Displaying category statistics
 */
class IndexComponent extends Component
{
    // Enable file upload functionality in Livewire
    use WithFileUploads;

    // ==================== Public Properties ====================

    /**
     * Category basic information properties
     * These are bound to form inputs using wire:model
     */
    public $name = '';           // Category name

    public $slug = '';           // URL-friendly version of name

    public $description = '';    // Optional category description

    public $status = true;       // Category active/inactive status (boolean)

    /**
     * File upload properties
     * Store temporary uploaded files before saving
     */
    public $image;  // Category image file

    public $icon;   // Category icon file

    /**
     * Edit mode properties
     * Used when updating an existing category
     */
    public $categoryId;      // ID of category being edited

    public $imagePreview;    // Path to current image for preview

    public $iconPreview;     // Path to current icon for preview

    /**
     * Sorting properties
     * Control the order of displayed categories
     */
    public $sortField = 'created_at';  // Column to sort by

    public $sortDirection = 'desc';     // Sort direction (asc/desc)

    // ==================== Lifecycle Hooks ====================

    /**
     * Auto-generate slug when name changes
     *
     * This method is automatically called by Livewire whenever
     * the 'name' property is updated in the form
     *
     * @param  string  $value  The new name value
     */
    public function updatedName($value)
    {
        // Convert name to URL-friendly slug (e.g., "Web Development" -> "web-development")
        $this->slug = Str::slug($value);
    }

    // ==================== CRUD Methods ====================

    /**
     * Create a new category
     *
     * Validates input, uploads files, and saves category to database
     */
    public function store()
    {
        // Validate all input fields
        $this->validate([
            'name' => 'required|string|max:255',                    // Name is required, max 255 chars
            'slug' => 'required|string|unique:categories,slug',     // Slug must be unique in categories table
            'image' => 'nullable|image|max:2048',                   // Optional image, max 2MB
            'icon' => 'nullable|image|max:1024',                    // Optional icon, max 1MB
            'description' => 'nullable|string',                     // Optional description
        ]);

        // Upload files to storage if provided
        // Store in 'storage/app/public/categories/images' directory
        $imagePath = $this->image ? $this->image->store('categories/images', 'public') : null;
        // Store in 'storage/app/public/categories/icons' directory
        $iconPath = $this->icon ? $this->icon->store('categories/icons', 'public') : null;

        // Create new category record in database
        Category::create([
            'name' => $this->name,
            'slug' => $this->slug,
            'image' => $imagePath,
            'icon' => $iconPath,
            'description' => $this->description,
            'status' => $this->status,
        ]);

        // Clear form fields after successful save
        $this->reset(['name', 'slug', 'image', 'icon', 'description', 'status']);

        // Set success message to display to user
        session()->flash('message', 'Category created successfully!');
    }

    public function editCategory(Category $category)
    {
        // Store category ID for update operation
        $this->categoryId = $category->id;

        // Populate form fields with current category data
        $this->name = $category->name;
        $this->slug = $category->slug;
        $this->description = $category->description;
        $this->status = $category->status;

        // Store current file paths for preview display
        $this->imagePreview = $category->image;
        $this->iconPreview = $category->icon;

        // Dispatch browser event to open the modal
        $this->dispatch('open-modal', name: 'edit-category');
    }

    /**
     * Update an existing category
     *
     * Validates input, handles file uploads, and updates database record
     */
    public function updateCategory()
    {
        // Validate input fields
        // Note: slug validation ignores current category's slug
        $this->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|unique:categories,slug,'.$this->categoryId,
            'image' => 'nullable|image|max:2048',
            'icon' => 'nullable|image|max:1024',
            'description' => 'nullable|string',
        ]);

        // Find the category to update
        $category = Category::findOrFail($this->categoryId);

        // Handle file uploads:
        // - If new file uploaded, store it and use new path
        // - If no new file, keep existing path
        $imagePath = $this->image
            ? $this->image->store('categories/images', 'public')
            : $category->image;

        $iconPath = $this->icon
            ? $this->icon->store('categories/icons', 'public')
            : $category->icon;

        // Update category in database
        $category->update([
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'status' => $this->status,
            'image' => $imagePath,
            'icon' => $iconPath,
        ]);

        // Set success message
        session()->flash('message', 'Category updated successfully!');

        // Clear all form fields and previews
        $this->reset([
            'categoryId',
            'name',
            'slug',
            'description',
            'status',
            'image',
            'icon',
            'imagePreview',
            'iconPreview',
        ]);

        // Dispatch event to close modal
        $this->dispatch('close-modal', name: 'edit-category');
    }

    public function deleteCategory(Category $category)
    {
        // Delete the category from database
        $category->delete();

        // Set success message
        session()->flash('message', 'Category deleted successfully!');

        // Refresh the component to show updated list
        $this->dispatch('$refresh');
    }

    // ==================== Sorting Methods ====================

    public function sortBy($field)
    {
        // If clicking same field, toggle direction (asc <-> desc)
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            // If new field, set it and default to ascending
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }

    // ==================== Render Method ====================

    public function render()
    {
        // Fetch all categories with current sorting applied
        $categories = Category::orderBy($this->sortField, $this->sortDirection)->get();

        // Calculate statistics for dashboard cards
        $totalInactive = Category::where('status', 0)->count();  // Count inactive categories
        $totalActive = Category::where('status', 1)->count();    // Count active categories
        $totalCategories = Category::count();                     // Count all categories

        // Return view with data
        // Uses backend layout defined in layouts.backend.app
        return view('livewire.backend.dashboard.admin.category.index-component', [
            'categories' => $categories,           // List of all categories
            'totalInactive' => $totalInactive,     // Inactive count for dashboard
            'totalActive' => $totalActive,         // Active count for dashboard
            'totalCategories' => $totalCategories, // Total count for dashboard
        ])->layout('layouts.backend.app');
    }
}
