@extends('admin.layouts.app')
@section('title', isset($product) ? 'Edit Product' : 'New Product')
@section('page-title', isset($product) ? 'Edit Product' : 'New Product')

@section('content')
<form method="POST" action="{{ isset($product) ? route('admin.products.update',$product) : route('admin.products.store') }}" enctype="multipart/form-data">
    @csrf @if(isset($product)) @method('PUT') @endif
    <input type="hidden" name="redirect_page" value="{{ request('page') }}">

    <div style="display:grid; grid-template-columns:1fr 300px; gap:1.25rem; align-items:start;">

        {{-- Main --}}
        <div style="display:flex; flex-direction:column; gap:1.25rem;">

            <div class="card" style="padding:1.75rem; display:flex; flex-direction:column; gap:1.25rem;">
                <p class="section-label">Product Details</p>

                <div>
                    <label>Product Name *</label>
                    <input type="text" name="name" value="{{ old('name', $product->name ?? '') }}" required>
                </div>

                <div>
                    <label>Slug</label>
                    <input type="text" name="slug" value="{{ old('slug', $product->slug ?? '') }}" placeholder="product-slug">
                </div>

                <div>
                    <label>Description</label>
                    <textarea name="description" rows="8"
                        style="resize:vertical;">{{ old('description', $product->description ?? '') }}</textarea>
                </div>

                <div>
                    <label> Product Specifications </label>
                    <textarea name="specifications" rows="4"
                        
                        style="resize:vertical; font-family:monospace; font-size:.8rem;">{{ old('specifications', isset($product->specifications) ? json_encode($product->specifications, JSON_PRETTY_PRINT) : '') }}</textarea>
                    <p style="font-size:.72rem; color:var(--ink3); margin-top:.35rem;">Enter key-value pairs in JSON format</p>
                </div>
            </div>

            <div class="card" style="padding:1.75rem;">
                <p class="section-label" style="margin-bottom:1rem;">Product Images</p>
                <div id="image-preview-container" style="display:flex; flex-wrap:wrap; gap:.625rem; margin-bottom:1rem;">
                    @if(isset($product) && $product->images->count())
                        @foreach($product->images as $img)
                        <div class="preview-item-existing" style="position:relative;">
                            <img src="{{ Storage::url($img->image_path) }}"
                                 style="width:80px; height:80px; object-fit:cover; border-radius:8px; border:1px solid var(--border);">
                        </div>
                        @endforeach
                    @endif
                </div>
                <input type="file" id="product-images-input" name="images[]" multiple accept="image/*">
                <p style="font-size:.72rem; color:var(--ink3); margin-top:.35rem;">Hold Ctrl / Cmd to select multiple images</p>
            </div>
        </div>

        {{-- Sidebar --}}
        <div style="display:flex; flex-direction:column; gap:1.25rem;">
            <div class="card" style="padding:1.5rem; display:flex; flex-direction:column; gap:1.25rem;">
                <p class="section-label">Options</p>

                <div>
                    <label>Category</label>
                    <p style="font-size:.75rem; color:var(--ink3); margin:.35rem 0 .75rem;">Manage product categories</p>

                    {{-- Categories List --}}
                    @if($categories->count())
                    <div id="categories-list" style="display:flex; flex-direction:column; gap:.35rem; max-height:200px; overflow-y:auto; margin-bottom:1rem; padding:.5rem; background:#f9f9f9; border:1px solid var(--border); border-radius:6px;">
                        @foreach($categories as $category)
                        <div class="category-item" data-category-id="{{ $category->id }}" style="display:flex; align-items:center; justify-content:space-between; padding:.5rem; background:#fff; border:1px solid var(--border); border-radius:4px; font-size:.8rem;">
                            <span class="category-name" style="font-weight:500; color:var(--ink2);">{{ $category->name }}</span>
                            <div style="display:flex; align-items:center; gap:.35rem;">
                                <button type="button" class="edit-category-btn" data-category-id="{{ $category->id }}" data-category-name="{{ $category->name }}"
                                        style="background:none; border:none; color:var(--ink3); cursor:pointer; font-size:.9rem; padding:0; line-height:1;">
                                    ✎
                                </button>
                                <button type="button" class="delete-category-btn" data-category-id="{{ $category->id }}"
                                        style="background:none; border:none; color:#d32f2f; cursor:pointer; font-size:.9rem; padding:0; line-height:1;">
                                    ✕
                                </button>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div id="categories-list" style="display:flex; flex-direction:column; gap:.35rem; max-height:200px; overflow-y:auto; margin-bottom:1rem; padding:.5rem; background:#f9f9f9; border:1px solid var(--border); border-radius:6px; color:var(--ink3); font-size:.8rem;">
                        <p style="text-align:center; padding:.5rem; color:var(--ink3);">No categories yet</p>
                    </div>
                    @endif

                    {{-- Add New Category Input --}}
                    <input type="text" id="new-category-input" placeholder="Type category name and press Enter..."
                           style="width:100%; padding:.5rem .75rem; border:1px solid var(--border); border-radius:6px; font-size:.85rem; box-sizing:border-box;">
                    <p id="category-message" style="font-size:.72rem; color:var(--ink3); margin-top:.35rem;"></p>
                </div>

                <div>
                    <label>Assign Category to Product</label>
                    <select name="category_id" style="margin-top:.35rem; padding:.5rem .75rem; border:1px solid var(--border); border-radius:6px; font-size:.9rem; color:var(--ink2); background:#fff; cursor:pointer; appearance:none; background-image:url('data:image/svg+xml;utf-8,<svg xmlns=\"http://www.w3.org/2000/svg\" width=\"12\" height=\"8\" viewBox=\"0 0 12 8\"><path fill=\"%23404145\" d=\"M1 1l5 5 5-5\"/></svg>'); background-repeat:no-repeat; background-position:right .75rem center; padding-right:2.25rem;">
                        <option value="">— Select Category —</option>
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id ?? '') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <label style="display:flex; align-items:center; gap:.65rem; cursor:pointer; text-transform:none; letter-spacing:0; font-size:.85rem; font-weight:500; color:var(--ink2);">
                    <input type="checkbox" name="is_active" value="1"
                           {{ old('is_active', $product->is_active ?? true) ? 'checked' : '' }}
                           style="width:16px; height:16px; flex-shrink:0;">
                    Active / Visible
                </label>

                <button type="submit" class="btn-primary" style="width:100%; padding:.7rem;">
                    {{ isset($product) ? 'Update Product' : 'Create Product' }}
                </button>
            </div>

            <div class="card" style="padding:1.5rem; display:flex; flex-direction:column; gap:1rem;">
                <p class="section-label">PDF Brochure</p>
                @if(isset($product) && $product->brochure_path)
                <a href="{{ Storage::url($product->brochure_path) }}" target="_blank"
                   style="font-size:.8rem; color:var(--purple); font-weight:500;">
                    📄 View current brochure ↗
                </a>
                @endif
                <input type="file" name="brochure" accept=".pdf">
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const titleInput = document.querySelector('input[name="name"]');
        const slugInput = document.querySelector('input[name="slug"]');
        const newCategoryInput = document.getElementById('new-category-input');
        const categoryMessage = document.getElementById('category-message');
        const categorySelect = document.querySelector('select[name="category_id"]');

        if (titleInput && slugInput) {
            let hasManualSlug = (slugInput.value || '').trim().length > 0;

            const slugify = function (value) {
                return value
                    .toLowerCase()
                    .trim()
                    .replace(/\s+/g, '-')
                    .replace(/[^a-z0-9-]/g, '')
                    .replace(/-+/g, '-');
            };

            titleInput.addEventListener('input', function () {
                if (!hasManualSlug) {
                    slugInput.value = slugify(titleInput.value);
                }
            });

            slugInput.addEventListener('input', function () {
                hasManualSlug = (slugInput.value || '').trim().length > 0;
            });
        }

        // Add new category on Enter key
        if (newCategoryInput) {
            newCategoryInput.addEventListener('keydown', function (e) {
                if (e.key === 'Enter' || e.keyCode === 13) {
                    e.preventDefault();
                    const categoryName = this.value.trim();

                    if (!categoryName) {
                        showMessage('Please enter a category name', 'error');
                        return;
                    }

                    addCategory(categoryName);
                }
            });
        }

        // Function to add category via AJAX
        function addCategory(name) {
            fetch('{{ route("admin.products.category.store") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({ name: name })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    newCategoryInput.value = '';
                    showMessage('Category added successfully', 'success');
                    refreshCategoriesList();
                } else {
                    showMessage(data.message || 'Error creating category', 'error');
                }
            })
            .catch(error => {
                showMessage('Error: ' + error.message, 'error');
            });
        }

        // Function to edit category via AJAX
        function editCategory(categoryId, newName) {
            fetch('{{ route("admin.products.category.update", ":id") }}'.replace(':id', categoryId), {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({ name: newName })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showMessage('Category updated successfully', 'success');
                    refreshCategoriesList();
                } else {
                    showMessage(data.message || 'Error updating category', 'error');
                }
            })
            .catch(error => {
                showMessage('Error: ' + error.message, 'error');
            });
        }

        // Function to delete category via AJAX
        function deleteCategory(categoryId) {
            if (!confirm('Delete this category?')) return;

            fetch('{{ route("admin.products.category.destroy", ":id") }}'.replace(':id', categoryId), {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showMessage('Category deleted successfully', 'success');
                    refreshCategoriesList();
                } else {
                    showMessage(data.message || 'Error deleting category', 'error');
                }
            })
            .catch(error => {
                showMessage('Error: ' + error.message, 'error');
            });
        }

        // Function to refresh categories list
        function refreshCategoriesList() {
            fetch('{{ route("admin.products.categories.list") }}', {
                headers: { 'Accept': 'application/json' }
            })
            .then(response => response.json())
            .then(data => {
                if (data.categories) {
                    updateCategoriesUI(data.categories);
                }
            })
            .catch(error => console.error('Error refreshing categories:', error));
        }

        // Function to update categories UI
        function updateCategoriesUI(categories) {
            const list = document.getElementById('categories-list');
            list.innerHTML = '';

            if (categories.length === 0) {
                list.innerHTML = '<p style="text-align:center; padding:.5rem; color:var(--ink3); font-size:.8rem;">No categories yet</p>';
            } else {
                categories.forEach(cat => {
                    const div = document.createElement('div');
                    div.className = 'category-item';
                    div.dataset.categoryId = cat.id;
                    div.style.cssText = 'display:flex; align-items:center; justify-content:space-between; padding:.5rem; background:#fff; border:1px solid var(--border); border-radius:4px; font-size:.8rem;';

                    div.innerHTML = `
                        <span class="category-name" style="font-weight:500; color:var(--ink2);">${cat.name}</span>
                        <div style="display:flex; align-items:center; gap:.35rem;">
                            <button type="button" class="edit-category-btn" data-category-id="${cat.id}" data-category-name="${cat.name}"
                                    style="background:none; border:none; color:var(--ink3); cursor:pointer; font-size:.9rem; padding:0; line-height:1;">
                                ✎
                            </button>
                            <button type="button" class="delete-category-btn" data-category-id="${cat.id}"
                                    style="background:none; border:none; color:#d32f2f; cursor:pointer; font-size:.9rem; padding:0; line-height:1;">
                                ✕
                            </button>
                        </div>
                    `;
                    list.appendChild(div);
                });
            }

            // Reattach event listeners to new buttons
            attachCategoryEventListeners();
            updateCategorySelect(categories);
        }

        // Function to update category select
        function updateCategorySelect(categories) {
            const currentValue = categorySelect.value;
            categorySelect.innerHTML = '<option value="">— Select Category —</option>';

            categories.forEach(cat => {
                const option = document.createElement('option');
                option.value = cat.id;
                option.textContent = cat.name;
                categorySelect.appendChild(option);
            });

            categorySelect.value = currentValue;
        }

        // Function to show messages
        function showMessage(message, type) {
            categoryMessage.textContent = message;
            categoryMessage.style.color = type === 'success' ? '#10b981' : '#d32f2f';
            setTimeout(() => {
                categoryMessage.textContent = '';
            }, 3000);
        }

        // Attach event listeners to category buttons
        function attachCategoryEventListeners() {
            document.querySelectorAll('.edit-category-btn').forEach(btn => {
                btn.addEventListener('click', function () {
                    const categoryId = this.dataset.categoryId;
                    const categoryName = this.dataset.categoryName;
                    const newName = prompt('Edit category name:', categoryName);

                    if (newName && newName !== categoryName) {
                        editCategory(categoryId, newName);
                    }
                });
            });

            document.querySelectorAll('.delete-category-btn').forEach(btn => {
                btn.addEventListener('click', function () {
                    deleteCategory(this.dataset.categoryId);
                });
            });
        }

        // Initial attachment of event listeners
        attachCategoryEventListeners();

        // ── Image Preview Functionality ──────────────────
        const imagesInput = document.getElementById('product-images-input');
        const previewContainer = document.getElementById('image-preview-container');

        if (imagesInput && previewContainer) {
            imagesInput.addEventListener('change', function () {
                // Hide/Remove existing images since the backend replaces them
                previewContainer.querySelectorAll('.preview-item-existing').forEach(el => el.style.display = 'none');
                
                // Remove any previously added "new" previews
                previewContainer.querySelectorAll('.preview-item-new').forEach(el => el.remove());

                if (this.files && this.files.length > 0) {
                    Array.from(this.files).forEach(file => {
                        const reader = new FileReader();
                        reader.onload = function (e) {
                            const div = document.createElement('div');
                            div.className = 'preview-item-new';
                            div.style.cssText = 'position:relative; animation: fadeIn .3s ease;';
                            div.innerHTML = `
                                <img src="${e.target.result}" 
                                     style="width:80px; height:80px; object-fit:cover; border-radius:8px; border:1px solid var(--border);">
                            `;
                            previewContainer.appendChild(div);
                        }
                        reader.readAsDataURL(file);
                    });
                } else {
                    // If selection is cleared, show existing images again
                    previewContainer.querySelectorAll('.preview-item-existing').forEach(el => el.style.display = 'block');
                }
            });
        }
    });

    // Simple fadeIn animation
    const style = document.createElement('style');
    style.innerHTML = `@keyframes fadeIn { from { opacity: 0; transform: scale(0.9); } to { opacity: 1; transform: scale(1); } }`;
    document.head.appendChild(style);
</script>
@endpush
