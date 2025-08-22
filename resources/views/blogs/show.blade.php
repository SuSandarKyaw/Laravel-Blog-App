<x-layout>
    <!-- single blog section -->
    <div class="container">
        <div class="row">
            <div class="col-md-6 mx-auto text-center">
                <img src="https://creativecoder.s3.ap-southeast-1.amazonaws.com/blogs/GOLwpsybfhxH0DW8O6tRvpm4jCR6MZvDtGOFgjq0.jpg"
                    class="card-img-top" alt="..." />
                <h3 class="my-3">{{ $blog->title }}</h3>


                <div>
                    <div>Author - <a href="/users/{{ $blog->author->username }}">{{ $blog->author->name }}</a></div>
                    <div>
                        <a href="/categories/{{ $blog->category->slug }}"> <span
                                class="badge bg-primary">{{ $blog->category->name }}</span> </a>
                    </div>
                    <div class="text-secondary">{{ $blog->created_at->diffForHumans() }}</div>
                </div>
                <div class="mt-3">
                    <form action="/blogs/{{ $blog->slug }}/subscription" method="POST">
                        @csrf
                        @auth
                            @if (auth()->user()->isSubscribed($blog))
                                <button class="btn btn-danger text-white">Unsubscribe</button>
                            @else
                                <button class="btn btn-warning text-secondary">Subscribe</button>
                            @endif
                        @endauth
                    </form>
                </div>
                <p class="lh-md mt-3">
                    {{ $blog->body }}
                </p>
            </div>
        </div>
    </div>
    <x-comment-form :blog="$blog" />
    @if ($blog->comments->count())
        <x-comments-section :comments="$blog->comments()->latest()->paginate(3)" />
    @endif
    <x-blogs-you-may-like :randomBlogs="$randomBlogs" />
</x-layout>
