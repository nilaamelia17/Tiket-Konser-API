# Sistem Tiket Konser API

REST API untuk sistem pemesanan tiket konser yang dibangun menggunakan Laravel.

Project ini dibuat sebagai bahan pembelajaran backend development, khususnya dalam pembuatan REST API, authentication, database relationship, validasi data, pengelolaan database, dan sistem pemesanan tiket.

## Fitur

- User Registration & Login
- Authentication menggunakan Laravel Sanctum
- Event Management
- Ticket Management
- Order Management
- Ticket Quota Management
- Automatic Total Price Calculation
- User-specific Orders
- Order Validation
- Protected Order Access

## Tech Stack

- Laravel
- PHP
- MySQL
- Laravel Sanctum
- Postman

## Authentication

API menggunakan Laravel Sanctum untuk authentication.
Endpoint yang membutuhkan authentication harus menggunakan:

```text
Authorization: Bearer <token>