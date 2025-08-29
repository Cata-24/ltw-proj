<?php
require_once(__DIR__ . '/../action/check_session.php');

function drawheader($stylesheet) { ?>
    <!DOCTYPE html>
<html lang="en">
<head>
  <title>first page</title>
  <link rel="stylesheet" href="../css/general.css">
  <link rel="stylesheet" href=<?=$stylesheet?>>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <header>
        <a class="logo" href="../viewer/firstpage.php">
            <h1 class="title">My</h1>
            <h1 class="title">Website</h1>
        </a>
        <div class="right">
        <div class="top-row-1">
            <?php if (isAdmin())  { ?>
                <a href="../viewer/admin.php" class="page_admin">
                <span>A</span><span>D</span><span>M</span><span>I</span><span>N</span>
                </a>
            <?php } ?>

            <?php if (getRole() == 'freelancer')  { ?>
                <a href="../viewer/freelancer-space.php?freelancer=<?=getUserId()?>" class="page_freelancer">
                <span>F</span><span>R</span><span>E</span><span>E</span><span>L</span><span>A</span><span>N</span><span>A</span><span>C</span><span>E</span><span>R</span><span>&nbsp;</span><span>S</span><span>P</span><span>A</span><span>C</span><span>E</span>
                </a>
            <?php } else { ?>
                <a href="../viewer/becomefreelancer.php" class="page_freelancer">
                <span>B</span><span>E</span><span>C</span><span>O</span><span>M</span><span>E</span><span>&nbsp;</span><span>A</span><span>&nbsp;</span><span>F</span><span>R</span><span>E</span><span>E</span><span>L</span><span>A</span><span>N</span><span>C</span><span>E</span><span>R</span>
                </a>
            <?php } ?>
        </div>
            <a href="../viewer/profile.php" class="page_profile">    
                <span>P</span><span>R</span><span>O</span><span>F</span><span>I</span><span>L</span><span>E</span>
            </a>
        </div>
    </header>
<?php } ?>

<?php function drawFooter() { ?>
    <footer class="footer">
        <div class="footer-content">
            <p>&copy; 2025 MyWebsite. All rights reserved.</p>
            <p>Made By: Catarina Bastos, Nuno Costa, Vasco Gonçalves</p>
        </div>
    </footer>
    <?php drawMessage(); ?>
</body>
<script>
  window.addEventListener('DOMContentLoaded', () => {
    const message = document.querySelector('.message');

    if (message && (message.classList.contains('success') || message.classList.contains('error'))) {
      setTimeout(() => {
        message.style.opacity = '0'; 
        setTimeout(() => {
          message.style.display = 'none';
        }, 1000);
      }, 5000); 
    }
  });
</script>


</html>

<?php } ?>


<?php function drawMessage() { 
    foreach (getMessages() as $msg) {
        if ($msg['status'] == "success") { ?>
            <div class="message success"><?=$msg['content']?></div>
       <?php } else if ($msg['status'] == "error") { ?>
            <div class="message error"><?=$msg['content']?></div>
        <?php } 
    }
}
?>