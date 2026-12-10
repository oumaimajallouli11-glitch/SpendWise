
document.addEventListener("DOMContentLoaded", function () {

    // Afficher ou masquer les mots de passe

    const showPassword = document.getElementById("showPassword");

    if (showPassword) {

        showPassword.addEventListener("change", function () {

            const password = document.getElementById("mot_de_passe");

            const confirmation = document.getElementById("confirmation");

            const type = this.checked ? "text" : "password";

            if (password) {
                password.type = type;
            }

            if (confirmation) {
                confirmation.type = type;
            }

        });

    }

    // Vérification du formulaire d'inscription

    const registerForm = document.getElementById("registerForm");

    if (registerForm) {

        registerForm.addEventListener("submit", function (e) {

            const password =
                document.getElementById("mot_de_passe").value;

            const confirmation =
                document.getElementById("confirmation").value;

            const erreur =
                document.getElementById("formError");

            if (password !== confirmation) {

                e.preventDefault();

                erreur.textContent =
                    "Les mots de passe ne correspondent pas.";

                erreur.hidden = false;

            } else {

                erreur.hidden = true;

            }

        });

    }

});

// =====================================
// Gestion des catégories de transaction
// =====================================

document.addEventListener("DOMContentLoaded", function () {

    const typeTransaction =
        document.getElementById("type_transaction");

    const categorie =
        document.getElementById("id_categorie");

    // Vérifier que nous sommes sur le formulaire

    if (!typeTransaction || !categorie) {

        return;

    }

    function filtrerCategories() {

        const typeSelectionne = typeTransaction.value;

        // Parcourir toutes les catégories

        Array.from(categorie.options).forEach(function (option) {

            // Conserver l'option vide

            if (option.value === "") {

                return;

            }

            const compatible =
                option.dataset.type === typeSelectionne;

            // Masquer les catégories incompatibles

            option.hidden = !compatible;

            option.disabled = !compatible;

            // Annuler une sélection incompatible

            if (!compatible && option.selected) {

                categorie.value = "";

            }

        });

    }

    // Filtrer lorsque le type change

    typeTransaction.addEventListener(
        "change",
        filtrerCategories
    );

    // Filtrer dès l'ouverture de la page

    filtrerCategories();

});

// =====================================
// SpendWise - Graphiques statistiques
// =====================================

