@extends('layouts.main-layout')

@section('title')
    Dashboard
@endsection

@section('content')
    <div class="main-content position-relative max-height-vh-100 h-100">
        <nav class="navbar navbar-main navbar-expand-lg px-0 mx-4 shadow-none border-radius-xl " id="navbarBlur"
            data-scroll="false">
            <div class="container-fluid py-1 px-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
                        <li class="breadcrumb-item text-sm"><a class="opacity-5 text-white" href="#">Pages</a></li>
                        <li class="breadcrumb-item text-sm text-white active" aria-current="page">Dashboard</li>
                    </ol>
                    <h6 class="font-weight-bolder text-white mb-0">Dashboard</h6>
                </nav>
            </div>
        </nav>

        <div class="container-fluid py-4">
            <div class="row">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-body">
                            <form id="profileForm" method="POST" action="{{ route('dashboard.save.details') }}">
                                @csrf
                                <p class="text-uppercase text-sm">Personal Information</p>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="example-text-input" class="form-control-label">Name</label>
                                            <input class="form-control" type="text" name="name"
                                                value="{{ old('name', Auth::user()->name) }}" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="example-text-input" class="form-control-label">Email address</label>
                                            <input class="form-control" type="email" name="email"
                                                value="{{ old('email', Auth::user()->email) }}"readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="example-text-input" class="form-control-label">Phone</label>
                                            <input class="form-control" type="text" name="phone_number"
                                                value="{{ old('phone_number', Auth::user()->phone_number) }}"readonly>
                                        </div>
                                    </div>

                                </div>
                                <hr class="horizontal dark">
                                <p class="text-uppercase text-sm">Contact Information</p>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="example-text-input" class="form-control-label">Address</label>
                                            <input class="form-control" type="text" name="address"
                                                value="{{ old('address', Auth::user()->address) }}"readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="example-text-input" class="form-control-label">City</label>
                                            <input class="form-control" type="text" name="city"
                                                value="{{ old('city', Auth::user()->city) }}"readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="example-text-input" class="form-control-label">Country</label>
                                            <input class="form-control" type="text" name="country"
                                                value="{{ old('country', Auth::user()->country) }}"readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="example-text-input" class="form-control-label">Postal code</label>
                                            <input class="form-control" type="text" name="pincode"
                                                value="{{ old('pincode', Auth::user()->pincode) }}"readonly>
                                        </div>
                                    </div>
                                </div>
                                <hr class="horizontal dark">
                                <p class="text-uppercase text-sm">Vehicle Information</p>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="example-text-input" class="form-control-label">Registration
                                                No.</label>
                                            <input class="form-control" type="text" name="registration_no"
                                                value="{{ old('registration_no', Auth::user()->registration_no) }}"readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="example-text-input" class="form-control-label">Vehicle No.</label>
                                            <input class="form-control" type="text" name="vehicle_no"
                                                value="{{ old('vehicle_no', Auth::user()->vehicle_no) }}"readonly>
                                        </div>
                                    </div>
                                </div>
                                <hr class="horizontal dark">
                                <p class="text-uppercase text-sm">Helper'S Information</p>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="example-text-input" class="form-control-label">Helper's Phone
                                                Number</label>
                                            <input class="form-control" type="text" name="helper_phone"
                                                value="{{ old('helper_phone', Auth::user()->helper_phone) }}"readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="example-text-input" class="form-control-label">Helper's
                                                Email</label>
                                            <input class="form-control" type="email" name="helper_email"
                                                value="{{ old('helper_email', Auth::user()->helper_email) }}"readonly>
                                        </div>
                                    </div>
                                </div>
                                <hr class="horizontal dark">
                                <p class="text-uppercase text-sm">About me</p>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="example-text-input" class="form-control-label">About me</label>
                                            <input class="form-control" type="text"
                                                value="A beautiful Dashboard for Bootstrap 5. It is Free and Open Source.">
                                        </div>
                                    </div>
                                </div>
                                {{-- Buttons --}}
                                <button type="button" id="editBtn"
                                    class="w-full bg-blue-600 text-black py-2 rounded hover:bg-blue-700">
                                    Edit Details
                                </button>
                                <button type="submit" id="saveBtn"
                                    class="hidden w-full bg-green-600 text-black py-2 rounded hover:bg-green-700 mt-2">
                                    Save Details
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                {{-- right user profile card --}}
                <div class="col-md-4">
                    <div class="card card-profile">
                        <img src="{{ asset('assets/img/curved-images/white-curved.jpeg') }}" alt="Image placeholder"
                            class="card-img-top">
                        <div class="row justify-content-center">
                            <div class="col-4 col-lg-4 order-lg-2">
                                <div class="mt-n2 mt-lg-n6 mb-4 mb-lg-0">
                                    <h5>Your Emergency QR Code</h5>
                                    {!! QrCode::size(200)->generate(route('scan.form', auth()->user()->id)) !!}
                                    <p class="mt-2 text-sm">Scan this QR in case of emergency</p>
                                </div>
                            </div>
                        </div>
                        <div class="card-header text-center border-0 pt-0 pt-lg-2 pb-4 pb-lg-3">
                            <div class="d-flex justify-content-center">
                                <button id="downloadQr" class="btn btn-sm btn-dark float-right mb-0 d-none d-lg-block">Download QR</button>
                            </div>
                        </div>
                        <div class="card-body pt-0">
                            <h4>QR Instructions</h4>
                            <div class="text-left mt-4">
                                <div class="h6 font-weight-300">
                                    <ul>
                                        <li>
                                            Print it on your vehicle or save it on your phone.
                                        </li>
                                    </ul>
                                </div>
                                <div class="h6 font-weight-300">
                                    <ul>
                                        <li>
                                            A helper scans the QR using their phone's camera or a QR scanner app.
                                        </li>
                                    </ul>
                                </div>
                                <div class="h6 font-weight-300">
                                    <ul>
                                        <li>
                                            The QR will redirect them to a secure emergency form.
                                        </li>
                                    </ul>
                                </div>
                                <div class="h6 font-weight-300">
                                    <ul>
                                        <li>
                                            The helper fills in the form and uploads an image or video related to the emergency.
                                        </li>
                                    </ul>
                                </div>
                                <div class="h6 font-weight-300">
                                    <ul>
                                        <li>
                                            The uploaded file will be sent directly to your registered helper’s email along with an emergency alert message.
                                        </li>
                                    </ul>
                                </div>
                                <div class="h6 font-weight-300">
                                    <ul>
                                        <li>
                                            Use the Download QR button to keep a copy saved on your phone or print it for offline use.
                                        </li>
                                    </ul>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="fixed-plugin">
        <a class="fixed-plugin-button text-dark position-fixed px-3 py-2">
            <i class="fa fa-cog py-2"> </i>
        </a>
        <div class="card shadow-lg">
            <div class="card-header pb-0 pt-3 ">
                <div class="float-start">
                    <h5 class="mt-3 mb-0">GetHelp</h5>
                    <p>See our dashboard options.</p>
                </div>
                <div class="float-end mt-4">
                    <button class="btn btn-link text-dark p-0 fixed-plugin-close-button">
                        <i class="fa fa-close"></i>
                    </button>
                </div>
                <!-- End Toggle Button -->
            </div>
            <hr class="horizontal dark my-1">
            <div class="card-body pt-sm-3 pt-0 overflow-auto">
                <!-- Sidebar Backgrounds -->
                <div>
                    <h6 class="mb-0">Sidebar Colors</h6>
                </div>
                <a href="javascript:void(0)" class="switch-trigger background-color">
                    <div class="badge-colors my-2 text-start">
                        <span class="badge filter bg-gradient-primary active" data-color="primary"
                            onclick="sidebarColor(this)"></span>
                        <span class="badge filter bg-gradient-dark" data-color="dark"
                            onclick="sidebarColor(this)"></span>
                        <span class="badge filter bg-gradient-info" data-color="info"
                            onclick="sidebarColor(this)"></span>
                        <span class="badge filter bg-gradient-success" data-color="success"
                            onclick="sidebarColor(this)"></span>
                        <span class="badge filter bg-gradient-warning" data-color="warning"
                            onclick="sidebarColor(this)"></span>
                        <span class="badge filter bg-gradient-danger" data-color="danger"
                            onclick="sidebarColor(this)"></span>
                    </div>
                </a>
                <!-- Sidenav Type -->
                <div class="mt-3">
                    <h6 class="mb-0">Sidenav Type</h6>
                    <p class="text-sm">Choose between 2 different sidenav types.</p>
                </div>
                <div class="d-flex">
                    <button class="btn bg-gradient-primary w-100 px-3 mb-2 active me-2" data-class="bg-white"
                        onclick="sidebarType(this)">White</button>
                    <button class="btn bg-gradient-primary w-100 px-3 mb-2" data-class="bg-default"
                        onclick="sidebarType(this)">Dark</button>
                </div>
                <p class="text-sm d-xl-none d-block mt-2">You can change the sidenav type just on desktop view.</p>
                <!-- Navbar Fixed -->
                <hr class="horizontal dark my-sm-4">
                <div class="mt-2 mb-5 d-flex">
                    <h6 class="mb-0">Light / Dark</h6>
                    <div class="form-check form-switch ps-0 ms-auto my-auto">
                        <input class="form-check-input mt-1 ms-auto" type="checkbox" id="dark-version"
                            onclick="darkMode(this)">
                    </div>
                </div>
                <a class="btn btn-outline-dark w-100" href="#">View documentation</a>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const editBtn = document.getElementById("editBtn");
            const saveBtn = document.getElementById("saveBtn");
            const inputs = document.querySelectorAll("#profileForm input");

            // Make sure initial state is correct
            editBtn.style.display = "block";
            saveBtn.style.display = "none";

            // When edit button is clicked
            editBtn.addEventListener("click", function () {
                inputs.forEach(input => input.removeAttribute("readonly"));

                editBtn.style.display = "none";   // hide edit
                saveBtn.style.display = "block"; // show save
            });

            // When save button is clicked
            saveBtn.addEventListener("click", function () {
                inputs.forEach(input => input.setAttribute("readonly", true));

                saveBtn.style.display = "none";  // hide save
                editBtn.style.display = "block"; // show edit
            });
        });
        // Grab the QR <img> inside the div
        let qrImg = document.querySelector("svg") || document.querySelector("img");
        let downloadBtn = document.getElementById("downloadQr");

        downloadBtn.addEventListener("click", function() {
            let svgData = new XMLSerializer().serializeToString(qrImg);
            let svgBlob = new Blob([svgData], {type: "image/svg+xml;charset=utf-8"});
            let url = URL.createObjectURL(svgBlob);

            let link = document.createElement("a");
            link.href = url;
            link.download = "my-qr.svg";
            link.click();
        });
    </script>

@endsection
