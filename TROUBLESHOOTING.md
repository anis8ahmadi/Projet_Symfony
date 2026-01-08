# Guide de Dépannage - E-Learning

## 🔧 Problèmes Courants et Solutions

### ❌ Erreur "Invalid CSRF token"

**Causes possibles :**
1. Cache du navigateur
2. Session expirée
3. Configuration CSRF manquante
4. APP_SECRET non défini

**Solutions :**

#### 1. Vider le cache du navigateur
- **Chrome/Edge :** Ctrl+Shift+R ou F12 > Network > Disable cache
- **Firefox :** Ctrl+Shift+R ou F12 > Network > Disable cache

#### 2. Vérifier la configuration
```bash
# Nettoyer le cache Symfony
php bin/console cache:clear

# Vérifier que APP_SECRET est défini dans .env
grep APP_SECRET .env
```

#### 3. Redémarrer le serveur
```bash
# Arrêter le serveur (Ctrl+C)
# Puis redémarrer
symfony serve
```

#### 4. Tester avec l'outil de debug
Accéder à : `http://localhost:8000/debug/csrf`

---

### ❌ Problème de Connexion (page se rafraîchit)

**Causes possibles :**
1. APP_SECRET manquant
2. Noms de champs incorrects
3. Configuration de sécurité

**Solutions :**

#### 1. Vérifier APP_SECRET
```bash
# Dans .env, s'assurer que APP_SECRET n'est pas vide
APP_SECRET=a1b2c3d4e5f6g7h8i9j0k1l2m3n4o5p6q7r8s9t0u1v2w3x4y5z6
```

#### 2. Vérifier les champs du formulaire
Le formulaire de connexion doit utiliser :
- `_username` (pas `email`)
- `_password` (pas `password`)

---

### ❌ Erreur 500 lors de l'upload de fichiers

**Causes possibles :**
1. Dossier d'upload manquant
2. Permissions insuffisantes
3. Fichier trop volumineux

**Solutions :**

#### 1. Créer le dossier d'upload
```bash
mkdir -p public/uploads/courses
```

#### 2. Vérifier la taille maximale
Dans `php.ini` :
```ini
upload_max_filesize = 50M
post_max_size = 50M
```

---

### ❌ Base de données corrompue

**Solution :**
```bash
# Supprimer et recréer la base de données
rm var/data.db
php bin/console doctrine:migrations:migrate --no-interaction
php bin/console doctrine:fixtures:load --no-interaction
```

---

## 🧪 Tests de Diagnostic

### Test de connexion automatisé
```bash
php bin/phpunit tests/Security/LoginTest.php
```

### Test complet de l'application
```bash
php bin/phpunit
```

### Vérifier les routes
```bash
php bin/console debug:router
```

---

## 📞 Support

Si les problèmes persistent :

1. **Vérifier les logs :** `var/log/dev.log`
2. **Activer le mode debug :** `APP_ENV=dev` dans `.env`
3. **Consulter la barre de debug Symfony** en bas de page

---

## ✅ Checklist de Vérification

- [ ] APP_SECRET défini dans .env
- [ ] Cache Symfony nettoyé
- [ ] Cache navigateur vidé
- [ ] Serveur redémarré
- [ ] Dossiers d'upload créés
- [ ] Tests passent
- [ ] Base de données migrée