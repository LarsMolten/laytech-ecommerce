@extends('auth.auth-layout')

@section('title', 'Page de connexion')

@section('auth-card')

    <div class="card border-grey border-lighten-3 m-0">
        <div class="card-header border-0">
             <div class="card-title text-center">
                <img src="{{ asset('back_auth/app-assets/images/logo/logo-dark.png') }}" alt="branding logo">
            </div>
            <h6 class="card-subtitle line-on-side text-muted text-center font-small-3 pt-2"><span>Connection avec LayTech</span>
            </h6>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal form-simple" action="{{ route('login') }}" method="POST" novalidate>
                    @csrf
                    <fieldset class="form-group position-relative has-icon-left mb-0">
                        <input type="email" class="form-control" id="user-name" value="{{ old('email') }}" name="email" placeholder="Your Username" required>
                        <div class="form-control-position">
                            <i class="la la-user"></i>
                        </div>
                        @error('email')
                                <p class="text-red-500 mt-2">{{ $message }}</p>
                        @enderror
                    </fieldset>
                    <fieldset class="form-group position-relative has-icon-left">
                        <input type="password" class="form-control" id="user-password" name="password" placeholder="Enter Password"
                            required>
                        <div class="form-control-position">
                            <i class="la la-key"></i>
                        </div>
                        @error('password')
                                <p class="text-red-500 mt-2">{{ $message }}</p>
                        @enderror
                    </fieldset>
                    <div class="form-group row">
                        <div class="col-sm-6 col-12 text-center text-sm-left">
                            <fieldset>
                                <input type="checkbox" id="remember-me" class="chk-remember">
                                <label for="remember-me"> Se souvenir de moi</label>
                            </fieldset>
                        </div>
                        <div class="col-sm-6 col-12 text-center text-sm-right"><a href="{{ route('password.request') }}"
                                class="card-link">Mot de passe oublié?</a></div>
                    </div>
                    <button type="submit" class="btn btn-info btn-block"><i class="ft-unlock"></i> Se connecter</button>
                </form>
            </div>
        </div>
        <div class="card-footer">
            <div class="">
                <p class="float-xl-left text-center m-0"><a href="{{ route('password.request') }}" class="card-link">Reinitiliser le mot de passe</a></p>
                <p class="float-xl-right text-center m-0">Vous n'avez pas de compte? <a href="{{ route('register') }}"
                        class="card-link">S'inscrire</a></p>
            </div>
        </div>
    </div>

@endsection
