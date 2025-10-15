# 📱 Mobile App Testing Guide

Step-by-step guide to test the Flame Dating App mobile features.

## 🚀 Prerequisites

1. **Backend running**: Make sure Laravel server is running at `http://localhost:8000`
2. **Mobile app built**: React Native app should be running on device/emulator
3. **Database ready**: MySQL database with migrations applied

## 📋 Testing Checklist

### ✅ Authentication Testing

#### 1. User Registration
- [ ] Open the app
- [ ] Tap "Sign Up"
- [ ] Fill in registration form:
  - [ ] Name: "Test User"
  - [ ] Email: "test@example.com"
  - [ ] Password: "password123"
  - [ ] Age: 25
  - [ ] Gender: Male
- [ ] Tap "Sign Up"
- [ ] Verify: User is automatically logged in
- [ ] Verify: Redirected to main app

#### 2. User Login
- [ ] Tap "Sign In" (if not already logged in)
- [ ] Enter credentials:
  - [ ] Email: "test@example.com"
  - [ ] Password: "password123"
- [ ] Tap "Sign In"
- [ ] Verify: Successfully logged in
- [ ] Verify: Redirected to main app

#### 3. Logout
- [ ] Go to Profile tab
- [ ] Tap "Sign Out"
- [ ] Verify: Logged out successfully
- [ ] Verify: Redirected to login screen

### ✅ Profile Management Testing

#### 1. Complete Profile
- [ ] Go to Profile tab
- [ ] Tap "Edit Profile"
- [ ] Fill in profile information:
  - [ ] Bio: "Love traveling and photography"
  - [ ] Location: "New York" (or use GPS)
  - [ ] Interests: "Travel, Photography, Music"
- [ ] Tap "Save Changes"
- [ ] Verify: Profile updated successfully

#### 2. Photo Upload
- [ ] In edit mode, tap camera icon
- [ ] Select photo from gallery
- [ ] Verify: Photo uploaded successfully
- [ ] Verify: Photo appears in profile
- [ ] Repeat for up to 6 photos
- [ ] Verify: Can delete photos by tapping X

#### 3. GPS Location
- [ ] In location field, tap GPS button
- [ ] Allow location permission
- [ ] Verify: Location detected automatically
- [ ] Verify: Coordinates displayed
- [ ] Verify: Location name filled in

#### 4. Preferences
- [ ] Scroll to "Match Preferences"
- [ ] Set age range: 20-30
- [ ] Set gender preference: "Female"
- [ ] Set max distance: 50 km
- [ ] Tap "Save Changes"
- [ ] Verify: Preferences saved

### ✅ Discovery & Swiping Testing

#### 1. Browse Potential Matches
- [ ] Go to "Discover" tab
- [ ] Verify: Potential matches loaded
- [ ] Verify: Cards show user info:
  - [ ] Profile photo
  - [ ] Name and age
  - [ ] Location and distance
  - [ ] Bio and interests (when info button tapped)

#### 2. Swipe Actions
- [ ] Swipe right on a card
- [ ] Verify: Card moves right with animation
- [ ] Verify: "LIKE" text appears
- [ ] Swipe left on a card
- [ ] Verify: Card moves left with animation
- [ ] Verify: "NOPE" text appears
- [ ] Tap heart button
- [ ] Verify: Same as swipe right
- [ ] Tap X button
- [ ] Verify: Same as swipe left

#### 3. Photo Carousel
- [ ] Find a user with multiple photos
- [ ] Swipe left/right on photo
- [ ] Verify: Photos change
- [ ] Tap navigation arrows
- [ ] Verify: Photos change
- [ ] Tap dots at top
- [ ] Verify: Jump to specific photo

#### 4. Info Button
- [ ] Tap info button on card
- [ ] Verify: Bio and interests displayed
- [ ] Tap info button again
- [ ] Verify: Info hidden

### ✅ Matching & Chat Testing

