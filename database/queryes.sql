-- -- Quelle est la liste des ateliers avec le nom de leur animateur ?

SELECT a.titre,u.nom AS animateur
FROM atelier a
INNER JOIN utilisateurs u
ON a.utilisateur_id = u.utilisateur_id;


-- -- Combien d'ateliers chaque utilisateur anime-t-il ?

SELECT  u.nom, COUNT(a.id_atelier) AS nombre_ateliers
FROM utilisateurs u
LEFT JOIN atelier a
ON u.utilisateur_id = a.utilisateur_id
GROUP BY u.utilisateur_id;


-- -- Quelles compétences sont mobilisées par chaque atelier ?

SELECT c.nom,a.titre,a.id 
FROM competance c INNER JOIN atelier_competence ac 
ON ac.competence_id = c.id
INNER JOIN atelier a
ON ac.atelier_id = a.id 
GROUP BY a.id, a.titre ;




-- -- Combien d'ateliers y a-t-il par compétence ?

SELECT c.nom,COUNT(ac.atelier_id) AS nombre_ateliers
FROM competance c
LEFT JOIN atelier_competence ac
ON c.id_competance = ac.competence_id
GROUP BY c.id_competance, c.nom;



-- -- Combien d'ateliers et quel prix moyen par domaine de compétence ?
SELECT c.domaine, COUNT(a.id_atelier) AS nombre_ateliers, AVG(a.prix) AS prix_moyen
FROM competance c
INNER JOIN atelier_competence ac
ON c.id_competance = ac.competence_id
INNER JOIN atelier a
ON ac.atelier_id = a.id_atelier
GROUP BY c.domaine;



-- -- Quelles compétences sont liées à au moins 3 ateliers ?

SELECT c.nom , COUNT(a.id) AS count_categorie
FROM competance c
INNER JOIN  atelier a
ON a.id = c.id 
HAVING COUNT(a.id) > 3;





-- -- Quels utilisateurs n'animent aucun atelier ?

 SELECT u.nom, FROM utilisateurs u
 LEFT JOIN atelier  a
 ON a.id = u.id
 WHERE a.id IS NULL;



-- -- Quelles compétences ne sont utilisées par aucun atelier ?

SELECT   c.id,c.nom, FROM competance c
 LEFT JOIN atelier_competence  ac
 ON ac.id = c.id
 WHERE ac.id IS NULL;





-- -- Quels sont les 3 animateurs qui proposent le plus de places au total ?


SELECT u.nom,SUM(a.nbr_places) AS total_places
FROM utilisateurs
INNER JOIN atelier
ON u.id = a.id
GROUP BY u.nom
ORDER BY total_places DESC
LIMIT 3;