-- 1. Izveido datubāzi
CREATE DATABASE IF NOT EXISTS quiz_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE quiz_system;

-- 2. Tabula: lietotāji
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. Tabula: temati
CREATE TABLE IF NOT EXISTS topics (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL
);

-- 4. Tabula: jautājumi
CREATE TABLE IF NOT EXISTS questions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    topic_id INT NOT NULL,
    question_text TEXT NOT NULL,
    FOREIGN KEY (topic_id) REFERENCES topics(id) ON DELETE CASCADE
);

-- 5. Tabula: atbildes
CREATE TABLE IF NOT EXISTS answers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    question_id INT NOT NULL,
    answer_text TEXT NOT NULL,
    is_correct TINYINT(1) DEFAULT 0,
    FOREIGN KEY (question_id) REFERENCES questions(id) ON DELETE CASCADE
);

-- 6. Tabula: rezultāti / history
CREATE TABLE IF NOT EXISTS results (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    topic_id INT NOT NULL,
    score INT NOT NULL,
    total_questions INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (topic_id) REFERENCES topics(id)
);

-- 7. Sākotnējie lietotāji
INSERT INTO users (username, password, role) VALUES
('admin', '$2y$10$CwTycUXWue0Thq9StjUM0uJ8J2xO/7S8mxA0JY6cCwEHBcdRae9jG', 'admin'),
('user1', '$2y$10$CwTycUXWue0Thq9StjUM0uJ8J2xO/7S8mxA0JY6cCwEHBcdRae9jG', 'user');

-- Paroles hash piemērs (PHP):
-- password_hash('admin123', PASSWORD_BCRYPT);

-- 8. Sākotnējie temati (5 temati)
INSERT INTO topics (name) VALUES
('Matemātika'),
('Vēsture'),
('Dabaszinības'),
('Sports'),
('Māksla');

-- 9. Sākotnējie jautājumi un atbildes (katram tematiem 15 jautājumi)

-- Matemātika
INSERT INTO questions (topic_id, question_text) VALUES
(1, 'Cik ir 2+2?'),
(1, 'Kāda ir kvadrātsakne no 16?'),
(1, 'Cik ir 5*6?'),
(1, 'Cik ir 12 / 3?'),
(1, 'Kāds ir 9. skaitlis pirms 100?'),
(1, 'Cik ir 6 + 7?'),
(1, 'Kāds ir rezultāts 14-9?'),
(1, 'Kāda ir 3! (faktoriāls)?'),
(1, 'Kāda ir summa no 5 līdz 15?'),
(1, 'Cik ir 15 * 2?'),
(1, 'Kāda ir kvadrātsakne no 64?'),
(1, 'Cik ir 27 / 9?'),
(1, 'Cik ir 8^2?'),
(1, 'Cik ir 7! (faktoriāls)?'),
(1, 'Cik ir 13 - 6?');

-- Atbildes matemātikai
INSERT INTO answers (question_id, answer_text, is_correct) VALUES
(1, '3', 0),
(1, '4', 1),
(1, '5', 0),
(1, '6', 0),

(2, '2', 0),
(2, '3', 0),
(2, '4', 1),
(2, '5', 0),

(3, '30', 0),
(3, '25', 0),
(3, '35', 0),
(3, '30', 1),

(4, '4', 1),
(4, '5', 0),
(4, '6', 0),
(4, '7', 0),

(5, '92', 0),
(5, '93', 0),
(5, '99', 0),
(5, '90', 1),

(6, '14', 0),
(6, '13', 0),
(6, '12', 0),
(6, '13', 1),

(7, '6', 0),
(7, '5', 1),
(7, '4', 0),
(7, '7', 0),

(8, '6', 0),
(8, '7', 1),
(8, '5', 0),
(8, '8', 0),

(9, '60', 0),
(9, '70', 0),
(9, '50', 1),
(9, '40', 0),

(10, '8', 0),
(10, '7', 1),
(10, '10', 0),
(10, '9', 0),

(11, '8', 1),
(11, '7', 0),
(11, '9', 0),
(11, '6', 0),

(12, '3', 0),
(12, '2', 0),
(12, '1', 1),
(12, '4', 0),

(13, '4', 0),
(13, '3', 0),
(13, '5', 1),
(13, '6', 0),

