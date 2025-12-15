<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>TinyMCE Editor</title>
    <!-- Load local TinyMCE -->
    <script src="assets/tinymce/js/tinymce/tinymce.min.js"></script>
    <!-- Your website's CSS (optional, for font matching) -->
    <link rel="stylesheet" href="your-style.css">
</head>

<body>

    <textarea id="editor"></textarea>

    <script>
        tinymce.init({
            selector: '#editor',
            height: 300,
            menubar: false,
            plugins: 'link lists',
            toolbar: 'undo redo | blocks | bold italic | alignleft aligncenter alignright | fontsize | forecolor backcolor | link',
            block_formats: 'Paragraph=p; Heading 1=h1; Heading 2=h2; Heading 3=h3; Heading 4=h4; Heading 5=h5; Heading 6=h6',
            fontsize_formats: "10pt 12pt 14pt 16pt 18pt 24pt 36pt",
            branding: false,
            content_style: "body { font-family: inherit; font-size:14px }"
        });
    </script>

</body>

</html>