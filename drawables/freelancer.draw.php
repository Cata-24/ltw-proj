<?php
require_once('../database/services-class.php');
require_once('../database/accounts-class.php');
require_once('../database/requests-class.php');
require_once('../action/aux_funcs.php');

function drawFreelancerSpace($select, $freelancer) {
    if ($select != 'profile' && $select!='offer' && $freelancer->id != getUserId())
        $select = 'profile';
    ?>


    <section id="sub-header">
        <a href="../viewer/freelancer-space.php?select=profile&freelancer=<?=$freelancer->id?>" id="fl-profile" <?=$select == "profile" ? 'selected' : ''?>>MY PROFILE</a>
        <a href="../viewer/freelancer-space.php?select=offer&freelancer=<?=$freelancer->id?>" id="my-offers" <?=$select == "offer" ? 'selected' : ''?>>MY OFFERS</a>
        <?php if ($freelancer->id == getUserId()) { ?>
            <a href="../viewer/freelancer-space.php?select=request&freelancer=<?=$freelancer->id?>" id="my-requests" <?=$select == "request" ? 'selected' : ''?>>MY REQUESTS</a>
            <a href="../viewer/freelancer-space.php?select=add-offer&freelancer=<?=$freelancer->id?>" id="add-offer" <?=$select == "add" ? 'selected' : ''?>>ADD OFFER</a>
        <?php } ?>
    </section>

    <?php
        if ($select == 'offer') drawOffers($freelancer);
        else if ($select == 'profile') drawFlProfile($freelancer);
        else if ($select == 'request') drawRequests($freelancer);
        else if ($select == 'add-offer') drawAddOffer();
    ?>

<?php } ?>

<?php function drawFlProfile($freelancer) { ?>
    <section id="freelancer-profile">
        <button id="edit-fl-profile"><i class="fas fa-pencil-alt"></i></button>
        <div id="pic-container">
            <img id="prof-pic" src="../docs/<?=$freelancer->picture?>" alt="Profile picture of <?=$freelancer->name?>">
        </div>
        <div id="small-info">
            <h2 id="fl-name"><?=$freelancer->name?></h2>
            <p id="fl-email"><?=$freelancer->email?></p>
            <div id="fl-specials">
                <p id="fl-temp">SPECIALTIES</p>
                <ul class="spec-list real-mode">
                    <?php foreach ($freelancer->getSkills() as $skill) { ?>
                        <li><?=$skill?></li>
                    <?php } ?>
                </ul>

                <div class="edit-skills edit-mode">
                <?php
                    $skills = $freelancer->getSkills();
                 foreach (getCategories() as $category) { 
                    if (in_array($category->name, $skills)) {?>
                        <div class="skill-list">
                            <input type="checkbox" name="skills[]" value="<?=$category->id?>" checked>
                            <?=$category->name?>
                        </div>
                    <?php } else {?>
                        <div class="skill-list">
                            <input type="checkbox" name="skills[]" value="<?=$category->id?>">
                            <?=$category->name?>
                        </div>
                    <?php }} ?>
                </div>
            </div>
        </div>
    </section>

    <div class="fl-bio">
        <h3 id="about-me">ABOUT ME</h3>
        <p id="full-bio" class="real-mode">
            <?=$freelancer->bio?>
        </p>
        <textarea id="edit-bio" name="bio" class="edit-mode"></textarea>
    </div>
    
    <script>
        var edit_mode = false;

        const button = document.getElementById("edit-fl-profile");

        button.addEventListener("click", () => {
        edit_mode = !edit_mode;
        if (!edit_mode) {
            const bio = document.querySelector("#edit-bio").value;
            const checkedSkills = Array.from(document.querySelectorAll('input[name="skills[]"]:checked'))
            .map(input => {
                const categoryId = input.value;
                const cat_name = input.nextSibling.textContent.trim();
                return {categoryId, cat_name};
            });

        const formData = new FormData();
        formData.append('bio', bio);
        checkedSkills.forEach(({ categoryId }) => {formData.append('skills[]', categoryId);});

        fetch('../action/edit_fl_profile.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(result => {
            console.log("Server response:", result);

            document.querySelector("#full-bio").textContent = bio;
            const list = document.querySelector(".spec-list");
            list.innerHTML = "";

            checkedSkills.forEach(({categoryId, cat_name}) => {
                const li = document.createElement("li");
                li.textContent = cat_name;
                list.appendChild(li);
            });
        })
        .catch(error => {
            console.error("Error saving profile:", error);
        });
        } else {
            document.querySelector("#edit-bio").value = document.querySelector("#full-bio").textContent.trim();
        }

        const realModeElements = document.querySelectorAll(".real-mode");
        const editModeElements = document.querySelectorAll(".edit-mode");

        realModeElements.forEach(el => {
            el.style.display = el.style.display === "none" ? "" : "none";
        });

        editModeElements.forEach(el => {
            el.style.display = el.style.display === "none" ? "" : "none";
        });

        });

        document.addEventListener("DOMContentLoaded", () => {
            const editModeElements = document.querySelectorAll(".edit-mode");
            editModeElements.forEach(el => {
            el.style.display = "none";
            });
        });
    </script>
