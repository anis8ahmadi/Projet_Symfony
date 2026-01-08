#!/bin/bash

# Script de déploiement pour E-Learning
echo "🚀 Déploiement de E-Learning..."

# Vérification des prérequis
echo "📋 Vérification des prérequis..."
php --version || { echo "❌ PHP non trouvé"; exit 1; }
composer --version || { echo "❌ Composer non trouvé"; exit 1; }

# Installation des dépendances
echo "📦 Installation des dépendances..."
composer install --no-dev --optimize-autoloader

# Configuration de l'environnement
echo "⚙️ Configuration de l'environnement..."
if [ ! -f .env.local ]; then
    echo "📝 Création du fichier .env.local..."
    cp .env .env.local
    echo "✏️ Veuillez modifier .env.local avec vos paramètres de production"
fi

# Base de données
echo "🗄️ Configuration de la base de données..."
php bin/console doctrine:database:create --if-not-exists
php bin/console doctrine:migrations:migrate --no-interaction

# Fixtures (optionnel en production)
read -p "🎭 Charger les données de test ? (y/N): " -n 1 -r
echo
if [[ $REPLY =~ ^[Yy]$ ]]; then
    php bin/console doctrine:fixtures:load --no-interaction
fi

# Cache
echo "🧹 Nettoyage du cache..."
php bin/console cache:clear --env=prod
php bin/console cache:warmup --env=prod

# Assets
echo "🎨 Installation des assets..."
php bin/console assets:install public --symlink --relative

# Permissions
echo "🔐 Configuration des permissions..."
chmod -R 755 var/
chmod -R 755 public/uploads/

# Vérification de sécurité
echo "🔒 Vérification de sécurité..."
if [ -f composer.lock ]; then
    composer audit || echo "⚠️ Vulnérabilités détectées, veuillez mettre à jour"
fi

echo "✅ Déploiement terminé !"
echo "🌐 Votre application est prête à être utilisée"
echo ""
echo "📚 Comptes de test disponibles :"
echo "   Admin: admin@elearning.com / admin123"
echo "   Enseignant: marie.dupont@elearning.com / teacher123"
echo "   Étudiant: alice.johnson@elearning.com / student123"
echo ""
echo "🚀 Démarrez le serveur avec: symfony serve ou php -S localhost:8000 -t public/"