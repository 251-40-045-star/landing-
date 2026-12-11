# PulseLaunch — WordPress Landing Page

A responsive SaaS landing page preview with an interactive pricing switcher and an integrated chatbot demo, plus the WordPress theme and Nayon AI Chatbot plugin source.

## Live preview

https://251-40-045-star.github.io/landing-/

## Included

- `index.html` — GitHub Pages entry page
- `preview.html` — original static preview, with its chatbot assets bundled locally
- `pulse-launch-landing/` — WordPress theme source (PHP, CSS, JavaScript)
- `nayon-ai-chatbot/` — companion WordPress plugin source (PHP, CSS, JavaScript)
- `.github/workflows/pages.yml` — deploys the static preview from the repository root

## GitHub Pages

The workflow deploys on pushes to `main`. In **Settings → Pages**, select **GitHub Actions** as the build and deployment source, then rerun the workflow from **Actions**. Later pushes will publish automatically.

GitHub Pages runs the static preview only. It does not execute PHP or WordPress. Install the theme and plugin separately on a PHP-enabled WordPress host to use the WordPress features and live AI integration. Configure the plugin's API key on that WordPress site; never put an API key in the static page.

## Demo behavior

The lead form is client-side only; it does not create accounts or transmit/store email addresses. The chatbot uses local demo replies in the static preview; live AI replies require the companion WordPress plugin and server-side configuration.