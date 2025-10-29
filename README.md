# Online Blood Donation Management System

A comprehensive web-based blood donation management system built with PHP, MySQL, and Bootstrap. This system facilitates donor registration, blood bank management, and helps hospitals and blood banks efficiently manage their donor database.

## Features

### For Donors
- **Easy Registration**: Simple and intuitive donor registration form
- **Blood Group Management**: Support for all blood groups (A+, A-, B+, B-, AB+, AB-, O+, O-)
- **Profile Management**: Store complete donor information including contact details, location, and medical history
- **Verification Status**: Track registration status (Pending, Verified, Rejected)

### For Public/Patients
- **Search Functionality**: Find blood donors by blood group, city, and state
- **Contact Information**: Access verified donor contact details
- **Blood Compatibility Chart**: Understand blood group compatibility
- **Donor Directory**: Browse verified donors in your area

### For Administrators
- **Admin Dashboard**: Comprehensive statistics and overview
- **Donor Management**: View, verify, and manage all donor registrations
- **Batch Processing**: Quickly verify or reject pending donors
- **Advanced Filtering**: Search and filter donors by multiple criteria
- **Statistics Tracking**: Monitor blood group distribution and donor statistics
- **Real-time Updates**: Instant status updates and notifications

## Technology Stack

- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Frontend**: Bootstrap 5.3.0
- **Icons**: Font Awesome 6.4.0

## Installation & Setup

### Prerequisites
- XAMPP/WAMP/LAMP server
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web server (Apache/Nginx)

### Step 1: Database Setup

1. Open phpMyAdmin (usually at `http://localhost/phpmyadmin`)
2. Import the database:
   - Click on "Import" tab
   - Choose the `database.sql` file
   - Click "Go" to create the database and tables

### Step 2: Database Configuration

Edit `config.php` and update the database credentials:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');  // Your MySQL password
define('DB_NAME', 'blood_donation');
```

### Step 3: Deploy Files

1. Copy all project files to your web server directory:
   - XAMPP: `C:\xampp\htdocs\blood-donation\`
   - WAMP: `C:\wamp\www\blood-donation\`
   - LAMP: `/var/www/html/blood-donation/`

### Step 4: Access the Application

1. Start your web server (Apache and MySQL)
2. Open browser and navigate to:
   - `http://localhost/blood-donation/` (Homepage)
   - `http://localhost/blood-donation/admin_login.php` (Admin Login)

### Default Admin Credentials

- **Username**: `admin`
- **Password**: `admin123`

⚠️ **Important**: Change these credentials in production!

## Project Structure

```
blood-donation/
├── admin/
│   ├── dashboard.php           # Admin dashboard with statistics
│   ├── manage_donors.php       # Manage all donors with filters
│   └── verify_pending.php      # Verify pending donor applications
├── index.php                   # Homepage
├── register_donor.php          # Donor registration form
├── search_donor.php            # Search for blood donors
├── admin_login.php             # Admin authentication
├── logout.php                  # Logout functionality
├── config.php                  # Database configuration
├── database.sql                # Database schema
└── README.md                   # This file
```

## Usage Guide

### For Donors

1. **Register**: Click "Become a Donor" on the homepage
2. **Fill Form**: Complete all required fields
3. **Submit**: Your registration will be pending admin verification
4. **Wait for Verification**: Admin will verify and activate your profile

### For Patients/Search

1. **Search**: Navigate to "Find Donors" page
2. **Select Blood Group**: Choose the required blood group
3. **Filter (Optional)**: Add city/state filters for location-based results
4. **Contact**: Reach out to verified donors using provided contact details

### For Administrators

1. **Login**: Access admin panel with credentials
2. **Dashboard**: View statistics and recent registrations
3. **Verify Donors**: Approve or reject pending donor applications
4. **Manage**: Use filters to search and manage donors
5. **Monitor**: Track blood group distribution and donor statistics

## Key Features Explained

### Donor Registration
- Comprehensive form capturing all necessary donor information
- Email validation to prevent duplicates
- Blood group selection with all 8 types
- Medical history and last donation tracking

### Search Functionality
- Filter by blood group (required)
- Optional location-based filtering (city/state)
- Only verified donors appear in search results
- Detailed donor information display

### Admin Dashboard
- Real-time statistics (Total, Verified, Pending, Rejected)
- Blood group distribution chart
- Recent donor registrations
- Quick action buttons

### Admin Features
- **Verify Pending**: Quick verification interface for new registrations
- **Manage Donors**: Advanced filtering and bulk actions
- **Status Management**: Change donor verification status
- **Audit Trail**: Track who verified which donors

## Database Schema

### Tables

**admins**
- Stores admin user accounts
- Fields: id, username, password, email, created_at

**donors**
- Stores all donor information
- Fields: id, full_name, email, phone, date_of_birth, gender, blood_group, address, city, state, pincode, last_donation_date, medical_history, status, registered_at, verified_at, verified_by

## Security Considerations

1. **Password Security**: Implement proper password hashing for admin accounts
2. **SQL Injection**: All queries use prepared statements
3. **XSS Protection**: Output is escaped with `htmlspecialchars()`
4. **Session Management**: Proper session handling for admin authentication
5. **Input Validation**: Server-side validation implemented

## Customization

### Add New Blood Groups
Edit blood group options in:
- `register_donor.php`
- `search_donor.php`
- `admin/manage_donors.php`

### Modify Admin Interface
Edit files in `admin/` directory to customize dashboard and management features

### Styling
Modify Bootstrap classes in PHP files or add custom CSS in `<style>` tags

## Troubleshooting

### Database Connection Error
- Check MySQL service is running
- Verify credentials in `config.php`
- Ensure database exists

### Can't Login to Admin Panel
- Use default credentials: `admin` / `admin123`
- Check database for admin user
- Verify session is working

### Donors Not Appearing in Search
- Only "Verified" donors appear in search
- Check donor status in admin panel
- Verify donors if needed

## Future Enhancements

- [ ] Email notifications for donors
- [ ] Donation scheduling system
- [ ] Mobile app integration
- [ ] Donor rewards program
- [ ] Blood inventory management
- [ ] Donation history tracking
- [ ] Automated reminder system
- [ ] Multi-language support
- [ ] Advanced reporting and analytics

## License

This project is open source and available for educational and commercial use.

## Support

For issues or questions:
1. Check database connection
2. Verify all files are uploaded correctly
3. Check PHP and MySQL versions
4. Review error logs in browser console

## Contributing

Contributions are welcome! Please follow these steps:
1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Submit a pull request

## Real-World Applications

This system can be used by:
- **Hospitals**: Manage donor networks for blood banks
- **Blood Banks**: Streamline donor recruitment and management
- **NGOs**: Coordinate blood donation drives
- **Community Centers**: Organize local donation events
- **Educational Institutions**: Teach database management concepts

---

**Made with ❤️ for saving lives**

