@extends('layouts.app')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/profile.css') }}">
@endsection

@section('content')
    <div class="container my-4 profile-container">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <div>
                <h1 class="profile-title mb-1">Личный кабинет</h1>
            </div>
        </div>


        <div class="row g-3 mb-4">
            <div class="col-lg-4">
                <div class="profile-card card h-100">
                    <div class="profile-card-header">
                        Профиль
                    </div>
                    <div class="profile-card-body">
                        <div class="profile-card-label">Имя</div>
                        <div class="profile-card-value">{{ $user->name }}</div>

                        <div class="profile-card-label">Логин</div>
                        <div class="profile-card-value">{{ $user->login }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- АКТИВНЫЕ ЗАКАЗЫ (В обработке и Готов) --}}
        <section class="mb-5">
            <h3 class="profile-section-title mb-3">Активные заказы</h3>

            <div class="row g-3">
                @forelse($activeOrders as $order)
                    <div class="col-md-6">
                        <div class="profile-order-card">
                            <div class="profile-order-header d-flex justify-content-between align-items-center">
                                <span class="profile-order-number">Заказ №{{ $order->id }}</span>
                                <span class="profile-order-badge
                                    @if($order->status == 'В обработке') profile-order-badge-pending
                                    @else profile-order-badge-ready
                                    @endif">
                                    {{ $order->status }}
                                </span>
                            </div>
                            <div class="profile-order-body">
                                <div class="profile-order-info">
                                    <strong>Сумма:</strong>
                                    {{ number_format($order->cart->items->sum(function($item) {
                                        return $item->quantity * $item->product->price;
                                    }), 0, ',', ' ') }} ₽
                                </div>
                                <div class="profile-order-info">
                                    <strong>Товаров:</strong>
                                    {{ $order->cart->items->sum('quantity') ?? 0 }} шт.
                                </div>
                                <div class="profile-order-info mb-3">
                                    <strong>Дата:</strong>
                                    {{ $order->created_at->format('d.m.Y H:i') }}
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <p class="profile-empty">Нет активных заказов.</p>
                    </div>
                @endforelse
            </div>
        </section>

        {{-- ИСТОРИЯ ЗАКАЗОВ (Выполнен и Отказ) --}}
        <section class="mb-5">
            <h3 class="profile-section-title mb-3">История заказов</h3>

            <div class="table-responsive">
                <table class="profile-table table align-middle">
                    <thead>
                    <tr>
                        <th>Номер</th>
                        <th>Дата</th>
                        <th>Сумма</th>
                        <th>Статус</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($historyOrders as $order)
                        <tr>
                            <td><strong>#{{ $order->id }}</strong></td>
                            <td>{{ $order->created_at->format('d.m.Y') }}</td>
                            <td>
                                {{ number_format($order->cart->items->sum(function($item) {
                                        return $item->quantity * $item->product->price;
                                    }), 0, ',', ' ') }} ₽
                            </td>
                            <td>
                                    <span class="profile-badge
                                        @if($order->status == 'Выполнен') profile-badge-success
                                        @else profile-badge-cancelled
                                        @endif">
                                        {{ $order->status }}
                                    </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center profile-empty">
                                История пуста.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
