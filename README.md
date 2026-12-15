# Project title: e-commerce, KHOV KHUNLY (Topic A)

- e-commerce plateform for managing and selling the products online.

# Feature

- Product catalog with categories, prices, stock, and product images;
- Category filter and product search;
- A shopping cart (session- or cookie-based) with add / update quantity /remove;
- Checkout that creates an order and its order items, and decrements stock;
- Customer accounts with an order history;
- Admin area: manage products/categories, view orders;
- AJAX: add-to-cart and live cart count (or category filter) without a pagereload.

# Technology stacks

- PHP 8.6.0
- Mysql
- HTML / CSS / Javascript
- AJAX
- Composer version 2.11.3 (for PHP dependencies)
- Boostrap 5.3 (for responsive design)

# Step-by-step setup

1.  **Clone the repository.** Replace `<repository-url>` with the repository's clone URL:

    ```bash
    git clone https://github.com/CS-Macor/e-commerce
    ```

2.  **Navigate to the project directory:**

    ```bash
    cd e-commerce
    ```

3.  **Install PHP dependencies using Composer:**

    ```bash
    composer install
    ```

4.  **Create the MySQL database and import the schema.**

    name: ecommerce_db

    ```


    ```

5.  **Configure the database connection.** - Open the `.env` file in the project root. - Update the following lines with your database credentials:

        ```env

    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=ecommerce_db
    DB_USERNAME=root
    DB_PASSWORD=root

        ```

6.  **Start the PHP development server:**

    ```bash
    php artisan serve
    ```

    Open the URL printed in the terminal, typically `http://127.0.0.1:8000/`, in your browser.

# Demo accounts

| Role     | Email              | Password  |
| -------- | ------------------ | --------- |
| Admin    | admin@gmail.com    | admin123  |
| Customer | client_1@gmail.com | client123 |
| Customer | client_2@gmail.com | client123 |

# How to run the tests

1. Ensure you have set up the development environment as described in the setup section.

2. Run the tests using the following command:

    ```bash
    php artisan test
    ```
