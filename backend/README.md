
<p align="center">
  <b>E-Commerce Storefront is a modern, full-stack e-commerce application built with Laravel and Vue.js. 
  Features user authentication, product management, shopping cart, wishlist, order processing, and admin dashboard 
  with clean, responsive design.</b>
</p>

<p align="center">
  <a href="https://laravel.com"><img src="https://img.shields.io/badge/Laravel-10.x-FF2D20?style=for-the-badge&logo=laravel" alt="Laravel"></a>
  <a href="https://vuejs.org"><img src="https://img.shields.io/badge/Vue.js-3.x-4FC08D?style=for-the-badge&logo=vue.js" alt="Vue.js"></a>
  <a href="https://tailwindcss.com"><img src="https://img.shields.io/badge/Tailwind_CSS-38B2AC?style=for-the-badge&logo=tailwind-css" alt="Tailwind CSS"></a>
  <a href="https://github.com/eslamabdelbasset1/ecommerce-storefront/blob/main/LICENSE"><img src="https://img.shields.io/badge/License-MIT-green.svg?style=for-the-badge" alt="License"></a>
</p>

## 💰 Sponsors

Support this project by becoming a sponsor ❤️. Your logo will show up here with a link to your website.

<p align="center">
  <a href="https://github.com/sponsors/eslamabdelbasset1">
    <img src="https://img.shields.io/badge/Sponsor-❤️-ff69b4?style=for-the-badge" alt="Sponsor">
  </a>
</p>

## 🛠 Features

- [x] **User Authentication** - Register, login with JWT tokens via Laravel Sanctum
- [x] **Product Catalog** - Browse, search, filter products by category and price range
- [x] **Shopping Cart** - Add/remove items, quantity management, real-time updates
- [x] **Wishlist** - Save favorite products, move to cart functionality
- [x] **Order Management** - Complete checkout process, order history, status tracking
- [x] **Admin Dashboard** - Product and category CRUD operations
- [x] **Responsive Design** - Mobile-first approach with TailwindCSS
- [x] **API-First** - RESTful API with comprehensive documentation
- [x] **Role-Based Access** - User and admin role management
- [x] **Real-time Updates** - Live cart and wishlist counters
- [x] **Modern UI/UX** - Clean, intuitive interface with notifications

## 📦 Tech Stack

<p align="center">
  <img src="https://skillicons.dev/icons?i=php,laravel,vue,javascript,mysql,tailwind,vite,nodejs" />
</p>

**Backend:**
- PHP 8.1+
- Laravel 10
- Laravel Sanctum (Authentication)
- MariaDB/MySQL
- RESTful API

**Frontend:**
- Vue.js 3 (Composition API)
- Pinia (State Management)
- Vue Router
- TailwindCSS
- Axios
- Heroicons
- Vite

## ▶️ Installation

### Method 1: Quick Setup Script (Recommended)

```bash
git clone https://github.com/eslamabdelbasset1/ecommerce-storefront.git
cd ecommerce-storefront
chmod +x setup.sh
./setup.sh
```

<details>
<summary>Method 2: Manual Installation</summary>

#### Backend Setup

```bash
# Clone repository
git clone https://github.com/eslamabdelbasset1/ecommerce-storefront.git
cd ecommerce-storefront

# Install backend dependencies
cd backend
composer install

# Setup environment
cp .env.example .env
php artisan key:generate

# Configure database in .env file
# DB_DATABASE=ecommerce
# DB_USERNAME=root
# DB_PASSWORD=your_password

# Run migrations
php artisan migrate --seed

# Install Sanctum
composer require laravel/sanctum
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"

# Start backend server
php artisan serve
```

#### Frontend Setup

```bash
# Install frontend dependencies
cd ../frontend
npm install

# Start development server
npm run dev
```

</details>

<details>
<summary>Method 3: Docker Setup</summary>

First, create a `docker-compose.yml` file:

```yml
version: '3.8'

services:
  app:
    build:
      context: .
      dockerfile: Dockerfile
    ports:
      - "8000:8000"
      - "5173:5173"
    volumes:
      - .:/var/www/html
    depends_on:
      - mysql
      - redis
    environment:
      - DB_HOST=mysql
      - REDIS_HOST=redis

  mysql:
    image: 'mysql:8.0'
    ports:
      - '3306:3306'
    environment:
      MYSQL_ROOT_PASSWORD: 'password'
      MYSQL_ROOT_HOST: "%"
      MYSQL_DATABASE: 'ecommerce'
      MYSQL_USER: 'ecommerce'
      MYSQL_PASSWORD: 'password'
      MYSQL_ALLOW_EMPTY_PASSWORD: 1
    volumes:
      - 'mysql_data:/var/lib/mysql'
    healthcheck:
      test: ["CMD", "mysqladmin", "ping", "-ppassword"]
      retries: 3
      timeout: 5s

  redis:
    image: 'redis:alpine'
    ports:
      - '6379:6379'
    volumes:
      - 'redis_data:/data'

volumes:
  mysql_data:
    driver: local
  redis_data:
    driver: local
```

Then run:

```bash
# Build and start containers
docker-compose up -d

# Install dependencies and run migrations
docker-compose exec app composer install
docker-compose exec app php artisan migrate --seed
docker-compose exec app npm install
docker-compose exec app npm run build
```

