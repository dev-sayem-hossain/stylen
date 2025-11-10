@extends('layouts.commonlayout')
@section('title', 'About Us')

@section('css')
<style>
    .about-section {
        padding: 60px 0;
        font-family: var(--third);
    }

    .about-title {
        font-size: 32px;
        font-weight: 700;
        margin-bottom: 20px;
    }

    .about-text {
        font-size: 16px;
        line-height: 1.8;
        color: #444;
    }

    .about-img {
        max-width: 100%;
        border-radius: 10px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    }
</style>
@endsection

@section('content')
<div class="container about-section">
    <div class="row align-items-center">
        <div class="col-md-6 mb-4 mb-md-0">
            <img src="{{ asset('frontend/assets/images/about.jpg') }}" alt="About Us" class="about-img">
        </div>
        <div class="col-md-6">
            <h2 class="about-title">Who We Are</h2>
            <p class="about-text">
                Welcome to <strong>Stylen</strong> — your go-to destination for trendy fashion and lifestyle products.
                We’re passionate about quality, style, and customer satisfaction. With years of experience and a dedicated
                team, we bring hand-picked items that inspire confidence and expression.
            </p>
            <p class="about-text">
                Our mission is to deliver not just products, but experiences — with seamless shopping, secure payment,
                and friendly support. Whether you're dressing for everyday style or a special occasion, we’ve got you covered.
            </p>
        </div>
    </div>
</div>
@endsection