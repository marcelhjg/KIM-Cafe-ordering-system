# KIM Cafe Ordering System

## Paano I-access ang Project

### 1. I-install ang XAMPP (Recommended)
1. I-download at i-install ang XAMPP mula sa: https://www.apachefriends.org/
2. I-start ang `Apache` at `MySQL` mula sa XAMPP Control Panel.

### 2. Ilagay ang Project sa Web Folder
1. I-copy ang buong `KIM Cafe` folder papunta sa web server folder:
   - Para sa XAMPP: `C:\xampp\htdocs\kim-cafe`
   - Para sa WAMP: `C:\wamp64\www\kim-cafe`

> Mas mabuti kung walang spaces ang folder name. Pwede mong palitan ng `kim-cafe`.

### 3. I-import ang Database
1. Buksan ang browser at punta sa: `http://localhost/phpmyadmin`
2. Gumawa ng bagong database: `kim_cafe`
3. Piliin ang database na `kim_cafe`
4. I-import ang file na `database/schema.sql`

### 4. Buksan ang Site
1. Sa browser, puntahan ang:
   - `http://localhost/kim-cafe`

### 5. Admin Access
1. Para makita ang admin panel, puntahan ang:
   - `http://localhost/kim-cafe/admin`
2. Default admin login:
   - Username: `admin`
   - Password: `admin123`

## Quick Notes
- Ang project ay gumagamit ng PHP at MySQL.
- Siguraduhing naka-on ang Apache at MySQL bago buksan ang site.
- Kung umuuwi sa ibang folder, i-update ang `includes/db.php` kung iba ang MySQL settings.

## Streamlit Version
This repository now includes a Streamlit demo app that works without MySQL.

### Run the Streamlit app
1. I-install ang dependencies:
   ```powershell
   pip install -r requirements.txt
   ```
2. Patakbuhin ang app:
   ```powershell
   streamlit run streamlit_app.py
   ```
3. Buksan ang browser sa URL na ipapakita ng Streamlit, karaniwan `http://localhost:8501`

> Tandaan: Ang Streamlit demo ay isang standalone version lamang at hindi konektado sa MySQL database.

## Kung Gagamit ng PHP Built-in Server
1. Buksan ang terminal at pumunta sa folder ng project:
   ```powershell
   cd "C:\xampp\htdocs\kim-cafe"
   php -S localhost:8000
   ```
2. Buksan sa browser:
   - `http://localhost:8000`

> Tandaan: Kailangan pa rin ang MySQL para gumana ang database.
