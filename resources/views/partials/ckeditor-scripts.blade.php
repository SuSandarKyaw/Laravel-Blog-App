@push('scripts')
<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
<script>
    ClassicEditor
        .create(document.querySelector('#body')) // your textarea id
        .catch(error => {
            console.error(error);
        });
</script>
@endpush
