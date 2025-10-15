# 📁 Project Structure - Flame Dating App

## 🏗️ Architecture Overview

```
flame-dating-app/
├── 📱 mobile/                    # React Native Mobile App
│   ├── src/
│   │   ├── components/           # UI Components
│   │   ├── services/            # API Services
│   │   ├── config/              # Configuration
│   │   ├── hooks/               # Custom Hooks
│   │   ├── utils/               # Utilities
│   │   └── types/               # TypeScript Types
│   ├── android/                 # Android specific files
│   ├── ios/                     # iOS specific files
│   └── package.json             # Dependencies
├── 🖥️ backend/                  # Laravel Backend API
│   ├── app/
│   │   ├── Http/Controllers/    # API Controllers
│   │   ├── Models/              # Eloquent Models
│   │   ├── Services/            # Business Logic
│   │   └── Http/Middleware/     # Custom Middleware
│   ├── database/
│   │   ├── migrations/          # Database Schema
│   │   ├── seeders/             # Sample Data
│   │   └── factories/           # Model Factories
│   ├── routes/
│   │   └── api.php              # API Routes
│   ├── storage/                 # File Storage
│   └── composer.json            # PHP Dependencies
├── 📚 docs/                     # Documentation
├── README.md                    # Main Documentation
├── SETUP.md                     # Setup Instructions
└── .gitignore                   # Git Ignore Rules
```

## 📱 Mobile App Structure (React Native)

### Core Files
```
mobile/
├── src/
│   ├── components/              # Reusable UI Components
│   │   ├── Auth/               # Authentication Components
│   │   │   ├── LoginScreen.tsx
│   │   │   ├── RegisterScreen.tsx
│   │   │   └── AuthForm.tsx
│   │   ├── Discover/           # Swipe Interface
│   │   │   ├── DiscoverScreen.tsx
│   │   │   ├── SwipeCard.tsx
│   │   │   └── PhotoCarousel.tsx
│   │   ├── Matches/            # Match Management
│   │   │   ├── MatchesScreen.tsx
│   │   │   └── MatchCard.tsx
│   │   ├── Chat/               # Chat Interface
│   │   │   ├── ChatScreen.tsx
│   │   │   ├── MessageBubble.tsx
│   │   │   └── ChatInput.tsx
│   │   └── Profile/            # Profile Management
│   │       ├── ProfileScreen.tsx
│   │       ├── EditProfileScreen.tsx
│   │       └── PhotoUpload.tsx
│   ├── services/               # API Services
│   │   ├── authService.ts      # Authentication API
│   │   ├── matchingService.ts  # Matching API
│   │   ├── chatService.ts      # Chat API
│   │   └── profileService.ts   # Profile API
│   ├── config/                 # Configuration
│   │   ├── api.ts              # API Configuration
│   │   ├── constants.ts        # App Constants
│   │   └── theme.ts            # Theme Configuration
│   ├── hooks/                  # Custom Hooks
│   │   ├── useAuth.ts          # Authentication Hook
│   │   ├── useLocation.ts      # Geolocation Hook
│   │   └── useNotifications.ts # Push Notifications
│   ├── utils/                  # Utilities
│   │   ├── storage.ts          # Local Storage
│   │   ├── validation.ts       # Form Validation
│   │   └── helpers.ts          # Helper Functions
│   └── types/                  # TypeScript Types
│       ├── auth.ts             # Authentication Types
│       ├── user.ts             # User Types
│       └── api.ts              # API Response Types
├── android/                    # Android Configuration
│   ├── app/
│   ├── gradle/
│   └── build.gradle
├── ios/                        # iOS Configuration
│   ├── Flame.xcodeproj/
│   ├── Flame/
│   └── Podfile
└── package.json                # Dependencies
```

## 🖥️ Backend Structure (Laravel)

### Core Files
```
backend/
├── app/
│   ├── Http/Controllers/       # API Controllers
│   │   ├── AuthController.php  # Authentication
│   │   ├── MatchingController.php # Matching Logic
│   │   ├── ChatController.php  # Chat Management
│   │   └── ProfileController.php # Profile Management
│   ├── Models/                 # Eloquent Models
│   │   ├── User.php            # User Model
│   │   ├── Match.php           # Match Model
│   │   ├── Message.php         # Message Model
│   │   └── Swipe.php           # Swipe Model
│   ├── Services/               # Business Logic
│   │   ├── MatchingService.php # Matching Algorithm
│   │   ├── NotificationService.php # Push Notifications
│   │   └── GeolocationService.php # Location Services
│   ├── Http/Middleware/        # Custom Middleware
│   │   ├── JwtMiddleware.php   # JWT Authentication
│   │   └── RateLimitMiddleware.php # API Rate Limiting
│   └── Http/Requests/          # Form Requests
│       ├── RegisterRequest.php # Registration Validation
│       └── LoginRequest.php    # Login Validation
├── database/
│   ├── migrations/             # Database Schema
│   │   ├── create_users_table.php
│   │   ├── create_swipes_table.php
│   │   ├── create_matches_table.php
│   │   └── create_messages_table.php
│   ├── seeders/                # Sample Data
│   │   ├── UserSeeder.php      # Sample Users
│   │   └── DatabaseSeeder.php  # Main Seeder
│   └── factories/              # Model Factories
│       └── UserFactory.php     # User Factory
├── routes/
│   ├── api.php                 # API Routes
│   ├── web.php                 # Web Routes
│   └── channels.php            # Broadcasting Routes
├── storage/                    # File Storage
│   ├── app/                    # App Files
│   ├── framework/              # Framework Files
│   └── logs/                   # Log Files
├── config/                     # Configuration
│   ├── app.php                 # App Config
│   ├── database.php            # Database Config
│   ├── jwt.php                 # JWT Config
│   └── cors.php                # CORS Config
└── composer.json               # PHP Dependencies
```

