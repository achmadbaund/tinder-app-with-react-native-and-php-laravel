# ⚡ Quick Start - Flame Dating App

Get up and running with Flame Dating App in 5 minutes!

## 🚀 Backend Setup (2 minutes)

```bash
# 1. Navigate to backend
cd backend

# 2. Install dependencies
composer install

# 3. Setup environment
cp .env.example .env
php artisan key:generate
php artisan jwt:secret

# 4. Create database
mysql -u root -p -e "CREATE DATABASE flame_dating;"

# 5. Update .env with database credentials
# DB_DATABASE=flame_dating
# DB_USERNAME=root
# DB_PASSWORD=your_password

# 6. Run migrations
php artisan migrate

# 7. Start server
php artisan serve
```

✅ Backend running at `http://localhost:8000`

## 📱 Mobile Setup (3 minutes)

```bash
# 1. Navigate to mobile
cd mobile

# 2. Install dependencies
npm install

# 3. For iOS only
cd ios && pod install && cd ..

# 4. Update API URL in src/config/api.ts
# const BASE_URL = 'http://localhost:8000/api';

# 5. Run the app
npx react-native run-android  # For Android
# OR
npx react-native run-ios      # For iOS
```

✅ Mobile app running on your device/emulator

## 🎯 Test the App

### 1. Register Account
- Open the app
- Tap "Sign Up"
- Fill in: Name, Email, Password, Age, Gender
- Tap "Sign Up"

### 2. Complete Profile
- Tap "Edit Profile"
- Add bio, location, interests
- Upload photos (up to 6)
- Set preferences
- Tap "Save Changes"

### 3. Start Swiping
- Go to "Discover" tab
- Swipe right to like, left to pass
- View multiple photos by swiping
- Tap info button for details

### 4. Chat with Matches
- When you get a match, go to "Matches" tab
- Tap on a match to start chatting
- Send messages in real-time

## 🔧 Quick Commands

### Backend
```bash
php artisan serve          # Start server
php artisan migrate        # Run migrations
php artisan test           # Run tests
php artisan tinker         # Interactive shell
```

### Mobile
```bash
npx react-native start     # Start Metro bundler
npx react-native run-android  # Run on Android
npx react-native run-ios   # Run on iOS
npx react-native log-android  # View Android logs
```

## 🐛 Quick Fixes

### Backend Issues
```bash
# Database connection error
php artisan config:clear
php artisan cache:clear

# JWT token error
php artisan jwt:secret

# Permission error
chmod -R 755 storage bootstrap/cache
```

### Mobile Issues
```bash
# Metro bundler issues
npx react-native start --reset-cache

# Build issues
cd android && ./gradlew clean && cd ..
cd ios && xcodebuild clean && cd ..

# Network issues
# Check API URL in src/config/api.ts
```

## 📊 Test API

```bash
# Register user
curl -X POST http://localhost:8000/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{"name":"Test User","email":"test@example.com","password":"password123","age":25,"gender":"male"}'

# Login user
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"test@example.com","password":"password123"}'
```

## 🎉 You're Ready!

Your Flame Dating App is now running! 

- **Backend**: `http://localhost:8000`
- **Mobile**: Running on your device
- **API**: Ready to handle requests
- **Database**: Set up with sample data

## 📚 Next Steps

1. **Read the full documentation**: [README.md](README.md)
2. **Detailed setup guide**: [SETUP.md](SETUP.md)
3. **Complete usage guide**: [USAGE-GUIDE.md](USAGE-GUIDE.md)
4. **Project structure**: [PROJECT-STRUCTURE.md](PROJECT-STRUCTURE.md)

## 🆘 Need Help?

- Check [troubleshooting section](SETUP.md#troubleshooting)
- Review [common issues](USAGE-GUIDE.md#troubleshooting)
- Create an issue in the repository

---

**Happy coding! 🔥**
