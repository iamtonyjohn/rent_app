# Rent & Electricity Management System (Rent App)

A mobile-first and desktop-responsive web application built with Laravel 13, MySQL 8, and Bootstrap 5 to manage shared-house rent, electricity bills, member records, and payment tracking.

## Features
- **Role-Based Access:** Admin, Owner, Lead Member (house collector), and Member.
- **Effective-Dated House Rent:** Change rent for any month without overwriting old months. Supports fixed member shares + equal split.
- **Member Management:** Personal details, emergency contact, Aadhaar last 4 digits only, and private file uploads (masked Aadhaar & job letter).
- **Monthly Dues Generator:** Automatically splits rent and electricity bills equally among active members.
- **Payments:** Record full or partial payments, carry forward pending balances, auto-calculate Paid / Partial / Unpaid status.
- **Audit Logs & Soft Deletes:** Every payment edit/delete is logged.
- **PDF Reports (in progress):** House-wise and Member-wise date range reports.

## Tech Stack
- **Backend:** PHP 8.3+, Laravel 13
- **Database:** MySQL 8
- **Frontend:** Laravel Blade, Bootstrap 5 (CDN)
- **PDF:** barryvdh/laravel-dompdf

## Quick Setup (Local)
1. Clone or extract `rent-app.zip`
2. Run `composer install`
3. Copy `.env.example` to `.env` and set DB credentials (`DB_DATABASE=rent_app`)
4. Import `rent_app.sql` or run `php artisan migrate:fresh`
5. Run `php artisan serve`
6. Login default Admin: Phone `9999999999`, Password `password`

## Security Notes
- Never commit `.env` or `/storage/app/private` to Git.
- Aadhaar is stored as last 4 digits only. Uploaded files are kept in private storage and downloadable only by Admin or the owning member.
