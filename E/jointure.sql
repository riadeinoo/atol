CREATE DATABASE IF NOT EXISTS ateliers_velo;
USE ateliers_velo;
SELECT locations.client, velos.modele
FROM locations
INNER JOIN velos ON locations.velo_id = velos.id;