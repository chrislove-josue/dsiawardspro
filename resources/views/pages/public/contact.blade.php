@extends('layouts.app')

@section('title', $title . ' · DSI Awards')

@section('content')
    @include('pages.public._hero', ['image' => 'images/dsi.jpg', 'imageAlt' => 'Contactez les DSI Awards'])
    <section class="public-content official-page">
        <div class="section-heading">
            <h2>Informations de Contact</h2>
            <p>{{ $intro }}</p>
        </div>
        <div class="contact-layout official-contact-layout">
            <aside class="public-card contact-info official-contact-info">
                <div class="contact-detail"><span class="contact-icon" aria-hidden="true">✉</span><div><strong>Email</strong><a href="mailto:dsiawards@dsiawards.bj">dsiawards@dsiawards.bj</a></div></div>
                <div class="contact-detail"><span class="contact-icon" aria-hidden="true">☎</span><div><strong>Téléphone</strong><a href="tel:+2290191475555">+229 01 91 47 55 55</a><a href="tel:+2290199200404">+229 01 99 20 04 04</a></div></div>
                <div class="contact-detail"><span class="contact-icon" aria-hidden="true">⌖</span><div><strong>Adresse</strong><span>Cotonou, Bénin</span></div></div>
            </aside>
            <div class="panel public-form-panel official-contact-form" id="message">
                <h2>Envoyez-nous un Message</h2>
                <p>Remplissez le formulaire ci-dessous et nous vous répondrons dans les plus brefs délais.</p>
                <form class="public-form" action="{{ route('public.contact.submit') }}" method="POST">
                    @csrf
                    <label>Nom complet<input name="name" value="{{ old('name') }}" required maxlength="150"></label>
                    <label>Email<input type="email" name="email" value="{{ old('email') }}" required></label>
                    <label class="field-wide">Objet<input name="subject" value="{{ old('subject') }}" required maxlength="180"></label>
                    <label class="field-wide">Message<textarea name="message" rows="6" required maxlength="5000">{{ old('message') }}</textarea></label>
                    <button class="button button-primary" type="submit">Envoyer le message</button>
                </form>
            </div>
        </div>
        @include('pages.public._errors')
    </section>
@endsection
