-- Sports, qualifications, teams, rosters, tournaments, matches and results.
-- Import after 01_schema.sql and 02_users.sql.
USE university_sports;
START TRANSACTION;

INSERT IGNORE INTO sports (sport_name, sport_type, minimum_players, maximum_players, is_active) VALUES
('Football','Team',7,15,1),('Basketball','Team',5,12,1),('Volleyball','Team',6,12,1),('Tennis','Team',1,2,1),('Badminton','Team',1,2,1);

-- Six referees are qualified for each sport.
INSERT IGNORE INTO referee_sports (referee_id, sport_id)
SELECT r.referee_id, s.sport_id FROM referees r CROSS JOIN sports s
WHERE (CAST(SUBSTRING(r.email, 8, 3) AS UNSIGNED) BETWEEN 1 AND 6 AND s.sport_name = 'Football')
   OR (CAST(SUBSTRING(r.email, 8, 3) AS UNSIGNED) BETWEEN 7 AND 12 AND s.sport_name = 'Basketball')
   OR (CAST(SUBSTRING(r.email, 8, 3) AS UNSIGNED) BETWEEN 13 AND 18 AND s.sport_name = 'Volleyball')
   OR (CAST(SUBSTRING(r.email, 8, 3) AS UNSIGNED) BETWEEN 19 AND 24 AND s.sport_name = 'Tennis')
   OR (CAST(SUBSTRING(r.email, 8, 3) AS UNSIGNED) BETWEEN 25 AND 30 AND s.sport_name = 'Badminton');


-- Six department teams per tournament. Each roster meets its sport minimum.
SET @admin_login_id := (SELECT login_id FROM admins ORDER BY login_id LIMIT 1);

INSERT INTO tournaments (name,sport_id,start_date,end_date,registration_deadline,maximum_teams,admin_login_id)
SELECT 'BRAC Football Cup 2026',sport_id,'2026-01-01','2026-01-10','2025-12-20',6,@admin_login_id FROM sports WHERE sport_name='Football' AND @admin_login_id IS NOT NULL AND NOT EXISTS (SELECT 1 FROM tournaments WHERE name='BRAC Football Cup 2026');
INSERT INTO tournaments (name,sport_id,start_date,end_date,registration_deadline,maximum_teams,admin_login_id)
SELECT 'BRAC Basketball Cup 2026',sport_id,'2026-02-01','2026-02-10','2026-01-20',6,@admin_login_id FROM sports WHERE sport_name='Basketball' AND @admin_login_id IS NOT NULL AND NOT EXISTS (SELECT 1 FROM tournaments WHERE name='BRAC Basketball Cup 2026');
INSERT INTO tournaments (name,sport_id,start_date,end_date,registration_deadline,maximum_teams,admin_login_id)
SELECT 'BRAC Volleyball Cup 2026',sport_id,'2026-03-01','2026-03-08','2026-02-20',6,@admin_login_id FROM sports WHERE sport_name='Volleyball' AND @admin_login_id IS NOT NULL AND NOT EXISTS (SELECT 1 FROM tournaments WHERE name='BRAC Volleyball Cup 2026');
INSERT INTO tournaments (name,sport_id,start_date,end_date,registration_deadline,maximum_teams,admin_login_id)
SELECT 'BRAC Tennis Cup 2026',sport_id,'2026-04-01','2026-04-05','2026-03-20',6,@admin_login_id FROM sports WHERE sport_name='Tennis' AND @admin_login_id IS NOT NULL AND NOT EXISTS (SELECT 1 FROM tournaments WHERE name='BRAC Tennis Cup 2026');
INSERT INTO tournaments (name,sport_id,start_date,end_date,registration_deadline,maximum_teams,admin_login_id)
SELECT 'BRAC Badminton Cup 2026',sport_id,'2026-05-01','2026-05-05','2026-04-20',6,@admin_login_id FROM sports WHERE sport_name='Badminton' AND @admin_login_id IS NOT NULL AND NOT EXISTS (SELECT 1 FROM tournaments WHERE name='BRAC Badminton Cup 2026');

INSERT INTO teams (team_name,team_type,sport_id,created_by,status) SELECT x.team_name,'Department',s.sport_id,x.captain_id,'Active' FROM (
 SELECT 'CSE Falcons' team_name,'Football' sport_name,'00001' captain_id
 UNION ALL SELECT 'EEE Eagles' team_name,'Football' sport_name,'00002' captain_id
 UNION ALL SELECT 'BBS Tigers' team_name,'Football' sport_name,'00003' captain_id
 UNION ALL SELECT 'ARCH Strikers' team_name,'Football' sport_name,'00004' captain_id
 UNION ALL SELECT 'CSE United' team_name,'Football' sport_name,'00005' captain_id
 UNION ALL SELECT 'EEE Lions' team_name,'Football' sport_name,'00006' captain_id
 UNION ALL SELECT 'CSE Dunkers' team_name,'Basketball' sport_name,'00007' captain_id
 UNION ALL SELECT 'EEE Hoopers' team_name,'Basketball' sport_name,'00008' captain_id
 UNION ALL SELECT 'BBS Ballers' team_name,'Basketball' sport_name,'00009' captain_id
 UNION ALL SELECT 'ARCH Giants' team_name,'Basketball' sport_name,'00010' captain_id
 UNION ALL SELECT 'CSE Flyers' team_name,'Basketball' sport_name,'00011' captain_id
 UNION ALL SELECT 'EEE Rockets' team_name,'Basketball' sport_name,'00012' captain_id
 UNION ALL SELECT 'CSE Spikers' team_name,'Volleyball' sport_name,'00013' captain_id
 UNION ALL SELECT 'EEE Aces' team_name,'Volleyball' sport_name,'00014' captain_id
 UNION ALL SELECT 'BBS Setters' team_name,'Volleyball' sport_name,'00015' captain_id
 UNION ALL SELECT 'ARCH Blockers' team_name,'Volleyball' sport_name,'00016' captain_id
 UNION ALL SELECT 'CSE Smash' team_name,'Volleyball' sport_name,'00017' captain_id
 UNION ALL SELECT 'EEE Nets' team_name,'Volleyball' sport_name,'00018' captain_id
 UNION ALL SELECT 'CSE Aces' team_name,'Tennis' sport_name,'00019' captain_id
 UNION ALL SELECT 'EEE Baseliners' team_name,'Tennis' sport_name,'00020' captain_id
 UNION ALL SELECT 'BBS Servers' team_name,'Tennis' sport_name,'00021' captain_id
 UNION ALL SELECT 'ARCH Rally' team_name,'Tennis' sport_name,'00022' captain_id
 UNION ALL SELECT 'CSE Court Kings' team_name,'Tennis' sport_name,'00023' captain_id
 UNION ALL SELECT 'EEE Net Masters' team_name,'Tennis' sport_name,'00024' captain_id
 UNION ALL SELECT 'CSE Shuttlers' team_name,'Badminton' sport_name,'00025' captain_id
 UNION ALL SELECT 'EEE Smashers' team_name,'Badminton' sport_name,'00026' captain_id
 UNION ALL SELECT 'BBS Racquets' team_name,'Badminton' sport_name,'00027' captain_id
 UNION ALL SELECT 'ARCH Birdies' team_name,'Badminton' sport_name,'00028' captain_id
 UNION ALL SELECT 'CSE Clears' team_name,'Badminton' sport_name,'00029' captain_id
 UNION ALL SELECT 'EEE Drop Shots' team_name,'Badminton' sport_name,'00030' captain_id
) x JOIN sports s ON s.sport_name=x.sport_name WHERE NOT EXISTS (SELECT 1 FROM teams t WHERE t.team_name=x.team_name AND t.sport_id=s.sport_id);

