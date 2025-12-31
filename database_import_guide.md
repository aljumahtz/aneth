# Database Import Guide for InfinityFree

This guide will show you how to import your database structure and data into your InfinityFree MySQL database using phpMyAdmin.

## Step 1: Access phpMyAdmin

1.  Log in to your InfinityFree account.
2.  Go to your hosting account's control panel (cPanel).
3.  Under the "Databases" section, click on "**phpMyAdmin**".

## Step 2: Select Your Database

1.  A new tab will open with the phpMyAdmin interface.
2.  On the left-hand side, you will see a list of databases. Click on your database name: `if0_40797363_juma_db`.

## Step 3: Import Your SQL File

1.  After selecting your database, click on the "**Import**" tab at the top of the page.
2.  On the import page, under "File to import", click on the "**Choose File**" or "**Browse**" button.
3.  Select the `setup_database.sql` file from your local project directory: `c:\xampp\htdocs\birthday_celebration\setup_database.sql`.
4.  Make sure the character set is set to `utf8`.
5.  Scroll down and click the "**Go**" button.

phpMyAdmin will now execute the SQL commands in your `setup_database.sql` file, creating the `wishes` table in your database.

## Step 4: Verify the Import

1.  After the import is complete, you should see a success message.
2.  Click on the "**Structure**" tab to see the tables in your database. You should see the `wishes` table listed.

Your database is now set up. Your application should be fully functional. You can visit your InfinityFree subdomain to see your live website.
