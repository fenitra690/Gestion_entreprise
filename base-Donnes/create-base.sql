
DROP DATABASE IF EXISTS gestion_entreprise;

-- Crée la base de données avec le bon encodage
CREATE DATABASE gestion_entreprise 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

-- Utilise la nouvelle base de données
USE gestion_entreprise;  

-- Message de confirmation 
SELECT 'Base de données créée avec succès avec support UTF-8!' AS Status;