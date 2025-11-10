@extends('layouts.commonlayout')
@section('title', 'Order Failed')
@section('css')
<style>
        .confirmation-box {
            background: #fff;
            border-radius: 16px;
            padding: 40px;
            max-width: 600px;
            margin: 60px auto;
            text-align: center;
            position: relative;
        }

        .crossmark {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: #dc3545;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            animation: popIn 0.6s ease-out forwards;
        }

        .crossmark svg {
            stroke: #fff;
            stroke-width: 5;
            stroke-linecap: round;
            stroke-linejoin: round;
            fill: none;
            width: 36px;
            height: 36px;
        }

        @keyframes popIn {
            0% {
                transform: scale(0);
                opacity: 0;
            }

            100% {
                transform: scale(1);
                opacity: 1;
            }
        }

        .error-details {
            margin-top: 30px;
            text-align: left;
            animation: fadeInUp 1s ease-out forwards;
        }

        @keyframes fadeInUp {
            0% {
                opacity: 0;
                transform: translateY(20px);
            }

            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .btn-retry {
            margin-top: 30px;
            animation: fadeIn 1.5s ease-in-out forwards;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }
    </style>
@endsection
@section('content')
<div class="container py-5">
    <div class="confirmation-box text-center mx-auto p-4 border rounded shadow" style="max-width: 500px; background-color: #fff;">
        
        <div class="crossmark mb-4">
            <svg viewBox="0 0 52 52" width="80" height="80" fill="none" stroke="#dc3545" stroke-width="5" stroke-linecap="round">
                <line x1="16" y1="16" x2="36" y2="36" />
                <line x1="36" y1="16" x2="16" y2="36" />
            </svg>
        </div>

        <h2 class="mb-3 text-danger">Order Failed</h2>
        <p class="text-muted">Unfortunately, we couldn't process your payment. Please try again or contact support.</p>

        <div class="error-details mt-4 text-start">
            <h5>Error Summary</h5>
            <ul class="list-group list-group-flush">
                <li class="list-group-item d-flex justify-content-between">
                    <span>Order ID:</span>
                    <strong>#N/A</strong> {{-- Replace with actual Order ID if available --}}
                </li>
                <li class="list-group-item d-flex justify-content-between">
                    <span>Date:</span>
                    <span>{{ \Carbon\Carbon::now()->format('F j, Y') }}</span>
                </li>
                <li class="list-group-item d-flex justify-content-between">
                    <span>Error Code:</span>
                    <span>PMT-001</span> {{-- You can pass dynamic error codes from the controller --}}
                </li>
                <li class="list-group-item d-flex justify-content-between">
                    <span>Status:</span>
                    <span>Payment Declined</span>
                </li>
            </ul>
        </div>

        <a href="{{ route('checkout.page') }}" class="btn btn-danger btn-retry mt-4">Try Again</a>
        <br>
        <a href="{{ route('contact') }}" class="d-block mt-2 text-decoration-underline text-muted">Contact Support</a>
    </div>
</div>
@endsection
@push('scripts')
<script>
        $('.confirmation-box').hide().fadeIn(800);
    </script>
@endpush