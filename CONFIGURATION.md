# NSP Gadgets Configuration Guide

## Quick Start

### 1. Database Setup
```bash
# Import the main database schema
mysql -u root -p < database/nspgadgets.sql

# Create users table for authentication
mysql -u root -p < database/users_migration.sql
```

### 2. Environment Setup
Edit `db.php` with your database credentials:
```php
<?php
$host = "localhost";
$user = "root";
$pass = "your_password";
$db = "nspgadgets";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
```

### 3. Start Local Server
```powershell
# From the NSP_Gadgets directory
php -S localhost:8000
```

### 4. Access the Application
- **Home:** http://localhost:8000/index.html
- **Signup:** http://localhost:8000/signup.html
- **Login:** http://localhost:8000/login.html
- **Admin:** http://localhost:8000/admin.html
- **Cart:** http://localhost:8000/cart.php

---

## OAuth Setup (Optional but Recommended)

### Google OAuth 2.0

#### Step 1: Create Project in Google Cloud Console
1. Go to https://console.cloud.google.com/
2. Create a new project (name: "NSP Gadgets")
3. Enable APIs:
   - Go to "APIs & Services" → "Library"
   - Search for "Google+ API"
   - Click "Enable"

#### Step 2: Create OAuth 2.0 Credentials
1. Go to "APIs & Services" → "Credentials"
2. Click "Create Credentials" → "OAuth Client ID"
3. Choose "Web Application"
4. Configure:
   - **Name:** "NSP Gadgets Web"
   - **Authorized origins:**
     ```
     http://localhost:8000
     http://localhost
     https://yourdomain.com
     ```
   - **Authorized redirect URIs:**
     ```
     http://localhost:8000/login.html
     http://localhost:8000/signup.html
     https://yourdomain.com/login.html
     https://yourdomain.com/signup.html
     ```
5. Copy the Client ID

#### Step 3: Update Application
Replace `YOUR_GOOGLE_CLIENT_ID` in these files:
- `login.html` (line with `google.accounts.id.initialize`)
- `signup.html` (line with `google.accounts.id.initialize`)

### Microsoft Azure AD OAuth 2.0

#### Step 1: Register Application in Azure Portal
1. Go to https://portal.azure.com/
2. Search for "App registrations"
3. Click "New registration"
4. Configure:
   - **Name:** "NSP Gadgets"
   - **Supported account types:** "Accounts in any organizational directory (Any Azure AD directory - Multitenant)"
   - **Redirect URI:** (select later)

#### Step 2: Configure Redirect URIs
1. In the registered app, go to "Authentication"
2. Add "Web" platform with redirect URIs:
   ```
   http://localhost:8000/login.html
   http://localhost:8000/signup.html
   https://yourdomain.com/login.html
   https://yourdomain.com/signup.html
   ```

