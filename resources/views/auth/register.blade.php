@extends('layouts.commonlayout')
@section('title', 'Register')
@section('css')
<style>
/* ---------- Google Login Button ---------- */
.gsi-material-button {
  -moz-user-select: none;
  -webkit-user-select: none;
  -ms-user-select: none;
  -webkit-appearance: none;
  background-color: #131314;
  border: 1px solid #8e918f;
  border-radius: 20px;
  box-sizing: border-box;
  color: #e3e3e3;
  cursor: pointer;
  font-family: 'Roboto', arial, sans-serif;
  font-size: 14px;
  height: 40px;
  letter-spacing: 0.25px;
  outline: none;
  overflow: hidden;
  padding: 0 12px;
  position: relative;
  text-align: center;
  transition: background-color 0.218s, border-color 0.218s, box-shadow 0.218s;
  vertical-align: middle;
  white-space: nowrap;
  width: auto;
  max-width: 400px;
  min-width: min-content;
}

.gsi-material-button .gsi-material-button-icon {
  height: 20px;
  width: 20px;
  min-width: 20px;
  margin-right: 12px;
}

.gsi-material-button .gsi-material-button-content-wrapper {
  display: flex;
  align-items: center;
  flex-direction: row;
  flex-wrap: nowrap;
  height: 100%;
  justify-content: space-between;
  width: 100%;
  position: relative;
}

.gsi-material-button .gsi-material-button-contents {
  flex-grow: 1;
  font-weight: 500;
  overflow: hidden;
  text-overflow: ellipsis;
  color: #ffffff;
}

.gsi-material-button .gsi-material-button-state {
  transition: opacity 0.218s;
  opacity: 0;
  position: absolute;
  top: 0; left: 0; right: 0; bottom: 0;
}

.gsi-material-button:disabled {
  cursor: default;
  background-color: #13131461;
  border-color: #8e918f1f;
}

.gsi-material-button:disabled .gsi-material-button-state {
  background-color: #e3e3e31f;
}

.gsi-material-button:disabled .gsi-material-button-contents,
.gsi-material-button:disabled .gsi-material-button-icon {
  opacity: 38%;
}

.gsi-material-button:not(:disabled):hover {
  box-shadow: 0 1px 2px 0 rgba(60, 64, 67, .30), 0 1px 3px 1px rgba(60, 64, 67, .15);
}
.gsi-material-button:not(:disabled):hover .gsi-material-button-state {
  background-color: white;
  opacity: 8%;
}
.gsi-material-button:not(:disabled):active .gsi-material-button-state,
.gsi-material-button:not(:disabled):focus .gsi-material-button-state {
  background-color: white;
  opacity: 12%;
}


/* ---------- Facebook Login Button ---------- */
.button {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 12px;
  background-color: #1877f2;
  background-image: none;
  color: #ffffff;
  font-family: 'Roboto', arial, sans-serif;
  font-size: 14px;
  font-weight: 500;
  height: 40px;
  padding: 0 12px;
  border: 1px solid #1877f2;
  border-radius: 20px;
  cursor: pointer;
  box-shadow: 0 1px 2px 0 rgba(60, 64, 67, .30), 0 1px 3px 1px rgba(60, 64, 67, .15);
  transition: all 0.3s ease;
  min-width: min-content;
  max-width: 400px;
  text-align: center;
  white-space: nowrap;
}

.button svg {
  width: 20px;
  height: 20px;
  min-width: 20px;
}

.button:hover {
  background-color: #155fc9;
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
}
.login-form-card .login-form .gsi-material-button-contents{
    color: #fff;
}



</style>
@endsection
@section('content')
<section class="login-section">
    <div class="container">
        <div class="login-form-card">
            <h4>Create Account</h4>
            <form action="{{ route('register') }}" method="post" class="login-form">
                <!-- Email input -->
                @csrf



                <div class="form-outline mb-1">
                    <label class="form-label" for="name">Name</label>
                    <input value="{{ old('name') }}" type="text" name="name" id="name" class="form-control"
                        placeholder="UserName" />
                </div>
                @error('name')
                <span class="text-danger">{{ $message }}</span>
                @enderror
                <div class="form-outline mb-1">
                    <label class="form-label" for="email">Email Address</label>
                    <input value="{{ old('email') }}" type="email" name="email" id="email" class="form-control"
                        placeholder="Enter e-mail address" />
                </div>
                @error('email')
                <span class="text-danger">{{ $message }}</span>
                @enderror
                <div class="form-outline mb-1">
                    <label class="form-label" for="password">Password</label>
                    <input type="password" name="password" id="password" class="form-control"
                        placeholder="Enter password" />
                </div>
                @error('password')
                <span class="text-danger">{{ $message }}</span>
                @enderror
                <div class="form-outline mb-1">
                    <label class="form-label" for="password">Confirm Password</label>
                    <input type="password" name="password_confirmation" id="password" class="form-control"
                        placeholder="Enter password" />
                </div>
                @error('password_confirmation')
                <span class="text-danger">{{ $message }}</span>
                @enderror
                <button type="submit">SignUp</button>




                <div class="row my-3">
                    <div class="col-12 text-center">
                        <a href="{{ route('google.login') }}">
                                                        <button type="button" class="gsi-material-button">
                              <div class="gsi-material-button-state"></div>
                              <div class="gsi-material-button-content-wrapper">
                                <div class="gsi-material-button-icon">
                                  <svg version="1.1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48" xmlns:xlink="http://www.w3.org/1999/xlink" style="display: block;">
                                    <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"></path>
                                    <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"></path>
                                    <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"></path>
                                    <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"></path>
                                    <path fill="none" d="M0 0h48v48H0z"></path>
                                  </svg>
                                </div>
                                <span class="gsi-material-button-contents">Sign up with Google</span>
                                <span style="display: none;">Sign up with Google</span>
                              </div>
                            </button>
                        </a>
                    </div>
                    <div class="col-12 d-flex justify-content-center ">
                        <a href="{{ route('facebook.login') }}">
                            <button class="button" type="button">
                                <svg stroke="#ffffff" xml:space="preserve" viewBox="-143 145 512 512" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns="http://www.w3.org/2000/svg" id="Layer_1" version="1.1" fill="#ffffff"><g stroke-width="0" id="SVGRepo_bgCarrier"></g><g stroke-linejoin="round" stroke-linecap="round" id="SVGRepo_tracerCarrier"></g><g id="SVGRepo_iconCarrier"> <path d="M329,145h-432c-22.1,0-40,17.9-40,40v432c0,22.1,17.9,40,40,40h432c22.1,0,40-17.9,40-40V185C369,162.9,351.1,145,329,145z M169.5,357.6l-2.9,38.3h-39.3v133H77.7v-133H51.2v-38.3h26.5v-25.7c0-11.3,0.3-28.8,8.5-39.7c8.7-11.5,20.6-19.3,41.1-19.3 c33.4,0,47.4,4.8,47.4,4.8l-6.6,39.2c0,0-11-3.2-21.3-3.2c-10.3,0-19.5,3.7-19.5,14v29.9H169.5z"></path> </g></svg>
                                Sign up with Facebook
                            </button>
                        </a>
                    </div>
                </div>
                <div class="row align-items-center account">
                    <span class="text-center">Already have an account?</span>
                </div>

                <div class="text-center register-btn mt-2">
                    <a href="{{route('login')}}">Login Now</a>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection