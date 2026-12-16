
document.addEventListener('DOMContentLoaded', function () {

    /* ========================================
       MENU MOBILE
    ======================================== */

    const sidebar = document.getElementById('sidebar');
    const sidebarToggle = document.getElementById('sidebarToggle');

    function closeSidebar() {
        if (sidebar) {
            sidebar.classList.remove('open');
        }

        document.body.classList.remove('sidebar-open');

        if (sidebarToggle) {
            sidebarToggle.setAttribute('aria-expanded', 'false');
        }
    }

    if (sidebar && sidebarToggle) {

        sidebarToggle.setAttribute('aria-expanded', 'false');

        sidebarToggle.addEventListener('click', function () {

            const isOpen = sidebar.classList.toggle('open');

            document.body.classList.toggle('sidebar-open', isOpen);

            sidebarToggle.setAttribute('aria-expanded', String(isOpen));

        });

        document.addEventListener('click', function (event) {

            if (
                window.innerWidth < 768 &&
                sidebar.classList.contains('open') &&
                !sidebar.contains(event.target) &&
                !sidebarToggle.contains(event.target)
            ) {
                closeSidebar();
            }

        });

        document.addEventListener('keydown', function (event) {

            if (event.key === 'Escape') {
                closeSidebar();
            }

        });

        window.addEventListener('resize', function () {

            if (window.innerWidth >= 768) {
                closeSidebar();
            }

        });

    }


    /* ========================================
       AFFICHER / MASQUER LE MOT DE PASSE
    ======================================== */

    const showPassword = document.getElementById('showPassword');
    const password = document.getElementById('password');
    const confirmation = document.getElementById('password_confirmation');

    if (showPassword && password) {

        showPassword.setAttribute('aria-label', 'Afficher le mot de passe');

        showPassword.addEventListener('click', function () {

            const visible = password.type === 'password';

            password.type = visible ? 'text' : 'password';

            if (confirmation) {
                confirmation.type = visible ? 'text' : 'password';
            }

            const icon = showPassword.querySelector('i');

            if (icon) {

                icon.classList.toggle('bi-eye', !visible);
                icon.classList.toggle('bi-eye-slash', visible);

            }

            showPassword.setAttribute(
                'aria-label',
                visible ? 'Masquer le mot de passe' : 'Afficher le mot de passe'
            );

        });

    }


    /* ========================================
       CONFIRMATION DU MOT DE PASSE
    ======================================== */

    if (password && confirmation) {

        function validatePassword() {

            if (password.value !== confirmation.value) {

                confirmation.setCustomValidity(
                    'Les mots de passe ne correspondent pas.'
                );

            } else {

                confirmation.setCustomValidity('');

            }

        }

        password.addEventListener('input', validatePassword);
        confirmation.addEventListener('input', validatePassword);

        validatePassword();

    }


    /* ========================================
       FILTRAGE DES CATEGORIES
    ======================================== */

    const typeTransaction = document.getElementById('type_transaction');
    const categorieSelect = document.getElementById('id_categorie');

    if (typeTransaction && categorieSelect) {

        const allOptions = Array.from(categorieSelect.options)
            .map(option => option.cloneNode(true));

        function filterCategories() {

            const selectedType = typeTransaction.value;
            const previousValue = categorieSelect.value;

            categorieSelect.replaceChildren();

            let matchingCount = 0;

            allOptions.forEach(function (option) {

                if (option.value === '') {

                    categorieSelect.appendChild(option.cloneNode(true));

                } else if (option.dataset.type === selectedType) {

                    categorieSelect.appendChild(option.cloneNode(true));

                    matchingCount++;

                }

            });

            const previousExists = Array.from(categorieSelect.options)
                .some(option => option.value === previousValue);

            categorieSelect.value = previousExists ? previousValue : '';

            const placeholder = categorieSelect.options[0];

            if (!selectedType) {

                placeholder.textContent = 'Choisir d’abord un type';

            } else if (matchingCount === 0) {

                placeholder.textContent = 'Aucune catégorie disponible';

            } else {

                placeholder.textContent = 'Choisir une catégorie';

            }

        }

        typeTransaction.addEventListener('change', filterCategories);

        filterCategories();

    }


    /* ========================================
       STATISTIQUES ET GRAPHIQUES
    ======================================== */

    const data = window.spendwiseCharts;

    if (!data || typeof Chart === 'undefined') {
        return;
    }

    const colors = {
        green: '#059669',
        red: '#dc2626',
        blue: '#2563eb',
        purple: '#7c3aed',
        orange: '#f59e0b',
        cyan: '#0891b2',
        pink: '#db2777',
        gray: '#64748b'
    };

    const palette = [
        colors.green,
        colors.blue,
        colors.orange,
        colors.purple,
        colors.red,
        colors.cyan,
        colors.pink,
        colors.gray
    ];

    const months = [
        'Jan', 'Fév', 'Mar', 'Avr',
        'Mai', 'Juin', 'Juil', 'Août',
        'Sep', 'Oct', 'Nov', 'Déc'
    ];

    function formatMoney(value) {

        return Number(value).toLocaleString('fr-FR', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        }) + ' MAD';

    }

    Chart.defaults.font.family = 'Segoe UI, Arial, sans-serif';
    Chart.defaults.color = '#64748b';

    function chartOptions(showLegend = true) {

        return {

            responsive: true,

            maintainAspectRatio: false,

            plugins: {

                legend: {
                    display: showLegend,
                    position: 'bottom'
                },

                tooltip: {

                    callbacks: {

                        label: function (context) {

                            const value = typeof context.parsed === 'object'
                                ? context.parsed.y
                                : context.parsed;

                            const label = context.dataset.label ||
                                context.label || '';

                            return label + ' : ' + formatMoney(value);

                        }

                    }

                }

            }

        };

    }


    /* ========================================
       GRAPHIQUE 1 - DEPENSES PAR CATEGORIE
    ======================================== */

    const categoriesCanvas = document.getElementById('categoriesChart');

    if (categoriesCanvas) {

        new Chart(categoriesCanvas, {

            type: 'doughnut',

            data: {

                labels: data.categories,

                datasets: [{

                    data: data.montantsCategories,

                    backgroundColor: data.categories.map(
                        (_, index) => palette[index % palette.length]
                    ),

                    borderColor: '#ffffff',

                    borderWidth: 3,

                    hoverOffset: 8

                }]

            },

            options: {

                ...chartOptions(),

                cutout: '65%'

            }

        });

    }


    /* ========================================
       GRAPHIQUE 2 - REVENUS ET DEPENSES
    ======================================== */

    const comparaisonCanvas = document.getElementById('comparaisonChart');

    if (comparaisonCanvas) {

        new Chart(comparaisonCanvas, {

            type: 'bar',

            data: {

                labels: ['Revenus', 'Dépenses'],

                datasets: [{

                    label: 'Montant',

                    data: [
                        Number(data.totalRevenus),
                        Number(data.totalDepenses)
                    ],

                    backgroundColor: [
                        colors.green,
                        colors.red
                    ],

                    borderRadius: 8,

                    maxBarThickness: 90

                }]

            },

            options: {

                ...chartOptions(false),

                scales: {

                    y: {

                        beginAtZero: true,

                        ticks: {

                            callback: function (value) {
                                return formatMoney(value);
                            }

                        }

                    },

                    x: {
                        grid: {
                            display: false
                        }
                    }

                }

            }

        });

    }


    /* ========================================
       GRAPHIQUE 3 - EVOLUTION MENSUELLE
    ======================================== */

    const evolutionCanvas = document.getElementById('evolutionChart');

    if (evolutionCanvas) {

        new Chart(evolutionCanvas, {

            type: 'line',

            data: {

                labels: months,

                datasets: [

                    {

                        label: 'Revenus',

                        data: data.revenusMensuels,

                        borderColor: colors.green,

                        backgroundColor: 'rgba(5, 150, 105, 0.08)',

                        fill: true,

                        tension: 0.3,

                        pointRadius: 4,

                        borderWidth: 2

                    },

                    {

                        label: 'Dépenses',

                        data: data.depensesMensuelles,

                        borderColor: colors.red,

                        backgroundColor: 'rgba(220, 38, 38, 0.06)',

                        fill: true,

                        tension: 0.3,

                        pointRadius: 4,

                        borderWidth: 2

                    }

                ]

            },

            options: {

                ...chartOptions(),

                interaction: {

                    mode: 'index',

                    intersect: false

                },

                scales: {

                    y: {

                        beginAtZero: true,

                        ticks: {

                            callback: function (value) {
                                return formatMoney(value);
                            }

                        }

                    },

                    x: {

                        grid: {
                            display: false
                        }

                    }

                }

            }

        });

    }


    /* ========================================
       GRAPHIQUE 4 - COMPARAISON PAR DOMAINE
    ======================================== */

    const domainesCanvas = document.getElementById('domainesChart');

    if (domainesCanvas) {

        new Chart(domainesCanvas, {

            type: 'bar',

            data: {

                labels: ['Personnel', 'Professionnel'],

                datasets: [

                    {

                        label: 'Revenus',

                        data: data.revenusDomaines,

                        backgroundColor: colors.green,

                        borderRadius: 7,

                        maxBarThickness: 70

                    },

                    {

                        label: 'Dépenses',

                        data: data.depensesDomaines,

                        backgroundColor: colors.red,

                        borderRadius: 7,

                        maxBarThickness: 70

                    }

                ]

            },

            options: {

                ...chartOptions(),

                scales: {

                    y: {

                        beginAtZero: true,

                        ticks: {

                            callback: function (value) {
                                return formatMoney(value);
                            }

                        }

                    },

                    x: {

                        grid: {
                            display: false
                        }

                    }

                }

            }

        });

    }

});
