# 🎫 Concert Ticket API

REST API untuk sistem pemesanan tiket konser yang dibangun menggunakan Laravel.

Project ini dibuat untuk mempelajari pembuatan REST API, authentication, database relationship, validasi, dan pengelolaan pemesanan tiket.

## ✨ Features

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

## 🛠️ Tech Stack

- Laravel
- PHP
- MySQL
- Laravel Sanctum
- Postman

## 🔐 Authentication

API menggunakan Laravel Sanctum untuk authentication.

Endpoint yang membutuhkan authentication harus menggunakan:

```text
Authorization: Bearer <token>