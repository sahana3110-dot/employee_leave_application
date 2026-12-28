# Employee Leave Application System

## Run with XAMPP
1. Copy the `employee_leave` folder to `C:\xampp\htdocs\`.
2. Start Apache and MySQL.
3. Open http://localhost/phpmyadmin > Import > `database/employee_leave_db.sql` (this creates the database).
4. Open http://localhost/employee_leave/
Admin login: `admin` / `Admin@123`

## Upload to GitHub
Create an empty repository, then in the project folder:

    git init
    git add .
    git commit -m "Leave application system"
    git branch -M main
    git remote add origin https://github.com/YOUR_NAME/employee-leave.git
    git push -u origin main

Never push real employee uploads or live database passwords. GitHub Pages cannot run PHP.

## Host it (a PHP + MySQL host such as InfinityFree; check current terms)
1. Create an account and a website.
2. In the control panel create a MySQL database. Note the host, username, password and database name.
3. Open its phpMyAdmin, select that database, and import the SQL file after deleting the `CREATE DATABASE` and `USE` lines.
4. Put the four live values in `db_connect.php`.
5. Upload the contents of `employee_leave` (including `uploads/.htaccess`) into `htdocs` with the file manager or FTP.
6. Turn on HTTPS and change the default admin password.

To make a new password hash, run this once in a temporary PHP file, paste the result into `admin.password`, then delete the file:

    <?php echo password_hash('YourNewPassword', PASSWORD_DEFAULT);

## Testing checklist (local, then hosted)
- [ ] Empty form shows errors
- [ ] Bad email and phone are rejected
- [ ] End date before start date is rejected
- [ ] Days are counted correctly (same day = 1)
- [ ] "Other" department shows an extra field
- [ ] Reset clears the form
- [ ] A .exe file and a file over 2 MB are rejected
- [ ] A valid PDF/JPG/PNG appears in `uploads`
- [ ] Checkbox choices are saved in MySQL
- [ ] Success message, unique ID and all details are shown
- [ ] My applications shows status for the right Employee ID + email
- [ ] Admin pages redirect to login when logged out
- [ ] Wrong password is refused
- [ ] Dashboard counts, search and both filters work
- [ ] View, download, approve and reject work
- [ ] Opening a file in `uploads/` directly is blocked
- [ ] Layout works on a phone-sized screen
