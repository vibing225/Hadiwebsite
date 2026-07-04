# Manuel d'Utilisation du Site Web

## Table des Matières

1. [Introduction](#introduction)
2. [Accès au Panneau d'Administration](#accès-au-panneau-dadministration)
3. [Gestion des Contenus](#gestion-des-contenus)
4. [Bonnes Pratiques pour les Fichiers](#bonnes-pratiques-pour-les-fichiers)
5. [Gestion des Images et Vidéos](#gestion-des-images-et-vidéos)
6. [Maintenance et Sécurité](#maintenance-et-sécurité)
7. [Dépannage](#dépannage)

---

## Introduction

Ce manuel vous guide dans l'utilisation et la maintenance du site web. Suivez ces recommandations pour assurer un bon fonctionnement du site et éviter les problèmes de performance.

---

## Accès au Panneau d'Administration

### Connexion

1. Accédez à l'URL : `https://votre-domaine.com/admin/login.php`
2. Entrez votre nom d'utilisateur et mot de passe
3. Cliquez sur "Se connecter"

**Important :** Gardez vos identifiants en lieu sûr et ne les partagez pas.

---

## Gestion des Contenus

### Articles (Actualités)

**Pour ajouter un article :**
1. Allez dans "Articles" → "Ajouter un article"
2. Remplissez le titre et le contenu
3. Ajoutez une image de mise en avant (optionnel)
4. Sélectionnez une catégorie
5. Choisissez le statut "Publié"
6. Cliquez sur "Enregistrer"

**Bonnes pratiques :**
- Écrivez des titres clairs et concis
- Utilisez des images optimisées (voir section [Gestion des Images](#gestion-des-images-et-vidéos))
- Publiez régulièrement du contenu pour garder le site actif

### Partenaires

**Pour ajouter un partenaire :**
1. Allez dans "Partenaires" → "Ajouter un partenaire"
2. Entrez le nom du partenaire
3. Téléchargez le logo (format PNG ou JPG de préférence)
4. Ajoutez le site web (optionnel)
5. Cliquez sur "Enregistrer"

**Bonnes pratiques :**
- Utilisez des logos de haute qualité mais optimisés
- Limitez le nombre de partenaires affichés (5-10 maximum)
- Vérifiez régulièrement que les liens des partenaires fonctionnent

### Galerie Carousel

**Pour ajouter une image au carousel :**
1. Allez dans "Galerie Carousel" → "Ajouter une image"
2. Téléchargez l'image
3. Ajoutez une légende (optionnel)
4. Définissez l'ordre d'affichage
5. Cliquez sur "Enregistrer"

**Bonnes pratiques :**
- Utilisez des images de même taille pour une cohérence visuelle
- Limitez à 5-7 images maximum pour ne pas surcharger le carousel
- Optimisez les images avant le téléchargement

---

## Bonnes Pratiques pour les Fichiers

### Taille des Fichiers

**Images :**
- **Logos de partenaires :** Maximum 500 KB
- **Images de carousel :** Maximum 1 MB
- **Images d'articles :** Maximum 2 MB
- **Images de mise en avant :** Maximum 3 MB

### Formats Recommandés

**Images :**
- **JPG/PNG :** Pour les photos et logos
- **WebP :** Pour une meilleure compression (si supporté)
- **Évitez :** BMP, TIFF (trop volumineux)

### Optimisation des Images

**Avant de télécharger :**
1. Redimensionnez les images à la taille d'affichage réelle
2. Compressez les images (utilisez TinyPNG, Squoosh, ou similaire)
3. Utilisez le format approprié (JPG pour les photos, PNG pour les logos)

**Outils recommandés :**
- TinyPNG (https://tinypng.com)
- Squoosh (https://squoosh.app)
- Adobe Photoshop (Enregistrer pour le web)

---

## Gestion des Images et Vidéos

### Pourquoi l'Optimisation est Importante

Des fichiers non optimisés peuvent :
- **Ralentir le site web**
- **Augmenter les coûts d'hébergement**
- **Affecter l'expérience utilisateur**
- **Réduire le référencement (SEO)**

### Nettoyage Régulier

---

## Maintenance et Sécurité

### Sauvegardes

**Effectuez des sauvegardes régulières :**
- **Base de données :** Exportez via phpMyAdmin chaque mois
- **Fichiers :** Téléchargez une copie du site chaque trimestre
- **Conservez :** Gardez au moins 3 sauvegardes différentes

### Mises à jour

**Mettez à jour :**
- Le contenu régulièrement
- Les plugins (si applicable)
- La version PHP (via votre hébergeur)

### Sécurité

**Protégez votre site :**
- Utilisez un mot de passe fort (minimum 12 caractères, mélange de lettres, chiffres et symboles)
- Changez votre mot de passe tous les 3-6 mois
- Ne partagez jamais vos identifiants
- Surveillez les activités suspectes dans les logs

---

## Dépannage

### Problèmes Courants

**Le site est lent :**
- Vérifiez la taille des images et vidéos
- Nettoyez les anciens fichiers
- Contactez votre hébergeur pour vérifier les ressources

**Impossible de télécharger un fichier :**
- Vérifiez la taille du fichier (respectez les limites)
- Vérifiez le format du fichier
- Assurez-vous que le dossier `uploads/` a les bonnes permissions (755)

**Les images ne s'affichent pas :**
- Vérifiez que les fichiers existent dans le dossier `uploads/`
- Vérifiez les permissions des fichiers (644)
- Videz le cache de votre navigateur

**Erreur de connexion au panneau d'administration :**
- Vérifiez vos identifiants
- Réinitialisez votre mot de passe si nécessaire (contactez le développeur)
- Vérifiez que votre compte n'est pas verrouillé

### Quand Contacter le Développeur

Contactez le développeur si :
- Vous voyez des messages d'erreur inconnus
- Le site est complètement inaccessible
- Vous avez besoin de modifications techniques importantes
- Vous avez oublié vos identifiants et ne pouvez pas les réinitialiser

---

## Résumé des Points Clés

### À Faire
- ✅ Optimisez toutes les images avant le téléchargement
- ✅ Compressez les vidéos (10-30 secondes, max 50 MB)
- ✅ Limitez le nombre de fichiers affichés
- ✅ Faites des sauvegardes régulières
- ✅ Utilisez des mots de passe forts
- ✅ Nettoyez les anciens fichiers régulièrement

### À Éviter
- ❌ Télécharger des images non compressées
- ❌ Utiliser des vidéos trop longues ou volumineuses
- ❌ Partager vos identifiants
- ❌ Ignorer les messages d'erreur
- ❌ Surcharger le site avec trop de contenu

---

## Support

Pour toute question technique ou problème non résolu, contactez le développeur original du site.

**Note :** Ce manuel est destiné à l'utilisation quotidienne du site. Pour des modifications techniques importantes ou des problèmes complexes, il est recommandé de faire appel à un professionnel.

---

*Document rédigé pour faciliter la gestion et la maintenance du site web.*
