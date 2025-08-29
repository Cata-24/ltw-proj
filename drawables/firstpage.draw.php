<?php
require_once('../action/aux_funcs.php');
function drawFirstpage() {?>

    <main>
        <section class="parallax-section">
            <div class="parallax-content">
              <h2 class="our">FIND WHAT YOU</h2>
              <h2 class="services">NEED</h2>
            </div>
        </section>
            <div class="slider">
                <div class="wrapper">
                    <img src="../docs/fundo/11.gif" class="img-slide" alt="first gif" >
                    <img src="../docs/fundo/22.gif" class="img-slide" alt="second gif">
                    <img src="../docs/fundo/33.gif" class="img-slide" alt="third gif">
                    <img src="../docs/fundo/44.gif" class="img-slide" alt="fourth gif">
                    <img src="../docs/fundo/55.gif" class="img-slide" alt="fifth gif">
                    <img src="../docs/fundo/66.gif" class="img-slide" alt="sixth gif">
                    <img src="../docs/fundo/11.gif" class="img-slide" alt="first gif">
                    <img src="../docs/fundo/22.gif" class="img-slide" alt="second gif">
                    <img src="../docs/fundo/33.gif" class="img-slide" alt="third gif">
                    <img src="../docs/fundo/44.gif" class="img-slide" alt="fourth gif">
                    <img src="../docs/fundo/11.gif" class="img-slide" alt="first gif" >
                    <img src="../docs/fundo/22.gif" class="img-slide" alt="second gif">
                    <img src="../docs/fundo/33.gif" class="img-slide" alt="third gif">
                    <img src="../docs/fundo/44.gif" class="img-slide" alt="fourth gif">
                    <img src="../docs/fundo/55.gif" class="img-slide" alt="fifth gif">
                </div>
            </div>
          <div class="card-container">
            <?php foreach (getCategories() as $category) { ?>
                <a href="../viewer/category.php?category=<?=$category->id?>">
                    <div class="card">
                        <h3><?=htmlspecialchars($category->name)?></h3>
                    </div>
                </a>
            <?php } ?>
        </div>
        <script>
            const our = document.querySelector('.our');
            const services = document.querySelector('.services')
            window.addEventListener('scroll', () => {
                let offset = window.scrollY;
                our.style.transform = `translateY(${offset * 0.2}px)`;
                services.style.transform = `translateY(${offset * 0.3}px)`;
            });
        </script>
    </main>

<?php } ?>