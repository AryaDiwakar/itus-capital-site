ITUS CAPITAL – WordPress Site Package
======================================

A pixel-perfect, accessibility-compliant WordPress theme for ITUS Capital.

CONTENTS
--------
wordpress/     – Full WordPress installation (v6.x) with the ITUS Capital theme
itus_capital.sql – MySQL database dump with sample content (admin user)
setup.sh       – Automated setup script (macOS / Linux)

REQUIREMENTS
------------
- PHP 7.4+ (with mysqli extension)
- MySQL 5.7+ or MariaDB 10.3+
- A terminal (Terminal.app on macOS)

QUICK START (macOS / Linux)
----------------------------
1. Install PHP and MySQL if you haven't already:

   macOS:   brew install php mysql
            brew services start mysql

   Ubuntu:  sudo apt update && sudo apt install php mysql-server php-mysql
            sudo systemctl start mysql

2. Open Terminal in this folder and run:

   chmod +x setup.sh
   ./setup.sh

3. The script will:
   - Connect to MySQL (default: root / no password)
   - Create the database (itus_capital)
   - Import the sample data
   - Configure WordPress
   - Start a local preview server at http://localhost:8080

4. Open http://localhost:8080 in your browser.

   Admin panel: http://localhost:8080/wp-admin
   Username: admin
   Password: admin123

CUSTOM DATABASE CREDENTIALS
----------------------------
If your MySQL uses a different username/password, pass them as
environment variables:

   DB_NAME=itus_capital DB_USER=myuser DB_PASS=mypass ./setup.sh

CUSTOM PORT OR URL
-------------------
   SITE_URL=http://localhost:9000 ./setup.sh

MANUAL SETUP
-------------
If the automated script doesn't work for your environment:

1. Create a MySQL database named 'itus_capital'
2. Import itus_capital.sql:  mysql -u root itus_capital < itus_capital.sql
3. Edit wordpress/wp-config.php with your database credentials
4. Start a PHP server:  cd wordpress && php -S localhost:8080
5. Visit http://localhost:8080

NOTE: Replace http://localhost:8080 with your actual site URL wherever
it appears in the database (or use the setup.sh which does this automatically).

EDITING HOMEPAGE CONTENT
-------------------------
The homepage is fully editable from the WordPress admin:

1. Go to Pages → Home (or click "Edit" when viewing the page)
2. You'll see the "Homepage Sections" meta box with tabs:
   - Hero Section    (heading, paragraph, CTA button)
   - Stats Section   (4 stat numbers & labels)
   - Founder Section (badge, title, quote, profile button, video image)
   - Chart Section   (badge, title, description, legend names, disclaimer)
   - Insights Section (badge, heading, description, view-all button, 5 cards)
3. Make your changes and click "Update"

No theme file editing needed. Powered by Advanced Custom Fields (ACF).

THEME DEVELOPMENT
------------------
The custom theme "ITUS Capital" lives at:
  wordpress/wp-content/themes/itus-capital/

For structural/layout changes, edit style.css, header.php, front-page.php,
footer.php, etc. directly.

BRAND COLORS
-------------
Primary:   #173158
Header:    #0F244A
Secondary: #FFBB5C
Accent:    #8B6414 (updated for WCAG AA contrast)
Background:#F7F7F7 / #F5F5F5
Footer:    #0D244C

Font: DM Sans (bundled in theme assets)

For any questions about this package, please contact the development team.
