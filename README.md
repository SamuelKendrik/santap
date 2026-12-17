# Santap — Healthy Meals Every Day

**Santap** is a Laravel-based healthy meal subscription platform designed to make daily meal planning easier and more convenient. Users can create personalized meal plans based on their food preferences, dietary restrictions, allergies, and budget.

The platform provides a 30-day meal subscription with three meals per day, allowing users to preview their complete meal schedule before confirming their subscription.

---

## Project Overview

Santap aims to simplify healthy eating by combining personalized meal recommendations, subscription management, and meal scheduling in one web application.

Users can interact with the platform, set their food preferences, generate a personalized meal plan, and manage their daily meal schedule through a centralized dashboard.

## Main Features

### 1. User Authentication
- User registration and login.
- Secure authentication using Laravel.
- Separate access for customers and administrators.
- Role-based access control.

### 2. Personalized Food Preferences
Users can configure their preferences to receive more relevant meal recommendations.

Available preference settings include:
- Food preferences.
- Dietary restrictions.
- Food allergies.
- Food goals.
- Other meal-related preferences.

Food preferences are used by the recommendation system when generating meal plans.

### 3. Santap Chat
A conversational assistant that helps users select their meal subscription plan and provide the information needed to generate a personalized meal plan.

The chatbot collects relevant user preferences and helps guide users through the meal-planning process.

### 4. Meal Recommendation System
Santap recommends meals based on user preferences and available menu information.

The recommendation process considers:
- Food preferences.
- Dietary restrictions.
- Allergies.
- Meal categories.
- Subscription tier and price range.

### 5. 30-Day Meal Subscription
Santap offers three subscription tiers:

| Plan | Description |
|---|---|
| Affordable | More budget-friendly meal selections |
| Regular | Balanced meal selections |
| Premium | Higher-priced meal selections |

Each subscription includes:
- 30 days of meals.
- 3 meals per day.
- 90 meals in total.

### 6. Meal Plan Preview
Before confirming a subscription, users can preview their complete 30-day meal plan.

The preview includes:
- Breakfast.
- Lunch.
- Dinner.
- Daily meal schedules.
- Meal information and pricing.

Users can review all 90 meals before proceeding to checkout and approval.

Once a meal plan has been approved, its meals cannot be changed.

### 7. Dashboard
The customer dashboard provides an overview of their subscription and meal activities.

It includes:
- Subscription information.
- Meal statistics.
- Today's meal schedule.
- Recommended menus.
- Quick navigation to other features.

### 8. Meal Calendar
Users can view their meal schedules through a calendar interface.

This helps users track their daily meals throughout their subscription period.

### 9. Customer Support
Users can create support tickets and communicate with the support team.

Administrators can access the support management area to review and respond to customer requests.

### 10. Account Settings
Users can manage their account and delivery information through the settings page.

Certain preference and account changes are subject to a seven-day cooldown.

---

## Technologies Used

| Technology | Purpose |
|---|---|
| PHP | Backend programming language |
| Laravel 13 | Web application framework |
| MySQL | Relational database |
| HTML5 | Web page structure |
| CSS3 | Styling and responsive interface |
| JavaScript | Frontend interactions |
| Blade | Laravel templating engine |
| Composer | PHP dependency management |
| NPM | Frontend package management |
| Vite | Frontend asset bundling |
| Git & GitHub | Version control and project hosting |

---

## System Architecture

Santap follows Laravel's MVC (Model-View-Controller) architecture.

```text
Santap/
│
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   └── Middleware/
│   │
│   ├── Models/
│   │
│   └── Services/
│       ├── MealPlanGeneratorService.php
│       ├── MealPlanService.php
│       └── MenuRecommendationService.php
│
├── bootstrap/
│
├── config/
│
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
│
├── public/
│   └── css/
│
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
│
├── routes/
│   └── web.php
│
├── storage/
│
├── tests/
│
├── composer.json
├── package.json
└── vite.config.js
```

### Important Application Components

