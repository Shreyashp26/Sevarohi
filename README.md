# SevaRohi

A web-based emergency ambulance booking service (2023 student project). Patients register, book an ambulance and see their booking history; drivers register, see open requests and mark a trip as finished. The site also lists hospitals, diagnostic centres and nursing homes.

**Stack:** PHP, MySQL (MariaDB), HTML/CSS/JavaScript, Bootstrap.

## Run it locally

1. Install PHP (with the `mysqli` extension) and MySQL/MariaDB, or XAMPP.
2. Create the database and load the schema and public hospital data:

   ```bash
   mysql -u root -e "CREATE DATABASE ambulance"
   mysql -u root ambulance < ambulance.sql
   ```

3. Check the connection settings in `dbConnection.php` (default: `root` with no password on `localhost`, database `ambulance`). Use a real password outside your own machine.
4. Start the site: `php -S localhost:8000`, then open <http://localhost:8000/ambulance_home.php>.

## Security notes

- All database queries use prepared statements, and passwords are stored with `password_hash`. Accounts created before this change had plain-text passwords; they are upgraded to hashes the first time the user logs in.
- The sample user and booking rows were removed from `ambulance.sql` because they contained real personal data. They still exist in the repository's git history.

## Known limitations

- The schema was exported without `AUTO_INCREMENT` on `uid` and `driver_id`, so sign-up only works when MySQL is not in strict mode (the XAMPP default).
- `umobile` is an `INT` column, which cannot hold most 10-digit mobile numbers (the maximum is 2,147,483,647). It should be `VARCHAR(10)`, like `dmobile`.
- There are no CSRF tokens, and a driver and a patient share some session keys. This is a student prototype, not production software.
