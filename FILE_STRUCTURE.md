# NSP Gadgets - Complete File Structure & Documentation

## 📋 Project Overview
NSP Gadgets is a full-featured e-commerce website for smart home gadgets with:
- ✅ Room-based product browsing
- ✅ Real-time shopping cart
- ✅ AJAX-based checkout
- ✅ Admin dashboard with analytics
- ✅ User authentication (Email + Google + Microsoft OAuth)
- ✅ Order management
- ✅ Secure bcrypt password hashing

---

## 📁 Directory Structure

```
NSP_Gadgets/
│
├── 📖 DOCUMENTATION (START HERE)
│   ├── README.md                              # This file
│   ├── QUICK_REFERENCE.md                     # 5-minute quick start guide ⭐
│   ├── AUTHENTICATION_SETUP.md                # Complete auth setup guide
│   ├── AUTHENTICATION_SUMMARY.md              # Technical implementation details
│   ├── CONFIGURATION.md                       # System configuration & APIs
│   └── NSP_Gadgets_Project_Report.md          # Full project report
│
├── 🏠 FRONTEND - HTML Pages
│   ├── index.html                             # Home page / product grid
│   ├── bedroom.html                           # Bedroom products
│   ├── livingroom.html                        # Living room products
│   ├── kitchen.html                           # Kitchen products
│   ├── bathroom.html                          # Bathroom products
│   ├── garage.html                            # Garage products
│   ├── garden.html                            # Garden products
│   ├── hall.html                              # Hall products
│   ├── enterimentroom.html                    # Entertainment room products
│   ├── swimmingpool.html                      # Swimming pool products
│   ├── product-detail.html                    # Product detail page
│   ├── order-history.html                     # User order history
│   ├── cart.html                              # Shopping cart
│   ├── login.html                             # Login with OAuth buttons ⭐ NEW
│   ├── signup.html                            # Registration with strength meter ⭐ NEW
│   ├── admin.html                             # Admin dashboard with analytics ⭐ NEW
│   ├── bill.html                              # Order confirmation page
│   └── submit_order.html                      # Checkout form (fallback)
│
├── 🎨 STYLES - CSS Files
│   ├── css/
│   │   ├── styles.css                         # Main stylesheet
│   │   ├── fonts.css                          # Font definitions
│   ├── login.css                              # Login/signup styles + OAuth buttons
│   ├── unified-styles.css                     # Unified component styles
│   ├── global-styles.css                      # Global styles
│   └── offline.css                            # Offline fallback styles
│
├── 📜 SCRIPTS - JavaScript Files
│   ├── jss/
│   │   ├── scripts.js                         # Main app logic + Admin functions ⭐ UPDATED
│   │   ├── room-pages.js                      # Room page specific logic
│   │   ├── product-detail.js                  # Product detail page logic
│   │   ├── order-history.js                   # Order history page logic
│   │   └── nav-dropdown.js                    # Navigation dropdown
│   ├── login.js                               # Login form + OAuth handlers ⭐ NEW
│   ├── signup.js                              # Signup form + validation ⭐ NEW
│   └── sw.js                                  # Service worker for offline support
│
├── 🔧 BACKEND - PHP Files (Includes API endpoints)
│   ├── db.php                                 # Database connection (CONFIGURE THIS)
│   ├── logout.php                             # Session logout
│   ├── submit_order.php                       # Server-side order processing
│   ├── bill.php                               # Bill/receipt generation
│   │
│   └── api/                                   # REST API Endpoints
│       ├── 🔐 AUTHENTICATION
│       │   ├── login.php                      # POST: Email/password login ⭐ NEW
│       │   ├── signup.php                     # POST: User registration ⭐ NEW
│       │   └── oauth_callback.php             # POST: OAuth token verification ⭐ NEW
│       │
│       ├── 📦 PRODUCTS
│       │   ├── get_products.php               # GET: List all products
│       │   ├── save_product.php               # POST: Create/update product (admin)
│       │   └── delete_product.php             # POST: Delete product (admin)
│       │
│       ├── 📋 ORDERS
│       │   ├── get_orders.php                 # GET: List orders (admin)
│       │   ├── add_order.php                  # POST: Create new order
│       │   └── delete_order.php               # POST: Delete order (admin)
│       │
│       └── 📊 ANALYTICS
│           └── stats.php                      # GET: Analytics data (admin)
│
├── 💾 DATABASE
│   ├── database/
│   │   ├── nspgadgets.sql                     # Main database schema (products, orders)
│   │   └── users_migration.sql                # Users table schema ⭐ NEW
│
├── 🖼️  MEDIA
│   ├── image/
│   │   ├── bedroom/                           # Bedroom product images
│   │   ├── enteriamennt/                      # Entertainment room images
│   │   ├── hall/                              # Hall product images
│   │   ├── livingroom/                        # Living room product images
│   │   └── pool/                              # Swimming pool product images
│   └── video/                                 # Video files (if any)
│
└── 📦 CONFIGURATION
    ├── package.json                           # (Optional) Node.js dependencies
    └── .htaccess                              # (Optional) Apache rewrite rules
```