(14, '2', 1),
(14, '3', 0),
(14, '1', 0),
(14, '4', 0),

(15, '10', 1),
(15, '9', 0),
(15, '11', 0),
(15, '12', 0);

-- Vēsture
INSERT INTO questions (topic_id, question_text) VALUES
(2, 'Kur notika Otrais pasaules karš?'),
(2, 'Kurš atklāja Ameriku?'),
(2, 'Kad tika dibināta Latvijas Republika?'),
(2, 'Kad sākās Pirmais pasaules karš?'),
(2, 'Kur tika parakstīts Bresta miera līgums?'),
(2, 'Kur notika Napoleona uzvara?'),
(2, 'Kad tika dibināta Eiropas Savienība?'),
(2, 'Kas bija pirmā valsts, kas atzina Latvijas neatkarību?'),
(2, 'Kurš ir uzvarējis Pirmajā pasaules karā?'),
(2, 'Kad bija Valmieras kauja?'),
(2, 'Kurš bija pirmais Latvijas prezidents?'),
(2, 'Kad tika dibināts Padomju Savienība?'),
(2, 'Kas bija galvenais Otrā pasaules kara iemesls?'),
(2, 'Kurš bija Lielbritānijas premjerministrs Otrajā pasaules karā?'),
(2, 'Kurā gadā tika atklāta Antarktīda?');

-- Atbildes vēsturei
INSERT INTO answers (question_id, answer_text, is_correct) VALUES
(16, 'Eiropā', 1),
(16, 'Āfrikā', 0),
(16, 'Āzijā', 0),
(16, 'Amerikā', 0),

(17, 'Kristofors Kolumbs', 1),
(17, 'Leif Eriksons', 0),
(17, 'Amerigo Vespucci', 0),
(17, 'Marco Polo', 0),

(18, '1918', 1),
(18, '1920', 0),
(18, '1905', 0),
(18, '1945', 0),

(19, '1914', 1),
(19, '1920', 0),
(19, '1939', 0),
(19, '1950', 0),

(20, '1917', 0),
(20, '1918', 1),
(20, '1919', 0),
(20, '1920', 0),

(21, 'Krievija', 1),
(21, 'Francija', 0),
(21, 'Itālija', 0),
(21, 'Lielbritānija', 0),

(22, '1951', 0),
(22, '1957', 1),
(22, '1960', 0),
(22, '1970', 0),

(23, 'Latvija', 1),
(23, 'Igaunija', 0),
(23, 'Lietuva', 0),
(23, 'Polija', 0),

(24, 'Vācija', 1),
(24, 'Krievija', 0),
(24, 'Francija', 0),
(24, 'ASV', 0),

(25, '1234', 0),
(25, '1241', 1),
(25, '1231', 0),
(25, '1222', 0),

(26, 'Jānis', 0),
(26, 'Pēteris', 1),
(26, 'Andris', 0),
(26, 'Oskars', 0),

(27, 'Lietuva', 0),
(27, 'Latvija', 1),
(27, 'Igaunija', 0),
(27, 'Polija', 0),

(28, 'Lielbritānija', 1),
(28, 'Francija', 0),
(28, 'Krievija', 0),
(28, 'ASV', 0),

(29, 'Krievija', 1),
(29, 'Somija', 0),
(29, 'Lietuva', 0),
(29, 'Latvija', 0),

(30, '1820', 0),
(30, '1830', 0),
(30, '1840', 1),
(30, '1850', 0);
-- Dabaszinības
INSERT INTO questions (topic_id, question_text) VALUES
(3, 'Kas ir fotosintēze?'),
(3, 'Kāds ir ūdens ķīmiskās formulas simbols?'),
(3, 'Kādi ir galvenie elementu veidi Periodiskajā tabulā?'),
(3, 'Cik daudz planētu ir Saules sistēmā?'),
(3, 'Kā sauc zemes iekšējo kodolu?'),
(3, 'Kas ir atmosfēra?'),
(3, 'Kāds ir Zemes dabiskās temperatūras apgabals?'),
(3, 'Kas ir gravitācija?'),
(3, 'Kurā planētā ir vislielākā gravitācija?'),
(3, 'Kāds ir Zemes apkārtmērs?'),
(3, 'Kas ir dzīvības pamats?'),
(3, 'Kas notiek ar ūdeni, kad tas sasalst?'),
(3, 'Kas ir sauszemes dzīvnieks?'),
(3, 'Kādu elementu nepieciešams, lai cilvēks dzīvotu?'),
(3, 'Kā sauc augstāko dzīvnieku attīstības formu?');

