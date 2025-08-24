<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="/">Sharing is Caring</a>
        <div class="d-flex">
            <a href="/#blogs" class="nav-link">Blogs</a>

            @guest
                <a href="/register" class="nav-link">Register</a>
                <a href="/login" class="nav-link">Login</a>
            @else
                @can('admin')
                    <a href="/admin/blogs" class="nav-link">Dashboard</a>
                @endcan

                <div class="d-flex align-items-center">
                    <img src="{{ auth()->user()->avatar }}" width="30" height="30" class="rounded-circle"
                        alt="">
                    <a href="" class="nav-link">Welcome {{ auth()->user()->name }}</a>
                </div>
                <form action="/logout" method="POST">
                    @csrf
                    <button type="submit" class="nav-link btn btn-link">Logout
                    </button>
                </form>
            @endguest
            </form>

        </div>
    </div>
</nav>
