@props(['blog'])
<section class="container">
    <div class="col-md-8 mx-auto">
        @auth
            <x-card-wrapper>
                <form action="/blogs/{{ $blog->slug }}/comments" method="POST">
                    @csrf
                    <div class="mb-3">
                        <textarea name="body" id="" class="form-control border-0" cols="10" rows="5" required
                            placeholder="Write a comment"></textarea>
                        <x-error-message name="body" />

                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                </form>
            </x-card-wrapper>
        @else
            <p class="text-center"> <a href="/login">Login</a> to participate in this discussion.</p>
        @endauth
    </div>
</section>
