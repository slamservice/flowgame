# FlowGame - Statistiche Basket in Tempo Reale

App per la raccolta veloce delle statistiche di basket durante le partite.

## Requisiti

- PHP 8.2+
- Composer
- Node.js 18+
- PostgreSQL (per sviluppo) o SQLite (per app nativa)

## Installazione

```bash
# Clona il repository
git clone <repository-url>
cd flowgame

# Installa dipendenze PHP
composer install

# Installa dipendenze NPM
npm install

# Copia il file di configurazione
cp .env.example .env

# Genera la chiave dell'applicazione
php artisan key:generate

# Configura il database nel file .env

# Esegui le migrazioni e il seeder
php artisan migrate --seed
```

## Avvio Server di Sviluppo

```bash
php artisan serve
```

Accedi all'applicazione su: http://localhost:8000

### Pannello Admin (Filament)

Vai su http://localhost:8000/admin

Credenziali di default:
- Email: admin@flowgame.local
- Password: password

## Avvio App Nativa (NativePHP)

```bash
# Avvia l'app Electron in modalita sviluppo
php artisan native:serve
```

### Build App Nativa per Produzione

```bash
# Build per la piattaforma corrente
php artisan native:build
```

## Guida all'Uso

### Gestione Anagrafiche

Dal pannello admin puoi gestire:
- **Giocatori**: Anagrafica giocatori con numero maglia
- **Squadre**: Le tue squadre con roster giocatori
- **Avversari**: Lista squadre avversarie
- **Arbitri**: Lista arbitri con storico valutazioni

### Creare una Nuova Partita

1. Vai su "Partite" nel menu
2. Clicca "Nuova Partita"
3. Segui il wizard:
   - Seleziona la squadra
   - Seleziona/crea l'avversario
   - Seleziona/crea l'arbitro
   - Imposta data, ora, casa/fuori, colore maglia

### Convocare Giocatori

1. Dopo aver creato la partita, vai in modifica
2. Nella sezione "Convocati" aggiungi i giocatori
3. Assegna il numero maglia per questa partita
4. Segna i titolari (max 5)

### Giocare la Partita

Dalla lista partite, clicca il pulsante verde "Gioca" per aprire l'interfaccia di gioco.

## Comandi Rapidi

Durante la partita, usa la riga di comando per inserire le statistiche:

### Tiri

| Comando | Descrizione |
|---------|-------------|
| `12+2` | Giocatore #12 segna 2 punti (da 2) |
| `12-2` | Giocatore #12 tira da 2 e sbaglia |
| `12+3` | Giocatore #12 segna da 3 punti |
| `12-3` | Giocatore #12 tira da 3 e sbaglia |
| `12+1` | Giocatore #12 segna un tiro libero |
| `12-1` | Giocatore #12 sbaglia un tiro libero |

### Rimbalzi

| Comando | Descrizione |
|---------|-------------|
| `12o` | Giocatore #12 prende rimbalzo offensivo |
| `12d` | Giocatore #12 prende rimbalzo difensivo |

### Falli

| Comando | Descrizione |
|---------|-------------|
| `12f` | Giocatore #12 commette fallo |

### Punti Avversario

| Comando | Descrizione |
|---------|-------------|
| `v1` | Avversario segna 1 punto (tiro libero) |
| `v2` | Avversario segna 2 punti |
| `v3` | Avversario segna 3 punti |

### Sostituzioni

| Comando | Descrizione |
|---------|-------------|
| `+5-12` | Entra #5, esce #12 |
| `+5,7-12,8` | Entrano #5 e #7, escono #12 e #8 |
| `+5-12.345` | Sostituzione al minuto 3:45 |

### Quintetto

| Comando | Descrizione |
|---------|-------------|
| `+7,12,15,14,16` | Imposta quintetto in campo |

### Gestione Quarti

| Comando | Descrizione |
|---------|-------------|
| `+q1` | Inizia primo quarto |
| `-q1` | Termina primo quarto |
| `+q2` | Inizia secondo quarto |
| `-q2.1000` | Termina Q2 al minuto 10:00 |

### Annulla

| Comando | Descrizione |
|---------|-------------|
| `u` | Annulla l'ultima azione |

## Icone Interfaccia

- **?**: Apre la guida comandi
- **Ingranaggio**: Impostazioni data/ora partita
- **Freccia sinistra**: Torna al pannello admin
- **Stop/Fine**: Termina la partita

## Regole Automatiche

- **5 falli**: Il giocatore viene segnalato come espulso
- **Max 5 in campo**: Non puoi avere piu di 5 giocatori in campo
- **Direzione attacco**: Cambia automaticamente Q3-Q4

## Struttura Database

### Tabelle Principali

- `players` - Anagrafica giocatori
- `teams` - Squadre
- `opponents` - Avversari
- `referees` - Arbitri
- `games` - Partite
- `game_players` - Convocati per partita con statistiche
- `game_events` - Log eventi della partita
- `team_players` - Associazione giocatori-squadre

## Tecnologie

- **Laravel 12** - Framework PHP
- **Filament 3.3** - Admin panel
- **Livewire 3** - Interfaccia reattiva
- **Tailwind CSS** - Stili
- **NativePHP/Electron** - App desktop nativa
- **PostgreSQL/SQLite** - Database

## Licenza

MIT
