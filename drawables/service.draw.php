<?php
require_once('../database/services-class.php');
require_once('../action/aux_funcs.php');


function drawService($service) { ?>
    <main>
        <section>
            <div>
            <section class="wrapper" data-service-id="<?= $service->id ?>">
            <?php foreach($service->getImages() as $image) {?>
                <div class="mySlides-<?= $service->id ?> fade">
                    <img src="../docs/service/<?=$service->id?>-img-<?=$image->id?>.<?=$image->extension?>" class="service-image">
                </div>
            <?php } ?>
            <i class="fa-solid fa-arrow-left button" id="prev" onclick="plusSlides(-1, <?= $service->id ?>)"></i>
            <i class="fa-solid fa-arrow-right button" id="next" onclick="plusSlides(1, <?= $service->id ?>)"></i>
        </section>
        <h2 class="service-name"><?= htmlspecialchars($service->name); ?></h2>
            </div>
        <div>
        <div class="desc-aval">
            <div class="service-wrapper">
                <div class="service-title">Freelancer:</div>
                <a class="fl-redirect" style="text-decoration: none" href="../viewer/freelancer-space.php?freelancer=<?=$service->getFreelancer()->id?>"><h4><?= htmlspecialchars($service->getFreelancer()->name); ?></h4></a>
            </div>
            <div class="service-wrapper">
                <div class="service-title">Rating:</div>
                <h4><?= htmlspecialchars($service->getRating()); ?>/5</h4>
            </div>
            <div class="service-wrapper">
                <div class="service-title">Description:</div>
                <h4><?= nl2br(htmlspecialchars($service->description)); ?></h4>
            </div>
        </div>

    <section class="service-info">
    <h6><strong>Price: <?= htmlspecialchars($service->price) ?>$</strong></h6>
    <h6><strong>Delivery Time: <?= htmlspecialchars($service->delivTime) ?> days</strong></h6>

    <div style="margin-top: 10px;">
        <?php if (getUserId() == $service->owner): ?>
            <form method="get" action="../viewer/edit_service.php">
                <input type="hidden" name="serviceID" value="<?= $service->id ?>">
                <button type="submit">Edit Service</button>
            </form>
        <?php else: ?>
            <form method="get" action="../viewer/request.php">
                <input type="hidden" name="action" value="add-request">
                <input type="hidden" name="objectID" value="<?= $service->id ?>">
                <button type="submit">Make a request</button>
            </form>
        <?php endif; ?>
    </div>
    </section>

    </div>
    <div>
    <div class="comments-box">
    <div class="comments-title">Comments</div>

    <div class="comments-list">
        <?php foreach ($service->getComments() as $comment) { ?>
            <div class="comments">
                <div class="comments-line">
                    <div class="comments-name"><?=getUserById($comment->userId)->name?></div>
                    <div class="comments-rating"><?=$comment->rating?>/5</div>
                </div>
                <h7><?=htmlspecialchars($comment->text)?></h7>
            </div>
        <?php } ?>
    </div>

    <div class="comment-input">
        <input type="text" placeholder="Leave a comment..." class="comment-text" />
        <select class="comment-rating">
            <option value="" disabled selected>0-5</option>
            <option value="1">1</option>
            <option value="2">2</option>
            <option value="3">3</option>
            <option value="4">4</option>
            <option value="5">5</option>
        </select>
        <button type="button">Send</button>
    </div>
    </div>
    </div>
</section>
</main>
<script>
    document.querySelector('.comment-input button').addEventListener('click', () => {
        const text = document.querySelector('.comment-text').value.trim();
        const rating = document.querySelector('.comment-rating').value;
        const serviceId = <?= $service->id ?>;

        fetch('../action/check_user_comment.php?service=<?=$service->id?>')
            .then(res => res.text())
            .then(hasCommented => {
                if (hasCommented.trim() === "true") {
                    alert("You've already submitted a review.");
                    return;
                }

                if (text && rating) {
                    const formData = new FormData();
                    formData.append('text', text);
                    formData.append('rating', rating);
                    formData.append('service', serviceId);

                    fetch(`../action/save_comment.php`, {
                        method: 'POST',
                        body: formData
                    })

                    .then(response => response.text())
                    .then(data => {
                        const newComment = document.createElement('div');
                        newComment.classList.add('comments');
                        const lineDiv = document.createElement('div');
                        lineDiv.classList.add('comments-line');
                        const nameDiv = document.createElement('div');
                        nameDiv.classList.add('comments-name');
                        nameDiv.textContent = 'You';
                        lineDiv.appendChild(nameDiv);

                        const ratingDiv = document.createElement('div');
                        ratingDiv.classList.add('comments-rating');
                        ratingDiv.textContent = `${rating}/5`; 
                        lineDiv.appendChild(ratingDiv);

                        newComment.appendChild(lineDiv);

                        const textElem = document.createElement('p'); 
                        textElem.textContent = text;
                        newComment.appendChild(textElem);

                        document.querySelector('.comments-list').appendChild(newComment);
                        document.querySelector('.comment-text').value = '';
                        document.querySelector('.comment-rating').value = '';
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Failed to save comment.');
                    });
                } else {
                    alert('Please enter a comment and select a rating.');
                }
            })
            .catch(error => {
                console.error('Check error:', error);
                alert('Could not verify comment status.');
            });
    });
    const slideIndices = {};

    function plusSlides(n, serviceId) {
        if (!(serviceId in slideIndices)) slideIndices[serviceId] = 1;
        showSlides(slideIndices[serviceId] += n, serviceId);
    }

    function showSlides(n, serviceId) {
        let slides = document.getElementsByClassName("mySlides-" + serviceId);
        if (!slides || slides.length === 0) return;

        if (n > slides.length) slideIndices[serviceId] = 1;
        if (n < 1) slideIndices[serviceId] = slides.length;

        for (let i = 0; i < slides.length; i++) {
            slides[i].style.display = "none";
        }

        slides[slideIndices[serviceId] - 1].style.display = "block";
    }

    document.addEventListener("DOMContentLoaded", () => {
        document.querySelectorAll(".wrapper").forEach(wrapper => {
            const serviceId = wrapper.dataset.serviceId;
            slideIndices[serviceId] = 1;
            showSlides(1, serviceId);
        });
    });
        
</script>
<?php } ?>


