@extends('admin.layouts.master')

@section('page-title')
    @include('admin.components.page-title',['title' => __($page_title)])
@endsection

@section('content')
    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start mb-4">
                <div>
                    <h3 class="mb-1">{{ __('Reservation') }} #{{ $reservation->id }}</h3>
                    <div class="text-muted">{{ $reservation->garden->name ?? ($reservation->garden->data?->language?->en->title ?? '') }}</div>
                </div>

                <div class="text-right">
                    @php
                        $statusClass = 'badge--warning';
                        if($reservation->status === 'confirmed') $statusClass = 'badge--success';
                        if($reservation->status === 'cancelled') $statusClass = 'badge--danger';
                    @endphp
                    <span class="badge {{ $statusClass }}">{{ ucfirst($reservation->status) }}</span>
                </div>
            </div>

            <div class="row">
                <div class="col-md-7">
                    <div class="card mb-3">
                        <div class="card-body">
                            <h5 class="mb-3">{{ __('Reservation Details') }}</h5>
                            <p><strong>{{ __('Date') }}:</strong> {{ $reservation->visit_date?->format('Y-m-d') }} {{ $reservation->visit_time }}</p>
                            <p><strong>{{ __('Guests') }}:</strong> {{ $reservation->adults }} {{ __('adults') }}, {{ $reservation->children }} {{ __('children') }}</p>
                            @if($reservation->note)
                                <p><strong>{{ __('Note') }}:</strong> {{ $reservation->note }}</p>
                            @endif

                            <hr />
                            <h6>{{ __('Items') }}</h6>
                            <table class="table table-sm">
                                <thead>
                                    <tr><th>{{ __('Item') }}</th><th class="text-center">{{ __('Qty') }}</th><th class="text-right">{{ __('Unit') }}</th><th class="text-right">{{ __('Total') }}</th></tr>
                                </thead>
                                <tbody>
                                    @if($reservation->adults > 0)
                                        <tr>
                                            <td>{{ __('Garden Entry (Adults)') }}</td>
                                            <td class="text-center">{{ $reservation->adults }}</td>
                                            <td class="text-right">{{ number_format($reservation->garden->ticket_price ?? 0,2) }}</td>
                                            <td class="text-right">{{ number_format(($reservation->garden->ticket_price ?? 0) * $reservation->adults,2) }}</td>
                                        </tr>
                                    @endif
                                    @foreach($reservation->categories as $c)
                                        <tr>
                                            <td>{{ $c->title_en ?? $c->name }}</td>
                                            <td class="text-center">{{ $c->pivot->quantity }}</td>
                                            <td class="text-right">{{ number_format($c->pivot->price,2) }}</td>
                                            <td class="text-right">{{ number_format($c->pivot->price * $c->pivot->quantity,2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-body">
                            <h5 class="mb-3">{{ __('Booking Details') }}</h5>
                            @if($reservation->user)
                                <p><strong>{{ __('Booked By') }}:</strong> {{ $reservation->user->fullname ?? ($reservation->user->firstname . ' ' . $reservation->user->lastname) }}</p>
                                <p><strong>{{ __('Email') }}:</strong> {{ $reservation->user->email ?? '-' }}</p>
                                <p><strong>{{ __('Phone') }}:</strong> {{ $reservation->user->full_mobile ?? $reservation->user->mobile ?? '-' }}</p>
                                <p><strong>{{ __('User ID') }}:</strong> {{ $reservation->user->id }}</p>
                            @else
                                <p><strong>{{ __('Guest Name') }}:</strong> {{ $reservation->guest_name ?? '-' }}</p>
                                <p><strong>{{ __('Guest Phone') }}:</strong> {{ $reservation->guest_phone ?? '-' }}</p>
                                <p><strong>{{ __('Guest Email') }}:</strong> {{ $reservation->guest_email ?? '-' }}</p>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-md-5">
                    <div class="card mb-3">
                        <div class="card-body">
                            <h5 class="mb-3">{{ __('Invoice') }}</h5>
                            <div class="d-flex justify-content-between"><span>{{ __('Subtotal') }}</span><strong>{{ number_format($reservation->total_price,2) }}</strong></div>
                            <div class="mt-3">
                                <h6>{{ __('Actions') }}</h6>
                                <div class="d-flex flex-wrap">
                                    <form action="{{ route('admin.garden.reservation.status.update') }}" method="POST" class="mr-2 mb-2">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="target" value="{{ $reservation->id }}" />
                                        <input type="hidden" name="status" value="pending" />
                                        <button type="submit" class="btn btn--warning" @if($reservation->status === 'pending') disabled @endif>{{ __('Set Pending') }}</button>
                                    </form>

                                    <form action="{{ route('admin.garden.reservation.status.update') }}" method="POST" class="mr-2 mb-2">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="target" value="{{ $reservation->id }}" />
                                        <input type="hidden" name="status" value="confirmed" />
                                        <button type="submit" class="btn btn--success" @if($reservation->status === 'confirmed') disabled @endif>{{ __('Confirm') }}</button>
                                    </form>

                                    <form action="{{ route('admin.garden.reservation.status.update') }}" method="POST" class="mr-2 mb-2">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="target" value="{{ $reservation->id }}" />
                                        <input type="hidden" name="status" value="cancelled" />
                                        <button type="submit" class="btn btn--danger" @if($reservation->status === 'cancelled') disabled @endif>{{ __('Cancel') }}</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-body text-center">
                            <h4 class="mb-1">{{ __('Total') }}</h4>
                            <div class="h3">{{ number_format($reservation->total_price,2) }}</div>
                            <div class="text-muted small">{{ __('Created') }}: {{ $reservation->created_at?->format('Y-m-d H:i') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
