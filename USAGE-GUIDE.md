# 📱 How to Use Flame Dating App

Complete guide on how to set up, run, and use the Flame Dating App.

## 🚀 Quick Start Guide

### Step 1: Backend Setup (Laravel)

#### Prerequisites
Make sure you have these installed:
- PHP 8.1 or higher
- Composer
- MySQL 8.0 or higher
- Node.js & NPM

#### Installation
```bash
# Navigate to backend directory
cd backend

# Install PHP dependencies
composer install

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Generate JWT secret
php artisan jwt:secret
```

#### Database Setup
```bash
# Create database in MySQL
mysql -u root -p
CREATE DATABASE flame_dating;
exit

# Update .env file with database credentials
# Edit .env file and set:
DB_DATABASE=flame_dating
DB_USERNAME=root
DB_PASSWORD=your_password

# Run database migrations
php artisan migrate

# Start the server
php artisan serve
```

The backend will be running at `http://localhost:8000`

### Step 2: Mobile App Setup (React Native)

#### Prerequisites
- Node.js 16 or higher
- React Native CLI
- Android Studio (for Android development)
- Xcode (for iOS development)

#### Installation
```bash
# Navigate to mobile directory
cd mobile

# Install dependencies
npm install

# For iOS, install CocoaPods
cd ios
pod install
cd ..
```

#### Configuration
Update the API URL in `src/config/api.ts`:
```typescript
const BASE_URL = 'http://localhost:8000/api'; // Change to your server URL
```

#### Running the App
```bash
# For Android
npx react-native run-android

# For iOS
npx react-native run-ios
```

## 📱 How to Use the Mobile App

### 1. Registration & Login

#### Register New Account
1. Open the app
2. Tap "Sign Up"
3. Fill in the form:
   - Name
   - Email
   - Password (minimum 6 characters)
   - Age (18-99)
   - Gender (Male/Female/Other)
4. Tap "Sign Up"
5. You'll be automatically logged in

#### Login
1. Open the app
2. Tap "Sign In"
3. Enter your email and password
4. Tap "Sign In"

### 2. Profile Setup

#### Complete Your Profile
1. After login, you'll see the Profile screen
2. Tap "Edit Profile"
3. Fill in your information:
   - Bio (optional)
   - Location (or use GPS)
   - Interests (comma-separated)
4. Upload photos:
   - Tap the camera icon
   - Select up to 6 photos
   - Photos will be uploaded automatically
5. Set your preferences:
   - Age range (18-99)
   - Gender preference
   - Maximum distance
6. Tap "Save Changes"

#### Using GPS for Location
1. In the location field, tap the GPS button
2. Allow location permission when prompted
3. Your location will be automatically detected
4. The app will show your coordinates

### 3. Discovering & Swiping

#### Browse Potential Matches
1. Go to the "Discover" tab
2. You'll see potential matches based on your preferences
3. Each card shows:
   - Profile photo
   - Name and age
   - Location and distance
   - Bio and interests (tap info button)

#### Swipe Actions
- **Swipe Right or Tap Heart**: Like the person
- **Swipe Left or Tap X**: Pass on the person
- **Tap Info Button**: View more details

#### Photo Carousel
- If a user has multiple photos, you can:
  - Swipe left/right on the photo
  - Tap the navigation arrows
  - Tap the dots to jump to specific photos

### 4. Matches & Chat

#### When You Get a Match
1. You'll see a "It's a match!" notification
2. Both users will be notified
3. The match will appear in your "Matches" tab

#### Viewing Your Matches
1. Go to the "Matches" tab
2. You'll see all your matches
3. Each match shows:
   - Profile photo
   - Name and age
   - "Send a message" button

#### Starting a Conversation
1. Tap on a match
2. You'll enter the chat screen
3. Type your message
4. Tap send
5. Messages are delivered in real-time

#### Chat Features
- Real-time messaging
- Message timestamps
- Read receipts
- Message history
- Typing indicators (if implemented)

### 5. Profile Management

#### Editing Your Profile
1. Go to the "Profile" tab
2. Tap "Edit Profile"
3. Make your changes
4. Tap "Save Changes"

#### Managing Photos
1. In edit mode, you can:
   - Add new photos (tap + button)
   - Delete photos (tap X on photo)
   - Reorder photos (drag and drop)

#### Updating Preferences
1. In edit mode, scroll to "Match Preferences"
2. Adjust:
   - Minimum age
   - Maximum age
   - Gender preference
   - Maximum distance
3. Save changes

## 🔧 Backend API Usage

### Testing API Endpoints

#### Register User
```bash
curl -X POST http://localhost:8000/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "age": 25,
    "gender": "male"
  }'
```

#### Login User
```bash
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "john@example.com",
    "password": "password123"
  }'
```

#### Get Potential Matches
```bash
curl -X GET http://localhost:8000/api/matches/potential \
  -H "Authorization: Bearer YOUR_JWT_TOKEN"
```

#### Swipe on User
```bash
curl -X POST http://localhost:8000/api/matches/swipe \
  -H "Authorization: Bearer YOUR_JWT_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "swiped_id": 2,
    "direction": "right"
  }'
```

## 🛠️ Development Workflow

### Backend Development
```bash
# Start development server
php artisan serve

# Run tests
php artisan test

# Clear cache
php artisan config:clear
php artisan cache:clear

# View logs
tail -f storage/logs/laravel.log
```

### Mobile Development
```bash
# Start Metro bundler
npx react-native start

# Run on Android
npx react-native run-android

# Run on iOS
npx react-native run-ios

# Debug with Flipper
# Open Flipper and connect to your app
```

## 🔍 Troubleshooting

### Common Issues

#### Backend Issues
- **Database Connection Error**: Check MySQL service and credentials
- **JWT Token Error**: Regenerate JWT secret with `php artisan jwt:secret`
- **CORS Error**: Update CORS configuration in `config/cors.php`
- **File Upload Error**: Check storage permissions

#### Mobile Issues
- **Metro Bundler Error**: Restart with `npx react-native start --reset-cache`
- **Build Error**: Clean build folders
- **Network Error**: Check API URL and network connectivity
- **Permission Error**: Grant necessary permissions in device settings

### Debug Commands
```bash
# Backend debugging
php artisan tinker
php artisan route:list
php artisan config:show

# Mobile debugging
npx react-native log-android
npx react-native log-ios
```

## 📊 Monitoring & Analytics

### Backend Monitoring
- Check Laravel logs in `storage/logs/`
- Monitor database queries
- Track API response times
- Monitor error rates

### Mobile Monitoring
- Use Flipper for debugging
- Monitor app performance
- Track user interactions
- Monitor crash reports

## 🚀 Production Deployment

### Backend Deployment
1. Set up production server (VPS/Cloud)
2. Install Nginx and PHP-FPM
3. Configure SSL certificate
4. Set up database
5. Deploy Laravel application
6. Configure environment variables

### Mobile App Deployment
1. Build release version
2. Test on real devices
3. Submit to app stores
4. Configure push notifications
5. Set up analytics

## 📞 Support

If you encounter any issues:
1. Check the troubleshooting section
2. Review the logs
3. Check the documentation
4. Create an issue in the repository
5. Contact support

---

**Happy dating with Flame! 🔥**
