$(function () {
    const $carousel = $("#carousel");
    if (!$carousel.length || typeof carouselSlides === "undefined") return;

    let currentIndex = 0;
    let timerId;

    function renderSlide(index) {
        const slide1 = carouselSlides[index];
        const slide2 = carouselSlides[(index + 2)%carouselSlides.length];

        $("#image-1").attr("src", slide1.image);
        $("#link-1").attr("href", slide1.link).text(slide1.text);
        $("#image-2").attr("src", slide2.image);
        $("#link-2").attr("href", slide2.link).text(slide2.text);

    }

    function goToSlide(step) {
        currentIndex = (currentIndex + step + carouselSlides.length) % carouselSlides.length;
        renderSlide(currentIndex);
    }

    function restartAutoplay() {
        clearInterval(timerId);
        timerId = setInterval(function () {
            goToSlide(1);
        }, 3000);
    }

    $carousel.on("click", "#next-slide", function () {
        goToSlide(1);
        restartAutoplay();
    });

    $carousel.on("click", "#prev-slide", function () {
        goToSlide(-1);
        restartAutoplay();
    });

    renderSlide(currentIndex);
    restartAutoplay();
});