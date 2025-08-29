<?php function drawProfile($user) { ?>
<main>
  <img src="../docs/<?=$user->picture?>" alt="profile picture" class="img-profile">
  
 
  <form id="uploadForm" action="../action/upload_picture.php" method="POST" enctype="multipart/form-data">
    <input type="file" id="fileInput" name="profile_picture" style="display: none;" accept="image/*" onchange="document.getElementById('uploadForm').submit();">
    <label for="fileInput" class="button-1">Edit Profile Picture</label>
  </form>


  <button class="button-3" id="edit-toggle"><i class="fas fa-pencil-alt"></i></button>


  <form class="details-container" id="profile-form" action="../action/edit_profile.php" method="post">
    <div class="box-details">
      <div class="details">Name</div>
      <h5 class="view-mode"><?=htmlspecialchars($user->name)?></h5>
      <input type="text" name="name" class="edit-mode input" value="<?=htmlspecialchars($user->name)?>" style="display:none">
    </div>

    <div class="box-details">
      <div class="details">Username</div>
      <h5 class="view-mode"><?=htmlspecialchars($user->username)?></h5>
      <input type="text" name="username" class="edit-mode input" value="<?=htmlspecialchars($user->username)?>" style="display:none">
    </div>

    <div class="box-details">
      <div class="details">Email</div>
      <h5 class="view-mode"><?=htmlspecialchars($user->email)?></h5>
      <input type="email" name="email" class="edit-mode input" value="<?=htmlspecialchars($user->email)?>" style="display:none">
    </div>

    <div class="box-details">
      <div class="details">Password</div>
      <h5 class="view-mode">*******</h5>
      <input type="password" name="password" class="edit-mode input" placeholder="New password (optional)" style="display:none">
    </div>

    <div class="savechanges-container">
      <div class="edit-mode" style="display: none;">
        <button type="submit" class="logout-button" >Save changes</button>
      </div>
    </div>
  </form>


   <div class="box">
        <div class="line">
            <div class="filters-name" data-filter="pending">PENDING REQUESTS</div>
            <div class="filters-name" data-filter="progress">CURRENT REQUESTS</div>
            <div class="filters-name" data-filter="completed">FINISHED REQUESTS</div>
        </div>
        <div class="items-box">
            <?php foreach($user->getMadeRequests() as $request) { ?>
                <div class="items" data-status='<?=$request->status?>'>
                    <a href="../viewer/request.php?action=follow-request&objectID=<?=$request->id?>">
                        <i class="fas fa-envelope"></i>
                    </a>
                    <a href="../viewer/service.php?serviceID=<?=$request->getService()->id?>" class="elements"><strong><?=htmlspecialchars($request->getService()->name)?></strong></a>
                    <div class="elements"><?=htmlspecialchars($request->getService()->owner)?></div>
                </div>
            <?php } ?>
        </div>
    </div>

    <script>

      const originalDisplays = new Map();

      document.querySelectorAll('.items').forEach(item => {
        const computedDisplay = getComputedStyle(item).display;
        originalDisplays.set(item, computedDisplay);
      });

      document.querySelectorAll('.filters-name').forEach(filter => {
        filter.addEventListener('click', () => {
          const selectedStatus = filter.getAttribute('data-filter');
      
            document.querySelectorAll('.items').forEach(item => {
              const itemStatus = item.getAttribute('data-status');

              item.style.display = (itemStatus === selectedStatus) ? originalDisplays.get(item) : 'none';
            });
        });
      });
    </script>

 
    <form action="../action/logout.php" method="post">
      <div class="logout-container">
        <button type="submit" class="logout-button">Logout</button>
      </div>
    </form>

  
  <script>
    const toggleBtn = document.getElementById('edit-toggle');
    const viewElems = document.querySelectorAll('.view-mode');
    const editElems = document.querySelectorAll('.edit-mode');

    toggleBtn.addEventListener('click', () => {
      viewElems.forEach(el => el.style.display = 'none');
      editElems.forEach(el => el.style.display = 'block');
    });
  </script>
</main>
<?php } ?>

