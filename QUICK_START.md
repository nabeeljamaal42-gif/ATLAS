# 🚀 QUICK START GUIDE - Atlas Hotel Arusha

## 5-Minute Setup

### Step 1️⃣: Start XAMPP

**Windows:**
- Open `C:\xampp\xampp-control-panel.exe`
- Click "Start" next to Apache
- Click "Start" next to MySQL
- Wait for both to show green

**Mac:**
```bash
sudo /Applications/XAMPP/xamppfiles/xampp start
```

### Step 2️⃣: Copy Project Files

Move the `atlashotelarusha` folder to:

**Windows:**
```
C:\xampp\htdocs\atlashotelarusha
```

**Mac:**
```
/Applications/XAMPP/htdocs/atlashotelarusha
```

**Linux:**
```
/opt/lampp/htdocs/atlashotelarusha
```

### Step 3️⃣: Import Database

1. Go to: http://localhost/phpmyadmin
2. Click "Import" at top
3. Choose file: `atlashotelarusha/database/setup.sql`
4. Click "Go"
5. ✅ Database created!

### Step 4️⃣: Test Website

Open browser to:
```
http://localhost/atlashotelarusha/
```

✅ **Done!** Website is live!

---

## 🔧 If Something Doesn't Work

| Problem | Solution |
|---------|----------|
| **Files not loading** | Verify folder at `C:\xampp\htdocs\atlashotelarusha\` |
| **Database error** | Run `database/setup.sql` in phpMyAdmin |
| **Booking button doesn't work** | Check browser console (F12) for errors |
| **Can't access phpMyAdmin** | Restart MySQL in XAMPP Control Panel |
| **502 Bad Gateway** | Restart Apache in XAMPP Control Panel |

---

## 📁 File Structure

```
atlashotelarusha/
├── index.html              ← Main website (open this!)
├── verify.html             ← System check page
├── README.md               ← Full documentation
├── QUICK_START.md          ← This file
├── css/
│   └── styles.css          ← Animations & design
├── js/
│   └── script.js           ← Interactive features
├── php/
│   ├── config.php          ← Database setup
│   ├── bookings.php        ← Booking handler
│   └── BookingManager.php  ← Admin functions
├── database/
│   └── setup.sql           ← Database import file
└── .htaccess               ← Security settings
```

---

## 🛠️ Customization

### Change Hotel Details

**File:** `index.html`

Find and replace:
- `0755 033 530` → Your phone number
- `Kikuyu & Somali Rd` → Your address
- `66752` → Your single room price
- Images: Replace Unsplash URLs with your photos

### Change Room Prices

**File:** `php/bookings.php` or `database/setup.sql`

```php
$prices = [
    'Single Room' => 66752,    // Change this
    'Double Room' => 67860,     // Change this
    'Twin Room' => 113750       // Change this
];
```

### Update Photos

Replace image URLs in `index.html`:
```html
<img src="https://images.unsplash.com/..." 
     alt="Room Image">
```

With your own photos or free images from:
- Unsplash.com
- Pexels.com
- Pixabay.com

---

## 📱 Test Booking System

1. Go to http://localhost/atlashotelarusha/
2. Click "Book Now" button
3. Fill in all fields:
   - Name: "Test User"
   - Email: "test@example.com"
   - Phone: "0755033530"
   - Room: "Double Room"
   - Check-in: Pick a future date
   - Check-out: Pick a later date
   - Guests: "2"
4. Click "Confirm Booking"
5. ✅ Should see success message!

**Check booking in database:**
1. Go to http://localhost/phpmyadmin
2. Select database `atlas_hotel`
3. Click table `bookings`
4. Your booking should appear!

---

## 🎨 Customizing Design

**Main colors are in:**
- `css/styles.css`
- `index.html`

**Change blue to another color:**

Search for `blue-600` and replace with:
- `green-600` for green
- `purple-600` for purple
- `red-600` for red
- `indigo-600` for indigo

Total color changes needed: approximately 30+ occurrences

---

## 💬 WhatsApp Integration

WhatsApp button pre-configured to:
- Phone: `+255755033530`
- Message: "Hello, I want to book a room at Atlas Hotel Arusha"

**To change:**

1. Open `index.html`
2. Find: `wa.me/255755033530`
3. Replace `255755033530` with your WhatsApp number
4. Change message if needed

---

## 📊 Viewing Bookings

**Via phpMyAdmin (Easiest):**
1. http://localhost/phpmyadmin
2. Database: `atlas_hotel`
3. Table: `bookings`
4. View all reservations

**Columns:**
- `booking_reference` - Unique ID
- `name`, `email`, `phone` - Guest info
- `room_type` - Which room
- `checkin_date`, `checkout_date` - Dates
- `total_price` - Cost
- `status` - pending/confirmed/checked_in/etc
- `created_at` - When booked

---

## 🚨 Before Going Live (Production)

- [ ] Update contact information
- [ ] Add real hotel photos
- [ ] Change all sample prices
- [ ] Set up SSL/HTTPS
- [ ] Add real email notifications
- [ ] Enable CAPTCHA on form (optional)
- [ ] Test on mobile devices
- [ ] Test all links work
- [ ] Back up database

---

## 🆘 Support

**Stuck?**
1. Check README.md for detailed docs
2. Go to verify.html to test system
3. Check browser console: F12 → Console tab
4. Verify files are in correct location

**For complex issues:**
- Contact your web developer
- Check Apache/MySQL logs
- Verify XAMPP is running properly

---

## 🎯 Next Steps

1. ✅ Website loaded? → Customize with your content
2. ✅ Bookings working? → Test extensively
3. ✅ Ready for real use? → Deploy to production server
4. ✅ Need advanced features? → Check README.md for Phase 2+ features

---

## 🚀 You're Ready!

Your professional hotel website is live and ready for bookings.

**Website:** http://localhost/atlashotelarusha/
**Admin Panel:** http://localhost/phpmyadmin
**Verification:** http://localhost/atlashotelarusha/verify.html

---

**Made with 💙 for Atlas Hotel Arusha**
