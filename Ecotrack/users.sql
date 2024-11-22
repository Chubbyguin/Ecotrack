CREATE TABLE users (
   userid int(10) unsigned NOT NULL AUTO_INCREMENT,
   email varchar(100) NOT NULL,
   last_name varchar(100) NOT NULL,
   first_name varchar(100) NOT NULL,
   lvl int(10) unsigned NOT NULL,
   points int(10) unsigned NOT NULL,
   badges JSON DEFAULT NULL,
   challenges_complete JSON DEFAULT NULL,
   good_categories JSON DEFAULT NULL,
   bad_categories JSON DEFAULT NULL,
   bad_subjects JSON DEFAULT NULL,
   PRIMARY KEY (userid)
);

INSERT INTO users (
    email, last_name, first_name, lvl, points, badges, challenges_complete, good_categories, bad_categories, bad_subjects
) VALUES
    ('johndoe@gmail.com','Doe','John', 1, 0,
        '[]',
        '[]',
        '["purchasing", "energy", "waste", "transportation", "diet"]',
        '[]',
        '[]'
    ),
    ('janesmith@gmail.com','Smith','Jane', 1, 0, 
        '["badge1", "badge4"]', 
        '["challenge1", "challenge3"]', 
        '["energy", "transportation", "waste"]', 
        '["purchasing", "diet"]',
        '["minimal_packaging","local_food","home_growing"]'
    );
