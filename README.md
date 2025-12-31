# 📝 Mini Blog Management System

A professional, simple, and clean blog management system built as per the interview task requirements. This system allows users to manage blog posts with full CRUD functionality and SEO-friendly slugs.

## 🚀 Setup Steps

Follow these steps to run the project on your local machine:

1. **Download/Clone the project:** Place the project folder (e.g., `my_blog`) inside your local server directory (e.g., `C:/xampp/htdocs/`).
2. **Database Setup:**
   - Open **phpMyAdmin** (http://localhost/phpmyadmin).
   - Create a new database named `blog_system`.
   - Go to the **Import** tab and upload the SQL file located in the `database/` folder.
3. **Configuration:**
   - Open `includes/db.php` and verify the database credentials (host, user, password, and dbname).
   - Ensure they match your local server settings.
4. **Run the Project:**
   - Start Apache and MySQL in your XAMPP/WAMP control panel.
   - Open your browser and type: `http://localhost/my_blog/index.php`.

---

## 📂 Project Directory Structure

To ensure clean and readable code, the project is organized into the following structure:

* **`/assets/css/`**: Contains `styles.css` (The central stylesheet for the application).
* **`/includes/`**: Contains core logic and reusable components:
    * `db.php`: Centralized database connection logic.
    * `functions.php`: Global functions for blog fetching, SEO slug generation, and pagination.
    * `footer.php`: Shared footer component used across all pages.
* **`/database/`**: Contains the `.sql` backup file for database initialization.
* **Root Directory (`/`)**: Core application pages:
    * `index.php`: Blog listing page with pagination.
    * `create.php`: Form to add new blog posts.
    * `blog.php`: Full view for reading individual posts.
    * `edit.php` & `delete.php`: Functional logic to modify or remove posts.

---

## 🛠️ Technologies Used

* **Frontend:**
    * **HTML5**: Used for semantic structure.
    * **CSS3**: Custom modern theme with Flexbox and Grid for a responsive layout.
    * **JavaScript (ES6)**: Implemented for real-time character counting and enhanced UX.
* **Backend:**
    * **Core PHP**: Used for all server-side logic and blog management.
* **Database:**
    * **MySQL**: Reliable storage for blog posts and metadata.
* **Icons:**
    * **Font Awesome (via CDN)**: For professional visual indicators.

---

## ✨ Features & Requirements Met

* **Blog Listing**: Displays titles, 100-character short descriptions, and creation dates.
* **Blog Creation**: Includes validation for Title (min 5 characters) and Content (min 20 characters).
* **Success Feedback**: Displays success messages and redirects users after submission.
* **Enhancements**: Full Edit/Delete functionality, SEO-friendly slugs, and pagination are implemented.
* **Responsive UI**: Clean layout that works across desktop and mobile devices.

---

## 📌 Assumptions

* **Server Environment**: This project assumes a local server environment like XAMPP or WAMP.
* **PHP Version**: Built using PHP 7.4 or higher for compatibility.
* **Database Name**: The default database name is assumed to be `blog_system`.
* **Internet Connection**: Required to load Font Awesome icons via CDN.
* **Validation**: Proper error messages are displayed if input criteria are not met.

---
**Developed by Om Thakkar**
