document.addEventListener("DOMContentLoaded", () => {
    // 1. SECRET KEYBOARD SHORTCUT FOR GOV ADMIN (Ctrl + Shift + A)
    document.addEventListener("keydown", (e) => {
        if (e.ctrlKey && e.shiftKey && (e.key === "A" || e.key === "a")) {
            e.preventDefault();
            window.location.href = "gov_admin.php";
        }
    });

    // 2. INSTANT TOPIC SIDEBAR & SEARCH FILTERING (gov_insights.php)
    const topicLinks = document.querySelectorAll(".gov-topic-filter");
    const policyCards = document.querySelectorAll(".gov-policy-card");
    const searchInput = document.getElementById("govSearchInput");
    const headingEl = document.getElementById("govSectionHeading");
    const emptyMsg = document.getElementById("govEmptyMsg");

    let activeTopic = "ALL";

    function filterPolicies() {
        if (!policyCards.length) return;
        const query = searchInput ? searchInput.value.toLowerCase().trim() : "";
        let visible = 0;

        policyCards.forEach((card) => {
            const topic = card.getAttribute("data-topic");
            const title = card.getAttribute("data-title").toLowerCase();
            const summary = card.getAttribute("data-summary").toLowerCase();

            const matchTopic = (activeTopic === "ALL" || topic === activeTopic);
            const matchQuery = (title.includes(query) || summary.includes(query) || topic.toLowerCase().includes(query));

            if (matchTopic && matchQuery) {
                card.style.display = "flex";
                visible++;
            } else {
                card.style.display = "none";
            }
        });

        if (emptyMsg) {
            emptyMsg.style.display = visible === 0 ? "block" : "none";
        }
    }

    if (topicLinks.length) {
        topicLinks.forEach((link) => {
            link.addEventListener("click", (e) => {
                e.preventDefault();
                topicLinks.forEach((item) => item.classList.remove("active-cat"));
                link.classList.add("active-cat");

                activeTopic = link.getAttribute("data-topic");
                if (headingEl) {
                    headingEl.textContent = activeTopic === "ALL" ? "All Government Insights & Policies" : activeTopic;
                }
                filterPolicies();
            });
        });
    }

    if (searchInput) {
        searchInput.addEventListener("input", filterPolicies);
    }

    // 3. READING PROGRESS BAR (view_policy.php)
    const progressBar = document.getElementById("readingProgress");
    if (progressBar) {
        window.addEventListener("scroll", () => {
            const scrollTop = window.scrollY;
            const docHeight = document.documentElement.scrollHeight - window.innerHeight;
            const pct = docHeight > 0 ? (scrollTop / docHeight) * 100 : 0;
            progressBar.style.width = pct + "%";
        });
    }

    // 4. ADMIN LIVE IMAGE PREVIEW (gov_admin.php)
    const fileInput = document.getElementById("govImageFile");
    const urlInput = document.getElementById("govImageUrl");
    const previewImg = document.getElementById("govImagePreview");

    if (fileInput && previewImg) {
        fileInput.addEventListener("change", (e) => {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = (ev) => {
                    previewImg.src = ev.target.result;
                    previewImg.style.display = "block";
                };
                reader.readAsDataURL(file);
            }
        });
    }

    if (urlInput && previewImg) {
        urlInput.addEventListener("input", () => {
            const val = urlInput.value.trim();
            if (val) {
                previewImg.src = val;
                previewImg.style.display = "block";
            }
        });
    }

    // 5. AUTO-HIDE ALERT TOAST
    const alertBox = document.querySelector(".alert");
    if (alertBox) {
        setTimeout(() => {
            alertBox.style.transition = "opacity 0.5s ease";
            alertBox.style.opacity = "0";
            setTimeout(() => alertBox.remove(), 500);
        }, 4000);
    }
});