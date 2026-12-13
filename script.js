document.addEventListener("DOMContentLoaded", () => {
    // 1. SECRET KEYBOARD SHORTCUT FOR ADMIN (Ctrl + Shift + A)
    // Keeps Admin Panel hidden from normal users, quick access for you
    document.addEventListener("keydown", (e) => {
        if (e.ctrlKey && e.shiftKey && (e.key === "A" || e.key === "a")) {
            e.preventDefault();
            window.location.href = "admin.php";
        }
    });

    // 2. INSTANT LIVE SEARCH & CATEGORY FILTERING (articles.php)
    const searchInput = document.getElementById("liveSearchInput");
    const categoryLinks = document.querySelectorAll(".category-filter");
    const articleCards = document.querySelectorAll(".article-card");
    const sectionHeading = document.getElementById("sectionHeading");
    const noResultsMsg = document.getElementById("noResultsMsg");

    let activeCategory = "ALL";

    function filterArticles() {
        if (!articleCards.length) return;
        const query = searchInput ? searchInput.value.toLowerCase().trim() : "";
        let visibleCount = 0;

        articleCards.forEach((card) => {
            const title = card.getAttribute("data-title").toLowerCase();
            const content = card.getAttribute("data-content").toLowerCase();
            const category = card.getAttribute("data-category");

            const matchesCategory = (activeCategory === "ALL" || category === activeCategory);
            const matchesSearch = (title.includes(query) || content.includes(query));

            if (matchesCategory && matchesSearch) {
                card.style.display = "flex";
                visibleCount++;
            } else {
                card.style.display = "none";
            }
        });

        if (noResultsMsg) {
            noResultsMsg.style.display = visibleCount === 0 ? "block" : "none";
        }
    }

    if (searchInput) {
        searchInput.addEventListener("input", filterArticles);
    }

    if (categoryLinks.length) {
        categoryLinks.forEach((link) => {
            link.addEventListener("click", (e) => {
                e.preventDefault();
                categoryLinks.forEach((l) => l.classList.remove("active-cat"));
                link.classList.add("active-cat");

                activeCategory = link.getAttribute("data-cat");
                if (sectionHeading) {
                    sectionHeading.textContent = activeCategory === "ALL" ? "Latest Articles" : activeCategory;
                }
                filterArticles();
            });
        });
    }

    // 3. READING PROGRESS BAR (view_article.php)
    const progressBar = document.getElementById("readingProgress");
    if (progressBar) {
        window.addEventListener("scroll", () => {
            const scrollTop = window.scrollY;
            const docHeight = document.documentElement.scrollHeight - window.innerHeight;
            const scrollPercent = docHeight > 0 ? (scrollTop / docHeight) * 100 : 0;
            progressBar.style.width = scrollPercent + "%";
        });
    }

    // 4. ADMIN PANEL: AUTO READ-TIME & WORD COUNTER
    const contentBox = document.getElementById("articleContent");
    const readTimeInput = document.getElementById("readTimeInput");
    const wordCountBadge = document.getElementById("wordCountBadge");

    if (contentBox && readTimeInput) {
        contentBox.addEventListener("input", () => {
            const text = contentBox.value.trim();
            const words = text ? text.split(/\s+/).length : 0;
            const minutes = Math.max(1, Math.ceil(words / 200)); // ~200 words per minute

            readTimeInput.value = minutes + " min read";
            if (wordCountBadge) {
                wordCountBadge.textContent = `${words} words • ~${minutes} min read`;
            }
        });
    }

    // 5. ADMIN PANEL: LIVE IMAGE PREVIEW (FILE UPLOAD OR URL)
    const imageFileInput = document.getElementById("imageFileInput");
    const imageUrlInput = document.getElementById("imageUrlInput");
    const imagePreview = document.getElementById("imagePreview");

    if (imageFileInput && imagePreview) {
        imageFileInput.addEventListener("change", (e) => {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = (event) => {
                    imagePreview.src = event.target.result;
                    imagePreview.style.display = "block";
                };
                reader.readAsDataURL(file);
            }
        });
    }

    if (imageUrlInput && imagePreview) {
        imageUrlInput.addEventListener("input", () => {
            const url = imageUrlInput.value.trim();
            if (url) {
                imagePreview.src = url;
                imagePreview.style.display = "block";
            } else {
                imagePreview.style.display = "none";
            }
        });
    }

    // 6. AUTO-DISMISS ALERT TOAST AFTER 4 SECONDS
    const alertBox = document.querySelector(".alert");
    if (alertBox) {
        setTimeout(() => {
            alertBox.style.transition = "opacity 0.5s ease";
            alertBox.style.opacity = "0";
            setTimeout(() => alertBox.remove(), 500);
        }, 4000);
    }
});