-- Atbildes Dabaszinībām
INSERT INTO answers (question_id, answer_text, is_correct) VALUES
(31, 'Gaismas enerģijas izmantošana augu pārtikai', 1),
(31, 'Augu saknes uzsūc gaisu', 0),
(31, 'Gaisa sadalīšana', 0),
(31, 'Saules gaismas transformēšana ķimikāliju formā', 0),

(32, 'H2O', 1),
(32, 'H2O2', 0),
(32, 'CO2', 0),
(32, 'O2', 0),

(33, 'Metāli un nemetāli', 0),
(33, 'Metāli un neorganiskie', 0),
(33, 'Metāli un pārējie', 1),
(33, 'Atomi un molekulas', 0),

(34, '8', 0),
(34, '9', 0),
(34, '7', 1),
(34, '10', 0),

(35, 'Mantija', 0),
(35, 'Zemes kodols', 1),
(35, 'Atmosfēra', 0),
(35, 'Litosfēra', 0),

(36, 'Zemes gāzveida apvalks', 0),
(36, 'Zemes pamatā esošais slānis', 1),
(36, 'Zemes virsmā esošais apvalks', 0),
(36, 'Zemes augšējais slānis', 0),

(37, 'Saldēšana', 0),
(37, 'Meltēšana', 0),
(37, 'Apkārtējā vide', 1),
(37, 'Augsnes analīze', 0),

(38, 'Zemes virsmas magnētiskā pievilkšanās spēks', 1),
(38, 'Augsta temperatūra uz Zemes virsmas', 0),
(38, 'Apkārtējās atmosfēras spiediens', 0),
(38, 'Lielie gāzu slāņi', 0),

(39, 'Venēra', 0),
(39, 'Mars', 0),
(39, 'Jupiter', 1),
(39, 'Zeme', 0),

(40, '20000 km', 0),
(40, '40000 km', 1),
(40, '30000 km', 0),
(40, '50000 km', 0),

(41, 'Pārtikas sagatavošana un izmantošana', 0),
(41, 'Elementu sastāvs', 1),
(41, 'Apakšējo dzīvnieku ietekme', 0),
(41, 'Augu sakņu sistēmas izpēte', 0),

(42, 'Augsnes temperatūras paaugstināšanās', 0),
(42, 'Augu dzīvības saglabāšana', 1),
(42, 'Sakņu augsnes pārmaiņas', 0),
(42, 'Gaismas trūkums', 0),

(43, 'Ziemas dzīvotnes', 0),
(43, 'Zemes dzīvnieki', 1),
(43, 'Izkārnījumi', 0),
(43, 'Siltumnīca', 0),

(44, 'Kādi organismi ir vislielākie', 0),
(44, 'Pēdējās dzīvnieku sugas', 0),
(44, 'Dzīvotne', 1),
(44, 'Organismu suga', 0),

(45, 'Cilvēka plānojums', 0),
(45, 'Cilvēka audu sistēmas', 0),
(45, 'Cilvēka bioloģija', 1),
(45, 'Cilvēka uzbūve', 0);


-- Sports
INSERT INTO questions (topic_id, question_text) VALUES
(4, 'Kur notika 2008. gada Olimpiskās spēles?'),
(4, 'Kāda ir FIFA Pasaules kausa spēļu sistēma?'),
(4, 'Kas ir visu laiku veiksmīgākais tenisa spēlētājs?'),
(4, 'Kā sauc slavenāko futbola komandu?'),
(4, 'Cik spēlētāji piedalās futbolā vienā komandā?'),
(4, 'Kurš ir visu laiku labākais NBA spēlētājs?'),
(4, 'Kā sauc pasaules slavenāko vieglatlēti?'),
(4, 'Kas ir pirmais un viens no slavenākajiem bokseriem?'),
(4, 'Kurš ir pasaules rekordists 100m sprintā?'),
(4, 'Cik sporta veidu ir Olimpiskajās spēlēs?'),
(4, 'Kāds ir futbola laukuma garums?'),
(4, 'Kas ir pasaules čempions šahā?'),
(4, 'Kurā gadā notika pirmās Ziemas Olimpiskās spēles?'),
(4, 'Kas ir pasaules rekordists peldēšanā?'),
(4, 'Kura komanda ir ieguvusi visvairāk NBA titulus?');

