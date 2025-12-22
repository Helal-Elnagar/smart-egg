<x-blog::layouts.master>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <nav aria-label="breadcrumb" class="mb-4">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('blogs.index') }}">{{ __('Blogs') }}</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ $blog->title }}</li>
                    </ol>
                </nav>

                <article class="blog-post">
                    <h1 class="mb-4">{{ $blog->title }}</h1>
                    
                    <div class="mb-4 text-muted">
                        <span><i class="bi bi-person"></i> {{ $blog->author?->name ?? __('Unknown') }}</span>
                        <span class="mx-2">|</span>
                        <span><i class="bi bi-calendar"></i> {{ $blog->created_at->format('M d, Y') }}</span>
                    </div>

                    @if($blog->hasMedia('blogs'))
                        <div class="mb-4 text-center">
                            <img src="{{ $blog->getFirstMediaUrl('blogs', 'large') }}" 
                                 class="img-fluid rounded shadow-sm zoomable-image" 
                                 alt="{{ $blog->title }}"
                                 loading="lazy"
                                 onclick="toggleZoom(this)">
                            <div class="text-muted small mt-2">{{ __('Click image to zoom') }}</div>
                        </div>
                    @endif

                    <div class="blog-content">
                        {!! $blog->description !!}
                    </div>
                </article>
            </div>
        </div>
    </div>

    <style>
        .zoomable-image {
            cursor: zoom-in;
            transition: transform 0.3s ease;
            max-height: 600px;
            object-fit: contain;
        }
        .zoomable-image.zoomed {
            transform: scale(1.5);
            cursor: zoom-out;
            z-index: 1000;
            position: relative;
            background: white;
            box-shadow: 0 0 20px rgba(0,0,0,0.2);
        }
    </style>

    <script>
        function toggleZoom(element) {
            element.classList.toggle('zoomed');
        }
    </script>
</x-blog::layouts.master>
