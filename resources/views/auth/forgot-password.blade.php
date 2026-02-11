@extends('auth.auth-layout')

@section('title', 'Page de reinitialisation du mot de passe')

@section('auth-card')

    <div class="card border-grey border-lighten-3 px-2 py-2 m-0">
        <div class="card-header border-0 pb-0">
            <div class="card-title text-center">
                <img src="{{ asset('back_auth/app-assets/images/logo/logo-dark.png') }}" alt="branding logo">
            </div>
            <h6 class="card-subtitle line-on-side text-muted text-center font-small-3 pt-2"><span>Entrer votre e-mail pour vous envoyer un lien.</span></h6>

           @if(session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
           @endif

        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('password.email') }}" method="POST" novalidate>
                    @csrf

                    <fieldset class="form-group position-relative has-icon-left">
                        <input type="email" class="form-control" id="user-email" name="email" placeholder="Votre adresse e-mail"
                            required>
                        <div class="form-control-position">
                            <i class="la la-envelope"></i>
                        </div>
                    </fieldset>
                    <button type="submit" class="btn btn-outline-info btn-lg btn-block"><i class="ft-unlock"></i> Reinitialiser le mot de passe</button>
                </form>
            </div>
        </div>
        <div class="card-footer border-0">
            <p class="float-sm-left text-center"><a href="{{ route('login') }}" class="card-link">Se connecter</a></p>
            <p class="float-sm-right text-center">vous n'avez pas encore un compte ? <a href="{{ route('register') }}" class="card-link">Créer un compte</a></p>
        </div>
    </div>

@endsection
