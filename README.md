# PHP E-Commerce Store

A complete E-Commerce web application built using **PHP**, **MySQL**, **Bootstrap 5**, and **Font Awesome**. This project provides separate panels for **Admin** and **Users** with complete shopping functionality.

---

## Features

### Admin Panel

* Admin Login
* Dashboard
* Add Products
* Edit Products
* Delete Products
* Manage Products
* Upload Product Images
* View All Products

### User Panel

* User Registration & Login
* User Dashboard
* Browse Products
* Product Details Page
* Add to Cart
* Update Cart Quantity
* Remove from Cart
* Add to Wishlist
* Remove from Wishlist
* Checkout System
* Place Orders
* View Order History
* Logout

---

## Technologies Used

* PHP (Core PHP)
* MySQL
* Bootstrap 5
* HTML5
* CSS3
* JavaScript
* Font Awesome

---

## Project Structure

```
ecommerce-project/
│
├── index.html
├── login.php
├── register.php
├── logout.php
├── db.php
├── README.md
│
├── admin/
│   ├── admin_dashboard.php
│   ├── add_product.php
│   ├── edit_product.php
│   ├── delete_product.php
│   └── manage_products.php
│
├── user/
│   ├── user_dashboard.php
│   ├── products.php
│   ├── product_details.php
│   ├── cart.php
│   ├── wishlist.php
│   ├── checkout.php
│   └── orders.php
│
├── actions/
│   ├── add_to_cart.php
│   ├── add_to_wishlist.php
│   ├── update_cart.php
│   ├── remove_cart.php
│   ├── remove_wishlist.php
│   └── place_order.php
│
└── uploads/
    └── products/
```

---

## Database Name

```
ecommerce_db
```

Import the SQL file into phpMyAdmin before running the project.

---

## Installation

### 1. Clone Repository

```bash
git clone https://github.com/your-username/your-repository-name.git
```

### 2. Move Project

Copy the project folder into:

```
xampp/htdocs/
```

or

```
wamp/www/
```

---

### 3. Import Database

* Open phpMyAdmin.
* Create a database named:

```sql
ecommerce_db
```

* Import the provided SQL file.

---

### 4. Configure Database

Open:

```php
db.php
```

Update credentials if needed:

```php
$host = "localhost";
$username = "root";
$password = "";
$database = "ecommerce_db";
```

---

### 5. Run Project

Open your browser and visit:

```
http://localhost/ecommerce-project/
```

---

## Default Admin Login

Example Admin Account:

```
Email:
admin@example.com

Password:
admin123
```

---

## Security Features

* Session Authentication
* Role-Based Access Control
* Protected Admin Pages
* Protected User Pages
* Cache Prevention After Logout
* SQL Injection Protection using Prepared Statements

---

## Future Improvements

* Online Payment Gateway Integration
* Product Search
* Product Categories
* User Profile Management
* Order Tracking
* Admin Order Management
* Product Reviews and Ratings
* Email Notifications

---

## Author

Developed using PHP and MySQL as a complete E-Commerce learning project.

---

## License

This project is open-source and available for educational purposes.
