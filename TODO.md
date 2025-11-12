# Project setup

## Laravel

- `.env`
  - Add Omni credentials to `.ENV` file
- `resources/views/layouts/bare.blade.php`
  - Update the <title> tag
  - SEO
    - adjust the robots meta tag if needed
    - update `robots.txt` to allow robots if needed
- Replace `REPLACE.test` with appropriate local dev domain ending with `.test` in...
  - `docker-compose.yml`
  - `vite.config.js`

## Assets

- Run `npm install` if needed, check dependencies first to ensure everything you need is there
