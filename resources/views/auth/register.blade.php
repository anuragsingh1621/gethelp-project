@extends('layouts.loginregisterLayout')

@section('content')
<main class="main-content mt-0">

  <div class="page-header align-items-start min-vh-50 pt-5 pb-11 m-3 border-radius-lg"
       style="background-image: url('https://raw.githubusercontent.com/creativetimofficial/public-assets/master/argon-dashboard-pro/assets/img/signup-cover.jpg'); background-position: top;">
    <span class="mask bg-gradient-dark opacity-6"></span>
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-5 text-center mx-auto">
          <h1 class="text-white mb-2 mt-5">Welcome!</h1>
          <p class="text-lead text-white">Use these awesome forms to create your account for free.</p>
        </div>
      </div>
    </div>
  </div>

  <div class="container">
    <div class="row mt-lg-n10 mt-md-n11 mt-n10 justify-content-center">
      <div class="col-xl-4 col-lg-5 col-md-7 mx-auto">
        <div class="card z-index-0">

          <div class="card-header text-center pt-4">
            <h5>Create Account</h5>
          </div>

          <div class="card-body">

            {{-- ✅ GLOBAL VALIDATION ERRORS --}}
            @if ($errors->any())
              <div class="alert alert-danger text-sm">
                <ul class="mb-0 ps-3">
                  @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                  @endforeach
                </ul>
              </div>
            @endif

            {{-- ✅ SUCCESS MESSAGE --}}
            @if (session('status'))
              <div class="alert alert-success text-sm">
                {{ session('status') }}
              </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
              @csrf

              {{-- Name --}}
              <div class="mb-3">
                <input
                  type="text"
                  name="name"
                  class="form-control @error('name') is-invalid @enderror"
                  placeholder="Name"
                  value="{{ old('name') }}"
                  required
                  autofocus
                >
                @error('name')
                  <div class="invalid-feedback d-block">
                    {{ $message }}
                  </div>
                @enderror
              </div>

              {{-- Email --}}
              <div class="mb-3">
                <input
                  type="email"
                  name="email"
                  class="form-control @error('email') is-invalid @enderror"
                  placeholder="Email"
                  value="{{ old('email') }}"
                  required
                >
                @error('email')
                  <div class="invalid-feedback d-block">
                    {{ $message }}
                  </div>
                @enderror
              </div>

              {{-- Password --}}
              <div class="mb-3">
                <input
                  type="password"
                  name="password"
                  class="form-control @error('password') is-invalid @enderror"
                  placeholder="Password"
                  required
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
                  type="password"
                  name="password_confirmation"
                  class="form-control"
                  placeholder="Confirm Password"
                  required
                >
              </div>

              {{-- Terms --}}
              <div class="form-check form-check-info text-start mb-3">
                <input
                  class="form-check-input @error('terms') is-invalid @enderror"
                  type="checkbox"
                  name="terms"
                  value="1"
                  id="termsCheck"
                  {{ old('terms') ? 'checked' : '' }}
                >
                <label class="form-check-label" for="termsCheck">
                  I agree to the
                  <a href="#" class="text-dark font-weight-bolder">
                    Terms and Conditions
                  </a>
                </label>
                @error('terms')
                  <div class="invalid-feedback d-block">
                    {{ $message }}
                  </div>
                @enderror
              </div>

              {{-- Submit --}}
              <div class="text-center">
                <button type="submit" class="btn bg-gradient-dark w-100 my-4 mb-2">
                  Sign up
                </button>
              </div>

              {{-- Login --}}
              <p class="text-sm mt-3 mb-0 text-center">
                Already have an account?
                <a href="{{ route('login') }}" class="text-dark font-weight-bolder">
                  Sign in
                </a>
              </p>

            </form>
          </div>

        </div>
      </div>
    </div>
  </div>
</main>
@endsection
