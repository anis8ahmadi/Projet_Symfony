# E-Learning Platform

Une plateforme d'apprentissage en ligne sécurisée développée avec Symfony pour un projet universitaire du module "Développement des Applications Sécurisées".

## 🎯 Objectifs du Projet

Développer une application E-Learning complète avec :
- **Partie Client** : Site web pour étudiants et enseignants
- **Partie Administration** : Dashboard sécurisé pour les administrateurs
- **Sécurité** : Implémentation des meilleures pratiques de sécurité web

## 🏗️ Architecture Technique

- **Framework** : Symfony 7.4
- **ORM** : Doctrine
- **Base de données** : SQLite (développement) / MySQL (production)
- **Frontend** : Bootstrap 5 + Twig
- **Upload** : VichUploaderBundle
- **Sécurité** : Symfony Security Bundle

## 👥 Types d'Utilisateurs

### 🔐 Administrateur
- Dashboard de supervision
- Gestion des utilisateurs (CRUD)
- Statistiques détaillées :
  - Nombre d'enseignants/étudiants
  - Nombre de cours par matière
  - Activité récente

### 👨‍🏫 Enseignant
- Création et gestion de cours
- Upload de ressources (PDF/Vidéos)
- Suivi des inscriptions et avis
- Spécialisation par domaine

### 👨‍🎓 Étudiant
- Recherche et consultation de cours
- Inscription aux cours
- Accès aux ressources pédagogiques
- Système d'avis et notation

## 🚀 Fonctionnalités Principales

### Gestion des Cours
- **Création** : Titre, description, matière, niveau
- **Ressources** : Upload PDF/Vidéos (max 50MB)
- **Catégorisation** : Par matière et niveau scolaire
- **Évaluation** : Système de notes (1-5 étoiles)

### Système d'Inscription
- **Abonnement** : Inscription simple aux cours
- **Suivi** : Dashboard personnalisé
- **Historique** : Cours suivis et avis donnés

### Recherche et Filtrage
- **Moteur de recherche** : Par titre, description, enseignant
- **Filtres** : Matière, niveau scolaire
- **Tri** : Popularité, date de création, note

## 🔒 Sécurité et Confidentialité

Cette application E-Learning implémente un système de sécurité multicouche conforme aux standards OWASP Top 10, garantissant la protection des données utilisateur et l'intégrité de la plateforme éducative.

### 🛡️ Architecture de Sécurité

Notre approche de sécurité repose sur le principe de défense en profondeur, avec plusieurs couches de protection :

#### 1. Protection contre les Attaques XSS (Cross-Site Scripting)
**Implémentation technique :**
- **Échappement automatique Twig** : Tous les contenus dynamiques sont automatiquement sécurisés
- **Filtrage des entrées utilisateur** : Validation stricte de tous les champs de formulaire
- **Sanitisation HTML** : Nettoyage des contenus avant stockage en base de données

**Exemple d'implémentation :**
```twig
{# Échappement automatique pour les données utilisateur #}
<h1>{{ course.title }}</h1> {# Sécurisé automatiquement #}
<p>{{ course.description|nl2br }}</p> {# Conversion sécurisée des retours à la ligne #}
```

#### 2. Protection CSRF (Cross-Site Request Forgery)
**Mécanismes mis en place :**
- **Tokens CSRF globaux** : Activation dans la configuration framework
- **Protection automatique des formulaires** : Génération de tokens uniques pour chaque session
- **Gestion intelligente des erreurs** : Listener personnalisé pour une expérience utilisateur optimale
- **Renouvellement automatique** : Système JavaScript pour éviter l'expiration des tokens

**Configuration sécurisée :**
```yaml
# config/packages/framework.yaml
framework:
    csrf_protection: true
    session:
        cookie_secure: auto
        cookie_samesite: lax
```

#### 3. Prévention des Injections SQL
**Stratégies de protection :**
- **ORM Doctrine exclusif** : Utilisation de requêtes préparées pour toutes les interactions base de données
- **Paramètres liés** : Séparation stricte entre code et données
- **Validation des types** : Vérification des formats avant traitement

