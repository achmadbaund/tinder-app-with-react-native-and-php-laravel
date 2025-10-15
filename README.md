# 🔥 Flame - Dating App

Modern dating app with **React Native** for mobile and **Laravel** for backend API.

## 🏗️ Architecture

```
┌─────────────────┐    HTTP/API    ┌─────────────────┐
│   React Native  │ ◄─────────────► │   Laravel API   │
│   Mobile App    │                │   Backend       │
└─────────────────┘                └─────────────────┘
         │                                   │
         │                                   │
    ┌─────────┐                        ┌─────────┐
    │  SQLite │                        │ MySQL   │
    │ (Local) │                        │ (Server)│
    └─────────┘                        └─────────┘
```

## ✨ Features

### 📱 Mobile App (React Native)
- 🔐 **Authentication** - Login/Register with JWT
- 📸 **Photo Upload** - Upload up to 6 profile photos
- 🎯 **Smart Matching** - Swipe interface with gestures
- 📍 **Location-based** - Filter by distance with GPS
- 💬 **Real-time Chat** - Instant chat with WebSocket
- 🔔 **Push Notifications** - Notifications for matches and messages
- 📱 **Native Performance** - Smooth 60fps animations

### 🖥️ Backend API (Laravel)
- 🔐 **JWT Authentication** - Secure token-based auth
- 📊 **RESTful API** - Clean API endpoints
- 🗄️ **MySQL Database** - Reliable data storage
- 📸 **File Upload** - Image handling & optimization
- 🔔 **Push Notifications** - Firebase/Pusher integration
- 📍 **Geolocation** - Distance calculation & filtering
- 💬 **Real-time Messaging** - WebSocket support

## 🚀 Quick Start

### 1. Backend Setup (Laravel)

```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
php artisan jwt:secret
php artisan migrate
php artisan serve
```

### 2. Mobile App Setup (React Native)

```bash
cd mobile
npm install

# iOS
cd ios && pod install && cd ..
npx react-native run-ios

# Android
npx react-native run-android
```

### 3. Configuration

Update `mobile/src/config/api.ts` with Laravel backend URL:
```typescript
const BASE_URL = 'http://localhost:8000/api';
```

## 📁 Project Structure

```
flame-dating-app/
├── mobile/                 # React Native App
│   ├── src/
│   │   ├── components/     # UI Components
│   │   ├── services/       # API Services
│   │   ├── config/         # Configuration
│   │   └── hooks/          # Custom Hooks
│   └── package.json
├── backend/                # Laravel API
│   ├── app/
│   │   ├── Http/Controllers/
│   │   └── Models/
│   ├── database/migrations/
│   └── routes/api.php
└── README.md
```

## 🔌 API Endpoints

### Authentication
- `POST /api/auth/register` - Register user
- `POST /api/auth/login` - Login user
- `POST /api/auth/logout` - Logout user
- `GET /api/auth/me` - Get current user

### Matching
- `GET /api/matches/potential` - Get potential matches
- `POST /api/matches/swipe` - Swipe on user
- `GET /api/matches` - Get user's matches
- `GET /api/matches/{id}/messages` - Get messages
- `POST /api/matches/{id}/messages` - Send message

## 🎨 Tech Stack

### Mobile (React Native)
- **React Native 0.72** - Cross-platform mobile framework
- **TypeScript** - Type safety
- **React Navigation 6** - Navigation
- **React Native Gesture Handler** - Swipe gestures
- **React Native Reanimated** - Smooth animations
- **Axios** - HTTP client
- **AsyncStorage** - Local storage

### Backend (Laravel)
- **Laravel 10** - PHP framework
- **PHP 8.1+** - Programming language
- **MySQL** - Database
- **JWT Auth** - Authentication
- **Laravel Sanctum** - API authentication
- **Intervention Image** - Image processing

## 📱 Mobile Features

- **Native Performance** - 60fps smooth animations
- **Gesture Handling** - Swipe left/right with gestures
- **Photo Management** - Upload, delete, carousel
- **Geolocation** - GPS-based matching
- **Push Notifications** - Background notifications
- **Offline Support** - Local data caching
- **Biometric Auth** - Fingerprint/Face ID

## 🖥️ Backend Features

- **JWT Authentication** - Secure token-based auth
- **RESTful API** - Clean, consistent endpoints
- **Database Optimization** - Indexed queries
- **File Upload** - Secure image handling
- **Real-time Ready** - WebSocket support
- **API Rate Limiting** - DDoS protection
- **Input Validation** - Security measures

## 🗄️ Database Schema

### Tables
- **users** - User profiles & preferences
- **swipes** - Swipe history (left/right)
- **matches** - Mutual matches
- **messages** - Chat messages

### Key Features
- Unique constraints for data integrity
- Foreign key relationships
- JSON fields for flexible data
- Timestamps for audit trail

## 🔐 Security

### Backend Security
- JWT token authentication
- API rate limiting
- Input validation & sanitization
- CORS configuration
- SQL injection prevention

### Mobile Security
- Secure token storage
- Certificate pinning
- Biometric authentication
- Encrypted local storage

## 🚀 Deployment

### Backend (Production)
- **Server**: VPS/Cloud with Nginx
- **Database**: MySQL/PostgreSQL
- **Storage**: AWS S3/Google Cloud
- **SSL**: Let's Encrypt

### Mobile App
- **Android**: Google Play Store
- **iOS**: Apple App Store
- **OTA Updates**: CodePush (optional)

## 🧪 Testing

### Backend Testing
```bash
cd backend
php artisan test
```

### Mobile Testing
```bash
cd mobile
npm test
```

## 📈 Performance

### Backend Optimization
- Database indexing
- Query optimization
- Caching (Redis)
- Image optimization
- API response compression

### Mobile Optimization
- Image lazy loading
- List virtualization
- Memory management
- Bundle optimization
- Network optimization

## 🤝 Contributing

1. Fork repository
2. Create feature branch
3. Commit changes
4. Push to branch
5. Create Pull Request

## 📄 License

MIT License - see LICENSE file for details.

## 📞 Support

For questions or support:
- Create issue in repository
- Email: support@flame-app.com
- Documentation: [docs.flame-app.com](https://docs.flame-app.com)

---

**Built with ❤️ using React Native & Laravel**
