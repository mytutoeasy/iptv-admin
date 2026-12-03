# IPTV Admin

A PHP 8 + MySQL starter admin panel for managing M3U playlists and channel metadata.

## Features
- Session-based administrator login
- Dashboard overview
- Add, edit, delete and test playlist records
- Import channel entries from an M3U URL or uploaded .m3u file
- Channel and category management
- Searchable channel list
- Basic HTML5 HLS playback page (requires an HLS-compatible browser or hls.js)

## Requirements
- PHP 8.1+
- MySQL 8+ or MariaDB 10.5+
- PDO MySQL extension
- cURL and fileinfo extensions recommended
- Apache/Nginx

## Installation
1. Create a MySQL database, for example `iptv_admin`.
2. Import `database/schema.sql`.
3. Copy `config/config.example.php` to `config/config.php` and set database credentials.
4. Point your web server document root to the `public/` directory.
5. Visit `/install.php` once to create the first administrator, then delete or disable that file.
6. Sign in at `/login.php`.

Default setup intentionally has no hard-coded administrator password.

## Security notes
- Only add playlists and streams that you own or are authorized to access.
- Playlist URLs may contain credentials. Treat them as secrets; do not commit real URLs.
- Configure HTTPS in production.
- Keep the application behind authentication and restrict who can import remote playlists.
- Review your local laws and provider terms before using any stream.

## Project layout
See the folders in this repository. This is a starter application; review and harden it before exposing it to the public internet.

## Sources
- PHP PDO: https://www.php.net/manual/en/book.pdo.php
- PHP password hashing: https://www.php.net/manual/en/function.password-hash.php
- Bootstrap: https://getbootstrap.com/docs/5.3/
- hls.js: https://github.com/video-dev/hls.js
