FROM node:22-alpine AS assets

WORKDIR /var/www/html

COPY package.json package-lock.json vite.config.js ./
COPY resources ./resources

RUN mkdir -p public \
    && npm ci --no-audit --no-fund \
    && npm run build

FROM nginx:1.27-alpine

COPY docker/nginx/default.conf /etc/nginx/conf.d/default.conf
COPY public /var/www/html/public
COPY --from=assets /var/www/html/public/build /var/www/html/public/build
