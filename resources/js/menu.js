const menuData = {
    academics: {
        label: "PROGRAMMES",
        columns: [
            {
                heading: "Programmes",
                links: [
                    { label: "Certificate", url: "#certificate" },
                    { label: "Foundation", url: "#foundation" },
                    { label: "Undergraduate", url: "#diploma" },
                    { label: "Professional", url: "#hnd" },
                    { label: "Ministry Programs", url: "#undergraduate" },
                    { label: "Postgraduate", url: "#postgraduate" }
                ]
            },
            {
                heading: "Faculties",
                links: [
                    { label: "Management, Humanities & Social Sciences", url: "/faculty-of-management" },
                    { label: "Computing & Technology", url: "/faculty-of-computing" },
                    { label: "Faculty of Graduate Studies", url: "/postgraduate-courses" },
                    { label: "International Programmes", url: "/international-studies" }
                ]
            },
            {
                heading: "Study Areas",
                links: [
                    { label: "Business & Management", url: "/department-of-management" },
                    { label: "Accounting & Finance", url: "#accounting" },
                    { label: "Computing & IT", url: "/department-of-computing" },
                    { label: "English & Languages", url: "/department-of-languages" },
                    { label: "Tourism & Hospitality", url: "#tourism" },
                    { label: "Applied Science", url: "#science" }
                ]
            }
        ],
        feature: {
            label: "Find Your Future",
            title: "Find the right programme",
            text: "Add your qualifications and discover programmes you may be eligible for.",
            type: "eligibilityFinder"
        }
    },
    about: {
        label: "ABOUT",
        columns: [
            { heading: "Saegis", links: [{ label: "Overview", url: "#about-saegis" }, { label: "Vision & Mission", url: "#vision-mission" }] },
            { heading: "Leadership", links: [{ label: "Top Management", url: "/vicechancellor-message" }, { label: "Governing Council", url: "#governing-council" }] },
            { heading: "Academic Community", links: [{ label: "Key Academics", url: "#key-academics" }, { label: "Visiting Lecturers", url: "#visiting-lecturers" }] }
        ]
    },
    campus: {
        label: "LIFE AT SAEGIS",
        columns: [
            { heading: "Life at Saegis", links: [{ label: "News & Events", url: "#news-events" }, { label: "Clubs & Societies", url: "#clubs" }, { label: "Student Forum", url: "#forum" }] },
            { heading: "Student Support", links: [{ label: "Career Guidance", url: "#career-guidance" }, { label: "Student Services", url: "#student-services" }] },
            { heading: "Global Opportunities", links: [{ label: "International Opportunities", url: "#international" }] }
        ]
    },
    studyAbroad: { label: "STUDY ABROAD", url: "https://saegis.ac.lk/studyabroad" },
    research: {
        label: "RESEARCH",
        columns: [
            { heading: "Research", links: [{ label: "SURS", url: "#surs" }] },
            { heading: "Knowledge", links: [{ label: "Journals", url: "#journals" }, { label: "Publications", url: "#publications" }, { label: "Conferences", url: "#conferences" }] },
            { heading: "Research Community", links: [{ label: "Research Areas", url: "#research-areas" }, { label: "Researchers", url: "#researchers" }] }
        ]
    },
    resources: {
        label: "RESOURCES",
        columns: [
            { heading: "Information", links: [{ label: "FAQs", url: "#faqs" }, { label: "Downloads", url: "#downloads" }] },
            { heading: "Academic", links: [{ label: "Academic Calendar", url: "#calendar" }] },
            { heading: "Students", links: [{ label: "Student Resources", url: "#student-resources" }] }
        ]
    }
};

