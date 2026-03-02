# NSP Gadgets Authentication System Setup

## Overview
The NSP Gadgets application now includes a complete user authentication system with:
- Email/password signup and login with bcrypt password hashing
- Google OAuth 2.0 integration
- Microsoft Azure AD OAuth 2.0 integration
- Secure session management

## Database Setup

### 1. Create the Users Table
Run the migration to add the `users` table to your database:

```bash
# From phpMyAdmin or MySQL CLI
source database/users_migration.sql;
```

Or manually execute:
```sql
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `fullname` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL UNIQUE,
  `password` varchar(255) NULL,
  `oauth_provider` varchar(50) NULL COMMENT 'google, microsoft, or email',
  `oauth_id` varchar(255) NULL,
  `avatar_url` text NULL,
  `auth_method` varchar(50) DEFAULT 'email',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_email` (`email`),
  INDEX `idx_oauth_provider` (`oauth_provider`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

## Backend API Endpoints

### Email/Password Authentication

#### `POST /api/signup.php`
**Description**: Register a new user with email and password

**Request Body** (form-data or JSON):
```json
{
  "fullname": "John Doe",
  "email": "john@example.com",
  "password": "SecurePass123!"
}
```

**Response** (Success):
```json
{
  "success": true,
  "user_id": 1,
  "email": "john@example.com",
  "message": "User registered successfully"
}
```

**Response** (Error):
```json
{
  "success": false,
  "error": "Email already registered"
}
```

**Security Features**:
- Password hashed with bcrypt (cost factor: 12)
- Duplicate email check with MySQLi prepared statements
- SQL injection prevention via prepared statements

#### `POST /api/login.php`
**Description**: Authenticate user with email/username and password

**Request Body** (form-data):
```
username=john@example.com&password=SecurePass123!
```

**Response** (Success):
```json
{
  "success": true,
  "user_id": 1,
  "email": "john@example.com",
  "fullname": "John Doe",
  "message": "Login successful"
}
```

**Response** (Error):
```json
{
  "success": false,
  "error": "Invalid credentials"
}
```

**Security Features**:
- Password verified using PHP's `password_verify()` function
- Bcrypt hash verification
- Session created on successful login

### OAuth Authentication

#### `POST /api/oauth_callback.php`
**Description**: Handle OAuth token verification and user creation/login

**For Google (ID Token)**:
```json
{
  "provider": "google",
  "token": "eyJhbGciOiJSUzI1NiIsImtpZCI6IjEyMyJ9..."
}
```

**For Microsoft (Authorization Code)**:
```json
{
  "provider": "microsoft",
  "code": "M.R3_BAY.abc123..."
}
```

**Response** (Success):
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

**Features**:
- Automatic user creation for new OAuth users
- Session creation on successful verification
- Support for multiple auth methods per user

## Frontend Integration

### Login Page (`login.html` + `login.js`)

**Email/Password Login**:
```html
<form id="loginForm">
  <input type="text" id="username" placeholder="Email or Username">
  <input type="password" id="password" placeholder="Password">
  <button class="login-btn" type="submit">Login</button>
</form>
```

**Google Sign-In Button**:
```html
<button id="googleSignInBtn" class="social-btn google-btn">
  <i class="fab fa-google"></i> Sign in with Google
</button>
```

**Microsoft Sign-In Button**:
```html
<button id="microsoftSignInBtn" class="social-btn microsoft-btn">
  <i class="fab fa-microsoft"></i> Sign in with Microsoft
</button>
```

### Signup Page (`signup.html` + `signup.js`)

**Features**:
- Full name, email, password fields
- Password strength meter (5-level indicator)
- Password confirmation with matching validation
- Terms of Service checkbox
- Google & Microsoft OAuth buttons
- Real-time field validation with checkmarks

**Password Strength Levels**:
- 1 star (Very Weak): 6+ characters
- 2 stars (Weak): 8+ characters
- 3 stars (Fair): Mixed case + numbers
- 4 stars (Good): Mixed case + numbers + special chars
- 5 stars (Strong): All criteria met

## OAuth Configuration

### Google OAuth Setup

1. **Create OAuth 2.0 Credentials**:
   - Go to [Google Cloud Console](https://console.cloud.google.com/)
   - Create a new project
   - Enable "Google+ API"
   - Create OAuth 2.0 Credential (Web Application)
   - Add authorized origins: `http://localhost:3000`, `https://yourdomain.com`
   - Add authorized redirect URIs: `http://localhost:3000/login.html`, `https://yourdomain.com/login.html`

2. **Add Client ID to Code**:
   - Replace `YOUR_GOOGLE_CLIENT_ID` in `login.html` and `signup.html`:
   ```html
   <script src="https://accounts.google.com/gsi/client" async defer></script>
   ```
   And update the client_id:
   ```javascript
   google.accounts.id.initialize({
       client_id: 'YOUR_ACTUAL_CLIENT_ID.apps.googleusercontent.com'
   });
   ```

### Microsoft OAuth Setup

1. **Register Application**:
   - Go to [Azure Portal](https://portal.azure.com/)
   - Search for "App registrations"
   - Click "New registration"
   - Name: "NSP Gadgets"
   - Supported account types: "Accounts in any organizational directory (Any Azure AD directory - Multitenant)"
   - Redirect URI: Web → `https://yourdomain.com/login.html`

2. **Create Client Secret**:
   - In the app registration, go to "Certificates & secrets"
   - Create new client secret
   - Copy the value (you'll only see it once!)

3. **Set Environment Variables**:
   - Set `MICROSOFT_CLIENT_ID` and `MICROSOFT_CLIENT_SECRET` as environment variables on your server
   - Or update `api/oauth_callback.php` to use hardcoded values (not recommended for production)

4. **Update Redirect URIs**:
   - In the app registration, add:
     - `https://yourdomain.com/login.html`
     - `https://yourdomain.com/signup.html`

## Session Management

### Session Variables
After successful login, the following session variables are set:

```php
$_SESSION['user_id']      // User ID from database
$_SESSION['email']         // User email
$_SESSION['fullname']      // User's full name
$_SESSION['auth_method']   // 'email', 'google', or 'microsoft'
$_SESSION['login_time']    // Timestamp of login (for email auth)
```

### Protecting Pages
To protect admin pages, check the session at the top of the PHP file:

```php
<?php
session_start();

// Redirect to login if not authenticated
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
header('Location: login.html');
exit;
?>
```

## Testing

### Test Email/Password Registration
```
1. Go to /signup.html
2. Fill in: Full Name, Email, Password (with strength meter)
3. Confirm Password matches
4. Check "I agree to Terms of Service"
5. Click "Create Account"
6. Verify redirect to /login.html
7. Check users table in database: SELECT * FROM users WHERE email = 'test@example.com';
```

### Test Email/Password Login
```
1. Go to /login.html
2. Enter email/username from signup
3. Enter password
4. Click "Login"
5. Verify redirect to /index.html
6. Check $_SESSION variables are set
```

### Test Google OAuth
```
1. Get real Google OAuth Client ID
2. Update login.html and signup.html with actual Client ID
3. Click "Sign in with Google"
4. Authenticate with Google account
5. Verify user created/logged in
6. Check users table: SELECT * FROM users WHERE oauth_provider = 'google';
```

### Test Microsoft OAuth
```
1. Register app in Azure Portal
2. Set MICROSOFT_CLIENT_ID and MICROSOFT_CLIENT_SECRET environment variables
3. Update login.html and signup.html with actual Client ID
4. Click "Sign in with Microsoft"
5. Authenticate with Microsoft account
6. Verify user created/logged in
7. Check users table: SELECT * FROM users WHERE oauth_provider = 'microsoft';
```

### Database Verification Queries
```sql
-- List all users
SELECT id, fullname, email, auth_method, created_at FROM users;

-- Find user by email
SELECT * FROM users WHERE email = 'john@example.com';

-- Count users by auth method
SELECT auth_method, COUNT(*) as count FROM users GROUP BY auth_method;

-- Check password hash (should be bcrypt format)
SELECT email, password FROM users WHERE password IS NOT NULL LIMIT 1;
```

## Password Hashing Details

The system uses PHP's native bcrypt implementation:

```php
// During signup
$hashedPassword = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);

// During login
$isCorrect = password_verify($inputPassword, $hashedPassword);
```

**Why bcrypt?**
- Industry standard for password hashing
- Computationally expensive (cost factor: 12 = ~80ms per hash)
- Resistant to rainbow table attacks
- Built into PHP, no external dependencies
- Salting is automatic

## Security Best Practices

✅ **Implemented**:
- Bcrypt password hashing with cost factor 12
- Prepared statements for SQL injection prevention
- Session-based authentication
- HTTPS redirect in production (manually configure)
- Unique email constraint in database
- Password strength meter on signup

⚠️ **To Implement**:
- HTTPS enforcement (update redirect URIs for OAuth)
- CSRF tokens for form submissions
- Rate limiting on login/signup endpoints
- Account lockout after failed attempts
- Email verification for new signups
- Password reset functionality
- Session timeout (add `session.gc_maxlifetime` in php.ini)

## Troubleshooting

### "Email already registered" error
- Check `users` table for existing email
- Ensure UNIQUE constraint on email column

### Google OAuth button doesn't appear
- Verify Google SDK script is loaded: `<script src="https://accounts.google.com/gsi/client" async defer></script>`
- Check browser console for errors
- Ensure `YOUR_GOOGLE_CLIENT_ID` is replaced with actual Client ID

### Microsoft OAuth redirect fails
- Verify redirect URIs are set in Azure Portal
- Check Client ID and Secret are correct
- Ensure environment variables are set: `MICROSOFT_CLIENT_ID`, `MICROSOFT_CLIENT_SECRET`

### Password verification fails
- Ensure password column is VARCHAR(255) or larger (bcrypt hash is ~60 chars)
- Check password is being hashed correctly during signup
- Test with known bcrypt hash

### Session not persisting across pages
- Check `session_start()` is called at the top of protected pages
- Verify cookies are enabled in browser
- Check `php.ini` session settings

## Files Reference

- **`api/signup.php`** - User registration endpoint
- **`api/login.php`** - User login endpoint
- **`api/oauth_callback.php`** - OAuth token verification and user creation
- **`signup.html`** - Registration form with validation
- **`login.html`** - Login form with OAuth buttons
- **`signup.js`** - Form validation and API integration
- **`login.js`** - Login form handling and OAuth handlers
- **`database/users_migration.sql`** - Database schema for users table
- **`db.php`** - Database connection (must exist and be configured)

## Next Steps

1. ✅ Create `users` table using migration script
2. ✅ Set up Google OAuth credentials
3. ✅ Set up Microsoft Azure AD credentials
4. ⬜ Add session validation middleware to admin pages
5. ⬜ Create `api/logout.php` endpoint
6. ⬜ Add password reset functionality
7. ⬜ Add email verification for new signups
8. ⬜ Implement rate limiting for security

