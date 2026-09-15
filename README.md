# Photogram

Photogram is a PHP and MySQL-based social media web application.

The project includes user authentication, session management, posts, likes, comments, and basic web security protections.

## Features

- User signup
- User login and logout
- Password hashing
- Session-based authentication
- Session expiration
- Create posts
- Upload images
- Add captions
- Like and unlike posts
- Add comments
- Delete comments
- Edit posts
- Delete posts
- Post ownership and authorization checks

## Technologies Used

- PHP
- MySQL
- HTML
- CSS
- Bootstrap
- JavaScript
- Apache
- Git

## Project Structure

```text
photogram/
│
├── index.php
├── login.php
├── signup.php
├── logout.php
├── like.php
├── unlike.php
├── comment.php
├── delete_comment.php
├── edit.php
├── delete.php
├── message.php
│
├── classes/
│   ├── Database.class.php
│   ├── Session.class.php
│   ├── User.class.php
│   ├── UserSession.class.php
│   ├── Post.class.php
│   ├── Like.class.php
│   └── Comment.class.php
│
├── libs/
│   └── load.php
│
├── __templates/
│   ├── __header.php
│   ├── __footer.php
│   ├── __feeds.php
│   └── __upload.php
│
├── assets/
│   ├── css/
│   └── images/
│
└── uploads/
Database

Photogram uses MySQL with the following main tables:
auth
posts
session
likes
comments
The tables use primary keys and foreign keys to maintain relationships and database integrity.

Authentication

Users can register and log in using their email address and password.

Passwords are stored using PHP's password hashing functions:
password_hash()
Passwords are never stored as plain text.

Session Management

After successful authentication, Photogram creates a secure session token using:
bin2hex(random_bytes(32))

bin2hex(random_bytes(32))

Session information is stored in the database and includes:

User ID
Session token
Login time
IP address
User-Agent
Visitor ID
Active status

The session token is also stored in the PHP session.

Sessions are checked before protected actions are performed.

Authorization

Photogram checks whether the authenticated user is authorized to perform certain actions.

For example, users can only edit or delete their own posts.
Authenticated User
        ↓
Check Post Ownership
        ↓
Allowed / Denied
Authenticated User
        ↓
Check Post Ownership
        ↓
Allowed / Denied

This prevents users from modifying another user's posts simply by changing a post ID.

SQL Injection Protection

Database operations involving user-controlled input use prepared statements.

Example:

$sql = "SELECT * FROM auth WHERE email = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();

Prepared statements separate SQL instructions from user-provided data and help prevent SQL Injection.

Cross-Site Scripting (XSS) Protection

User-generated content such as usernames, captions, and comments is escaped before being displayed in HTML.

Example:

htmlspecialchars(
    $value,
    ENT_QUOTES,
    "UTF-8"
);

This prevents HTML and JavaScript supplied by a user from being interpreted as executable content by the browser.

File Uploads

Photogram allows users to upload images for their posts.

Uploaded files are given server-generated filenames before being stored in the upload directory.

Configuration

Database configuration is stored outside the web application's main project directory.

The application retrieves configuration values using:

get_config()

Sensitive database credentials should not be committed to Git.

Session Security

Photogram performs additional session validation using information associated with the session, including:

IP address
User-Agent
Visitor ID
Session expiration
Active session status

The visitor ID acts as an additional browser/device signal and is not used as a replacement for authentication.

Security Concepts

The project covers the following security concepts:

SQL Injection
Prepared Statements
Cross-Site Scripting (XSS)
Output Encoding
Password Hashing
Authentication
Authorization
Session Management
Session Tokens
Session Expiration
Session Invalidation
Cookies
IP and User-Agent validation
Visitor Identification
Database Foreign Keys
Database Constraints
Configuration and Secret Management
Basic File Upload Handling
Project Status

Completed