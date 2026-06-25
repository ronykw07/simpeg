(function () {
    'use strict';

    function ready(callback) {
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', callback);
        } else {
            callback();
        }
    }

    function closeAllDropdowns(exceptMenu) {
        document.querySelectorAll('.dropdown-menu.show').forEach(function (menu) {
            if (menu !== exceptMenu) {
                menu.classList.remove('show');
                var toggle = menu.parentElement ? menu.parentElement.querySelector('[data-bs-toggle="dropdown"], [data-toggle="dropdown"]') : null;
                if (toggle) {
                    toggle.setAttribute('aria-expanded', 'false');
                }
            }
        });
    }

    function initDropdownFallback() {
        if (window.bootstrap && window.bootstrap.Dropdown) {
            return;
        }

        document.addEventListener('click', function (event) {
            var toggle = event.target.closest('[data-bs-toggle="dropdown"], [data-toggle="dropdown"]');
            if (!toggle) {
                if (!event.target.closest('.dropdown-menu')) {
                    closeAllDropdowns(null);
                }
                return;
            }

            event.preventDefault();
            var parent = toggle.closest('.dropdown');
            var menu = parent ? parent.querySelector('.dropdown-menu') : null;
            if (!menu) {
                return;
            }

            var willOpen = !menu.classList.contains('show');
            closeAllDropdowns(menu);
            menu.classList.toggle('show', willOpen);
            toggle.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
        });
    }

    function initCollapseFallback() {
        if (window.bootstrap && window.bootstrap.Collapse) {
            return;
        }

        document.querySelectorAll('[data-bs-toggle="collapse"], [data-toggle="collapse"]').forEach(function (toggle) {
            toggle.addEventListener('click', function (event) {
                var selector = toggle.getAttribute('data-bs-target') || toggle.getAttribute('data-target') || toggle.getAttribute('href');
                if (!selector || selector.charAt(0) !== '#') {
                    return;
                }

                var target = document.querySelector(selector);
                if (!target) {
                    return;
                }

                event.preventDefault();
                var parentItem = toggle.closest('.nav-item');
                var willOpen = !target.classList.contains('show');

                target.classList.toggle('show', willOpen);
                toggle.classList.toggle('collapsed', !willOpen);
                toggle.setAttribute('aria-expanded', willOpen ? 'true' : 'false');

                if (parentItem) {
                    parentItem.classList.toggle('submenu', willOpen);
                    parentItem.classList.toggle('active', willOpen || parentItem.querySelector('.nav-collapse li.active') !== null);
                }
            });
        });
    }

    function initSidebarFallback() {
        function closeMobileSidebar() {
            document.body.classList.remove('nav_open');
        }

        document.querySelectorAll('.toggle-sidebar, .sidenav-toggler').forEach(function (button) {
            button.addEventListener('click', function (event) {
                event.preventDefault();

                if (window.innerWidth <= 991) {
                    document.body.classList.toggle('nav_open');
                } else {
                    document.body.classList.toggle('sidebar_minimize');
                    document.body.classList.remove('sidebar_minimize_hover');
                }
            });
        });

        document.querySelectorAll('.topbar-toggler, .more').forEach(function (button) {
            button.addEventListener('click', function (event) {
                event.preventDefault();
                document.body.classList.toggle('topbar_open');
            });
        });

        document.addEventListener('click', function (event) {
            if (window.innerWidth > 991 || !document.body.classList.contains('nav_open')) {
                return;
            }

            if (!event.target.closest('.sidebar') && !event.target.closest('.toggle-sidebar') && !event.target.closest('.sidenav-toggler')) {
                closeMobileSidebar();
            }
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth > 991) {
                closeMobileSidebar();
            }
        });
    }

    function openModal(modal) {
        if (!modal) {
            return;
        }
        modal.classList.add('show');
        modal.style.display = 'block';
        modal.removeAttribute('aria-hidden');
        modal.setAttribute('aria-modal', 'true');
        document.body.classList.add('modal-open');

        if (!document.querySelector('.modal-backdrop')) {
            var backdrop = document.createElement('div');
            backdrop.className = 'modal-backdrop fade show';
            document.body.appendChild(backdrop);
            backdrop.addEventListener('click', closeOpenModal);
        }
    }

    function closeOpenModal() {
        document.querySelectorAll('.modal.show').forEach(function (modal) {
            modal.classList.remove('show');
            modal.style.display = 'none';
            modal.setAttribute('aria-hidden', 'true');
            modal.removeAttribute('aria-modal');
        });
        document.body.classList.remove('modal-open');
        document.querySelectorAll('.modal-backdrop').forEach(function (backdrop) {
            backdrop.remove();
        });
    }

    function initModalFallback() {
        if (window.bootstrap && window.bootstrap.Modal) {
            return;
        }

        document.addEventListener('click', function (event) {
            var opener = event.target.closest('[data-bs-toggle="modal"], [data-toggle="modal"]');
            if (opener) {
                var selector = opener.getAttribute('data-bs-target') || opener.getAttribute('data-target') || opener.getAttribute('href');
                if (selector && selector.charAt(0) === '#') {
                    event.preventDefault();
                    openModal(document.querySelector(selector));
                }
                return;
            }

            if (event.target.closest('[data-bs-dismiss="modal"], [data-dismiss="modal"]')) {
                event.preventDefault();
                closeOpenModal();
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeOpenModal();
            }
        });
    }

    function initDataTablesIfAvailable() {
        console.log("initDataTablesIfAvailable: checking jQuery");
        if (!window.jQuery) {
            console.log("initDataTablesIfAvailable: jQuery not found");
            return;
        }

        var $ = window.jQuery;
        console.log("initDataTablesIfAvailable: $.fn.DataTable =", $.fn.DataTable);

        if (!$.fn.DataTable) {
            console.log("initDataTablesIfAvailable: DataTable plugin not found, executing custom fallback");
            $('.js-datatable').each(function () {
                var table = $(this);
                if (table.find('tbody tr').length === 1 && table.find('tbody td[colspan]').length) {
                    console.log("initDataTablesIfAvailable fallback: table is empty, skipping");
                    return;
                }

                var rows = table.find('tbody tr');
                var rowsPerPage = 10;
                var totalPages = Math.max(1, Math.ceil(rows.length / rowsPerPage));
                var currentPage = 1;

                console.log("initDataTablesIfAvailable fallback: total rows =", rows.length, "totalPages =", totalPages);

                var wrapper = $('<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-3 custom-pagination-wrapper"></div>');
                var info = $('<div class="text-muted small"></div>');
                var pagination = $('<ul class="pagination pagination-sm mb-0"></ul>');
                wrapper.append(info).append(pagination);
                table.after(wrapper);

                function showPage(page) {
                    currentPage = page;
                    var start = (page - 1) * rowsPerPage;
                    var end = start + rowsPerPage;

                    rows.each(function (index) {
                        if (index >= start && index < end) {
                            $(this).show();
                        } else {
                            $(this).hide();
                        }
                    });

                    var displayStart = rows.length === 0 ? 0 : start + 1;
                    var displayEnd = Math.min(end, rows.length);
                    info.text('Menampilkan ' + displayStart + ' sampai ' + displayEnd + ' dari ' + rows.length + ' data');

                    pagination.empty();

                    var prevLi = $('<li class="page-item"><a class="page-link" href="#" aria-label="Previous">&laquo;</a></li>');
                    if (currentPage === 1) prevLi.addClass('disabled');
                    prevLi.on('click', function (e) {
                        e.preventDefault();
                        if (currentPage > 1) showPage(currentPage - 1);
                    });
                    pagination.append(prevLi);

                    for (var i = 1; i <= totalPages; i++) {
                        (function (p) {
                            var li = $('<li class="page-item"><a class="page-link" href="#">' + p + '</a></li>');
                            if (currentPage === p) li.addClass('active');
                            li.on('click', function (e) {
                                e.preventDefault();
                                showPage(p);
                            });
                            pagination.append(li);
                        })(i);
                    }

                    var nextLi = $('<li class="page-item"><a class="page-link" href="#" aria-label="Next">&raquo;</a></li>');
                    if (currentPage === totalPages) nextLi.addClass('disabled');
                    nextLi.on('click', function (e) {
                        e.preventDefault();
                        if (currentPage < totalPages) showPage(currentPage + 1);
                    });
                    pagination.append(nextLi);
                }

                showPage(1);
            });
            return;
        }

        window.jQuery('.js-datatable').each(function () {
            var $ = window.jQuery;
            if ($(this).find('tbody tr').length === 1 && $(this).find('tbody td[colspan]').length) {
                return;
            }

            var table = $(this);
            var numberColumnIndex = table.find('thead th.no-col').first().index();
            var options = {
                pageLength: 10,
                lengthChange: false,
                scrollX: true,
                autoWidth: false,
                language: {
                    search: 'Cari:',
                    info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
                    infoEmpty: 'Tidak ada data',
                    paginate: {
                        first: 'Awal',
                        last: 'Akhir',
                        next: 'Berikutnya',
                        previous: 'Sebelumnya'
                    },
                    zeroRecords: 'Data tidak ditemukan'
                }
            };

            if (numberColumnIndex >= 0) {
                options.columnDefs = [{
                    targets: numberColumnIndex,
                    orderable: false,
                    searchable: false
                }];
                options.drawCallback = function () {
                    var api = this.api();
                    var pageInfo = api.page.info();

                    api.column(numberColumnIndex, { page: 'current' }).nodes().each(function (cell, index) {
                        cell.innerHTML = pageInfo.start + index + 1;
                    });
                };
            }

            table.DataTable(options);
        });
    }

    ready(function () {
        try { initCollapseFallback(); } catch(e) { console.error("initCollapseFallback error:", e); }
        try { initDropdownFallback(); } catch(e) { console.error("initDropdownFallback error:", e); }
        try { initSidebarFallback(); } catch(e) { console.error("initSidebarFallback error:", e); }
        try { initModalFallback(); } catch(e) { console.error("initModalFallback error:", e); }
        try { initDataTablesIfAvailable(); } catch(e) { console.error("initDataTablesIfAvailable error:", e); }
    });
}());