</details>

Once setup is complete, visit:
- **Frontend:** `http://localhost:5173`
- **Backend API:** `http://localhost:8000`

## 🚀 Quick Start

### Default Admin Credentials
```
Email: admin@example.com
Password: password
```

### Default User Credentials
```
Email: user@example.com
Password: password
```

## 📚 API Documentation

### Authentication Endpoints

| Method | Endpoint | Description | Auth Required |
|--------|----------|-------------|---------------|
| `POST` | `/api/register` | Register new user | ❌ |
| `POST` | `/api/login` | Login user | ❌ |
| `POST` | `/api/logout` | Logout user | ✅ |
| `GET` | `/api/user` | Get current user | ✅ |

### Product Endpoints

| Method | Endpoint | Description | Auth Required |
|--------|----------|-------------|---------------|
| `GET` | `/api/products` | List products (with filters) | ❌ |
| `GET` | `/api/products/{id}` | Get product details | ❌ |
| `GET` | `/api/categories` | List categories (nested) | ❌ |

### Cart & Orders

| Method | Endpoint | Description | Auth Required |
|--------|----------|-------------|---------------|
| `GET` | `/api/cart` | Get current cart | ✅ |
| `POST` | `/api/cart` | Add item to cart | ✅ |
| `PATCH` | `/api/cart/{item}` | Update cart item | ✅ |
| `DELETE` | `/api/cart/{item}` | Remove cart item | ✅ |
| `POST` | `/api/checkout` | Process checkout | ✅ |
| `GET` | `/api/orders` | List user orders | ✅ |

### Admin Endpoints (Requires Admin Role)

| Method | Endpoint | Description |
|--------|----------|-------------|
| `GET` | `/api/admin/products` | List all products |
| `POST` | `/api/admin/products` | Create product |
| `PATCH` | `/api/admin/products/{id}` | Update product |
| `DELETE` | `/api/admin/products/{id}` | Delete product |
| `GET/POST/PATCH/DELETE` | `/api/admin/categories` | Category management |

## 🧪 Testing

```bash
# Backend tests
cd backend
php artisan test

# Frontend tests
cd frontend
npm run test

# Run tests with coverage
npm run test:coverage
```

## 🚀 Deployment

### Production Build

```bash
# Backend optimization
cd backend
composer install --optimize-autoloader --no-dev
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Frontend build
cd frontend
npm run build
```

### Deploy with CI/CD

This project includes GitHub Actions workflows for automated testing and deployment.

## 📁 Project Structure

```
ecommerce-storefront/
├── 📁 backend/                 # Laravel API
│   ├── 📁 app/
│   │   ├── 📁 Http/Controllers/
│   │   ├── 📁 Models/
│   │   └── 📁 Resources/
│   ├── 📁 database/migrations/
│   └── 📁 routes/
├── 📁 frontend/                # Vue.js SPA
│   ├── 📁 src/
│   │   ├── 📁 components/
│   │   ├── 📁 views/
│   │   ├── 📁 stores/         # Pinia stores
│   │   └── 📁 services/       # API calls
│   └── 📁 public/
├── 📁 docker/                 # Docker configuration
├── 📄 docker-compose.yml
└── 📄 README.md
```

## 🤝 Contributing

We welcome contributions! Please see our [Contributing Guide](CONTRIBUTING.md) for details.

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## 💡 Feature Requests

Have an idea for a new feature? [Open an issue](https://github.com/eslamabdelbasset1/ecommerce-storefront/issues/new) and let's discuss it!

## 🐛 Bug Reports

Found a bug? Please [open an issue](https://github.com/eslamabdelbasset1/ecommerce-storefront/issues/new) with:
- Steps to reproduce
- Expected behavior
- Actual behavior
- Screenshots (if applicable)

## 🏆 Showcase

<details>
<summary>🖼️ Screenshots</summary>

### Product Catalog
![Product Catalog](./screenshots/products.png)

### Shopping Cart
![Shopping Cart](./screenshots/cart.png)

### Admin Dashboard
![Admin Dashboard](./screenshots/admin.png)

### Mobile Responsive
![Mobile View](./screenshots/mobile.png)

</details>

## 📈 Performance

- ⚡ **Fast Loading:** Optimized with Vite and Laravel caching
- 📱 **Mobile First:** Responsive design works on all devices
- 🔍 **SEO Ready:** Meta tags and structured data
- ♿ **Accessible:** WCAG 2.1 AA compliant
- 🔒 **Secure:** CSRF protection, input validation, SQL injection prevention


## ❤️ Made with Love

<p align="center">
  <b>Built with ❤️ by developers, for developers</b>
</p>

<p align="center">
  <a href="https://github.com/eslamabdelbasset1">
    <img src="https://img.shields.io/badge/GitHub-Follow-black?style=for-the-badge&logo=github" alt="Follow on GitHub">
  </a>
  <a href="https://twitter.com/eslamabdelbasset1">
    <img src="https://img.shields.io/badge/Twitter-Follow-1DA1F2?style=for-the-badge&logo=twitter" alt="Follow on Twitter">
  </a>
</p>

---

<p align="center">
  ⭐ <b>Star this repository if it helped you!</b> ⭐