<?php } ?>


<?php function drawOffers($freelancer) { ?>
    <div class="offers-box">
        <?php foreach ($freelancer->getOffers() as $service) { ?>
            <div class="offer">
                <section class="wrapper" data-service-id="<?= $service->id ?>">
                    <?php foreach($service->getImages() as $image) {?>
                        <div class="mySlides-<?= $service->id ?> fade">
                            <img src="../docs/service/<?=$service->id?>-img-<?=$image->id?>.<?=$image->extension?>" class="img-service">
                        </div>
                    <?php } ?>
                    <i class="fa-solid fa-arrow-left button" id="prev" onclick="plusSlides(-1, <?= $service->id ?>)"></i>
                    <i class="fa-solid fa-arrow-right button" id="next" onclick="plusSlides(1, <?= $service->id ?>)"></i>
                </section>
                <a id="offer-link" href="../viewer/service.php?serviceID=<?=$service->id?>">
                    <div class="name-offer"><?= $service->name ?></div>
                </a>
                <div class="price-offer"><?= $service->price ?>$</div>
                <div class="category-offer"><?=$service->getCategory()?></div>
            </div>
        <?php } ?>
    </div>
    <script>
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

<?php function drawRequests($freelancer) { ?>
    <section class="fl-requests">
        <h2 class="req-sub-title">PENDING</h2>
        <?php foreach ($freelancer->getRequests() as $request) {
            if ($request->status == 'pending') {
            drawSingleRequest($request);
            } ?>
        <?php } ?>
        <h2 class="req-sub-title">PROGRESS:</h2>
        <?php foreach ($freelancer->getRequests() as $request) {
            if ($request->status == 'progress') {
            drawSingleRequest($request);
            } ?>
        <?php } ?>
        <h2 class="req-sub-title">COMPLETED:</h2>
        <?php foreach ($freelancer->getRequests() as $request) {
            if ($request->status == 'completed') {
            drawSingleRequest($request);
            } ?>
        <?php } ?>
    </section>
<?php } ?>

<?php function drawSingleRequest($request) { 
    $service = $request->getService();
    ?>
    <div class="single-request">
    <section class="wrapper" data-service-id="<?= $service->id ?>">
                    <?php foreach($service->getImages() as $image) {?>
                        <div class="mySlides-<?= $service->id ?> fade">
                            <img src="../docs/service/<?=$service->id?>-img-<?=$image->id?>.<?=$image->extension?>" class="img-service-1">
                        </div>
                    <?php } ?>
                    <i class="fa-solid fa-arrow-left button" id="prev-1" onclick="plusSlides(-1, <?= $service->id ?>)"></i>
                    <i class="fa-solid fa-arrow-right button" id="next-1" onclick="plusSlides(1, <?= $service->id ?>)"></i>
                </section>
        <div class="small-container">
            <h3 id="service-request" style="width: 80%;"><a class=".clean-link" style="text-decoration: none; color: #a7322c;" href="../viewer/request.php?action=follow-request&objectID=<?=$request->id?>"><?=$service->name?></a></h3>
            <h2 id="user-request" style="text-align:right;"><?=$request->getUser()->name?></h2>
        </div>
    </div>
    <script>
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

<?php function drawAddOffer() { ?>
        <form method="post" action="../action/add_freelancer_offer.php" class="form-1" enctype="multipart/form-data">
        <div class="section-1">
        <div class="f">
        <label for="name">Name:</label>
        <input type="text" id="name" name="name" placeholder="Please insert the name of your offer" required>
        <label for="desc">Description:</label>
        <textarea id="desc" name="desc" rows="3" placeholder="Make a little description about your offer" required></textarea>
        <label for="price">Price:</label>
        <input type="text" id="price" name="price" style="text-align:left;" placeholder="Please insert the price of your offer" required>
        <label for="delivery time">Delivery Time:</label>
        <input type="text" id="delivery time" name="delivery-time" placeholder="Please insert the delivery time of your offer" required>
        <label for="skills">Category:</label><br>
            <div class="check">
            <?php foreach (getCategories() as $category) { ?>
                <div>
                <input type="radio" name="category" value="<?=$category->id?>"><?=$category->name?>
                </div><br>
            <?php } ?>
            </div>
        </div>
        </div>
            <input type="file" name="files[]" multiple>
            <button class="button-1"type="submit">Submit Offer</button>
        </form>
<?php } ?>