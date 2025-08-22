<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="/">Creative Coder</a>
        <div class="d-flex">
            <a href="/#blogs" class="nav-link">Blogs</a>

            @guest
                <a href="/register" class="nav-link">Register</a>
                <a href="/login" class="nav-link">Login</a>
            @else
            <div class="d-flex align-items-center">
                <img src="{{ auth()->user()->avatar }}" width="30" height="30" class="rounded-circle" alt="">
                <a href="" class="nav-link">Welcome {{ auth()->user()->name }}</a>
            </div>
                <form action="/logout" method="POST">
                    @csrf
                    <button type="submit" class="nav-link btn btn-link">Logout
                    </button>
                </form>
            @endguest


            </form>
            <a href="#subscribe" class="nav-link">Subscribe</a>
        </div>
    </div>
</nav>
