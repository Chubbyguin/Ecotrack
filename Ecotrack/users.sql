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

 PLANNING THE STYLE OF THE SQL FILE!

    ('johndoe@gmail.com','Doe','John', 'johndoepassword', 1, 0,
        '[]', BADGES
        '[]', CHALLENGES COMPLETE
        [ 
        'purchasing' --> [
            'public_transportation' --> 0, 
            'fuel_efficiency' --> 0,
            'carpooling' --> 0,
            'active_transport' --> 0,
            'electric_vehicles' --> 0
        ],
        'energy' --> [
            'efficient_appliances' --> 0,
            'power_management' --> 0, 
            'energy_monitoring' --> 0,
            'renewable_energy' --> 0,
            'temperature_control' --> 0
        ],
        'waste' --> [
            'recycling_habits' --> 0,
            'reusable_items' --> 0,
            'plastic_reduction' --> 0,
            'composting' --> 0,
            'hazardous_waste' --> 0
        ],
        'transportation' --> [
            'public_transportation' --> 0,
            'fuel_efficiency' --> 0,
            'carpooling' --> 0, 
            'active_transport' --> 0,
            'electric_vehicles' --> 0
        ],
        'diet' --> [
            'plant_based_diet' --> 0,
            'local_food' --> 0,
            'food_waste' --> 0,
            'home_growing' --> 0,
            'animal_products' --> 0
        ]
        ], CATEGORIES SCORE
    ),

    ALGORITHM: IF THE BAD SUBJECT FOR ANY OF THESE IS LESS THAN 0, RECCOMMEND A TIP, IF ITS NEUTRAL OR HIGHER THAN 0, RECOMMEND NOTHING
    IF ALL SUBJECTS ARE GOOD, SIMPLY SAY 'YOU ARE GOOD'!
*/