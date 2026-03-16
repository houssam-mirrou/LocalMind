# LocalMind 🌍

A modern, geo-location-based Q&A community platform where users can ask questions and receive answers from their local community. Built with Laravel 12 backend and Vue 3 + TypeScript frontend, fully containerized with Docker.

![LocalMind](https://img.shields.io/badge/LocalMind-Community-orange)
![Laravel](https://img.shields.io/badge/Laravel-12-red)
![Vue](https://img.shields.io/badge/Vue-3-green)
![TypeScript](https://img.shields.io/badge/TypeScript-5-blue)
![Docker](https://img.shields.io/badge/Docker-Ready-blue)

## ✨ Features

### 🔐 Authentication & User Management
- User registration and login with Laravel Sanctum
- JWT-based API authentication
- Role-based access control (User/Admin)
- Secure password hashing

### ❓ Q&A System
- Create and manage questions
- Rich text answers/responses
- Question categorization and search
- Real-time question updates

### ❤️ Favorites System
- Like/unlike questions
- Personal favorites dashboard
- Quick access to saved questions

### 👑 Admin Panel
- User management
- Content moderation
- System analytics

### 🎨 Modern UI/UX
- Responsive design with Tailwind CSS
- Dark/light theme support
- Mobile-first approach
- Intuitive navigation

### 🐳 Containerized Deployment
- Docker & Docker Compose setup
- PostgreSQL database
- Nginx web server
- PgAdmin for database management

## 🚀 Quick Start

### Prerequisites
- Docker & Docker Compose
- Git
- Node.js 18+ (for local development)
- PHP 8.2+ (for local development)

### Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/houssam-mirrou/LocalMind.git
   cd LocalMind
   ```

2. **Start the application**
   ```bash
   docker-compose up -d
   ```

3. **Run database migrations**
   ```bash
   docker-compose exec backend php artisan migrate
   ```

4. **Access the application**
   - Frontend: http://localhost:5173
   - Backend API: http://localhost:8000
   - PgAdmin: http://localhost:5050
     - Email: admin@localmind.com
     - Password: secret

## 🛠️ Development Setup

### Backend (Laravel)

1. **Install PHP dependencies**
   ```bash
   cd backend
   composer install
   ```

2. **Environment configuration**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. **Database setup**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

4. **Start development server**
   ```bash
   php artisan serve
   ```

### Frontend (Vue 3 + TypeScript)

1. **Install Node dependencies**
   ```bash
   cd frontend
   npm install
   ```

2. **Start development server**
   ```bash
   npm run dev
   ```

### Using Composer Scripts

The backend includes helpful composer scripts:

```bash
# Full project setup
composer run setup

# Start all services concurrently
composer run dev

# Run tests
composer run test
```

## 📁 Project Structure

```
LocalMind/
├── backend/                 # Laravel API
│   ├── app/
│   │   ├── Http/Controllers/Api/
│   │   │   ├── AuthController.php
│   │   │   ├── QuestionsController.php
│   │   │   ├── FavoriteController.php
│   │   │   ├── ProfileController.php
│   │   │   └── AdminController.php
│   │   └── Models/
│   │       ├── User.php
│   │       ├── Question.php
│   │       ├── Response.php
│   │       └── Favorite.php
│   ├── database/migrations/
│   ├── routes/api.php
│   └── composer.json
├── frontend/                # Vue 3 SPA
│   ├── src/
│   │   ├── views/
│   │   │   ├── Home.vue
│   │   │   ├── questions/
│   │   │   │   ├── index.vue
│   │   │   │   ├── QuestionDetails.vue
│   │   │   │   ├── Create.vue
│   │   │   │   └── Edit.vue
│   │   │   ├── auth/
│   │   │   │   ├── Login.vue
│   │   │   │   └── Register.vue
│   │   │   ├── Profile.vue
│   │   │   └── Favorites.vue
│   │   ├── stores/
│   │   │   ├── auth.ts
│   │   │   └── questions.ts
│   │   ├── api/
│   │   │   └── axios.ts
│   │   └── types/
│   │       ├── Question.ts
│   │       └── User.ts
│   ├── public/
│   └── package.json
├── nginx/
│   └── default.conf         # Nginx configuration
├── docker-compose.yml       # Docker services
└── README.md
```

## 🗄️ Database Schema

### Users Table
```sql
- id (Primary Key)
- name (string)
- email (unique)
- password (hashed)
- role (enum: 'admin' | 'user')
- timestamps
```

### Questions Table
```sql
- id (Primary Key)
- title (string)
- body (text)
- user_id (Foreign Key → users)
- timestamps
```

### Responses Table
```sql
- id (Primary Key)
- body (text)
- question_id (Foreign Key → questions)
- user_id (Foreign Key → users)
- timestamps
```

### Favorites Table
```sql
- id (Primary Key)
- user_id (Foreign Key → users)
- question_id (Foreign Key → questions)
- timestamps
```

## 🔌 API Endpoints

### Authentication
- `POST /api/register` - User registration
- `POST /api/login` - User login
- `POST /api/logout` - User logout
- `GET /api/user` - Get authenticated user

### Questions
- `GET /api/questions` - List all questions
- `POST /api/questions/store` - Create question
- `GET /api/questions/{id}` - Get question details
- `POST /api/questions/{id}/update` - Update question
- `POST /api/questions/{id}/delete` - Delete question

### Responses
- `POST /api/questions/{questionId}/response` - Add response

### Favorites
- `GET /api/favorites` - Get user favorites
- `POST /api/favorites/{questionId}/toggle` - Toggle favorite

### Profile
- `GET /api/profile` - Get user profile data

### Admin
- `GET /api/admin` - Admin dashboard
- `POST /api/admin/{id}/delete-user` - Delete user

## 🧪 Testing

### Backend Tests
```bash
cd backend
php artisan test
```

### Frontend Tests
```bash
cd frontend
npm run test
```

## 🚀 Deployment

### Production Build

1. **Build frontend assets**
   ```bash
   cd frontend
   npm run build
   ```

2. **Optimize Laravel**
   ```bash
   cd backend
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

### Docker Deployment

```bash
# Build and start production containers
docker-compose -f docker-compose.prod.yml up -d
```

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

### Development Guidelines

- Follow PSR-12 coding standards for PHP
- Use Vue 3 Composition API
- Write meaningful commit messages
- Add tests for new features
- Update documentation

## 📝 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 🙏 Acknowledgments

- [Laravel](https://laravel.com/) - The PHP framework
- [Vue.js](https://vuejs.org/) - The progressive JavaScript framework
- [Tailwind CSS](https://tailwindcss.com/) - Utility-first CSS framework
- [Docker](https://www.docker.com/) - Containerization platform

## 📞 Support

If you have any questions or need help, please open an issue on GitHub or contact the maintainers.

---

**Made with ❤️ by [Houssam Mirrou](https://github.com/houssam-mirrou)**