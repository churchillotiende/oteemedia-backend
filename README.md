# OteeLabs PROJECT

[![Build](https://github.com/BLUESTRON-SOLUTIONS/oteelabs/actions/workflows/build.yml/badge.svg)](https://github.com/BLUESTRON-SOLUTIONS/oteelabs/actions/workflows/build.yml)

## Installation

-   Clone the project, then open it
    ```shell
    $ git clone git@github.com:BLUESTRON-SOLUTIONS/oteelabs.git
    $ cd oteelabs
    ```
-   Install dependencies
    ```shell
    $ composer install
    $ npm install
    ```
-   Add pre-commit hooks (For linting and static analysis)
    ```shell
    $ npm run prepare
    ```
-   Copy environment variable file
    ```shell
    $ cp .env.example .env
    ```
-   From here you should be able to carry forward with development.

## Production

-   `laravel-pdf` depends on `browsershot` which depends on `puppeteer`. On prod this works:

```shell
sudo apt-get install -y nodejs gconf-service libasound2 libatk1.0-0 libc6 libcairo2 libcups2 libdbus-1-3 libexpat1 libfontconfig1 libgbm1 libgcc1 libgconf-2-4 libgdk-pixbuf2.0-0 libglib2.0-0 libgtk-3-0 libnspr4 libpango-1.0-0 libpangocairo-1.0-0 libstdc++6 libx11-6 libx11-xcb1 libxcb1 libxcomposite1 libxcursor1 libxdamage1 libxext6 libxfixes3 libxi6 libxrandr2 libxrender1 libxss1 libxtst6 ca-certificates fonts-liberation libappindicator1 libnss3 lsb-release xdg-utils wget libgbm-dev libxshmfence-dev
sudo npm install --location=global --unsafe-perm puppeteer@^17
sudo chmod -R o+rx /usr/lib/node_modules/puppeteer/.local-chromium
```

option 2;

```shell
sudo npm install -g puppeteer --verbose
sudo snap install chromium
```

option 3:

```shell
sudo add-apt-repository ppa:xtradeb/apps
sudo apt install chromium
```

## Quick Links

View the current components listing:

-   Preview (assuming you're running on `localhost` on port `8000`):
    [http://localhost:8000/\_theme/components](http://localhost:8000/_theme/components)
-   [The accompanying code](https://github.com/BLUESTRON-SOLUTIONS/oteelabs/blob/main/resources/views/theme/components.blade.php)

## Deployment

The following guides were used:

-   [How To Install and Configure Laravel with Nginx on Ubuntu 22.04 (LEMP)](https://www.digitalocean.com/community/tutorials/how-to-install-and-configure-laravel-with-nginx-on-ubuntu-22-04)
-   [How To Create a New User and Grant Permissions in MySQL](https://www.digitalocean.com/community/tutorials/how-to-create-a-new-user-and-grant-permissions-in-mysql)
-   [Installing NodeJS 20](https://github.com/nodesource/distributions#installation-instructions)
-   [How To Install PHP (8.3, 8.2, 7.4) on Ubuntu 22.04](https://tecadmin.net/how-to-install-php-on-ubuntu-22-04/)
# oteemedia-backend
# oteemedia-backend
# oteemedia-backend
