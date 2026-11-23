class LogExpressionTable {
    constructor({ fetchUrl, exportUrl, csrfToken, classes, argumentLabel }) {
        this.fetchUrl = fetchUrl;
        this.exportUrl = exportUrl;
        this.csrfToken = csrfToken;
        this.classes = classes || [];
        this.argumentLabel = argumentLabel;

        this.allData = {};
        this.activeClass = null;
        this.page = 1;
        this.perPage = 25;
        this.examChanged = false;

        this.emoConfig = {
            angry: { icon: "angry", color: "danger" },
            disgust: { icon: "confused", color: "warning" },
            fear: { icon: "shocked", color: "secondary" },
            happy: { icon: "happy", color: "success" },
            neutral: { icon: "meh", color: "info" },
            sad: { icon: "sad", color: "primary" },
            surprise: { icon: "wink", color: "warning" },
        };

        this.$el = {
            classFilter: $("#classFilter"),
            uidFilter: $("#uidFilter"),
            typeFilter: $("#typeFilter"),
            sessionFilter: $("#sessionFilter"),
            attemptFilter: $("#attemptFilter"),
            searchInput: $("#searchInput"),
            btnSearch: $("#btnSearch"),
            btnExport: $("#btnExport"),
            exportText: $("#exportText"),
            exportLoading: $("#exportLoading"),
            exportAlert: $("#exportAlert"),
            exportAlertText: $("#exportAlertText"),
            loadingState: $("#loadingState"),
            mainContent: $("#mainContent"),
            emptyState: $("#emptyState"),
            classTabs: $("#classTabs"),
            tabsScroll: document.getElementById("tabsScroll"),
            tabPrev: document.getElementById("tabPrev"),
            tabNext: document.getElementById("tabNext"),
            statSiswa: $("#statSiswa"),
            statSesi: $("#statSesi"),
            statEmo: $("#statEmo"),
            statEmoPct: $("#statEmoPct"),
            tableTitle: $("#tableTitle"),
            tableBody: $("#tableBody"),
            showingInfo: $("#showingInfo"),
            paginationEl: $("#paginationEl"),
            perPageSelect: $("#perPageSelect"),
        };
    }

    // =========================================================
    // INIT
    // =========================================================
    init() {
        this.setupSelect2();
        this.bindEvents();

        if (this.classes.length === 0) {
            this.$el.loadingState.hide();
            this.$el.mainContent.hide();
            this.$el.emptyState.show();
            return;
        }

        const urlClass = new URLSearchParams(window.location.search).get(
            "class",
        );
        
        this.activeClass =
            urlClass && this.classes.includes(urlClass)
                ? urlClass
                : this.classes[0];

        this.$el.classFilter.val(this.activeClass).trigger("change.select2");
        this.renderClassTabs();
        this.$el.sessionFilter.val("1").trigger("change.select2");
        this.fetchData(this.activeClass);
    }

    setupSelect2() {
        this.$el.classFilter.select2({
            placeholder: "All Class",
            allowClear: true,
            width: "100%",
            minimumResultsForSearch: 0,
        });

        this.$el.uidFilter.select2({
            placeholder: "Exam",
            closeOnSelect: false,
        });
    }

    bindEvents() {
        // Ganti class dari dropdown -> reset Session ke 1
        this.$el.classFilter.on("change", () => {
            this.$el.sessionFilter.val("1").trigger("change.select2");
            this.onClassFilterChange();
        });

        this.$el.typeFilter.on("change", () =>
            this.onSimpleFilterChange("type"),
        );

        this.$el.sessionFilter.on("change", () =>
            this.onSimpleFilterChange("session"),
        );

        this.$el.attemptFilter.on("change", () =>
            this.onSimpleFilterChange("attempt"),
        );

        this.$el.uidFilter.on("change", () => {
            this.examChanged = true;
        });

        this.$el.uidFilter.on("select2:close", () => {
            if (this.examChanged) {
                this.examChanged = false;
                this.page = 1;
                this.fetchData(this.activeClass);
            }
        });

        this.$el.perPageSelect.on("change", (e) => {
            this.perPage = parseInt(e.target.value, 10);
            this.page = 1;
            this.renderTable();
        });

        this.$el.btnSearch.on("click", () => {
            this.page = 1;
            this.fetchData(this.activeClass);
        });

        this.$el.searchInput.on("keypress", (e) => {
            if (e.which === 13) {
                this.page = 1;
                this.fetchData(this.activeClass);
            }
        });

        this.$el.btnExport.on("click", () => this.exportData());

        this.$el.tabPrev.addEventListener("click", () => this.scrollTabs(-1));

        this.$el.tabNext.addEventListener("click", () => this.scrollTabs(1));

        this.$el.tabsScroll?.addEventListener("scroll", () =>
            this.updateArrows(),
        );
    }

    onClassFilterChange() {
        const selectedClass = this.$el.classFilter.val();

        this.page = 1;

        if (selectedClass) {
            this.activeClass = selectedClass;
            this.updateActiveTab();
            this.fetchData(selectedClass);
        } else {
            this.activeClass = this.classes.length > 0 ? this.classes[0] : null;
            this.updateActiveTab();
            if (this.activeClass) {
                this.fetchData(this.activeClass);
            } else {
                this.allData = {};
                this.renderTable();
            }
        }
    }

    onSimpleFilterChange(type) {
        if (type === "type") {
            this.$el.attemptFilter.toggle(
                this.$el.typeFilter.val() === "reading",
            );
        }

        this.page = 1;
        this.fetchData(this.activeClass);
    }

    // =========================================================
    // TABS
    // =========================================================
    renderClassTabs() {
        const $tabs = this.$el.classTabs.empty();
        if (this.classes.length === 0) return;

        this.classes.forEach((className) => {
            const isActive = className == this.activeClass;
            const $tab = $(`
                <li>
                    <a href="#"
                       class="ll-tab-link ${isActive ? "active" : ""}"
                       data-class="${className}">
                        <span>${className}</span>
                    </a>
                </li>
            `);

            $tab.find(".ll-tab-link").on("click", (e) => {
                e.preventDefault();
                const selectedClass = $(e.currentTarget).data("class");
                if (this.activeClass === selectedClass) return;

                // Ganti active class
                this.activeClass = selectedClass;
                this.page = 1;

                // Reset Session ke 1 SETIAP PINDAH TAB KELAS
                this.$el.sessionFilter.val("1").trigger("change.select2");

                // Update dropdown class
                this.$el.classFilter
                    .val(selectedClass)
                    .trigger("change.select2");

                // Update tab active
                this.updateActiveTab();

                // Fetch data untuk class baru
                this.fetchData(selectedClass);
            });

            $tabs.append($tab);
        });

        this.updateArrows();
    }

    updateActiveTab() {
        $("#classTabs .ll-tab-link").each((_, elm) => {
            const tabClass = $(elm).data("class");

            $(elm).toggleClass(
                "active",
                String(tabClass) === String(this.activeClass),
            );
        });

        this.updateArrows();
    }

    scrollTabs(dir) {
        if (!this.$el.tabsScroll) return;

        this.$el.tabsScroll.scrollBy({
            left: dir * 160,
            behavior: "smooth",
        });

        setTimeout(() => this.updateArrows(), 300);
    }

    updateArrows() {
        const el = this.$el.tabsScroll;
        if (!el) return;
        this.$el.tabPrev.disabled = el.scrollLeft <= 0;
        this.$el.tabNext.disabled =
            el.scrollLeft + el.clientWidth >= el.scrollWidth - 1;
    }

    getParams(selectedClass = null) {
        const params = new URLSearchParams();

        const cls =
            selectedClass || this.activeClass || this.$el.classFilter.val();

        const type = this.$el.typeFilter.val();
        const sess = this.$el.sessionFilter.val();
        const att = this.$el.attemptFilter.val();
        const q = this.$el.searchInput.val();
        const uids = this.$el.uidFilter.val();

        if (cls) {
            params.set("class", cls);
        }

        if (type) {
            params.set("type", type);
        }

        if (sess) {
            params.set("s", sess);
        }

        if (att) {
            params.set("attempt", att);
        }

        if (q) {
            params.set("q", q);
        }

        if (uids && uids.length > 0) {
            uids.forEach((v) => {
                params.append("uid[]", v);
            });
        }

        return params;
    }

    async fetchData(selectedClass = null) {
        const classToFetch =
            selectedClass ||
            this.activeClass ||
            this.$el.classFilter.val() ||
            (this.classes.length > 0 ? this.classes[0] : null);

        if (!classToFetch) {
            this.showEmpty();
            return;
        }

        this.activeClass = classToFetch;

        this.updateActiveTab();

        this.$el.loadingState.show();
        this.$el.mainContent.hide();
        this.$el.emptyState.hide();

        try {
            const params = this.getParams(classToFetch);
            const response = await fetch(
                `${this.fetchUrl}?${params.toString()}`,
                {
                    headers: {
                        "X-Requested-With": "XMLHttpRequest",
                    },
                },
            );

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const json = await response.json();

            this.allData = json.classStats || {};

            this.updateUjianOptions(json.ujians || {});

            this.updateSessionOptions(json.sessions || []);

            if (!this.allData[this.activeClass]) {
                this.showEmpty();
                return;
            }

            this.page = 1;

            this.renderTable();

            this.$el.mainContent.show();
            this.$el.emptyState.hide();
        } catch (error) {
            console.error("Error fetching log expression:", error);

            this.showEmpty();
        } finally {
            this.$el.loadingState.hide();
        }
    }

    updateUjianOptions(ujians) {
        const $sel = this.$el.uidFilter;

        const prevSelected = ($sel.val() || []).map(String);

        $sel.empty();

        Object.entries(ujians).forEach(([id, nama]) => {
            $sel.append(
                new Option(nama, id, false, prevSelected.includes(String(id))),
            );
        });

        $sel.trigger("change");
    }

    updateSessionOptions(sessions) {
        const $sel = this.$el.sessionFilter;

        // Simpan session yang sedang dipilih
        const currentValue = String($sel.val() || "");

        $sel.empty();

        // Hilangkan duplicate session
        const uniqueSessions = [...new Set(sessions.map(String))].sort(
            (a, b) => Number(a) - Number(b),
        );

        uniqueSessions.forEach((session) => {
            $sel.append(
                new Option(`Session ${session}`, session, false, false),
            );
        });

        const availableSessions = uniqueSessions;

        if (currentValue && availableSessions.includes(currentValue)) {
            $sel.val(currentValue);
        } else if (availableSessions.includes("1")) {
            $sel.val("1");
        } else if (availableSessions.length > 0) {
            $sel.val(availableSessions[0]);
        }

        $sel.trigger("change.select2");
    }

    showEmpty() {
        this.$el.mainContent.hide();
        this.$el.emptyState.show();

        this.$el.statSiswa.text(0);
        this.$el.statSesi.text(0);
        this.$el.statEmo.text("-");
        this.$el.statEmoPct.text("");

        this.$el.tableBody.empty();

        this.$el.showingInfo.text("Showing 0 entries");

        this.$el.paginationEl.empty();
    }

    renderTable() {
        if (!this.activeClass || !this.allData[this.activeClass]) {
            return;
        }

        const stat = this.allData[this.activeClass];

        const rows = stat.rows || [];

        this.$el.statSiswa.text(stat.totalSiswa ?? 0);

        this.$el.statSesi.text(stat.totalSesi ?? 0);

        this.$el.statEmo.text(stat.dominantEmo || "-");

        this.$el.statEmoPct.text(
            stat.dominantPct !== undefined ? stat.dominantPct + "%" : "",
        );

        this.$el.tableTitle.text("Data Siswa - " + this.activeClass);

        const total = rows.length;

        const pages = Math.max(1, Math.ceil(total / this.perPage));

        this.page = Math.min(this.page, pages);

        const start = (this.page - 1) * this.perPage;

        const end = Math.min(start + this.perPage, total);

        const paged = rows.slice(start, end);

        const $tbody = this.$el.tableBody.empty();

        if (paged.length === 0) {
            $tbody.append(`
                <tr>
                    <td colspan="13"
                        style="
                            text-align:center;
                            color:#9d99c4;
                            padding:24px;
                        ">
                        No data
                    </td>
                </tr>
            `);
        } else {
            paged.forEach((r, i) => {
                $tbody.append(`
                    <tr>
                        <td>${start + i + 1}</td>
                        <td>${r.nama ?? "-"}</td>
                        <td>${r.ujian ?? "-"}</td>
                        <td>${r.session ?? "-"}</td>
                        <td>${r.argument ?? "-"}</td>
                        <td>${r.angry ?? 0}</td>
                        <td>${r.disgust ?? 0}</td>
                        <td>${r.fear ?? 0}</td>
                        <td>${r.happy ?? 0}</td>
                        <td>${r.neutral ?? 0}</td>
                        <td>${r.sad ?? 0}</td>
                        <td>${r.surprise ?? 0}</td>
                    </tr>
                `);
            });
        }

        this.$el.showingInfo.text(
            total === 0
                ? "Showing 0 entries"
                : `Showing ${start + 1} to ${end} of ${total} entries`,
        );

        this.buildPagination(pages);
    }

    buildPagination(pages) {
        const $el = this.$el.paginationEl.empty();

        if (pages <= 1) return;

        const maxBtn = 5;

        let s = Math.max(1, this.page - Math.floor(maxBtn / 2));

        let e = Math.min(pages, s + maxBtn - 1);

        if (e - s < maxBtn - 1) {
            s = Math.max(1, e - maxBtn + 1);
        }

        const btn = (label, target, disabled, active) => {
            const $li = $(`
                <li class="page-item ${disabled ? "disabled" : ""} ${
                    active ? "active" : ""
                }">
                    <a class="page-link"
                       href="#">
                        ${label}
                    </a>
                </li>
            `);

            if (!disabled) {
                $li.on("click", (ev) => {
                    ev.preventDefault();

                    this.page = target;

                    this.renderTable();
                });
            }

            return $li;
        };

        $el.append(btn("&laquo;", 1, this.page === 1, false));

        $el.append(btn("&lsaquo;", this.page - 1, this.page === 1, false));

        if (s > 1) {
            $el.append(btn("1", 1, false, false));

            if (s > 2) {
                $el.append(btn("...", this.page, true, false));
            }
        }

        for (let p = s; p <= e; p++) {
            $el.append(btn(p, p, false, p === this.page));
        }

        if (e < pages) {
            if (e < pages - 1) {
                $el.append(btn("...", this.page, true, false));
            }

            $el.append(btn(pages, pages, false, false));
        }

        $el.append(btn("&rsaquo;", this.page + 1, this.page === pages, false));

        $el.append(btn("&raquo;", pages, this.page === pages, false));
    }

    // =========================================================
    // EXPORT
    // =========================================================
    exportData() {
        const params = this.getParams();

        const cls = params.get("class");
        const sess = params.get("s");
        const uids = params.getAll("uid[]");

        if (!cls && !sess && uids.length === 0) {
            this.$el.exportAlertText.text(
                "Please select at least one filter (Class, Exam, or Session) before exporting.",
            );

            this.$el.exportAlert.show();

            return;
        }

        this.$el.exportAlert.hide();

        this.$el.exportText.hide();

        this.$el.exportLoading.show().css("display", "flex");

        this.$el.btnExport.prop("disabled", true);

        window.location.href = this.exportUrl + "?" + params.toString();

        setTimeout(() => {
            this.$el.exportText.show().css("display", "flex");

            this.$el.exportLoading.hide();

            this.$el.btnExport.prop("disabled", false);
        }, 5000);
    }
}

// =========================================================
// BOOTSTRAP
// =========================================================
$(function () {
    window.logExpressionTable = new LogExpressionTable({
        fetchUrl: FETCH_URL,
        exportUrl: EXPORT_URL,
        csrfToken: CSRF,
        classes: CLASSES,
        argumentLabel: ARGUMENT_LABEL,
    });

    window.logExpressionTable.init();
});
