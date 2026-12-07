# BRAVEFIT

A sportswear store built with plain PHP and MySQL: product catalogue, shopping cart, customer accounts, and an admin panel for products, staff and contact messages.

I built it to learn PHP and MySQL properly, without a framework, so every query, session, upload and AJAX call is written by hand.

**Credit where it belongs:** the storefront starts from the free **Boutique** Bootstrap template by [Bootstrap Temple](https://bootstraptemple.com), and the admin panel starts from **SB Admin 2** by [Start Bootstrap](https://startbootstrap.com). The layout, styling and front-end JavaScript are theirs. What I wrote is the PHP and MySQL underneath: the queries, the cart logic, session handling, image uploads, the admin CRUD and the AJAX endpoints.

## What works

**Storefront**

- Home page reads products from the database: the cheapest product in the featured block, then the whole catalogue.
- Shop page with the category tree from the `cat` table and pagination, 7 products per page.
- Product page with every image saved for that product, category and brand names looked up from their own tables, and a view counter that goes up on each visit.
- Add to cart from the product page. It needs a login, and adding something already in the cart raises its quantity instead of creating a second row.
- Cart page with per-item totals and the cart total. Changing a quantity or removing an item happens over AJAX, no page reload. Quantity is capped at the stock on hand, and the stock count is adjusted when a quantity changes or an item is removed.
- Register, login and logout with PHP sessions.
- Contact form that saves the message to the database.

**Admin panel (`/admin`)**

- Separate login for staff, checked against the `employee` table.
- Products: list with image, stock, price, category, brand and views; add, edit and delete. Add and edit accept several images at once (jpg, jpeg or png, 3 MB each) and store them as a comma separated list in one column.
- Employees: list with online/offline status, add, edit and delete, with photo and permission level.
- Messages: unread counter in the sidebar, the list, and opening a message marks it read.
## What is not built yet

- Checkout is the template's page only. The form does not save an order, and there is no orders table, no payment step and no order history.
- Wishlist, the reviews on the product page, the coupon field and the home page category tiles are template markup with nothing behind them.
- No search or filters on the shop page.
## Tech

- PHP 7.4+ (works on 8.x) with `mysqli`
- MySQL / MariaDB
- Bootstrap 4, jQuery, plain JavaScript
- No framework, no Composer, on purpose
- ## Structure

```
BRAVEFIT/
├── index.php                 home page
├── shop.php                  catalogue, category tree, pagination
├── detail.php                single product, gallery, views counter
├── add_to_cart.php           adds a product or raises its quantity (login required)
├── cart.php                  cart page, totals, AJAX calls
├── checkout.php              template layout, no order logic yet
├── login.php
├── regest.php                registration form
├── addus.php                 inserts a new user
├── logout.php
├── contact_us.php            contact form
├── send.php                  saves a contact message, returns JSON
├── inc/
│   ├── coon.php              database connection
│   ├── header.php            shared head and navbar
│   └── foot.php              shared footer and scripts
├── design/
│   ├── update_cart.php       AJAX: new quantity, stock adjustment, returns totals
│   └── remove_from_cart.php  AJAX: remove item, returns total
├── css/  js/  img/  icons/  vendor/     template assets
└── admin/
    ├── index.php             staff login
    ├── dashboard.php         dashboard shell
    ├── product.php           product screens (list, add, edit)
    ├── employee.php          staff screens
    ├── message.php           contact messages
    ├── view_message.php      open one message and mark it read
    ├── func/                 insert and update handlers
    ├── design/               list, add and edit forms, delete handlers
    └── includes/             connection, header, sidebar, footer
```

## Running it locally on XAMPP

1. Install XAMPP and start **Apache** and **MySQL** from the control panel.
2. Put the project in `C:\xampp\htdocs\bravefit`.
3. Open http://localhost/phpmyadmin and create a database named `project` with collation `utf8mb4_general_ci`.
4. Select it, open the **SQL** tab, paste the schema from the next section and run it.
5. Visit http://localhost/bravefit/ for the store and http://localhost/bravefit/admin/ for the panel. Log in with the staff row the schema inserts, then change that password from the Employees screen.
6. Add categories, brands and products from **Products** in the panel. Uploaded images are written to `admin/img/`, and the storefront reads them from there, so that folder has to exist and be writable.

The connection settings live in `inc/coon.php` and `admin/includes/coon.php`: host `localhost`, user `root`, empty password, database `project`. That is the XAMPP default. On any other setup, change both files.
## Database

The repo does not include a SQL dump yet. This is the schema the code expects. The column types are a starting point, so if your own dump differs, yours wins.

```sql
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL,
  password VARCHAR(255) NOT NULL,
  gender INT NULL
);

CREATE TABLE gender (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL
);

CREATE TABLE cat (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  parent INT NOT NULL DEFAULT 0
);

CREATE TABLE brand (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL
);

CREATE TABLE product (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(200) NOT NULL,
  count INT NOT NULL DEFAULT 0,
  img TEXT,
  price DECIMAL(10,2) NOT NULL DEFAULT 0,
  category INT NULL,
  brand INT NULL,
  dsc TEXT,
  views INT NOT NULL DEFAULT 0
);

CREATE TABLE cart (
  user_id INT NOT NULL,
  productid INT NOT NULL,
  quantity INT NOT NULL DEFAULT 1,
  PRIMARY KEY (user_id, productid)
);

CREATE TABLE conects (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100),
  email VARCHAR(150),
  phone VARCHAR(30),
  subject VARCHAR(200),
  massage TEXT,
  seen TINYINT NOT NULL DEFAULT 0
);

CREATE TABLE employee (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL,
  password VARCHAR(255) NOT NULL,
  email VARCHAR(150),
  gender INT NULL,
  pr INT NULL,
  img VARCHAR(255),
  is_online TINYINT NOT NULL DEFAULT 0
);

CREATE TABLE pr (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL
);

-- starter rows so the forms have something to list
INSERT INTO gender (id, name) VALUES (1, 'Male'), (2, 'Female');
INSERT INTO pr (id, name) VALUES (1, 'Admin');
INSERT INTO cat (name, parent) VALUES ('Clothes', 0), ('Shoes', 0), ('Watches', 0), ('Electronics', 0);
INSERT INTO brand (name) VALUES ('Generic');

-- first staff account, change the password after the first login
INSERT INTO employee (username, password, email, gender, pr, img, is_online)
VALUES ('admin', 'change-me', 'you@example.com', 1, 1, '', 0);
```

## What I would do next

1. Hash passwords with `password_hash` and `password_verify`, for customers and staff. They are stored in plain text right now.
2. Move the rest of the queries to prepared statements. The cart endpoints already use them; login, registration and the admin handlers still build SQL strings.
3. Move the database credentials into a config file that stays out of the repo.
4. Finish checkout: `orders` and `order_items` tables, stock committed on order, then order history for the customer and an orders screen in the panel.
5. Make stock consistent: adding to cart should reserve stock, not only a quantity edit.
6. CSRF tokens on the forms, and validate uploads by MIME type instead of extension.
7. Search and filters on the shop page, and a dashboard with real numbers (orders, revenue, low stock).
8. Add `database.sql` and a demo account so the project runs in one step.
## Credits

- [Boutique](https://bootstraptemple.com) Bootstrap ecommerce template by Bootstrap Temple: the storefront layout and styles.
- [SB Admin 2](https://startbootstrap.com/theme/sb-admin-2) by Start Bootstrap (MIT): the admin panel layout.
- Bootstrap 4, jQuery, Font Awesome, Lightbox2, Owl Carousel and noUiSlider, all in `vendor/`.
- The template's own `readme.txt`, `admin/README.md` and licence files are kept as they came with those templates.
## Author

Ibrahiem Hany

- GitHub: [@ibrahimhany7](https://github.com/ibrahimhany7)
- LinkedIn: [ibrahiem-hany](https://www.linkedin.com/in/ibrahiem-hany)
- Email: ibrahiemhany30@gmail.com