## 🔌 API Structure

### Authentication Endpoints
```
POST   /api/auth/register       # Register new user
POST   /api/auth/login          # Login user
POST   /api/auth/logout         # Logout user
GET    /api/auth/me             # Get current user
POST   /api/auth/refresh        # Refresh JWT token
```

### Profile Endpoints
```
GET    /api/profile             # Get user profile
PUT    /api/profile             # Update profile
POST   /api/profile/upload-photo # Upload photo
DELETE /api/profile/photo/{id}  # Delete photo
```

### Matching Endpoints
```
GET    /api/matches/potential   # Get potential matches
POST   /api/matches/swipe       # Swipe on user
GET    /api/matches             # Get user's matches
GET    /api/matches/{id}/messages # Get messages
POST   /api/matches/{id}/messages # Send message
PUT    /api/matches/{id}/messages/read # Mark as read
```

## 🗄️ Database Schema

### Tables
```sql
users
├── id (Primary Key)
├── name
├── email (Unique)
├── password (Hashed)
├── age
├── gender (male/female/other)
├── bio
├── location
├── latitude
├── longitude
├── photos (JSON)
├── interests (JSON)
├── preferences (JSON)
├── created_at
└── updated_at

swipes
├── id (Primary Key)
├── swiper_id (Foreign Key → users.id)
├── swiped_id (Foreign Key → users.id)
├── direction (left/right)
├── created_at
└── updated_at

matches
├── id (Primary Key)
├── user1_id (Foreign Key → users.id)
├── user2_id (Foreign Key → users.id)
├── created_at
└── updated_at

messages
├── id (Primary Key)
├── match_id (Foreign Key → matches.id)
├── sender_id (Foreign Key → users.id)
├── content
├── read (Boolean)
├── created_at
└── updated_at
```

## 🔧 Configuration Files

### Mobile Configuration
- `package.json` - React Native dependencies
- `metro.config.js` - Metro bundler configuration
- `babel.config.js` - Babel configuration
- `android/app/build.gradle` - Android build configuration
- `ios/Podfile` - iOS dependencies

### Backend Configuration
- `composer.json` - PHP dependencies
- `.env` - Environment variables
- `config/app.php` - Application configuration
- `config/database.php` - Database configuration
- `config/jwt.php` - JWT configuration

## 📱 Platform-Specific Files

### Android
```
mobile/android/
├── app/
│   ├── src/main/
│   │   ├── java/com/flame/     # Java/Kotlin code
│   │   ├── res/                # Resources
│   │   └── AndroidManifest.xml # App manifest
│   └── build.gradle            # Build configuration
└── build.gradle                # Project build configuration
```

### iOS
```
mobile/ios/
├── Flame/
│   ├── AppDelegate.h           # App delegate header
│   ├── AppDelegate.m           # App delegate implementation
│   ├── Info.plist              # App information
│   └── main.m                  # App entry point
├── Flame.xcodeproj/            # Xcode project
└── Podfile                     # CocoaPods dependencies
```

## 🚀 Deployment Structure

### Production Backend
```
/var/www/flame-backend/
├── app/
├── config/
├── database/
├── routes/
├── storage/
├── vendor/
├── .env
└── composer.json
```

### Production Mobile
```
# Android APK
mobile/android/app/build/outputs/apk/release/app-release.apk

# iOS IPA
mobile/ios/build/Flame.ipa
```

## 📊 Monitoring & Logs

### Backend Logs
```
backend/storage/logs/
├── laravel.log                 # Application logs
├── error.log                   # Error logs
└── access.log                  # Access logs
```

### Mobile Logs
```
# React Native
npx react-native log-android    # Android logs
npx react-native log-ios        # iOS logs

# Flipper
# Use Flipper for debugging
```

---

**Clean and organized project structure for efficient development!** 🚀
