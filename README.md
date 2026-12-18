# choco-mame.jp

WordPress site for チョコマメ, deployed by Coolify (Docker Compose build pack). A push to `main` redeploys.

- `theme/chocomame/`: the theme. It is copied into WordPress on every start, so a deploy updates it.
- Games are added in the WordPress admin under "Games" (cover = featured image, hover text = excerpt, English title and store link in "Game details").
- Font and page-load animation: Appearance > Customize > Choco Mame.
- `install-lock.conf`: the first-time setup screen only opens from the addresses in `INSTALL_ALLOW_IPS` (docker-compose.yml).
- Games, uploads and settings live in the Docker volumes, not in this repository.