INSERT IGNORE INTO department_teams (team_id,department) SELECT t.team_id,x.department FROM (
 SELECT 'CSE Falcons' team_name,'CSE' department
 UNION ALL SELECT 'EEE Eagles' team_name,'EEE' department
 UNION ALL SELECT 'BBS Tigers' team_name,'BBS' department
 UNION ALL SELECT 'ARCH Strikers' team_name,'ARCH' department
 UNION ALL SELECT 'CSE United' team_name,'CSE' department
 UNION ALL SELECT 'EEE Lions' team_name,'EEE' department
 UNION ALL SELECT 'CSE Dunkers' team_name,'CSE' department
 UNION ALL SELECT 'EEE Hoopers' team_name,'EEE' department
 UNION ALL SELECT 'BBS Ballers' team_name,'BBS' department
 UNION ALL SELECT 'ARCH Giants' team_name,'ARCH' department
 UNION ALL SELECT 'CSE Flyers' team_name,'CSE' department
 UNION ALL SELECT 'EEE Rockets' team_name,'EEE' department
 UNION ALL SELECT 'CSE Spikers' team_name,'CSE' department
 UNION ALL SELECT 'EEE Aces' team_name,'EEE' department
 UNION ALL SELECT 'BBS Setters' team_name,'BBS' department
 UNION ALL SELECT 'ARCH Blockers' team_name,'ARCH' department
 UNION ALL SELECT 'CSE Smash' team_name,'CSE' department
 UNION ALL SELECT 'EEE Nets' team_name,'EEE' department
 UNION ALL SELECT 'CSE Aces' team_name,'CSE' department
 UNION ALL SELECT 'EEE Baseliners' team_name,'EEE' department
 UNION ALL SELECT 'BBS Servers' team_name,'BBS' department
 UNION ALL SELECT 'ARCH Rally' team_name,'ARCH' department
 UNION ALL SELECT 'CSE Court Kings' team_name,'CSE' department
 UNION ALL SELECT 'EEE Net Masters' team_name,'EEE' department
 UNION ALL SELECT 'CSE Shuttlers' team_name,'CSE' department
 UNION ALL SELECT 'EEE Smashers' team_name,'EEE' department
 UNION ALL SELECT 'BBS Racquets' team_name,'BBS' department
 UNION ALL SELECT 'ARCH Birdies' team_name,'ARCH' department
 UNION ALL SELECT 'CSE Clears' team_name,'CSE' department
 UNION ALL SELECT 'EEE Drop Shots' team_name,'EEE' department
) x JOIN teams t ON t.team_name=x.team_name;