#### Step 3: Create Client Secret
1. Go to "Certificates & secrets"
2. Click "New client secret"
3. Set expiration (recommended: 12 months)
4. Copy the secret value immediately (you won't see it again!)

#### Step 4: Set Environment Variables
On your server, set these environment variables:
```bash
# Linux/Mac
export MICROSOFT_CLIENT_ID="your_client_id_here"
export MICROSOFT_CLIENT_SECRET="your_client_secret_here"

# Windows PowerShell
$env:MICROSOFT_CLIENT_ID = "your_client_id_here"
$env:MICROSOFT_CLIENT_SECRET = "your_client_secret_here"

# Or in .env file (if using dotenv library)
MICROSOFT_CLIENT_ID=your_client_id_here
MICROSOFT_CLIENT_SECRET=your_client_secret_here
```

#### Step 5: Update Application
Replace `YOUR_MICROSOFT_CLIENT_ID` in these files:
- `login.html`
- `signup.html`

---

## API Endpoints Reference

### Authentication APIs

#### `POST /api/signup.php`
Register a new user

**Request:**
```bash
curl -X POST http://localhost:8000/api/signup.php \
  -H "Content-Type: application/x-www-form-urlencoded" \
  -d "fullname=John Doe&email=john@example.com&password=SecurePass123!"
```

**Response:**
```json
{
  "success": true,
  "user_id": 1,
  "email": "john@example.com",
  "message": "User registered successfully"
}
```

#### `POST /api/login.php`
Authenticate user

**Request:**
```bash
curl -X POST http://localhost:8000/api/login.php \
  -H "Content-Type: application/x-www-form-urlencoded" \
  -d "username=john@example.com&password=SecurePass123!"
```

**Response:**
```json
{
  "success": true,
  "user_id": 1,
  "email": "john@example.com",
  "fullname": "John Doe",
  "message": "Login successful"
}
```

#### `POST /api/oauth_callback.php`
Handle OAuth token verification

**For Google:**
```bash
curl -X POST http://localhost:8000/api/oauth_callback.php \
  -H "Content-Type: application/json" \
  -d '{
    "provider": "google",
    "token": "eyJhbGciOiJSUzI1NiIsImtpZCI6IjEyMyJ9..."
  }'
```

**For Microsoft:**
```bash
curl -X POST http://localhost:8000/api/oauth_callback.php \
  -H "Content-Type: application/json" \
  -d '{
    "provider": "microsoft",
    "code": "M.R3_BAY.abc123..."
  }'
```

**Response:**
```json
{
  "success": true,
  "user_id": 1,
  "email": "john@example.com",
  "fullname": "John Doe",
  "new_user": false,
  "message": "Google login successful"
}
```

### Product APIs

#### `GET /api/get_products.php`
Get all products

**Request:**
```bash
curl http://localhost:8000/api/get_products.php
```

**Response:**
```json
[
  {
    "id": 1,
    "name": "Smart Lamp",
    "description": "WiFi-enabled lamp",
    "price": 2999,
    "room": "bedroom",
    "image": "/image/bedroom/lamp.jpg"
  }
]
```

#### `POST /api/save_product.php`
Create or update product (admin only)

#### `POST /api/delete_product.php`
Delete product (admin only)

### Order APIs

#### `GET /api/get_orders.php`
Get all orders (admin only)

#### `POST /api/add_order.php`
Create new order

**Request:**
```bash
curl -X POST http://localhost:8000/api/add_order.php \
  -H "Content-Type: application/json" \
  -d '{
    "name": "John Doe",
    "email": "john@example.com",
    "items": "[{\"name\":\"Smart Lamp\",\"price\":2999}]",
    "total": 2999
  }'
```

#### `POST /api/delete_order.php`
Delete order (admin only)

### Analytics APIs

#### `GET /api/stats.php`
Get analytics data (admin only)

**Response:**
```json
{
  "total_income": 50000,
  "total_orders": 25,
  "unique_customers": 20,
  "todays_orders": 3,
  "series": [
    {"date": "2024-01-01", "income": 1000},
    {"date": "2024-01-02", "income": 1500}
  ]
}
```

---

## Database Schema

### Users Table
```sql
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `fullname` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL UNIQUE,
  `password` varchar(255) NULL,
  `oauth_provider` varchar(50) NULL,
  `oauth_id` varchar(255) NULL,
  `avatar_url` text NULL,
  `auth_method` varchar(50) DEFAULT 'email',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_email` (`email`),
  INDEX `idx_oauth_provider` (`oauth_provider`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### Products Table
```sql
CREATE TABLE `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `name` varchar(255) NOT NULL,
  `description` text,
  `price` decimal(10, 2) NOT NULL,
  `room` varchar(100),
  `image_url` text,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

### Orders Table
```sql
CREATE TABLE `orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `customer_name` varchar(255) NOT NULL,
  `customer_email` varchar(255) NOT NULL,
  `items` json NOT NULL,
  `total` decimal(10, 2) NOT NULL,
  `status` varchar(50) DEFAULT 'pending',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

---

## Session Management

### Session Variables (Set after Login)
```php
$_SESSION['user_id']      // int: User ID from database
$_SESSION['email']         // string: User email
$_SESSION['fullname']      // string: User's full name
$_SESSION['auth_method']   // string: 'email', 'google', or 'microsoft'
$_SESSION['login_time']    // int: Unix timestamp of login
```

### Protecting Pages
Add this to the top of any protected PHP file:
```php
<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.html');
    exit;
}
?>
```

### Logout
Create `api/logout.php`:
```php
<?php
session_start();
session_destroy();
header('Location: index.html');
exit;
?>
```

---

## Performance Optimization

### Password Hashing Cost Factor
The current cost factor is 12 (in `api/signup.php`):
```php
$hashedPassword = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
```

**Timing:**
- Cost 10: ~10ms per hash
- Cost 11: ~20ms per hash
- Cost 12: ~40ms per hash
- Cost 13: ~80ms per hash

Increase cost for better security on high-traffic sites. Decrease for faster signup on low-powered servers.

### Database Indexes
All critical queries use indexes:
- `users.email` (UNIQUE, for fast lookups)
- `users.oauth_provider` (for OAuth user queries)
- `orders.customer_email` (for order lookups)
- `products.room` (for room-based filtering)

---

## Security Checklist

- [ ] Generate strong passwords for database users
- [ ] Enable HTTPS in production (update OAuth redirect URIs)
- [ ] Use environment variables for sensitive data
- [ ] Set `session.secure=true` in php.ini (HTTPS only)
- [ ] Set `session.httponly=true` in php.ini (prevents XSS cookie theft)
- [ ] Keep PHP updated to latest version
- [ ] Regularly back up the database
- [ ] Monitor login attempts for suspicious activity
- [ ] Implement CSRF tokens for form submissions
- [ ] Validate and sanitize all user inputs

---

## Troubleshooting

### "Connection failed: Unknown database"
- Verify database name in `db.php`
- Ensure MySQL is running
- Check credentials are correct

### "Headers already sent" error
- Remove any whitespace before `<?php` tag
- Ensure `session_start()` is called before any output

### OAuth buttons not working
- Check that JavaScript SDK scripts are loaded
- Verify Client IDs are correct and updated
- Check browser console for error messages
- Ensure redirect URIs are configured in provider console

### Password verification fails
- Verify password column is at least VARCHAR(255)
- Check that signup is hashing passwords
- Test with SQL: `SELECT password FROM users LIMIT 1;` (should start with $2y$)

### Users table not found
- Run users migration: `mysql -u root -p < database/users_migration.sql`
- Verify migration script executed without errors

---

## File Locations

| File | Purpose |
|------|---------|
| `db.php` | Database connection configuration |
| `api/signup.php` | User registration |
| `api/login.php` | User authentication |
| `api/oauth_callback.php` | OAuth token verification |
| `login.html` | Login form UI |
| `signup.html` | Signup form UI |
| `admin.html` | Admin dashboard |
| `database/users_migration.sql` | Database schema for users |
| `AUTHENTICATION_SETUP.md` | Detailed authentication guide |

---

**Last Updated:** January 2025
