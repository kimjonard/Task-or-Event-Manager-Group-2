
=================================================
          EVENT MANAGEMENT SYSTEM
               LABORATORY 1
=================================================

PROJECT TITLE:
Event Management System

SELECTED APPLICATION DOMAIN:
Task or Event Manager

PROJECT DESCRIPTION:
The Event Management System is a database-driven
web application developed using PHP, MySQL,
HTML5, and CSS3.

The application allows users to add new event
records and view saved events from the database.

SYSTEM FEATURES:
1. Add new event records.
2. Validate required event information.
3. Validate date, time, and email formats.
4. Save event information using PDO prepared statements.
5. Display all saved events in a responsive table.
6. Display success and error messages.
7. Handle an empty database.
8. Escape displayed user input.

TECHNOLOGIES:
- PHP
- MySQL
- PDO
- HTML5
- CSS3
- XAMPP

DATABASE INFORMATION:
Database Name: event_manager_db
Table Name: events

DATABASE FIELDS:
- id
- event_title
- description
- event_date
- start_time
- location
- organizer_email
- status
- created_at

INSTALLATION INSTRUCTIONS:

1. Install and open XAMPP.

2. Start Apache and MySQL.

3. Copy the event_manager folder into:
   C:\xampp\htdocs\

4. Open phpMyAdmin:
   http://localhost/phpmyadmin

5. Import the SQL file:
   database/project.sql

6. Check the database connection settings
   in db.php.

7. Open the application in your browser:
   http://localhost/event_manager/

HOW TO USE:

1. Open the Event Management System.
2. View the saved event records.
3. Click Add New Event.
4. Fill out all required fields.
5. Click Save Event.
6. The application validates and saves
   the event information.
7. View the newly saved event in the
   events list.

SCOPE:
This laboratory project implements only
CREATE and READ operations.

UPDATE and DELETE operations are not
included in Laboratory 1.

=================================================
END OF DOCUMENTATION
=================================================
