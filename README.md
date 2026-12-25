# HomeRent

A rental website for Dhaka. Renters search for a home, book a visit and apply. Owners list homes and choose their tenants. An admin keeps the site in order.

Built with plain PHP, MariaDB, CSS and JavaScript. No framework and nothing to compile.

## What it does

**Renters**
- Search by area, rent, bedrooms, bathrooms and furnishing. Results change while you type.
- Look through several photos of a home at full size, and save the ones you like.
- Ask for a visit on a day and time, and cancel it if plans change.
- Apply with a note, see the owner's answer, and chat with the owner.
- Review a home after renting it.

**Owners**
- List a home with up to 8 photos, choose the cover, and set the date it is free from.
- Confirm or decline visits, compare applications, and approve one.
- See homes rented and rent per month, and rate tenants.

**Admin**
- Hide or show homes, suspend or restore people, and remove reviews.
- Read contact messages, and make a one-time link for someone who forgot their password.

**Security**
- Passwords are hashed, every form carries a token, and every query is a prepared statement.
- After several wrong passwords an account's login pauses for a while.
- Uploaded files are checked to be real photos before they are kept.

## Run it on your computer

1. Install [XAMPP](https://www.apachefriends.org/) and start Apache and MySQL.
2. Put this folder in `htdocs`, for example `C:/xampp/htdocs/homerent`.
3. Open http://localhost/phpmyadmin, choose **Import**, and import `homerent_db.sql`.
   If you already have an older HomeRent database, import `upgrade.sql` instead. It keeps your data.
4. Open http://localhost/homerent

The connection settings are in `config/db.php` and already match a new XAMPP installation.

## Demo accounts

| Role | Email | Password |
| --- | --- | --- |
| Renter | renter@demo.com | password123 |
| Owner | owner@demo.com | password123 |
| Admin | admin@demo.com | password123 |

Every home, person and review in the database is a sample. Delete these accounts or change their passwords before you put the site online.

## Where things are

| Folder or file | What is in it |
| --- | --- |
| `includes/layout.php` | The top bar, footer and page frame |
| `includes/functions.php` | Search, photos, cards and other shared code |
| `public/css/style.css`, `public/js/site.js` | All styling and interaction |
| `admin/` | The admin area |
| `uploads/` | Photos that owners add |

## Not included

- The site sends no email. Password links are made by the admin and passed on by hand.
- No online payment. Rent is paid to the owner directly.

Photos are from [Unsplash](https://unsplash.com). Designed and built by [Ashfaq Rahman Khan Araf](https://ashfaqaraf.github.io).
