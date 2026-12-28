SELECT
    l.id,
    l.client,
    v.modele,
    l.date_debut,
    l.date_fin,
    l.prix_total
FROM locations AS l
INNER JOIN velos AS v ON l.velo_id = v.id
ORDER BY l.id ASC;