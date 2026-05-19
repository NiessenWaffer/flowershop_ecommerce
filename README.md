# Blossom - Flower E-Commerce

A beautiful, modern flower e-commerce website built with Laravel, featuring product browsing, shopping cart, order management, and a seamless user experience.

![Blossom E-Commerce](https://img.shields.io/badge/Laravel-11-red) ![Blade](https://img.shields.io/badge/Blade-Templates-orange) ![Tailwind](https://img.shields.io/badge/Tailwind-CSS-38bdf8) ![PHP](https://img.shields.io/badge/PHP-8.2+-777bb4)

## Table of Contents

- [Overview](#overview)
- [Features](#features)
- [Technology Stack](#technology-stack)
- [Installation](#installation)
- [Configuration](#configuration)
- [Usage](#usage)
- [Architecture](#architecture)
- [Database Schema](#database-schema)
- [API Documentation](#api-documentation)
- [Components](#components)
- [Development](#development)
- [Deployment](#deployment)
- [Troubleshooting](#troubleshooting)
- [Contributing](#contributing)
- [License](#license)

## Overview

Blossom is a full-featured e-commerce platform designed specifically for selling flowers and floral arrangements. It provides a clean, elegant shopping experience with features like product categorization, quick view modals, cart management, and order tracking.

### Key Highlights

- **Modern UI/UX**: Clean, minimalist design with Tailwind CSS
- **Responsive Design**: Fully responsive across all devices
- **Quick View Modal**: Browse product details without leaving the page
- **Toast Notifications**: Real-time feedback for user actions
- **Category-Based Filtering**: Products organized by New, Bestseller, and Sale
- **Session-Based Auth**: Simple, lightweight authentication system

## Features

### Shopping Experience

- **Product Catalog**: Browse flowers with filtering by category and price range
- **New Arrivals**: Dedicated page showcasing the latest additions with countdown timer
- **Best Sellers**: Highlight top-rated products
- **Quick View Modal**: View product details without leaving the page
- **Search Functionality**: Search products by name
- **Toast Notifications**: Visual feedback for add-to-cart actions

### Cart & Checkout

- **Shopping Cart**: Add items to cart, view cart, and manage quantities
- **Checkout Process**: Complete order placement with form validation
- **Order Confirmation**: Success page with order details

### User Account

- **User Authentication**: Login and registration
- **Order History**: View past orders in user profile
- **Order Details**: Detailed view of individual orders

### Admin/Management

- **Product Seeding**: Easy product data seeding via seeder classes
- **Order Seeding**: Sample order data for testing

## Technology Stack

### Backend

- **Framework**: Laravel 11
- **Language**: PHP 8.2+
- **Database**: MySQL
- **ORM**: Eloquent ORM

### Frontend

- **Templating**: Blade Templates
- **Styling**: Tailwind CSS 3.x
- **Icons**: Heroicons (SVG)
- **Fonts**: Playfair Display (Google Fonts)

### Development Tools

- **Package Manager**: Composer
- **Asset Bundling**: Vite
- **Version Control**: Git

## Installation

### Prerequisites

- PHP 8.2 or higher
- Composer
- Node.js and NPM
- MySQL 5.7 or higher
- Git

### Step-by-Step Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd ecommerce
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install Node dependencies**
   ```bash
   npm install
   ```

4. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Configure database**
   Edit `.env` file with your database credentials:
   ```env
   DB_DATABASE=your_database_name
   DB_USERNAME=your_database_username
   DB_PASSWORD=your_database_password
   ```

6. **Run migrations**
   ```bash
   php artisan migrate
   ```

7. **Seed the database**
   ```bash
   php artisan db:seed
   ```

8. **Build assets**
   ```bash
   npm run build
   ```

9. **Start the development server**
   ```bash
   php artisan serve
   ```

10. **Visit the application**
    Open your browser and navigate to `http://localhost:8000`

## Configuration

### Environment Variables

Key environment variables in `.env`:

```env
APP_NAME=Blossom
APP_ENV=local
APP_KEY=base64:...
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ecommerce
DB_USERNAME=root
DB_PASSWORD=
```

### Tailwind Configuration

Customize Tailwind in `tailwind.config.js`:

```javascript
module.exports = {
  content: [
    './resources/views/**/*.blade.php',
  ],
  theme: {
    extend: {
      colors: {
        primary: '#d4a050',
        dark: '#1a1008',
        light: '#f5ede0',
      },
      fontFamily: {
        serif: ['Playfair Display', 'serif'],
      },
    },
  },
}
```

## Usage

### Getting Started

1. **Register an account**: Click on the login/register link in the header
2. **Browse products**: Navigate through Home, New Arrivals, Best Sellers, or All Flowers
3. **Add to cart**: Click the cart icon on any product card
4. **View cart**: Click the cart icon in the header
5. **Checkout**: Proceed to checkout from the cart page
6. **View orders**: Access your order history from your profile

### Product Categories

- **New**: Latest arrivals with countdown timer
- **Bestseller**: Top-rated products (rating >= 4.5)
- **Sale**: Products with discounts

### Navigation

- **Home**: Landing page with hero section and product grids
- **New Arrivals**: View all new products
- **Bestsellers**: View top-rated products
- **All Flowers**: Browse complete catalog with filters
- **Sale**: View discounted items
- **Cart**: View and manage shopping cart
- **Profile**: View order history

## Architecture

### MVC Pattern

The application follows the Model-View-Controller pattern:

- **Models**: `app/Models/` - Database entities and relationships
- **Views**: `resources/views/` - Blade templates
- **Controllers**: `app/Http/Controllers/` - Business logic

### Directory Structure

```
ecommerce/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── CartController.php
│   │   │   ├── CheckoutController.php
│   │   │   ├── HomeController.php
│   │   │   ├── NewArrivalsController.php
│   │   │   ├── BestSellersController.php
│   │   │   ├── ProductController.php
│   │   │   ├── ProfileController.php
│   │   │   ├── SearchController.php
│   │   │   ├── LoginController.php
│   │   │   └── RegisterController.php
│   └── Models/
│       ├── Cart.php
│       ├── CartItem.php
│       ├── Order.php
│       ├── OrderItem.php
│       ├── Product.php
│       └── User.php
├── database/
│   ├── migrations/
│   │   ├── create_users_table.php
│   │   ├── create_products_table.php
│   │   ├── create_carts_table.php
│   │   ├── create_cart_items_table.php
│   │   ├── create_orders_table.php
│   │   └── create_order_items_table.php
│   └── seeders/
│       ├── DatabaseSeeder.php
│       ├── ProductSeeder.php
│       └── OrderSeeder.php
├── resources/
│   ├── views/
│   │   ├── components/
│   │   │   ├── header.blade.php
│   │   │   ├── footer.blade.php
│   │   │   ├── product-card.blade.php
│   │   │   ├── quick-view-modal.blade.php
│   │   │   └── toast.blade.php
│   │   ├── home.blade.php
│   │   ├── new-arrivals/
│   │   │   └── index.blade.php
│   │   ├── best-sellers/
│   │   │   └── index.blade.php
│   │   ├── products/
│   │   │   ├── index.blade.php
│   │   │   ├── show.blade.php
│   │   │   └── partials/
│   │   │       └── quick-view.blade.php
│   │   ├── cart/
│   │   │   └── index.blade.php
│   │   ├── checkout/
│   │   │   ├── index.blade.php
│   │   │   └── success.blade.php
│   │   ├── profile/
│   │   │   ├── index.blade.php
│   │   │   └── order.blade.php
│   │   └── search/
│   │       └── index.blade.php
├── routes/
│   └── web.php
└── tailwind.config.js
```

## Database Schema

### Users Table

| Column | Type | Description |
|--------|------|-------------|
| id | bigint | Primary key |
| email | string | User email |
| password_hash | string | Hashed password |
| first_name | string | First name |
| last_name | string | Last name |
| age | integer | Age |
| address | string | Address |
| phone_number | string | Phone number |
| is_active | boolean | Active status |
| created_at | timestamp | Creation time |
| updated_at | timestamp | Update time |

### Products Table

| Column | Type | Description |
|--------|------|-------------|
| id | bigint | Primary key |
| name | string | Product name |
| slug | string | URL-friendly slug |
| description | text | Product description |
| image_path | string | Image URL |
| category | string | Category (New, Bestseller, Sale) |
| price | decimal | Original price |
| discount_percent | integer | Discount percentage |
| rating | decimal | Product rating |
| reviews_count | integer | Number of reviews |
| is_featured | boolean | Featured status |
| created_at | timestamp | Creation time |
| updated_at | timestamp | Update time |

### Carts Table

| Column | Type | Description |
|--------|------|-------------|
| id | bigint | Primary key |
| user_id | bigint | Foreign key to users |
| created_at | timestamp | Creation time |
| updated_at | timestamp | Update time |

### Cart Items Table

| Column | Type | Description |
|--------|------|-------------|
| id | bigint | Primary key |
| cart_id | bigint | Foreign key to carts |
| product_id | bigint | Foreign key to products |
| quantity | integer | Item quantity |
| price | decimal | Price at time of add |
| created_at | timestamp | Creation time |
| updated_at | timestamp | Update time |

### Orders Table

| Column | Type | Description |
|--------|------|-------------|
| id | bigint | Primary key |
| user_id | bigint | Foreign key to users |
| total_amount | decimal | Order total |
| status | string | Order status |
| shipping_address | text | Shipping address |
| created_at | timestamp | Creation time |
| updated_at | timestamp | Update time |

### Order Items Table

| Column | Type | Description |
|--------|------|-------------|
| id | bigint | Primary key |
| order_id | bigint | Foreign key to orders |
| product_id | bigint | Foreign key to products |
| quantity | integer | Item quantity |
| price | decimal | Price at time of order |
| created_at | timestamp | Creation time |
| updated_at | timestamp | Update time |

## API Documentation

### Routes

#### Public Routes

| Method | URI | Name | Description |
|--------|-----|------|-------------|
| GET | `/` | `home` | Home page |
| GET | `/products` | `products.index` | Product listing |
| GET | `/products/{slug}` | `products.show` | Product detail |
| GET | `/products/{slug}/quick-view` | `products.quick-view` | Quick view modal (AJAX) |
| GET | `/new-arrivals` | `new-arrivals.index` | New arrivals page |
| GET | `/best-sellers` | `best-sellers.index` | Best sellers page |
| GET | `/search` | `search.index` | Search results |
| GET | `/login` | `login.create` | Login page |
| POST | `/login` | `login.store` | Login |
| GET | `/register` | `register.create` | Registration page |
| POST | `/register` | `register.store` | Register |

#### Authenticated Routes

| Method | URI | Name | Description |
|--------|-----|------|-------------|
| GET | `/cart` | `cart.index` | Shopping cart |
| POST | `/cart/add/{product}` | `cart.add` | Add to cart |
| POST | `/cart/remove/{item}` | `cart.remove` | Remove from cart |
| GET | `/checkout` | `checkout.index` | Checkout page |
| POST | `/checkout` | `checkout.process` | Process order |
| GET | `/checkout/success` | `checkout.success` | Order confirmation |
| GET | `/profile` | `profile.index` | User profile |
| GET | `/profile/orders/{order}` | `profile.orders.show` | Order detail |
| POST | `/logout` | `login.destroy` | Logout |

## Components

### Blade Components

#### Header (`components/header.blade.php`)
- Logo with brand name
- Navigation links (Home, New Arrivals, Bestsellers, All Flowers, Sale)
- Search bar with icon
- Cart icon with count badge
- Mobile menu button

#### Footer (`components/footer.blade.php`)
- Brand information
- Quick links
- Categories
- Contact information
- Copyright notice

#### Product Card (`components/product-card.blade.php`)
- Product image
- Category badge
- Product name (clickable)
- Rating display
- Price with discount
- Quick view eye icon
- Add to cart icon

#### Quick View Modal (`components/quick-view-modal.blade.php`)
- Modal backdrop
- Close button
- Content container (loaded via AJAX)
- JavaScript for open/close/fetch

#### Toast (`components/toast.blade.php`)
- Success toast (green)
- Error toast (red)
- Auto-hide after 3 seconds
- Slide-in animation

## Development

### Adding New Products

Edit `database/seeders/ProductSeeder.php`:

```php
[
    'name' => 'New Flower',
    'category' => 'New',
    'price' => 45.00,
    'discount_percent' => 10,
    'rating' => 4.7,
    'reviews_count' => 100,
],
```

Then run:
```bash
php artisan db:seed --class=ProductSeeder
```

### Styling

The project uses Tailwind CSS. Customize styles in:
- `tailwind.config.js` - Tailwind configuration
- `resources/css/app.css` - Custom CSS

### Images

Product images are sourced from Unsplash. Place additional images in `public/images/`.

### Running Tests

```bash
php artisan test
```

### Code Style

Follow PSR-12 coding standards. Run:
```bash
composer fix-style
```

## Deployment

### Production Deployment

1. **Set environment variables**
   ```env
   APP_ENV=production
   APP_DEBUG=false
   ```

2. **Optimize configuration**
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

3. **Build assets**
   ```bash
   npm run build
   ```

4. **Set file permissions**
   ```bash
   chmod -R 755 storage bootstrap/cache
   ```

5. **Deploy to server**
   - Upload files to server
   - Configure web server (Apache/Nginx)
   - Set up SSL certificate

### Environment-Specific Considerations

- **Database**: Use production database credentials
- **Cache**: Enable caching for better performance
- **Queue**: Configure queue workers if needed
- **Storage**: Use cloud storage for images (S3, etc.)

## Troubleshooting

### Common Issues

**Issue**: Page not loading
- **Solution**: Check `.env` configuration and ensure database connection is working

**Issue**: Images not displaying
- **Solution**: Verify image URLs and check `public/images/` directory permissions

**Issue**: Cart not persisting
- **Solution**: Ensure user is logged in and session is configured correctly

**Issue**: Styles not loading
- **Solution**: Run `npm run build` to compile assets

### Debug Mode

Enable debug mode in `.env`:
```env
APP_DEBUG=true
```

Check logs in `storage/logs/laravel.log`

## Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

### Coding Standards

- Follow PSR-12 coding standards
- Write clear, descriptive commit messages
- Add comments for complex logic
- Test your changes thoroughly

## License

This project is open source and available under the MIT License.

## Developer

**Ronie Pactol**

## Support

For support, email support@blossom.com or open an issue in the repository.

## Acknowledgments

- Laravel Framework
- Tailwind CSS
- Unsplash for product images
- Heroicons for icons
