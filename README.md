
# (still under development)  

# Private Personal Journal

A private Laravel-powered publishing platform for personal essays, notes, reflections, and ideas. Users must register and activate their accounts before accessing journal content.

The platform includes an administration dashboard for managing publications, members, invitation keys, categories, tags, and other journal settings.

This project does not include a public marketplace or embedded tools.

## Features

- Private journal content accessible to activated members
- User registration and authentication
- Invitation key-based account activation
- Admin dashboard and role-based access control
- Create, edit, publish, and manage journal posts
- Markdown content support
- Featured images and image uploads
- Categories and tags
- Scheduled post publication
- Private and archived post statuses
- Automatic reading time calculation
- Post view tracking
- SEO and Open Graph metadata
- Contact message management
- Author profile management
- Password reset functionality

## Requirements

- PHP 8.2+
- Composer
- Node.js 20+
- npm
- SQLite or another Laravel-supported relational database

## Installation and Setup

### 1. Clone or Open the Project

Navigate to your project directory:

```powershell
cd C:\xampp\htdocs\codes\IVM.TOOLS
```

### 2. Install Dependencies

Install the PHP dependencies:

```powershell
composer install
```

Install the frontend dependencies:

```powershell
npm install
```

### 3. Configure the Environment

Create your environment configuration:

```powershell
Copy-Item .env.example .env
```

Generate the application key:

```powershell
php artisan key:generate
```

### 4. Build Frontend Assets

```powershell
npm run build
```

### 5. Set Up the Database

Run the database migrations and seeders:

```powershell
php artisan migrate --seed
```

The database seeder creates:

- Required invitation key: `one-two-three-four`
- Sample journal categories
- Placeholder journal posts

**Security note:** The application stores a password hash and keyed lookup digest for the invitation key, not its plain-text value. Keep your `APP_KEY` stable because invitation-key lookup digests depend on it.

### 6. Configure Storage

Create the public storage symbolic link:

```powershell
php artisan storage:link
```

### 7. Start the Application

```powershell
php artisan serve
```

Open the application in your browser:

```text
http://127.0.0.1:8000
```

## Account Activation

1. Register a new account.
2. Navigate to the account activation page.
3. Enter the seeded invitation key:

```text
one-two-three-four
```

4. Complete the activation process.
5. Access the private journal.

## Administrator Access

To grant your registered account administrator privileges, open Laravel Tinker:

```powershell
php artisan tinker
```

Update your account using:

```php
$user = App\Models\User::where('email', 'you@example.com')->firstOrFail();

$user->update([
    'role' => 'admin',
    'is_active' => true,
]);
```

Replace `you@example.com` with your registered email address.

Once activated as an administrator, access the dashboard at:

```text
/admin
```

### Admin Dashboard

Administrators can manage:

- Journal posts
- Registered members
- Invitation keys
- Categories
- Tags
- Contact messages
- Author profile

**Invitation key management:** Newly created admin invitation keys appear in plain text only once. Copy and securely store each key when it is generated. Stored hashes cannot recover the original plain-text keys.

## Database and Migration Notes

Migration `2026_12_27_000004_create_private_journal_tables` replaces the previous tools-marketplace database tables.

The migration removes the following marketplace-related tables and data:

- Marketplace listings
- Reviews
- Bookmarks
- Imports
- Reports
- Marketplace categories

**Important:** Back up your existing database before running migrations if you need to preserve previous marketplace data.

If you use MySQL or another supported database, configure the appropriate database connection and credentials in your `.env` file before migrating.

## Email Configuration

Configure the `MAIL_*` environment variables to enable password-reset email delivery.

By default, the local log mailer writes password-reset links to the Laravel application log instead of sending actual emails.

## Development

For frontend development, run the Vite development server in a separate terminal:

```powershell
npm run dev
```

Keep the Laravel application server running in another terminal:

```powershell
php artisan serve
```

### Running Tests

Execute the automated test suite:

```powershell
php artisan test
```

The tests cover:

- User registration and login
- Invitation-based account activation
- Invitation key usage limits
- Authentication and access control
- Journal post publishing
- Search and filtering
- Contact form submissions
- Administrator permissions

## Publishing and Content Management

Journal posts support the following publishing features:

| Feature | Description |
|---|---|
| Markdown | Write and format journal content |
| Featured Images | Upload and display post images |
| Categories | Organize journal entries |
| Tags | Add descriptive post labels |
| Scheduled Publishing | Schedule posts for future publication |
| Private Posts | Restrict post visibility |
| Archived Posts | Store unpublished or archived entries |
| Reading Time | Automatically calculate estimated reading time |
| View Counts | Track post views |
| SEO Metadata | Configure search engine metadata |
| Open Graph | Customize social sharing previews |

Uploaded images use Laravel's public filesystem disk.

Make sure the storage symbolic link exists:

```powershell
php artisan storage:link
```

## Production Deployment

Before deploying the application, configure the following production settings:

```env
APP_ENV=production
APP_DEBUG=false
```

### Production Checklist

- Use HTTPS.
- Configure a durable relational database.
- Set up a real email transport.
- Keep `APP_KEY` private and stable.
- Disable application debug mode.
- Protect administrator accounts.
- Configure persistent file storage and backups.
- Ensure uploaded files are accessible through the public storage link.

Never commit your production `.env` file or expose application secrets in your repository.

---

**Private Personal Journal**

A Laravel-powered space for publishing personal essays, reflections, notes, and ideas.
