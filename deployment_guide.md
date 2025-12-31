# Deploying to InfinityFree: A Step-by-Step Guide

This guide will walk you through deploying your PHP application to InfinityFree. Please follow these steps carefully.

## Step 1: Sign up for InfinityFree

1.  Go to the InfinityFree website: [https://www.infinityfree.com/](https://www.infinityfree.com/)
2.  Sign up for a new account. You will need to verify your email address.

## Step 2: Create a Hosting Account

1.  Once you have registered and logged in, you will be redirected to your accounts page.
2.  Click on "**Create a New Hosting Account**".
3.  Choose a subdomain for your website or use your own domain if you have one. For a free subdomain, you can choose from options like `.rf.gd`, `.great-site.net`, etc.
4.  Enter a label for your account and a password.
5.  Click "**Create Account**".

## Step 3: Get your FTP and Database Credentials

After your hosting account is created, you will need to find the following information in your control panel (cPanel).

### FTP Credentials

In your InfinityFree account dashboard, click on the hosting account you just created. You will find your FTP details under the "**FTP Details**" section. I will need the following information:

*   **FTP Hostname:** (e.g., `ftpupload.net`)
*   **FTP Username:** (e.g., `if0_12345678`)
*   **FTP Password:** (The password you chose when creating the hosting account)

### MySQL Database Credentials

1.  From your hosting account's main page, click on the "**Control Panel**" button.
2.  In the Control Panel, find the "**MySQL Databases**" icon under the "Databases" section.
3.  Create a new database by entering a name for your database (e.g., `birthday`) and clicking "**Create Database**".
4.  Once the database is created, InfinityFree will generate a database name, username, and password.

I will need the following information:

*   **MySQL Host:** (You can find this in the "MySQL Databases" section or often it is something like `sql123.infinityfree.com`)
*   **MySQL Database:** (e.g., `if0_12345678_birthday`)
*   **MySQL Username:** (e.g., `if0_12345678`)
*   **MySQL Password:** (You can find this in the client area)

## Step 4: Provide Credentials to Me

Once you have all the credentials listed above, please provide them to me in the chat.

**DO NOT share your InfinityFree account password.** I only need the FTP password and the MySQL password.

After you provide the credentials, I will update your application's configuration files and prepare to upload them to the server.
