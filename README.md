# PropertyHub

A full-stack real estate platform with property listings, agent profiles, and an admin dashboard.

 **Live demo:** https://propertyhub.nfy.fyi/?i=1

## Features
- Property listings with search and detail pages
- Agent profiles and agent detail pages
- Admin dashboard for managing listings and users
- User registration, login, and authentication
- Image uploads for property listings
- Inquiry and viewing request handling
- Favourites system

## Tech Stack
- **Frontend:** HTML5, CSS3, JavaScript
- **Backend:** PHP
- **Database:** MySQL

## Setup

1. Clone the repo
2. Copy `api/config.example.php` to `api/config.php`
3. Fill in your own database credentials in `api/config.php`
4. Import the database schema (see `/database` if included, or set up tables matching the queries in `/api`)
5. Serve the project through a PHP-enabled server (e.g. XAMPP, or PHP's built-in server: `php -S localhost:8000`)

## Note
`api/config.php` is gitignored and must be created locally from `api/config.example.php` — real credentials are never committed to this repo.
