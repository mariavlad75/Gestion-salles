
## *Controller :*

**HomeController** :
il gère la page d'accueil, compte les salles

**ReservationController** :
il gère tout ce que fait un utilisateur connecté : réserver, modifier, annuler et voir « Mes réservations ». Il refuse les dates incorrectes et les créneaux déjà pris (grâce au repository), puis enregistre la demande « en attente ».

**SalleController** : il gère la page publique `salles` qui liste les salles. Il applique les filtres (capacité, équipement, ergonomie) et affiche les créneaux occupés de chaque salle.
