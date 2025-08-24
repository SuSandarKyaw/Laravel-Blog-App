@props(['blog'])
<div class="card shadow-lg border-0 rounded-3 overflow-hidden h-100 transition" style="cursor: pointer;">
    {{-- Thumbnail --}}
    <div class="position-relative">
        <img src='{{ $blog->thumbnail ? asset("storage/$blog->thumbnail") : 'https://i.pinimg.com/736x/f4/c7/91/f4c791d0e8fe55f3d11433cc8a59361c.jpg' }}'
            class="card-img-top" alt="{{ $blog->title }}" style="height: 220px; object-fit: cover;">
        <span class="badge bg-secondary position-absolute top-0 end-0 m-2 px-3 py-2 rounded-pill">
            {{ $blog->category->name }}
        </span>
    </div>
    {{-- Body --}}
    <div class="card-body d-flex flex-column">
        <h5 class="card-title fw-bold mb-2 text-truncate">{{ $blog->title }}</h5>

        <p class="text-muted small mb-2">
            <img src="{{ $blog->author->avatar }}" width="20" height="20" class="rounded-circle" alt="">
            <a href="/?username={{ $blog->author->username }}" class="fw-semibold text-decoration-none">
                {{ $blog->author->name }}
            </a>
            · {{ $blog->created_at->diffForHumans() }}
        </p>

        <p class="card-text text-secondary mb-3" style="max-height: 3.5rem; overflow: hidden; text-overflow: ellipsis;">
            {{ $blog->intro }}
        </p>

        <div class="mt-auto">
            <a href="/blogs/{{ $blog->slug }}" class="btn btn-outline-primary w-100 rounded-pill">
                Read More
            </a>
        </div>
    </div>
</div>