<?php function drawEditService($service) { ?>
<main class="edit-service-container">
    <form class="service-delete" method="POST" action="../action/delete_service.php">
        <input type="hidden" name="serviceID" value="<?=$service->id?>">
        <button class="delete-button" type="submit"><i class="fas fa-trash-alt"></i></button>
    </form>
  <form method="POST" action="../action/updated_service.php" enctype="multipart/form-data" class="edit-service-content">
    <div class="edit-service-form">
      <h1 style="color: black;">Edit Service: <?= htmlspecialchars($service->name) ?></h1>
      <input type="hidden" name="id" value="<?= $service->id ?>">

      <label>
        Name:
        <input type="text" name="name" value="<?= htmlspecialchars($service->name) ?>">
      </label>
      <label>
        Description:
        <textarea name="description"><?= htmlspecialchars($service->description) ?></textarea>
      </label>
      <label>
        Price:
        <input type="number" name="price" step="0.01" value="<?= htmlspecialchars($service->price) ?>">
      </label>
      <label>
        Delivery Time (days):
        <input type="number" name="delTime" value="<?= htmlspecialchars($service->delivTime) ?>">
      </label>

      <label>
        Add New Images:
        <input type="file" name="files[]" multiple>
      </label>

      <button type="submit" class="save-btn">Save Changes</button>
    </div>

    <section class="current-images">
      <h3>Current Images:</h3>
      <?php foreach ($service->getImages() as $image) { ?>
        <div class="img-box">
          <img src="../docs/service/<?= $service->id ?>-img-<?= $image->id ?>.<?= $image->extension ?>" class="img-preview">
          <label>
            <input type="checkbox" name="delete_images[]" value="<?= $image->id ?>"> Delete
          </label>
        </div>
      <?php } ?>
    </section>
  </form>
</main>

<?php } ?>







