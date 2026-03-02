# NSP Gadgets AI Chatbot Setup Guide

## 🤖 Features
- **Two Modes:**
  - **User Mode**: Product recommendations, shopping tips, product comparisons, room-specific solutions
  - **Admin Mode**: Website management, statistics, product management, order tracking

- **Cute Blue Robot Design**: Animated robot character with floating, thinking, and celebration animations
- **3D UI**: Professional glassmorphism design with smooth animations
- **Rule-Based Intelligence**: No external API costs, works entirely on your server
- **Chat History**: All conversations are stored in the database

## 📋 Setup Instructions

### Step 1: Create Database Table
Run the SQL file to create the chat history table:

```sql
-- In phpMyAdmin or MySQL command line:
SOURCE database/chat_history.sql;
```

Or run this SQL directly:
```sql
CREATE TABLE IF NOT EXISTS `chat_history` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `user_id` VARCHAR(100) NOT NULL DEFAULT 'guest',
  `user_message` TEXT NOT NULL,
  `bot_response` TEXT NOT NULL,
  `mode` ENUM('user', 'admin') NOT NULL DEFAULT 'user',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

### Step 2: Add Chatbot to Pages
The chatbot has already been added to `index.html`. To add it to other pages, include these lines before the closing `</body>` tag:

```html
<!-- AI Chatbot -->
<link rel="stylesheet" href="css/bot-animation.css">
<link rel="stylesheet" href="css/chatbot.css">
<script src="jss/chatbot.js"></script>
```

### Step 3: Test the Chatbot
1. Start XAMPP (Apache and MySQL)
2. Open http://localhost/NSP_Gadgets/index.html
3. Look for the floating blue robot button in the bottom-right corner
4. Click to open the chatbot and start chatting!

## 🎯 Usage

### User Mode Features
- **Product Recommendations**: Ask "show me products" or "recommend items"
- **Room Solutions**: Ask "living room gadgets" or "kitchen items"
- **Shopping Tips**: Ask "help me choose" or "shopping tips"
- **Price Queries**: Ask about "budget" or "price"
- **Product Comparison**: Ask to "compare products"

### Admin Mode Features (requires admin login)
- **Statistics**: Ask "show stats" or "dashboard"
- **Product Management**: Ask "add product", "edit product", "list products"
- **Order Management**: Ask "show orders" or "recent orders"
- **Website Settings**: Ask about "settings" or "configuration"

## 🎨 Customization

### Change Colors
Edit `css/chatbot.css` and modify these variables:
```css
:root {
    --bot-primary: #4A90E2;      /* Main blue color */
    --bot-secondary: #00D9FF;    /* Accent cyan color */
    --bot-dark: #2E5C8A;         /* Dark blue */
}
```

### Modify Bot Responses
Edit `api/chatbot.php` to add or modify responses:
- User responses: Function `handleUserQuery()`
- Admin responses: Function `handleAdminQuery()`

### Change Robot Character
Replace `image/bot-icon.svg` with your own SVG or image file.

## 📁 File Structure
```
NSP_Gadgets/
├── api/
│   └── chatbot.php           # Backend API
├── css/
│   ├── chatbot.css          # Chatbot styling
│   └── bot-animation.css    # Animation styles
├── jss/
│   └── chatbot.js           # Chatbot JavaScript
├── image/
│   └── bot-icon.svg         # Robot character
└── database/
    └── chat_history.sql     # Database schema
```

## 🐛 Troubleshooting

### Chatbot not appearing
- Check browser console for JavaScript errors
- Verify all CSS and JS files are loaded
- Ensure paths are correct (image/bot-icon.svg should exist)

### API errors
- Check that `db.php` database connection is working
- Verify `chat_history` table exists in database
- Check PHP error logs in XAMPP

### Admin mode not working
- Ensure user is logged in as admin
- Check session variable `$_SESSION['admin']` is set to true
- Verify admin authentication in login.php

## 💡 Tips

1. **Quick Responses**: Use suggestion buttons for faster interaction
2. **Mode Switching**: Switch between User and Admin modes using the toggle buttons
3. **Chat History**: All conversations are saved and can be viewed in the database
4. **Notifications**: The bot shows notifications when not open
5. **Keyboard Shortcuts**: Press Enter to send messages quickly

## 🎊 Special Features

- **Celebration Animation**: Say "thank you" to see confetti!
- **Floating Bot**: The robot icon floats and pulses
- **Thinking Animation**: Bot rocks back and forth while processing
- **Smooth Transitions**: All interactions have smooth 3D animations
- **Mobile Responsive**: Works great on all screen sizes

## 📝 Adding to Other Pages

### For HTML Pages:
Just add the three lines before `</body>`:
```html
<link rel="stylesheet" href="css/bot-animation.css">
<link rel="stylesheet" href="css/chatbot.css">
<script src="jss/chatbot.js"></script>
```

### For PHP Pages:
Same as HTML, or create an include file:
```php
<!-- At the bottom of your PHP file -->
<?php include 'chatbot-include.php'; ?>
```

## 🔒 Security Notes

- Admin mode is protected by session authentication
- SQL injection is prevented using `mysqli_real_escape_string()`
- User inputs are sanitized before display
- Chat history can contain sensitive data - protect your database

## 🚀 Future Enhancements

Want to add more features? Consider:
- Voice input/output
- Multi-language support
- Product image display in chat
- Direct add-to-cart from chat
- Chat export functionality
- Email transcripts
- Analytics dashboard for chat data

## 📞 Support

For issues or questions:
- Check XAMPP error logs
- Review browser console for JavaScript errors
- Verify database connections
- Test with simple queries first

Enjoy your new AI Shopping Assistant! 🎉
