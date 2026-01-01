<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('FAQs') }}</title>
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; padding: 2rem; max-width: 800px; margin: 0 auto; line-height: 1.5; }
        .faq-item { margin-bottom: 1.5rem; border-bottom: 1px solid #eee; padding-bottom: 1rem; }
        .question { font-weight: bold; font-size: 1.2rem; color: #333; margin-bottom: 0.5rem; }
        .answer { color: #666; }
    </style>
</head>
<body>
    <h1>{{ __('Frequently Asked Questions') }}</h1>
    
    @forelse($faqs as $faq)
        <div class="faq-item">
            <div class="question">{{ $faq->getTranslation('question', app()->getLocale()) }}</div>
            <div class="answer">{!! $faq->getTranslation('answer', app()->getLocale()) !!}</div>
        </div>
    @empty
        <p>{{ __('No FAQs available.') }}</p>
    @endforelse
</body>
</html>
