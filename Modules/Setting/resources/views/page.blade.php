<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; padding: 2rem; max-width: 800px; margin: 0 auto; line-height: 1.5; }
        .content { color: #333; }
        h1 { margin-bottom: 2rem; }
    </style>
</head>
<body>
    <h1>{{ $title }}</h1>
    
    <div class="content">
        {!! $content !!}
    </div>
</body>
</html>