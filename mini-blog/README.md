# 📝 Mini Blog Management System

A professional, simple, and clean blog management system built as per the interview task requirements. This system allows users to manage blog posts with full CRUD functionality and SEO-friendly slugs.

## 🚀 Setup Steps

Follow these steps to run the project on your local machine:

1. [cite_start]**Download/Clone the project:** Place the project folder (e.g., `my_blog`) inside your local server directory (e.g., `C:/xampp/htdocs/`). [cite: 37]
2. **Database Setup:**
   - Open **phpMyAdmin** (http://localhost/phpmyadmin).
   - Create a new database named `blog_system`.
   - [cite_start]Go to the **Import** tab and upload the SQL file located in the `database/` folder. [cite: 20]
3. **Configuration:**
   - [cite_start]Open `includes/db.php` and verify the database credentials (host, user, password, and dbname). [cite: 20]
   - Ensure they match your local server settings.
4. **Run the Project:**
   - Start Apache and MySQL in your XAMPP/WAMP control panel.
   - Open your browser and type: `http://localhost/my_blog/index.php`.

---

## 📂 Project Directory Structure



[cite_start]To ensure clean and readable code, the project is organized into the following structure: [cite: 5, 30]

* [cite_start]**`/assets/css/`**: Contains `styles.css` (The central stylesheet for the application). [cite: 24]
* **`/includes/`**: Contains core logic and reusable components:
    * [cite_start]`db.php`: Centralized database connection logic. [cite: 19]
    * [cite_start]`functions.php`: Global functions for blog fetching, SEO slug generation, and pagination. [cite: 33, 34]
    * `footer.php`: Shared footer component used across all pages.
* [cite_start]**`/database/`**: Contains the `.sql` backup file for database initialization. [cite: 20]
* **Root Directory (`/`)**: Core application pages:
    * [cite_start]`index.php`: Blog listing page with pagination. [cite: 12, 34]
    * [cite_start]`create.php`: Form to add new blog posts. [cite: 15]
    * `blog.php`: Full view for reading individual posts.
    * [cite_start]`edit.php` & `delete.php`: Functional logic to modify or remove posts. [cite: 32]

---

## 🛠️ Technologies Used

* **Frontend:**
    * [cite_start]**HTML5**: Used for semantic structure. [cite: 24]
    * [cite_start]**CSS3**: Custom modern theme with Flexbox and Grid for a responsive layout. [cite: 24, 25]
    * **JavaScript (ES6)**: Implemented for real-time character counting and enhanced UX.
* **Backend:**
    * [cite_start]**Core PHP**: Used for all server-side logic and blog management. [cite: 10, 19]
* **Database:**
    * [cite_start]**MySQL**: Reliable storage for blog posts and metadata. [cite: 20]
* **Icons:**
    * **Font Awesome (via CDN)**: For professional visual indicators.

---

## ✨ Features & Requirements Met

* [cite_start]**Blog Listing**: Displays titles, 100-character short descriptions, and creation dates. [cite: 14]
* [cite_start]**Blog Creation**: Includes validation for Title (min 5 characters) and Content (min 20 characters). [cite: 16, 17]
* [cite_start]**Success Feedback**: Displays success messages and redirects users after submission. [cite: 21, 22]
* [cite_start]**Enhancements**: Full Edit/Delete functionality, SEO-friendly slugs, and pagination are implemented. [cite: 31, 32, 33, 34]
* [cite_start]**Responsive UI**: Clean layout that works across desktop and mobile devices. [cite: 25]

---

## 📌 Assumptions

* [cite_start]**Server Environment**: This project assumes a local server environment like XAMPP or WAMP. [cite: 37]
* **PHP Version**: Built using PHP 7.4 or higher for compatibility.
* **Database Name**: The default database name is assumed to be `blog_system`.
* **Internet Connection**: Required to load Font Awesome icons via CDN.
* [cite_start]**Validation**: Proper error messages are displayed if input criteria are not met. [cite: 18]

---
**Developed by Om Thakkar** 
 
