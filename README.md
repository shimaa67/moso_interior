# Moso Interior – Interior Design Website

A web-based platform for an interior design business, built with **Laravel 12**. The application provides a digital presence for showcasing interior design services, completed projects, products, customer testimonials, and company information.

It also includes a RESTful API for managing and retrieving website content.

## Features

### Website Content
- Display interior design services.
- Browse service categories.
- Showcase completed interior design projects.
- Display customer testimonials.
- Introduce team members.
- Present products and their details.

### Product Management
- Retrieve available products.
- View individual product details.
- Filter products by category.
- Create, update, and delete products.
- Search for products using the hero search endpoint.

### Reviews Management
- Display customer reviews.
- Submit new reviews.
- View individual reviews.
- Update and delete reviews.
- Manage review visibility and status.

### Customer Communication
- Contact form submission.
- Collect customer inquiries.
- Display company information and portfolio content.

### API Features
- RESTful API endpoints.
- JSON-based responses.
- API health check endpoint.
- Laravel Sanctum authentication support for authenticated user access.

## Technologies Used

| Technology | Purpose |
|---|---|
| PHP 8.2+ | Backend development |
| Laravel 12 | Web application framework |
| MySQL | Database management |
| Laravel Sanctum | API authentication |
| Blade | Server-side templating |
| JavaScript | Frontend interactions |
| Tailwind CSS 4 | UI styling |
| Vite | Frontend asset bundling |
| Axios | HTTP requests |

## API Endpoints

### Website Content

| Method | Endpoint | Description |
|---|---|---|
| GET | `/api/services` | Retrieve services |
| GET | `/api/categories` | Retrieve categories |
| GET | `/api/projects` | Retrieve projects |
| GET | `/api/testimonials` | Retrieve customer testimonials |
| GET | `/api/team` | Retrieve team members |

### Products

| Method | Endpoint | Description |
|---|---|---|
| GET | `/api/products` | Retrieve all products |
| GET | `/api/products/{id}` | Retrieve a specific product |
| GET | `/api/products/category/{category}` | Retrieve products by category |
| POST | `/api/products` | Create a product |
| PUT | `/api/products/{id}` | Update a product |
| DELETE | `/api/products/{id}` | Delete a product |
| POST | `/api/products/hero-search` | Search for products |

### Reviews

| Method | Endpoint | Description |
|---|---|---|
| GET | `/api/reviews` | Retrieve reviews |
| GET | `/api/admin/reviews` | Retrieve reviews for administration |
| POST | `/api/reviews` | Submit a review |
| GET | `/api/reviews/{id}` | Retrieve a specific review |
| PUT | `/api/reviews/{id}` | Update a review |
| DELETE | `/api/reviews/{id}` | Delete a review |
| POST | `/api/reviews/{id}/toggle-status` | Change review status |

### Contact

| Method | Endpoint | Description |
|---|---|---|
| POST | `/api/contact` | Submit a contact message |

### API Health Check

| Method | Endpoint | Description |
|---|---|---|
| GET | `/api/health` | Check API availability |

## Requirements

- PHP 8.2 or higher
- Composer
- Node.js and npm
- MySQL or another Laravel-supported database

## Installation

### 1. Clone the Repository

```bash
git clone https://github.com/shimaa67/moso_interior.git
```

### 2. Navigate to the Project Directory

```bash
cd moso_interior/shoping
```

### 3. Install PHP Dependencies

```bash
composer install
```

### 4. Configure Environment Variables

```bash
cp .env.example .env
```

### 5. Generate the Application Key

```bash
php artisan key:generate
```

### 6. Configure the Database

Update your database credentials in the `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=moso_interior
DB_USERNAME=root
DB_PASSWORD=
```

### 7. Run Database Migrations

```bash
php artisan migrate
```

### 8. Install Frontend Dependencies

```bash
npm install
```

### 9. Build Frontend Assets

```bash
npm run build
```

### 10. Start the Development Server

```bash
php artisan serve
```

The application will be available at:

```text
http://127.0.0.1:8000
```

## Testing

Run the test suite using:

```bash
php artisan test
```

## License

This project is open-source and available under the MIT License.
