# Apex Rental System
A comprehensive vehicle rental platform built with Laravel that enables customers to rent vehicles, owners to manage their fleets, and administrators to oversee the entire system.

##  Table of Contents

- [Features](#-features)
- [Team & Responsibilities](#-team--responsibilities)
- [Project Structure](#-project-structure)
- [Installation](#-installation)
- [Technical Stack](#-technical-stack)
- [Contributing](#-contributing)
- [Support](#-support)

## 🚀 Features

###  Multi-role Authentication System
- **Customers** - Browse available vehicles and make bookings
- **Owners** - Manage vehicle fleet and view customer bookings
- **Administrators** - Oversee all users, vehicles, and platform operations

###  Core Functionality
- Vehicle listing and management
- Booking system with availability tracking
- User profile management
- Contact and feedback forms
- Role-based access control
- Image upload for vehicles
- Responsive design for all devices using Bootstrap and Tailwind CSS

## Team & Responsibilities

###  Khai - Frontend & User Interface
**Main Responsibilities:**
- Create main homepage layout (Home, About, Contact, Feedback)
- Build navigation between all pages
- Contact form implementation with database storage
- Feedback form implementation with database storage
- Customer dashboard profile management
- Password reset/change functionality

**Key Files Created:**
resources/views/
├── home.blade.php
├── about.blade.php
├── contact.blade.php
├── feedback.blade.php
└── profile/

app/Http/Controllers/
├── ContactController.php
├── FeedbackController.php
└── ProfileController.php

app/Models/Feedback.php


### Shirish - Authentication & Admin System
**Main Responsibilities:**
- Design Admin Dashboard UI
- User Management system (View all users, Delete users)
- Multi-role registration and login system
- Role-based redirects after authentication
- Laravel Blade templates with authorization checks

**Key Files Created:**
resources/views/
├── dashboard/admin.blade.php
└── auth/
├── login.blade.php
├── register.blade.php
├── forgot-password.blade.php
└── reset-password.blade.php

app/Http/Controllers/
├── Auth/
└── AdminDashboardController.php

app/Http/Middleware/


###  Shreya - Vehicle Management
**Main Responsibilities:**
- Design Owner Dashboard layout
- Complete Vehicle CRUD operations
- Vehicle image upload functionality
- Edit and Delete vehicle operations
- Admin vehicle management (view all, delete if needed)

**Key Files Created:**
resources/views/
├── dashboard/owner.blade.php
└── owner/
├── addCar.blade.php
└── editCar.blade.php

app/Http/Controllers/
├── OwnerDashboardController.php


app/Models/Vehicle.php
database/migrations/2025_03_31_035433_create_vehicles_table.php


###  Taslima - Booking System
**Main Responsibilities:**
- Design Customer Dashboard layout
- Complete Booking System
- Vehicle availability viewing
- Booking creation and history
- Owner view of customer bookings

**Key Files Created:**
resources/views/dashboard/customer.blade.php
app/Http/Controllers/CustomerController.php
app/Models/Booking.php
database/migrations/2025_03_31_040231_create_bookings_table.php


## 📸 Screenshots

### Homepage
![Homepage](./screenshots/homepage.png)

### Dashboard Views
| Admin Dashboard | Owner Dashboard | Customer Dashboard |
|-----------------|-----------------|-------------------|
| ![Admin Dashboard](./screenshots/admin-dashboard.png) | ![Owner Dashboard](./screenshots/owner-dashboard.png) | ![Customer Dashboard](./screenshots/customer-dashboard.png) |

### Authentication Pages
| Login | Register 
|-------|----------
| ![Login](./screenshots/login.png) | ![Register](./screenshots/register.png) 

### Vehicle Management
| Add Vehicle | Edit Vehicle 
|-------------|--------------
| ![Add Vehicle](./screenshots/add-vehicle.png) | ![Edit Vehicle](./screenshots/edit-vehicle.png) 

### Booking System
 Booking History 
|--------------|
 ![Booking History](./screenshots/booking-history.png) 

### User Management
|Profile Management | Feedback System |
|-------------------|----------------|
 ![Profile Management](./screenshots/profile-management.png) | ![Feedback System](./screenshots/feedback-system.png) 

 
## 🛠 Technical Stack

- **Backend Framework:** Laravel 9.x+
- **Frontend:** Blade Templates, Bootstrap 5, Tailwind CSS
- **Database:** MySQL
- **Authentication:** Laravel Breeze
- **File Storage:** Local filesystem
- **PHP Version:** 8.1+
- **Composer** for dependency management
- **Bootstrap Icons** for UI icons
- **JavaScript** for interactive features

### Frontend Technologies Used:
- **Bootstrap 5** - Main CSS framework for responsive layout and components
- **Tailwind CSS** - Utility-first CSS framework for custom styling
- **Blade Templates** - Laravel's templating engine
- **JavaScript** - For dynamic interactions
- **Bootstrap Icons** - For consistent iconography


## 🚀 Installation

### Prerequisites
- PHP 8.1 or higher
- Composer
- MySQL Database
- Web Server (Apache)

### Step-by-Step Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/your-username/apex-rental-system.git
   cd apex-rental-system
2.Install PHP dependencies
composer install

3. Install NPM dependencies
   npm install

4. Environment Configuration
   cp .env.example .env
php artisan key:generate

5. Configure Database
Edit .env file with your database credentials:

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=root
DB_PASSWORD=""

6. Run Database Migrations
   php artisan migrate

7. Seeding Sample Data
   php artisan db:seed

8. Build Frontend Assets
   npm run dev

9. Create Storage Link
php artisan storage:link

10. Run Development Server
php artisan serve

11. Access the Application
Open your browser and navigate to http://localhost:8000

🎨 UI Framework Integration
Bootstrap 5
The project utilizes Bootstrap 5 for:

Responsive grid system

Navigation components

Form styling and validation

Modal dialogs

Button styles

Card layouts

Utility classes

Tailwind CSS
Used for:

Custom component styling

Utility-first CSS approach

Custom design elements

Component-specific styling

Example Bootstrap Components Used:
Navbars and navigation

Cards for vehicle displays

Modals for forms and confirmations

Forms with validation states

Buttons and button groups

Grid system for responsive layouts

🔐 Default User Roles
Admin - Full system access and user management

Owner - Vehicle management and booking views

Customer - Vehicle browsing and booking capabilities

   
