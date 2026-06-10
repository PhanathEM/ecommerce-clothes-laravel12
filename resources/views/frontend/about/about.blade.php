@extends('frontend.layouts.app')

@section('title', 'About Us')

@section('content')

    {{-- HERO SECTION --}}
    <section class="py-5 text-center" style="background: var(--primary-light);">
        <div class="container">
            <h1 class="fw-bold mb-3">About Our Fashion Store</h1>
            <p class="lead text-muted">
                We build modern e-commerce experiences with style, performance, and passion.
            </p>
        </div>
    </section>

    {{-- ABOUT DESCRIPTION --}}
    <section class="container py-5">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h3 class="fw-bold mb-3">Who We Are</h3>
                <p class="text-muted">
                    FASHION is a modern online clothing store built with powerful web technologies.
                    Our mission is to provide a smooth shopping experience for customers
                    while delivering high-quality fashion products.
                </p>
                <p class="text-muted">
                    This platform is designed with scalability, clean UI, and performance in mind.
                </p>
            </div>

            <div class="col-md-6 text-center">
                <img src="https://images.unsplash.com/photo-1520975916090-3105956dac38" class="img-fluid rounded shadow"
                    alt="Team Image">
            </div>
        </div>
    </section>

    {{-- TEAM SECTION --}}
    <section class="py-5" style="background:#f9fafb;">
        <div class="container">
            <h2 class="text-center fw-bold mb-5">Our Team</h2>

            <div class="row g-4">

                {{-- MEMBER 1 --}}
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm text-center team-card">
                        <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e"
                            class="card-img-top team-img" alt="Member 1">
                        <div class="card-body">
                            <h5 class="fw-semibold">Im Phanath</h5>
                            <p class="text-muted small">Full Stack Developer</p>
                        </div>
                    </div>
                </div>

                {{-- MEMBER 2 --}}
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm text-center team-card">
                        <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330"
                            class="card-img-top team-img" alt="Member 2">
                        <div class="card-body">
                            <h5 class="fw-semibold">Team Member 2</h5>
                            <p class="text-muted small">UI/UX Designer</p>
                        </div>
                    </div>
                </div>

                {{-- MEMBER 3 --}}
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm text-center team-card">
                        <img src="https://images.unsplash.com/photo-1531123897727-8f129e1688ce"
                            class="card-img-top team-img" alt="Member 3">
                        <div class="card-body">
                            <h5 class="fw-semibold">Team Member 3</h5>
                            <p class="text-muted small">Backend Developer</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- PROJECT INFO --}}
    <section class="container py-5">
        <div class="row g-4">

            <div class="col-md-6">
                <div class="p-4 shadow-sm rounded bg-white h-100">
                    <h5 class="fw-bold mb-3">Technologies Used</h5>
                    <ul class="list-unstyled text-muted">
                        <li>✔ Laravel 12</li>
                        <li>✔ Bootstrap 5</li>
                        <li>✔ MySQL Database</li>
                        <li>✔ Stripe Payment Integration</li>
                        <li>✔ Responsive UI Design</li>
                    </ul>
                </div>
            </div>

            <div class="col-md-6">
                <div class="p-4 shadow-sm rounded bg-white h-100">
                    <h5 class="fw-bold mb-3">Project Details</h5>
                    <p class="text-muted mb-2"><strong>Duration:</strong> 3 Months</p>
                    <p class="text-muted mb-2"><strong>Type:</strong> E-commerce Website</p>
                    <p class="text-muted"><strong>Goal:</strong> Build a scalable online fashion marketplace.</p>
                </div>
            </div>

        </div>
    </section>

    {{-- CALL TO ACTION --}}
    <section class="py-5 text-center" style="background: var(--primary); color: #fff;">
        <div class="container">
            <h4 class="fw-bold mb-3">Ready to Explore Our Collection?</h4>
            <a href="{{ route('shop.index') }}" class="btn btn-light px-4">
                Shop Now
            </a>
        </div>
    </section>

    {{-- STYLES --}}
    <style>
        .team-img {
            height: 280px;
            object-fit: cover;
        }

        .team-card {
            transition: transform .3s ease, box-shadow .3s ease;
        }

        .team-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, .1);
        }
    </style>

@endsection