-- Captain is created_by; all members are from the team department.
INSERT IGNORE INTO team_members (student_login_id,team_id,join_date,member_role,status) SELECT x.student_id,t.team_id,'2026-01-10',x.member_role,'Active' FROM (
 SELECT 'CSE Falcons' team_name,'00001' student_id,'Captain' member_role
 UNION ALL SELECT 'CSE Falcons' team_name,'00041' student_id,'Player' member_role
 UNION ALL SELECT 'CSE Falcons' team_name,'00045' student_id,'Player' member_role
 UNION ALL SELECT 'CSE Falcons' team_name,'00049' student_id,'Player' member_role
 UNION ALL SELECT 'CSE Falcons' team_name,'00053' student_id,'Player' member_role
 UNION ALL SELECT 'CSE Falcons' team_name,'00057' student_id,'Player' member_role
 UNION ALL SELECT 'CSE Falcons' team_name,'00061' student_id,'Player' member_role
 UNION ALL SELECT 'EEE Eagles' team_name,'00002' student_id,'Captain' member_role
 UNION ALL SELECT 'EEE Eagles' team_name,'00042' student_id,'Player' member_role
 UNION ALL SELECT 'EEE Eagles' team_name,'00046' student_id,'Player' member_role
 UNION ALL SELECT 'EEE Eagles' team_name,'00050' student_id,'Player' member_role
 UNION ALL SELECT 'EEE Eagles' team_name,'00054' student_id,'Player' member_role
 UNION ALL SELECT 'EEE Eagles' team_name,'00058' student_id,'Player' member_role
 UNION ALL SELECT 'EEE Eagles' team_name,'00062' student_id,'Player' member_role
 UNION ALL SELECT 'BBS Tigers' team_name,'00003' student_id,'Captain' member_role
 UNION ALL SELECT 'BBS Tigers' team_name,'00043' student_id,'Player' member_role
 UNION ALL SELECT 'BBS Tigers' team_name,'00047' student_id,'Player' member_role
 UNION ALL SELECT 'BBS Tigers' team_name,'00051' student_id,'Player' member_role
 UNION ALL SELECT 'BBS Tigers' team_name,'00055' student_id,'Player' member_role
 UNION ALL SELECT 'BBS Tigers' team_name,'00059' student_id,'Player' member_role
 UNION ALL SELECT 'BBS Tigers' team_name,'00063' student_id,'Player' member_role
 UNION ALL SELECT 'ARCH Strikers' team_name,'00004' student_id,'Captain' member_role
 UNION ALL SELECT 'ARCH Strikers' team_name,'00044' student_id,'Player' member_role
 UNION ALL SELECT 'ARCH Strikers' team_name,'00048' student_id,'Player' member_role
 UNION ALL SELECT 'ARCH Strikers' team_name,'00052' student_id,'Player' member_role
 UNION ALL SELECT 'ARCH Strikers' team_name,'00056' student_id,'Player' member_role
 UNION ALL SELECT 'ARCH Strikers' team_name,'00060' student_id,'Player' member_role
 UNION ALL SELECT 'ARCH Strikers' team_name,'00064' student_id,'Player' member_role
 UNION ALL SELECT 'CSE United' team_name,'00005' student_id,'Captain' member_role
 UNION ALL SELECT 'CSE United' team_name,'00065' student_id,'Player' member_role
 UNION ALL SELECT 'CSE United' team_name,'00069' student_id,'Player' member_role
 UNION ALL SELECT 'CSE United' team_name,'00073' student_id,'Player' member_role
 UNION ALL SELECT 'CSE United' team_name,'00077' student_id,'Player' member_role
 UNION ALL SELECT 'CSE United' team_name,'00081' student_id,'Player' member_role
 UNION ALL SELECT 'CSE United' team_name,'00085' student_id,'Player' member_role
 UNION ALL SELECT 'EEE Lions' team_name,'00006' student_id,'Captain' member_role
 UNION ALL SELECT 'EEE Lions' team_name,'00066' student_id,'Player' member_role
 UNION ALL SELECT 'EEE Lions' team_name,'00070' student_id,'Player' member_role
 UNION ALL SELECT 'EEE Lions' team_name,'00074' student_id,'Player' member_role
 UNION ALL SELECT 'EEE Lions' team_name,'00078' student_id,'Player' member_role
 UNION ALL SELECT 'EEE Lions' team_name,'00082' student_id,'Player' member_role
 UNION ALL SELECT 'EEE Lions' team_name,'00086' student_id,'Player' member_role
 UNION ALL SELECT 'CSE Dunkers' team_name,'00007' student_id,'Captain' member_role
 UNION ALL SELECT 'CSE Dunkers' team_name,'00089' student_id,'Player' member_role
 UNION ALL SELECT 'CSE Dunkers' team_name,'00093' student_id,'Player' member_role
 UNION ALL SELECT 'CSE Dunkers' team_name,'00097' student_id,'Player' member_role
 UNION ALL SELECT 'CSE Dunkers' team_name,'00101' student_id,'Player' member_role
 UNION ALL SELECT 'EEE Hoopers' team_name,'00008' student_id,'Captain' member_role
 UNION ALL SELECT 'EEE Hoopers' team_name,'00090' student_id,'Player' member_role
 UNION ALL SELECT 'EEE Hoopers' team_name,'00094' student_id,'Player' member_role
 UNION ALL SELECT 'EEE Hoopers' team_name,'00098' student_id,'Player' member_role
 UNION ALL SELECT 'EEE Hoopers' team_name,'00102' student_id,'Player' member_role
 UNION ALL SELECT 'BBS Ballers' team_name,'00009' student_id,'Captain' member_role
 UNION ALL SELECT 'BBS Ballers' team_name,'00067' student_id,'Player' member_role
 UNION ALL SELECT 'BBS Ballers' team_name,'00071' student_id,'Player' member_role
 UNION ALL SELECT 'BBS Ballers' team_name,'00075' student_id,'Player' member_role
 UNION ALL SELECT 'BBS Ballers' team_name,'00079' student_id,'Player' member_role
 UNION ALL SELECT 'ARCH Giants' team_name,'00010' student_id,'Captain' member_role
 UNION ALL SELECT 'ARCH Giants' team_name,'00068' student_id,'Player' member_role
 UNION ALL SELECT 'ARCH Giants' team_name,'00072' student_id,'Player' member_role
 UNION ALL SELECT 'ARCH Giants' team_name,'00076' student_id,'Player' member_role
 UNION ALL SELECT 'ARCH Giants' team_name,'00080' student_id,'Player' member_role
 UNION ALL SELECT 'CSE Flyers' team_name,'00011' student_id,'Captain' member_role
 UNION ALL SELECT 'CSE Flyers' team_name,'00105' student_id,'Player' member_role
 UNION ALL SELECT 'CSE Flyers' team_name,'00109' student_id,'Player' member_role
 UNION ALL SELECT 'CSE Flyers' team_name,'00113' student_id,'Player' member_role
 UNION ALL SELECT 'CSE Flyers' team_name,'00117' student_id,'Player' member_role
 UNION ALL SELECT 'EEE Rockets' team_name,'00012' student_id,'Captain' member_role
 UNION ALL SELECT 'EEE Rockets' team_name,'00106' student_id,'Player' member_role
 UNION ALL SELECT 'EEE Rockets' team_name,'00110' student_id,'Player' member_role
 UNION ALL SELECT 'EEE Rockets' team_name,'00114' student_id,'Player' member_role
 UNION ALL SELECT 'EEE Rockets' team_name,'00118' student_id,'Player' member_role
 UNION ALL SELECT 'CSE Spikers' team_name,'00013' student_id,'Captain' member_role
 UNION ALL SELECT 'CSE Spikers' team_name,'00121' student_id,'Player' member_role
 UNION ALL SELECT 'CSE Spikers' team_name,'00125' student_id,'Player' member_role
 UNION ALL SELECT 'CSE Spikers' team_name,'00129' student_id,'Player' member_role
 UNION ALL SELECT 'CSE Spikers' team_name,'00133' student_id,'Player' member_role
 UNION ALL SELECT 'CSE Spikers' team_name,'00137' student_id,'Player' member_role
 UNION ALL SELECT 'EEE Aces' team_name,'00014' student_id,'Captain' member_role
 UNION ALL SELECT 'EEE Aces' team_name,'00122' student_id,'Player' member_role
 UNION ALL SELECT 'EEE Aces' team_name,'00126' student_id,'Player' member_role
 UNION ALL SELECT 'EEE Aces' team_name,'00130' student_id,'Player' member_role
 UNION ALL SELECT 'EEE Aces' team_name,'00134' student_id,'Player' member_role
 UNION ALL SELECT 'EEE Aces' team_name,'00138' student_id,'Player' member_role
 UNION ALL SELECT 'BBS Setters' team_name,'00015' student_id,'Captain' member_role
 UNION ALL SELECT 'BBS Setters' team_name,'00083' student_id,'Player' member_role
 UNION ALL SELECT 'BBS Setters' team_name,'00087' student_id,'Player' member_role
 UNION ALL SELECT 'BBS Setters' team_name,'00091' student_id,'Player' member_role
 UNION ALL SELECT 'BBS Setters' team_name,'00095' student_id,'Player' member_role
 UNION ALL SELECT 'BBS Setters' team_name,'00099' student_id,'Player' member_role
 UNION ALL SELECT 'ARCH Blockers' team_name,'00016' student_id,'Captain' member_role
 UNION ALL SELECT 'ARCH Blockers' team_name,'00084' student_id,'Player' member_role
 UNION ALL SELECT 'ARCH Blockers' team_name,'00088' student_id,'Player' member_role
 UNION ALL SELECT 'ARCH Blockers' team_name,'00092' student_id,'Player' member_role
 UNION ALL SELECT 'ARCH Blockers' team_name,'00096' student_id,'Player' member_role
 UNION ALL SELECT 'ARCH Blockers' team_name,'00100' student_id,'Player' member_role
 UNION ALL SELECT 'CSE Smash' team_name,'00017' student_id,'Captain' member_role
 UNION ALL SELECT 'CSE Smash' team_name,'00141' student_id,'Player' member_role
 UNION ALL SELECT 'CSE Smash' team_name,'00145' student_id,'Player' member_role
 UNION ALL SELECT 'CSE Smash' team_name,'00149' student_id,'Player' member_role
 UNION ALL SELECT 'CSE Smash' team_name,'00153' student_id,'Player' member_role
 UNION ALL SELECT 'CSE Smash' team_name,'00157' student_id,'Player' member_role
 UNION ALL SELECT 'EEE Nets' team_name,'00018' student_id,'Captain' member_role
 UNION ALL SELECT 'EEE Nets' team_name,'00142' student_id,'Player' member_role
 UNION ALL SELECT 'EEE Nets' team_name,'00146' student_id,'Player' member_role
 UNION ALL SELECT 'EEE Nets' team_name,'00150' student_id,'Player' member_role
 UNION ALL SELECT 'EEE Nets' team_name,'00154' student_id,'Player' member_role
 UNION ALL SELECT 'EEE Nets' team_name,'00158' student_id,'Player' member_role
 UNION ALL SELECT 'CSE Aces' team_name,'00019' student_id,'Captain' member_role
 UNION ALL SELECT 'CSE Aces' team_name,'00161' student_id,'Player' member_role
 UNION ALL SELECT 'EEE Baseliners' team_name,'00020' student_id,'Captain' member_role
 UNION ALL SELECT 'EEE Baseliners' team_name,'00162' student_id,'Player' member_role
 UNION ALL SELECT 'BBS Servers' team_name,'00021' student_id,'Captain' member_role
 UNION ALL SELECT 'BBS Servers' team_name,'00103' student_id,'Player' member_role
 UNION ALL SELECT 'ARCH Rally' team_name,'00022' student_id,'Captain' member_role
 UNION ALL SELECT 'ARCH Rally' team_name,'00104' student_id,'Player' member_role
 UNION ALL SELECT 'CSE Court Kings' team_name,'00023' student_id,'Captain' member_role
 UNION ALL SELECT 'CSE Court Kings' team_name,'00165' student_id,'Player' member_role
 UNION ALL SELECT 'EEE Net Masters' team_name,'00024' student_id,'Captain' member_role
 UNION ALL SELECT 'EEE Net Masters' team_name,'00166' student_id,'Player' member_role
 UNION ALL SELECT 'CSE Shuttlers' team_name,'00025' student_id,'Captain' member_role
 UNION ALL SELECT 'CSE Shuttlers' team_name,'00169' student_id,'Player' member_role
 UNION ALL SELECT 'EEE Smashers' team_name,'00026' student_id,'Captain' member_role
 UNION ALL SELECT 'EEE Smashers' team_name,'00170' student_id,'Player' member_role
 UNION ALL SELECT 'BBS Racquets' team_name,'00027' student_id,'Captain' member_role
 UNION ALL SELECT 'BBS Racquets' team_name,'00107' student_id,'Player' member_role
 UNION ALL SELECT 'ARCH Birdies' team_name,'00028' student_id,'Captain' member_role
 UNION ALL SELECT 'ARCH Birdies' team_name,'00108' student_id,'Player' member_role
 UNION ALL SELECT 'CSE Clears' team_name,'00029' student_id,'Captain' member_role
 UNION ALL SELECT 'CSE Clears' team_name,'00173' student_id,'Player' member_role
 UNION ALL SELECT 'EEE Drop Shots' team_name,'00030' student_id,'Captain' member_role
 UNION ALL SELECT 'EEE Drop Shots' team_name,'00174' student_id,'Player' member_role
) x JOIN teams t ON t.team_name=x.team_name;

