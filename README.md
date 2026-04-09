# CivicConnect - Civic Issue Reporting Platform

A comprehensive web platform for citizens to report civic issues (roads, water, electricity, etc.) and authorities to manage and resolve them with complete transparency and tracking.

## Features

### 👤 User Roles
- **Citizens** - Register, report issues, track status, upvote issues
- **Authority Officers** - Manage assigned complaints, update status with proof
- **Admin** - Manage users, assign complaints, monitor system & generate reports

### 📋 Core Features

1. **Complaint Management System**
   - Title, description, and detailed complaint information
   - Category selection (Road, Water, Electricity, Sanitation, etc.)
   - Image upload support
   - Location marking with interactive map
   - Multiple status tracking (Pending, In Progress, Resolved, Rejected)

2. **Location & Map Integration**
   - Report issues with precise GPS coordinates
   - Interactive map using Leaflet.js
   - Complaint heatmap showing issue concentration areas
   - Nearby complaints detection (within 5 km)
   - Filter complaints by location and category

3. **Public Dashboard**
   - Real-time statistics (Total, Pending, Resolved issues)
   - Status distribution charts
   - Category-wise breakdown
   - Resolution rate tracking
   - Area-wise statistics

4. **Voting & Priority System**
   - Users can upvote complaints
   - Smart priority calculation based on:
     - Number of votes
     - Complaint age
     - Category weight
   - Higher priority issues get visibility

5. **Notification System**
   - Real-time status updates
   - Assignment notifications
   - Comments/remarks notifications
   - In-app notification center

6. **Admin Panel**
   - Dashboard with KPIs
   - Manage all complaints
   - Assign complaints to officers
   - User management (ban/activate)
   - Category management
   - Analytics & Reports

7. **Authority Dashboard**
   - View assigned complaints
   - Update complaint status
   - Add remarks with before/after images
   - Track performance metrics

8. **Advanced Features**
   - Smart priority logic (Votes + Age + Category Weight)
   - Before/After image proof system
   - Nearby complaints detection
   - Weekly auto-generated reports
   - Password hashing (Bcrypt)
   - SQL injection prevention
   - Secure session management

## Installation

### Requirements
- PHP 7.4+
- MySQL 5.7+
- Apache with mod_rewrite enabled
- Composer (for future package management)

### Setup Steps

1. **Clone/Extract Files**
   ```bash
   cd d:\xampp\htdocs\civicconnect
   ```

