# Secure TLS - in linux

Two versions: production (real domain) and local (`.test`).

Production (Let's Encrypt on Arch Linux) — quick steps:
1. Install certbot and plugin for your webserver.
2. Run certbot to obtain and install certificates.
3. Ensure automatic renewal.

Explanation: the first block installs and requests certificates; the second is a typical Nginx snippet pointing to Certbot-managed certs.

```bash
# Install certbot and nginx plugin
sudo pacman -S certbot certbot-nginx

# Obtain and install certificate for your domain
sudo certbot --nginx -d example.com -d www.example.com

# Test renewal (dry run)
sudo certbot renew --dry-run

# Make sure renewal timer is enabled (systemd)
sudo systemctl enable --now certbot.timer
```

```nginx
# Nginx server block (example) - replace paths with certbot live paths
server {
    listen 80;
    server_name example.com www.example.com;
    return 301 https://$host$request_uri;
}

server {
    listen 443 ssl;
    server_name example.com www.example.com;

    ssl_certificate /etc/letsencrypt/live/example.com/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/example.com/privkey.pem;

    # minimal TLS options
    ssl_protocols TLSv1.2 TLSv1.3;
    ssl_prefer_server_ciphers on;

    root /srv/www/example;
    index index.php index.html;
    # ... other settings ...
}
```

Local (`.test`) — two options.

Option A — mkcert (recommended, browser-trusted):
1. Install `mkcert`.
2. Run `mkcert -install` once to create and trust a local CA.
3. Generate certs for your local names and configure your webserver to use them.

Explanation: mkcert creates a locally-trusted CA and issues certificates you can point Nginx/Apache at; browsers will accept them without warnings.

```bash
# Install mkcert and nss (for Firefox)
sudo pacman -S mkcert nss

# Install local CA into system/browser trust stores
mkcert -install

# Generate cert+key for local names (example)
mkcert example.test localhost 127.0.0.1 ::1

# mkcert will create files like: example.test+3.pem and example.test+3-key.pem
# Move/rename them to a consistent location (optional)
sudo mkdir -p /etc/ssl/local
sudo mv example.test+3.pem /etc/ssl/local/example.test.crt
sudo mv example.test+3-key.pem /etc/ssl/local/example.test.key
sudo chmod 644 /etc/ssl/local/example.test.crt
sudo chmod 600 /etc/ssl/local/example.test.key

# Reload nginx
sudo systemctl reload nginx
```

```nginx
# Nginx server block for local .test using mkcert files
server {
    listen 443 ssl;
    server_name example.test;

    ssl_certificate /etc/ssl/local/example.test.crt;
    ssl_certificate_key /etc/ssl/local/example.test.key;

    root /srv/www/example;
    index index.php index.html;
}
```

Option B — OpenSSL self-signed (works but browser will warn):
1. Generate a self-signed cert (not trusted by default).
2. Point your webserver at the generated files.

Explanation: this is simplest for quick local HTTPS but browsers show a security warning unless you manually trust the cert.

```bash
# Create directories
sudo mkdir -p /etc/ssl/selfsigned

# Generate a self-signed certificate (simple, without SANs)
sudo openssl req -x509 -nodes -days 365 -newkey rsa:2048 \
  -keyout /etc/ssl/selfsigned/selfsigned.key \
  -out /etc/ssl/selfsigned/selfsigned.crt \
  -subj "/CN=example.test"

sudo chmod 600 /etc/ssl/selfsigned/selfsigned.key
sudo chmod 644 /etc/ssl/selfsigned/selfsigned.crt

# Reload nginx
sudo systemctl reload nginx
```

```nginx
# Nginx server block for local .test using self-signed cert
server {
    listen 443 ssl;
    server_name example.test;

    ssl_certificate /etc/ssl/selfsigned/selfsigned.crt;
    ssl_certificate_key /etc/ssl/selfsigned/selfsigned.key;

    root /srv/www/example;
    index index.php index.html;
}
```

Notes:
1. Composer is not involved; TLS is handled at the webserver level.
2. Use mkcert for the best local developer experience (trusted by browsers).
3. For production use Certbot / Let's Encrypt and keep renewal enabled.