INSERT IGNORE INTO tournament_teams (tournament_id,team_id,registration_status) SELECT tr.tournament_id,t.team_id,'Registered' FROM (
 SELECT 'BRAC Football Cup 2026' tournament_name,'CSE Falcons' team_name
 UNION ALL SELECT 'BRAC Football Cup 2026' tournament_name,'EEE Eagles' team_name
 UNION ALL SELECT 'BRAC Football Cup 2026' tournament_name,'BBS Tigers' team_name
 UNION ALL SELECT 'BRAC Football Cup 2026' tournament_name,'ARCH Strikers' team_name
 UNION ALL SELECT 'BRAC Football Cup 2026' tournament_name,'CSE United' team_name
 UNION ALL SELECT 'BRAC Football Cup 2026' tournament_name,'EEE Lions' team_name
 UNION ALL SELECT 'BRAC Basketball Cup 2026' tournament_name,'CSE Dunkers' team_name
 UNION ALL SELECT 'BRAC Basketball Cup 2026' tournament_name,'EEE Hoopers' team_name
 UNION ALL SELECT 'BRAC Basketball Cup 2026' tournament_name,'BBS Ballers' team_name
 UNION ALL SELECT 'BRAC Basketball Cup 2026' tournament_name,'ARCH Giants' team_name
 UNION ALL SELECT 'BRAC Basketball Cup 2026' tournament_name,'CSE Flyers' team_name
 UNION ALL SELECT 'BRAC Basketball Cup 2026' tournament_name,'EEE Rockets' team_name
 UNION ALL SELECT 'BRAC Volleyball Cup 2026' tournament_name,'CSE Spikers' team_name
 UNION ALL SELECT 'BRAC Volleyball Cup 2026' tournament_name,'EEE Aces' team_name
 UNION ALL SELECT 'BRAC Volleyball Cup 2026' tournament_name,'BBS Setters' team_name
 UNION ALL SELECT 'BRAC Volleyball Cup 2026' tournament_name,'ARCH Blockers' team_name
 UNION ALL SELECT 'BRAC Volleyball Cup 2026' tournament_name,'CSE Smash' team_name
 UNION ALL SELECT 'BRAC Volleyball Cup 2026' tournament_name,'EEE Nets' team_name
 UNION ALL SELECT 'BRAC Tennis Cup 2026' tournament_name,'CSE Aces' team_name
 UNION ALL SELECT 'BRAC Tennis Cup 2026' tournament_name,'EEE Baseliners' team_name
 UNION ALL SELECT 'BRAC Tennis Cup 2026' tournament_name,'BBS Servers' team_name
 UNION ALL SELECT 'BRAC Tennis Cup 2026' tournament_name,'ARCH Rally' team_name
 UNION ALL SELECT 'BRAC Tennis Cup 2026' tournament_name,'CSE Court Kings' team_name
 UNION ALL SELECT 'BRAC Tennis Cup 2026' tournament_name,'EEE Net Masters' team_name
 UNION ALL SELECT 'BRAC Badminton Cup 2026' tournament_name,'CSE Shuttlers' team_name
 UNION ALL SELECT 'BRAC Badminton Cup 2026' tournament_name,'EEE Smashers' team_name
 UNION ALL SELECT 'BRAC Badminton Cup 2026' tournament_name,'BBS Racquets' team_name
 UNION ALL SELECT 'BRAC Badminton Cup 2026' tournament_name,'ARCH Birdies' team_name
 UNION ALL SELECT 'BRAC Badminton Cup 2026' tournament_name,'CSE Clears' team_name
 UNION ALL SELECT 'BRAC Badminton Cup 2026' tournament_name,'EEE Drop Shots' team_name
) x JOIN tournaments tr ON tr.name=x.tournament_name JOIN teams t ON t.team_name=x.team_name;

