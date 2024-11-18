<?php
    $q1 = "";
    $q2 = "";
    $q3 = "";
    $q4 = "";
?>

<h3>Please fill out the form</h3>
<form id="addForm" name="addForm" action="active_logger.php" method="post" onsubmit="return validate(this);">
   <fieldset>
      <div class="formData">

         <!-- Question 1 -->
         <label class="field" for="question1"><?php echo $q1; ?></label>
         <div class="value">
            <select name="title" id="title">
               <option value="Option 1">Option 1</option>
               <option value="Option 2">Option 2</option>
               <option value="Option 3">Option 3</option>
               <option value="Option 4">Option 4</option>
            </select>
         </div>

         <!-- Question 2 -->
         <label class="field" for="question2"><?php echo $q2; ?></label>
         <div class="value">
            <select name="year" id="year">
               <option value="2020">2020</option>
               <option value="2021">2021</option>
               <option value="2022">2022</option>
               <option value="2023">2023</option>
            </select>
         </div>

         <!-- Question 3 -->
         <label class="field" for="question3"><?php echo $q3; ?></label>
         <div class="value">
            <select name="category" id="category">
               <option value="Action">Action</option>
               <option value="Drama">Drama</option>
               <option value="Comedy">Comedy</option>
               <option value="Horror">Horror</option>
            </select>
         </div>

         <!-- Question 4 -->
         <label class="field" for="question4"><?php echo $q4; ?></label>
         <div class="value">
            <select name="rating" id="rating">
               <option value="G">G</option>
               <option value="PG">PG</option>
               <option value="PG-13">PG-13</option>
               <option value="R">R</option>
            </select>
         </div>

         <input type="submit" value="Save" id="save" name="save" />
      </div>
   </fieldset>
</form>
