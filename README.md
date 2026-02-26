# Castor Retreat — Website Package
## PHP + MySQL | Luxury Hotel Website

---

### 📁 FILE STRUCTURE

```
castor/
├── index.html           ← Homepage
├── booking.php          ← Reservation enquiry form
├── submit_booking.php   ← Form submission handler
├── db.php               ← Database configuration ⚠️ EDIT THIS
├── style.css            ← Global styles
├── booking.css          ← Booking page styles
├── setup.sql            ← Database setup script (run once)
└── admin/
    ├── login.php        ← Admin login
    ├── dashboard.php    ← Bookings management panel
    └── logout.php       ← Session logout
```

---

### 🚀 SETUP INSTRUCTIONS

#### 1. Server Requirements
- PHP 8.0+ with PDO and PDO_MySQL extension
- MySQL 5.7+ or MariaDB 10.3+
- Apache or Nginx (XAMPP / WAMP / LAMP all work)

#### 2. Database Setup
```bash
# Option A: Command line
mysql -u root -p < setup.sql

# Option B: phpMyAdmin
# Open phpMyAdmin → SQL tab → paste contents of setup.sql → Execute
```

#### 3. Configure Database Connection
Edit **db.php**:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'castor_retreat');
define('DB_USER', 'root');       // ← your username
define('DB_PASS', '');           // ← your password
```

#### 4. Deploy Files
Copy the entire `castor/` folder to your web server's document root:
- XAMPP: `C:/xampp/htdocs/castor/`
- LAMP: `/var/www/html/castor/`
- cPanel: Upload via File Manager to `public_html/castor/`

#### 5. Access the Site
| Page             | URL                                 |
|------------------|-------------------------------------|
| Homepage         | `http://localhost/castor/`          |
| Booking Form     | `http://localhost/castor/booking.php` |
| Admin Login      | `http://localhost/castor/admin/login.php` |
| Admin Dashboard  | `http://localhost/castor/admin/dashboard.php` |

---

### 🔐 ADMIN CREDENTIALS (DEFAULT)

| Field    | Value        |
|----------|--------------|
| Username | `admin`      |
| Password | `****` |

**⚠️ Change the password after first login!**

To change the password:
```php
// Run this PHP snippet to generate a new hash:
echo password_hash('your_new_password', PASSWORD_DEFAULT);
```
Then update the database:
```sql
UPDATE admins SET password = 'PASTE_HASH_HERE' WHERE username = 'admin';
```

---

### ✨ FEATURES

**Homepage (index.html)**
- Auto-sliding hero banner (3 slides, 6s interval)
- Feature strip (4 highlights)
- About section with stats grid
- Hotel cards (3 properties) with hover effects
- Offers section (3 offers)
- Dining gallery
- Meetings & Banquet section
- Testimonials
- Partnership Program section
- Blog articles
- Social section
- Full footer with live clock
- Scroll reveal animations
- Back-to-top button
- Fully responsive / mobile-friendly

**Booking Page (booking.php)**
- Flatpickr calendar date range picker
- Auto-calculates number of nights
- Dynamic room list — updates when hotel is selected
- All dropdowns for rooms, adults, children
- Personal details form
- CAPTCHA with refresh button
- Client-side + server-side validation
- Flash success/error messages
- Sticky info sidebar

**Admin Dashboard (admin/)**
- Secure session-based login
- Booking statistics cards (total, today, week, rooms)
- Search by name / email / phone
- Filter by hotel / date range
- Sortable paginated table (15 per page)
- Delete booking with confirmation
- Live clock
- Hotel-filtered quick links in sidebar

---

### 🎨 DESIGN SYSTEM

| Token         | Value       |
|---------------|-------------|
| Primary Green | `#01442e`   |
| Dark Green    | `#012e1f`   |
| Gold          | `#c9a96e`   |
| Gold Dark     | `#a8833a`   |
| Cream BG      | `#f7f3ec`   |

**Fonts:**
- Display: Playfair Display (headings)
- Body: Cormorant Garamond (paragraphs)
- UI: Poppins (labels, buttons, nav)

---

### 📧 EMAIL NOTIFICATIONS (OPTIONAL)

To send confirmation emails on booking, uncomment and configure in `submit_booking.php`:

```php
mail($email, 'Booking Received — Castor Retreat',
  "Dear $full_name,\n\nThank you for your enquiry (Ref: #CR-$bookingId).\nOur team will contact you shortly.\n\nCastor Retreat\ncastorretreat@gmail.com\n+91 91444 01072"
);
```

For production, use **PHPMailer** or **SendGrid** for reliable email delivery.

---

Designed & developed for Castor Retreat — Luxury Hotels in Siliguri, Bagdogra & Gangtok.
