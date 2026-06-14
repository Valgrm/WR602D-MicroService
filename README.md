## Installation

```
git clone git@github.com:Valgrm/WR602D-MicroService.git
cd mailer
composer install
```

## Configuration

Copiez le fichier d'environnement et renseignez vos valeurs :

```
cp .env .env.local
```

Variables à définir dans `.env.local` :

```
MAILER_DSN=smtp://localhost:1025

MAILER_NO_REPLY_EMAIL=noreply@mailergame.fr
MAILER_REPLY_NAME=support@mailergame.fr
MAILER_FROM_NAME="Game WR602"

MAILER_API_HEADER_NAME=X-Mailer-Api-Key
MAILER_API_HEADER_VALUE=votre-clé-secrète

MAILER_APP_URL=http://localhost:8000/
```

## Lancer MailHog

```
docker run -d -p 8025:8025 -p 1025:1025 mailhog/mailhog
```

## Lancer le serveur

```
symfony server:start
```

## Utilisation

Envoyez une requête `POST /send-mail` avec le header d'authentification et un body JSON :

```
curl -X POST http://localhost:8000/send-mail \
  -H "Content-Type: application/json" \
  -H "X-Mailer-Api-Key: votre-clé-secrète" \
  -d '{"to": "test@example.com", "subject": "Test", "message": "Hello !"}'
```

Réponse en cas de succès :

```json
{ "message": "Mail sent!", "status": 200 }
```
