# University Sports Tournament Management System

This project uses PHP, MariaDB/MySQL, and simple HTML/CSS. Team creation and roster management are department-only: a student captain creates a team for their department and can add other students from that same department.

## Start the project

1. Start Apache and MySQL in XAMPP.
2. For a fresh database, import `database/schema.sql` through phpMyAdmin. The schema creates missing tables; it does not update an existing table structure. If your current database has old department or team-type values, use a fresh database before loading the demo data.
3. Import `database/demo_data.sql` for the complete sample dataset: five team sports, 500 students, referees, five tournaments with six department teams each, full rosters, match results, and referee assignments.
4. Copy this folder into XAMPP's `htdocs`, for example as `sports_app`.
5. Open `http://localhost/sports_app/` and sign in with the demo admin below.

Demo admin: `ADMIN01` / `12345678`.

Student IDs are `00001` through `00500`; every sample student password is `12345678`. New sign-ups use CSE, EEE, BBS, or ARCH and require an `@g.bracu.ac.bd` email. The sample email addresses are fictional.

`DBconnect.php` uses the common XAMPP defaults: host `localhost`, user `root`, no password, database `university_sports`. Change that file if your local settings differ.

## Tournament entry requests

A captain opens Teams and chooses Request tournament entry. The list shows matching tournaments whose deadlines have not passed. The admin opens Entries and approves or rejects the request. Captains can see the result under My requests. Only approved teams appear in match scheduling and standings. The deadline controls new requests. Admins can review requests until the tournament ends.

For an existing database, import `database/upgrade_registration_requests.sql` once if you have not already added request statuses. Then import `database/remove_tournament_status.sql` once if your tournaments table still has a status column. Fresh installations already use the updated schema.



| Work | Pages | Database tables |
|---|---|---|
| Student registration and login | `register.php`, `index.php` | `users`, `students` |
| Admin setup and login | `setup_admin.php`, `index.php` | `users`, `admins` |
| Sports management | `add_sport.php`, `show_sports.php` | `sports` |
| Tournament management | `add_tournament.php`, `show_tournaments.php` | `tournaments`, `sports`, `admins` |
| Department-only team creation | `add_team.php`, `insert_team.php` | `teams`, `department_teams`, `team_members`, `students` |
| Team rosters and captain controls | `add_team_member.php`, `insert_team_member.php`, `show_teams.php`, `manage_team_member.php` | `team_members`, `teams`, `department_teams` |
| Tournament requests and approval | `register_tournament_teams.php`, `insert_tournament_team.php`, `show_tournament_teams.php`, `review_tournament_request.php` | `tournament_teams`, `teams`, `tournaments` |
| Match schedules and results | `schedule_match.php`, `record_result.php`, `update_match_result.php` | `matches`, `match_participants` |
| Referee qualifications and assignments | `referees.php`, `qualify_referee.php`, `assign_referee.php` | `referees`, `referee_sports`, `match_referees` |
| Standings | `standings.php` | `matches`, `match_participants`, `tournament_teams` |

The demo data uses department teams only and team sports only. The team member picker excludes active members. Captains can remove a player or transfer captaincy to an active player; the previous captain becomes a player. Removed players can be added again later. The database key prevents duplicate membership.

## Input checks

Forms show field errors as you type or change values. Student IDs must be five digits and unused, email must use `@g.bracu.ac.bd` and be unused, departments are limited to CSE, EEE, BBS, or ARCH, and new students must be at least 16. The registration deadline must be after today in Bangladesh time. Start and end must be after the deadline, end must be on or after start, and tournaments for the same sport cannot overlap.

## Matches and venues

Admins open Matches, select a tournament, and switch between Upcoming and Done. Students see tournaments where their active team is registered. Done shows scores and each team's result. Draws appear as DRAW.

New matches use Multi Purpose Hall, Annex Ground, or Main Ground. Existing venue names remain as saved.

For an existing database, import `database/unique_emails.sql` once before using the updated project. It creates a shared list of emails for users and referees. If existing emails overlap, resolve the duplicates before importing.
"# UniversitySports-DBMS" 