INSERT INTO matches (tournament_id,scheduled_at,venue,status,created_by) SELECT tr.tournament_id,x.scheduled_at,x.venue,'Completed',@admin_login_id FROM (
 SELECT 'BRAC Football Cup 2026' tournament_name,'2026-01-05 10:00:00' scheduled_at,'Football Ground' venue
 UNION ALL SELECT 'BRAC Football Cup 2026' tournament_name,'2026-01-05 12:00:00' scheduled_at,'Football Ground' venue
 UNION ALL SELECT 'BRAC Football Cup 2026' tournament_name,'2026-01-05 14:00:00' scheduled_at,'Football Ground' venue
 UNION ALL SELECT 'BRAC Basketball Cup 2026' tournament_name,'2026-02-05 10:00:00' scheduled_at,'Indoor Court 1' venue
 UNION ALL SELECT 'BRAC Basketball Cup 2026' tournament_name,'2026-02-05 12:00:00' scheduled_at,'Indoor Court 1' venue
 UNION ALL SELECT 'BRAC Basketball Cup 2026' tournament_name,'2026-02-05 14:00:00' scheduled_at,'Indoor Court 1' venue
 UNION ALL SELECT 'BRAC Volleyball Cup 2026' tournament_name,'2026-03-04 10:00:00' scheduled_at,'Indoor Court 2' venue
 UNION ALL SELECT 'BRAC Volleyball Cup 2026' tournament_name,'2026-03-04 12:00:00' scheduled_at,'Indoor Court 2' venue
 UNION ALL SELECT 'BRAC Volleyball Cup 2026' tournament_name,'2026-03-04 14:00:00' scheduled_at,'Indoor Court 2' venue
 UNION ALL SELECT 'BRAC Tennis Cup 2026' tournament_name,'2026-04-03 10:00:00' scheduled_at,'Tennis Court' venue
 UNION ALL SELECT 'BRAC Tennis Cup 2026' tournament_name,'2026-04-03 12:00:00' scheduled_at,'Tennis Court' venue
 UNION ALL SELECT 'BRAC Tennis Cup 2026' tournament_name,'2026-04-03 14:00:00' scheduled_at,'Tennis Court' venue
 UNION ALL SELECT 'BRAC Badminton Cup 2026' tournament_name,'2026-05-03 10:00:00' scheduled_at,'Badminton Court' venue
 UNION ALL SELECT 'BRAC Badminton Cup 2026' tournament_name,'2026-05-03 12:00:00' scheduled_at,'Badminton Court' venue
 UNION ALL SELECT 'BRAC Badminton Cup 2026' tournament_name,'2026-05-03 14:00:00' scheduled_at,'Badminton Court' venue
) x JOIN tournaments tr ON tr.name=x.tournament_name WHERE @admin_login_id IS NOT NULL AND NOT EXISTS (SELECT 1 FROM matches m WHERE m.tournament_id=tr.tournament_id AND m.scheduled_at=x.scheduled_at);

