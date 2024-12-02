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

/* 
ALGORITHM: A bad subject is defined as any subject < 0, a neutral subject is defined as any subject = 0, and a good subject is defined
as any subject > 0. For the bad subjects, propagate at MOST four random tips and AT LEAST zero.

NOTES: user_id, email, last_name, first_name, password are self-explanatory. lvl (level) MUST BE default set to 1 and 
points MUST BE default set to 0 when a user signs up for an account, badges and completed_challenges MUST also be EMPTY.
For category_scores, it lists the five total categories and all subjects in it. The subjects are the ones that hold tips, so
they must hold the value, (all MUST BE default set to 0 when user signs up).

CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) UNIQUE NOT NULL,
    last_name VARCHAR(100),
    first_name VARCHAR(100),
    password VARCHAR(255) NOT NULL,
    lvl int(10) unsigned NOT NULL,
    points int(10) unsigned NOT NULL,
    badges JSON DEFAULT '[]',
    completed_challenges JSON DEFAULT '[]',
    category_scores JSON DEFAULT '{
        "purchasing": {
            "public_transportation": 0,
            "fuel_efficiency": 0,
            "carpooling": 0,
            "active_transport": 0,
            "electric_vehicles": 0
        },
        "energy": {
            "efficient_appliances": 0,
            "power_management": 0,
            "energy_monitoring": 0,
            "renewable_energy": 0,
            "temperature_control": 0
        },
        "waste": {
            "recycling_habits": 0,
            "reusable_items": 0,
            "plastic_reduction": 0,
            "composting": 0,
            "hazardous_waste": 0
        },
        "transportation": {
            "public_transportation": 0,
            "fuel_efficiency": 0,
            "carpooling": 0,
            "active_transport": 0,
            "electric_vehicles": 0
        },
        "diet": {
            "plant_based_diet": 0,
            "local_food": 0,
            "food_waste": 0,
            "home_growing": 0,
            "animal_products": 0
        }
    }'
);

INSERT INTO users (email, last_name, first_name, password, is_active, is_verified) 
VALUES (
    'johndoe@gmail.com',
    'Doe',
    'John',
    'johndoepassword',
    1,
    0
);
*/