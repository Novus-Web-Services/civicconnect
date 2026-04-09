<!-- QUICK START GUIDE FOR CIVICCONNECT -->

# CivicConnect - Quick Start Guide

## 30-Second Setup

### Step 1: Import Database
```
phpMyAdmin → Create Database "civicconnect" → Import database/civicconnect.sql
```

### Step 2: Verify Config
```
✓ config/db.php: MySQL host, user, password match your setup
✓ uploads/ folder exists with write permissions
```

### Step 3: Start Server
```
Start Apache & MySQL from XAMPP Control Panel
Go to: http://localhost/civicconnect
```

## Test Login Credentials

| Role     | Email                      | Password |
|----------|---------------------------|----------|
| Citizen  | john@civicconnect.com     | password |
| Officer  | officer1@civicconnect.com | password |
| Admin    | admin@civicconnect.com    | password |

## What to Test First

1. **Home Page** (http://localhost/civicconnect)
   - View statistics cards
   - Check charts load
   - Click "View All Complaints"

2. **Login as Citizen** (john@civicconnect.com)
   - Go to "Report Issue"
   - Click map to set location
   - Upload an image
   - Submit complaint

3. **Login as Officer** (officer1@civicconnect.com)
   - View assigned complaints
   - Click "Update Status"
   - Add update with images

4. **Login as Admin** (admin@civicconnect.com)
   - View dashboard
   - Check manage complaints
   - Assign complaints to officers
   - View analytics/reports

## Directory Permissions

Windows XAMPP (normally auto-handled):
```
uploads/           - Needs write access
uploads/complaints/ - Created automatically on first upload
```

## Common Issues & Fixes

### "Database connection failed"
- Check MySQL is running (XAMPP Control Panel)
- Check credentials in config/db.php
- Verify database exists: `civicconnect`

### "File upload not working"
- Create folder: `uploads/complaints/` manually if missing
- Right-click → Properties → Security → Give Full Control to SYSTEM

### "Map not showing"
- Check internet connection (uses CDN)
- Press F12 → Console → Look for errors
- Clear browser cache

### "Charts not displaying"
- Hard refresh page (Ctrl+Shift+R)
- Check browser JavaScript errors (F12)

## Important Files to Know

- **Database config:** `config/db.php` - Edit credentials here
- **Main functions:** `includes/functions.php` - 30+ utility functions
- **Styles:** `assets/css/style.css` - Main CSS
- **Scripts:** `assets/js/` - app.js, map.js, chart.js

## Project Features

✅ Interactive complaint mapping with Leaflet.js
✅ Real-time priority calculation
✅ Upvoting system for transparency
✅ Before/after image proof system
✅ Comprehensive admin dashboard
✅ Officer performance tracking
✅ Automatic nearby detection (5km radius)
✅ Status update notifications
✅ Category-wise analytics

## Key Pages

### Public
- `/index.php` - Home & complaints list
- `/login.php` - Login page
- `/register.php` - Register as citizen

### Citizen
- `/citizen/dashboard.php` - Statistics
- `/citizen/add_complaint.php` - Report issue
- `/citizen/my_complaints.php` - My issues
- `/citizen/view_complaint.php` - Issue details
- `/citizen/profile.php` - Profile settings

### Officer
- `/authority/dashboard.php` - Statistics
- `/authority/assigned_complaints.php` - My assignments
- `/authority/update_complaint.php` - Update status

### Admin
- `/admin/dashboard.php` - System overview
- `/admin/manage_complaints.php` - All complaints
- `/admin/manage_users.php` - Users
- `/admin/assign_complaint.php` - Assign issues
- `/admin/reports.php` - Analytics

## Database Tables

1. **users** - User accounts (citizens, officers, admins)
2. **categories** - Issue types (Road, Water, Electricity, etc.)
3. **complaints** - Reported issues with location & status
4. **votes** - Upvotes on complaints
5. **remarks** - Officer updates with images
6. **notifications** - User notifications
7. **assignments** - Complaint assignments
8. **reports** - Analytics data

## Next Steps

1. Test basic workflow (report → view → update)
2. Check all role dashboards
3. Verify map functionality
4. Test image uploads
5. Review charts/analytics

## Need Help?

- Check code comments for detailed explanations
- Review README.md for full documentation
- Check browser console (F12) for JavaScript errors
- Check PHP error logs for backend issues

## Performance Tips

- Use Chrome/Firefox for best performance
- Clear browser cache if styles don't update
- Max image size: 5MB per upload
- Database indexes speed up queries
- Map clustering available for 1000+ markers

## Security Notes

- All passwords are bcrypt hashed
- SQL injection protection via prepared statements
- Session timeout: 1 hour
- Never store sensitive data in client-side code
- Always validate file uploads

## Version Info

CivicConnect v1.0.0
Last Updated: March 2024
PHP 7.4+, MySQL 5.7+

---

Ready to go! Start with Step 1 above. 🚀
