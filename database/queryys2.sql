-- Quelle est la liste des ateliers avec le nom de leur animateur ?

SELECT a.title,u.nom 
FROM atelier a
JOIN utilisateurs u
ON u.utilisateur_id=a.id_atelier;




-- Combien d'ateliers chaque utilisateur anime-t-il ?

SELECT COUNT(atelier.utilisateur_id) ,utilisateurs.nom,utilisateurs.id
FROM atelier INNER JOIN utilisateurs
 ON atelier.utilisateur_id = utilisateurs.id
 GROUP BY utilisateurs.id;

-- Quelles compétences sont mobilisées par chaque atelier ?
SELECT STRING_AGG(c.nom, '**') AS skills, a.titre, a.id 
FROM competance c INNER JOIN atelier_competence ac 
ON ac.competence_id = c.id
INNER JOIN atelier a
ON ac.atelier_id = a.id 
GROUP BY a.id, a.titre ;

-- Combien d'ateliers y a-t-il par compétence ?
SELECT c.id, c.nom, COUNT(a.id) AS nbr_atelier
FROM competance AS c 
INNER JOIN atelier_competence ac
ON ac.competence_id = c.id
INNER JOIN atelier AS a
ON ac.atelier_id = a.id 
GROUP BY c.id, c.nom;






-- Combien d'ateliers et quel prix moyen par domaine de compétence ?
SELECT
c.domaine,
COUNT(a.id) AS nb_atelier,
ROUND(AVG(a.prix),2)
FROM competance c
INNER JOIN atelier_competence ac
ON ac.competence_id = c.id
INNER JOIN atelier AS a
ON ac.atelier_id = a.id 
GROUP BY c.domaine;





-- Quelles compétences sont liées à au moins 3 ateliers ?

SELECT 
c.nom,
COUNT (a.id) AS nombre_atelier
FROM competance c
INNER JOIN atelier_competence ac
ON  c.id = ac.competence_id

INNER JOIN atelier a
ON a.id = ac.atelier_id
GROUP BY c.nom
HAVING  COUNT(a.id) >=3
;





-- Quels utilisateurs n'animent aucun atelier ?
SELECT * 
FROM utilisateurs u
LEFT JOIN atelier a
ON a.utilisateur_id = u.id
WHERE a.utilisateur_id IS NULL
;



-- Quelles compétences ne sont utilisées par aucun atelier ?

SELECT * 
FROM competance c
INNER JOIN atelier_competence ac 
ON ac.competence_id = c.id
LEFT JOIN atelier a
ON a.id = ac.atelier_id
WHERE a.id IS NULL
;

-- Quels sont les 3 animateurs qui proposent le plus de places au total ?

SELECT u.nom ,SUM(a.nbr_places) AS total,u.id
 FROM atelier a 
 INNER JOIN utilisateurs u ON u.id=a.utilisateur_id
 GROUP BY u.id
 ORDER BY total DESC 
 LIMIT 3;



SELECT u.id, u.nom 
FROM utilisateurs AS u 
INNER JOIN atelier AS a
ON u.id = a.utilisateur_id; 