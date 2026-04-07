# 🏨 Atlas Hotel Arusha - Professional Hotel Website & Booking System

A complete, modern, and professional hotel website with a fully functional booking system for Atlas Hotel Arusha, Tanzania.

---

## 📋 Table of Contents

1. [Features](#-features)
2. [Tech Stack](#-tech-stack)
3. [Project Structure](#-project-structure)
4. [Installation & Setup](#-installation--setup)
5. [Configuration](#-configuration)
6. [Usage](#-usage)
7. [API Documentation](#-api-documentation)
8. [Database Schema](#-database-schema)
9. [Troubleshooting](#-troubleshooting)
10. [Future Enhancements](#-future-enhancements)

---

## ✨ Features

### Frontend Features
- ✅ **Responsive Design** - Mobile-first, works on all devices
- ✅ **Modern UI** - Clean, professional, and attractive design
- ✅ **Hero Section** - Eye-catching welcome banner with CTAs
- ✅ **Room Showcase** - Display all 3 room types with details
- ✅ **Booking System** - Interactive booking form with validation
- ✅ **Image Gallery** - Showcase hotel photos and rooms
- ✅ **Testimonials** - Display guest reviews and ratings
- ✅ **Contact Section** - Location, phone, hours, and Google Maps
- ✅ **WhatsApp Integration** - Direct booking via WhatsApp
- ✅ **Smooth Animations** - Engaging transitions and effects
- ✅ **Sticky Navigation** - Easy access to main sections
- ✅ **SEO Optimized** - Meta tags and proper structure

### Backend Features
- ✅ **MySQL Database** - Stores all booking data
- ✅ **PHP Backend** - Secure server-side processing
- ✅ **Form Validation** - Client-side and server-side validation
- ✅ **Error Handling** - Comprehensive error management
- ✅ **Data Sanitization** - XSS and SQL injection protection
- ✅ **Booking Management** - Full CRUD operations
- ✅ **Date Validation** - Check booking overlaps
- ✅ **Price Calculation** - Automatic price computation

### Additional Features
- ✅ **Admin-Ready** - Structure prepared for admin dashboard
- ✅ **Booking Reference** - Unique reference for each booking
- ✅ **Multi-Status Support** - pending, confirmed, checked-in, etc.
- ✅ **JSON Response API** - Easy integration with frontend
- ✅ **Stored Procedures** - Database optimization
- ✅ **Statistics Views** - Booking analytics ready

---

## 🛠 Tech Stack

### Frontend
- **HTML5** - Semantic markup
- **Tailwind CSS** - Utility-first CSS framework
- **JavaScript (ES6+)** - Modern JavaScript with async/await
- **Font Awesome 6** - Icon library

### Backend
- **PHP 7.4+** - Server-side language
- **MySQL 5.7+** - Database management
- **RESTful API** - Data exchange format

### Tools & Services
- **XAMPP** - Local development server
- **Google Maps** - Location embedding
- **GitHub** - Version control

---

## 📁 Project Structure

```
atlashotelarusha/
├── index.html                 # Main homepage
├── css/
│   └── styles.css            # Custom CSS styles and animations
├── js/
│   └── script.js             # JavaScript functionality
├── php/
│   ├── config.php            # Database configuration
│   └── bookings.php          # Booking form handler
├── database/
│   └── setup.sql             # Database creation and setup
├── README.md                 # This file
└── .htaccess                 # Apache configuration
```

### Key Files

| File | Purpose |
|------|---------|
| `index.html` | Main website structure and content |
| `css/styles.css` | Animations, hover effects, responsive design |
| `js/script.js` | Form handling, smooth scrolling, interactivity |
| `php/config.php` | Database connection and utility functions |
| `php/bookings.php` | Process and store booking submissions |
| `database/setup.sql` | Create tables and sample data |

---

## 🚀 Installation & Setup

### Prerequisites
- XAMPP (Apache + PHP + MySQL)
- Modern web browser
- Text editor (VS Code recommended)

**Download XAMPP:** https://www.apachefriends.org/

### Step 1: Download and Install XAMPP

1. Go to https://www.apachefriends.org/
2. Download XAMPP for your operating system
3. Install with default settings (C:\xampp on Windows, /Applications/XAMPP on Mac)

### Step 2: Start XAMPP Services

#### On Windows:
1. Open XAMPP Control Panel
2. Click "Start" next to Apache
3. Click "Start" next to MySQL

#### On Mac/Linux:
```bash
sudo /Applications/XAMPP/xamppfiles/xampp start
```

### Step 3: Set Up Project Files

1. **Copy project to XAMPP:**
   ```
   Windows: C:\xampp\htdocs\atlashotelarusha\
   Mac:     /Applications/XAMPP/htdocs/atlashotelarusha/
   Linux:   /opt/lampp/htdocs/atlashotelarusha/
   ```

2. **Ensure folder structure:**
   ```
   atlashotelarusha/
   ├── index.html
   ├── css/
   ├── js/
   ├── php/
   └── database/
   ```

### Step 4: Create Database

1. **Open phpMyAdmin:**
   - Go to http://localhost/phpmyadmin

2. **Import the SQL file:**
   - Click "Import" tab
   - Choose `database/setup.sql`
   - Select database "atlas_hotel"
   - Click "Go"

3. **Verify tables created:**
   - Should see: `users`, `rooms`, `bookings`

### Step 5: Access the Website

Open your browser and go to:
```
http://localhost/atlashotelarusha/
```

✅ Website should load successfully!

---

## ⚙️ Configuration

### Database Connection

**File:** `php/config.php`

```php
define('DB_HOST', 'localhost');    // Server
define('DB_USER', 'root');         // Username
define('DB_PASS', '');             // Password (empty for XAMPP)
define('DB_NAME', 'atlas_hotel');  // Database name
```

**Modify only if:**
- Your database credentials are different
- You're deploying to production (use environment variables)

### Email Notifications (Optional)

Add email functionality to `php/config.php`:

```php
// Email Configuration
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'your-email@gmail.com');
define('SMTP_PASS', 'your-app-password');
define('ADMIN_EMAIL', 'admin@atlashotel.com');
```

### Room Prices

Update in `php/config.php` or `database/setup.sql`:

```php
$prices = [
    'Single Room' => 66752,
    'Double Room' => 67860,
    'Twin Room' => 113750
];
```

---

## 💡 Usage

### For Users (Booking)

1. **Browse website:**
   - Explore rooms in "Rooms" section
   - View gallery and testimonials
   - Read about the hotel

2. **Make a booking:**
   - Click "Book Now" button
   - Fill in booking form:
     - Full Name
     - Email
     - Phone Number
     - Room Type
     - Check-in Date
     - Check-out Date
     - Number of Guests
   - Click "Confirm Booking"

3. **Receive confirmation:**
   - Success message with booking reference
   - Details saved to database
   - Email confirmation (if configured)

4. **Alternative - WhatsApp:**
   - Click "Chat on WhatsApp" button
   - Send message directly to hotel

### For Admin (Managing Bookings)

Bookings are stored in database and can be managed via phpMyAdmin.

**To view bookings:**
1. Go to http://localhost/phpmyadmin
2. Select `atlas_hotel` database
3. Click `bookings` table
4. View all bookings with details

**Table columns:**
- `booking_reference` - Unique ID
- `name`, `email`, `phone` - Guest details
- `room_type` - Selected room
- `checkin_date`, `checkout_date` - Dates
- `guests` - Number of people
- `total_price` - Calculated total
- `status` - Current status
- `created_at` - Submission time

---

## 📡 API Documentation

### Booking Endpoint

**URL:** `http://localhost/atlashotelarusha/php/bookings.php`

**Method:** `POST`

**Request Body:**
```json
{
    "name": "John Doe",
    "email": "john@example.com",
    "phone": "+255755033530",
    "room_type": "Double Room",
    "checkin_date": "2024-04-15",
    "checkout_date": "2024-04-17",
    "guests": 2
}
```

**Success Response (201):**
```json
{
    "success": true,
    "message": "Booking received successfully!",
    "data": {
        "booking_id": 1,
        "booking_reference": "ATL-ABC123",
        "name": "John Doe",
        "room_type": "Double Room",
        "nights": 2,
        "total_price": 135720
    }
}
```

**Error Response (400):**
```json
{
    "success": false,
    "message": "Validation Error: Invalid email address"
}
```

### Status Codes

| Code | Meaning |
|------|---------|
| 201 | Booking created successfully |
| 400 | Bad request / validation error |
| 405 | Method not allowed |
| 409 | Duplicate booking |
| 500 | Server error |

---

## 🗄️ Database Schema

### Bookings Table

```sql
CREATE TABLE bookings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    booking_reference VARCHAR(50) UNIQUE,
    name VARCHAR(100),
    email VARCHAR(100),
    phone VARCHAR(20),
    room_type VARCHAR(50),
    checkin_date DATE,
    checkout_date DATE,
    guests INT,
    total_price DECIMAL(10,2),
    status ENUM('pending', 'confirmed', 'checked_in', 'checked_out', 'cancelled'),
    payment_status ENUM('unpaid', 'partially_paid', 'paid'),
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

### Rooms Table

```sql
CREATE TABLE rooms (
    id INT PRIMARY KEY AUTO_INCREMENT,
    room_type VARCHAR(50),
    base_price DECIMAL(10,2),
    capacity INT,
    amenities JSON,
    is_available BOOLEAN
);
```

---

## 🐛 Troubleshooting

### Problem: "Database connection failed"

**Solution:**
1. Ensure MySQL is running in XAMPP Control Panel
2. Check credentials in `php/config.php`
3. Verify database `atlas_hotel` exists in phpMyAdmin
4. Check database user permissions

### Problem: Booking form not submitting

**Solution:**
1. Check browser console for errors (F12)
2. Verify PHP files are in correct folder
3. Ensure `.php` files readable permissions
4. Check form validation errors

### Problem: "File not found" errors

**Solution:**
1. Verify project in correct XAMPP folder:
   - Windows: `C:\xampp\htdocs\atlashotelarusha\`
   - Mac: `/Applications/XAMPP/htdocs/atlashotelarusha/`
2. Check file paths are relative, not absolute
3. Verify folder names match exactly (case-sensitive on Mac/Linux)

### Problem: Database tables not created

**Solution:**
1. Go to http://localhost/phpmyadmin
2. Create database `atlas_hotel` manually if missing
3. Import `database/setup.sql` file
4. Verify tables appear in database

### Problem: Images not loading

**Solution:**
1. Images from Unsplash URLs require internet connection
2. For offline use, download images locally and update paths
3. Check image URLs are not broken

### Problem: WhatsApp button not working

**Solution:**
1. Ensure phone number format is correct: `+255755033530`
2. Update number in `index.html` if different
3. Test on actual device (WhatsApp button works on mobile better)

---

## 🔒 Security Notes

### Current Implementation
✅ Input sanitization  
✅ SQL injection prevention  
✅ XSS protection  
✅ Email validation  

### For Production
🔒 Use HTTPS only  
🔒 Add CAPTCHA to prevent bot submissions  
🔒 Hash passwords for admin users  
🔒 Implement rate limiting  
🔒 Add user authentication  
🔒 Use environment variables for credentials  
🔒 Add CSRF tokens to forms  
🔒 Set up regular backups  
🔒 Configure firewall rules  

---

## 📈 Future Enhancements

### Phase 2
- [ ] Admin Dashboard
- [ ] Email/SMS notifications
- [ ] Online payment integration (Stripe, Paypal)
- [ ] Booking cancellation system
- [ ] Room availability calendar
- [ ] Guest reviews system

### Phase 3
- [ ] Mobile app
- [ ] Multi-language support
- [ ] Advanced analytics
- [ ] Loyalty program
- [ ] Staff management
- [ ] Channel manager integration

### Phase 4
- [ ] AI chatbot
- [ ] Virtual room tours
- [ ] IoT room controls
- [ ] Advanced pricing (dynamic rates)
- [ ] Package deals

---

## 📞 Support

**Phone:** +255 755 033 530  
**Email:** info@atlashotel.com  
**Address:** Kikuyu & Somali Rd, Arusha, Tanzania  

---

## 📄 License

© 2024 Atlas Hotel Arusha. All rights reserved.

This website and booking system is the exclusive property of Atlas Hotel Arusha. Unauthorized reproduction or distribution is prohibited.

---

## 🎉 Ready to Go!

Your professional hotel website is ready! 

### Quick Checklist
- ✅ Files in correct location
- ✅ XAMPP running (Apache + MySQL)
- ✅ Database imported
- ✅ Website accessible at `http://localhost/atlashotelarusha/`
- ✅ Booking form working
- ✅ Database saving bookings

### Next Steps
1. Test the booking system
2. Customize content with your details
3. Update images with actual hotel photos
4. Test on mobile devices
5. Deploy to production (upgrade security)

---

**Made with 💙 for Atlas Hotel Arusha**

For technical support or customization, contact the development team.
