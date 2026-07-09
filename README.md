# HONSOC CTF PHP MVC

A PHP MVC, MySQL-backed beginner-to-medium CTF web app converted from the original TSX/Tailwind design.

## What's included

- PHP MVC controllers, models, and views
- Plain HTML, minified CSS, and minified JavaScript
- SVG icons only
- MySQL `database/schema.sql`
- Beginner-to-medium seeded challenges with hidden/encoded flags and real OSINT tasks
- Internal training lab pages for web challenges
- Separate SQL injection practice login page
- Admin flag visibility
- Admin accounts are excluded from solves, rankings, score totals, and live feed
- Live feed masks agent names as first 3 characters + asterisks

## Fresh local setup

1. Put the project folder inside your local server root, for example:

```text
C:\xampp\htdocs\honsoc_ctf
```

2. Create a MySQL database, for example:

```text
honsoc_ctf
```

3. Import:

```text
database/schema.sql
```

4. Edit:

```text
config/config.php
```

5. Open:

```text
http://localhost/honsoc_ctf/index.php?page=auth&action=login
```

## InfinityFree setup

Upload the contents of this folder directly into `htdocs`, then import `database/schema.sql` into the MySQL database created in the InfinityFree control panel.

Update `config/config.php` with your InfinityFree database host, database name, username, and password.

## Existing database upgrade

If you already installed the older version and want to replace the challenge content with the new beginner-to-medium challenges, back up your database first, then import:

```text
database/upgrade_osint_challenges.sql
```

If you still need the score-cache optimization upgrade from an older non-optimized version, import:

```text
database/upgrade_optimized.sql
```

## Admin behavior

Admins can see every challenge flag in the admin challenge list and on the challenge detail page.

If an admin submits or tests a flag, it is not added to:

```text
- total solves
- rankings
- participant score
- live feed
- challenge solve count
```

## SQL injection practice page

The beginner SQL injection lab is separate from the main login:

```text
index.php?page=lab&action=sqli&challenge=8
```

It is a safe CTF practice page only. It does not affect the real app login.

## Default admin seed

```text
agent_name: admin
role: admin
```

There is no default participant seed account. Participants should register through the registration page.

## Challenge refresh

This version includes 20 beginner-to-medium challenges. Flags are not placed in plain sight; participants must decode, inspect, unzip/search folders, fix code, or research easy real OSINT facts on the public web. OSINT challenges include exact flag formats for names, addresses, domains, products, and places.

Fresh install: import `database/schema.sql`.
Existing install: back up the database, then import `database/upgrade_osint_challenges.sql`.


## OSINT flag formats

The OSINT tasks specify their own format. Examples used in the challenge descriptions:

```text
Person:  HONSOC{firstname_lastname}
Address: HONSOC{number_street_suite_city_state_zip_country}
Domain:  HONSOC{domain}
Product: HONSOC{model_name}
Place:   HONSOC{name_without_punctuation}
```

Use lowercase, underscores instead of spaces, and remove punctuation unless the challenge says otherwise.


## Mobile-friendly event update

This build removes challenges that require viewing website source, inspecting DevTools, response headers, or editing cookies. The seeded set now uses mobile-solvable OSINT, crypto decoders, downloadable notes/ZIPs, and one safe SQL injection practice form.

Admin stop/resume:
- Admin users can use the STOP/RESUME CTF button from the Profile tab.
- When stopped, participants cannot register, log in, or solve challenges. The public page remains as the leaderboard.

Database upgrade for existing deployments:
- Import `database/upgrade_profile_stop_button.sql` once after backing up your database.

Fresh install:
- Import `database/schema.sql`.


## Admin fresh start

Admin users can open the Profile tab and use the **DELETE USER DATA / FRESH START** button. It asks for confirmation, then removes participant accounts, submissions, solves, and hint unlocks while keeping admin accounts, challenges, categories, settings, and uploaded challenge files.
