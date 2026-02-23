# DBMS Project: Society Security Management System

## Project Overview
This project is a web-based Society Security Management System designed to manage buildings, flats, residents, supervisors, staff, vendors, and visitors. It provides role-based dashboards and functionalities for administrators, supervisors, and residents.

## Project Structure
The project is organized into the following directories:

- **admin/**: Contains files for admin functionalities such as managing buildings and flats.
  - `admin_dashboard.php`: Admin dashboard.
  - `manage_buildings.php`, `manage_buildings_update.php`, `manage_buildings_delete.php`: Manage building details.
  - `manage_flats.php`, `manage_flats_update.php`, `manage_flats_delete.php`: Manage flat details.
  - `styles/`: Contains CSS files for admin pages.

- **config/**: Contains configuration files.
  - `db_connect.php`: Establishes a connection to the database.

- **login/**: Contains files for user authentication.
  - `enter_page.php`, `login.php`, `register.php`: Handle login and registration.
  - `styles/`: Contains CSS files for login pages.

- **resident/**: Contains files for resident functionalities.
  - `resident_dashboard.php`: Resident dashboard.
  - `maintenance_info.php`: View maintenance details.
  - `resident_info.php`: View resident details.
  - `visitors_info.php`, `visitor_update.php`: Manage visitor details.
  - `styles/`: Contains CSS files for resident pages.

- **supervisor/**: Contains files for supervisor functionalities.
  - `supervisor_dashboard.php`: Supervisor dashboard.
  - `maintenance_details.php`, `maintenance_details_update.php`, `maintenance_details_delete.php`: Manage maintenance details.
  - `staff_details.php`, `staff_details_update.php`, `staff_details_delete.php`: Manage staff details.
  - `vendor_details.php`, `vendor_details_update.php`, `vendor_details_delete.php`: Manage vendor details.
  - `visitors_details.php`, `visitor_details_update.php`, `visitor_details_delete.php`: Manage visitor details.
  - `styles/`: Contains CSS files for supervisor pages.

- **DB.sql**: Contains the database schema and initial data.

## Database Details
The database schema includes the following tables:

- **building**: Stores building details.
- **flat**: Stores flat details.
- **resident**: Stores resident details.
- **staff**: Stores staff details.
- **vendor**: Stores vendor details.
- **visitor**: Stores visitor details.
- **maintenance**: Stores maintenance details.
- **login_details**: Stores login credentials.

Additionally, views such as `all_building_details`, `all_resident_details`, and `all_supervisors` are created for easier data access.

## Configuration
The database connection is configured in `config/db_connect.php`:
```php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "society_security";
```
Ensure that the database `society_security` is created and the schema from `DB.sql` is imported.

## How to Run
1. Place the project folder in the `htdocs` directory of XAMPP.
2. Start the Apache and MySQL servers from the XAMPP control panel.
3. Import the `DB.sql` file into your MySQL database.
4. Access the application in your browser at `http://localhost/DBMS_project`.

## Features
- Role-based dashboards for Admin, Supervisor, and Resident.
- Manage buildings, flats, residents, staff, vendors, and visitors.
- View and update maintenance details.
- Secure login and registration system.

## Styles
Each module has its own set of CSS files for styling, located in the respective `styles/` directories.

## Example Logins
Here are some example logins for testing the application:

- **Admin**:
  - Username: `kittu`
  - Password: `123`

- **Supervisor**:
  - Username: `dev`
  - Password: `123`

- **Resident**:
  - Username: `pramodh123`
  - Password: `123`