# choco-mame-site

Landing page for チョコマメ (choco-mame.jp). Plain HTML and CSS, served by nginx.

- `index.html`: list of games. Each cover links to its Steam page.
- `contact.html`: contact page.
- `css/site.css`: all styling.
- `img/`: game covers (Steam library hero images, 1920x620).

## Adding a game

Copy one `<a class="tile">` block in `index.html`, put the cover in `img/`, and change the link, titles and text.

## Deploy

Coolify builds the `Dockerfile` (port 80) and redeploys on every push to `main`.
