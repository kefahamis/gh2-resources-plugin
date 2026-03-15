/**
 * GH2 Resources Frontend JavaScript
 * Handles filtering, pagination, sorting, and dynamic rendering
 */
console.log('[GH2] Script loaded');

document.addEventListener('DOMContentLoaded', function () {
    console.log('[GH2] DOMContentLoaded fired');

    const appContainer = document.getElementById('gh2-resources-app');
    if (!appContainer) {
        console.log('[GH2] App container not found - script exiting');
        return;
    }
    console.log('[GH2] App container found');

    // Elements
    const grid = document.getElementById('gh2-resources-grid');
    const paginationContainer = document.getElementById('gh2-pagination');
    const searchInput = document.getElementById('gh2-search-input');
    const filterContainer = document.getElementById('gh2-filter-buttons');
    const formsList = document.getElementById('gh2-forms-list');
    const portalsList = document.getElementById('gh2-portals-list');
    const sortSelect = document.getElementById('gh2-sort-select');
    const viewBtns = document.querySelectorAll('.gh2-view-btn');

    console.log('[GH2] Elements:', {
        grid: !!grid,
        searchInput: !!searchInput,
        filterContainer: !!filterContainer,
        formsList: !!formsList,
        portalsList: !!portalsList
    });

    // Data from WordPress (or fallback for static preview)
    const data = window.gh2Data || {
        resources: [
            {
                id: 'licensing',
                title: 'Licensing & Regulatory',
                items: [
                    { id: 1, title: 'GH2 Production Licensing Guide', type: 'PDF', size: '2.4 MB', url: '#' },
                    { id: 2, title: 'EPRA Regulatory Framework 2024', type: 'PDF', size: '1.8 MB', url: '#' },
                    { id: 3, title: 'Environmental Impact Assessment Guidelines', type: 'PDF', size: '3.1 MB', url: '#' }
                ]
            },
            {
                id: 'sector',
                title: 'Sector Guidelines',
                items: [
                    { id: 4, title: 'Agriculture (e-Fertilizers) Handbook', type: 'PDF', size: '4.2 MB', url: '#' },
                    { id: 5, title: 'Green Transport Strategy', type: 'PDF', size: '3.5 MB', url: '#' },
                    { id: 6, title: 'Industrial Decarbonization Roadmap', type: 'PDF', size: '2.9 MB', url: '#' }
                ]
            },
            {
                id: 'publications',
                title: 'Publications',
                items: [
                    { id: 7, title: 'Kenya Hydrogen Roadmap 2025', type: 'PDF', size: '5.1 MB', url: '#' },
                    { id: 8, title: 'Investment Opportunities Report', type: 'PDF', size: '2.2 MB', url: '#' }
                ]
            },
            {
                id: 'technical',
                title: 'Technical Studies',
                items: [
                    { id: 9, title: 'Grid Stability Analysis', type: 'PDF', size: '8.4 MB', url: '#' },
                    { id: 10, title: 'Water Resource Management Study', type: 'PDF', size: '3.7 MB', url: '#' }
                ]
            }
        ],
        forms: [
            { id: 11, title: 'Expression of Interest (EOI) Form', badge: 'Open', badgeType: 'success', url: '#' },
            { id: 12, title: 'Project Developer Application', badge: 'Deadline: March 30, 2026', badgeType: 'warning', url: '#' },
            { id: 13, title: 'Environmental Clearance Form', badge: 'Ongoing', badgeType: '', url: '#' }
        ],
        portals: [
            { id: 14, title: 'KenInvest Portal', url: '#' },
            { id: 15, title: 'Ministry of Energy', url: '#' },
            { id: 16, title: 'EPRA Licensing Portal', url: '#' }
        ],
        categories: [],
        settings: { itemsPerPage: 6 }
    };

    console.log('[GH2] Data loaded:', data.resources.length, 'resource categories');

    // State
    let currentFilter = 'all';
    let currentIndustryFilter = 'all';   // ← new
    let currentSearch = '';
    let currentSort = 'default';
    let currentView = 'list';
    let currentPage = 1;

    // Initialize
    console.log('[GH2] Initializing...');
    init();

    function init() {
        renderFilterButtons();
        renderResources();
        renderForms();
        renderPortals();
        bindEvents();
        console.log('[GH2] Initialization complete');
    }

    function renderFilterButtons() {
        if (!filterContainer) return;
    
        // --- Categories section (existing) ---
        const categories = data.categories || [];
        categories.forEach(cat => {
            const btn = document.createElement('button');
            btn.className = 'gh2-filter-btn';
            btn.dataset.filter = cat.id;
            btn.dataset.filterType = 'category';
            btn.textContent = cat.name;
            filterContainer.appendChild(btn);
        });
    
        // --- Industries section (new) ---
        const industries = data.industries || [];
        if (industries.length > 0) {
            const industryHeader = document.createElement('div');
            industryHeader.className = 'gh2-filter-header gh2-filter-subheader';
            industryHeader.innerHTML = `
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="2" y="7" width="20" height="14" rx="2"></rect>
                    <path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"></path>
                </svg>
                <span>Filter by Industry</span>
            `;
            filterContainer.appendChild(industryHeader);
    
            const allIndustryBtn = document.createElement('button');
            allIndustryBtn.className = 'gh2-filter-btn';
            allIndustryBtn.dataset.filter = 'all';
            allIndustryBtn.dataset.filterType = 'industry';
            allIndustryBtn.textContent = 'All Industries';
            filterContainer.appendChild(allIndustryBtn);
    
            industries.forEach(ind => {
                const btn = document.createElement('button');
                btn.className = 'gh2-filter-btn';
                btn.dataset.filter = ind.id;
                btn.dataset.filterType = 'industry';
                btn.textContent = ind.name;
                filterContainer.appendChild(btn);
            });
        }
    
        // Rebind all filter events
        document.querySelectorAll('.gh2-filter-btn').forEach(btn => {
            btn.addEventListener('click', handleFilterClick);
        });
    }

    function renderResources() {
        if (!grid) return;
        grid.innerHTML = '';
        if (paginationContainer) paginationContainer.innerHTML = '';

        // Flatten and filter data
        let allItems = [];

        data.resources.forEach(section => {
            const matchesFilter = currentFilter === 'all' || section.id === currentFilter;

            if (matchesFilter) {
                section.items.forEach(item => {
                    const searchMatch = !currentSearch ||
                        item.title.toLowerCase().includes(currentSearch) ||
                        section.title.toLowerCase().includes(currentSearch) ||
                        (item.type && item.type.toLowerCase().includes(currentSearch)) ||
                        (item.excerpt && item.excerpt.toLowerCase().includes(currentSearch));
                
                    // Industry filter
                    const industryMatch = currentIndustryFilter === 'all' ||
                    (item.industrySlug && item.industrySlug === currentIndustryFilter);
                
                    if (searchMatch && industryMatch) {   // ← add industryMatch here
                        allItems.push({
                            ...item,
                            categoryTitle: section.title,
                            categoryId: section.id
                        });
                    }
                });
            }
        });

        // Sort items
        allItems = sortItems(allItems);

        // Update search results count if searching
        updateSearchResultsCount(allItems.length, !!currentSearch);

        if (allItems.length === 0) {
            grid.innerHTML = `
                <div class="gh2-empty-state">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1">
                        <circle cx="11" cy="11" r="8"></circle>
                        <path d="m21 21-4.35-4.35"></path>
                    </svg>
                    <p>No resources found matching "<strong>${currentSearch}</strong>"</p>
                    <button type="button" class="gh2-clear-search-btn" onclick="document.getElementById('gh2-search-clear').click()">Clear Search</button>
                </div>
            `;
            return;
        }

        // Paginate
        const totalPages = Math.ceil(allItems.length / itemsPerPage);
        if (currentPage > totalPages) currentPage = 1;

        const startIndex = (currentPage - 1) * itemsPerPage;
        const pageItems = allItems.slice(startIndex, startIndex + itemsPerPage);

        // Render items
        let lastCategory = null;

        pageItems.forEach(item => {
            if (item.categoryTitle !== lastCategory) {
                const header = document.createElement('h3');
                header.className = 'gh2-category-title';
                if (lastCategory) header.style.marginTop = '1.5rem';
                header.textContent = item.categoryTitle;
                grid.appendChild(header);
                lastCategory = item.categoryTitle;
            }

            const itemEl = document.createElement('div');
            itemEl.className = 'gh2-resource-item';
            itemEl.dataset.id = item.id;
            itemEl.innerHTML = `
                <div class="gh2-resource-info">
                    <div class="gh2-file-thumb">
                        ${item.thumbnail
                            ? `<img src="${item.thumbnail}" alt="${item.title} cover" />`
                            : `<span class="gh2-file-type-label">${item.type || 'PDF'}</span>`
                        }
                    </div>
                    <div class="gh2-resource-details">
                        <h4>${item.title}</h4>
                        ${item.excerpt ? `<p class="gh2-resource-excerpt">${item.excerpt}</p>` : ''}
                        <span class="gh2-resource-meta">${item.size || ''}</span>
                    </div>
                </div>
                <a href="${item.url || '#'}" class="gh2-download-btn" target="_blank" rel="noopener">
                    <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                </a>
            `;

            // Track download on click
            itemEl.querySelector('.gh2-download-btn').addEventListener('click', () => trackDownload(item.id));

            grid.appendChild(itemEl);
        });

        // Pagination
        if (totalPages > 1) {
            renderPagination(totalPages);
        }
    }

    function sortItems(items) {
        switch (currentSort) {
            case 'title':
                return items.sort((a, b) => a.title.localeCompare(b.title));
            case 'title-desc':
                return items.sort((a, b) => b.title.localeCompare(a.title));
            case 'date':
                return items.sort((a, b) => new Date(b.date || 0) - new Date(a.date || 0));
            case 'downloads':
                return items.sort((a, b) => (b.downloads || 0) - (a.downloads || 0));
            default:
                return items;
        }
    }

    function renderPagination(totalPages) {
        if (!paginationContainer) return;

        // Prev button
        const prevBtn = document.createElement('button');
        prevBtn.className = 'gh2-page-btn';
        prevBtn.disabled = currentPage === 1;
        prevBtn.innerHTML = '&larr;';
        prevBtn.onclick = () => goToPage(currentPage - 1);
        paginationContainer.appendChild(prevBtn);

        // Page numbers
        let pages = [];
        if (totalPages <= 7) {
            pages = Array.from({ length: totalPages }, (_, i) => i + 1);
        } else {
            if (currentPage <= 4) {
                pages = [1, 2, 3, 4, 5, '...', totalPages];
            } else if (currentPage >= totalPages - 3) {
                pages = [1, '...', totalPages - 4, totalPages - 3, totalPages - 2, totalPages - 1, totalPages];
            } else {
                pages = [1, '...', currentPage - 1, currentPage, currentPage + 1, '...', totalPages];
            }
        }

        pages.forEach(p => {
            if (p === '...') {
                const ellipsis = document.createElement('span');
                ellipsis.className = 'gh2-page-ellipsis';
                ellipsis.textContent = '...';
                paginationContainer.appendChild(ellipsis);
            } else {
                const btn = document.createElement('button');
                btn.className = `gh2-page-btn ${p === currentPage ? 'active' : ''}`;
                btn.textContent = p;
                btn.onclick = () => goToPage(p);
                paginationContainer.appendChild(btn);
            }
        });

        // Next button
        const nextBtn = document.createElement('button');
        nextBtn.className = 'gh2-page-btn';
        nextBtn.disabled = currentPage === totalPages;
        nextBtn.innerHTML = '&rarr;';
        nextBtn.onclick = () => goToPage(currentPage + 1);
        paginationContainer.appendChild(nextBtn);
    }

    function goToPage(page) {
        currentPage = page;
        renderResources();
        scrollToTop();
    }

    function renderForms() {
        if (!formsList || !data.forms) return;
        formsList.innerHTML = '';

        data.forms.forEach(form => {
            const li = document.createElement('li');
            li.innerHTML = `
                <div class="gh2-list-content">
                    <span class="gh2-list-title">${form.title}</span>
                    ${form.badge ? `<span class="gh2-badge ${form.badgeType || ''}">${form.badge}</span>` : ''}
                </div>
                <a href="${form.url || '#'}" class="gh2-link-icon" target="_blank">Download</a>
            `;
            formsList.appendChild(li);
        });
    }

    function renderPortals() {
        if (!portalsList || !data.portals) return;
        portalsList.innerHTML = '';

        data.portals.forEach(portal => {
            const li = document.createElement('li');
            li.innerHTML = `
                <a href="${portal.url || '#'}" target="_blank" rel="noopener">
                    <span class="gh2-portal-icon">${portal.title.charAt(0)}</span>
                    ${portal.title}
                </a>
            `;
            portalsList.appendChild(li);
        });
    }

    function bindEvents() {
        // Search with clear button
        if (searchInput) {
            const searchContainer = searchInput.closest('.gh2-search-container');
            let clearBtn = document.getElementById('gh2-search-clear');

            // Create clear button if not exists
            if (!clearBtn && searchContainer) {
                clearBtn = document.createElement('button');
                clearBtn.type = 'button';
                clearBtn.id = 'gh2-search-clear';
                clearBtn.className = 'gh2-search-clear';
                clearBtn.innerHTML = '&times;';
                clearBtn.style.display = 'none';
                clearBtn.addEventListener('click', () => {
                    searchInput.value = '';
                    currentSearch = '';
                    currentPage = 1;
                    clearBtn.style.display = 'none';
                    updateSearchResultsCount(0, false);
                    renderResources();
                    searchInput.focus();
                });
                searchContainer.appendChild(clearBtn);
            }

            searchInput.addEventListener('input', debounce((e) => {
                currentSearch = e.target.value.toLowerCase();
                currentPage = 1;

                // Show/hide clear button
                if (clearBtn) {
                    clearBtn.style.display = currentSearch ? 'flex' : 'none';
                }

                renderResources();
            }, 300));
        }

        // Sort
        if (sortSelect) {
            sortSelect.addEventListener('change', (e) => {
                currentSort = e.target.value;
                currentPage = 1;
                renderResources();
            });
        }

        // View toggle
        viewBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                viewBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                currentView = btn.dataset.view;
                grid.classList.remove('gh2-view-list', 'gh2-view-grid');
                grid.classList.add(`gh2-view-${currentView}`);
            });
        });
    }

    function handleFilterClick(e) {
        const filterType = e.target.dataset.filterType;
        const filterValue = e.target.dataset.filter;
    
        // Deactivate only buttons of the same type
        document.querySelectorAll(`.gh2-filter-btn[data-filter-type="${filterType}"]`)
            .forEach(b => b.classList.remove('active'));
        e.target.classList.add('active');
    
        if (filterType === 'industry') {
            currentIndustryFilter = filterValue;
        } else {
            currentFilter = filterValue;
        }
    
        currentPage = 1;
        renderResources();
    }

    function trackDownload(postId) {
        if (!data.ajax_url || !data.nonce) return;

        fetch(data.ajax_url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `action=gh2_track_download&nonce=${data.nonce}&post_id=${postId}`
        });
    }

    function scrollToTop() {
        if (!grid) return;
        const offset = grid.getBoundingClientRect().top + window.pageYOffset - 100;
        window.scrollTo({ top: offset, behavior: 'smooth' });
    }

    function debounce(func, wait) {
        let timeout;
        return function (...args) {
            clearTimeout(timeout);
            timeout = setTimeout(() => func.apply(this, args), wait);
        };
    }

    function updateSearchResultsCount(count, isSearching) {
        let countEl = document.getElementById('gh2-search-results-count');
        const searchContainer = document.querySelector('.gh2-search-container');

        if (!searchContainer) return;

        if (!countEl) {
            countEl = document.createElement('div');
            countEl.id = 'gh2-search-results-count';
            countEl.className = 'gh2-search-results-count';
            searchContainer.parentNode.insertBefore(countEl, searchContainer.nextSibling);
        }

        if (isSearching) {
            countEl.innerHTML = `<span>${count} result${count !== 1 ? 's' : ''} found</span>`;
            countEl.style.display = 'block';
        } else {
            countEl.style.display = 'none';
        }
    }
});