**Exemple de requête sécurisée :**
```php
public function findCoursesByTeacher(User $teacher): array
{
    return $this->createQueryBuilder('c')
        ->where('c.teacher = :teacher')
        ->andWhere('c.isActive = :active')
        ->setParameter('teacher', $teacher)
        ->setParameter('active', true)
        ->orderBy('c.createdAt', 'DESC')
        ->getQuery()
        ->getResult();
}
```

### 🔐 Système d'Authentification Avancé

#### Chiffrement des Mots de Passe
**Technologies utilisées :**
- **Algorithme Argon2/Bcrypt** : Hashage adaptatif selon la disponibilité système
- **Salt automatique** : Génération unique pour chaque mot de passe
- **Coût configurable** : Optimisation sécurité/performance selon l'environnement
- **Politique de complexité** : Validation de la robustesse des mots de passe

**Configuration de hashage :**
```php
// config/packages/security.yaml
security:
    password_hashers:
        App\Entity\User:
            algorithm: auto
            cost: 12 # Production
```

#### Contrôle d'Accès Basé sur les Rôles (RBAC)
**Hiérarchie des permissions :**
- **ROLE_ADMIN** : Administration complète de la plateforme
- **ROLE_TEACHER** : Gestion des cours et suivi des étudiants
- **ROLE_STUDENT** : Accès aux cours et fonctionnalités d'apprentissage

**Implémentation granulaire :**
```php
#[Route('/admin')]
#[IsGranted('ROLE_ADMIN')]
class AdminController extends AbstractController
{
    #[Route('/users', name: 'admin_users')]
    public function manageUsers(): Response
    {
        // Accès restreint aux administrateurs uniquement
    }
}
```

#### Gestion Sécurisée des Sessions
**Fonctionnalités de sécurité :**
- **Régénération d'ID de session** : Nouveau token après authentification
- **Expiration intelligente** : Timeout adaptatif selon l'activité
- **Remember Me sécurisé** : Persistance optionnelle avec clé secrète
- **Protection contre le vol de session** : Validation de l'empreinte utilisateur

### 📤 Sécurisation des Téléchargements

#### Validation Multi-Niveaux des Fichiers
**Contrôles implémentés :**
- **Whitelist des types MIME** : Seuls PDF et vidéos éducatives autorisés
- **Vérification d'extension** : Double contrôle extension/contenu réel
- **Limitation de taille** : Maximum 50MB pour optimiser les performances
- **Scan antivirus** : Vérification de l'intégrité des fichiers uploadés

**Configuration VichUploader :**
```php
class Course
{
    #[Vich\UploadableField(mapping: 'course_files')]
    #[Assert\File(
        maxSize: '50M',
        mimeTypes: [
            'application/pdf',
            'video/mp4',
            'video/webm'
        ],
        mimeTypesMessage: 'Format de fichier non autorisé pour des raisons de sécurité'
    )]
    private ?File $courseFile = null;
}
```

#### Stockage Sécurisé et Isolé
**Architecture de stockage :**
- **Répertoires cloisonnés** : Séparation par type de contenu
- **Nommage cryptographique** : Prévention des conflits et attaques par nom
- **Permissions restrictives** : Accès contrôlé selon les rôles utilisateur
- **Nettoyage automatique** : Suppression des fichiers orphelins

### 🔍 Validation et Sanitisation Complètes

#### Validation Côté Serveur Robuste
**Mécanismes de contrôle :**
- **Contraintes Symfony Validator** : Validation déclarative sur les entités
- **Messages d'erreur sécurisés** : Aucune fuite d'information système
- **Validation en cascade** : Contrôle des relations entre entités
- **Échappement des messages** : Protection contre l'injection dans les retours

**Exemple de validation d'entité :**
```php
class User
{
    #[Assert\NotBlank(message: 'Le prénom est obligatoire')]
    #[Assert\Length(
        min: 2,
        max: 50,
        minMessage: 'Le prénom doit contenir au moins {{ limit }} caractères'
    )]
    private ?string $firstName = null;

    #[Assert\Email(message: 'Format d\'email invalide')]
    #[UniqueEntity(
        fields: ['email'],
        message: 'Un compte existe déjà avec cette adresse email'
    )]
    private ?string $email = null;
}
```

