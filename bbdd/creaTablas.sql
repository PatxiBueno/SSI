SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS final_games;
DROP TABLE IF EXISTS final_companies;
DROP TABLE IF EXISTS final_genres;
DROP TABLE IF EXISTS final_games_genres;
DROP TABLE IF EXISTS final_games_companies;

SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE IF NOT EXISTS final_games (
    game_id INT PRIMARY KEY,
    game_name VARCHAR(255),
    game_summary TEXT,
    game_release DATE,
    game_rating DECIMAL(6,4),
    game_rating_count INT,
    fecha_ultima_edicion DATE
);

CREATE TABLE IF NOT EXISTS final_companies (
    company_id INT PRIMARY KEY,
    company_name VARCHAR(255),
    parent_id INT,
    FOREIGN KEY (parent_id) REFERENCES final_companies(company_id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS final_genres (
    genre_id INT PRIMARY KEY,
    genre_name VARCHAR(255)
);

CREATE TABLE IF NOT EXISTS final_games_genres (
    game_id INT,
    genre_id INT,
    PRIMARY KEY (game_id, genre_id),
    FOREIGN KEY (game_id) REFERENCES final_games(game_id) ON DELETE CASCADE,
    FOREIGN KEY (genre_id) REFERENCES final_genres(genre_id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS final_games_companies (
    game_id INT,
    company_id INT,
    PRIMARY KEY (game_id, company_id),
    FOREIGN KEY (game_id) REFERENCES final_games(game_id) ON DELETE CASCADE,
    FOREIGN KEY (company_id) REFERENCES final_companies(company_id) ON DELETE CASCADE
);