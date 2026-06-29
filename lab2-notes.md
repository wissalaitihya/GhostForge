POST /api/blueprints avec un body valide → 201 Created
![alt text](<Capture d’écran (96)-1.png>)
POST /api/blueprints avec un champ manquant (ex. nom vide) → 422 Unprocessable Entity avec les erreurs en JSON
![alt text](<Capture d’écran (97)-1.png>)
GET /api/blueprints → vérifie qu'aucun champ interne (user_id, timestamps) ne sort
![alt text](<Capture d’écran (98).png>)