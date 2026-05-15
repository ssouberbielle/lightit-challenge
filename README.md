# Light-It Patient Registration API

> Screenshots of the working API (requests, validation errors, Mailtrap email delivery and PostgreSQL data) are available in the [Screenshots](#screenshots) section.

## Architecture Decisions

### Notification system over Jobs + Mail

The challenge requires SMS support within two months. Instead of using a basic `Job` + `Mailable` approach, I used Laravel's `Notification` system, which is channel-agnostic by design.

Adding SMS in the future only requires:
1. Adding the SMS channel to the `via()` method in `PatientRegistered`
2. Implementing the corresponding `toVonage()` (or equivalent) method

No changes needed in the controller, model, or routes.

### Asynchronous email delivery

The confirmation email is dispatched via Laravel's database queue (`QUEUE_CONNECTION=database`). The API returns `201` immediately after saving the patient — the queue worker handles email delivery in the background.

### File storage

Document photos are stored in `storage/app/public/patients-doc-photos/` using Laravel's filesystem abstraction. Only the relative path is stored in the database, keeping the storage layer swappable (local → S3) without schema changes.

---

## Setup

### Requirements

- Docker
- Docker Compose

### Steps

1. Clone the repository.

2. Copy the environment file and fill in your Mailtrap credentials:

```bash
cp .env.example .env
```

3. Install dependencies:

```bash
docker run --rm -v $(pwd):/app composer install --no-interaction --prefer-dist
```

4. Start the containers:

```bash
docker compose up -d --build
```

5. Generate the application key:

```bash
docker compose exec app php artisan key:generate
```

6. Run the migrations:

```bash
docker compose exec app php artisan migrate
```

The API is now available at `http://localhost:8000`.

---

## Mailtrap Sandbox Configuration

Email delivery uses [Mailtrap](https://mailtrap.io) as a sandbox SMTP server — no real emails are sent.

1. Create a free account at mailtrap.io
2. Go to **Email Testing → My Sandbox → SMTP Settings**
3. Select **Laravel** from the integrations dropdown
4. Copy the credentials into your `.env`:

```env
MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_mailtrap_username
MAIL_PASSWORD=your_mailtrap_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@lightit.io"
MAIL_FROM_NAME="LightIt Patient System"
```

5. Restart the containers to apply the new credentials:

```bash
docker compose down && docker compose up -d
```

---

## Screenshots

### 201 Created — Patient registered

![201 response](docs/201-response.png)

### Confirmation email — Mailtrap inbox

![Mailtrap email](docs/mailtrap-email.png)

### 422 Validation error — Email already taken

![422 email taken](docs/422-email-taken.png)

### 422 Validation error — Required field missing

![422 name required](docs/422-name-required.png)

### 422 Validation error — Multiple errors (invalid email + missing phone)

![422 multiple errors](docs/422-multiple-errors.png)

### 422 Validation error — Fields exceeding max length (name + phone)

![422 max length](docs/422-max-length.png)

### PostgreSQL — patients table

![PostgreSQL patients table](docs/db-patients.png)




