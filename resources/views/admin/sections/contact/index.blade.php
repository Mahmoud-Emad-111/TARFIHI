@extends('admin.layouts.master')

@section('page-title')
    @include('admin.components.page-title',['title' => __($page_title)])
@endsection

@section('content')
    <div class="custom-card">
        <div class="card-header"><h6 class="title">{{ $page_title }}</h6></div>
        <div class="card-body">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ __('Title') }}</th>
                        <th>{{ __('Message') }}</th>
                        <th>{{ __('Created At') }}</th>
                        <th>{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($messages as $msg)
                        <tr>
                            <td>{{ $msg->id }}</td>
                            <td>{{ $msg->title }}</td>
                            <td>{{ Str::limit($msg->message, 80) }}</td>
                            <td>{{ $msg->created_at }}</td>
                            <td>
                                <a href="{{ route('admin.contact.show', $msg->id) }}" class="btn btn-sm btn-primary">{{ __('View') }}</a>
                                <form method="POST" action="{{ route('admin.contact.delete') }}" style="display:inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="target" value="{{ $msg->id }}">
                                    <button class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">{{ __('Delete') }}</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="mt-3">
                {{ $messages->links() }}
            </div>
        </div>
    </div>
@endsection
