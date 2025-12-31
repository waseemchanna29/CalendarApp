# 📅 Google Calendar Laravel Application

A modern web application built with Laravel that seamlessly integrates with Google Calendar API, allowing users to manage their calendar events through a clean and intuitive interface.

![Laravel](https://img.shields.io/badge/Laravel-11.x-red?style=flat-square&logo=laravel)
![PHP](https://img.shields.io/badge/PHP-8.2+-blue?style=flat-square&logo=php)
![License](https://img.shields.io/badge/License-MIT-green?style=flat-square)

## ✨ Features

- 🔐 **Google OAuth 2.0 Authentication** - Secure login with Google SSO
- 📝 **Event Management** - Create, read, update, and delete calendar events
- 🔄 **Real-time Sync** - All changes sync instantly with Google Calendar
- 👥 **Event Attendees** - Add multiple attendees to events
- 📍 **Location Support** - Add location details to events
- ⏰ **Smart Reminders** - Automatic email and popup reminders
- 🔔 **Token Auto-Refresh** - Seamless token management without user intervention
- 📱 **Responsive Design** - Works perfectly on desktop and mobile devices

## 🛠️ Tech Stack

### Backend
- **Framework**: Laravel 11.x
- **PHP Version**: 8.2+
- **Authentication**: Laravel Socialite
- **Google Integration**: Google API Client (google/apiclient)

### Frontend
- **CSS Framework**: Tailwind CSS
- **Template Engine**: Blade

### APIs & Services
- Google Calendar API v3
- Google OAuth 2.0
- Google+ API

### Database
- MySQL / PostgreSQL / SQLite (configurable)

## 📋 Prerequisites

Before you begin, ensure you have the following installed:

- PHP >= 8.2
- Composer
- Node.js & NPM (for asset compilation)
- MySQL / PostgreSQL / SQLite
- Google Cloud Console account

## 🚀 Installation

### 1. Clone the Repository

```bash
git clone https://github.com/yourusername/google-calendar-app.git
cd google-calendar-app
```

### 2. Install Dependencies

```bash
composer install
npm install
```

### 3. Environment Setup

```bash
cp .env.example .env
php artisan key:generate
```

### 4. Configure Database

Edit `.env` file with your database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=calendar_app
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Google Cloud Console Setup

1. Go to [Google Cloud Console](https://console.cloud.google.com/)
2. Create a new project
3. Enable the following APIs:
   - Google Calendar API
   - Google+ API
4. Create OAuth 2.0 credentials:
   - Application type: Web application
   - Authorized redirect URIs: `http://localhost:8000/auth/google/callback`
5. Copy Client ID and Client Secret

### 6. Configure Google OAuth

Add to your `.env` file:

```env
GOOGLE_CLIENT_ID=your_client_id_here
GOOGLE_CLIENT_SECRET=your_client_secret_here
GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google/callback
```

### 7. Run Migrations

```bash
php artisan migrate
```

### 8. Start the Application

```bash
php artisan serve
```

Visit `http://localhost:8000` in your browser.

## 🔧 Configuration

### Google OAuth Scopes

The application requests the following permissions:

- `openid` - User identity
- `profile` - Basic profile information
- `email` - Email address
- `https://www.googleapis.com/auth/calendar.events` - Calendar event management

### Adding Test Users (Development)

During development, your app is in "Testing" mode. Add test users:

1. Go to Google Cloud Console
2. Navigate to: **APIs & Services** → **OAuth consent screen**
3. Scroll to **Test users** section
4. Click **+ ADD USERS**
5. Add Gmail addresses for testing
6. Click **SAVE**

## 📁 Project Structure

```
google-calendar-app/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── Auth/
│   │       │   └── GoogleController.php
│   │       └── CalendarController.php
│   ├── Models/
│   │   └── User.php
│   └── Services/
│       └── GoogleCalendarService.php
├── resources/
│   └── views/
│       ├── auth/
│       │   └── login.blade.php
│       ├── calendar/
│       │   └── index.blade.php
│       ├── dashboard.blade.php
│       └── welcome.blade.php
├── routes/
│   └── web.php
└── database/
    └── migrations/
```

## 🎯 Usage

### Creating an Event

1. Login with your Google account
2. Navigate to the Calendar page
3. Fill in the event details:
   - Event title (required)
   - Description
   - Start date & time (required)
   - End date & time (required)
   - Location (optional)
   - Attendees (optional, comma-separated emails)
4. Click "Create Event"

### Viewing Events

All upcoming events are displayed on the calendar page, synced in real-time from your Google Calendar.

### Editing Events

Click on any event to edit its details and save changes.

### Deleting Events

Use the delete button on any event to remove it from your calendar.

## 🔐 Security Features

- ✅ OAuth 2.0 authentication
- ✅ Secure token storage (encrypted in database)
- ✅ Automatic token refresh
- ✅ CSRF protection (Laravel built-in)
- ✅ Input validation and sanitization
- ✅ SQL injection protection (Eloquent ORM)

## 🧪 Testing

```bash
# Run tests
php artisan test

# Run with coverage
php artisan test --coverage
```

## 📝 API Endpoints

### Authentication Routes

- `GET /login` - Show login page
- `GET /auth/google` - Redirect to Google OAuth
- `GET /auth/google/callback` - Handle Google callback
- `POST /logout` - Logout user

### Calendar Routes (Protected)

- `GET /calendar` - List all events
- `POST /calendar/create` - Create new event
- `GET /calendar/{eventId}/edit` - Show edit form
- `PUT /calendar/{eventId}` - Update event
- `DELETE /calendar/{eventId}` - Delete event

## 🤝 Contributing

Contributions are welcome! Please follow these steps:

1. Fork the repository
2. Create a new branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add some amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## 🐛 Known Issues

- Refresh token may not be provided on first login (requires `prompt=consent`)
- Google API rate limits apply (check Google's quota limits)

## 📄 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## 👨‍💻 Author

Your Name
- GitHub: [@yourusername](https://github.com/yourusername)
- Email: your.email@example.com

## 🙏 Acknowledgments

- [Laravel](https://laravel.com/) - The PHP Framework
- [Google Calendar API](https://developers.google.com/calendar) - Calendar integration
- [Tailwind CSS](https://tailwindcss.com/) - Utility-first CSS framework
- [Laravel Socialite](https://laravel.com/docs/socialite) - OAuth authentication

## 📚 Documentation

For more detailed information, check out:

- [Laravel Documentation](https://laravel.com/docs)
- [Google Calendar API Documentation](https://developers.google.com/calendar/api/guides/overview)
- [Laravel Socialite Documentation](https://laravel.com/docs/socialite)

## 💬 Support

If you have any questions or need help, please:

1. Check the [Issues](https://github.com/yourusername/google-calendar-app/issues) page
2. Create a new issue if your problem isn't already listed
3. Provide detailed information about your problem

---

⭐ If you found this project helpful, please consider giving it a star!

Made with ❤️ using Laravel