#### Sanitisation Préventive des Données
**Processus de nettoyage :**
- **Filtrage des caractères spéciaux** : Suppression des séquences dangereuses
- **Normalisation Unicode** : Standardisation de l'encodage des caractères
- **Validation des formats** : Contrôle strict des patterns attendus
- **Limitation des longueurs** : Prévention des attaques par débordement

### 🚨 Gestion Proactive des Erreurs

#### Système de Logging Sécurisé
**Surveillance et traçabilité :**
- **Logs d'authentification** : Enregistrement des tentatives de connexion
- **Audit des actions sensibles** : Traçabilité des modifications critiques
- **Monitoring des exceptions** : Détection automatique des anomalies
- **Alertes en temps réel** : Notification des incidents de sécurité

**Implémentation du logging :**
```php
class SecurityEventListener
{
    public function onAuthenticationFailure(AuthenticationFailureEvent $event): void
    {
        $this->logger->warning('Échec d\'authentification', [
            'username' => $event->getAuthenticationToken()->getUsername(),
            'ip' => $event->getRequest()->getClientIp(),
            'user_agent' => $event->getRequest()->headers->get('User-Agent'),
            'timestamp' => new \DateTime()
        ]);
    }
}
```

#### Pages d'Erreur Sécurisées
**Gestion des exceptions :**
- **Messages génériques** : Aucune révélation d'informations techniques
- **Redirection intelligente** : Orientation vers des pages appropriées
- **Logging détaillé** : Enregistrement complet pour le débogage
- **Interface cohérente** : Maintien de l'expérience utilisateur

### 🔧 Configuration de Production Sécurisée

#### Variables d'Environnement Protégées
**Gestion des secrets :**
- **APP_SECRET** : Clé cryptographique pour le chiffrement des sessions
- **DATABASE_URL** : Chaîne de connexion sécurisée avec authentification
- **Séparation des environnements** : Configurations distinctes dev/test/prod

#### Headers de Sécurité HTTP
**Protection navigateur :**
- **Content-Security-Policy** : Contrôle des ressources autorisées
- **X-Frame-Options** : Protection contre le clickjacking
- **Strict-Transport-Security** : Enforcement HTTPS obligatoire
- **X-Content-Type-Options** : Prévention du MIME sniffing

### 🧪 Tests de Sécurité Automatisés

#### Suite de Tests Complète
**Couverture des tests :**
- **Tests d'authentification** : Vérification des contrôles d'accès
- **Tests de validation** : Validation des contraintes de sécurité
- **Tests d'injection** : Simulation d'attaques courantes
- **Tests de permissions** : Vérification des autorisations par rôle

**Exemple de test de sécurité :**
```php
class SecurityControllerTest extends WebTestCase
{
    public function testUnauthorizedAccessRedirectsToLogin(): void
    {
        $client = static::createClient();
        $client->request('GET', '/admin/dashboard');
        
        $this->assertResponseRedirects('/login');
    }

    public function testCsrfTokenValidation(): void
    {
        $client = static::createClient();
        $client->request('POST', '/course/create', [
            'course' => ['title' => 'Test sans token CSRF']
        ]);
        
        $this->assertResponseStatusCodeSame(403);
    }
}
```

### 📊 Monitoring et Conformité

#### Surveillance Continue
**Métriques de sécurité :**
- **Taux d'échec d'authentification** : Détection des attaques par force brute
- **Analyse des patterns d'accès** : Identification des comportements suspects
- **Performance des validations** : Optimisation des contrôles de sécurité
- **Audit de conformité** : Respect des standards de sécurité

Cette architecture de sécurité multicouche garantit une protection robuste contre les menaces contemporaines tout en maintenant une expérience utilisateur fluide et intuitive pour tous les acteurs de la plateforme éducative.

## 📦 Installation

