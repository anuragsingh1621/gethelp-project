@extends('layouts.loginregisterLayout')

@section('content')
<div class="container position-sticky z-index-sticky top-0"></div>

<main class="main-content mt-0">
  <section>
    <div class="page-header min-vh-100">
      <div class="container">
        <div class="row">

          {{-- Left Card --}}
          <div class="col-xl-4 col-lg-5 col-md-7 d-flex flex-column mx-lg-0 mx-auto">
            <div class="card card-plain">

              <div class="card-header pb-0 text-start">
                <h4 class="font-weight-bolder">Set Password</h4>
                <p class="mb-0">Set your password to complete registration</p>
              </div>

              <div class="card-body">

                {{-- Global Errors --}}
                @if ($errors->any())
                  <div class="alert alert-danger text-sm">
                    <ul class="mb-0 ps-3">
                      @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                      @endforeach
                    </ul>
                  </div>
                @endif

                {{-- Status Message --}}
                @if (session('status'))
                  <div class="alert alert-success text-sm">
                    {{ session('status') }}
                  </div>
                @endif

                <form method="POST" action="{{ route('set-password.submit', $user->id) }}">
                  @csrf

                  {{-- Password --}}
                  <div class="mb-3">
                    <input
                      id="password"
                      type="password"
                      name="password"
                      class="form-control form-control-lg @error('password') is-invalid @enderror"
                      placeholder="Password"
                      required
                      autocomplete="new-password"
                    >
                    @error('password')
                      <div class="invalid-feedback d-block">
                        {{ $message }}
                      </div>
                    @enderror
                  </div>

                  {{-- Confirm Password --}}
                  <div class="mb-3">
                    <input
                      id="password_confirmation"
                      type="password"
                      name="password_confirmation"
                      class="form-control form-control-lg @error('password_confirmation') is-invalid @enderror"
                      placeholder="Confirm Password"
                      required
                    >
                    @error('password_confirmation')
                      <div class="invalid-feedback d-block">
                        {{ $message }}
                      </div>
                    @enderror
                  </div>

                  {{-- Submit --}}
                  <div class="text-center">
                    <button type="submit" class="btn btn-lg btn-primary w-100 mt-4 mb-0">
                      Set Password
                    </button>
                  </div>

                </form>
              </div>

            </div>
          </div>

          {{-- Right Side Image (Same as Login) --}}
          <div class="col-6 d-lg-flex d-none h-100 my-auto pe-0 position-absolute top-0 end-0 text-center justify-content-center flex-column">
            <div class="position-relative bg-gradient-primary h-100 m-3 px-7 border-radius-lg d-flex flex-column justify-content-center overflow-hidden"
                 style="background-image: url('https://raw.githubusercontent.com/creativetimofficial/public-assets/master/argon-dashboard-pro/assets/img/signin-ill.jpg'); background-size: cover;">
              <span class="mask bg-gradient-primary opacity-6"></span>
              <h4 class="mt-5 text-white font-weight-bolder position-relative">
                "Security starts with a strong password"
              </h4>
              <p class="text-white position-relative">
                Choose a strong password to keep your account protected.
              </p>
            </div>
          </div>

        </div>
      </div>
    </div>
  </section>
</main>
@endsection
