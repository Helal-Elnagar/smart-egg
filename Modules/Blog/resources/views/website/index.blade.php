<x-blog::layouts.master>
    <div class="container py-5">
        <h1 class="mb-4 text-center">{{ __('Latest Blogs') }}</h1>
        <div class="row g-4">
            @forelse($blogs as $blog)
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm blog-card">
                        <div class="overflow-hidden">
                            @if($blog->hasMedia('blogs'))
                                <img src="{{ $blog->getFirstMediaUrl('blogs', 'thumb') }}" 
                                     class="card-img-top blog-image" 
                                     alt="{{ $blog->title }}"
                                     loading="lazy">
                            @else
                                <div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="height: 200px;">
                                    <span>{{ __('No Image') }}</span>
                                </div>
                            @endif
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">
                                <a href="{{ route('blogs.show', $blog->id) }}" class="text-decoration-none text-dark stretched-link">
                                    {{ $blog->title }}
                                </a>
                            </h5>
                            <p class="card-text text-muted small">
                                {{ Str::limit(strip_tags($blog->description), 100) }}
                            </p>
                            <p class="card-text">
                                <small class="text-muted">{{ $blog->created_at->format('M d, Y') }}</small>
                            </p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center">
                    <p class="text-muted">{{ __('No blogs found.') }}</p>
                </div>
            @endforelse
        </div>

        <div class="mt-4 d-flex justify-content-center">
            {{ $blogs->links('pagination::bootstrap-5') }}
        </div>
    </div>

    <style>
        .blog-card {
            transition: transform 0.3s ease;
        }
        .blog-card:hover {
            transform: translateY(-5px);
        }
        .blog-image {
            transition: transform 0.3s ease;
            height: 200px;
            object-fit: cover;
            width: 100%;
        }
        .blog-card:hover .blog-image {
            transform: scale(1.05);
        }
    </style>
</x-blog::layouts.master>
