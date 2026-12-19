-- Import once into the empty database selected in phpMyAdmin.
SET NAMES utf8mb4;

CREATE TABLE users (
    user_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nickname VARCHAR(40) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('member','reviewer') NOT NULL DEFAULT 'member',
    default_visibility ENUM('private','review') NOT NULL DEFAULT 'private',
    anonymous_default BOOLEAN NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE themes (
    theme_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(30) NOT NULL UNIQUE,
    description VARCHAR(500),
    sort_order SMALLINT UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE memories (
    memory_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    author_id INT UNSIGNED NOT NULL,
    theme_id INT UNSIGNED NOT NULL,
    title VARCHAR(90) NOT NULL,
    before_text TEXT,
    changed_text TEXT,
    remains_text TEXT,
    object_status ENUM('kept','lost','destroyed','remembered_only','unknown') NOT NULL,
    memory_source ENUM('experienced','family','uncertain') NOT NULL,
    photo_path VARCHAR(255), -- photos supplied with the website
    photo_data MEDIUMBLOB,   -- optional upload, removed with the memory
    anonymous_display BOOLEAN NOT NULL DEFAULT 1,
    visibility ENUM('private','in_review','public') NOT NULL DEFAULT 'private',
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (author_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (theme_id) REFERENCES themes(theme_id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE memory_notes (
    note_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    memory_id INT UNSIGNED NOT NULL,
    note_text TEXT NOT NULL,
    memory_source ENUM('experienced','family','uncertain') NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (memory_id) REFERENCES memories(memory_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE saved_memories (
    user_id INT UNSIGNED NOT NULL,
    memory_id INT UNSIGNED NOT NULL,
    saved_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id, memory_id),
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (memory_id) REFERENCES memories(memory_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE reviews (
    review_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    memory_id INT UNSIGNED NOT NULL,
    reviewer_id INT UNSIGNED,
    decision ENUM('approve','return_private') NOT NULL,
    reviewed_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (memory_id) REFERENCES memories(memory_id) ON DELETE CASCADE,
    FOREIGN KEY (reviewer_id) REFERENCES users(user_id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE feedback (
    feedback_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    memory_id INT UNSIGNED,
    kind ENUM('contact','privacy','report') NOT NULL,
    message VARCHAR(1200) NOT NULL,
    status ENUM('open','handled') NOT NULL DEFAULT 'open',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (memory_id) REFERENCES memories(memory_id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- The two fictional authors cannot log in. No default reviewer is created.
INSERT INTO users (user_id, nickname, email, password_hash, role) VALUES
(1, 'Robin', 'author-1@example.invalid', '!', 'member'),
(2, 'Ellis', 'author-2@example.invalid', '!', 'member');

INSERT INTO themes (theme_id, name, description, sort_order) VALUES
(1, 'Table', 'A table, some cups, the sounds before a meal. Memories of eating together.', 1),
(2, 'Doorway', 'Door handles, knocking, the moment of being welcomed home.', 2),
(3, 'Letters', 'Letter paper, handwriting and the blank last line. Speaking across a distance.', 3);

INSERT INTO memories
(memory_id, author_id, theme_id, title, before_text, changed_text, remains_text,
 object_status, memory_source, photo_path, anonymous_display, visibility, created_at, updated_at) VALUES
(1, 1, 1, 'The Enamel Cup Missing from the Table',
 'Mother says Grandma always left a last mouthful of water. After breakfast the blue-rimmed enamel cup sat on the corner of the table.',
 'When the family left, nobody thought to pack the cup.',
 'Mother still remembers the sound of its rim touching the plate.',
 'unknown', 'family', 'story-cup-ring.jpg', 1, 'public', '2026-10-20', '2026-10-22'),
(2, 2, 2, 'Knock Twice Before Entering',
 'The key is right there in my pocket, yet every time I reach home I still knock twice. Someone inside would turn the radio down and walk slowly to the door.',
 'Our new flat has a bell that rings in every room.',
 'The pause between the knocks is exactly the same.',
 'remembered_only', 'experienced', 'story-door.jpg', 0, 'public', '2026-10-23', '2026-10-24'),
(3, 1, 3, 'The Blank Line at the End of a Letter',
 'My aunt always left the last line of a letter blank. At dinner, whenever someone thought of something new, she would spread the paper on her knee and add a sentence.',
 'After the family separated, the address changed several times. The biscuit tin that held the letters vanished during a move.',
 'My uncle remembers one small line crowded against the paper edge. The scallions by the window had grown again.',
 'lost', 'family', 'story-drawer.jpg', 1, 'public', '2026-10-25', '2026-10-26'),
(6, 2, 3, 'Blue Writing Paper',
 'We took turns writing on thin blue paper. I could see the lines on the other side even before I turned the page.',
 'The letters stopped coming.', 'One blue sheet remains, folded into four.',
 'kept', 'experienced', NULL, 0, 'public', '2026-11-09', '2026-11-10');

INSERT INTO memory_notes (memory_id, note_text, memory_source, created_at) VALUES
(3, 'Asked uncle again at the weekend. He says the tin was red, with a picture of biscuits on the lid.', 'family', '2026-10-25 20:40');
