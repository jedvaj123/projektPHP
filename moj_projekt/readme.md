# Svemir - Web projekt (PHP + MySQL)

## Kako pokrenuti projekt (lokalno)
1. Instaliraj XAMPP
2. U XAMPP Control Panel upali Apache i MySQL
3. Kopiraj projekt u `xampp/htdocs/` (npr. `htdocs/moj_projekt`)
4. Otvori phpMyAdmin: `http://localhost/phpmyadmin`
5. Kreiraj bazu `moj_projekt`
6. Import baze:
   - Import tab u phpMyAdmin
   - odaberi datoteku `sql/moj_projekt.sql`
   - klikni Go
7. Otvori projekt:
   - `http://localhost/moj_projekt/index.php`

## Admin pristup
- Username: admin
- Password: admin

## Funkcionalnosti
- Navigacija preko `index.php?menu=...`
- Home / About (YouTube video) / Gallery
- News lista + detalj (iz MySQL baze)
- Contact forma (sprema u MySQL)
- Register + Sign In (MySQL + password hash)
- Admin CRUD za News (dodaj/uredi/obriši)
