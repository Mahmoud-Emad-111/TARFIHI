@extends('admin.layouts.master')

@section('page-title')
    @include('admin.components.page-title',['title' => __($page_title)])
@endsection

@section('content')
    <div class="custom-card">
        <div class="card-header"><h6 class="title">{{ $page_title }}</h6></div>
        <div class="card-body">
            <div class="mb-3"><strong>{{ __('Title') }}:</strong> {{ $message->title }}</div>
            <div class="mb-3"><strong>{{ __('Message') }}:</strong>
                <div class="p-3 border bg-white">{{ $message->message }}</div>
            </div>
            <div class="mb-3"><strong>{{ __('Created At') }}:</strong> {{ $message->created_at }}</div>
            <a href="{{ route('admin.contact.index') }}" class="btn btn--base">{{ __('Back') }}</a>
        </div>
    </div>
@endsection
