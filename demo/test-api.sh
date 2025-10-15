#!/bin/bash

# Flame Dating App - API Testing Script
# This script demonstrates how to use the API endpoints

echo "🔥 Flame Dating App - API Testing Demo"
echo "======================================"

# Base URL
BASE_URL="http://localhost:8000/api"

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Function to print colored output
print_status() {
    echo -e "${GREEN}✅ $1${NC}"
}

print_error() {
    echo -e "${RED}❌ $1${NC}"
}

print_info() {
    echo -e "${BLUE}ℹ️  $1${NC}"
}

print_warning() {
    echo -e "${YELLOW}⚠️  $1${NC}"
}

# Check if server is running
echo "Checking if server is running..."
if curl -s "$BASE_URL" > /dev/null; then
    print_status "Server is running at $BASE_URL"
else
    print_error "Server is not running. Please start the Laravel server with: php artisan serve"
    exit 1
fi

echo ""
echo "🚀 Starting API Demo..."
echo ""

# 1. Register a new user
echo "1. Registering a new user..."
REGISTER_RESPONSE=$(curl -s -X POST "$BASE_URL/auth/register" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "age": 25,
    "gender": "male"
  }')

if echo "$REGISTER_RESPONSE" | grep -q "success"; then
    print_status "User registered successfully"
    echo "$REGISTER_RESPONSE" | jq '.' 2>/dev/null || echo "$REGISTER_RESPONSE"
else
    print_error "Failed to register user"
    echo "$REGISTER_RESPONSE"
fi

echo ""

# 2. Login user
echo "2. Logging in user..."
LOGIN_RESPONSE=$(curl -s -X POST "$BASE_URL/auth/login" \
  -H "Content-Type: application/json" \
  -d '{
    "email": "john@example.com",
    "password": "password123"
  }')

if echo "$LOGIN_RESPONSE" | grep -q "success"; then
    print_status "User logged in successfully"
    # Extract token
    TOKEN=$(echo "$LOGIN_RESPONSE" | jq -r '.token' 2>/dev/null)
    if [ "$TOKEN" != "null" ] && [ "$TOKEN" != "" ]; then
        print_info "JWT Token: ${TOKEN:0:50}..."
    fi
else
    print_error "Failed to login user"
    echo "$LOGIN_RESPONSE"
    exit 1
fi

echo ""

# 3. Get current user
echo "3. Getting current user info..."
if [ -n "$TOKEN" ]; then
    USER_RESPONSE=$(curl -s -X GET "$BASE_URL/auth/me" \
      -H "Authorization: Bearer $TOKEN")
    
    if echo "$USER_RESPONSE" | grep -q "success"; then
        print_status "User info retrieved successfully"
        echo "$USER_RESPONSE" | jq '.' 2>/dev/null || echo "$USER_RESPONSE"
    else
        print_error "Failed to get user info"
        echo "$USER_RESPONSE"
    fi
else
    print_warning "No token available, skipping user info request"
fi

echo ""

# 4. Register another user for testing
echo "4. Registering another user for testing..."
REGISTER_RESPONSE2=$(curl -s -X POST "$BASE_URL/auth/register" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Jane Smith",
    "email": "jane@example.com",
    "password": "password123",
    "age": 23,
    "gender": "female"
  }')

if echo "$REGISTER_RESPONSE2" | grep -q "success"; then
    print_status "Second user registered successfully"
else
    print_warning "Second user might already exist or failed to register"
fi

echo ""

# 5. Get potential matches
echo "5. Getting potential matches..."
if [ -n "$TOKEN" ]; then
    MATCHES_RESPONSE=$(curl -s -X GET "$BASE_URL/matches/potential" \
      -H "Authorization: Bearer $TOKEN")
    
    if echo "$MATCHES_RESPONSE" | grep -q "success"; then
        print_status "Potential matches retrieved successfully"
        echo "$MATCHES_RESPONSE" | jq '.' 2>/dev/null || echo "$MATCHES_RESPONSE"
    else
        print_error "Failed to get potential matches"
        echo "$MATCHES_RESPONSE"
    fi
else
    print_warning "No token available, skipping matches request"
fi

echo ""

# 6. Test swipe (if we have matches)
echo "6. Testing swipe functionality..."
if [ -n "$TOKEN" ]; then
    # First, get potential matches to get a user ID
    MATCHES_RESPONSE=$(curl -s -X GET "$BASE_URL/matches/potential" \
      -H "Authorization: Bearer $TOKEN")
    
    # Extract first user ID (this is a simplified approach)
    USER_ID=$(echo "$MATCHES_RESPONSE" | jq -r '.data[0].id' 2>/dev/null)
    
    if [ "$USER_ID" != "null" ] && [ "$USER_ID" != "" ]; then
        print_info "Swiping on user ID: $USER_ID"
        
        SWIPE_RESPONSE=$(curl -s -X POST "$BASE_URL/matches/swipe" \
          -H "Authorization: Bearer $TOKEN" \
          -H "Content-Type: application/json" \
          -d "{
            \"swiped_id\": $USER_ID,
            \"direction\": \"right\"
          }")
        
        if echo "$SWIPE_RESPONSE" | grep -q "success"; then
            print_status "Swipe recorded successfully"
            echo "$SWIPE_RESPONSE" | jq '.' 2>/dev/null || echo "$SWIPE_RESPONSE"
        else
            print_error "Failed to record swipe"
            echo "$SWIPE_RESPONSE"
        fi
    else
        print_warning "No users available for swiping"
    fi
else
    print_warning "No token available, skipping swipe test"
fi

echo ""

# 7. Get matches
echo "7. Getting user matches..."
if [ -n "$TOKEN" ]; then
    USER_MATCHES_RESPONSE=$(curl -s -X GET "$BASE_URL/matches" \
      -H "Authorization: Bearer $TOKEN")
    
    if echo "$USER_MATCHES_RESPONSE" | grep -q "success"; then
        print_status "User matches retrieved successfully"
        echo "$USER_MATCHES_RESPONSE" | jq '.' 2>/dev/null || echo "$USER_MATCHES_RESPONSE"
    else
        print_error "Failed to get user matches"
        echo "$USER_MATCHES_RESPONSE"
    fi
else
    print_warning "No token available, skipping matches request"
fi

echo ""

# 8. Logout
echo "8. Logging out user..."
if [ -n "$TOKEN" ]; then
    LOGOUT_RESPONSE=$(curl -s -X POST "$BASE_URL/auth/logout" \
      -H "Authorization: Bearer $TOKEN")
    
    if echo "$LOGOUT_RESPONSE" | grep -q "success"; then
        print_status "User logged out successfully"
    else
        print_warning "Logout might have failed or user already logged out"
    fi
else
    print_warning "No token available, skipping logout"
fi

echo ""
echo "🎉 API Demo completed!"
echo ""
echo "📚 Next steps:"
echo "1. Test the mobile app"
echo "2. Try different API endpoints"
echo "3. Check the database for created data"
echo "4. Read the full documentation"
echo ""
echo "🔗 Useful links:"
echo "- API Documentation: http://localhost:8000/api"
echo "- Laravel Logs: storage/logs/laravel.log"
echo "- Database: Check your MySQL database 'flame_dating'"
echo ""
echo "Happy testing! 🔥"
