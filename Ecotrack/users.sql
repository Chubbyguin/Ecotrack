CREATE TABLE users (
   'userid' int(10) unsigned NOT NULL AUTO_INCREMENT,
   'last_name' varchar(100) NOT NULL,
   'first_name' varchar(100) NOT NULL,
   'lvl' int(10) unsigned NOT NULL,
   'points' int(10) unsigned NOT NULL,
   `badges` JSON DEFAULT NULL,
   `challenges_complete` JSON DEFAULT NULL,
   `good_categories` JSON DEFAULT NULL,
   `bad_categories` JSON DEFAULT NULL,
   PRIMARY KEY (userid)
);

INSERT INTO users (
    last_name, first_name, lvl, points, badges, challenges_complete, good_categories, bad_categories
) VALUES
    ('Doe', 'John', 1, 0,
        '["badge1", "badge2", "badge3"]',
        '["challenge1", "challenge2"]',
        '["recycling", "energy"]',
        '["transport, diet"]'
    ),

    ('Smith', 'Jane', 1, 0, 
        '["badge1", "badge4"]', 
        '["challenge1", "challenge3"]', 
        '["energy", "transportation"]', 
        '["water", "electricity"]'
    );
