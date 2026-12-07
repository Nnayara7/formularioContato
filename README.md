# formulário de contato

A contact form with a file upload, built with **Laravel 13**. A visitor sends their name,
e-mail, phone, a message and a file. The message is saved, the file is stored privately, and
the team gets an e-mail they can reply to directly.

I first built this in 2020 on Laravel 7 as a hiring exercise, and rewrote it in 2026. The
[original](https://github.com/Nnayara7/formularioContato/tree/e207d1c) is still in the
history, and the [comparison](#what-changed-from-the-2020-version) at the end shows what
changed.

## How it works

```
POST /contato
  → throttle:contact            5 per minute per IP
  → StoreContactMessageRequest  normalise the phone, validate, errors in Portuguese
  → SubmitContactMessage        store the file → save the row → queue the e-mail
  → redirect back with a success message
```

- **`SubmitContactMessage`** (`app/Actions`) holds the use case, so the controller is three
  lines. If saving the row fails, the uploaded file is deleted: there's never a file without
  a row.
- **Phones are normalised before validation.** `(62) 99999-0000`, `+55 62 99999-0000` and
  `62999990000` are all stored as `62999990000`. Then one rule checks the area code plus an
  8-digit landline or a 9-digit mobile number.
- **Uploads** must be PDF, DOC, DOCX, TXT or ODT, up to 500 KB, checked by content and not
  just by extension. They go to a private disk under a random name, and the original name is
  kept only for the e-mail attachment.
- **The e-mail is queued** (`ShouldQueue`), so a slow SMTP server doesn't slow the form
  down. It has `Reply-To` set to the sender and the file attached.
- **The recipient comes from `CONTACT_RECIPIENT`.** If it's missing, the app fails loudly
  instead of silently dropping messages.
- The IP address comes from `$request->ip()`, which honours trusted proxies. The client can't
  forge it with an `X-Forwarded-For` header.

## Run it

```bash
composer run setup        # install, .env, app key, SQLite migrations
php artisan serve         # http://127.0.0.1:8000
php artisan queue:work    # in another terminal, to send the queued e-mails
```

By default, e-mails are written to `storage/logs/laravel.log` (`MAIL_MAILER=log`). Set the
`MAIL_*` variables and `CONTACT_RECIPIENT` in `.env` to send real ones.

## Quality checks

```bash
php artisan test               # 20 tests: happy path, validation, uploads, rollback, rate limit, e-mail
vendor/bin/phpstan analyse     # Larastan, level 8
vendor/bin/pint --test         # code style
```

CI runs all three on PHP 8.4 and 8.5.

## What changed from the 2020 version

| 2020 | Now |
|---|---|
| Recipient and sender e-mail hard-coded in the controller and the mailable | `CONTACT_RECIPIENT` and `MAIL_FROM_*` in `.env` |
| Personal data in tests and seeders | Fictional data |
| `_construct` (one underscore) and `$this->fomulario`: the dependency was never injected | Constructor property promotion, and an action injected by the container |
| The IP was read from `HTTP_CLIENT_IP` / `X-Forwarded-For`, which any client can forge | `$request->ip()` with trusted proxies |
| `phone` rule `numeric\|min: 11` checked the *value* was ≥ 11, not the length | Normalised and validated as a Brazilian number |
| The file was stored before the database insert, and a failed insert left it orphaned | The file is deleted if the insert fails |
| The e-mail was sent synchronously with the whole `Request` object | A queued mailable with the saved model, `Reply-To` and the attachment |
| No protection against spam | Rate limited to 5 messages per minute per IP |
| One test checked `$fillable`; the browser test needed a real CV file on disk | 20 feature tests with fake storage and mail |
| Laravel 7, PHP 7.2 | Laravel 13, PHP 8.3+, Larastan level 8, Pint, CI |
