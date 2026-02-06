@extends('layouts.loginregisterLayout', ['hideHeader' => true], ['hideFooter' => true])

@section('content')

<main class="main-content mt-0">
  <section>
    <div class="page-header min-vh-100">
      <div class="container">
        <div class="row">

          {{-- Left Card --}}
          <div class="col-xl-4 col-lg-5 col-md-7 d-flex flex-column mx-lg-0 mx-auto">
            <div class="card card-plain">

              <div class="card-header pb-0 text-start">
                <h4 class="font-weight-bolder">
                  Emergency Alert for {{ $user->name }}
                </h4>
                <p class="mb-0">
                  Please upload a photo or video to notify the helper.
                </p>
              </div>

              <div class="card-body">

                {{-- ✅ SUCCESS MESSAGE --}}
                @if (session('success'))
                  <div class="alert alert-success text-sm">
                    {{ session('success') }}
                  </div>
                @endif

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

                <form method="POST"
                      action="{{ route('scan.handleScan', $user->id) }}"
                      enctype="multipart/form-data">
                  @csrf

                  {{-- Upload --}}
                  <div class="mb-3">
                    <label class="form-control-label">
                      Upload Image / Video
                    </label>

                    <input
                      type="file"
                      name="media"
                      class="form-control @error('media') is-invalid @enderror"
                      accept="image/*,video/*"
                      required
                    >

                    @error('media')
                      <div class="invalid-feedback d-block">
                        {{ $message }}
                      </div>
                    @enderror
                  </div>

                  {{-- Submit --}}
                  <div class="text-center">
                    <button type="submit"
                            class="btn btn-lg btn-primary w-100 mt-4 mb-0">
                      Send Emergency Alert
                    </button>
                  </div>

                </form>
              </div>

            </div>
          </div>

          {{-- Right Side Image --}}
          <div class="col-6 d-lg-flex d-none h-100 my-auto pe-0 position-absolute top-0 end-0 text-center justify-content-center flex-column">
            <div class="position-relative bg-gradient-primary h-100 m-3 px-7 border-radius-lg d-flex flex-column justify-content-center overflow-hidden"
                 style="background-image: url('https://www.shutterstock.com/image-vector/car-crash-motorbike-accident-on-600nw-2326544929.jpg'); background-size: cover;">
              <span class="mask bg-gradient-primary opacity-6"></span>
              <h4 class="mt-5 text-white font-weight-bolder position-relative">
                "Emergency Response in Action"
              </h4>
              <p class="text-white position-relative">
                Upload a photo or video to notify your helper immediately.
                Quick action saves lives.
              </p>
            </div>
          </div>

        </div>
      </div>
    </div>
  </section>
</main>
@endsection
