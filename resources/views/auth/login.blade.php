

<x-guest-layout>
    

    <main class="auth-creative-wrapper">
        <div class="auth-creative-inner">
            <div class="creative-card-wrapper">

                <div class="card my-4 overflow-hidden" style="z-index: 1">

                    <div class="row flex-1 g-0">

                        {{-- Left Side --}}
                        <div class="col-lg-6 h-100 my-auto order-1 order-lg-0">

                            <div
                                class="wd-50 bg-white p-2 rounded-circle shadow-lg position-absolute translate-middle top-50 start-50 d-none d-lg-block">
                                <img src="{{ asset('assets/images/registerimage/pic1.jpeg')}}" alt=""
                                    class="img-fluid">
                            </div>

                            <div class="creative-card-body card-body p-sm-5">

                                <h2 class="fs-20 fw-bolder mb-4">Login</h2>

                                <h4 class="fs-13 fw-bold mb-2">
                                    Login to your account
                                </h4>

                                <p class="fs-12 fw-medium text-muted">
                                    Welcome back to <strong>Nelel</strong> web application.
                                </p>

                                {{-- Session Status --}}
                                <x-auth-session-status class="mb-4"
                                    :status="session('status')" />

                                <form method="POST"
                                    action="{{ route('login') }}"
                                    class="w-100 mt-4 pt-2">

                                    @csrf

                                    {{-- Email --}}
                                    <div class="mb-4">

                                        <input
                                            type="email"
                                            name="email"
                                            class="form-control"
                                            placeholder="Email Address"
                                            value="{{ old('email') }}"
                                            required
                                            autofocus
                                        >

                                        <x-input-error
                                            :messages="$errors->get('email')"
                                            class="mt-2" />
                                    </div>

                                    {{-- Role --}}
                                    <div class="mb-4">

                                        <select
                                            name="role"
                                            class="form-control"
                                            required
                                        >
                                            <option value="">Select Role</option>

                                            <option value="admin">Admin</option>

                                            <option value="teacher">Teacher</option>

                                            <option value="student">Student</option>

                                            <option value="parent">Parent</option>
                                        </select>

                                        <x-input-error
                                            :messages="$errors->get('role')"
                                            class="mt-2" />
                                    </div>

                                    {{-- Password --}}
                                    <div class="mb-3">

                                        <input
                                            type="password"
                                            name="password"
                                            class="form-control"
                                            placeholder="Password"
                                            required
                                        >

                                        <x-input-error
                                            :messages="$errors->get('password')"
                                            class="mt-2" />
                                    </div>

                                    {{-- Remember --}}
                                    <div
                                        class="d-flex align-items-center justify-content-between">

                                        <div>
                                            <div class="custom-control custom-checkbox">

                                                <input
                                                    type="checkbox"
                                                    class="custom-control-input"
                                                    id="rememberMe"
                                                    name="remember"
                                                >

                                                <label
                                                    class="custom-control-label c-pointer"
                                                    for="rememberMe">

                                                    Remember Me

                                                </label>
                                            </div>
                                        </div>

                                        <div>
                                            @if (Route::has('password.request'))
                                                <a href="{{ route('password.request') }}"
                                                    class="fs-11 text-primary">

                                                    Forgot Password?

                                                </a>
                                            @endif
                                        </div>
                                    </div>

                                    {{-- Submit --}}
                                    <div class="mt-5">

                                        <button type="submit"
                                            class="btn btn-lg btn-primary w-100">

                                            Login

                                        </button>
                                    </div>

                                </form>

                                {{-- Social Login --}}
                                <div class="w-100 mt-5 text-center mx-auto">

                                    <div class="mb-4 border-bottom position-relative">

                                        <span
                                            class="small py-1 px-3 text-uppercase text-muted bg-white position-absolute translate-middle">

                                            or

                                        </span>

                                    </div>

                                    <div
                                        class="d-flex align-items-center justify-content-center gap-2">

                                        <a href="javascript:void(0);"
                                            class="btn btn-light-brand flex-fill">

                                            <i class="feather-facebook"></i>

                                        </a>

                                        <a href="javascript:void(0);"
                                            class="btn btn-light-brand flex-fill">

                                            <i class="feather-twitter"></i>

                                        </a>

                                        <a href="javascript:void(0);"
                                            class="btn btn-light-brand flex-fill">

                                            <i class="feather-github"></i>

                                        </a>

                                    </div>

                                </div>

                                {{-- Register --}}
                                <div class="mt-5 text-muted">

                                    <span>Don't have an account?</span>

                                    <a href="{{ route('register') }}"
                                        class="fw-bold">

                                        Create an Account

                                    </a>

                                </div>

                            </div>

                        </div>

                        {{-- Right Side --}}
                        <div class="col-lg-6 bg-primary order-0 order-lg-1">

                            <div
                                class="h-100 d-flex align-items-center justify-content-center">

                                <img src="{{ asset('assets/images/registerimage/images.jpg') }}"
                                    alt=""
                                    class="img-fluid">

                            </div>

                        </div>

                    </div>

                </div>

            </div>
        </div>
    </main>

</x-guest-layout>