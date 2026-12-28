@extends('front.layouts.app', ['page' => 'login'])
@section('content')
    <form action="{{ route('front-user.sendPassword') }}" method="post" autocomplete="off">
        @csrf
        <section class="site-content">
            <div class="page-banner-section">
                <div class="page-banner">
                    <div class="container">
                        <div class="page-banner-wrap">
                            <div role="navigation" aria-label="Breadcrumbs" class="breadcrumbs">
                                <ul class="breadcrumb-items">
                                    <li class="breadcrumb-item trail-begin"><a href="{{ url('/') }}" rel="home"><span
                                                itemprop="name">Home</span></a></li>
                                    <li class="breadcrumb-item trail-end"><span itemprop="name">Forgot Password</span></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- page-banner-section -->
            <div class="content-wrapper">
                <div class="container">
                    <div class="page-header text-center">
                        <h1 class="page-title">Forgot Password</h1>
                    </div>
                    <div class="content-area">
                        <div class="col-lg-4 col-md-6 col-sm-10 mx-auto">
                            <div class="loginregister-area">
                                <div class="loginregister-header">
                                    <h3>Forgot password</h3>
                                    <p>Enter your register email and we’ll send a reset password link</p>
                                </div>
                                @if ($errors->any())
                                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                        <strong>Whoops!</strong> There were some problems with your input.
                                        <ul class="mt-2 mb-0">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"
                                            aria-label="Close"></button>
                                    </div>
                                @endif
                                @if (session('success'))
                                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                                        <strong>Success!</strong> {{ session('success') }}
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"
                                            aria-label="Close"></button>
                                    </div>
                                @endif

                                <div class="form-focus row login-form-inner">
                                    <div class="form-group col-12">
                                        <label class="label-focus" for="email">Email <span
                                                class="required">*</span></label>
                                        <input type="email" class="form-control" id="email" name="email"
                                            placeholder="" required>
                                    </div>
                                </div>
                                <div class="form-submit">
                                    <button type="submit" class="btn btn-primary w-100">Submit</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--content-area-->
                </div>
                <!--container-->
            </div>
            <!--content-wrapper-->
        </section>
    </form>
@endsection
