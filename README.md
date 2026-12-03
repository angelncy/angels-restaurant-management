
# Angel's Restaurant
### Restaurant Administration & Menu Management System

![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)
![Laragon](https://img.shields.io/badge/Laragon-0E83CD?style=for-the-badge)

A web-based restaurant administration system designed to simplify food menu, category, and administrator management through a consistent and visually refined administrative interface.

This educational portfolio project is based on Vijay Thapa's Food Order Website tutorial and has been customized with a **Warm & Elegant** visual identity, improved administrative interfaces, and selected backend refinements.

---

## Project Preview

![Login Page](screenshots/01-login.png)

![Admin Homepage](screenshots/02-homepage.png)

---

## Project Objectives

- Provide a centralized platform for managing restaurant menu information.
- Simplify food and category management through organized administrative interfaces.
- Improve usability, visual consistency, and information presentation.
- Apply PHP and MySQL concepts in a practical web-based application.
- Demonstrate frontend customization, database management, and software development skills.

---

## System Features

### Authentication

- Administrator login and logout
- Session-based authentication
- Restricted access to administrative pages
- Administrator password management

### Category Management

- View food categories
- Add, update, and delete categories
- Upload category images
- Manage featured and active statuses
- Browse food items by category

### Food Management

- View and manage food items
- Add, update, and delete food records
- Upload food images
- Manage food descriptions, prices, and categories
- Manage featured and active statuses

### Administrator Management

- View administrator accounts
- Add new administrators
- Update administrator information
- Change administrator passwords
- Delete administrator accounts

### Food Search

- Search food items by title
- Filter food items by category and price
- Display active food items from active categories
- Present search results in an organized interface

---

## UI/UX Customization

The administrative interface was redesigned using a **Warm & Elegant** design concept inspired by restaurant branding and hospitality aesthetics.

### Design System

| Element | Design Choice |
| --- | --- |
| Primary Color | Dark Brown — `#493326` |
| Accent Color | Gold — `#D9A441` |
| Background | Warm Cream — `#FAF7F0` |
| Secondary Text | Muted Brown — `#85796D` |
| Border Color | Soft Beige — `#E9DFD1` |
| Heading Typography | Playfair Display |
| Body Typography | DM Sans |

### Interface Improvements

- Customized restaurant branding
- Split-screen administrator login page
- Redesigned administrative homepage
- Consistent navigation and footer
- Organized management tables
- Visual status indicators
- Consistent form layouts and action buttons
- Improved search and result presentation
- Refined typography, spacing, and visual hierarchy

---

## Application Screenshots

### Authentication

| Login Page |
| --- |
| ![Login Page](screenshots/01-login.png) |

### Homepage and Category Browsing

| Admin Homepage | Category Food Listing |
| --- | --- |
| ![Homepage](screenshots/02-homepage.png) | ![Category Foods](screenshots/03-category-foods.png) |

### Category Management

| Manage Categories |
| --- |
| ![Manage Categories](screenshots/04-manage-category.png) |

| Add Category | Update Category |
| --- | --- |
| ![Add Category](screenshots/05-add-category.png) | ![Update Category](screenshots/06-update-category.png) |

### Food Management

| Manage Foods |
| --- |
| ![Manage Foods](screenshots/07-manage-foods.png) |

| Add Food | Update Food |
| --- | --- |
| ![Add Food](screenshots/08-add-food.png) | ![Update Food](screenshots/09-update-food.png) |

### Administrator Management

| Manage Administrators |
| --- |
| ![Manage Admins](screenshots/10-manage-admin.png) |

| Add Administrator | Update Administrator |
| --- | --- |
| ![Add Admin](screenshots/11-add-admin.png) | ![Update Admin](screenshots/12-update-admin.png) |

| Change Password |
| --- |
| ![Change Password](screenshots/13-change-password.png) |

### Food Search

| Search Food | Search Results |
| --- | --- |
| ![Search Food](screenshots/14-search-food.png) | ![Search Results](screenshots/15-search-results.png) |

---

## Technologies Used

| Technology | Purpose |
| --- | --- |
| PHP | Server-side application logic |
| MySQL | Database management |
| HTML5 | Web page structure |
| CSS3 | Interface styling and layout |
| Google Fonts | Typography |
| Laragon | Local development environment |
| phpMyAdmin | Database administration |
| Visual Studio Code | Source code development |
| Git | Version control |

---

## Database Design

The application uses three main database tables and one database view.

| Database Object | Description |
| --- | --- |
| `tbl_admin` | Stores administrator account information |
| `tbl_category` | Stores food category information |
| `tbl_food` | Stores food item information |
| `vw_food_search` | Supports food search by combining food and category information |

### Database Relationship

```mermaid
erDiagram
    TBL_CATEGORY ||--o{ TBL_FOOD : contains

    TBL_CATEGORY {
        int id PK
        string title
        string image_name
        string featured
        string active
    }

    TBL_FOOD {
        int id PK
        int category_id FK
        string title
        string description
        decimal price
        string image_name
        string featured
        string active
    }

    TBL_ADMIN {
        int id PK
        string full_name
        string username
        string password
    }
```

The SQL file includes database structures, sample categories, sample food items, and the food search view.

Existing administrator account records are intentionally excluded.

---

## Project Structure

```text
food-order/
├── admin/
│   ├── partials/
│   │   ├── footer.php
│   │   ├── login-check.php
│   │   └── menu.php
│   ├── index.php
│   ├── login.php
│   ├── logout.php
│   └── Other administration modules
├── config/
│   └── constants.example.php
├── css/
│   └── admin.css
├── database/
│   └── food_order.sql
├── images/
│   ├── category/
│   └── food/
├── screenshots/
├── .gitignore
├── index.php
└── README.md
```

---

## Installation and Setup

### Prerequisites

- PHP with the MySQLi extension enabled
- MySQL database server
- Apache or Nginx web server
- Laragon, XAMPP, or an equivalent local development environment

### 1. Obtain the Project

Clone this repository using the URL provided by GitHub, or download the repository as a ZIP file.

Place the project folder inside your local web server directory.

For Laragon:

```text
C:\laragon\www\food-order
```

### 2. Start the Local Server

Start the web server and MySQL using your local development environment.

### 3. Create the Database

Open phpMyAdmin and create a new, empty database named:

```text
food-order
```

Select the newly created database and import:

```text
database/food_order.sql
```

Do not import this file into an existing database containing important data.

### 4. Configure the Database Connection

Copy:

```text
config/constants.example.php
```

Rename the copied file to:

```text
config/constants.php
```

Update the application URL and database credentials according to your local environment.

Example configuration for a local Laragon installation:

```php
define('SITEURL', 'http://food-order.test:8080/');
define('LOCALHOST', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'food-order');
```

Use the actual URL, port, and credentials configured on your computer.

The local configuration file is excluded from version control.

### 5. Create an Administrator Account

Existing administrator accounts are not included in the database export.

To create an initial local administrator account, open the SQL tab of the newly created database in phpMyAdmin and execute:

```sql
INSERT INTO tbl_admin (full_name, username, password)
VALUES (
    'Local Administrator',
    'admin',
    MD5('REPLACE_WITH_YOUR_OWN_PASSWORD')
);
```

Replace the password placeholder with your own local password before executing the query.

MD5 is retained for compatibility with the existing tutorial-based authentication implementation. This method is intended only for local educational use.

### 6. Run the Application

Open the application URL configured in `SITEURL`.

Example:

```text
http://food-order.test:8080/
```

The application entry point redirects users to the administrator login page.

Log in using the administrator account created in the previous step.

---

## My Contributions

This project demonstrates my ability to customize and improve an existing web application through:

- Restaurant branding and visual identity development
- UI/UX customization across administrative modules
- Frontend styling using HTML and CSS
- Consistent navigation, forms, tables, and status indicators
- PHP and MySQL integration
- Selected backend refinements and troubleshooting
- Database export and configuration management
- Git version control and project documentation

---

## Skills Demonstrated

- Web Application Development
- Frontend Development
- UI/UX Design
- PHP Programming
- MySQL Database Management
- CRUD Operations
- Session-Based Authentication
- Relational Database Concepts
- Debugging and Troubleshooting
- Git Version Control
- Technical Documentation

---

## Project Limitations

- This project is intended for educational and portfolio purposes.
- The application focuses on restaurant administration and menu management rather than customer ordering or online payments.
- The existing authentication implementation uses MD5 password hashing, which is unsuitable for production applications.
- Production-level security hardening and comprehensive automated testing are outside the current project scope.
- Database compatibility across different server versions has not been comprehensively tested.

Future production implementations should use modern password hashing, stronger access controls, comprehensive input validation, CSRF protection, and appropriate security testing.

---

## Acknowledgements

This project is based on the original Food Order Website tutorial by **Vijay Thapa**.

Credit is given to the original creator for the foundational application structure and tutorial implementation.

The Angel's Restaurant branding, administrative interface redesign, selected code refinements, and portfolio documentation were customized as part of my learning and software development practice.

---

## Developer

**Angelica Encye**

Final-Year Bachelor of Software Engineering (Honours) Student

Interests: Software Development, Web Development, UI/UX Design, and Database Management.

---

*Developed and customized as part of my software engineering learning journey and professional portfolio.*
