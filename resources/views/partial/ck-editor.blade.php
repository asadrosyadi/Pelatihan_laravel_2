<script src="https://cdn.ckeditor.com/ckeditor5/23.0.0/classic/ckeditor.js"></script>
<script>
       let editors = {};

    document.addEventListener("DOMContentLoaded", function() {
        const editorIds = [ 'ckeditor'];

        editorIds.forEach(id => {
            ClassicEditor
                // .create(document.querySelector(`#${id}`))
                .create(document.querySelector(`#${id}`), {
                    removePlugins: ['Image', 'ImageToolbar', 'ImageUpload', 'MediaEmbed']
                })
                .then(editor => {
                    editors[id] = editor;
                    editor.model.document.on('change:data', () => {
                        document.querySelector(`#${id}`).value = editor.getData();
                    });
                })
                .catch(error => {
                    console.error(`Error initializing CKEditor for #${id}:`, error);
                });
        });
    });
</script>