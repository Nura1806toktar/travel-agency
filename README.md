# Tour Agency Management System

Admin panel for managing tourism business data built with Laravel.

This project allows administrators to manage countries, cities, hotels, tours, clients and employees in a tourism company system.

---

## Features

* Countries management (create, edit, delete)
* Cities management
* Hotels management
* Tours management
* Clients management
* Employees management
* Search functionality
* Faker data seeding for testing

---

## Tech Stack

* PHP
* Laravel
* MySQL
* Blade
* Faker
* Bootstrap

---

## Project Structure

Main modules of the system:

* Countries
* Cities
* Hotels
* Tours
* Clients
* Employees

Each module supports full CRUD operations.

---

## Screenshots

### Countries page

![Countries](screenshots/countries.png)

### Cities page

![Cities](screenshots/cities.png)

### Tours page

![Tours](screenshots/tours.png)

---

## Installation

Clone the repository:

```
git clone https://github.com/Nura1806toktar/travel-agency.git
```

Go to project folder:

```
cd travel-agency
```

Install dependencies:

```
composer install
```

Create environment file:

```
cp .env.example .env
```

Generate application key:

```
php artisan key:generate
```

Run migrations and seed database:

```
php artisan migrate --seed
```

Start the server:

```
php artisan serve
```

Open in browser:

```
http://127.0.0.1:8000
```

---

## Notes

This project was created as a learning project for practicing Laravel backend development.

Authentication system is not implemented yet.

---

## Author

**Sultan Beibarys**

Junior Backend Developer

