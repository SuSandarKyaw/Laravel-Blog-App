<x-layout>
    <!-- Single Blog Section -->
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="text-center mb-4">
                    <img src='{{ asset("storage/$blog->thumbnail") }}' class="img-fluid rounded-4 shadow-sm"
                        alt="{{ $blog->title }}"
                        style="max-height: 400px; object-fit: cover; width: 100%; max-width: 800px;">
                </div>
                <h1 class="fw-bold mb-3 text-center">{{ $blog->title }}</h1>

                <div class="d-flex flex-wrap justify-content-center align-items-center gap-3 mb-4 text-muted small">
                    <div class="d-flex align-items-center">
                        <img src="{{ $blog->author->avatar ?? 'https://via.placeholder.com/40' }}"
                            alt="{{ $blog->author->name }}" class="rounded-circle me-2" width="36" height="36">
                        <a href="/users/{{ $blog->author->username }}"
                            class="fw-semibold text-decoration-none text-dark">
                            {{ $blog->author->name }}
                        </a>
                    </div>

                    <div>
                        <i class="bi bi-clock me-1"></i> {{ $blog->created_at->diffForHumans() }}
                    </div>

                </div>
                <div class="d-flex flex-wrap justify-content-center align-items-center gap-3 mb-4">
                    <a href="/categories/{{ $blog->category->slug }}" class="badge bg-primary px-3 py-2">
                        {{ $blog->category->name }}
                    </a>
                </div>
                <div class="text-center mb-5">
                    <form action="/blogs/{{ $blog->slug }}/subscription" method="POST">
                        @csrf
                        @auth
                            @if (auth()->user()->isSubscribed($blog))
                                <button class="btn btn-danger px-4 py-2 rounded-pill shadow-sm">
                                    <i class="bi bi-bell-slash me-1"></i> Unsubscribe
                                </button>
                            @else
                                <button class="btn btn-warning text-dark px-4 py-2 rounded-pill shadow-sm">
                                    <i class="bi bi-bell me-1"></i> Subscribe
                                </button>
                            @endif
                        @endauth
                    </form>
                </div>

                {{-- Blog Body --}}
                <article class="lh-lg fs-5 text-secondary mb-5">
                    {!! $blog->body !!}
                </article>
            </div>
             <x-comment-form :blog="$blog" />
             @if ($blog->comments->count())
                    <x-comments-section :comments="$blog->comments()->latest()->paginate(3)" />
                @endif

                <x-blogs-you-may-like :randomBlogs="$randomBlogs" />
        </div>
    </div>
</x-layout>
