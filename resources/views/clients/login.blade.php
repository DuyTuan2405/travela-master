@include('clients.blocks.header')

<style>
.login-template .signin-content,
.login-template .signup-content {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: center;
    gap: 2rem;
}

.login-template .signin-image,
.login-template .signin-form,
.login-template .signup-image,
.login-template .signup-form {
    flex: 1 1 420px;
    max-width: 520px;
}

.login-template .signin-image figure,
.login-template .signup-image figure {
    margin: 0;
    display: flex;
    justify-content: center;
}

.login-template .signin-image img,
.login-template .signup-image img {
    width: 100%;
    height: auto;
    display: block;
    border-radius: 18px;
    object-fit: cover;
}

.login-template .signin-form,
.login-template .signup-form {
    padding: 0 1rem;
}

.login-template .signin-form .form-group input,
.login-template .signup-form .form-group input {
    width: 100%;
    min-width: 0;
}

.login-template .social-login {
    width: 100%;
    justify-content: center;
}

.login-template .form-button {
    width: 100%;
    text-align: center;
}

.login-template .form-title {
    margin-bottom: 1.5rem;
}

@media (max-width: 768px) {
    .login-template .signin-content,
    .login-template .signup-content {
        flex-direction: column;
        padding: 1.5rem 0 2rem;
    }

    .login-template .signin-image,
    .login-template .signin-form,
    .login-template .signup-image,
    .login-template .signup-form {
        width: 100%;
        max-width: 100%;
        margin: 0;
    }

    .login-template .signin-image {
        order: 2;
        margin-top: 1.5rem;
    }

    .login-template .signin-form {
        order: 1;
        padding: 0 1rem;
    }

    .login-template .form-title {
        text-align: center;
    }

    .login-template .social-login {
        margin-top: 1rem;
    }
}

@media (max-width: 480px) {
    .login-template .signin-content,
    .login-template .signup-content {
        gap: 1rem;
    }

    .login-template .form-button .form-submit {
        width: 100%;
    }
}
</style>

<div class="login-template">
    <div class="main">
        <!-- Sign in  Form -->
        <section class="sign-in show">
            <div class="container">
                <div class="signin-content">
                    <div class="signin-image">
                        <figure><img src="{{ asset('clients/assets/images/login/signin-image.jpg') }}"
                                alt="sing up image"></figure>
                        <a href="javascript:void(0)" class="signup-image-link" id="sign-up">Tạo tài khoản</a>
                    </div>

                    <div class="signin-form">
                        <h2 class="form-title">Đăng nhập</h2>
                        @if(session('message'))
                            <div class="alert alert-success">
                                {{ session('message') }}
                            </div>
                        @endif
                        @if(session('error'))
                            <div class="alert alert-danger">
                                {{ session('error') }}
                            </div>
                        @endif
                        <form action="{{ route('user-login') }}" method="POST" class="login-form" id="login-form">
                            <div class="form-group">
                                <label for="username_login"><i class="zmdi zmdi-account material-icons-name"></i></label>
                                <input type="text" name="username_login" id="username_login" placeholder="Tên đăng nhập" required/>
                            </div>
                            <div class="invalid-feedback" style="margin-top:-15px" id="validate_username"></div>
                            @csrf
                            <div class="form-group">
                                <label for="password_login"><i class="zmdi zmdi-lock"></i></label>
                                <input type="password" name="password_login" id="password_login" placeholder="Mật khẩu" required/>
                            </div>
                            <div class="invalid-feedback" style="margin-top:-15px" id="validate_password"></div>
                            <div class="form-group form-button">
                                <input type="submit" name="signin" id="signin" class="form-submit"
                                    value="Đăng nhập" />
                            </div>
                        </form>
                        <div class="social-login">
                            <span class="social-label">Hoặc đăng nhập bằng</span>
                            <ul class="socials">
                                <li><a href="#"><i class="display-flex-center zmdi zmdi-facebook"></i></a></li>
                                <li><a href="{{ route('login-google') }}"><i class="display-flex-center zmdi zmdi-google"></i></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Sign up form -->
        <section class="signup">
            <div class="container">
                <div class="signup-content">
                    <div class="signup-form">
                        <h2 class="form-title">Đăng ký</h2>
                        <div class="loader"></div>
                        <form action="{{ route('register') }}" method="POST" class="register-form" id="register-form">
                            <div class="form-group">
                                <label for="username_register"><i class="zmdi zmdi-account material-icons-name"></i></label>
                                <input type="text" name="username_register" id="username_register" placeholder="Tên tài khoản" required/>
                            </div>
                            <div class="invalid-feedback" style="margin-top:-15px" id="validate_username_regis"></div>
                            @csrf
                            <div class="form-group">
                                <label for="email_register"><i class="zmdi zmdi-email"></i></label>
                                <input type="email" name="email_register" id="email_register" placeholder="Email" required/>
                            </div>
                            <div class="invalid-feedback" style="margin-top:-15px" id="validate_email_regis"></div>
                            <div class="form-group">
                                <label for="password_register"><i class="zmdi zmdi-lock"></i></label>
                                <input type="password" name="password_register" id="password_register" placeholder="Mật khẩu" required/>
                            </div>
                            <div class="invalid-feedback" style="margin-top:-15px" id="validate_password_regis"></div>
                            <div class="form-group">
                                <label for="re-pass"><i class="zmdi zmdi-lock-outline"></i></label>
                                <input type="password" name="re_pass" id="re_pass" placeholder="Nhập lại mật khẩu" required/>
                            </div>
                            <div class="invalid-feedback" style="margin-top:-15px" id="validate_repass"></div>
                            <div class="form-group form-button">
                                <input type="submit" name="signup" id="signup" class="form-submit"
                                    value="Đăng ký" />
                            </div>
                        </form>
                    </div>
                    <div class="signup-image">
                        <figure><img src="{{ asset('clients/assets/images/login/signup-image.jpg') }}"
                                alt="sing up image"></figure>
                        <a href="javascript:void(0)" class="signup-image-link" id="sign-in">Tôi đã có tài khoản rồi</a>
                    </div>
                </div>
            </div>
        </section>

    </div>
</div>
@include('clients.blocks.footer')