2. **Create Database**
   - Open phpMyAdmin (http://localhost/phpmyadmin)
   - Create a new database named `civicconnect`
   - Import `database/civicconnect.sql`
   ```sql
   CREATE DATABASE civicconnect;
   USE civicconnect;
   SOURCE database/civicconnect.sql;
   ```

3. **Configure Database Connection**
   - Edit `config/db.php`
   - Update database credentials if needed
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   define('DB_NAME', 'civicconnect');
   ```

4. **Set Permissions**
   ```bash
   chmod -R 755 uploads/
   chmod -R 755 assets/
   ```

5. **Start Server**
   - Start Apache & MySQL from XAMPP Control Panel
   - Navigate to http://localhost/civicconnect

## Demo Credentials

### Citizen
- **Email:** john@civicconnect.com
- **Password:** password

### Authority Officer
- **Email:** officer1@civicconnect.com
- **Password:** password

### Admin
- **Email:** admin@civicconnect.com
- **Password:** password

## Project Structure

```
civicconnect/
│
├── index.php                    # Home page & dashboard
├── login.php                    # Login page
├── register.php                 # Registration page
├── logout.php                   # Logout handler
│
├── config/
│   └── db.php                  # Database configuration
│
├── database/
│   └── civicconnect.sql        # Database schema & sample data
│
├── includes/
│   ├── header.php              # HTML header template
│   ├── footer.php              # HTML footer template
│   ├── navbar.php              # Navigation bar
│   ├── sidebar.php             # Sidebar for panels
│   ├── auth.php                # Authentication functions
│   └── functions.php           # Utility functions
│
├── assets/
│   ├── css/
│   │   └── style.css          # Main stylesheet
│   ├── js/
│   │   ├── app.js             # Main JavaScript
│   │   ├── map.js             # Map functions
│   │   └── chart.js           # Chart functions
│   └── images/                # Static images
│
├── uploads/
│   └── complaints/            # User-uploaded images
│
├── api/
│   ├── add_complaint.php      # Add complaint endpoint
│   ├── vote.php               # Upvote endpoint
│   ├── update_status.php      # Update status endpoint
│   └── assign.php             # Assign complaint endpoint
│
├── citizen/
│   ├── dashboard.php          # Citizen dashboard
│   ├── add_complaint.php      # Report issue form
│   ├── my_complaints.php      # My issues list
│   ├── view_complaint.php     # Issue details
│   └── profile.php            # User profile
│
├── authority/
│   ├── dashboard.php          # Authority dashboard
│   ├── assigned_complaints.php # Assigned issues
│   └── update_complaint.php   # Update status form
│
├── admin/
│   ├── dashboard.php          # Admin dashboard
│   ├── manage_complaints.php  # Manage all complaints
│   ├── manage_users.php       # Manage users
│   ├── assign_complaint.php   # Assign issue to officer
│   └── reports.php            # Analytics & reports
│
└── README.md                  # This file
```

## Database Schema

### Users Table
- Stores user information (Citizens, Officers, Admins)
- Roles: citizen, authority, admin
- Status: active, banned, inactive

### Complaints Table
- Core complaint data with location (GPS coordinates)
- Status tracking & assignment
- Vote count & priority score

### Categories Table
- Issue categories with weight for priority calculation

### Votes Table
- Track which users upvoted which complaints
- Unique constraint per user-complaint pair

### Remarks Table
- Officer updates with before/after images
- Timestamp and location marks

### Assignments Table
- Track complaint-to-authority assignments
- Assignment history

### Notifications Table
- User notifications for updates
- Read/unread status

## Technologies Used

### Backend
- **PHP 7.4+** - Server-side logic
- **MySQL** - Database
- **MySQLi** - Database driver with prepared statements

### Frontend
- **HTML5** - Structure
- **CSS3** - Styling
- **Bootstrap 5** - UI Framework
- **JavaScript (ES6+)** - Interactivity
- **Leaflet.js** - Interactive maps
- **Chart.js** - Data visualization

### Libraries & APIs
- **Chart.js** - Charts & graphs
- **Leaflet.js** - Map library
- **Font Awesome** - Icons
- **OpenStreetMap** - Map tiles
- **Nominatim** - Reverse geocoding

## Security Features

1. **Password Security**
   - Bcrypt hashing for all passwords
   - Minimum 6 character requirement

2. **SQL Injection Prevention**
   - Prepared statements for all database queries
   - Parameter binding

3. **Session Management**
   - Secure session handling
   - Session timeout (1 hour default)
   - Per-role access control

4. **Input Validation**
   - Server-side validation for all inputs
   - HTML sanitization
   - File type & size checks

5. **Authorization**
   - Role-based access control (RBAC)
   - Permission checks on sensitive operations

## API Endpoints

### Complaints
- `POST /api/add_complaint.php` - Create new complaint
- `GET /api/fetch_complaints.php` - Fetch filtered complaints

### Voting
- `POST /api/vote.php` - Upvote complaint

### Status Updates
- `POST /api/update_status.php` - Update complaint status (Authority/Admin)

### Assignment
- `POST /api/assign.php` - Assign complaint to officer (Admin)

## Key Functions

- `getComplaints()` - Retrieve complaints with filters
- `getComplaint()` - Get single complaint details
- `calculatePriorityScore()` - Calculate priority dynamically
- `getNearbyComplaints()` - Find complaints within radius
- `createNotification()` - Create user notification
- `getDashboardStats()` - Get platform statistics

## Performance Optimization

- Database indexes on frequently queried columns
- Limited results per page (pagination)
- Image optimization (max 5MB)
- Lazy loading for maps
- Efficient chart rendering

## Browser Compatibility

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Mobile browsers (iOS Safari, Chrome Mobile)

## Future Enhancements

1. Email notifications
2. Real-time notifications using WebSockets
3. Mobile app (React Native/Flutter)
4. Advanced analytics ML predictions
5. Complaint merging/duplication detection
6. Integration with municipal systems
7. Multi-language support
8. Complaint escalation system
9. Budget tracking for repairs
10. Contractor management system

## Troubleshooting

### Database Connection Issues
- Verify MySQL is running
- Check credentials in `config/db.php`
- Ensure database exists

### File Upload Issues
- Check `uploads/` folder permissions
- Verify file size limit
- Check disk space

### Map Not Loading
- Ensure internet connection (uses CDN)
- Check browser console for errors
- Verify Leaflet.js library loaded

### Session Issues
- Clear browser cookies
- Check session timeout setting
- Verify PHP session save path

## Support & Contact

For issues, feature requests, or improvements:
- Email: support@civicconnect.com
- Documentation: See inline code comments

## License

This project is created for educational purposes.

## Version

**CivicConnect v1.0.0**

Last Updated: March 2024

---

**Made with ❤️ for a transparent and responsive civic issue management system.**
