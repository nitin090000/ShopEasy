# ShopEasy
# ShopEasy - E-commerce Website
 
A full-stack e-commerce web application built with **PHP** and **MySQL**. Customers can browse products, search, filter and review items, while the admin manages products and categories through a dedicated panel.
 
A sample project.
 
## Screenshots
 
| Home page | 

 <img width="1913" height="966" alt="Screenshot 2026-12-21 193301" src="https://github.com/user-attachments/assets/f4146802-6a03-421b-9a56-0fcf78f9cdc2" />

|Login Page |

<img width="1902" height="968" alt="Screenshot 2026-12-21 204041" src="https://github.com/user-attachments/assets/3048f3ce-a5b4-4bfc-a9f5-cbf6990baa8b" />
 
| Product details |

   <img width="1917" height="965" alt="Screenshot 2026-12-21 203152" src="https://github.com/user-attachments/assets/529916f9-8f95-440e-8855-0ab2958c8f9f" />
 
| Admin dashboard | 

 <img width="1911" height="964" alt="Screenshot 2026-12-21 203423" src="https://github.com/user-attachments/assets/bd67e544-b1b7-4e23-9229-1898eb67c5f9" />

| Add product |

<img width="1898" height="946" alt="Screenshot 2026-12-21 203842" src="https://github.com/user-attachments/assets/62c3b05a-8f11-420d-9bc1-b323f03caa74" />
 
 Add your own screenshots to a `screenshots` folder using the file names above.
 
## Features
 
### Customer
- Register and login with hashed passwords
- Instant product search, category filter and sorting (newest, price, top rated, biggest discount)
- Product details page with image zoom, stock status and related products
- Star ratings and reviews (one review per product, editable and deletable)
- Discount pricing with struck-out original price and "% off" badge
- Quick view pop-up, wishlist hearts, dark mode and toast notifications
- Responsive design for desktop and mobile
 
### Admin
- Secure admin login with role-based access
- Dashboard with product, category and order counts, total sales and low-stock alerts
- Add, edit and delete products with image upload and live preview
- Manage categories
- Moderate customer reviews
 
## Tech Stack
 
| Layer | Technology |
|---|---|
| Frontend | HTML, CSS, JavaScript, Bootstrap 5, Bootstrap Icons |
| Backend | PHP 8 (mysqli with prepared statements) |
| Database | MySQL / MariaDB |
| Server | Apache (XAMPP) |
 
## Project Structure
 
```
ecommerce/
├── admin/                 Admin pages (dashboard, products, categories)
├── assets/
│   ├── css/style.css      Custom styles
│   ├── js/main.js         Interactive features
│   └── images/products/   Uploaded product images
├── config/
│   ├── db.example.php     Database settings template
│   └── db.php             Your local settings (not committed)
├── includes/              Shared header, footer, auth and helper functions
├── database.sql           Database schema and sample data
├── index.php              Home page
├── product.php            Product details and reviews
├── login.php / register.php / logout.php
└── README.md
```
 
## Database
 
Seven tables: `users`, `categories`, `products`, `reviews`, `cart`, `orders`, `order_items`.
 
Key relationships:
- `products.category_id` references `categories.id`
- `reviews` links `products` and `users`, with one review per user per product
- `orders` and `order_items` store purchase history
 
## Installation
 
### Requirements
- [XAMPP](https://www.apachefriends.org/) with PHP 7.4 or higher (PHP 8 recommended)
- A web browser and an internet connection (Bootstrap and icons load from a CDN)
 
### Steps
 
1. **Get the code** by cloning the repository, or use the green **Code** button and **Download ZIP**, then extract it:
   ```
   git clone https://github.com/nitin090000/ShopEasy.git
   ```
2. **Copy** the project folder to `C:\xampp\htdocs\` and name it `ecommerce`.
3. **Start** Apache and MySQL from the XAMPP Control Panel.
4. **Import the database:**
   - Open `http://localhost/phpmyadmin`
   - Click the **SQL** tab, paste the contents of `database.sql`, and click **Go**
5. **Configure the connection:**
   - Copy `config/db.example.php` and rename the copy to `config/db.php`
   - Edit the host, username, password and port if yours differ from the XAMPP defaults
6. **Open** `http://localhost/ecommerce/`
 
## Security Measures
 
- Passwords hashed with `password_hash()` and checked with `password_verify()`
- Prepared statements on every query to prevent SQL injection
- Output escaping to prevent cross-site scripting (XSS)
- Session ID regeneration on login
- Role-based access control for admin pages
- Image uploads validated by extension, content check and size limit, with random file names and script execution blocked in the upload folder
 
## Roadmap
 
- [ ] Shopping cart
- [ ] Checkout and order placement
- [ ] Order tracking and admin order management
- [ ] Online payment integration
- [ ] CSRF tokens and login rate limiting
- [ ] Sales charts in the admin dashboard
 
## Author
 
**Nitin Kumbar**
BCA Final Year, KLES JT BCA College, Gadag
GitHub: [@nitin090000](https://github.com/nitin090000)
Repository: [ShopEasy](https://github.com/nitin090000/ShopEasy)
 
## License
 
This project was created for educational purposes.
 
