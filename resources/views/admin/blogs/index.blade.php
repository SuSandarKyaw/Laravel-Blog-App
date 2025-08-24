<x-admin-layout>
    <h3 class="text-center mt-3">Dashboard</h3>
    <x-card-wrapper>
        @if ($blogs->count() === 0)
            <h5 class="text-center text-warning">No blogs found!</h5>
        @else
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">Title</th>
                        <th scope="col">intro</th>
                        <th scope="col" colspan="2">Action</th>
                    </tr>
                </thead>
                <tbody>

                    @foreach ($blogs as $blog)
                        <tr>
                            <td>
                                <a href="/blogs/{{ $blog->slug }}">{{ $blog->title }}</a>
                            </td>
                            <td>{{ $blog->intro }}</td>
                            <td class="d-flex gap-2">
                                <a href="/admin/blogs/{{ $blog->slug }}/edit" class="btn btn-warning">Edit</a>
                           
                                <form action="/admin/blogs/{{ $blog->slug }}/delete" method="POST"
                                    onsubmit="return confirm('Are you sure to delete this blog?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach

                </tbody>
            </table>
            {{ $blogs->links() }}

        @endif

    </x-card-wrapper>
</x-admin-layout>
