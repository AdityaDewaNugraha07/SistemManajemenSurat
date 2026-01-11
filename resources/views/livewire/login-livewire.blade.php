@section('title')
    Login
@endsection

<div class="container-xl px-4">
    <div class="row justify-content-center">
        <div class="col-lg-5">
            <div class="card shadow-lg border-0 rounded-lg mt-10">
                <div class="card-header justify-content-center">
                    <h3 class="fw-light my-4 text-center">Silahkan Login</h3>
                </div>
                <div class="card-body">
                    <!-- Feedback Messages -->
                    @if ($loginError ?? false)
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ $loginError }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <!-- Login Form -->
                    <form wire:submit.prevent="authenticate">
                        <div class="mb-3">
                            <label class="large mb-1" for="username_system">Username</label>
                            <input class="form-control @error('username_system') is-invalid @enderror"
                                id="username_system" type="text" wire:model="username_system"
                                placeholder="Enter Your Username" autofocus required />
                            @error('username_system')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="large mb-1" for="password">Password</label>
                            <input class="form-control @error('password') is-invalid @enderror" id="password"
                                type="password" wire:model="password" placeholder="Enter your password" required />
                            @error('password')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="d-flex justify-content-center">
                            <button type="submit" class="btn btn-primary">Login</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
