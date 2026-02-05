Warehouse Management System (WMS)

Project by A'sem Al-Zaghal

This Warehouse Management System (WMS) is a web-based application designed to help companies manage their inventory, imports, exports, and branches efficiently. It is built using PHP, MySQL, HTML, CSS, and JavaScript.

Key Features

User Management

Secure login system.

Each user can manage company-specific data.

Roles can be expanded for admin or staff control.

Product Management

Add, edit, and delete products.

View total quantity of each product across all branches.

Product status indicator: Available, Low Stock, Out of Stock.

Sorting and search functionality for easy navigation.

Branch Management

Add, edit, and delete branches.

Assign branches to locations.

Prevent deletion if a branch has stock or ongoing import/export operations.

Import & Export Management

Record product imports and exports per branch.

Track quantities, costs, and expected profits.

Prevent inconsistencies with current stock levels.

Inventory Tracking

Automatic calculation of total quantities per product across branches.

Prevent deletion of products with remaining stock.

User Interface

Responsive, modern dashboard with clear statistics.

Search, sort, and filter options for all tables.

Modals for safe deletion confirmation.

Status badges for quick stock visibility.

Database

MySQL database with normalized tables for Users, Products (Goods), Branches, Imports, Exports, Branch Stock, and Lookup tables for Locations.

Designed to maintain data integrity and relationships.

Technologies Used

Backend: PHP (with MySQLi)

Frontend: HTML, CSS, JavaScript

Database: MySQL

Server: WAMP server

Framework: Bootstrap

How to Use

Clone the repository to your local server.

Import the provided SQL database (wms_by_zaghal.sql) into MySQL.

Make sure you got a server running

Configure config/db.php with your database credentials.

Access the system through your web browser and log in using default users (admin/admin123).

Manage products, branches, imports, exports, and monitor stock levels.

Notes

Deleting a branch or product is only allowed if it does not have stock or linked transactions.

The system highlights product availability through status badges for fast decision-making.