#### 1. Get Matches
- [ ] Swipe right on several users
- [ ] Verify: If mutual swipe, match notification appears
- [ ] Verify: "It's a match!" alert shown
- [ ] Go to "Matches" tab
- [ ] Verify: Matches appear in list

#### 2. View Matches
- [ ] In Matches tab, verify each match shows:
  - [ ] Profile photo
  - [ ] Name and age
  - [ ] "Send a message" button
- [ ] Tap on a match
- [ ] Verify: Enter chat screen

#### 3. Send Messages
- [ ] In chat screen, type a message
- [ ] Tap send button
- [ ] Verify: Message appears in chat
- [ ] Verify: Message timestamp shown
- [ ] Send multiple messages
- [ ] Verify: Messages appear in order

#### 4. Real-time Chat
- [ ] Have another user send a message
- [ ] Verify: Message appears automatically
- [ ] Verify: No need to refresh
- [ ] Send a reply
- [ ] Verify: Message sent successfully

### ✅ Navigation Testing

#### 1. Bottom Navigation
- [ ] Tap "Discover" tab
- [ ] Verify: Discover screen shown
- [ ] Tap "Matches" tab
- [ ] Verify: Matches screen shown
- [ ] Tap "Profile" tab
- [ ] Verify: Profile screen shown

#### 2. Screen Transitions
- [ ] Navigate between tabs
- [ ] Verify: Smooth transitions
- [ ] Verify: No loading delays
- [ ] Verify: State preserved

### ✅ Error Handling Testing

#### 1. Network Errors
- [ ] Turn off internet connection
- [ ] Try to swipe
- [ ] Verify: Error message shown
- [ ] Turn internet back on
- [ ] Verify: App recovers

#### 2. Invalid Input
- [ ] Try to register with invalid email
- [ ] Verify: Error message shown
- [ ] Try to login with wrong password
- [ ] Verify: Error message shown

#### 3. Empty States
- [ ] When no potential matches
- [ ] Verify: "No more profiles" message
- [ ] When no matches
- [ ] Verify: "No matches yet" message

## 🐛 Common Issues & Solutions

### Issue: App won't start
**Solution**: 
- Check if backend is running
- Verify API URL in config
- Restart Metro bundler

### Issue: Photos not uploading
**Solution**:
- Check storage permissions
- Verify backend storage configuration
- Check network connection

### Issue: Swipes not working
**Solution**:
- Check API connection
- Verify JWT token
- Check backend logs

### Issue: Chat not real-time
**Solution**:
- Check WebSocket connection
- Verify backend real-time setup
- Check network connectivity

## 📊 Performance Testing

### 1. App Launch Time
- [ ] Measure time to app launch
- [ ] Verify: Under 3 seconds

### 2. Swipe Performance
- [ ] Test rapid swiping
- [ ] Verify: Smooth 60fps animations
- [ ] Verify: No lag or stuttering

### 3. Photo Loading
- [ ] Test photo loading speed
- [ ] Verify: Photos load quickly
- [ ] Verify: No memory issues

### 4. Chat Performance
- [ ] Send many messages quickly
- [ ] Verify: No performance degradation
- [ ] Verify: Messages delivered in order

## 🎯 Success Criteria

### ✅ App is ready for production when:
- [ ] All authentication flows work
- [ ] Profile management is complete
- [ ] Swiping is smooth and responsive
- [ ] Chat is real-time and reliable
- [ ] No crashes or major bugs
- [ ] Performance is acceptable
- [ ] Error handling is robust

## 📝 Testing Notes

### Test Data
- Create multiple test users
- Use different age ranges
- Test with various photo counts
- Test with different locations

### Test Scenarios
- New user onboarding
- Existing user login
- Profile completion
- Swiping behavior
- Match creation
- Chat functionality
- Error recovery

### Test Devices
- Test on different screen sizes
- Test on different OS versions
- Test on different network conditions
- Test with different user permissions

---

**Happy testing! 🔥**

Remember to document any bugs or issues you find during testing.
