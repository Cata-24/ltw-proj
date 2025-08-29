<?php
require_once('../database/services-class.php');
function drawCategory($category, $services) { 
    $maxPrice = 0;
    foreach ($services as $service) {
        if ($service->price > $maxPrice) {
            $maxPrice = $service->price;
        }
    }
?>
<main>
    <section class="parallax-section">
        <img src="../docs/_ (4).jpeg" class="img-category" alt="category image">
        <h2><?= htmlspecialchars($category) ?></h2>
    </section>
    <div class="search-container">
        <i class="fas fa-search search-icon"></i>
        <input type="text" class="search-input-c" placeholder="Search...">
    </div>
    <div class="filters-box">
        <div class="slider">
            <div class="range-name">Rating Range</div>
            <div class="range-slider" id="rating-slider">
                <span class="rangeValues" id="rating-values"></span>
                <input
                    value="0"
                    min="0"
                    max="5"
                    step="1"
                    type="range"
                    class="rating-input"
                />
                <input
                    value="5"
                    min="0"
                    max="5"
                    step="1"
                    type="range"
                    class="rating-input"
                />
            </div>
        </div>
        <div class="slider">
            <div class="range-name">Price Range</div>
            <div class="range-slider" id="price-slider">
                <span class="rangeValues" id="price-values"></span>
                <input
                    value="0"
                    min="0"
                    max="<?= $maxPrice ?>"
                    step="5"
                    type="range"
                    class="price-input"
                />
                <input
                    value="1000"
                    min="0"
                    max="<?= $maxPrice ?>"
                    step="5"
                    type="range"
                    class="price-input"
                />
            </div>
        </div>
        <div class="filter-options">
            <label>Sort by Price:
                <select id="sort-price">
                    <option value="">None</option>
                    <option value="asc">Low to High</option>
                    <option value="desc">High to Low</option>
                </select>
            </label>
            <label>Sort by Rating:
                <select id="sort-rating">
                    <option value="">None</option>
                    <option value="asc">Low to High</option>
                    <option value="desc">High to Low</option>
                </select>
            </label>
        </div>
        <button class="filter" onclick="clearFilters()">Clear Filters</button>
    </div>
    <div class="services-box" id="services-box">
        <?php foreach ($services as $service) drawService($service); ?>
    </div>

    <script>
    const section = document.querySelector('.parallax-section');
    const text = document.querySelector('h2');
    window.addEventListener('scroll', () => {
        let offset = window.scrollY;
        text.style.transform = `translateY(${offset * 0.8}px)`;
    });

    document.addEventListener('DOMContentLoaded', () => {
        const sortPriceSelect = document.getElementById('sort-price');
        const sortRatingSelect = document.getElementById('sort-rating');
        const servicesBox = document.getElementById('services-box');
        const sliders = document.querySelectorAll('.rating-input');
        const priceSliders = document.querySelectorAll('.price-input');
        const rangeDisplay = document.getElementById("rating-values");
        const range1Display = document.getElementById("price-values");
        const searchInput = document.querySelector('.search-input-c');

        function getSliderValues(sliders) {
            let val1 = parseFloat(sliders[0].value);
            let val2 = parseFloat(sliders[1].value);
            if (val1 > val2) [val1, val2] = [val2, val1];
            return [val1, val2];
        }

        function updateRangeDisplay() {
            const [minRating, maxRating] = getSliderValues(sliders);
            const [minPrice, maxPrice] = getSliderValues(priceSliders);
            rangeDisplay.textContent = `${minRating} - ${maxRating}`;
            range1Display.textContent = `${minPrice} - ${maxPrice}`;
        }

        function applyFilters() {
            const sortByPrice = sortPriceSelect.value;
            const sortByRating = sortRatingSelect.value;
            const [minRating, maxRating] = getSliderValues(sliders);
            const [minPrice, maxPrice] = getSliderValues(priceSliders);
            const searchValue = searchInput.value.toLowerCase();

            const services = Array.from(document.querySelectorAll('.service'));

            services.forEach(service => {
                const rating = parseFloat(service.dataset.rating);
                const price = parseFloat(service.dataset.price);
                const name = service.querySelector('.name-service')?.textContent.toLowerCase() || '';
                const freelancer = service.querySelector('.name-freelancer')?.textContent.toLowerCase() || '';

                const matchesSearch = name.includes(searchValue) || freelancer.includes(searchValue);
                const matchesRating = rating >= minRating && rating <= maxRating;
                const matchesPrice = price >= minPrice && price <= maxPrice;

                const visible = matchesSearch && matchesRating && matchesPrice;
                service.style.display = visible ? 'flex' : 'none';
            });

            const visible = services.filter(service => service.style.display !== 'none');

            visible.sort((a, b) => {
                if (sortByPrice) {
                    const pa = parseFloat(a.dataset.price);
                    const pb = parseFloat(b.dataset.price);
                    return sortByPrice === 'asc' ? pa - pb : pb - pa;
                }
                if (sortByRating) {
                    const ra = parseFloat(a.dataset.rating);
                    const rb = parseFloat(b.dataset.rating);
                    return sortByRating === 'asc' ? ra - rb : rb - ra;
                }
                return 0;
            });

            visible.forEach(service => servicesBox.appendChild(service));
        }

        sortPriceSelect.addEventListener('change', () => {
            sortRatingSelect.value = '';
            applyFilters();
        });

        sortRatingSelect.addEventListener('change', () => {
            sortPriceSelect.value = '';
            applyFilters();
        });

        sliders.forEach(slider => {
            slider.addEventListener('input', () => {
                updateRangeDisplay();
                applyFilters();
            });
        });

        priceSliders.forEach(slider => {
            slider.addEventListener('input', () => {
                updateRangeDisplay();
                applyFilters();
            });
        });

        searchInput.addEventListener('input', () => {
            applyFilters();
        });

        updateRangeDisplay();
        applyFilters();

        window.clearFilters = function () {
            sortPriceSelect.value = '';
            sortRatingSelect.value = '';
            sliders[0].value = 0;
            sliders[1].value = 5;
            priceSliders[0].value = 0;
            priceSliders[1].value = 1000;
            searchInput.value = '';
            updateRangeDisplay();
            applyFilters();
        };
    });
</script>

</main>
<?php } ?>

<?php
function drawService($service) {
    $id = $service->id; ?>
    <div
        id="service-<?= $id ?>"
        class="service"
        data-price="<?= htmlspecialchars($service->price) ?>"
        data-rating="<?= $service->getRating() ?>">
        
        <section class="wrapper" data-service-id="<?= $id ?>">
            <?php foreach($service->getImages() as $image) {?>
                <div class="mySlides-<?= $id ?> fade">
                    <img src="../docs/service/<?=$service->id?>-img-<?=$image->id?>.<?=$image->extension?>" class="img-service">
                </div>
            <?php } ?>
            <i class="fa-solid fa-arrow-left button" id="prev" onclick="plusSlides(-1, <?= $id ?>)"></i>
            <i class="fa-solid fa-arrow-right button" id="next" onclick="plusSlides(1, <?= $id ?>)"></i>
        </section>

        <a class="name-service" href="../viewer/service.php?serviceID=<?=$service->id?>"><?= htmlspecialchars($service->name) ?></a>
        <div class="rating-freelancer"><?= $service->getRating() ?>★</div>
        <div class="price-service"><?= htmlspecialchars($service->price) ?>$</div>
        <img src="../docs/fundo/11.gif" class="img-freelancer">
        <div class="name-freelancer"><?= htmlspecialchars($service->getFreelancer()->name) ?></div>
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

