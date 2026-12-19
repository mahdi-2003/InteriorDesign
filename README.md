# Modern Living Interiors

**Student:** Mushfiqur Rahman

## Project Description

Modern Living Interiors is a PHP website that allows customers to request interior design consultations. Customers can enter their contact information, room type, preferred design style, budget, and project description.

## Technologies Used

- HTML
- CSS
- PHP
- MariaDB (MySQL-compatible database)
- PDO

## Setup Instructions

1. Install PHP and MySQL or MariaDB.
2. Start the database server on port 3306.
3. Import the database.sql file using an administrator account.
4. Create a database user named design_user with a private password.
5. Grant INSERT permission on interior_design.consultations to design_user.
6. Set the DB_PASSWORD environment variable to the password created in step 4.
7. Open Terminal inside the project folder.
8. Run `php -S 127.0.0.1:8000` from the same Terminal session.
9. Open http://127.0.0.1:8000 in a web browser.

## How the Website Works

The customer fills out the consultation form and clicks the submit button. PHP receives the information using the POST method, validates the information, and inserts it into the consultations table. A confirmation message appears after the information is successfully saved.

## Security Features

- Prepared statements to prevent SQL injection.
- Required fields and server-side input validation.
- CSRF protection using a session token.
- Password-protected database account with limited permissions.
- Database password stored outside the source code.

## Unique Features

- Customized interior design consultation form.
- Multiple room types and design styles.
- Customer budget selection.
- Automatic submission ID and timestamp.
- Responsive website design.
- Successful submission confirmation.

## Testing

The website was tested by submitting a sample consultation request. The submitted information was verified in the database using a SELECT statement.

## Conclusion

This project demonstrates how PHP can connect to a database, process customer information, and securely store form submissions.