- **Controllers:** Handle incoming requests and coordinate application operations.
- **Models:** Represent database entities such as users, menus, subscriptions, and meal plans.
- **Services:** Contain the core business logic for meal recommendations and meal plan generation.
- **Migrations:** Define the database structure.
- **Seeders:** Populate the database with initial menu and ingredient data.
- **Blade Views:** Render the application's user interface.

---

## Database Overview

The application uses MySQL to store user information, menu data, preferences, subscriptions, and meal schedules.

Main database entities include:

| Entity | Description |
|---|---|
| Users | Customer and administrator accounts |
| Menus | Available food menus |
| Ingredients | Ingredients used in menus |
| Food Preferences | User dietary preferences |
| User Allergies | User allergy information |
| Subscriptions | Customer subscription records |
| Orders | Subscription order information |
| Meal Plans | Generated subscription meal plans |
| Meal Plan Items | Individual meals within a meal plan |
| Meal Schedules | Scheduled daily meals |
| Chat Conversations | Chatbot conversation records |
| Chat Messages | Individual chatbot messages |
| Support Tickets | Customer support requests |
| Support Messages | Messages exchanged through support tickets |

Database relationships are managed using Laravel Eloquent models and migrations.

---

## Installation and Setup

Follow these steps to run Santap locally.

### Requirements

- PHP 8.2 or newer.
- Composer.
- MySQL.
- Node.js and NPM.
- Git.

### 1. Clone the Repository

```bash
git clone https://github.com/SamuelKendrik/santap.git
```

Navigate into the project:

```bash
cd santap
```

### 2. Install PHP Dependencies

```bash
composer install
```

### 3. Install Frontend Dependencies

```bash
npm install
```

### 4. Configure Environment Variables

Create your local environment file:

**Windows:**
```cmd
copy .env.example .env
```

**macOS / Linux:**
```bash
cp .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

### 5. Configure the Database

Create a MySQL database named:

```text
santap_db
```

Update the database configuration in your `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=santap_db
DB_USERNAME=root
DB_PASSWORD=
```

Change the username and password according to your local MySQL configuration.

### 6. Run Database Migrations and Seeders

```bash
php artisan migrate --seed
```

This creates the database tables and populates the initial application data.

### 7. Build Frontend Assets

```bash
npm run build
```

### 8. Start the Laravel Development Server

```bash
php artisan serve
```

Open the application in your browser:

```text
http://127.0.0.1:8000
```

---

## Subscription Workflow

The main customer workflow is:

1. Register or log in to Santap.
2. Access the Santap Chat assistant.
3. Select a subscription tier.
4. Provide food preferences and dietary information.
5. Generate a personalized 30-day meal plan.
6. Preview all 90 meals.
7. Proceed to checkout.
8. Submit the subscription for approval.
9. Access the approved meal schedule through the dashboard and calendar.

**Important business rules:**
- Every subscription covers 30 days.
- Every day contains exactly three meals.
- Each meal plan contains exactly 90 meals.
- Users can preview their complete meal plan before checkout.
- Approved meal plans cannot be modified.
- Food preference changes are restricted while an active subscription exists.
- Certain settings changes have a seven-day cooldown.

---

## User Interface

Santap uses a clean, modern interface with a natural green and cream color palette.

The design focuses on:
- Simple navigation.
- Readable typography.
- Responsive layouts.
- Clear subscription information.
- Easy-to-understand meal schedules.

The interface uses DM Sans and Playfair Display typography.

---

## Project Purpose

Santap was developed as a Laravel web application project to demonstrate practical full-stack web development concepts.

The project combines backend development, database management, authentication, business logic, recommendation services, and frontend design into a single application.

It demonstrates how a web platform can help users manage personalized meal subscriptions and organize their daily eating schedules.

---

## Developer

**Samuel Kendrik Mursali**

- GitHub: [SamuelKendrik](https://github.com/SamuelKendrik)

---

## License

This project is developed for educational and portfolio purposes.