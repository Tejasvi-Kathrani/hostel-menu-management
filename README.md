# Student Hostel Mess Feedback & Meal Tracker

A web-based application built with PHP and MySQL using a custom MVC structure. Allows hostel students to provide feedback on meals and admins to manage menus and view reports.

## Features
- User authentication (login/register/forgot password/change password)
- Student panel: View menus, submit feedback, view history
- Admin panel: Manage menus/feedback/users, view summaries
- Responsive design with Bootstrap
- CRUD operations for menus, feedback, and users

## Setup
1. Install XAMPP and start Apache/MySQL.
2. Create database `hostel_feedback_db` and run the SQL script from `config/database.php` comments.
3. Place files in `htdocs/hostel_feedback/`.
4. Access at `http://localhost/hostel_feedback/public/`.

## Technologies
- Backend: PHP (MVC)
- Database: MySQL
- Frontend: HTML5, CSS3, Bootstrap
- Hosting: 000webhost/InfinityFree

## Sample Login
- Admin: admin@example.com / password
- Student: student@example.com / password

## License
Free for educational use.