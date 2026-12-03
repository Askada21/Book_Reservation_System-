# Book Reservation System

![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-005C84?style=for-the-badge&logo=mysql&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)
![XAMPP](https://img.shields.io/badge/XAMPP-FB7A24?style=for-the-badge&logo=xampp&logoColor=white)

## Project Overview

A web-based Book Reservation System developed as part of my
second-year Web Development assignment at Technological
University Dublin (TU Dublin).

The application allows users to register, log in, search for
library books, reserve available books and manage their
personal reservations.

The system uses PHP for backend functionality, MySQL for
database management, and HTML, CSS and JavaScript for the
user interface.

The main purpose of this project is to develop a functional,
secure and user-friendly web application that demonstrates
server-side programming, relational databases, authentication
and web development principles.

![Library home page with a book search and interactive bookshelf](screenshots/home.png)

## Features

### User Authentication

- User registration and login
- Unique username identification
- Registration input validation
- Password confirmation
- Secure password hashing
- Session-based authentication
- Logout functionality
- Protection of restricted pages

![Login page with labelled fields and account registration link](screenshots/login.png)

<details>
<summary>View the registration form</summary>

![Registration page with account, personal and contact fields](screenshots/registration.png)

</details>

### Book Search

- Search by book title
- Search by author
- Partial text search
- Filter books by category
- Categories retrieved dynamically from the database
- Display book availability
- Pagination with a maximum of five results per page

![Book catalogue with category icons, search filters, availability and pagination](screenshots/search.png)

### Book Reservations

- Reserve available books
- Prevent duplicate reservations
- Record the reservation date
- View personal reservations
- Cancel existing reservations
- Update book availability after reservation or cancellation

![Personal reservations with book details, reservation date and cancellation action](screenshots/reservations.png)

### User Interface

- CSS-styled pages
- Common website layout
- Category icons
- Navigation between application pages
- JavaScript-enhanced user interactions

## Tech Stack

| Category | Technologies |
|----------|--------------|
| Frontend | HTML5, CSS3, JavaScript |
| Backend | PHP |
| Database | MySQL |
| Local Server | Apache, XAMPP |
| Database Management | phpMyAdmin |
| Version Control | Git |
| IDE | Visual Studio Code |
| AI Development Assistant | ChatGPT |

## Project Structure

```text
Book_Reservation_System-/
│
├── css/
│   └── Website stylesheets
│
├── js/
│   └── JavaScript files
│
├── partials/
│   └── Reusable layout components
│
├── database/
│   └── library.sql
│
├── documentation/
│   └── Book_Reservation_Assignment_Template_Completed.docx
│
├── screenshots/
│   └── Website screenshots used in this README
│
├── auth.php
├── cancel_reservation.php
├── category_icons.php
├── db.php
├── index.php
├── login.php
├── logout.php
├── my_reservations.php
├── register.php
├── reserve.php
├── search.php
└── README.md
```

## File Description

| File | Description |
|------|-------------|
| `index.php` | Main entry point of the application. |
| `db.php` | Establishes the connection to the MySQL database. |
| `auth.php` | Handles authentication and protects restricted pages. |
| `register.php` | Allows new users to create an account. |
| `login.php` | Authenticates registered users. |
| `logout.php` | Ends the current user session. |
| `search.php` | Handles book searches, category filtering and pagination. |
| `reserve.php` | Processes book reservation requests. |
| `my_reservations.php` | Displays books reserved by the authenticated user. |
| `cancel_reservation.php` | Processes reservation cancellations. |
| `category_icons.php` | Provides icons associated with book categories. |
| `partials/` | Contains reusable website layout components. |
| `documentation/` | Contains the assignment documentation in Word format. |
| `screenshots/` | Contains website screenshots displayed in this README. |
| `css/` | Contains website styling files. |
| `js/` | Contains client-side JavaScript files. |
| `database/library.sql` | Contains the database schema and sample book data. |

## Database Design

The application uses a relational MySQL database named
`library.db`.

The database consists of four main tables.

| Table | Description | Primary Key |
|-------|-------------|-------------|
| Users | Stores user account and registration information. | Username |
| Books | Stores book details and availability. | ISBN |
| Categories | Stores book category descriptions. | CategoryID |
| Reservations | Stores book reservations and reservation dates. | ISBN |

### Entity Relationship Diagram

```mermaid
erDiagram
    Categories ||--o{ Books : contains
    Books ||--o| Reservations : has
    Users ||--o{ Reservations : makes

    Users {
        varchar Username PK
        varchar Password
        varchar FirstName
        varchar Surname
        varchar AddressLine1
        varchar AddressLine2
        varchar City
        varchar Telephone
        char Mobile
    }

    Books {
        varchar ISBN PK
        varchar BookTitle
        varchar Author
        int Edition
        int Year
        char CategoryID FK
        char Reserved
    }

    Categories {
        char CategoryID PK
        varchar CategoryDescription
    }

    Reservations {
        varchar ISBN PK, FK
        varchar Username FK
        date ReservedDate
    }
```

### Database Relationships

- One category can contain multiple books.
- Each book belongs to one category.
- One user can make multiple reservations.
- Each reservation belongs to one user.
- Each book can have a maximum of one active reservation.

The exported database contains:

- 14 books
- 8 book categories
- 4 relational tables
- Primary and foreign key constraints

The Users and Reservations tables are initially empty.
Personal information and password hashes have been excluded
from the exported database for privacy and security.

## How It Works

1. A new user creates an account through the registration page.
2. The user logs in using their username and password.
3. Authentication is maintained through PHP sessions.
4. The user searches for books by title, author or category.
5. The system retrieves matching books from the database.
6. Search results are displayed with availability information.
7. The user selects an available book to reserve.
8. The reservation and reservation date are recorded.
9. The book's availability is updated.
10. The user can view their reservations and cancel them.
11. When a reservation is cancelled, the book becomes available
    again.

## Security Implementation

The application incorporates several security mechanisms
to protect user information and database operations.

| Security Mechanism | Purpose |
|--------------------|---------|
| Password Hashing | Prevents passwords from being stored as plain text. |
| Prepared Statements | Helps prevent SQL injection attacks. |
| PHP Sessions | Maintains authenticated user sessions. |
| Authentication Checks | Prevents unauthorised access to restricted pages. |
| Input Validation | Checks user-submitted information. |
| CSRF Protection | Protects reservation and cancellation requests. |
| Database Transactions | Maintains consistency during reservation operations. |
| Ownership Validation | Prevents users from cancelling another user's reservations. |
| Primary and Foreign Keys | Maintains database integrity. |

## AI-Assisted Development

ChatGPT was used as an AI development assistant to support
the development and improvement of the application.

AI assistance was used in areas such as:

- Exploring website design ideas.
- Improving the visual appearance of the application.
- Reviewing navigation and website usability.
- Reviewing PHP and SQL code.
- Identifying potential security improvements.
- Troubleshooting development errors.
- Planning functionality tests.
- Improving project documentation.

The application uses PHP and MySQL for its core functionality.
AI was used as a development assistant rather than as an
external service required to run the application.

## Installation and Usage

Before running the application, install:

- XAMPP
- PHP
- MySQL or MariaDB
- A web browser
- Git (optional)

XAMPP can be downloaded from:

https://www.apachefriends.org/

### 1. Clone the Repository

```bash
git clone https://github.com/Askada21/Book_Reservation_System-.git
```

Alternatively, download the repository as a ZIP file
and extract it.

### 2. Move the Project

Move the project folder into the XAMPP `htdocs` directory.

For macOS:

```text
/Applications/XAMPP/xamppfiles/htdocs/
```

For Windows:

```text
C:\xampp\htdocs\
```

Rename the project folder to:

```text
Book_Reservation_System
```

### 3. Start XAMPP

Open the XAMPP Control Panel and start:

- Apache
- MySQL

### 4. Set Up the Database

Open phpMyAdmin:

```text
http://localhost/phpmyadmin/
```

Follow these steps:

1. Click New in the left sidebar.
2. Create a database named `library.db`.
3. Select the newly created database.
4. Open the Import tab.
5. Select `database/library.sql` from the project folder.
6. Click Import.
7. Verify that all four database tables have been created.

### 5. Configure the Database Connection

Open `db.php` and ensure that the connection settings
match your local MySQL configuration.

The default development configuration is:

```php
$host = "localhost";
$username = "root";
$password = "";
$database = "library.db";
```

These settings are intended for local XAMPP development.
Do not use the default root account or an empty password
in a production environment.

### 6. Run the Application

Open the following URL in your browser:

```text
http://localhost/Book_Reservation_System/
```

Register a new user account and log in to start using
the application.

## Testing

The following test cases can be used to verify the
application's functionality.

| ID | Test Case | Expected Result |
|----|-----------|-----------------|
| T01 | Register with valid details | Account is created successfully |
| T02 | Register with an existing username | Registration is rejected |
| T03 | Enter an invalid mobile number | Validation error is displayed |
| T04 | Enter mismatched passwords | Registration is rejected |
| T05 | Log in with valid credentials | User is authenticated |
| T06 | Log in with invalid credentials | Error message is displayed |
| T07 | Search by partial book title | Matching books are displayed |
| T08 | Search by author | Matching books are displayed |
| T09 | Filter by category | Relevant books are displayed |
| T10 | Navigate between search pages | Correct results are displayed |
| T11 | Reserve an available book | Reservation is created |
| T12 | Reserve an unavailable book | Reservation is prevented |
| T13 | View personal reservations | User's reservations are displayed |
| T14 | Cancel a reservation | Reservation is removed |
| T15 | Search for a cancelled book | Book is available again |
| T16 | Access a protected page while logged out | Access is denied |
| T17 | Cancel another user's reservation | Request is rejected |
| T18 | Log out | User session is terminated |

## Learning Outcomes

Through this project, I developed practical skills in:

- Server-side web development using PHP.
- Relational database design and implementation.
- SQL queries and prepared statements.
- User authentication and session management.
- Secure handling of user information.
- Database transactions and data integrity.
- Frontend development using HTML, CSS and JavaScript.
- Website usability and interface design.
- Software testing and debugging.
- Git and GitHub version control.
- AI-assisted software development.

## Future Improvements

Possible future improvements include:

- Administrator dashboard.
- Book addition and management functionality.
- Reservation expiration dates.
- Email notifications.
- Book cover images.
- Advanced search and sorting options.
- Book recommendations.
- Additional accessibility improvements.

## Academic Information

| Information | Details |
|-------------|---------|
| University | Technological University Dublin |
| Programme | BSc (Hons) Data Science and Artificial Intelligence |
| Programme Code | TU850 |
| Academic Year | 2026/2027 |
| Year of Study | Year 2 |
| Module | Web Development 2 |
| Project | Book Reservation System |

##  Author

**Daria Osypova**

Data Science and Artificial Intelligence student at TU Dublin.

GitHub: [Askada21](https://github.com/Askada21)

---

Developed as an individual university Web Development project.