document.addEventListener("DOMContentLoaded", function () {
    const desktopNav = document.getElementById("desktopNav");
    const mobileNav = document.getElementById("mobileNav");
    const mobileToggle = document.getElementById("mobileToggle");

    if (!desktopNav) return;

    // 1. POPULATE DESKTOP NAV
    Object.entries(menuData).forEach(([key, menu]) => {
        const li = document.createElement("li");
        li.className = "nav-item";

        // Plain link (no dropdown)
        if (menu.url) {
            li.innerHTML = `<a href="${menu.url}" class="contact-link">${menu.label}</a>`;
            desktopNav.appendChild(li);
            return;
        }

        const featureHtml = menu.feature ? createFeature(menu.feature) : "";

        li.innerHTML = `
            <button class="nav-button" aria-expanded="false">
                ${menu.label}
                <span class="arrow">▾</span>
            </button>
            <div class="mega-menu">
                <div class="mega-inner">
                    <div class="mega-grid">
                        ${createColumns(menu.columns)}
                        ${featureHtml}
                    </div>
                </div>
            </div>
        `;
        desktopNav.appendChild(li);
    });

    // Add Desktop Contact & Apply Buttons
    const contactLi = document.createElement("li");
    contactLi.innerHTML = `<a href="#contact" class="contact-link">CONTACT</a>`;
    desktopNav.appendChild(contactLi);

    const applyLi = document.createElement("li");
    applyLi.innerHTML = `<a href="#" class="apply-button" data-bs-toggle="modal" data-bs-target="#registerModal">APPLY NOW</a>`;
    desktopNav.appendChild(applyLi);

    // 2. POPULATE VERTICAL MOBILE NAV
    if (mobileNav) {
        let mobileHtml = `<ul class="mobile-menu-list">`;
        Object.entries(menuData).forEach(([key, menu]) => {
            // Plain link (no dropdown)
            if (menu.url) {
                mobileHtml += `<li class="mobile-item"><a href="${menu.url}" class="mobile-direct-link">${menu.label}</a></li>`;
                return;
            }

            const mobileFeatureHtml = menu.feature ? `<div class="mobile-feature-wrapper">${createFeature(menu.feature)}</div>` : "";

            mobileHtml += `
                <li class="mobile-item">
                    <button class="mobile-item-btn" type="button">
                        <span>${menu.label}</span>
                        <span class="mobile-arrow">▾</span>
                    </button>
                    <div class="mobile-dropdown">
                        ${createMobileVerticalColumns(menu.columns)}
                        ${mobileFeatureHtml}
                    </div>
                </li>
            `;
        });

        mobileHtml += `
            <li class="mobile-item"><a href="#contact" class="mobile-direct-link">CONTACT</a></li>
            <li class="mobile-item mobile-apply-wrapper">
                <a href="#" class="apply-button mobile-apply-btn" data-bs-toggle="modal" data-bs-target="#registerModal">APPLY NOW</a>
            </li>
        </ul>`;

        mobileNav.innerHTML = mobileHtml;
    }

    // 3. DESKTOP DROPDOWN INTERACTIONS (Hides Hero Text on Open)
    const navItems = desktopNav.querySelectorAll(".nav-item");
    navItems.forEach(item => {
        const button = item.querySelector(".nav-button");
        if (!button) return;

        button.addEventListener("click", function (e) {
            e.stopPropagation();
            const isOpen = item.classList.contains("open");

            // Close all open dropdowns
            navItems.forEach(i => i.classList.remove("open"));

            if (!isOpen) {
                item.classList.add("open");
                document.body.classList.add("desktop-menu-active"); // Hide hero overlay text
            } else {
                document.body.classList.remove("desktop-menu-active"); // Restore hero text
            }
        });
    });

    // Close menu & restore hero text when clicking outside
    document.addEventListener("click", () => {
        navItems.forEach(i => i.classList.remove("open"));
        document.body.classList.remove("desktop-menu-active");
    });

    // 4. MOBILE HAMBURGER TOGGLE
    if (mobileToggle && mobileNav) {
        mobileToggle.addEventListener("click", function (e) {
            e.stopPropagation();
            const isOpen = mobileNav.classList.toggle("open");
            mobileToggle.classList.toggle("active");
            mobileToggle.setAttribute("aria-expanded", isOpen);

            // Toggle body class to hide hero text on mobile
            document.body.classList.toggle("mobile-menu-active", isOpen);
        });
    }

    // 5. MOBILE ACCORDION
    const mobileBtns = document.querySelectorAll(".mobile-item-btn");
    mobileBtns.forEach(btn => {
        btn.addEventListener("click", function () {
            const parent = this.parentElement;
            const isOpen = parent.classList.contains("open");
            document.querySelectorAll(".mobile-item").forEach(i => i.classList.remove("open"));
            if (!isOpen) parent.classList.add("open");
        });
    });

    // 6. QUALIFICATION BUTTON SELECTION TOGGLE
    document.addEventListener("click", function (e) {
        const btn = e.target.closest(".qualification-btn");
        if (!btn) return;
        btn.classList.toggle("active");
    });
});

function createColumns(columns) {
    return columns.map(col => `
        <div class="mega-column">
            <div class="mega-heading">${col.heading}</div>
            <div class="mega-links">
                ${col.links.map(link => `<a href="${link.url}">${link.label}</a>`).join("")}
            </div>
        </div>
    `).join("");
}

function createMobileVerticalColumns(columns) {
    return columns.map(col => `
        <div class="mobile-vertical-group">
            <div class="mobile-subheading">${col.heading}</div>
            <div class="mobile-vertical-links">
                ${col.links.map(link => `<a href="${link.url}">${link.label}</a>`).join("")}
            </div>
        </div>
    `).join("");
}

function createFeature(feature) {
    if (!feature || typeof feature !== "object" || Object.keys(feature).length === 0) {
        return "";
    }

    if (feature.type === "eligibilityFinder") {
        return `
            <div class="mega-column programme-finder-column">
                <div class="feature-panel programme-finder-panel">
                    <div class="feature-label">${feature.label || ''}</div>
                    <h3>${feature.title || ''}</h3>
                    <p class="finder-description">${feature.text || ''}</p>
                    <div class="finder-field">
                        <label>Add your qualifications</label>
                        <div class="qualification-buttons">
                            <button type="button" class="qualification-btn active" data-qualification="al">
                                <span class="qualification-short">A/L</span>
                                <span class="qualification-name">Advanced Level</span>
                            </button>
                            <button type="button" class="qualification-btn" data-qualification="ol">
                                <span class="qualification-short">O/L</span>
                                <span class="qualification-name">Ordinary Level</span>
                            </button>
                            <button type="button" class="qualification-btn" data-qualification="foundation">
                                <span class="qualification-short">FND</span>
                                <span class="qualification-name">Foundation</span>
                            </button>
                        </div>
                    </div>
                    <button type="button" class="finder-button" id="findEligibleProgrammes">
                        FIND ELIGIBLE PROGRAMMES <span>→</span>
                    </button>
                </div>
            </div>
        `;
    }

    if (feature.title) {
        return `
            <div class="mega-column">
                <div class="feature-panel">
                    <div class="feature-label">${feature.label || ''}</div>
                    <h3>${feature.title || ''}</h3>
                    <p>${feature.text || ''}</p>
                    <a href="${feature.url || '#'}" class="feature-button">${feature.button || 'Explore'} →</a>
                </div>
            </div>
        `;
    }

    return "";
}