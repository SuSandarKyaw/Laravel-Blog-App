<x-admin-layout>
    <h3 class="my-3 text-center">Blog create Form</h3>

    <x-card-wrapper>
        <form action="/admin/blogs/store" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input type="text" class="form-control" name="title" value="{{ old('title') }}" id="title">
                <x-error-message name="title" />
            </div>
            <div class="mb-3">
                <label for="slug" class="form-label">Slug</label>
                <input type="text" class="form-control" name="slug" value="{{ old('slug') }}" id="slug">
                <x-error-message name="slug" />
            </div>
            <div class="mb-3">
                <label for="intro" class="form-label">Intro</label>
                <input type="text" class="form-control" name="intro" value="{{ old('intro') }}" id="intro">
                <x-error-message name="intro" />
            </div>
            <div class="mb-3">
                <label for="body" class="form-label">Body</label>
                <textarea name="body" id="body" cols="10" rows="5" class="form-control" id="editor"></textarea>
                <x-error-message name="body" />
            </div>
            <div>
                <label for="thumbnail" class="form-label">Thumbnail</label>
                <input type="file" class="form-control" name="thumbnail" id="thumbnail">
                   <img id="preview-thumbnail" 
         src="" 
         alt="Thumbnail Preview" 
         class="mt-2 rounded" 
         width="200" 
         height="100" 
         style="display: none;">
                <x-error-message name="thumbnail" />
            </div>
            <div class="mb-3">
                <label for="category" class="form-label">Category</label>
                <select name="category_id" id="category" class="form-select">
                    @foreach ($categories as $category)
                        <option {{ old('category_id') == $category->id ? 'selected' : '' }} value="{{ $category->id }}">
                            {{ $category->name }}</option>
                    @endforeach
                </select>
                <x-error-message name="category_id" />
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </x-card-wrapper>
<script>
    const thumbnailInput = document.getElementById('thumbnail');
    const previewImg = document.getElementById('preview-thumbnail');

    thumbnailInput.addEventListener('change', function(event) {
        const [file] = event.target.files;
        if (file) {
            previewImg.src = URL.createObjectURL(file);
            previewImg.style.display = 'block'; // show image
        } else {
            previewImg.src = '';
            previewImg.style.display = 'none'; // hide image if no file
        }
    });
</script>
    @include('partials.ckeditor-scripts')
</x-admin-layout>
