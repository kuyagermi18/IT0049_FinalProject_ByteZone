# BYTEZONE – Computer Shop Management System

A web-based Point-of-Sale (POS) and inventory management system developed using the Laravel framework for **IT0049 – Web System Technologies**.

BYTEZONE is designed to streamline computer shop operations through centralized product, customer, staff, and sales management. It provides an organized interface for managing inventory, processing transactions, and monitoring sales history.

---

## Course Information

**Course Code:** IT0049  
**Course Title:** Web System Technologies  
**Project:** Midterm Project – The Complete Point-of-Sale System

This course enables students to gain an overview of web frameworks and the rapidly evolving technologies used to build modern web systems. Through guided modules, demonstrations, and technical activities, students develop database-backed applications using CodeIgniter 4 and Laravel, apply MVC architecture, routing, controllers, views, models, validation, authentication, file upload, email notification, and CRUD workflows, and employ industry-informed practices for secure and maintainable web applications.

## Project Overview

BYTEZONE is a computer shop management system that integrates essential POS functionalities into a single web application. It allows authorized staff members to manage products, maintain customer records, oversee staff accounts, process sales transactions, and monitor transaction history.

The system follows the Model-View-Controller (MVC) architectural pattern using Laravel and utilizes a MySQL relational database for data management.

## Features

### 1. Dashboard
- Centralized dashboard for accessing system modules.
- Quick navigation to major management functions.
- Overview of the system's main operations.

### 2. Product Management
- View the list of available products.
- Add new products.
- Update existing product information.
- Delete products.
- Upload and display product images.
- Manage product prices and stock quantities.

### 3. Customer Management
- View customer records.
- Add new customers.
- Update customer information.
- Delete customer records.
- Maintain customer contact details.

### 4. Staff Management
- View registered staff accounts.
- Add new staff members.
- Update staff information.
- Delete staff accounts.
- Upload and display staff profile avatars.
- Securely hash account passwords.

### 5. Sales Management
- Create and process sales transactions.
- Select products and assign customers.
- Specify product quantities.
- Automatically calculate transaction totals.
- Validate available product stock before processing a sale.
- Automatically deduct sold quantities from inventory.
- Prevent transactions that exceed available stock.

### 6. Sales History
- View recorded sales transactions.
- Review product and customer information.
- Identify the staff member responsible for each transaction.
- View quantities, total prices, and transaction dates.

### 7. Authentication and Security
- Secure login functionality.
- Restrict management pages to authenticated users.
- Validate user inputs.
- Secure password storage through hashing.
- Validate uploaded image files.
- Protect inventory integrity during sales processing.

## Technologies Used

| Technology | Purpose |
|---|---|
| PHP 8.2 | Backend programming language |
| Laravel 12 | Web application framework |
| MySQL | Relational database management |
| HTML5 | Web page structure |
| CSS3 | Styling and layout |
| Bootstrap 5 | Responsive user interface |
| JavaScript | Client-side interactivity |
| Bootstrap Icons | Interface icons |
| Git | Version control |
| GitHub | Source code repository |
| XAMPP | Local development environment |

## System Requirements

Before running the application, ensure that the following are installed:

- PHP 8.2 or higher
- Composer
- MySQL or MariaDB
- XAMPP
- Git
- Web browser

## Installation and Setup

Follow these instructions to run BYTEZONE on your local machine.

### 1. Clone the Repository

```bash
git clone https://github.com/kuyagermi18/IT0049_FinalProject_ByteZone.git
```

### 2. Navigate to the Project Directory

```bash
cd IT0049_FinalProject_ByteZone
```

### 3. Install Dependencies

```bash
composer install
```

### 4. Configure the Environment

Create your environment configuration file:

```bash
copy .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

### 5. Configure the Database

Create a MySQL database named:

```sql
CREATE DATABASE pos_system;
```

Update the database configuration in your `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pos_system
DB_USERNAME=root
DB_PASSWORD=
```

Import the provided database SQL file, if included in the repository. If the project uses Laravel migrations, execute:

```bash
php artisan migrate
```

### 6. Create the Storage Link

To make uploaded images accessible:

```bash
php artisan storage:link
```

### 7. Run the Application

```bash
php artisan serve
```

Open the application in your browser:

```text
http://127.0.0.1:8000
```

**Note:** If using XAMPP's PHP executable directly on Windows, you may run Artisan commands using:

```powershell
C:\xampp\php\php.exe artisan serve
```

## Project Structure

The application follows Laravel's MVC architecture.

```text
BYTEZONE/
│
├── app/
│   ├── Http/
│   │   └── Controllers/
│   └── Models/
│
├── database/
│   ├── migrations/
│   └── seeders/
│
├── public/
│   └── images/
│
├── resources/
│   └── views/
│       ├── auth/
│       ├── customers/
│       ├── dashboard/
│       ├── layouts/
│       ├── products/
│       ├── sales/
│       └── staff/
│
├── routes/
│   └── web.php
│
├── storage/
│
├── .env.example
├── artisan
├── composer.json
└── README.md
```

## Database Overview

The system manages the following primary entities:

| Entity | Description |
|---|---|
| Products | Stores product information, pricing, stock quantities, and images. |
| Customers | Stores customer names and contact information. |
| Users / Staff | Stores staff account information and authentication credentials. |
| Sales | Stores transaction records, products sold, customer references, staff references, quantities, and total prices. |

These entities support the system's product, customer, staff, inventory, and sales management workflows.

## Project Objectives

The development of BYTEZONE aims to:

1. Apply Laravel framework concepts in developing a database-backed web application.
2. Implement MVC architecture, routing, controllers, models, and views.
3. Develop complete CRUD operations for product, customer, and staff management.
4. Implement authentication and input validation.
5. Integrate file upload functionality for product images and staff avatars.
6. Develop a functional POS workflow that records transactions and updates inventory.
7. Apply secure and maintainable web development practices.

## Repository

**GitHub:**  
https://github.com/kuyagermi18/IT0049_FinalProject_ByteZone

## Developers

**Project:** BYTEZONE – Computer Shop Management System  
**Course:** IT0049 – Web System Technologies

---

*Developed as an academic project for IT0049 – Web System Technologies.*