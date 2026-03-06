@extends('layouts.app')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/checkout.css') }}">
@endsection

@section('content')
    <div class="checkout-container">
        <h1 class="checkout-title">Оформление заказа</h1>

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" style="background-color: #ffd6e7; color: #333; border: none;">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="row">
            {{-- СПИСОК ТОВАРОВ --}}
            <div class="col-lg-7 mb-4">
                <div class="checkout-card">
                    <div class="checkout-card-header">
                         Ваш заказ
                    </div>
                    <div class="checkout-card-body">
                        @foreach($cart->items as $item)
                            <div class="checkout-item">
                                <div class="checkout-item-info">
                                    <img src="{{ asset('images/landing/' . $item->product->image_path) }}"
                                         alt="{{ $item->product->title }}"
                                         class="checkout-item-image">
                                    <div>
                                        <div class="checkout-item-title">{{ $item->product->title }}</div>
                                        <div class="checkout-item-price">{{ number_format($item->product->price, 0, ',', ' ') }} ₽</div>
                                    </div>
                                </div>
                                <span class="checkout-item-quantity">{{ $item->quantity }} шт.</span>
                                <div class="checkout-item-total">
                                    {{ number_format($item->product->price * $item->quantity, 0, ',', ' ') }} ₽
                                </div>
                            </div>
                        @endforeach

                        <div class="checkout-total">
                            <span>Итого:</span>
                            <span>{{ number_format($cart->total, 0, ',', ' ') }} ₽</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ФОРМА ОФОРМЛЕНИЯ --}}
            <div class="col-lg-5">
                <div class="checkout-card">
                    <div class="checkout-card-header">
                         Данные для доставки
                    </div>
                    <div class="checkout-card-body">
                        <form method="POST" action="{{ route('checkout.store') }}" class="checkout-form">
                            @csrf

                            <div class="mb-4">
                                <label class="checkout-label">Адрес доставки</label>
                                <input type="text"
                                       name="address"
                                       class="checkout-input @error('address') is-invalid @enderror"
                                       placeholder="г. Москва, ул. Пушкина, д. 10, кв. 5"
                                       value="{{ old('address') }}"
                                       required>
                                @error('address')
                                <div class="text-danger mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label class="checkout-label">Способ оплаты</label>
                                <div class="checkout-radio-group">
                                    <label class="checkout-radio">
                                        <input type="radio" name="payment" value="sbp" {{ old('payment') == 'sbp' ? 'checked' : '' }} required>
                                        <span>СБП (Система быстрых платежей)</span>
                                    </label>
                                    <label class="checkout-radio">
                                        <input type="radio" name="payment" value="cash" {{ old('payment') == 'cash' ? 'checked' : '' }} required>
                                        <span>Наличными при получении</span>
                                    </label>
                                </div>
                                @error('payment')
                                <div class="text-danger mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="checkout-btn-pink">
                                 Подтвердить заказ
                            </button>
                        </form>

                        <a href="{{ route('cart') }}" class="checkout-btn-black">
                            ← Вернуться в корзину
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