### Prérequis
- PHP 8.2+
- Composer
- Symfony CLI (optionnel)

### Étapes d'Installation

1. **Cloner le projet**
```bash
git clone [url-du-repo]
cd elearning
```

2. **Installer les dépendances**
```bash
composer install
```

3. **Configurer la base de données**
```bash
# Modifier le .env si nécessaire
DATABASE_URL="sqlite:///%kernel.project_dir%/var/data.db"
```

4. **Créer la base de données**
```bash
php bin/console doctrine:migrations:migrate
```

5. **Charger les données de test**
```bash
php bin/console doctrine:fixtures:load
```

6. **Démarrer le serveur**
```bash
symfony serve
# ou
php -S localhost:8000 -t public/
```

## 👤 Comptes de Test

### Administrateur
- **Email** : admin@elearning.com
- **Mot de passe** : admin123

### Enseignants
- **Email** : marie.dupont@elearning.com
- **Mot de passe** : teacher123
- (Autres enseignants disponibles dans les fixtures)

### Étudiants
- **Email** : alice.johnson@elearning.com
- **Mot de passe** : student123
- (Autres étudiants disponibles dans les fixtures)

## 📁 Structure du Projet

```
elearning/
├── src/
│   ├── Controller/          # Contrôleurs
│   ├── Entity/             # Entités Doctrine
│   ├── Form/               # Formulaires Symfony
│   ├── Repository/         # Repositories Doctrine
│   └── DataFixtures/       # Données de test
├── templates/              # Templates Twig
│   ├── admin/             # Templates admin
│   ├── teacher/           # Templates enseignant
│   ├── student/           # Templates étudiant
│   ├── course/            # Templates cours
│   ├── security/          # Templates auth
│   └── home/              # Templates publics
├── public/
│   └── uploads/           # Fichiers uploadés
└── config/                # Configuration Symfony
```

## 🎨 Interface Utilisateur

- **Design** : Bootstrap 5 responsive
- **Icons** : Bootstrap Icons
- **Navigation** : Menu adaptatif selon le rôle
- **Feedback** : Messages flash pour les actions
- **Accessibilité** : Respect des standards WCAG

## 📊 Fonctionnalités Avancées

### Dashboard Administrateur
- Statistiques en temps réel
- Graphiques de répartition
- Gestion des utilisateurs
- Supervision des cours

### Système de Notation
- Notes de 1 à 5 étoiles
- Commentaires optionnels
- Calcul automatique de la moyenne
- Affichage des avis sur les cours

### Upload Sécurisé
- Validation des types MIME
- Limitation de taille (50MB)
- Nommage unique des fichiers
- Stockage organisé par cours

## 🔧 Configuration de Production

### Base de Données MySQL
```env
DATABASE_URL="mysql://user:password@127.0.0.1:3306/elearning?serverVersion=8.0.32&charset=utf8mb4"
```

### Variables d'Environnement
```env
APP_ENV=prod
APP_SECRET=your-secret-key
DATABASE_URL=your-database-url
MAILER_DSN=your-mailer-dsn
```

### Optimisations
```bash
# Cache de production
php bin/console cache:clear --env=prod

# Optimisation Composer
composer install --no-dev --optimize-autoloader

# Assets
php bin/console assets:install --env=prod
```

## 🧪 Tests et Validation

### Tests de Sécurité
- Validation des protections XSS
- Tests d'injection SQL
- Vérification des tokens CSRF
- Tests d'autorisation par rôle

### Tests Fonctionnels
- Inscription/Connexion
- Création de cours
- Système d'inscription
- Upload de fichiers

## 📝 Améliorations Futures

- [ ] API REST pour mobile
- [ ] Système de notifications
- [ ] Chat en temps réel
- [ ] Certificats de completion
- [ ] Paiements en ligne
- [ ] Analytics avancés

## 🤝 Contribution

Ce projet est développé dans le cadre d'un projet universitaire. Les contributions sont les bienvenues pour l'amélioration continue.

## 📄 Licence

Projet éducatif - Tous droits réservés

---

**Développé avec ❤️ et Symfony**