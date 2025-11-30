<div class="garden-message-form">
    <h5>{{ __('Send a Message') }}</h5>
    <form id="gardenMessageForm">
        @csrf
        <input type="hidden" name="garden_id" id="garden_id" value="{{ $garden->id ?? $garden_id ?? '' }}">
        <div class="form-group">
            <label for="msg_type">{{ __('Type') }}</label>
            <select id="msg_type" name="type" class="form-control">
                <option value="rate">{{ __('Rate') }}</option>
                <option value="complaint">{{ __('Complaint') }}</option>
            </select>
        </div>

        <div class="form-group">
            <label for="msg_text">{{ __('Message') }}</label>
            <textarea id="msg_text" name="message" rows="4" class="form-control" required></textarea>
        </div>

        <div class="form-group">
            <button type="submit" id="gardenMessageSubmit" class="btn btn-primary">{{ __('Send') }}</button>
            <span id="gardenMessageFeedback" class="ml-2"></span>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function(){
    const form = document.getElementById('gardenMessageForm');
    if (!form) return;

    form.addEventListener('submit', async function(e){
        e.preventDefault();
        const btn = document.getElementById('gardenMessageSubmit');
        const feedback = document.getElementById('gardenMessageFeedback');
        btn.disabled = true;
        feedback.textContent = '';

        const payload = {
            garden_id: document.getElementById('garden_id').value,
            type: document.getElementById('msg_type').value,
            message: document.getElementById('msg_text').value,
            _token: document.querySelector('input[name="_token"]').value
        };

        try {
            const res = await fetch("/api/v1/user/garden/message/store", {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: new URLSearchParams(payload)
            });

            const data = await res.json();
            if (res.ok && data?.status === 'success') {
                feedback.innerHTML = '<span class="text-success">' + (data?.message?.[0] ?? 'Sent') + '</span>';
                form.reset();
            } else {
                let msg = 'Error';
                if (data?.message) msg = Array.isArray(data.message) ? data.message.join(', ') : data.message;
                feedback.innerHTML = '<span class="text-danger">' + msg + '</span>';
            }
        } catch (err) {
            feedback.innerHTML = '<span class="text-danger">Network error</span>';
        } finally {
            btn.disabled = false;
        }
    });
});
</script>
