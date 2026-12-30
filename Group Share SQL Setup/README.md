# Group database setup

For a fresh installation, start MySQL in XAMPP and open phpMyAdmin. Import these files in order:

1. `01_schema.sql` creates the database, tables, constraints, and email registry.
2. `02_users.sql` loads 500 students, the demo admin, and 30 referee records.
3. `03_other_data.sql` loads sports, referee qualifications, teams, rosters, tournaments, matches, results, and assignments. It also adds three ongoing demo leagues relative to the import date when their sample teams are available.

The demo admin is `ADMIN01` and student IDs run from `00001` to `00500`. The password for these demo accounts is `12345678`. Referees do not log in.

These files are intended for a fresh database. Importing the schema over an existing database does not reset it. Back up an existing database before replacing it.