---

## 🎯 Quick Navigation

### For First-Time Users
1. **Start here:** `QUICK_REFERENCE.md` (5 minutes)
2. **Setup guide:** `CONFIGURATION.md` (10 minutes)
3. **Run server:** `php -S localhost:8000`
4. **Test signup:** `http://localhost:8000/signup.html`

### For Developers
1. **Authentication details:** `AUTHENTICATION_SETUP.md`
2. **API reference:** `CONFIGURATION.md` (API Endpoints section)
3. **Implementation details:** `AUTHENTICATION_SUMMARY.md`
4. **Database schema:** `database/users_migration.sql` and `database/nspgadgets.sql`

### For Administrators
1. **Admin dashboard:** `http://localhost:8000/admin.html`
2. **Order management:** See admin dashboard
3. **Product management:** Admin dashboard → Products section

### For Deployers
1. **Pre-deployment checklist:** `QUICK_REFERENCE.md` (Production Deployment section)
2. **Environment setup:** `CONFIGURATION.md` (Environment Setup section)
3. **Security checklist:** `AUTHENTICATION_SETUP.md` (Security Best Practices)

---

## 📊 Database Schema

### Users Table (NEW)
```sql
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    fullname VARCHAR(255),
    email VARCHAR(255) UNIQUE,
    password VARCHAR(255),           -- bcrypt hash
    oauth_provider VARCHAR(50),      -- 'google', 'microsoft'
    oauth_id VARCHAR(255),
    avatar_url TEXT,
    auth_method VARCHAR(50),         -- 'email', 'google', 'microsoft'
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_oauth_provider (oauth_provider)
);
```

### Products Table
```sql
CREATE TABLE products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255),
    description TEXT,
    price DECIMAL(10,2),
    room VARCHAR(100),               -- 'bedroom', 'kitchen', etc.
    image_url TEXT,
    created_at TIMESTAMP
);
```

### Orders Table
```sql
CREATE TABLE orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    customer_name VARCHAR(255),
    customer_email VARCHAR(255),
    items JSON,                      -- Array of {name, price, quantity}
    total DECIMAL(10,2),
    status VARCHAR(50),              -- 'pending', 'completed'
    created_at TIMESTAMP
);
```

---

## 🔐 Authentication System

### Signup Flow
```
User visits /signup.html
    ↓
Enters: Full Name, Email, Password (with strength meter)
    ↓
Client-side validation (checkmarks for each field)
    ↓
POST to /api/signup.php
    ↓
Backend: Hash password (bcrypt cost 12), check duplicate email
    ↓
Insert into users table
    ↓
Create session, return success response
    ↓
Redirect to /login.html
```

### Login Flow (Email/Password)
```
User visits /login.html
    ↓
Enters: Email, Password
    ↓
POST to /api/login.php
    ↓
Backend: Query users table, verify bcrypt hash
    ↓
Create session with user data
    ↓
Redirect to /index.html
```

### OAuth Flow (Google/Microsoft)
```
User clicks "Sign in with Google/Microsoft"
    ↓
Redirected to Google/Microsoft login
    ↓
User authenticates and authorizes
    ↓
Redirect back to callback handler with token/code
    ↓
POST to /api/oauth_callback.php
    ↓
Backend: Verify token, extract user info
    ↓
Check if user exists, create if new
    ↓
Create session, return success
    ↓
Redirect to /index.html
```

---

## 🔌 API Endpoints

### Authentication APIs

| Method | Endpoint | Purpose | Auth |
|--------|----------|---------|------|
| POST | `/api/signup.php` | Register new user | None |
| POST | `/api/login.php` | Login with email/password | None |
| POST | `/api/oauth_callback.php` | OAuth token verification | None |

### Product APIs

| Method | Endpoint | Purpose | Auth |
|--------|----------|---------|------|
| GET | `/api/get_products.php` | List all products | None |
| POST | `/api/save_product.php` | Create/update product | Admin |
| POST | `/api/delete_product.php` | Delete product | Admin |

### Order APIs

| Method | Endpoint | Purpose | Auth |
|--------|----------|---------|------|
| GET | `/api/get_orders.php` | List all orders | Admin |
| POST | `/api/add_order.php` | Create new order | None |
| POST | `/api/delete_order.php` | Delete order | Admin |

### Analytics APIs

| Method | Endpoint | Purpose | Auth |
|--------|----------|---------|------|
| GET | `/api/stats.php` | Get analytics data | Admin |

---

## 🛠️ Setup Instructions

### Step 1: Configure Database
Edit `db.php`:
```php
$host = "localhost";
$user = "root";
$pass = "your_password";
$db = "nspgadgets";
```

### Step 2: Create Database
```bash
mysql -u root -p < database/nspgadgets.sql
mysql -u root -p < database/users_migration.sql
```

