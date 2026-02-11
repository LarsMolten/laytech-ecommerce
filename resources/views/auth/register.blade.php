@extends('auth.auth-layout')

@section('title', "Page d'inscription")

@section('auth-card')

    <div class="card border-grey border-lighten-3 px-2 py-2 m-0">
        <div class="card-header border-0">
             <div class="card-title text-center">
                <img src="{{ asset('back_auth/app-assets/images/logo/logo-dark.png') }}" alt="branding logo">
            </div>
            <h6 class="card-subtitle line-on-side text-muted text-center font-small-3 pt-2"><span>Créer un compte</span>
            </h6>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal form-simple" action="{{ route('register') }}" method="POST" novalidate>
                    @csrf
                    <fieldset class="form-group position-relative has-icon-left mb-1">
                        <input type="text" class="form-control form-control-lg input-lg" value="{{ old('name') }}" id="user-name" name="name"
                            placeholder="Nom d'utilisateur">
                            <div class="form-control-position">
                                <i class="la la-user"></i>
                            </div>
                            @error('name')
                                <p class="text-red-500 mt-2">{{ $message }}</p>
                            @enderror
                    </fieldset>
                    <fieldset class="form-group position-relative has-icon-left mb-1">
                        <input type="email" class="form-control form-control-lg input-lg" value="{{ old('email') }}" id="user-email" name="email"
                            placeholder="Adresse e-mail" required>
                            <div class="form-control-position">
                                <i class="la la-envelope"></i>
                            </div>
                            @error('email')
                               <p class="text-red-500 mt-2">{{ $message }}</p>
                            @enderror
                    </fieldset>
                    <fieldset class="form-group position-relative has-icon-left">
                        <input type="password" class="form-control form-control-lg input-lg" value="{{ old('password') }}" id="user-password" name="password"
                            placeholder="Mot de passe" required>
                            <div class="form-control-position">
                                <i class="la la-key"></i>
                            </div>
                            @error('password')
                                <p class="text-red-500 mt-2">{{ $message }}</p>
                            @enderror
                    </fieldset>
                    <fieldset class="form-group position-relative has-icon-left">
                        <input type="password" class="form-control form-control-lg input-lg" value="{{ old('password_confirmation') }}" id="user-password-confirmation" name="password_confirmation"
                            placeholder="Confirmer le mot de passe" required>
                            <div class="form-control-position">
                                <i class="la la-key"></i>
                            </div>
                            @error('password_confirmation')
                                <p class="text-red-500 mt-2">{{ $message }}</p>
                            @enderror
                    </fieldset>
                    <button type="submit" class="btn btn-info btn-lg btn-block"><i class="ft-unlock"></i> S'inscrire</button>
                </form>
            </div>
            <p class="text-center">Vous avez déjà un compte? <a href="{{ route('login') }}" class="card-link">Se connecter</a></p>
        </div>
    </div>

@endsection
