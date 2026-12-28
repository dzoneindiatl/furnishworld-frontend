@extends('front.layouts.app', ['page' => 'login'])
@section('content')
    <form action="{{ route('front-user.resetPasswordSave', $validate_string) }}" method="post" autocomplete="off">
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
                                    <li class="breadcrumb-item trail-end"><span itemprop="name">Reset Password</span></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="content-wrapper">
                <div class="container">
                    <div class="page-header text-center">
                        <h1 class="page-title">Reset Password</h1>
                    </div>
                    <div class="content-area">
                        <div class="col-lg-4 col-md-6 col-sm-10 mx-auto">
                            <div class="loginregister-area">
                                <div class="loginregister-header">
                                    <h3>Reset password</h3>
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
                                        <label>Create password <span class="required">*</span></label>
                                        <input type="password" name="new_password"
                                            class="form-control login"
                                            placeholder="Create a new password" />
                                    </div>
                                    <div class="form-group col-12">
                                        <label>Confirm Password <span class="required">*</span></label>
                                        <input type="password" name="new_password_confirmation"
                                            class="form-control login"
                                            placeholder="Re-enter your Password" />
                                    </div>
                                </div>
                                <div class="form-submit">
                                    <button type="submit" href="success-password.html" class="btn btn-primary w-100">
                                        Change password
                                    </button>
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