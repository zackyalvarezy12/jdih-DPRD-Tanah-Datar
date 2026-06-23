window.loadClassicEditor = async function () {
    if (window.ClassicEditor) {
        return window.ClassicEditor;
    }

    const module = await import('@ckeditor/ckeditor5-build-classic');
    const editor = module.default || module;
    window.ClassicEditor = editor;

    return editor;
};
