HomeRent - A Comprehensive Home Rental Management System
HomeRent is a full-featured, dynamic web application designed to simplify the property rental process in Dhaka, Bangladesh. It serves as a three-sided platform connecting renters, property owners, and a site administrator, each with a dedicated portal and specialized tools.

Key Features 🚀
The platform is packed with features to ensure a seamless and secure rental experience for all users.

For Renters
Advanced Property Search: Filter listings by location, price, bedrooms, and bathrooms.

Detailed Property Pages: View high-resolution images, descriptions, amenities, and owner details.

Secure Application System: Submit rental applications directly to owners.

Personalized Dashboard: Track application statuses and view saved favorite properties.

Messaging System: Communicate directly and securely with property owners.

Review System: Leave star ratings and written reviews for properties after a tenancy.

For Property Owners
Dynamic Dashboard: Get at-a-glance stats on total properties and pending applications.

Full CRUD Functionality: Easily Create, Read, Update, and Delete property listings.

Image Uploads: Add high-quality images for each property.

Application Management: View and manage incoming rental applications.

Renter Rating System: Rate renters after a tenancy to help build a trustworthy community.

For Administrators
Secure Admin Panel: A separate, secure portal to manage the entire platform.

User Management: View a list of all registered renters and owners.

Listing Moderation: Oversee and manage all property listings on the site.

Dashboard Analytics: View high-level statistics like total users and total properties.

Technology Stack 💻
Backend: PHP

Database: MySQL

Frontend: HTML5, CSS3, JavaScript

Framework/Libraries: Bootstrap 5 for responsive design.

Server Environment: Apache (via XAMPP for local development)

Setup and Installation 🛠️
Follow these steps to get the project running on your local machine.

Prerequisites
You must have a local server environment installed. XAMPP is highly recommended as it includes Apache, PHP, and MySQL.

1. Place Project Files
Download or clone this repository.

Place the entire homerent project folder inside the htdocs directory of your XAMPP installation. (e.g., C:/xampp/htdocs/homerent)

2. Start Servers
Open the XAMPP Control Panel.

Start the Apache and MySQL modules.

3. Create the Database
Open your web browser and navigate to http://localhost/phpmyadmin/.

Go to the Import tab.

Click "Choose File" and select the homerent_db.sql file included in this project. It creates the homerent_db database for you.

(Already have an older homerent_db? Import upgrade.sql instead.)

Click "Go" to import the tables and sample data.

4. Configure the Connection
The database connection settings are located in config/db.php. The default settings are configured for a standard XAMPP installation (user: root, no password). You should not need to change anything if you are using XAMPP.

5. Run the Application
You're all set! Open your web browser and navigate to:
http://localhost/homerent/

Demo Accounts 🔑
You can use the following pre-built accounts to test the different user roles:

Owner Account:

Email: owner@demo.com

Password: password123

Admin Account:

Email: admin@demo.com

Password: password123

The admin panel is at http://localhost/homerent/admin/.

Renter Account:

Email: renter@demo.com

Password: password123

These accounts are for local use. Delete them, or change their passwords, before putting the site online.

Future Improvements ✨
Email Notifications: Integrate a mail library to send automated emails for new messages and application status changes.

Real NID Verification: Replace the simulated NID function with a real third-party API.

Payment Gateway Integration: Allow renters to pay rent securely through the platform.

Advanced Search: Add a map-based search feature.
