# Laravel JWT Login API

REST API Login System menggunakan Laravel dan JWT Authentication (`tymon/jwt-auth`).

## 🚀 Features

- Register User
- Login User (JWT Token)
- Get Profile (Protected Route)
- Logout
- Request Validation
- Password Hashing
- JWT Authentication
- Proper JSON Response

---

# 🛠 Tech Stack

- Laravel
- MySQL
- JWT Auth (tymon/jwt-auth)

---

# ⚙️ Installation Guide

## 1️⃣ Clone Repository

```bash
git clone https://github.com/USERNAME/jwt-login-api.git
cd jwt-login-api

2️⃣ Install Dependencies
composer install
3️⃣ Setup Environment File

Copy .env.example menjadi .env

cp .env.example .env

Generate app key:

php artisan key:generate
4️⃣ Setup Database

Edit file .env

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=jwt_login
DB_USERNAME=root
DB_PASSWORD=

Buat database di MySQL:

CREATE DATABASE jwt_login;
5️⃣ Run Migration
php artisan migrate
6️⃣ Generate JWT Secret
php artisan jwt:secret
▶️ Run Server
php artisan serve

Server akan berjalan di:

http://127.0.0.1:8000
📮 API Endpoints

Base URL:

http://127.0.0.1:8000/api
🟢 1. Register

POST /register

Body (JSON)
{
  "name": "Ahmad",
  "email": "ahmad@mail.com",
  "password": "password123",
  "password_confirmation": "password123"
}
Success Response (201)
{
  "success": true,
  "message": "Register berhasil",
  "token": "JWT_TOKEN",
  "token_type": "Bearer"
}
🔵 2. Login

POST /login

Body (JSON)
{
  "email": "ahmad@mail.com",
  "password": "password123"
}
Success Response
{
  "success": true,
  "message": "Login berhasil",
  "token": "JWT_TOKEN",
  "token_type": "Bearer",
  "expires_in": 3600
}
Failed Response (401)
{
  "success": false,
  "message": "Email atau password salah"
}
🟣 3. Get Profile (Protected)

GET /profile

Header
Authorization: Bearer {your_token}
Response
{
  "success": true,
  "data": {
    "id": 1,
    "name": "Ahmad",
    "email": "ahmad@mail.com"
  }
}
🔴 4. Logout

POST /logout

Header
Authorization: Bearer {your_token}
Response
{
  "success": true,
  "message": "Logout berhasil"
}
