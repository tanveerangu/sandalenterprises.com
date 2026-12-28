@csrf
<div class="row">
    <div class="col-md-6 mb-3">
        <label for="title" class="form-label">Title </label>
        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" id="title"
            placeholder="Title" value="{{ old('title', $gallery->title ?? '') }}">
        @error('title')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label for="category_id" class="form-label">Select Category</label>
        <select class="form-select" name="category_id" id="category_id">
            <option value="">No Category Selected</option>
            @foreach ($categories as $item)
                <option value="{{ $item->id }}"
                    {{ isset($gallery) && $gallery->category_id == $item->id ? 'selected' : '' }}>
                    {{ $item->title }}
                </option>
            @endforeach
        </select>
        @error('category_id')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-12 mb-3">
        <label for="content" class="form-label">Content </label>
        <textarea name="content" class="form-control" rows="6">{{ $gallery->content ?? '' }}</textarea>
        @error('content')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-12 mb-3">
        <label for="image_url" class="form-label">Images <span class="text-danger">*</span></label>
        <input type="file" name="image_url[]" class="form-control @error('image_url') is-invalid @enderror"
            id="image_url" placeholder="Images" multiple>

        @error('image_url')
            <div class="text-danger">{{ $message }}</div>
        @enderror

        <div class="mt-2" id="imagePreviewcontainer-fluid"></div>

        <!-- Preview Uploaded Images -->
        <div class="mt-2 d-flex flex-wrap">
            @if (isset($gallery) && $gallery->image_url)
                <div class="p-2">
                    <img src="{{ asset($gallery->image_url) }}" class="img-thumbnail m-1" width="100"
                        style="height: 200px;
    width: 100%;
    object-fit: contain;">
                </div>
            @endif
        </div>

    </div>
</div>
