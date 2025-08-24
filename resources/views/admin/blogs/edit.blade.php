<x-admin-layout>
    <h3 class="my-3 text-center">Blog Edit Form</h3>

    <x-card-wrapper>
        <form action="/admin/blogs/{{ $blog->slug }}/update" method="POST" enctype="multipart/form-data">
            @method('PATCH')
            @csrf

            {{-- Title --}}
            <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input type="text" class="form-control" name="title" value="{{ old('title', $blog->title) }}" id="title">
                <x-error-message name="title" />
            </div>

            {{-- Slug --}}
            <div class="mb-3">
                <label for="slug" class="form-label">Slug</label>
                <input type="text" class="form-control" name="slug" value="{{ old('slug', $blog->slug) }}" id="slug">
                <x-error-message name="slug" />
            </div>

            {{-- Intro --}}
            <div class="mb-3">
                <label for="intro" class="form-label">Intro</label>
                <input type="text" class="form-control" name="intro" value="{{ old('intro', $blog->intro) }}" id="intro">
                <x-error-message name="intro" />
            </div>

            {{-- Body --}}
            <div class="mb-3">
                <label for="body" class="form-label">Body</label>
                <textarea name="body" id="body" cols="10" rows="5" class="form-control" id="editor">
                    {!! old('body', $blog->body) !!}
                </textarea>
                <x-error-message name="body" />
            </div>

            {{-- Thumbnail --}}
            <div class="mb-3">
                <label for="thumbnail" class="form-label">Thumbnail</label>
                <input type="file" class="form-control" name="thumbnail" id="thumbnail">
                
                {{-- Current thumbnail preview --}}
                @if($blog->thumbnail)
                    <div class="mt-2">
                        <p>Current Thumbnail:</p>
                        <img src="{{ asset('storage/' . $blog->thumbnail) }}" 
                             alt="Current Thumbnail" 
                             width="200" 
                             class="img-thumbnail">
                    </div>
                @endif
                
                {{-- New thumbnail preview --}}
                <img id="preview-thumbnail"
                     src=""
                     alt="New Thumbnail Preview"
                     width="200"
                     height="100"
                     class="mt-2 rounded"
                     style="display:none;">
            </div>

            {{-- Category --}}
            <div class="mb-3">
                <label for="category" class="form-label">Category</label>
                <select name="category_id" id="category" class="form-select">
                    @foreach ($categories as $category)
                        <option {{ old('category_id', $blog->category->id) == $category->id ? 'selected' : '' }}
                            value="{{ $category->id }}">
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                <x-error-message name="category_id" />
            </div>

            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </x-card-wrapper>

    {{-- JS for thumbnail preview --}}
    <script>
        const thumbnailInput = document.getElementById('thumbnail');
        const previewImg = document.getElementById('preview-thumbnail');

        thumbnailInput.addEventListener('change', function(event) {
            const file = event.target.files[0];
            if (file) {
                previewImg.src = URL.createObjectURL(file);
                previewImg.style.display = 'block';
            } else {
                previewImg.style.display = 'none';
            }
        });
    </script>

    @include('partials.ckeditor-scripts')
</x-admin-layout>