# FTP Upload Guide for InfinityFree

This guide will walk you through uploading your project files to your InfinityFree hosting account using FileZilla, a free FTP client.

## Step 1: Download and Install FileZilla

1.  Download FileZilla Client from the official website: [https://filezilla-project.org/](https://filezilla-project.org/)
2.  Install it on your computer.

## Step 2: Connect to Your InfinityFree Account

1.  Open FileZilla.
2.  At the top of the window, you will see a "Quickconnect" bar.
3.  Enter the following credentials:
    *   **Host:** `ftpupload.net`
    *   **Username:** `if0_40797363`
    *   **Password:** `FGTAB3w5QtzBR6`
    *   **Port:** `21`
4.  Click "**Quickconnect**".
5.  If you see a warning about an unknown certificate, you can click "OK" to proceed.

## Step 3: Upload Your Project Files

Once connected, you will see your local files on the left and the remote server files on the right.

1.  On the right side (remote server), you should see a folder named `htdocs`. **This is your web root directory. All your files must be uploaded here.**
2.  Double-click on the `htdocs` folder to open it.
3.  On the left side (local files), navigate to your project directory: `c:\xampp\htdocs\birthday_celebration`.
4.  Select all the files in your project directory **except for the `.gemini` folder and the `deployment_guide.md`, `ftp_guide.md` files**.
    *   `aneth.html`
    *   `api.php`
    *   `config.php`
    *   `database.php`
    *   `index.php`
    *   `README.md`
    *   `setup_database.sql`
    *   `test_db.php`
5.  Right-click on the selected files and choose "**Upload**".

FileZilla will now upload your files to the `htdocs` directory on the InfinityFree server.

## Step 4: Verify Your Files

After the upload is complete, you should see your files listed in the `htdocs` directory on the right side of FileZilla.

Your website should now be live with the uploaded files. The next step is to import your database.
