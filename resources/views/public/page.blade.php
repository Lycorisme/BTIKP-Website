<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $page->title }} - BTIKP Kalsel</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="font-sans antialiased">

    <div class="container mx-auto p-8">
        <h1 class="text-4xl font-bold mb-6">{{ $page->title }}</h1>
        <div class="prose lg:prose-xl max-w-full">
            {!! $page->content !!}
        </div>
    </div>

</body>
</html>