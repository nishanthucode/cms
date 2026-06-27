@extends('admin.layouts.app')
@section('title', isset($project) ? 'Edit Project' : 'New Project')
@section('page-title', isset($project) ? 'Edit Project' : 'New Project')

@section('content')
<form method="POST" action="{{ isset($project) ? route('admin.projects.update', $project) : route('admin.projects.store') }}" enctype="multipart/form-data">
    @csrf @if(isset($project)) @method('PUT') @endif

    <div style="display:grid; grid-template-columns:1fr 300px; gap:1.25rem; align-items:start;">

        {{-- Main --}}
        <div style="display:flex; flex-direction:column; gap:1.25rem;">

            <div class="card" style="padding:1.75rem; display:flex; flex-direction:column; gap:1.25rem;">
                <p class="section-label">Project Details</p>

                <div>
                    <label>Project Title</label>
                    <input type="text" name="title" value="{{ old('title', $project->title ?? '') }}" >
                </div>

                <div>
                    <label style="display:flex; justify-content:space-between; align-items:center;">
                        Description
                        <span id="word-count-label" style="font-size:0.75rem; color:var(--ink3); font-weight:normal;">0/50 words</span>
                    </label>
                    <textarea name="description" id="project-description" rows="8" 
                        style="resize:vertical;" placeholder="Maximum 50 words allowed...">{{ old('description', $project->description ?? '') }}</textarea>
                    <p id="description-error" style="font-size:0.72rem; color:#d32f2f; margin-top:0.25rem; display:none;">Maximum 50 words reached.</p>
                </div>

                <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.25rem;">
                    <div>
                        <label>Location</label>
                        <input type="text" name="location" value="{{ old('location', $project->location ?? '') }}"
                               placeholder="City, Country">
                    </div>
                    <div>
                        <label>Completion Date</label>
                        <input type="date" name="completion_date"
                               value="{{ old('completion_date', isset($project->completion_date) ? $project->completion_date->format('Y-m-d') : '') }}">
                    </div>
                </div>
            </div>

            {{-- Images --}}
            <div class="card" style="padding:1.75rem;">
                <p class="section-label" style="margin-bottom:1rem;">Project Images</p>

                @if(isset($project) && $project->images->count())
                <div style="display:grid; grid-template-columns:repeat(4,1fr); gap:.75rem; margin-bottom:1.25rem;">
                    @foreach($project->images as $img)
                    <div style="position:relative; border-radius:8px; overflow:hidden; padding-top:75%;">
                        <img src="{{ Storage::url($img->image_path) }}"
                             style="position:absolute; inset:0; width:100%; height:100%; object-fit:cover;">
                        <button type="button" 
                                onclick="if(confirm('Delete image?')) { fetch('{{ route('admin.projects.images.destroy', $img->id) }}', {method:'DELETE', headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}'}}).then(()=>this.parentElement.remove()); }"
                                style="position:absolute; top:4px; right:4px; background:var(--red); color:#fff; border:none; border-radius:4px; width:24px; height:24px; display:flex; align-items:center; justify-content:center; cursor:pointer; font-size:.8rem;" title="Delete Image">
                            ✕
                        </button>
                    </div>
                    @endforeach
                </div>
                @endif

                <input type="file" name="images[]" multiple accept="image/*">
                <p style="font-size:.72rem; color:var(--ink3); margin-top:.35rem;">Image size (H x W): 400 x 220</p>
            </div>
        </div>

        {{-- Sidebar --}}
        <div class="card" style="padding:1.5rem; display:flex; flex-direction:column; gap:1.25rem;">
            <p class="section-label">Options</p>

            <div>
                <label>Category</label>
                <p style="font-size:.75rem; color:var(--ink3); margin:.35rem 0 .75rem;">Manage project categories</p>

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
                <div id="categories-list" style="display:flex; flex-direction:column; gap:.35rem; max-height:200px; overflow-y:auto; margin-bottom:1rem; padding:.5rem; background:#f9f9f9; border:1px solid var(--border); border-radius:6px;">
                    <p style="text-align:center; padding:.5rem; color:var(--ink3); font-size:.8rem;">No categories yet</p>
                </div>
                @endif

                {{-- Add New Category Input --}}
                <input type="text" id="new-category-input" placeholder="Type category name and press Enter..."
                       style="width:100%; padding:.5rem .75rem; border:1px solid var(--border); border-radius:6px; font-size:.85rem; box-sizing:border-box;">
                <p id="category-message" style="font-size:.72rem; color:var(--ink3); margin-top:.35rem;"></p>
            </div>

            <div>
                <label>Assign Category to Project</label>
                <select name="category_id" style="margin-top:.35rem; padding:.5rem .75rem; border:1px solid var(--border); border-radius:6px; font-size:.9rem; color:var(--ink2); background:#fff; cursor:pointer; appearance:none; background-image:url('data:image/svg+xml;utf-8,<svg xmlns=\"http://www.w3.org/2000/svg\" width=\"12\" height=\"8\" viewBox=\"0 0 12 8\"><path fill=\"%23404145\" d=\"M1 1l5 5 5-5\"/></svg>'); background-repeat:no-repeat; background-position:right .75rem center; padding-right:2.25rem;">
                    <option value="">— Select Category —</option>
                    @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ old('category_id', $project->category_id ?? '') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                    @endforeach
                </select>
            </div>

            <label style="display:flex; align-items:center; gap:.65rem; cursor:pointer; text-transform:none; letter-spacing:0; font-size:.85rem; font-weight:500; color:var(--ink2);">
                <input type="checkbox" name="is_active" value="1"
                       {{ old('is_active', $project->is_active ?? true) ? 'checked' : '' }}
                       style="width:16px; height:16px; flex-shrink:0;">
                Visible on site
            </label>

            <button type="submit" class="btn-primary" style="width:100%; padding:.7rem;">
                {{ isset($project) ? 'Update Project' : 'Create Project' }}
            </button>
            <a href="{{ route('admin.projects.index') }}" class="btn-ghost" style="width:100%; text-align:center; padding:.6rem;">
                Cancel
            </a>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const newCategoryInput = document.getElementById('new-category-input');
        const categoryMessage  = document.getElementById('category-message');
        const categorySelect   = document.querySelector('select[name="category_id"]');

        if (newCategoryInput) {
            newCategoryInput.addEventListener('keydown', function (e) {
                if (e.key === 'Enter' || e.keyCode === 13) {
                    e.preventDefault();
                    const name = this.value.trim();
                    if (!name) { showMessage('Please enter a category name', 'error'); return; }
                    addCategory(name);
                }
            });
        }

        function addCategory(name) {
            fetch('{{ route("admin.projects.category.store") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({ name })
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    newCategoryInput.value = '';
                    showMessage('Category added successfully', 'success');
                    refreshCategoriesList();
                } else {
                    showMessage(data.message || 'Error creating category', 'error');
                }
            })
            .catch(err => showMessage('Error: ' + err.message, 'error'));
        }

        function editCategory(id, newName) {
            fetch('{{ route("admin.projects.category.update", ":id") }}'.replace(':id', id), {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({ name: newName })
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) { showMessage('Category updated', 'success'); refreshCategoriesList(); }
                else showMessage(data.message || 'Error', 'error');
            })
            .catch(err => showMessage('Error: ' + err.message, 'error'));
        }

        function deleteCategory(id) {
            if (!confirm('Delete this category?')) return;
            fetch('{{ route("admin.projects.category.destroy", ":id") }}'.replace(':id', id), {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                }
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) { showMessage('Category deleted', 'success'); refreshCategoriesList(); }
                else showMessage(data.message || 'Error', 'error');
            })
            .catch(err => showMessage('Error: ' + err.message, 'error'));
        }

        function refreshCategoriesList() {
            fetch('{{ route("admin.projects.categories.list") }}', {
                headers: { 'Accept': 'application/json' }
            })
            .then(r => r.json())
            .then(data => { if (data.categories) updateCategoriesUI(data.categories); })
            .catch(err => console.error(err));
        }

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
                                    style="background:none; border:none; color:var(--ink3); cursor:pointer; font-size:.9rem; padding:0; line-height:1;">✎</button>
                            <button type="button" class="delete-category-btn" data-category-id="${cat.id}"
                                    style="background:none; border:none; color:#d32f2f; cursor:pointer; font-size:.9rem; padding:0; line-height:1;">✕</button>
                        </div>`;
                    list.appendChild(div);
                });
            }

            attachCategoryEventListeners();
            updateCategorySelect(categories);
        }

        function updateCategorySelect(categories) {
            const current = categorySelect.value;
            categorySelect.innerHTML = '<option value="">— Select Category —</option>';
            categories.forEach(cat => {
                const opt = document.createElement('option');
                opt.value = cat.id;
                opt.textContent = cat.name;
                categorySelect.appendChild(opt);
            });
            categorySelect.value = current;
        }

        function showMessage(msg, type) {
            categoryMessage.textContent = msg;
            categoryMessage.style.color = type === 'success' ? '#10b981' : '#d32f2f';
            setTimeout(() => { categoryMessage.textContent = ''; }, 3000);
        }

        function attachCategoryEventListeners() {
            document.querySelectorAll('.edit-category-btn').forEach(btn => {
                btn.addEventListener('click', function () {
                    const newName = prompt('Edit category name:', this.dataset.categoryName);
                    if (newName && newName !== this.dataset.categoryName) editCategory(this.dataset.categoryId, newName);
                });
            });
            document.querySelectorAll('.delete-category-btn').forEach(btn => {
                btn.addEventListener('click', function () { deleteCategory(this.dataset.categoryId); });
            });
        }

        attachCategoryEventListeners();

        /* --- Description Word Counter --- */
        const descriptionArea  = document.getElementById('project-description');
        const wordCountLabel   = document.getElementById('word-count-label');
        const descriptionError = document.getElementById('description-error');
        const MAX_WORDS = 50;

        function updateWordCount() {
            if (!descriptionArea) return;
            const text = descriptionArea.value.trim();
            const words = text ? text.split(/\s+/).length : 0;
            
            wordCountLabel.textContent = `${words}/${MAX_WORDS} words`;
            
            if (words > MAX_WORDS) {
                wordCountLabel.style.color = '#d32f2f';
                descriptionError.textContent = 'Suggestion: Keep it under 50 words for best card layout.';
                descriptionError.style.display = 'block';
            } else {
                wordCountLabel.style.color = 'var(--ink3)';
                descriptionError.style.display = 'none';
            }
        }

        if (descriptionArea) {
            descriptionArea.addEventListener('input', updateWordCount);
            updateWordCount();
        }
    });
</script>
@endpush
