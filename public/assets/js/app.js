/**
 * Fichier JavaScript principal de l'application
 */

console.log("DOMContentLoaded");

// Attendre que le DOM soit chargé
document.addEventListener("DOMContentLoaded", function () {
  // Gestion des messages flash avec auto-hide
  const alerts = document.querySelectorAll(".alert");
  alerts.forEach(function (alert) {
    // Auto-hide après 5 secondes
    setTimeout(function () {
      alert.style.opacity = "0";
      setTimeout(function () {
        alert.remove();
      }, 300);
    }, 5000);

    // Permettre de fermer manuellement
    alert.addEventListener("click", function () {
      alert.style.opacity = "0";
      setTimeout(function () {
        alert.remove();
      }, 300);
    });
  });

  // Validation de formulaire côté client
  const forms = document.querySelectorAll("form");
  forms.forEach(function (form) {
    form.addEventListener("submit", function (e) {
      if (!validateForm(form)) {
        e.preventDefault();
      }
    });
  });

  // // Amélioration UX pour les boutons de soumission
  // const submitButtons = document.querySelectorAll('button[type="submit"]');
  // submitButtons.forEach(function(button) {
  //     button.addEventListener('click', function() {
  //         const form = button.closest('form');
  //         if (form && validateForm(form)) {
  //             button.disabled = true;
  //             button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Traitement...';

  //             // Réactiver après 5 secondes en cas de problème
  //             setTimeout(function() {
  //                 button.disabled = false;
  //                 button.innerHTML = button.getAttribute('data-original-text') || 'Envoyer';
  //             }, 5000);
  //         }
  //     });
  // });

  // Smooth scroll pour les ancres
  const anchors = document.querySelectorAll('a[href^="#"]');
  anchors.forEach(function (anchor) {
    anchor.addEventListener("click", function (e) {
      e.preventDefault();
      const target = document.querySelector(this.getAttribute("href"));
      if (target) {
        target.scrollIntoView({
          behavior: "smooth",
          block: "start",
        });
      }
    });
  });

  // Confirmation pour les actions de suppression
  const deleteLinks = document.querySelectorAll(
    'a[href*="delete"], button[data-action="delete"]'
  );
  deleteLinks.forEach(function (link) {
    link.addEventListener("click", function (e) {
      if (!confirm("Êtes-vous sûr de vouloir supprimer cet élément ?")) {
        e.preventDefault();
      }
    });
  });

  // Animation d'entrée pour les cartes
  const cards = document.querySelectorAll(".feature-card, .step, .info-box");
  const observerOptions = {
    threshold: 0.1,
    rootMargin: "0px 0px -50px 0px",
  };

  const observer = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (entry.isIntersecting) {
        entry.target.style.opacity = "1";
        entry.target.style.transform = "translateY(0)";
      }
    });
  }, observerOptions);

  cards.forEach(function (card) {
    card.style.opacity = "0";
    card.style.transform = "translateY(20px)";
    card.style.transition = "opacity 0.6s ease, transform 0.6s ease";
    observer.observe(card);
  });

  // ==============================
  // Media type specific form fields
  // ==============================
  const typeSelect = document.getElementById("type");

  const typeGroups = document.querySelectorAll(".type-specific");

  if (typeSelect) {
    function toggleFields() {
      typeGroups.forEach((group) => (group.style.display = "none"));

      const selectedType = typeSelect.value.toLowerCase();
      const selectedGroup = document.querySelector(".type-" + selectedType);

      if (selectedGroup) {
        selectedGroup.style.display = "block";
      }
    }

    toggleFields();
    typeSelect.addEventListener("change", toggleFields);
  }
});

/**
 * Valide un formulaire
 */
function validateForm(form) {
  let isValid = true;

  // Validation des champs requis
  const requiredFields = form.querySelectorAll("[required]");
  requiredFields.forEach(function (field) {
    if (!field.value.trim()) {
      showFieldError(field, "Ce champ est obligatoire");
      isValid = false;
    } else {
      hideFieldError(field);
    }
  });

  // Validation des emails
  const emailFields = form.querySelectorAll('input[type="email"]');
  emailFields.forEach(function (field) {
    if (field.value && !isValidEmail(field.value)) {
      showFieldError(field, "Adresse email invalide");
      isValid = false;
    }
  });

  // Validation des mots de passe
  const passwordField = form.querySelector('input[name="password"]');
  const confirmPasswordField = form.querySelector(
    'input[name="confirm_password"]'
  );

  if (passwordField && passwordField.value.length < 8) {
    showFieldError(
      passwordField,
      "Le mot de passe doit contenir au moins 8 caractères, 1 majuscule, 1 minuscule et 1 chiffre."
    );
    isValid = false;
  }

  if (
    confirmPasswordField &&
    passwordField &&
    confirmPasswordField.value !== passwordField.value
  ) {
    showFieldError(
      confirmPasswordField,
      "Les mots de passe ne correspondent pas"
    );
    isValid = false;
  }

  return isValid;
}

