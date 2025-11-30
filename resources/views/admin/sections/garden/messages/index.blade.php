@extends('admin.layouts.master')

@section('title', 'Garden Messages')

@section('content')
<div class="table-area">
    <div class="table-wrapper">
    <style>
        /* Scoped styles for Garden Messages table to match admin theme */
        .garden-messages-card .card-header { background: linear-gradient(90deg, #0d6efd22, #6f42c122); border-bottom: 1px solid rgba(13,110,253,0.08); }
        .garden-messages-table thead th { background: #f8f9fb; color: #222; font-weight:600; }
        .garden-messages-table tbody tr { transition: background .12s ease; }
        .garden-messages-table tbody tr:hover { background: #fbfdff; }
        .badge-rate { background: #28a745; color: #fff; }
        .badge-complaint { background: #dc3545; color: #fff; }
        .badge-seen { background: #198754; color:#fff; }
        .badge-hidden { background: #6c757d; color:#fff; }
        .badge-new { background: #ff8c00; color:#fff; }
        .btn { box-shadow: none; }
        .avatar img { border: 2px solid rgba(0,0,0,0.05); }
    </style>
        </style>
        <div class="table-header d-flex justify-content-between align-items-center">
            <h5 class="title">{{ $page_title ?? 'Garden Messages' }}</h5>
            <form method="GET" class="form-inline">
                <div class="input-group">
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Search message or user">
                    <div class="input-group-append">
                        <button class="btn btn-primary" type="submit">Search</button>
                    </div>
                </div>
            </form>
        </div>
        <div class="table-body p-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead class="thead-light">
                    <tr>
                        <th style="width:60px">#</th>
                        <th style="width:80px"></th>
                        <th>Garden</th>
                        <th>User</th>
                        <th>Type</th>
                        <th>Preview</th>
                        <th style="width:120px">State</th>
                        <th style="width:140px">Created</th>
                        <th style="width:120px" class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($messages as $msg)
                    <tr>
                        <td class="align-middle">{{ $msg->id }}</td>
                        <td class="align-middle">
                            @php
                                $gimg = optional($msg->garden)->gardenImages->first();
                                $gthumb = $gimg ? (files_asset_path('garden-image') . '/' . $gimg->image) : get_files_public_path('default');
                            @endphp
                            <img src="{{ $gthumb }}" alt="garden" class="rounded" style="width:56px; height:40px; object-fit:cover;">
                        </td>
                        <td class="align-middle">
                            @if($msg->garden)
                                <a href="{{ route('admin.garden.edit', $msg->garden->id) }}" class="font-weight-bold">{{ $msg->garden->data->title ?? $msg->garden->title ?? '—' }}</a>
                                <div class="text-muted small">ID: {{ $msg->garden->id }}</div>
                            @else
                                —
                            @endif
                        </td>
                        <td class="align-middle">
                            <div class="d-flex align-items-center">
                                <div class="avatar mr-2">
                                    <img src="{{ $msg->user?->image ? files_asset_path('admin-profile') . '/' . $msg->user->image : get_files_public_path('default') }}" alt="user" style="width:34px;height:34px;object-fit:cover;" class="rounded-circle">
                                </div>
                                <div>
                                    <div class="font-weight-medium">{{ $msg->user->fullname ?? $msg->user->name ?? 'Guest' }}</div>
                                    <div class="small text-muted">User ID: {{ $msg->user->id ?? '—' }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="align-middle">
                            @if($msg->type === 'rate')
                                <span class="badge badge-rate">Rate</span>
                            @else
                                <span class="badge badge-complaint">Complaint</span>
                            @endif
                        </td>
                        <td class="align-middle" title="{{ $msg->message }}">{{ Str::limit($msg->message, 140) }}</td>
                        <td class="align-middle">
                            @if($msg->visible)
                                <span class="badge badge-seen">Visible</span>
                            @else
                                <span class="badge badge-hidden">Hidden</span>
                            @endif
                            @if(!$msg->seen)
                                <span class="badge badge-new ml-1">New</span>
                            @endif
                        </td>
                        <td class="align-middle">{{ $msg->created_at->format('Y-m-d H:i') }}<div class="small text-muted">{{ $msg->created_at->diffForHumans() }}</div></td>
                        <td class="text-right align-middle">
                            <div class="btn-group" role="group">
                                <button type="button" class="btn btn-sm btn-info" onclick="showGardenMessage({{ $msg->id }})" data-toggle="tooltip" title="View"><i class="las la-eye"></i></button>

                                @if(!$msg->seen)
                                    <form method="POST" action="{{ route('admin.garden.message.seen') }}" class="ajax-seen-form" style="display:inline;margin-left:4px">
                                        @csrf
                                        <input type="hidden" name="target" value="{{ $msg->id }}">
                                        <button class="btn btn-sm btn-success" title="Mark as seen"><i class="las la-check"></i></button>
                                    </form>
                                @else
                                    <button class="btn btn-sm btn-success" disabled title="Seen"><i class="las la-check"></i></button>
                                @endif

                                <form method="POST" action="{{ route('admin.garden.message.delete') }}" onsubmit="return confirm('Delete this message?');" style="display:inline;margin-left:4px">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="target" value="{{ $msg->id }}">
                                    <button class="btn btn-sm btn-danger" title="Delete"><i class="las la-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-4">No messages found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
        </div>
        {{ get_paginate($messages) }}
    </div>
</div>

<!-- Message Modal -->
<div class="modal fade" id="gardenMessageModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ __('Message Detail') }}</h5>
                <button type="button" class="close btn-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p><strong>{{ __('From') }}:</strong> <span id="gm_user"></span></p>
                <p><strong>{{ __('Garden') }}:</strong> <span id="gm_garden"></span></p>
                <p><strong>{{ __('Type') }}:</strong> <span id="gm_type"></span></p>
                <p><strong>{{ __('When') }}:</strong> <span id="gm_when"></span></p>
                <hr>
                <p id="gm_message" style="white-space:pre-wrap;"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">{{ __('Close') }}</button>
            </div>
        </div>
    </div>
</div>

@push('script')
<script>
        const GARDEN_MESSAGE_SHOW_URL = "{{ url('admin/garden/message/show') }}";

        async function showGardenMessage(id){
            try {
                const res = await fetch(`${GARDEN_MESSAGE_SHOW_URL}/${id}`, {
                    method: 'GET',
                    headers: { 'Accept': 'application/json' },
                    credentials: 'same-origin'
                });

                if (!res.ok) {
                    const txt = await res.text();
                    console.error('Garden message fetch failed', res.status, txt);
                    throw new Error('Failed to fetch message');
                }

                const body = await res.json();
                if (body.status !== 'success') {
                    console.error('Garden message returned error', body);
                    throw new Error(body.message || 'No data');
                }

                const msg = body.data;

                document.getElementById('gm_user').textContent = msg.user?.name ?? 'Guest';
                document.getElementById('gm_garden').textContent = msg.garden?.title ?? '—';
                document.getElementById('gm_type').textContent = msg.type;
                document.getElementById('gm_when').textContent = msg.created_at ?? '';
                document.getElementById('gm_message').textContent = msg.message ?? '';

                // show modal (try jQuery/bootstrap4, then bootstrap 5, then fallback)
                try {
                    if (window.jQuery && typeof jQuery('#gardenMessageModal').modal === 'function') {
                        jQuery('#gardenMessageModal').modal('show');
                        return;
                    }
                } catch (_) {}

                try {
                    if (window.bootstrap && typeof bootstrap.Modal === 'function') {
                        const modalEl = document.getElementById('gardenMessageModal');
                        const modal = new bootstrap.Modal(modalEl);
                        modal.show();
                        return;
                    }
                } catch (_) {}

                // fallback: toggle classes
                const el = document.getElementById('gardenMessageModal');
                if (el) {
                    el.style.display = 'block';
                    el.classList.add('show');
                }

            } catch (e) {
                console.error(e);
                // show modal with error text so admin can see details
                document.getElementById('gm_user').textContent = '—';
                document.getElementById('gm_garden').textContent = '—';
                document.getElementById('gm_type').textContent = '—';
                document.getElementById('gm_when').textContent = '';
                document.getElementById('gm_message').textContent = 'Unable to load message details. Check console.';
                try { jQuery('#gardenMessageModal').modal('show'); } catch(_) {}
            }
        }

        // Handle seen forms via AJAX to update UI without reload
        document.addEventListener('submit', function(e){
            const form = e.target;
            if (!form || !form.classList || !form.classList.contains('ajax-seen-form')) return;
            e.preventDefault();

            const action = form.action;
            const fd = new FormData(form);
            const headers = {'X-Requested-With': 'XMLHttpRequest'};
            const metaToken = document.querySelector('meta[name="csrf-token"]');
            const tokenInput = form.querySelector('input[name="_token"]');
            if (metaToken) headers['X-CSRF-TOKEN'] = metaToken.getAttribute('content');
            else if (tokenInput) headers['X-CSRF-TOKEN'] = tokenInput.value;

            fetch(action, {
                method: 'POST',
                credentials: 'same-origin',
                headers: headers,
                body: fd
            }).then(async res => {
                let body = {};
                try { body = await res.json(); } catch (e) { body = {}; }
                if (!res.ok) {
                    console.error('Seen request failed', res.status, body);
                    alert('Failed to mark seen');
                    return;
                }
                if (body.status && body.status === 'success') {
                    // update UI: remove New badge and replace form with disabled Seen button
                    const tr = form.closest('tr');
                    if (tr) {
                        const newBadge = tr.querySelector('.badge-new');
                        if (newBadge) newBadge.remove();
                        form.outerHTML = '<button class="btn btn-sm btn-success" disabled title="Seen"><i class="las la-check"></i></button>';
                    }
                } else {
                    alert(body.message || 'Failed to mark seen');
                }
            }).catch(err => {
                console.error(err);
                alert('Network error');
            });
        });
</script>
@endpush
@endsection
