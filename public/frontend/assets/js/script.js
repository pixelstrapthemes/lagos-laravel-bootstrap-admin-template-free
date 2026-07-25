(function ($) {
  "use strict";

  function initializeShowMoreButtons() {
    const showMoreBtns = document.querySelectorAll('.show-more');

    showMoreBtns.forEach(showMoreBtn => {
      let isExpanded = false;

      // Find the section (class) the button belongs to
      const mainPage = showMoreBtn.closest('.main-page, .app-sec, .framework-sec, .feature-sec');
      if (!mainPage) {
        console.error('No valid parent section found for the show-more button.');
        return;
      }

      // Define how many items to show initially based on section
      let initialVisible = 6; // default

      if (mainPage.classList.contains('app-sec') || mainPage.classList.contains('framework-sec')) {
        initialVisible = 12;
      } else if (mainPage.classList.contains('feature-sec')) {
        initialVisible = 16;
      }

      function updateBoxes(showAll = false) {
        const rowDivs = mainPage.querySelectorAll('.row > div');

        rowDivs.forEach((div, index) => {
          if (showAll || index < initialVisible) {
            div.style.display = 'block';
          } else {
            div.style.display = 'none';
          }
        });

        if (rowDivs.length > initialVisible) {
          showMoreBtn.style.display = 'inline-flex';
          showMoreBtn.innerHTML = showAll
            ? '<span>Show Less <i class="fa fa-chevron-up ms-1"></i></span>'
            : '<span>Show More <i class="fa fa-chevron-down ms-1"></i></span>';
        } else {
          showMoreBtn.style.display = 'none';
        }
      }

      updateBoxes();

      showMoreBtn.addEventListener('click', () => {
        isExpanded = !isExpanded;
        updateBoxes(isExpanded);
      });

      // Observe dynamically added items
      const rowContainer = mainPage.querySelector('.row');
      if (rowContainer) {
        const observer = new MutationObserver(() => {
          updateBoxes(isExpanded);
        });
        observer.observe(rowContainer, { childList: true });
      }
    });
  }

  $(document).ready(function () {
    initializeShowMoreButtons();
  });
})(jQuery);
