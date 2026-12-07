<div class="mb-3">
    <label for="name" class="form-label">Class name</label>
    <input type="text" id="name" name="name" value="{{ old('name', $bakingClass->name) }}"
           class="form-control @error('name') is-invalid @enderror">
    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="category" class="form-label">Category</label>
        <select id="category" name="category" class="form-select @error('category') is-invalid @enderror">
            <option value="">Choose a category</option>
            @foreach ($categories as $category)
                <option value="{{ $category }}" @selected(old('category', $bakingClass->category) === $category)>
                    {{ $category }}
                </option>
            @endforeach
        </select>
        @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label for="price" class="form-label">Price per seat (RM)</label>
        <input type="number" step="0.01" id="price" name="price" value="{{ old('price', $bakingClass->price) }}"
               class="form-control @error('price') is-invalid @enderror">
        @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mb-3">
    <label for="description" class="form-label">Description</label>
    <textarea id="description" name="description" rows="4"
              class="form-control @error('description') is-invalid @enderror">{{ old('description', $bakingClass->description) }}</textarea>
    @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="image" class="form-label">Class photo</label>
    @if ($bakingClass->image)
        <div class="mb-2">
            <img src="{{ $bakingClass->imageUrl() }}" alt="Current photo" class="rounded" width="160">
            <div class="form-text">Leave empty to keep the current photo.</div>
        </div>
    @endif
    <input type="file" id="image" name="image" accept="image/*"
           class="form-control @error('image') is-invalid @enderror">
    <div class="form-text">JPG, PNG or WEBP, max 2 MB.</div>
    @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="form-check mb-4">
    <input type="checkbox" id="is_new" name="is_new" value="1" class="form-check-input"
           @checked(old('is_new', $bakingClass->is_new))>
    <label for="is_new" class="form-check-label">Show "NEW" badge</label>
</div>