/**
 * Affiche une erreur sur un champ
 */
function showFieldError(field, message) {
  hideFieldError(field);

  const error = document.createElement("div");
  error.className = "field-error";
  error.textContent = message;
  error.style.color = "#ef4444";
  error.style.fontSize = "0.875rem";
  error.style.marginTop = "0.25rem";

  field.style.borderColor = "#ef4444";
  field.parentNode.appendChild(error);
}

/**
 * Cache l'erreur d'un champ
 */
function hideFieldError(field) {
  const existingError = field.parentNode.querySelector(".field-error");
  if (existingError) {
    existingError.remove();
  }
  field.style.borderColor = "";
}

/**
 * Valide une adresse email
 */
function isValidEmail(email) {
  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  return emailRegex.test(email);
}

/**
 * Affiche un message de notification
 */
function showNotification(message, type = "success") {
  const notification = document.createElement("div");
  notification.className = `alert alert-${type}`;
  notification.textContent = message;
  notification.style.position = "fixed";
  notification.style.top = "20px";
  notification.style.right = "20px";
  notification.style.zIndex = "1000";
  notification.style.minWidth = "300px";
  notification.style.cursor = "pointer";

  document.body.appendChild(notification);

  // Auto-hide
  setTimeout(function () {
    notification.style.opacity = "0";
    setTimeout(function () {
      notification.remove();
    }, 300);
  }, 5000);

  // Click to hide
  notification.addEventListener("click", function () {
    notification.remove();
  });
}

/**
 * Utilitaire AJAX simple
 */
function ajax(url, options = {}) {
  const defaults = {
    method: "GET",
    headers: {
      "Content-Type": "application/json",
    },
  };

  const config = Object.assign({}, defaults, options);

  return fetch(url, config)
    .then((response) => {
      if (!response.ok) {
        throw new Error("Erreur réseau");
      }
      return response.json();
    })
    .catch((error) => {
      console.error("Erreur AJAX:", error);
      showNotification("Une erreur est survenue", "error");
      throw error;
    });
}

/* ===============================
   MENU HAMBURGER MOBILE
   =============================== */

// Attendre que le DOM soit chargé avant d'exécuter le code
document.addEventListener('DOMContentLoaded', function() {
    // Récupérer les éléments HTML nécessaires
    const hamburger = document.getElementById('hamburger'); // Bouton hamburger
    const navMenu = document.getElementById('nav-menu'); // Menu de navigation
    
    // Vérifier si les éléments existent (pour éviter les erreurs)
    if (hamburger && navMenu) {
        // Ajouter un événement "clic" sur le bouton hamburger
        hamburger.addEventListener('click', function() {
            // Basculer (toggle) la classe 'nav-menu-active' sur le menu
            // Si elle existe, la supprimer ; si elle n'existe pas, l'ajouter
            navMenu.classList.toggle('nav-menu-active');
            
            // Basculer la classe 'hamburger-active' sur le bouton
            // Pour transformer les 3 lignes en X
            hamburger.classList.toggle('hamburger-active');
        });
        
        // Fermer le menu automatiquement quand on clique sur un lien
        const navLinks = document.querySelectorAll('.nav-menu a'); // Tous les liens du menu
        navLinks.forEach(link => {
            link.addEventListener('click', function() {
                // Supprimer les classes actives pour fermer le menu
                navMenu.classList.remove('nav-menu-active');
                hamburger.classList.remove('hamburger-active');
            });
        });
    }
});

/* ===============================
   SÉLECTION DE MÉDIA POUR EMPRUNT
   =============================== */

// Script pour faciliter la sélection de média dans la page de création d'emprunt
document.addEventListener('DOMContentLoaded', function() {
    const selectButtons = document.querySelectorAll('.select-media');
    const mediaSelect = document.getElementById('media_id');
    
    // Vérifier si les éléments existent (page de création d'emprunt)
    if (selectButtons.length > 0 && mediaSelect) {
        selectButtons.forEach(button => {
            button.addEventListener('click', function() {
                const mediaId = this.getAttribute('data-media-id');
                mediaSelect.value = mediaId;
                
                // Scroll vers le formulaire
                mediaSelect.scrollIntoView({ behavior: 'smooth' });
                
                //  ajouter un effet visuel
                this.style.transform = 'scale(0.95)';
                setTimeout(() => {
                    this.style.transform = 'scale(1)';
                }, 150);
            });
        });
    }
});