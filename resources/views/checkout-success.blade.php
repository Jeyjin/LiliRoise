@extends('layouts.app')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/checkout.css') }}">
@endsection

@section('content')
    <div class="checkout-container">
        <div class="text-center py-5">
            <div class="mb-4">
                <svg width="100" height="100" viewBox="0 0 24 24" fill="none" stroke="#ffd6e7" stroke-width="1">
                    <circle cx="12" cy="12" r="10" stroke="#333" stroke-width="1.5"/>
                    <path d="M8 12L11 15L16 9" stroke="#ffd6e7" stroke-width="2"/>
                </svg>
            </div>

            <h1 class="checkout-title" style="border-left: none; text-align: center;">Заказ оформлен!</h1>

            <p class="mb-4" style="color: #666; font-size: 1.2rem;">
                Спасибо за покупку!
            </p>

            <div class="d-flex justify-content-center gap-3">
                <a href="{{ route('landing.catalog') }}" class="checkout-btn-black">
                    В каталог
                </a>
                <a href="{{ route('landing.profile') }}" class="checkout-btn-black">
                    Мои заказы
                </a>
            </div>
        </div>
    </div>
@endsection
