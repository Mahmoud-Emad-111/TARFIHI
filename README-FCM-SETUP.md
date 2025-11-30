FCM HTTP v1 Setup

1) Place your Firebase service account JSON on the server (recommended):

   - Save the file somewhere safe, e.g. `storage/app/firebase/service-account.json`.
   - Set `.env`:

FIREBASE_SERVICE_ACCOUNT_PATH="C:/full/path/to/storage/app/firebase/service-account.json"

2) Or, put the whole JSON in `.env` (not recommended for large JSON):

FIREBASE_SERVICE_ACCOUNT_JSON='{"type":"service_account", ... }'

3) (Optional) If you want to use legacy server key for quick testing, set:

FIREBASE_SERVER_KEY=AAAA...your_server_key_here

4) Migrate DB (to create `fcm_tokens` table):

```powershell
php artisan migrate
```

5) Admin UI: go to Admin -> Notifications and send a test notification. The system prefers the HTTP v1 flow (service account). If service account not configured, it falls back to legacy server-key.

6) Example Tinker tests:

```php
app()->make(\App\Services\FcmV1Service::class)->getAccessToken();
app()->make(\App\Services\FcmV1Service::class)->sendToTokenV1('FCM_DEVICE_TOKEN','Title','Body');
```

Security:
- Do NOT commit the service-account JSON to Git. Keep it outside the repo and set `FIREBASE_SERVICE_ACCOUNT_PATH`.
- Use proper file permissions.

If you want, I can also:
- Add a queued job and batch sender for large audiences.
- Add a small frontend (Firebase JS) example for web push + service worker.