INSERT IGNORE INTO match_participants (match_id,team_id,side,score) SELECT m.match_id,t.team_id,x.side,x.score FROM (
 SELECT 'BRAC Football Cup 2026' tournament_name,'2026-01-05 10:00:00' scheduled_at,'CSE Falcons' team_name,'Home' side,2 score
 UNION ALL SELECT 'BRAC Football Cup 2026','2026-01-05 10:00:00','EEE Eagles','Away',1
 UNION ALL SELECT 'BRAC Football Cup 2026' tournament_name,'2026-01-05 12:00:00' scheduled_at,'BBS Tigers' team_name,'Home' side,1 score
 UNION ALL SELECT 'BRAC Football Cup 2026','2026-01-05 12:00:00','ARCH Strikers','Away',1
 UNION ALL SELECT 'BRAC Football Cup 2026' tournament_name,'2026-01-05 14:00:00' scheduled_at,'CSE United' team_name,'Home' side,0 score
 UNION ALL SELECT 'BRAC Football Cup 2026','2026-01-05 14:00:00','EEE Lions','Away',3
 UNION ALL SELECT 'BRAC Basketball Cup 2026' tournament_name,'2026-02-05 10:00:00' scheduled_at,'CSE Dunkers' team_name,'Home' side,72 score
 UNION ALL SELECT 'BRAC Basketball Cup 2026','2026-02-05 10:00:00','EEE Hoopers','Away',65
 UNION ALL SELECT 'BRAC Basketball Cup 2026' tournament_name,'2026-02-05 12:00:00' scheduled_at,'BBS Ballers' team_name,'Home' side,61 score
 UNION ALL SELECT 'BRAC Basketball Cup 2026','2026-02-05 12:00:00','ARCH Giants','Away',59
 UNION ALL SELECT 'BRAC Basketball Cup 2026' tournament_name,'2026-02-05 14:00:00' scheduled_at,'CSE Flyers' team_name,'Home' side,55 score
 UNION ALL SELECT 'BRAC Basketball Cup 2026','2026-02-05 14:00:00','EEE Rockets','Away',70
 UNION ALL SELECT 'BRAC Volleyball Cup 2026' tournament_name,'2026-03-04 10:00:00' scheduled_at,'CSE Spikers' team_name,'Home' side,3 score
 UNION ALL SELECT 'BRAC Volleyball Cup 2026','2026-03-04 10:00:00','EEE Aces','Away',1
 UNION ALL SELECT 'BRAC Volleyball Cup 2026' tournament_name,'2026-03-04 12:00:00' scheduled_at,'BBS Setters' team_name,'Home' side,2 score
 UNION ALL SELECT 'BRAC Volleyball Cup 2026','2026-03-04 12:00:00','ARCH Blockers','Away',3
 UNION ALL SELECT 'BRAC Volleyball Cup 2026' tournament_name,'2026-03-04 14:00:00' scheduled_at,'CSE Smash' team_name,'Home' side,3 score
 UNION ALL SELECT 'BRAC Volleyball Cup 2026','2026-03-04 14:00:00','EEE Nets','Away',0
 UNION ALL SELECT 'BRAC Tennis Cup 2026' tournament_name,'2026-04-03 10:00:00' scheduled_at,'CSE Aces' team_name,'Home' side,2 score
 UNION ALL SELECT 'BRAC Tennis Cup 2026','2026-04-03 10:00:00','EEE Baseliners','Away',1
 UNION ALL SELECT 'BRAC Tennis Cup 2026' tournament_name,'2026-04-03 12:00:00' scheduled_at,'BBS Servers' team_name,'Home' side,0 score
 UNION ALL SELECT 'BRAC Tennis Cup 2026','2026-04-03 12:00:00','ARCH Rally','Away',2
 UNION ALL SELECT 'BRAC Tennis Cup 2026' tournament_name,'2026-04-03 14:00:00' scheduled_at,'CSE Court Kings' team_name,'Home' side,2 score
 UNION ALL SELECT 'BRAC Tennis Cup 2026','2026-04-03 14:00:00','EEE Net Masters','Away',0
 UNION ALL SELECT 'BRAC Badminton Cup 2026' tournament_name,'2026-05-03 10:00:00' scheduled_at,'CSE Shuttlers' team_name,'Home' side,21 score
 UNION ALL SELECT 'BRAC Badminton Cup 2026','2026-05-03 10:00:00','EEE Smashers','Away',17
 UNION ALL SELECT 'BRAC Badminton Cup 2026' tournament_name,'2026-05-03 12:00:00' scheduled_at,'BBS Racquets' team_name,'Home' side,18 score
 UNION ALL SELECT 'BRAC Badminton Cup 2026','2026-05-03 12:00:00','ARCH Birdies','Away',21
 UNION ALL SELECT 'BRAC Badminton Cup 2026' tournament_name,'2026-05-03 14:00:00' scheduled_at,'CSE Clears' team_name,'Home' side,21 score
 UNION ALL SELECT 'BRAC Badminton Cup 2026','2026-05-03 14:00:00','EEE Drop Shots','Away',15
) x JOIN tournaments tr ON tr.name=x.tournament_name JOIN matches m ON m.tournament_id=tr.tournament_id AND m.scheduled_at=x.scheduled_at JOIN teams t ON t.team_name=x.team_name;

-- One referee qualified for the sport is assigned to each match.
INSERT IGNORE INTO match_referees (match_id,referee_id,assignment_role) SELECT m.match_id,r.referee_id,'Lead' FROM (
 SELECT 'BRAC Football Cup 2026' tournament_name,'2026-01-05 10:00:00' scheduled_at,'referee001@g.bracu.ac.bd' referee_email
 UNION ALL SELECT 'BRAC Football Cup 2026' tournament_name,'2026-01-05 12:00:00' scheduled_at,'referee002@g.bracu.ac.bd' referee_email
 UNION ALL SELECT 'BRAC Football Cup 2026' tournament_name,'2026-01-05 14:00:00' scheduled_at,'referee003@g.bracu.ac.bd' referee_email
 UNION ALL SELECT 'BRAC Basketball Cup 2026' tournament_name,'2026-02-05 10:00:00' scheduled_at,'referee007@g.bracu.ac.bd' referee_email
 UNION ALL SELECT 'BRAC Basketball Cup 2026' tournament_name,'2026-02-05 12:00:00' scheduled_at,'referee008@g.bracu.ac.bd' referee_email
 UNION ALL SELECT 'BRAC Basketball Cup 2026' tournament_name,'2026-02-05 14:00:00' scheduled_at,'referee009@g.bracu.ac.bd' referee_email
 UNION ALL SELECT 'BRAC Volleyball Cup 2026' tournament_name,'2026-03-04 10:00:00' scheduled_at,'referee013@g.bracu.ac.bd' referee_email
 UNION ALL SELECT 'BRAC Volleyball Cup 2026' tournament_name,'2026-03-04 12:00:00' scheduled_at,'referee014@g.bracu.ac.bd' referee_email
 UNION ALL SELECT 'BRAC Volleyball Cup 2026' tournament_name,'2026-03-04 14:00:00' scheduled_at,'referee015@g.bracu.ac.bd' referee_email
 UNION ALL SELECT 'BRAC Tennis Cup 2026' tournament_name,'2026-04-03 10:00:00' scheduled_at,'referee019@g.bracu.ac.bd' referee_email
 UNION ALL SELECT 'BRAC Tennis Cup 2026' tournament_name,'2026-04-03 12:00:00' scheduled_at,'referee020@g.bracu.ac.bd' referee_email
 UNION ALL SELECT 'BRAC Tennis Cup 2026' tournament_name,'2026-04-03 14:00:00' scheduled_at,'referee021@g.bracu.ac.bd' referee_email
 UNION ALL SELECT 'BRAC Badminton Cup 2026' tournament_name,'2026-05-03 10:00:00' scheduled_at,'referee025@g.bracu.ac.bd' referee_email
 UNION ALL SELECT 'BRAC Badminton Cup 2026' tournament_name,'2026-05-03 12:00:00' scheduled_at,'referee026@g.bracu.ac.bd' referee_email
 UNION ALL SELECT 'BRAC Badminton Cup 2026' tournament_name,'2026-05-03 14:00:00' scheduled_at,'referee027@g.bracu.ac.bd' referee_email
) x JOIN tournaments tr ON tr.name=x.tournament_name JOIN matches m ON m.tournament_id=tr.tournament_id AND m.scheduled_at=x.scheduled_at JOIN referees r ON r.email=x.referee_email JOIN referee_sports rs ON rs.referee_id=r.referee_id AND rs.sport_id=tr.sport_id;

