FROM wordpress:php8.3-fpm

RUN apt-get update && apt-get install -y \
    zip \
    unzip \
    git \
    nano \
    && rm -rf /var/lib/apt/lists/*


RUN curl -fsSL https://deb.nodesource.com/setup_22.x | bash - && \
    apt-get install -y nodejs && \
    npm install -g npm@latest

WORKDIR /var/www/html
