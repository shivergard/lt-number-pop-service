# Number Stack API (LIFO)

Serviss pieņem skaitļus, glabā tos pēc LIFO principa (last in, first out), un atgriež skaitli teksta formā.

## Funkcionalitāte
- `POST /api/numbers` - pievieno skaitli `stack-a`.
- `POST /api/numbers/pop?lang=en|lv` - izņem pēdējo pievienoto skaitli.
- `GET /api/status` - veselības pārbaude (hardcoded/unfinished).

## Ievades noteikumi
- Atļauti tikai skaitļi `>= 0`.
- Negatīva vai nekorekta ievade atgriež kļūdu.
- `lang` atļautās vērtības: `en`, `lv`.

## Ātra palaišana ar Docker

### Prasības
- Docker
- Docker Compose

### Instalacoja
0. : Izveidot image
  ```bash
  docker-compose build
  ```

1.  :
   ```bash
   docker-compose run --rm app composer install
   ```
2. Izveido `.env`:
   ```bash
   cp .env.example .env
   ```
3. Ģenerēt key:
   ```bash
   docker-compose run --rm app php artisan key:generate
   ```
4. Datubazes migracija:
   ```bash
   docker compose run --rm app php artisan migrate
   ```
5. Servisa palaisana:
   ```bash
   docker compose up -d
   ```

API būs pieejams uz:
`http://localhost:7766`

## API lietošanas piemēri

### 1) Pievienot skaitli
```bash
curl -X POST "http://localhost:7766/api/numbers" \
  -H "Content-Type: application/json" \
  -d "{\"number\": 5}"
```

Atbilde (piemērs):
```json
{
  "status": "success",
  "message": "Number pushed to stack",
  "data": {
    "channel_name": "postgres"
  }
}
```

### 2) Izņemt skaitli angļu valodā
```bash
curl -X POST "http://localhost:7766/api/numbers/pop?lang=en"
```

Atbilde (piemērs):
```json
{
  "status": "success",
  "message": "Number popped from stack",
  "data": {
    "value": 5,
    "text": "five",
    "channel_name": "postgres"
  }
}
```

### 3) Iznemt skaitli latviesu valodā
```bash
curl -X POST "http://localhost:7766/api/numbers/pop?lang=lv"
```

### 4) Tukšas stack gadījums
Atbilde (piemērs):
```json
{
  "status": "error",
  "message": "Stack is empty",
  "data": {
    "channel_name": "cache"
  }
}
```

### 5) Valodas kluda
```bash
curl -X POST "http://localhost:7766/api/numbers/pop?lang=bla"
```

Atbilde (piemērs):
```json
{
  "status": "error",
  "message": "Unsupported language"
}
```

## Servisa apturēšana
```bash
docker compose down
```

## Swagger panelis
http://localhost:7766/swagger

## Piezimes:
- iesakta logika ar dazadam stack glabasanas metodem , bet iznemot datubazi , citas nav izveidotas
- sakotneji bija paredzeta lietot Postgres datubazi , bet paliku pie SQlite , un tiek atgriezts nepareizs tips glabatuves vardam (pg)