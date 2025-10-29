# 🚀 Flexie Experts - B2B Service Marketplace

A comprehensive Laravel 11 + Livewire 3 application that connects businesses with top-tier service providers. Built with modern design principles inspired by Apple's minimalist UX, Netflix's bold layout, and Behance's creative transitions.

![Flexie Experts](https://img.shields.io/badge/Laravel-11-red.svg)
![Livewire](https://img.shields.io/badge/Livewire-3-orange.svg)
![Tailwind CSS](https://img.shields.io/badge/Tailwind-3-blue.svg)
![License](https://img.shields.io/badge/License-MIT-green.svg)

## ✨ Features

### 🎨 **Beautiful Design System**
- **Apple-like minimalist UX** with smooth animations
- **Netflix-inspired bold layouts** with immersive sections
- **Behance-grade creative transitions** and micro-interactions
- **Glassmorphism effects** with backdrop blur and transparency
- **Dark/Light mode** with system preference detection
- **Responsive design** optimized for all devices

### 👥 **Multi-Role System**
- **Admin Dashboard** - Complete platform management
- **Provider Panel** - Service listing and client management
- **Serviceman Panel** - Job assignments and status tracking
- **Client Panel** - Service discovery and booking management

### 🔧 **Core Functionality**
- **Service Categories** with dynamic filtering
- **Advanced Search** with location-based results
- **Booking System** with real-time status updates
- **Payment Integration** (Stripe, Razorpay)
- **Review & Rating System** with detailed feedback
- **WhatsApp Integration** for instant notifications
- **Real-time Notifications** with Laravel Echo + Pusher

### 📊 **Analytics & Reporting**
- **Revenue tracking** with monthly charts
- **User analytics** and performance metrics
- **Provider rankings** and top performers
- **Commission management** and payout tracking

## 🛠️ Technology Stack

- **Backend**: Laravel 11, PHP 8.1+
- **Frontend**: Livewire 3, Tailwind CSS 3, Alpine.js
- **Database**: MySQL with optimized migrations
- **Authentication**: Laravel Breeze with role-based access
- **Payments**: Stripe, Razorpay integration
- **Real-time**: Laravel Echo, Pusher
- **Animations**: GSAP, Framer Motion
- **Charts**: Chart.js for analytics
- **Icons**: Heroicons, Custom SVG icons

## 🚀 Quick Start

### Prerequisites
- PHP 8.1 or higher
- Composer
- Node.js & NPM
- MySQL 8.0+
- Redis (optional, for caching)

### Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/your-username/flexie-experts.git
   cd flexie-experts
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install Node.js dependencies**
   ```bash
   npm install
   ```

4. **Environment setup**
   ```bash
   cp env.example .env
   php artisan key:generate
   ```

5. **Database configuration**
   ```bash
   # Update .env with your database credentials
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=flexie_experts
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

6. **Run migrations and seeders**
   ```bash
   php artisan migrate --seed
   ```

7. **Build assets**
   ```bash
   npm run build
   # or for development
   npm run dev
   ```

8. **Start the development server**
   ```bash
   php artisan serve
   ```

Visit `http://localhost:8000` to see your application!

## 🎨 Design System

### Color Palette
```css
Primary: #4F46E5 (Indigo)
Accent: #22D3EE (Cyan)
Background Light: #F9FAFB
Background Dark: #111827
Text: #1F2937
```

### Typography
- **Primary Font**: Poppins (Google Fonts)
- **Headings**: Bold with smooth letter-spacing
- **Body**: Clean, readable with generous white space

### Components
- **Glassmorphism Cards** with backdrop blur
- **Floating Navigation** with light shadows
- **3D Hover Effects** on interactive elements
- **Animated Statistics** counters
- **Gradient Overlays** for hero sections

## 📱 User Roles & Permissions

### 🔐 Admin
- Complete platform oversight
- User management (CRUD operations)
- Analytics and reporting
- Commission setup and management
- Service category management

### 🏢 Provider
- Business registration and verification
- Service listing management
- Client request handling
- Quote and invoice management
- Performance analytics

### 👷 Serviceman
- Job assignment tracking
- Status updates (pending → in progress → completed)
- Earnings summary
- Work schedule management

### 👤 Client
- Service browsing and filtering
- Quote requests with detailed requirements
- Booking management
- Review and rating system
- Payment processing

## 🔌 Integrations

### Payment Gateways
- **Stripe** - International payments
- **Razorpay** - Indian market focus
- **Bank Transfer** - Direct payments
- **Cash** - On-site payments

### Communication
- **WhatsApp API** - Instant notifications and e-billing
- **Email** - Transactional emails
- **SMS** - OTP and alerts

### Maps & Location
- **Google Maps API** - Provider location mapping
- **Geolocation** - Distance-based search

### Real-time Features
- **Laravel Echo** - WebSocket connections
- **Pusher** - Real-time notifications
- **Live Updates** - Booking status changes

## 📊 Database Schema

### Core Tables
- `users` - Multi-role user management
- `service_categories` - Service classification
- `services` - Provider service listings
- `bookings` - Client booking management
- `payments` - Transaction tracking
- `reviews` - Rating and feedback system
- `notifications` - Real-time alerts

### Key Relationships
- Users → Services (Provider relationship)
- Services → Bookings (Service booking)
- Bookings → Payments (Payment processing)
- Users → Reviews (Rating system)

## 🎯 API Endpoints

### Public APIs
```
GET /api/services/search - Service search
GET /api/providers/search - Provider search
GET /api/categories - Service categories
POST /api/bookings/quote - Request quote
```

### Webhook Endpoints
```
POST /webhooks/stripe - Stripe payment webhooks
POST /webhooks/razorpay - Razorpay webhooks
POST /webhooks/whatsapp - WhatsApp message webhooks
```

## 🚀 Deployment

### Production Setup
1. **Server Requirements**
   - PHP 8.1+
   - MySQL 8.0+
   - Redis (recommended)
   - SSL Certificate

2. **Environment Configuration**
   ```bash
   APP_ENV=production
   APP_DEBUG=false
   # Configure all API keys and database credentials
   ```

3. **Optimization**
   ```bash
   composer install --optimize-autoloader --no-dev
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   npm run build
   ```

### Docker Deployment
```bash
docker-compose up -d
```

## 🧪 Testing

```bash
# Run PHP tests
php artisan test

# Run specific test suite
php artisan test --testsuite=Feature

# Run with coverage
php artisan test --coverage
```

## 📈 Performance Optimization

- **Database Indexing** on frequently queried columns
- **Eager Loading** to prevent N+1 queries
- **Caching** with Redis for session and data
- **Image Optimization** with WebP format
- **CDN Integration** for static assets
- **Lazy Loading** for images and components

## 🔒 Security Features

- **CSRF Protection** on all forms
- **SQL Injection Prevention** with Eloquent ORM
- **XSS Protection** with input sanitization
- **Rate Limiting** on API endpoints
- **Role-based Access Control** (RBAC)
- **Secure File Uploads** with validation

## 📝 Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 🙏 Acknowledgments

- **Laravel Team** for the amazing framework
- **Livewire Team** for reactive components
- **Tailwind CSS** for utility-first styling
- **Design Inspiration** from Apple, Netflix, and Behance

## 📞 Support

- **Documentation**: [Wiki](https://github.com/your-username/flexie-experts/wiki)
- **Issues**: [GitHub Issues](https://github.com/your-username/flexie-experts/issues)
- **Discussions**: [GitHub Discussions](https://github.com/your-username/flexie-experts/discussions)
- **Email**: support@flexieexperts.com

---

**Built with ❤️ for the business community**

*Flexie Experts - Connecting businesses with excellence*
