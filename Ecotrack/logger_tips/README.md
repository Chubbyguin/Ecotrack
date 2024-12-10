# **Activity Logger and Sustainability Tips 📝**

## **Overview**
The activity logger and sustainability tips work hand in hand. Users will answer 5 questions in the activity logger, and once they click "YES, submit", their scores
for a particular subject and/or category will change, which will influence how their sustainability tips will look. 

---

## **In Detail: The Activity Logger**
- **Files/Folders**: The files involved in the activity logger are: activity_logger.css, activity_logger.html, getUserInfo.php, logger_controller.js, logger_controller2.js,
questionBank.js, and updateScores.php. It also uses the images directory.

- **Explanation**: The activity logger first uses the common header and interactable menu applied on every page in EcoTrack. Then, it greets users upon entry with
a welcome message that breaks down some ground rules (the main one being honesty!). Then, it calls upon JavaScript to get 1 random question from 1 random category for
a total of 5 questions. Note that there HAS TO be one question from every category. Users can go back to or to any question using the navigation arrows. After they
submit, they are thanked as their responses get sent to updateScores.php. In this php file, each answer is worth a specific number of points ranging from -50 to 50.
In every question, the format for choices goes like this: the leftmost (or worst) choice is worth -50 points, then -25, then 25, then the rightmost (or best) choice is worth 50 points.

---

## **In Detail: Sustainability Tips**
- **Files/Folders**: The files involved in sustainability tips are: sustainability_tips.css, sustainability_tips.php, tips_controller.js, allTips.js. It also uses
the tips-images directory.

- **Explanation**: Sustainability tips first use the common header and interactable menu applied on every page in EcoTrack. Then, right upon entry, it displays
three tips. The main idea is that it's grabbing the 3 LOWEST scores BELOW 0 from the SQL database. Of course, there could be a case where there are only 2, 1, or 0
scores below 0; this is fine. It will simply display whatever is available. If nothing (0) is available, it will specifically say "You have no tips. Great job!".

---
