<?php
require_once('../action/aux_funcs.php');


function drawBecomeFreelancer() {?>
   


      <main>
        <section class="newfreelancer-form">
          <h1>Become Our New Freelancer</h1>

          <form method="post" action="../action/become_freelancer.php">
            <label for="bio">Description:</label>
            <textarea id="bio" name="bio" rows="3" placeholder="Talk a little about you"
             required></textarea>

            <label for="skills">Skills:</label><br>
            <?php foreach (getCategories() as $category) { ?>
              <div class="list">
                <div style="padding-right: 25%;">
                  <input type="checkbox" name="skills[]" value="<?=$category->id?>"><?=htmlspecialchars($category->name)?>
                </div>
              </div><br>
            <?php } ?>
            <button type="submit">Submit Request</button>
          </form>
        </section>
      </main>



<?php } ?>