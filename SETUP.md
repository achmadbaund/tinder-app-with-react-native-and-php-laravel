# 🚀 Setup Instructions - Flame Dating App

## Prerequisites

### Backend (Laravel)
- PHP 8.1+
- Composer
- MySQL 8.0+
- Node.js & NPM

### Mobile (React Native)
- Node.js 16+
- React Native CLI
- Android Studio (for Android)
- Xcode (for iOS)

## 1. Backend Setup (Laravel)

### Installation
```bash
cd backend
composer install
```

### Environment Configuration
```bash
cp .env.example .env
```

Update `.env` file:
```env
APP_NAME=Flame
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=flame_dating
DB_USERNAME=root
DB_PASSWORD=

JWT_SECRET=
JWT_ALGO=HS256
```

### Generate Keys
```bash
php artisan key:generate
php artisan jwt:secret
```

### Database Setup
```bash
# Create database
mysql -u root -p
CREATE DATABASE flame_dating;

# Run migrations
php artisan migrate
```

### Start Server
```bash
php artisan serve
# Server runs at http://localhost:8000
```

## 2. Mobile App Setup (React Native)

### Installation
```bash
cd mobile
npm install
```

### iOS Setup
```bash
cd ios
pod install
cd ..
npx react-native run-ios
```

### Android Setup
```bash
npx react-native run-android
```

### Configuration
Update `src/config/api.ts`:
```typescript
const BASE_URL = 'http://localhost:8000/api'; // Change to your server URL
```

## 3. Database Schema

### Tables Created
- **users** - User profiles & preferences
- **swipes** - Swipe history
- **matches** - Mutual matches
- **messages** - Chat messages

### Sample Data (Optional)
```bash
cd backend
php artisan db:seed
```

## 4. Testing

### Backend API Testing
```bash
# Test authentication
curl -X POST http://localhost:8000/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{"name":"Test User","email":"test@example.com","password":"password123","age":25,"gender":"male"}'

# Test login
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"test@example.com","password":"password123"}'
```

### Mobile App Testing
1. Register new account
2. Upload profile photos
3. Set location with GPS
4. Test swipe functionality
5. Test real-time chat

## 5. Production Deployment

### Backend (Laravel)
1. **Server Setup**
   ```bash
   # Update .env for production
   APP_ENV=production
   APP_DEBUG=false
   DB_HOST=your_production_db_host
   ```

2. **Optimization**
   ```bash
   composer install --optimize-autoloader --no-dev
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

3. **Web Server** (Nginx)
   ```nginx
   server {
       listen 80;
       server_name your-domain.com;
       root /path/to/backend/public;
       
       index index.php;
       
       location / {
           try_files $uri $uri/ /index.php?$query_string;
       }
       
       location ~ \.php$ {
           fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
           fastcgi_index index.php;
           fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
           include fastcgi_params;
       }
   }
   ```

### Mobile App
1. **Android**
   ```bash
   cd mobile
   npx react-native build-android --mode=release
   ```

2. **iOS**
   ```bash
   cd mobile
   npx react-native build-ios --mode=Release
   ```

## 6. Environment Variables

### Backend (.env)
```env
# App
APP_NAME=Flame
APP_ENV=production
APP_KEY=base64:your_app_key
APP_DEBUG=false
APP_URL=https://your-domain.com

# Database
DB_CONNECTION=mysql
DB_HOST=your_db_host
DB_PORT=3306
DB_DATABASE=flame_dating
DB_USERNAME=your_db_user
DB_PASSWORD=your_db_password

# JWT
JWT_SECRET=your_jwt_secret
JWT_ALGO=HS256

# Storage
FILESYSTEM_DISK=s3
AWS_ACCESS_KEY_ID=your_aws_key
AWS_SECRET_ACCESS_KEY=your_aws_secret
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=your_bucket_name

# Push Notifications
FCM_SERVER_KEY=your_fcm_key
PUSHER_APP_ID=your_pusher_id
PUSHER_APP_KEY=your_pusher_key
PUSHER_APP_SECRET=your_pusher_secret
```

### Mobile (config/api.ts)
```typescript
const BASE_URL = 'https://your-domain.com/api';
const FCM_SERVER_KEY = 'your_fcm_key';
```

## 7. Troubleshooting

### Backend Issues
- **Database Connection**: Check MySQL service and credentials
- **JWT Error**: Regenerate JWT secret with `php artisan jwt:secret`
- **Permission Error**: Set proper permissions for storage folder
- **CORS Error**: Update CORS configuration in `config/cors.php`

### Mobile Issues
- **Metro Bundler**: Restart with `npx react-native start --reset-cache`
- **iOS Build**: Clean build folder with `cd ios && xcodebuild clean`
- **Android Build**: Clean with `cd android && ./gradlew clean`
- **Network Error**: Check API URL and network connectivity

### Common Solutions
```bash
# Backend
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear

# Mobile
npx react-native start --reset-cache
cd ios && pod install && cd ..
```

## 8. Development Tips

### Backend Development
- Use `php artisan tinker` for testing
- Enable query logging for debugging
- Use Laravel Telescope for monitoring
- Implement proper error handling

### Mobile Development
- Use Flipper for debugging
- Enable remote debugging
- Use React Native Debugger
- Test on real device for performance

## 9. Security Checklist

### Backend Security
- [ ] JWT secret is secure
- [ ] Database credentials are secure
- [ ] CORS is properly configured
- [ ] Input validation is implemented
- [ ] Rate limiting is enabled
- [ ] HTTPS is enabled in production

### Mobile Security
- [ ] API keys are secure
- [ ] Token storage is encrypted
- [ ] Certificate pinning is implemented
- [ ] Biometric authentication is enabled
- [ ] App is signed properly

## 10. Monitoring & Analytics

### Backend Monitoring
- Laravel Telescope
- Database query monitoring
- API response time tracking
- Error logging

### Mobile Analytics
- Firebase Analytics
- Crash reporting
- Performance monitoring
- User behavior tracking

---

**Setup complete! App ready for development and production.** 🚀
