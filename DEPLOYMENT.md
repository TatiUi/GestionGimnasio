# Render and Aiven deployment

The local Docker Compose setup remains available. Render builds each PHP API as
a separate Docker web service, and Aiven hosts the MySQL database.

## Render service settings

Create two web services from the repository. For both, use the repository root
as the build context, set the service port to `80`, and use these Dockerfiles:

- Data API: `Data/Dockerfile`
- Business API: `Business/Dockerfile`

Render's free web services are public, so the Data API requires the shared
`DATA_API_KEY` header configured below. Do not remove that protection or expose
the key in the Android app.

## Data API environment and secret file

Set these environment variables on the Data API service:

- `DB_HOST`: Aiven MySQL host
- `DB_PORT`: Aiven MySQL port
- `DB_USER`: Aiven user with access to `GestionGimnasio_DB`
- `DB_PASSW`: that user's password
- `DB_NAME`: `GestionGimnasio_DB`
- `DB_SSL_CA`: `/etc/secrets/ca.pem`
- `DATA_API_KEY`: a long, random secret
- `PORT`: `80`

Download the Aiven CA certificate and add it to the Render Data service as a
secret file named `ca.pem`.

## Business API environment

Set these environment variables on the Business API service:

- `API_DATA`: the Data API's public HTTPS URL ending in `/api`
- `DATA_API_KEY`: the same secret used by the Data API service
- `KEY`: a separate, strong JWT signing secret
- `CORS_ALLOWED_ORIGIN`: the public URL of the Presentation static site, without a trailing slash
- `PORT`: `80`

Keep all secret values in Render's environment settings or secret files. Do not
commit them or put them in the Android application. The local Compose setup
uses the matching `DATA_API_KEY` value in the ignored `Data/.env` and
`Business/.env` files.

## Presentation web site

Create a Render Static Site from the same repository with:

- Root Directory: `Presentation`
- Build Command: `npm ci && npm run build`
- Publish Directory: `dist/presentation/browser`
- Rewrite rule: `/*` to `/index.html` with status `200`

The production Angular environment points to the Business API URL ending in
`/api`. After Render creates the static site, set its public URL as
`CORS_ALLOWED_ORIGIN` on the Business API service, without a trailing slash,
then save and deploy Business again.

For Android, the device environment also points to the Business API URL ending
in `/api`; rebuild and sync the Android app after changing it.

Free Render services can sleep when idle and take time to wake up. Aiven trial
services use trial credits and may be powered off when the trial ends.
