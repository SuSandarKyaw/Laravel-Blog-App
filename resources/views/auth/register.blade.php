<x-layout>
    <div class=" container">
        <div class="row">
            <div class="col-md-5 mx-auto">
                <h3 class="text-primary text-center">Register Form</h3>
                <div class="card p-3 my-3 shadow-md rounded-lg">
                    <form method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="exampleInputEmail1" class="form-label">Name</label>
                            <input type="text" class="form-control" name="name" value="{{ old('name') }}"
                                required id="exampleInputEmail1" aria-describedby="emailHelp">
                            <x-error-message name="name" />

                        </div>
                        <div class="mb-3">
                            <label for="exampleInputEmail1" class="form-label">Username</label>
                            <input type="text" class="form-control" name="username" value="{{ old('username') }}"
                                required id="exampleInputEmail1" aria-describedby="emailHelp">
                            <x-error-message name="username" />

                        </div>
                        <div class="mb-3">
                            <label for="exampleInputEmail1" class="form-label">Email address</label>
                            <input type="email" class="form-control" name="email" value="{{ old('email') }}"
                                required id="exampleInputEmail1" aria-describedby="emailHelp">
                            <x-error-message name="email" />

                        </div>
                        <div class="mb-3">
                            <label for="exampleInputPassword1" class="form-label">Password</label>
                            <input type="password" class="form-control" name="password" value="{{ old('password') }}"
                                required id="exampleInputPassword1">
                            <x-error-message name="password" />
                        </div>

                        <button type="submit" class="btn btn-primary">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-layout>
