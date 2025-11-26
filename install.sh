#!/bin/bash

# Couleurs pour les messages
GREEN='\033[0;32m'
BLUE='\033[0;34m'
YELLOW='\033[1;33m'
RED='\033[0;31m'
NC='\033[0m' # No Color

# Fonction pour afficher les messages
print_step() {
    echo -e "\n${BLUE}==>${NC} ${1}"
}

print_success() {
    echo -e "${GREEN}✓${NC} ${1}"
}

print_error() {
    echo -e "${RED}✗${NC} ${1}"
}

print_warning() {
    echo -e "${YELLOW}⚠${NC} ${1}"
}

# Fonction pour vérifier si une commande existe
command_exists() {
    command -v "$1" >/dev/null 2>&1
}

# Banner
echo -e "${BLUE}"
cat << "EOF"
╔═══════════════════════════════════════════════════════════╗
║   Installation du Test Technique Frontend                ║
║   Laravel + jQuery/AlpineJS → Vue.js                      ║
╚═══════════════════════════════════════════════════════════╝
EOF
echo -e "${NC}"

# Vérification des prérequis
print_step "Vérification des prérequis..."

MISSING_REQUIREMENTS=0

if ! command_exists php; then
    print_error "PHP n'est pas installé"
    MISSING_REQUIREMENTS=1
else
    PHP_VERSION=$(php -r "echo PHP_VERSION;")
    print_success "PHP ${PHP_VERSION} détecté"
fi

if ! command_exists composer; then
    print_error "Composer n'est pas installé"
    MISSING_REQUIREMENTS=1
else
    print_success "Composer détecté"
fi

if ! command_exists node; then
    print_error "Node.js n'est pas installé"
    MISSING_REQUIREMENTS=1
else
    NODE_VERSION=$(node -v)
    print_success "Node.js ${NODE_VERSION} détecté"
fi

if ! command_exists npm; then
    print_error "npm n'est pas installé"
    MISSING_REQUIREMENTS=1
else
    NPM_VERSION=$(npm -v)
    print_success "npm ${NPM_VERSION} détecté"
fi

# Si des prérequis manquent, arrêter
if [ $MISSING_REQUIREMENTS -eq 1 ]; then
    print_error "Certains prérequis sont manquants. Veuillez les installer avant de continuer."
    echo ""
    echo "Pour plus d'informations, consultez le README.md"
    exit 1
fi

# Installation des dépendances PHP
print_step "Installation des dépendances PHP (Composer)..."
if composer install; then
    print_success "Dépendances PHP installées"
else
    print_error "Erreur lors de l'installation des dépendances PHP"
    exit 1
fi

# Installation des dépendances Node
print_step "Installation des dépendances Node (npm)..."
if npm install; then
    print_success "Dépendances Node installées"
else
    print_error "Erreur lors de l'installation des dépendances Node"
    exit 1
fi

# Configuration de l'environnement
print_step "Configuration de l'environnement..."
if [ ! -f .env ]; then
    if cp .env.example .env; then
        print_success "Fichier .env créé"
    else
        print_error "Impossible de créer le fichier .env"
        exit 1
    fi
else
    print_warning "Le fichier .env existe déjà (non écrasé)"
fi

# Génération de la clé d'application
print_step "Génération de la clé d'application Laravel..."
if php artisan key:generate; then
    print_success "Clé d'application générée"
else
    print_error "Erreur lors de la génération de la clé"
    exit 1
fi

# Création du fichier de base de données SQLite si nécessaire
print_step "Préparation de la base de données SQLite..."
if [ ! -f database/database.sqlite ]; then
    if touch database/database.sqlite; then
        print_success "Fichier database.sqlite créé"
    else
        print_error "Impossible de créer database/database.sqlite"
        exit 1
    fi
else
    print_warning "Le fichier database.sqlite existe déjà"
fi

# Migration et peuplement de la base de données
print_step "Migration et peuplement de la base de données..."
if php artisan migrate:fresh --seed --force; then
    print_success "Base de données créée et peuplée (75 entrées de test)"
else
    print_error "Erreur lors de la migration"
    exit 1
fi

# Build des assets
print_step "Compilation des assets (Vite)..."
if npm run build; then
    print_success "Assets compilés"
else
    print_error "Erreur lors de la compilation des assets"
    exit 1
fi

# Message de succès final
echo ""
echo -e "${GREEN}"
cat << "EOF"
╔═══════════════════════════════════════════════════════════╗
║              ✓ Installation terminée !                    ║
╚═══════════════════════════════════════════════════════════╝
EOF
echo -e "${NC}"

echo -e "${BLUE}Prochaines étapes :${NC}"
echo ""
echo "1. Démarrer le serveur de développement :"
echo -e "   ${YELLOW}npm run dev${NC}        (dans un terminal)"
echo ""
echo "2. Démarrer le serveur Laravel :"
echo -e "   ${YELLOW}php artisan serve${NC}  (dans un autre terminal)"
echo ""
echo "3. Ouvrir votre navigateur :"
echo -e "   ${YELLOW}http://localhost:8000${NC}"
echo ""
echo -e "${BLUE}Ressources utiles :${NC}"
echo "  📖 Guide du candidat : resources/js/vue/README.md"
echo "  📊 Composants exemples : resources/js/vue/components/"
echo "  🎯 Mission : Migrer jQuery/AlpineJS vers Vue.js"
echo ""
echo -e "${GREEN}Bon test ! 🚀${NC}"
echo ""
