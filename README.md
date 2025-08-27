# Event Management System (Laravel + Tailwind)

## Project Overview

This is a **Laravel-based Event Management System** with **role-based access** using **Laravel Breeze** for authentication. The system allows **admins** to manage events (CRUD) and **users** to view and register for events. **Tailwind CSS** is used for modern, responsive UI styling.

---

## Features

### Admin

* Dashboard for managing all events.
* Create, Read, Update, Delete (CRUD) operations on events.
* Event fields:

  * Title
  * Description
  * Location
  * Start Date & Time
  * End Date & Time
* Pagination for event listings.
* Responsive UI styled with Tailwind CSS.

### User

* View all available events.
* Register for events.
* "My Events" page to see registered events.
* Display a **Registered** badge if the user already registered for an event.
* Pagination for events.

---

## Database Structure

### Tables

#### `users`

* `id`
* `name`
* `email`
* `password`
* `role` (admin / user)

#### `events`

* `id`
* `title`
* `description`
* `location`
* `start_date` (datetime)
* `end_date` (datetime)
* `created_at`
* `updated_at`

#### `event_user` (Pivot Table)

* `id`
* `user_id`
* `event_id`
* `created_at`

---

## Installation

1. Clone the repository:

```bash
git clone <repository_url>
```

2. Navigate to the project directory:

```bash
cd event-management-system
```

3. Install dependencies:

```bash
composer install
npm install
```

4. Copy `.env` file and generate app key:

```bash
cp .env.example .env
php artisan key:generate
```

5. Configure database settings in `.env` file.

6. Run migrations:

```bash
php artisan migrate
```

7. Start development server:

```bash
php artisan serve
```

---

## Routes

* Admin Routes:

  * `/admin/events` - List all events
  * `/admin/events/create` - Add new event
  * `/admin/events/{id}/edit` - Edit event

* User Routes:

  * `/events` - List all events
  * `/events/register/{id}` - Register for event
  * `/my-events` - View registered events

---

## UI/UX

* Modern, responsive design using Tailwind CSS.
* Admin and User dashboards.
* Registration badge for already registered events.
* Easy navigation and pagination for event listings.

---

## Future Improvements

* Email notifications on event registration.
* Event search and filter functionality.
* Export events to PDF or Excel.
* User profile management.
* Role-based permissions using Laravel Gates and Policies.

---

## Author

* **Bhargav Balva**
* GitHub: https://github.com/BhargavBalva
* Email: [132bhargavbalva@gmail.com]
