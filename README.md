# Online Clinic Appointment System

This repository is organized into a backend Laravel API/full backend and a plain HTML/CSS/JS frontend.

## Structure

- `backend/` = Laravel API/full backend
- `frontend/` = plain HTML/CSS/JS frontend

## Backend setup

1. `cd backend`
2. `composer install`
3. `cp .env.example .env`
4. `php artisan key:generate`
5. create MySQL database
6. update `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` in `.env`
7. `php artisan migrate:fresh --seed`
8. `php artisan serve`

## Frontend usage

- open `frontend/index.html` in browser
- or use VS Code Live Server

## API base URL

`http://127.0.0.1:8000`

## Important API endpoints

- `GET /appointments`
- `POST /appointments`
- `GET /appointments/{id}`
- `PUT /appointments/{id}`
- `DELETE /appointments/{id}`
- `GET /available-slots`

## Test command

- `php artisan test`