COMMIT;

SELECT 'sports' AS item, COUNT(*) AS total FROM sports
UNION ALL SELECT 'users', COUNT(*) FROM users
UNION ALL SELECT 'students', COUNT(*) FROM students
UNION ALL SELECT 'admins', COUNT(*) FROM admins
UNION ALL SELECT 'teams', COUNT(*) FROM teams
UNION ALL SELECT 'department_teams', COUNT(*) FROM department_teams
UNION ALL SELECT 'team_members', COUNT(*) FROM team_members
UNION ALL SELECT 'tournaments', COUNT(*) FROM tournaments
UNION ALL SELECT 'tournament_teams', COUNT(*) FROM tournament_teams
UNION ALL SELECT 'matches', COUNT(*) FROM matches
UNION ALL SELECT 'match_participants', COUNT(*) FROM match_participants
UNION ALL SELECT 'referees', COUNT(*) FROM referees
UNION ALL SELECT 'referee_sports', COUNT(*) FROM referee_sports
UNION ALL SELECT 'match_referees', COUNT(*) FROM match_referees;

-- Add three ongoing tournaments to the existing university_sports database.
-- Import after schema.sql and populate_all_tables.sql, or into the existing demo database.
-- Existing tournaments and results are kept. Dates are relative to the first import.
USE university_sports;
START TRANSACTION;
SET @admin_id = (SELECT login_id FROM admins ORDER BY login_id LIMIT 1);

DROP TEMPORARY TABLE IF EXISTS tmp_cup_matches, tmp_cup_teams, tmp_cups, tmp_eligible_cups;
CREATE TEMPORARY TABLE tmp_cup_teams (
  cup_name VARCHAR(150), sport_name VARCHAR(100), team_name VARCHAR(100), slot_no INT,
  PRIMARY KEY (cup_name, slot_no)
);
CREATE TEMPORARY TABLE tmp_cup_matches (
  cup_name VARCHAR(150), match_no INT, home_slot INT, away_slot INT,
  day_offset INT, home_score INT NULL, away_score INT NULL,
  PRIMARY KEY (cup_name, match_no)
);

INSERT INTO tmp_cup_teams (cup_name, sport_name, team_name, slot_no) VALUES
  ('BRAC Spring Football League','Football','CSE Falcons',1),
  ('BRAC Spring Football League','Football','EEE Eagles',2),
  ('BRAC Spring Football League','Football','BBS Tigers',3),
  ('BRAC Spring Football League','Football','ARCH Strikers',4),
  ('BRAC Spring Football League','Football','CSE United',5),
  ('BRAC Spring Football League','Football','EEE Lions',6),
  ('BRAC Spring Basketball League','Basketball','CSE Dunkers',1),
  ('BRAC Spring Basketball League','Basketball','EEE Hoopers',2),
  ('BRAC Spring Basketball League','Basketball','BBS Ballers',3),
  ('BRAC Spring Basketball League','Basketball','ARCH Giants',4),
  ('BRAC Spring Basketball League','Basketball','CSE Flyers',5),
  ('BRAC Spring Basketball League','Basketball','EEE Rockets',6),
  ('BRAC Spring Volleyball League','Volleyball','CSE Spikers',1),
  ('BRAC Spring Volleyball League','Volleyball','EEE Aces',2),
  ('BRAC Spring Volleyball League','Volleyball','BBS Setters',3),
  ('BRAC Spring Volleyball League','Volleyball','ARCH Blockers',4),
  ('BRAC Spring Volleyball League','Volleyball','CSE Smash',5),
  ('BRAC Spring Volleyball League','Volleyball','EEE Nets',6);

INSERT INTO tmp_cup_matches (cup_name, match_no, home_slot, away_slot, day_offset, home_score, away_score) VALUES
  ('BRAC Spring Football League',1,1,2,1,2,1),
  ('BRAC Spring Football League',2,3,4,2,1,1),
  ('BRAC Spring Football League',3,5,6,3,0,3),
  ('BRAC Spring Football League',4,1,3,6,NULL,NULL),
  ('BRAC Spring Football League',5,2,5,8,NULL,NULL),
  ('BRAC Spring Football League',6,4,6,10,NULL,NULL),
  ('BRAC Spring Basketball League',1,1,2,1,72,65),
  ('BRAC Spring Basketball League',2,3,4,2,61,59),
  ('BRAC Spring Basketball League',3,5,6,3,55,70),
  ('BRAC Spring Basketball League',4,1,3,6,NULL,NULL),
  ('BRAC Spring Basketball League',5,2,5,8,NULL,NULL),
  ('BRAC Spring Basketball League',6,4,6,10,NULL,NULL),
  ('BRAC Spring Volleyball League',1,1,2,1,3,1),
  ('BRAC Spring Volleyball League',2,3,4,2,2,3),
  ('BRAC Spring Volleyball League',3,5,6,3,3,0),
  ('BRAC Spring Volleyball League',4,1,3,6,NULL,NULL),
  ('BRAC Spring Volleyball League',5,2,5,8,NULL,NULL),
  ('BRAC Spring Volleyball League',6,4,6,10,NULL,NULL);

