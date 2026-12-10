# GRENADE — Website

Το website της GRENADE 360° Advertising Agency, με admin panel στο `/admin/`.

- PHP 8.0+ και Apache (`.htaccess`), χωρίς βάση δεδομένων.
- Περιεχόμενο: `data/content.json` · Εικόνες από το admin: `uploads/`.
- Οδηγίες εγκατάστασης και χρήσης: [ΟΔΗΓΟΣ.md](ΟΔΗΓΟΣ.md).
- Τοπική δοκιμή: `php -S localhost:8000 router.php`

**Προσοχή στο deploy:** τα `data/content.json`, `data/config.php`, `data/messages.php`, `data/backups/` και `uploads/` αλλάζουν από το admin στον server. Ένα deploy από αυτό το repo δεν πρέπει να τα αντικαθιστά ή να τα σβήνει.
