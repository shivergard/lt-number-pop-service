FROM php:8.3-cli
WORKDIR /workspace
COPY . /workspace
RUN apt-get update && apt-get install -y git unzip && rm -rf /var/lib/apt/lists/*
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
CMD ["sleep", "infinity"]