CREATE TEMPORARY TABLE tmp_cups (
  cup_name VARCHAR(150) PRIMARY KEY, sport_name VARCHAR(100)
);
INSERT INTO tmp_cups SELECT DISTINCT cup_name, sport_name FROM tmp_cup_teams;

-- Create a cup only when its sport, admin, and all six existing teams are available.
CREATE TEMPORARY TABLE tmp_eligible_cups AS
SELECT x.cup_name, sp.sport_id
FROM tmp_cups x
JOIN sports sp ON sp.sport_name = x.sport_name
WHERE @admin_id IS NOT NULL
  AND NOT EXISTS (SELECT 1 FROM tournaments t WHERE t.name = x.cup_name)
  AND (SELECT COUNT(DISTINCT ct.slot_no)
       FROM tmp_cup_teams ct JOIN teams tm ON tm.team_name = ct.team_name
       WHERE ct.cup_name = x.cup_name AND tm.sport_id = sp.sport_id AND tm.status = 'Active') = 6
  AND NOT EXISTS (SELECT 1 FROM tournaments t WHERE t.sport_id = sp.sport_id
                  AND t.start_date <= CURDATE() + INTERVAL 8 DAY
                  AND t.end_date >= CURDATE() - INTERVAL 4 DAY);

INSERT INTO tournaments (name, sport_id, start_date, end_date, registration_deadline, maximum_teams, admin_login_id)
SELECT cup_name, sport_id, CURDATE() - INTERVAL 4 DAY,
       CURDATE() + INTERVAL 8 DAY, CURDATE() - INTERVAL 6 DAY, 6, @admin_id
FROM tmp_eligible_cups;

INSERT IGNORE INTO tournament_teams (tournament_id, team_id, registered_at, registration_status)
SELECT tr.tournament_id, tm.team_id, TIMESTAMP(tr.registration_deadline, '10:00:00'), 'Registered'
FROM tmp_cup_teams ct JOIN tournaments tr ON tr.name = ct.cup_name
JOIN teams tm ON tm.team_name = ct.team_name AND tm.sport_id = tr.sport_id
WHERE tm.status = 'Active';

-- Each cup has three completed matches and three scheduled matches.
INSERT INTO matches (tournament_id, scheduled_at, venue, status, created_by)
SELECT tr.tournament_id, TIMESTAMP(DATE_ADD(tr.start_date, INTERVAL f.day_offset DAY), '10:00:00'),
       CASE sp.sport_name WHEN 'Football' THEN 'Main Ground'
            WHEN 'Basketball' THEN 'Multi Purpose Hall' ELSE 'Annex Ground' END,
       CASE WHEN f.home_score IS NULL THEN 'Scheduled' ELSE 'Completed' END, @admin_id
FROM tmp_cup_matches f JOIN tournaments tr ON tr.name = f.cup_name
JOIN sports sp ON sp.sport_id = tr.sport_id
LEFT JOIN matches existing ON existing.tournament_id = tr.tournament_id
 AND existing.scheduled_at = TIMESTAMP(DATE_ADD(tr.start_date, INTERVAL f.day_offset DAY), '10:00:00')
WHERE @admin_id IS NOT NULL AND existing.match_id IS NULL;

INSERT IGNORE INTO match_participants (match_id, team_id, side, score)
SELECT m.match_id, tm.team_id, 'Home', f.home_score
FROM tmp_cup_matches f JOIN tournaments tr ON tr.name = f.cup_name
JOIN matches m ON m.tournament_id = tr.tournament_id
 AND m.scheduled_at = TIMESTAMP(DATE_ADD(tr.start_date, INTERVAL f.day_offset DAY), '10:00:00')
JOIN tmp_cup_teams ct ON ct.cup_name = f.cup_name AND ct.slot_no = f.home_slot
JOIN teams tm ON tm.team_name = ct.team_name AND tm.sport_id = tr.sport_id
JOIN tournament_teams e ON e.tournament_id = tr.tournament_id AND e.team_id = tm.team_id AND e.registration_status = 'Registered';

INSERT IGNORE INTO match_participants (match_id, team_id, side, score)
SELECT m.match_id, tm.team_id, 'Away', f.away_score
FROM tmp_cup_matches f JOIN tournaments tr ON tr.name = f.cup_name
JOIN matches m ON m.tournament_id = tr.tournament_id
 AND m.scheduled_at = TIMESTAMP(DATE_ADD(tr.start_date, INTERVAL f.day_offset DAY), '10:00:00')
JOIN tmp_cup_teams ct ON ct.cup_name = f.cup_name AND ct.slot_no = f.away_slot
JOIN teams tm ON tm.team_name = ct.team_name AND tm.sport_id = tr.sport_id
JOIN tournament_teams e ON e.tournament_id = tr.tournament_id AND e.team_id = tm.team_id AND e.registration_status = 'Registered';

-- Assign one available qualified referee per match where possible.
INSERT IGNORE INTO match_referees (match_id, referee_id, assignment_role)
SELECT m.match_id, MIN(r.referee_id), 'Lead'
FROM tmp_cup_matches f JOIN tournaments tr ON tr.name = f.cup_name
JOIN matches m ON m.tournament_id = tr.tournament_id
 AND m.scheduled_at = TIMESTAMP(DATE_ADD(tr.start_date, INTERVAL f.day_offset DAY), '10:00:00')
JOIN referee_sports rs ON rs.sport_id = tr.sport_id
JOIN referees r ON r.referee_id = rs.referee_id AND r.is_active = 1
GROUP BY m.match_id;

COMMIT;
SELECT name, start_date, end_date, registration_deadline
FROM tournaments WHERE name IN ('BRAC Spring Football League', 'BRAC Spring Basketball League', 'BRAC Spring Volleyball League')
ORDER BY name;
DROP TEMPORARY TABLE tmp_cup_matches;
DROP TEMPORARY TABLE tmp_cup_teams;
DROP TEMPORARY TABLE tmp_cups;
DROP TEMPORARY TABLE tmp_eligible_cups;