-- Atbildes sportam
INSERT INTO answers (question_id, answer_text, is_correct) VALUES
(46, 'Tokijā', 1),
(46, 'Pekinā', 0),
(46, 'Parīzē', 0),
(46, 'Londonā', 0),

(47, 'A grupu turnīrs', 0),
(47, 'Knock-out sistēma', 1),
(47, 'Vairākas grupas', 0),
(47, 'Visas komandas izspēlē katra ar katru', 0),

(48, 'Roger Federer', 1),
(48, 'Novaks Džokovičs', 0),
(48, 'Rafael Nadals', 0),
(48, 'Serena Viljams', 0),

(49, 'Manchester United', 1),
(49, 'Barcelona', 0),
(49, 'Real Madrid', 0),
(49, 'Bayern Munich', 0),

(50, '11', 1),
(50, '12', 0),
(50, '10', 0),
(50, '9', 0),

(51, 'LeBron James', 1),
(51, 'Michael Jordan', 0),
(51, 'Kobe Bryant', 0),
(51, 'Shaquille O\'Neal', 0),

(52, 'Usain Bolt', 1),
(52, 'Michael Phelps', 0),
(52, 'Carl Lewis', 0),
(52, 'Yohan Blake', 0),

(53, 'Muhammad Ali', 1),
(53, 'Mike Tyson', 0),
(53, 'George Foreman', 0),
(53, 'Joe Frazier', 0),

(54, 'Usain Bolt', 1),
(54, 'Tyson Gay', 0),
(54, 'Asafa Powell', 0),
(54, 'Justin Gatlin', 0),

(55, '33', 0),
(55, '34', 1),
(55, '35', 0),
(55, '40', 0),

(56, '100 m', 0),
(56, '120 m', 0),
(56, '90 m', 0),
(56, '85 m', 1),

(57, 'Māksla', 0),
(57, 'Bokss', 1),
(57, 'Futbols', 0),
(57, 'Basketbols', 0),

(58, '1924', 0),
(58, '1925', 1),
(58, '1914', 0),
(58, '1912', 0),

(59, 'Michael Phelps', 1),
(59, 'Ian Thorpe', 0),
(59, 'Caeleb Dressel', 0),
(59, 'Ryan Lochte', 0);


-- Māksla
INSERT INTO questions (topic_id, question_text) VALUES
(5, 'Kas ir slavens gleznotājs, kas radījis „Monu Lizu”?'),
(5, 'Kurš komponēja „Pērs Gints”?'),
(5, 'Kā sauc mākslu no kaulu, metāla un citiem materiāliem?'),
(5, 'Kas ir „Cilvēka dzīvība”?)'),
(5, 'Kas ir “Pateons”?'),
(5, 'Kurš rakstījis „Roma bija mana pilsēta”?') ;
-- Atbildes Mākslai

INSERT INTO answers (question_id, answer_text, is_correct) VALUES
(60, 'Leonardo da Vinci', 1),
(60, 'Vincent van Gogh', 0),
(60, 'Pablo Picasso', 0),
(60, 'Claude Monet', 0),

(61, 'Edvard Grieg', 1),
(61, 'Ludwig van Beethoven', 0),
(61, 'Johannes Brahms', 0),
(61, 'Wolfgang Amadeus Mozart', 0),

(62, 'Skulptūra', 1),
(62, 'Glezniecība', 0),
(62, 'Grafika', 0),
(62, 'Fotogrāfija', 0),

(63, 'Francis Bacon', 0),
(63, 'Michelangelo', 1),
(63, 'Pablo Picasso', 0),
(63, 'Andy Warhol', 0),

(64, 'Panteons', 1),
(64, 'Kolizejs', 0),
(64, 'Romiešu Tempļi', 0),
(64, 'Vatikāns', 0),

(65, 'Marcus Aurelius', 1),
(65, 'Augustus', 0),
(65, 'Julius Caesar', 0),
(65, 'Nero', 0);
