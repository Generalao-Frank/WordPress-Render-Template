# WordPress Render Template

A starter repository for deploying a WordPress theme on Render with an external MySQL database (for example, Filess.io).

## Deploy to Render

After you create this repository on GitHub, replace `YOUR_GITHUB_USERNAME` below with your GitHub username and keep the repository name as `WordPress-Render-Template`:

[![Deploy to Render](https://render.com/images/deploy-to-render-button.svg)](https://render.com/deploy?repo=https://github.com/YOUR_GITHUB_USERNAME/WordPress-Render-Template)

The button uses the `render.yaml` Blueprint in this repository. Render will ask you to provide the four database environment variables.

## Repository structure

```text
WordPress-Render-Template/
├── Dockerfile
├── render.yaml
├── README.md
└── wp-content/
    └── themes/
        └── my-theme/
            ├── style.css
            ├── functions.php
            └── index.php
```

## Before deploying

1. Create a MySQL database with your database provider.
2. Import your WordPress SQL backup if you are migrating an existing site. For a brand-new site, create an empty database.
3. Upload your theme files into `wp-content/themes/my-theme/`. Keep the `my-theme` folder name, or update the `COPY` source and destination in `Dockerfile` to match your theme folder.
4. Push the files to the `main` branch on GitHub.
5. Replace `YOUR_GITHUB_USERNAME` in the Deploy to Render link with your GitHub username.

## Database environment variables

Enter these in Render when prompted:

- `WORDPRESS_DB_HOST` — database hostname and port, for example `db-host.example:3307`
- `WORDPRESS_DB_NAME` — database name
- `WORDPRESS_DB_USER` — database username
- `WORDPRESS_DB_PASSWORD` — database password

Do not commit database credentials to GitHub or put them in this README.

## After deployment

1. Wait for the Render service to become **Live**.
2. Open your Render URL.
3. If you imported an existing database, update the `home` and `siteurl` values in the WordPress `wp_options` table to the new Render URL.
4. Check the homepage, theme styling, images, navigation, and other pages.

## Important notes about Render Free

- Free web services can spin down after inactivity; the first request after sleeping may take a while.
- The free service filesystem is ephemeral. Media uploads and other files written at runtime may not persist across restarts, redeploys, or service replacement. Keep backups and use suitable external storage if persistent uploads are required.
- This template deploys the theme only. It does not include your existing WordPress database or media library.
