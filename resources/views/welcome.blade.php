@extends('layouts.app')

@section('title', 'BarkTrace | Every Dog Deserves a Home')
@section('main-class', 'container-fluid p-0')

@push('styles')
<style>
    .welcome-page {
        --welcome-ink: #15362f;
        --welcome-green: #87c6a5;
        --welcome-lime: #d3f27a;
        color: var(--welcome-ink);
        overflow: hidden;
    }

    .welcome-hero {
        position: relative;
        overflow: hidden;
        background:
            radial-gradient(ellipse at 82% 18%, rgba(135, 198, 165, .22), transparent 31rem),
            linear-gradient(125deg, #102d28 0%, #17443a 54%, #23614d 100%);
        color: #fff;
    }

    .welcome-hero::after {
        position: absolute;
        inset: auto -8rem -17rem auto;
        width: 35rem;
        height: 35rem;
        border: 1px solid rgba(255, 255, 255, .12);
        border-radius: 50%;
        content: "";
        pointer-events: none;
    }

    .welcome-hero-inner {
        position: relative;
        z-index: 1;
        padding-top: clamp(4rem, 8vw, 7rem);
        padding-bottom: clamp(4rem, 8vw, 7rem);
    }

    .welcome-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: .6rem;
        padding: .55rem .85rem;
        border: 1px solid rgba(211, 242, 122, .34);
        border-radius: 999px;
        background: rgba(211, 242, 122, .08);
        color: var(--welcome-lime);
        font-size: .76rem;
        font-weight: 700;
        letter-spacing: .13em;
        text-transform: uppercase;
    }

    .welcome-eyebrow i {
        font-size: .85rem;
    }

    .welcome-title {
        max-width: 760px;
        margin: 1.5rem 0;
        font-size: clamp(3rem, 6.3vw, 5.7rem);
        font-weight: 750;
        letter-spacing: -.065em;
        line-height: .99;
    }

    .welcome-title span {
        color: var(--welcome-lime);
    }

    .welcome-copy {
        max-width: 590px;
        color: rgba(255, 255, 255, .76);
        font-size: clamp(1.05rem, 1.5vw, 1.25rem);
        line-height: 1.75;
    }

    .welcome-primary {
        border: 0;
        background: var(--welcome-lime);
        color: #18352d;
        font-weight: 700;
    }

    .welcome-primary:hover,
    .welcome-primary:focus {
        background: #e2ffa0;
        color: #18352d;
        transform: translateY(-2px);
    }

    .welcome-secondary {
        border-color: rgba(255, 255, 255, .42);
        color: #fff;
    }

    .welcome-secondary:hover,
    .welcome-secondary:focus {
        border-color: #fff;
        background: rgba(255, 255, 255, .1);
        color: #fff;
    }

    .welcome-proof {
        display: flex;
        align-items: center;
        gap: .85rem;
        margin-top: 2rem;
        color: rgba(255, 255, 255, .72);
        font-size: .9rem;
    }

    .welcome-proof-icon {
        display: grid;
        width: 2.6rem;
        height: 2.6rem;
        place-items: center;
        border: 1px solid rgba(255, 255, 255, .2);
        border-radius: 50%;
        background: rgba(255, 255, 255, .08);
        color: var(--welcome-lime);
    }

    .welcome-showcase {
        position: relative;
        max-width: 460px;
        margin: 0 auto;
        padding: 1rem;
        border: 1px solid rgba(255, 255, 255, .24);
        border-radius: 2rem;
        background: rgba(255, 255, 255, .09);
        box-shadow: 0 2rem 5rem rgba(0, 0, 0, .22);
        backdrop-filter: blur(12px);
        transform: rotate(2deg);
    }

    .welcome-dog-art {
        position: relative;
        display: grid;
        min-height: 300px;
        overflow: hidden;
        place-items: center;
        border-radius: 1.4rem;
        background:
            radial-gradient(circle at 50% 42%, rgba(255, 255, 255, .34), transparent 9rem),
            linear-gradient(145deg, #d7edba, #8ec7a3 58%, #61a68b);
        color: #17443a;
    }

    .welcome-dog-art::before,
    .welcome-dog-art::after {
        position: absolute;
        width: 19rem;
        height: 19rem;
        border: 1px solid rgba(21, 54, 47, .12);
        border-radius: 50%;
        content: "";
    }

    .welcome-dog-art::after {
        width: 25rem;
        height: 25rem;
    }

    .welcome-dog-art img {
        position: absolute;
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .welcome-dog-symbol {
        z-index: 1;
        font-size: 7rem;
        filter: drop-shadow(0 1rem 1rem rgba(21, 54, 47, .18));
    }

    .welcome-photo-label {
        position: absolute;
        z-index: 1;
        right: 1rem;
        bottom: 1rem;
        left: 1rem;
        padding: .8rem 1rem;
        border: 1px solid rgba(255, 255, 255, .5);
        border-radius: 1rem;
        background: rgba(20, 54, 46, .74);
        color: #fff;
        font-size: .9rem;
        backdrop-filter: blur(10px);
    }

    .welcome-featured-details {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 1.2rem .4rem .3rem;
    }

    .welcome-featured-details h2 {
        margin: 0;
        font-size: 1.35rem;
        font-weight: 700;
    }

    .welcome-featured-details p {
        margin: .25rem 0 0;
        color: rgba(255, 255, 255, .7);
        font-size: .9rem;
    }

    .welcome-featured-link {
        display: grid;
        width: 2.8rem;
        height: 2.8rem;
        flex: 0 0 auto;
        place-items: center;
        border-radius: 50%;
        background: var(--welcome-lime);
        color: #18352d;
        text-decoration: none;
    }

    .welcome-float-note {
        position: absolute;
        right: -1.5rem;
        bottom: 3.2rem;
        display: flex;
        align-items: center;
        gap: .7rem;
        padding: .8rem 1rem;
        border: 1px solid rgba(21, 54, 47, .08);
        border-radius: 1rem;
        background: #fff;
        box-shadow: 0 1rem 2rem rgba(0, 0, 0, .18);
        color: var(--welcome-ink);
        font-size: .84rem;
        font-weight: 700;
        transform: rotate(-4deg);
    }

    .welcome-float-note i {
        color: #4a9a70;
        font-size: 1.1rem;
    }

    .welcome-section {
        padding: clamp(3.5rem, 7vw, 6rem) 0;
    }

    .welcome-section-kicker {
        color: #4b8c6b;
        font-size: .78rem;
        font-weight: 800;
        letter-spacing: .13em;
        text-transform: uppercase;
    }

    .welcome-section-title {
        color: var(--welcome-ink);
        font-size: clamp(2rem, 4vw, 3.2rem);
        font-weight: 750;
        letter-spacing: -.045em;
    }

    .welcome-step-card,
    .welcome-dog-card {
        height: 100%;
        border: 1px solid #e6eee9;
        border-radius: 1.35rem;
        background: #fff;
        box-shadow: 0 .75rem 2rem rgba(21, 54, 47, .055);
    }

    .welcome-step-card {
        padding: 1.6rem;
    }

    .welcome-step-icon {
        display: grid;
        width: 3rem;
        height: 3rem;
        margin-bottom: 1.2rem;
        place-items: center;
        border-radius: 1rem;
        background: #e9f5ed;
        color: #367955;
        font-size: 1.2rem;
    }

    .welcome-step-card h3 {
        color: var(--welcome-ink);
        font-size: 1.08rem;
        font-weight: 700;
    }

    .welcome-step-card p {
        margin-bottom: 0;
        color: #6b7973;
        line-height: 1.65;
    }

    .welcome-dog-card {
        overflow: hidden;
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .welcome-dog-card:hover {
        box-shadow: 0 1rem 2.3rem rgba(21, 54, 47, .12);
        transform: translateY(-5px);
    }

    .welcome-dog-image {
        display: grid;
        height: 220px;
        overflow: hidden;
        place-items: center;
        background: linear-gradient(145deg, #e1f1df, #a9d8bd);
        color: #367955;
    }

    .welcome-dog-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .welcome-dog-image i {
        font-size: 4rem;
    }

    .welcome-dog-card .card-body {
        padding: 1.25rem;
    }

    .welcome-cta {
        border-radius: 1.6rem;
        background: #eaf5ed;
    }

    @media (max-width: 767.98px) {
        .welcome-title {
            font-size: clamp(2.7rem, 13vw, 4.2rem);
        }

        .welcome-showcase {
            margin: 0 1rem;
            transform: none;
        }

        .welcome-dog-art {
            min-height: 240px;
        }

        .welcome-float-note {
            right: -.25rem;
        }
    }
</style>
@endpush

@section('content')
<div class="welcome-page">
    <section class="welcome-hero">
        <div class="container welcome-hero-inner">
            <div class="row align-items-center g-5">
                <div class="col-lg-7">
                    <span class="welcome-eyebrow"><i class="fa-solid fa-paw"></i> Welcome to BarkTrace</span>
                    <h1 class="welcome-title">Find a dog.<br><span>Find your person.</span></h1>
                    <p class="welcome-copy">
                        Every dog has a story worth continuing. Meet rescued dogs, learn what makes each one special,
                        and take the first step toward a lifelong friendship.
                    </p>
                    <div class="d-flex flex-wrap gap-3 mt-4">
                        <a class="btn btn-lg welcome-primary rounded-pill px-4" href="{{ route('dogs.available') }}">
                            Meet the dogs <i class="fa-solid fa-arrow-right ms-2"></i>
                        </a>
                        <a class="btn btn-lg welcome-secondary rounded-pill px-4" href="{{ route('register') }}">
                            Create an account
                        </a>
                        <a class="btn btn-lg welcome-secondary rounded-pill px-4" href="{{ route('login') }}">
                            Log in
                        </a>
                    </div>
                    <div class="welcome-proof">
                        <span class="welcome-proof-icon"><i class="fa-solid fa-heart"></i></span>
                        <span><strong class="text-white">{{ $availableDogCount }}</strong> dogs are currently looking for a home</span>
                    </div>
                </div>
                <div class="col-lg-5">
                    @php($featuredDog = $featuredDogs->first())
                    <div class="welcome-showcase">
                        <div class="welcome-dog-art">
                            @if($featuredDog?->image)
                                <img src="{{ asset('storage/'.$featuredDog->image) }}" alt="{{ $featuredDog->dog_name }}">
                            @else
                                <i class="fa-solid fa-dog welcome-dog-symbol" aria-hidden="true"></i>
                            @endif
                            <span class="welcome-photo-label">
                                <i class="fa-solid fa-sparkles me-2"></i>A fresh start is closer than you think.
                            </span>
                        </div>
                        @if($featuredDog)
                            <div class="welcome-featured-details">
                                <div>
                                    <h2>{{ $featuredDog->dog_name }}</h2>
                                    <p>{{ $featuredDog->breed }} · {{ $featuredDog->gender }}</p>
                                </div>
                                <a class="welcome-featured-link" href="{{ route('dogs.public-show', $featuredDog) }}" aria-label="Meet {{ $featuredDog->dog_name }}">
                                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                </a>
                            </div>
                        @else
                            <div class="welcome-featured-details">
                                <div>
                                    <h2>Your new best friend</h2>
                                    <p>New rescue stories are coming soon.</p>
                                </div>
                            </div>
                        @endif
                    </div>
                    <div class="welcome-float-note"><i class="fa-solid fa-circle-check"></i> Every adoption starts with care</div>
                </div>
            </div>
        </div>
    </section>

    <section class="welcome-section">
        <div class="container">
            <div class="row align-items-end g-3 mb-4">
                <div class="col-lg-8">
                    <div class="welcome-section-kicker mb-2">A thoughtful way to adopt</div>
                    <h2 class="welcome-section-title mb-0">Good matches happen one step at a time.</h2>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a class="fw-semibold text-success text-decoration-none" href="{{ route('dogs.available') }}">
                        Browse all available dogs <i class="fa-solid fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
            <div class="row g-3">
                <div class="col-md-4">
                    <article class="welcome-step-card">
                        <div class="welcome-step-icon"><i class="fa-solid fa-magnifying-glass"></i></div>
                        <h3>Get to know them</h3>
                        <p>Explore each dog's personality, background, and care needs before you meet.</p>
                    </article>
                </div>
                <div class="col-md-4">
                    <article class="welcome-step-card">
                        <div class="welcome-step-icon"><i class="fa-solid fa-file-signature"></i></div>
                        <h3>Apply with confidence</h3>
                        <p>Send an adoption request and keep track of its progress from your account.</p>
                    </article>
                </div>
                <div class="col-md-4">
                    <article class="welcome-step-card">
                        <div class="welcome-step-icon"><i class="fa-solid fa-house"></i></div>
                        <h3>Make room for joy</h3>
                        <p>Our team reviews every request with the dog's safety and well-being in mind.</p>
                    </article>
                </div>
            </div>
        </div>
    </section>

    <section class="welcome-section bg-light">
        <div class="container">
            <div class="row align-items-end g-3 mb-4">
                <div class="col">
                    <div class="welcome-section-kicker mb-2">Waiting for their person</div>
                    <h2 class="welcome-section-title mb-0">Meet a few of our good dogs.</h2>
                </div>
            </div>
            <div class="row g-4">
                @forelse($featuredDogs as $dog)
                    <div class="col-sm-6 col-lg-4">
                        <article class="welcome-dog-card">
                            <div class="welcome-dog-image">
                                @if($dog->image)
                                    <img src="{{ asset('storage/'.$dog->image) }}" alt="{{ $dog->dog_name }}">
                                @else
                                    <i class="fa-solid fa-dog" aria-hidden="true"></i>
                                @endif
                            </div>
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start gap-3">
                                    <div>
                                        <h3 class="h5 fw-bold mb-1">{{ $dog->dog_name }}</h3>
                                        <p class="text-muted mb-3">{{ $dog->breed }} · {{ $dog->gender }}</p>
                                    </div>
                                    <span class="badge rounded-pill text-bg-success">Available</span>
                                </div>
                                <a class="btn btn-outline-success rounded-pill" href="{{ route('dogs.public-show', $dog) }}">
                                    Meet {{ $dog->dog_name }} <i class="fa-solid fa-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="welcome-step-card text-center">
                            <div class="welcome-step-icon mx-auto"><i class="fa-solid fa-paw"></i></div>
                            <h3>New stories are on the way</h3>
                            <p>There are no dogs listed for adoption right now. Please check back soon.</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="welcome-section">
        <div class="container">
            <div class="welcome-cta p-4 p-lg-5">
                <div class="row align-items-center g-4">
                    <div class="col-lg-8">
                        <div class="welcome-section-kicker mb-2">Your next chapter could have paws</div>
                        <h2 class="welcome-section-title mb-2">Ready to meet your new best friend?</h2>
                        <p class="text-secondary mb-0">Create an account to apply and follow your adoption request.</p>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <a class="btn btn-success btn-lg rounded-pill px-4" href="{{ route('register') }}">
                            Get started <i class="fa-solid fa-arrow-right ms-2"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
