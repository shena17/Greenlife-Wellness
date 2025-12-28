# GreenLife Wellness Center Web Application

This is a comprehensive web application for the GreenLife Wellness Center, built with PHP, MySQL, HTML, CSS, and JavaScript.

## Features
- **Public Website:** View services, articles, and general information.
- **Three User Roles:** Client, Therapist, and Administrator with dedicated portals.
- **Full Authentication:** Secure registration, login, and session management.
- **Appointment System:** Clients can book, view, and cancel appointments.
- **Inquiry System:** Clients can submit questions for staff to answer.
- **Admin Control Panel:** Full management of users, services, articles, and site oversight.
- **Modern UI:** A responsive, animated "Neon-Noir" theme as specified.

## Tech Stack
- **Backend:** PHP 8+
- **Database:** MySQL
- **Frontend:** HTML5, CSS3, JavaScript (ES6)
- **Server Environment:** XAMPP

## Setup Instructions

1.  **Clone/Download:** Place the `greenlife_wellness` project folder inside your XAMPP `htdocs` directory.

2.  **Database Setup:**
    *   Start Apache and MySQL in your XAMPP Control Panel.
    *   Navigate to `http://localhost/phpmyadmin`.
    *   Create a new database and name it `greenlife_db`.
    *   Select the new database and click the `Import` tab.
    *   Choose the `greenlife_db.sql` file from this project directory and click "Go" to import the schema and sample data.

3.  **Database Configuration:**
    *   Open the file `includes/db.php`.
    *   Verify that the database credentials match your local MySQL setup. The defaults are usually correct for XAMPP:
        ```php
        define('DB_SERVER', 'localhost');
        define('DB_USERNAME', 'root');
        define('DB_PASSWORD', ''); // Empty password for default XAMPP
        define('DB_NAME', 'greenlife_db');
        ```

4.  **Run the Application:**
    *   Open your web browser and navigate to: **`http://localhost/greenlife_wellness/public/`**

