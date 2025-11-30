@extends('admin.layouts.master')

@section('page-title')
    @include('admin.components.page-title',['title' => __($page_title)])
@endsection

@section('content')
    <div class="table-area">
        <div class="table-wrapper">
            <div class="table-header">
                <h5 class="title">{{ $page_title }}</h5>
            </div>
            <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>{{ __('ID') }}</th>
                            <th>{{ __('Garden') }}</th>
                            <th>{{ __('Guest / User') }}</th>
                            <th>{{ __('Date') }}</th>
                            <th>{{ __('Total') }}</th>
                            <th>{{ __('Status') }}</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reservations as $r)
                            <tr>
                                <td>#{{ $r->id }}</td>
                                <td>{{ $r->garden->name ?? ($r->garden->data?->language?->en->title ?? '') }}</td>
                                <td>{{ $r->user?->fullname ?? $r->guest_name ?? '' }}</td>
                                <td>{{ $r->visit_date?->format('Y-m-d') }}</td>
                                <td>{{ number_format($r->total_price,2) }}</td>
                                <td>{{ ucfirst($r->status) }}</td>
                                <td>
                                    <a href="{{ route('admin.garden.reservation.show', $r->id) }}" class="btn btn--primary">{{ __('View') }}</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7">{{ __('No reservations found') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $reservations->links() }}
        </div>
    </div>
@endsection