document.addEventListener("DOMContentLoaded", function () {

    // Vérifier si les données existent

    if (!window.spendwiseCharts) {

        return;

    }

    // Vérifier si Chart.js est disponible

    if (typeof Chart === "undefined") {

        const message = document.createElement("div");

        message.className = "alert alert-warning";

        message.textContent =
            "Impossible de charger les graphiques. " +
            "Vérifiez votre connexion Internet.";

        document.querySelector(".page-content")
            ?.prepend(message);

        return;

    }

    // Récupérer les données envoyées par PHP

    const donnees = window.spendwiseCharts;

    // Couleurs utilisées

    const vert = "#10b981";

    const rouge = "#ef4444";

    const couleurs = [

        "#10b981",
        "#3b82f6",
        "#f59e0b",
        "#8b5cf6",
        "#ef4444",
        "#06b6d4",
        "#ec4899",
        "#64748b",
        "#84cc16",
        "#f97316"

    ];

    const mois = [

        "Jan", "Fév", "Mar", "Avr",
        "Mai", "Juin", "Juil", "Août",
        "Sep", "Oct", "Nov", "Déc"

    ];

    // Format des montants

    function formatMontant(valeur) {

        return Number(valeur).toLocaleString(
            "fr-FR",
            {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }
        ) + " DH";

    }

    // Configuration générale

    Chart.defaults.font.family = "Arial";

    Chart.defaults.color = "#64748b";


    // =====================================
    // GRAPHIQUE 1 : Dépenses par catégorie
    // =====================================

    const categoriesCanvas =
        document.getElementById("categoriesChart");

    if (categoriesCanvas) {

        new Chart(categoriesCanvas, {

            type: "doughnut",

            data: {

                labels: donnees.categories,

                datasets: [{

                    data: donnees.montantsCategories,

                    backgroundColor:
                        donnees.categories.map(
                            (_, index) =>
                                couleurs[index % couleurs.length]
                        ),

                    borderColor: "#ffffff",

                    borderWidth: 3,

                    hoverOffset: 8

                }]

            },

            options: {

                responsive: true,

                maintainAspectRatio: false,

                cutout: "65%",

                plugins: {

                    legend: {

                        position: "bottom"

                    },

                    tooltip: {

                        callbacks: {

                            label: function (context) {

                                const montant =
                                    context.raw;

                                const total =
                                    donnees.montantsCategories.reduce(
                                        (a, b) => a + b, 0
                                    );

                                const pourcentage = total > 0
                                    ? montant / total * 100
                                    : 0;

                                return context.label + " : " +
                                    formatMontant(montant) +
                                    " (" +
                                    pourcentage.toFixed(1) +
                                    "%)";

                            }

                        }

                    }

                }

            }

        });

    }


    // =====================================
    // GRAPHIQUE 2 : Revenus et dépenses
    // =====================================

    const comparaisonCanvas =
        document.getElementById("comparaisonChart");

    if (comparaisonCanvas) {

        new Chart(comparaisonCanvas, {

            type: "bar",

            data: {

                labels: ["Revenus", "Dépenses"],

                datasets: [{

                    label: "Montant",

                    data: [

                        donnees.totalRevenus,

                        donnees.totalDepenses

                    ],

                    backgroundColor: [

                        vert,

                        rouge

                    ],

                    borderRadius: 7,

                    maxBarThickness: 90

                }]

            },

            options: {

                responsive: true,

                maintainAspectRatio: false,

                plugins: {

                    legend: {

                        display: false

                    },

                    tooltip: {

                        callbacks: {

                            label: function (context) {

                                return formatMontant(
                                    context.raw
                                );

                            }

                        }

                    }

                },

                scales: {

                    y: {

                        beginAtZero: true,

                        ticks: {

                            callback: function (value) {

                                return value + " DH";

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


    // =====================================
    // GRAPHIQUE 3 : Evolution mensuelle
    // =====================================

    const evolutionCanvas =
        document.getElementById("evolutionChart");

    if (evolutionCanvas) {

        new Chart(evolutionCanvas, {

            type: "line",

            data: {

                labels: mois,

                datasets: [

                    {

                        label: "Revenus",

                        data: donnees.revenusMensuels,

                        borderColor: vert,

                        backgroundColor:
                            "rgba(16, 185, 129, 0.10)",

                        borderWidth: 3,

                        pointRadius: 4,

                        tension: 0.3,

                        fill: true

                    },

                    {

                        label: "Dépenses",

                        data: donnees.depensesMensuelles,

                        borderColor: rouge,

                        backgroundColor:
                            "rgba(239, 68, 68, 0.10)",

                        borderWidth: 3,

                        pointRadius: 4,

                        tension: 0.3,

                        fill: true

                    }

                ]

            },

            options: {

                responsive: true,

                maintainAspectRatio: false,

                interaction: {

                    mode: "index",

                    intersect: false

                },

                plugins: {

                    legend: {

                        position: "bottom"

                    },

                    tooltip: {

                        callbacks: {

                            label: function (context) {

                                return context.dataset.label +
                                    " : " +
                                    formatMontant(context.raw);

                            }

                        }

                    }

                },

                scales: {

                    y: {

                        beginAtZero: true,

                        ticks: {

                            callback: function (value) {

                                return value + " DH";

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


    // =====================================
    // GRAPHIQUE 4 : Comparaison des domaines
    // =====================================

    const domainesCanvas =
        document.getElementById("domainesChart");

    if (domainesCanvas) {

        new Chart(domainesCanvas, {

            type: "bar",

            data: {

                labels: [

                    "Personnel",

                    "Professionnel"

                ],

                datasets: [

                    {

                        label: "Revenus",

                        data: donnees.revenusDomaines,

                        backgroundColor: vert,

                        borderRadius: 6,

                        maxBarThickness: 80

                    },

                    {

                        label: "Dépenses",

                        data: donnees.depensesDomaines,

                        backgroundColor: rouge,

                        borderRadius: 6,

                        maxBarThickness: 80

                    }

                ]

            },

            options: {

                responsive: true,

                maintainAspectRatio: false,

                plugins: {

                    legend: {

                        position: "bottom"

                    },

                    tooltip: {

                        callbacks: {

                            label: function (context) {

                                return context.dataset.label +
                                    " : " +
                                    formatMontant(context.raw);

                            }

                        }

                    }

                },

                scales: {

                    y: {

                        beginAtZero: true,

                        ticks: {

                            callback: function (value) {

                                return value + " DH";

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