### Step 3: Configure OAuth (Optional)
1. **Google:** Copy Client ID to `login.html` and `signup.html`
2. **Microsoft:** Set environment variables `MICROSOFT_CLIENT_ID` and `MICROSOFT_CLIENT_SECRET`

### Step 4: Start Server
```powershell
php -S localhost:8000
```

### Step 5: Test
- **Signup:** http://localhost:8000/signup.html
- **Login:** http://localhost:8000/login.html
- **Admin:** http://localhost:8000/admin.html

---

## 🔒 Security Features

✅ **Implemented:**
- Bcrypt password hashing (cost factor 12, ~80ms per hash)
- Prepared statements (prevent SQL injection)
- Unique email constraint (prevent duplicate accounts)
- Password strength meter (5-level indicator)
- Session-based authentication
- CSRF-ready OAuth implementation (state parameter)

⚠️ **Recommendations:**
- Enable HTTPS in production
- Implement rate limiting
- Add account lockout protection
- Set up session timeout
- Regular database backups

---

## 📚 Key Files Explained

### Core Configuration
- **`db.php`** - Database connection. **MUST CONFIGURE WITH YOUR CREDENTIALS**

### Authentication (NEW)
- **`api/signup.php`** - User registration with bcrypt hashing
- **`api/login.php`** - Email/password authentication
- **`api/oauth_callback.php`** - Google and Microsoft OAuth token verification
- **`login.html`** - Login form with OAuth buttons
- **`signup.html`** - Signup form with password strength meter
- **`login.js`** - Login form handling and OAuth handlers
- **`signup.js`** - Signup validation and API integration
- **`login.css`** - Styles for login/signup and OAuth buttons

### Products & Orders
- **`api/get_products.php`** - Retrieve products from database
- **`api/add_order.php`** - Process new orders
- **`cart.php`** - Shopping cart with AJAX checkout
- **`bill.php`** - Order confirmation

### Admin & Analytics
- **`admin.html`** - Admin dashboard with orders and analytics
- **`api/stats.php`** - Analytics data (income, orders, customers)
- **`jss/scripts.js`** - Admin functions (order management, stats)

### Frontend App
- **`index.html`** - Home/product browse page
- **`bedroom.html`, etc.** - Room-specific product pages
- **`jss/scripts.js`** - Main application logic

---

## 📝 Documentation Files

| File | Purpose | Read Time |
|------|---------|-----------|
| `QUICK_REFERENCE.md` | Quick start and common tasks | 5 min |
| `CONFIGURATION.md` | System setup and API reference | 10 min |
| `AUTHENTICATION_SETUP.md` | Complete auth guide and testing | 15 min |
| `AUTHENTICATION_SUMMARY.md` | Technical implementation details | 10 min |
| `NSP_Gadgets_Project_Report.md` | Full project documentation | 20 min |

---

## 🚀 Deployment Checklist

Before deploying to production:

- [ ] Update database credentials in `db.php`
- [ ] Run both database migrations
- [ ] Set up Google OAuth credentials
- [ ] Set up Microsoft OAuth credentials
- [ ] Enable HTTPS (required for OAuth)
- [ ] Set environment variables for secrets
- [ ] Configure session security in php.ini
- [ ] Set up database backups
- [ ] Test signup and login flows
- [ ] Test OAuth flows
- [ ] Test admin dashboard
- [ ] Review security settings

---

## 🆘 Troubleshooting

### Database Issues
**Problem:** "Connection failed"
- **Solution:** Check credentials in `db.php`, ensure MySQL is running

### OAuth Issues
**Problem:** "OAuth button not working"
- **Solution:** Verify Client IDs are correct, check browser console for errors

### Authentication Issues
**Problem:** "Password verification fails"
- **Solution:** Ensure password column is VARCHAR(255), check bcrypt hashing

**Problem:** "Session not persisting"
- **Solution:** Check `session_start()` is at top of pages, verify cookies enabled

For more troubleshooting, see:
- `QUICK_REFERENCE.md` (Troubleshooting section)
- `AUTHENTICATION_SETUP.md` (Troubleshooting section)

---

## 📞 Support Resources

- **OAuth Documentation:**
  - Google: https://developers.google.com/identity/sign-in/web
  - Microsoft: https://learn.microsoft.com/en-us/entra/identity-platform/

- **PHP Documentation:**
  - Password Hashing: https://www.php.net/manual/en/function.password-hash.php
  - Sessions: https://www.php.net/manual/en/book.session.php

- **MySQL Documentation:**
  - https://dev.mysql.com/doc/

---

## 📄 License & Credits

- **Product Images:** Unsplash and local assets
- **Icons:** Font Awesome
- **OAuth:** Google and Microsoft SDKs
- **Password Security:** PHP bcrypt (native)

---

**Last Updated:** January 2025
**Status:** ✅ Production Ready
**Version:** 1.0 (Complete Authentication System)

For updates, see the documentation files listed above.
