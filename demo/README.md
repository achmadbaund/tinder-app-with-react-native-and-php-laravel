# 🧪 Demo & Testing

This folder contains demo scripts and testing guides for the Flame Dating App.

## 📁 Contents

- **`test-api.sh`** - Automated API testing script
- **`mobile-test.md`** - Mobile app testing checklist
- **`README.md`** - This file

## 🚀 Quick Demo

### 1. Test Backend API
```bash
# Make sure backend is running
cd backend
php artisan serve

# Run the demo script
cd demo
./test-api.sh
```

### 2. Test Mobile App
1. Follow the setup instructions in [QUICK-START.md](../QUICK-START.md)
2. Use the testing checklist in [mobile-test.md](mobile-test.md)
3. Test all features systematically

## 🔧 Demo Script Features

The `test-api.sh` script demonstrates:
- User registration
- User login
- Getting user info
- Finding potential matches
- Swiping on users
- Getting matches
- User logout

## 📱 Mobile Testing Features

The mobile testing guide covers:
- Authentication flows
- Profile management
- Photo upload
- GPS location
- Swiping interface
- Chat functionality
- Navigation
- Error handling
- Performance testing

## 🎯 Testing Goals

### Backend Testing
- ✅ All API endpoints work
- ✅ Authentication is secure
- ✅ Database operations are correct
- ✅ Error handling is proper

### Mobile Testing
- ✅ UI/UX is smooth
- ✅ All features work as expected
- ✅ Performance is acceptable
- ✅ Error handling is robust

## 🐛 Troubleshooting

### API Demo Issues
- **Server not running**: Start with `php artisan serve`
- **Database errors**: Check MySQL connection and migrations
- **Permission errors**: Make script executable with `chmod +x test-api.sh`

### Mobile Testing Issues
- **App won't start**: Check backend connection and API URL
- **Features not working**: Verify backend is running and accessible
- **Performance issues**: Check device resources and network

## 📊 Expected Results

### API Demo
- All API calls should return success responses
- JWT tokens should be generated and used correctly
- Database should be populated with test data
- No error messages should appear

### Mobile Testing
- App should launch without issues
- All screens should load properly
- Swiping should be smooth and responsive
- Chat should work in real-time
- Photos should upload successfully

## 🔗 Related Documentation

- [QUICK-START.md](../QUICK-START.md) - Quick setup guide
- [USAGE-GUIDE.md](../USAGE-GUIDE.md) - Complete usage guide
- [SETUP.md](../SETUP.md) - Detailed setup instructions
- [README.md](../README.md) - Main project documentation

---

**Happy testing! 🔥**
