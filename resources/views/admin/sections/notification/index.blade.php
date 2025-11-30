@extends('admin.layouts.master')

@section('page-title')
    @include('admin.components.page-title',['title' => __($page_title)])
@endsection

@section('content')
    <div class="custom-card">
        <div class="card-header"><h6 class="title">{{ $page_title }}</h6></div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.notification.send') }}">
                @csrf
                <div class="form-group">
                    <label>{{ __('Title') }}</label>
                    <input type="text" name="title" class="form-control" required>
                </div>
                <div class="form-group mt-2">
                    <label>{{ __('Message') }}</label>
                    <textarea name="message" class="form-control" rows="4" required></textarea>
                </div>
                <div class="form-group mt-2">
                    <label>{{ __('Target') }}</label>
                    <select name="target" class="form-control">
                        <option value="all">{{ __('All Devices') }}</option>
                        <option value="users">{{ __('Specific Users') }}</option>
                        <option value="tokens">{{ __('Specific Tokens') }}</option>
                    </select>
                </div>
                <div class="form-group mt-2 target-section target-users" style="display:none;">
                    <label>{{ __('User IDs (comma separated)') }}</label>
                    <input id="user_ids" type="text" name="user_ids" class="form-control" placeholder="1,2,3 or leave empty">
                    <small class="text-muted">{{ __('Optional — leave empty to send to all users when selecting Specific Users') }}</small>
                </div>
                <div class="form-group mt-2 target-section target-users" style="display:none;">
                    <label>{{ __('User Emails (comma separated)') }}</label>
                    <input id="user_emails" type="text" name="user_emails" class="form-control" placeholder="user1@example.com,user2@example.com">
                </div>
                <div class="form-group mt-2 target-section target-tokens" style="display:none;">
                    <label>{{ __('Tokens (comma separated)') }}</label>
                    <input id="tokens" type="text" name="tokens" class="form-control" placeholder="token1,token2...">
                    <small class="text-muted">{{ __('Paste FCM device tokens separated by commas.') }}</small>
                </div>
                <div class="form-group mt-3">
                    <button class="btn btn--base" type="submit">{{ __('Send') }}</button>
                </div>
            </form>
        </div>
    </div>
    <script>
        (function(){
            var targetSelect = document.querySelector('select[name="target"]');
            var userSections = document.querySelectorAll('.target-users');
            var tokenSections = document.querySelectorAll('.target-tokens');

            function updateVisibility(){
                var v = targetSelect.value;
                if(v === 'all'){
                    userSections.forEach(function(el){ el.style.display = 'none'; });
                    tokenSections.forEach(function(el){ el.style.display = 'none'; });
                } else if(v === 'users'){
                    userSections.forEach(function(el){ el.style.display = 'block'; });
                    tokenSections.forEach(function(el){ el.style.display = 'none'; });
                } else if(v === 'tokens'){
                    userSections.forEach(function(el){ el.style.display = 'none'; });
                    tokenSections.forEach(function(el){ el.style.display = 'block'; });
                }
            }

            if(targetSelect){
                targetSelect.addEventListener('change', updateVisibility);
                updateVisibility();
            }
        })();
    </script>
@endsection
