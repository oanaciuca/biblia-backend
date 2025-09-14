
---

## 1️⃣ Crearea bazei de date

1. Deschide **phpMyAdmin** (local sau pe Hostinger).  
2. Creează o bază de date, ex: `BIBLIA_DB`.  
3. Creează un user MySQL și asociază-l bazei (notează `username` și `parolă`).  
4. Selectează baza și rulează codul SQL pentru tabelă:

```sql
CREATE TABLE verses (
  id INT AUTO_INCREMENT PRIMARY KEY,
  book_code VARCHAR(2) NOT NULL,
  chapter INT NOT NULL,
  verse INT NOT NULL,
  text_ro TEXT NOT NULL,
  UNIQUE KEY uk_ref (book_code, chapter, verse),
  INDEX idx_book_chapter (book_code, chapter),
  FULLTEXT KEY ft_text_ro (text_ro)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
